<?php
   include_once('blank_NEWPOS_newdesing_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_NEWPOS_newdesing_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_NEWPOS_newdesing"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "deiverjulio"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20170309"; 
      $this->nm_hr_criacao   = "143521"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20250218"; 
      $this->nm_hr_ult_alt   = "175745"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_NEWPOS_newdesing';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['actual_lang']) || $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['actual_lang'] = $this->str_lang;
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
          include_once("blank_NEWPOS_newdesing_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_NEWPOS_newdesing"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_NEWPOS_newdesing"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_NEWPOS_newdesing_erro.class.php"); 
      $this->Erro = new blank_NEWPOS_newdesing_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_NEWPOS_newdesing'); 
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
      if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcJeDQFUDSBYHuBOHgrKVcFCDWFYHIFGDcJUZSFaDSvOD5BOHgBOZSXeDuJeHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWJeHMBiD9BsVIraD1rwV5X7HgBeHEFiH5F/DoXGD9NmDQFaHANOD5BqHuvmV9BUDWFYDoF7HQNmZ1FGHIBeHQNUHgveHEXeH5FGVoFGHQJKDQJsZ1vCV5FGHuNOV9FeDWXCDoraD9XOZ1X7Z1BeD5F7DErKVkXeV5FaVoBiD9FYH9X7HABYHuFaHuNOZSrCH5FqDoXGHQJmZ1FUZ1BeD5F7DEBOHEFiDWX7VoBiD9JKZSFUZ1rwHQBODMNOVcB/DuX7HIBiHQBiH9BOD1rwD5BiDEBOVkXeDWFqZuBqDcBwDQJsHABYV5BqHuvmVcBOV5F/DoF7HQFYZSFaHArKV5XGDErKHErCDWF/VoBiDcJUZSX7Z1BYHuFaDMzGV9FeHEFYHMBqD9XOVINUD1zGZMBqDEvsDkXKDuXKZuBqDcJeZSBiHAveD5NUHgNKDkBOV5FYHMBiHQBiZkBiDSNOHQraHgBOHENiH5FGDoJeHQFYDuBOZ1BYHuraDMrYZSNiH5XCVoBiDcNmVIraZ1rYHQraDMvCVkJqH5F/HMFaHQFYDQBOZ1BYHuXGHgvOVcFeDuX7HIJsDcFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNmDuBqDSN7HuBqDMBYVcXKH5B3VEX7DcFYZ1FUZ1vOZMBOHgBeZSJ3DWX7HIJeHQNwZ9JeZ1zGVWBqDMrYVIB/DWFYHIBiHQBqZ1FUZ1rYHQBiDMvCHENiDWF/HMJsDcBiZ9JeD1BeD5rqHuvmVcBOH5B7VoBqHQXOZ1BiDSNOHuBODMvCHArsDWFqHIJeDcXGZ9JeZ1BYHQBODMvmV9FeDuX7HMFUHQXGZkFUZ1rYHQBqHgrKVkJqH5F/HIFGHQNmZ9JeZ1BYHQrqDMBOVcXKDWFYHIBiHQNmVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNwDuBqDSN7HQJwDMNOVcB/HEFYVoBiHQXGZ1FUZ1rYHuFGHgBODkB/H5FYDoJsHQXsZ9rqZ1BYHuBqDMrYZSNiDuX7HMXGDcFYVIJwZ1rYD5JwHgBeHArsH5F/HIX7HQFYDQBOD1BeD5rqHuvmVcBOH5B7VoBqHQXOZkBiDSvmZMBOHgNOVkJqHEB3ZuBOHQBiZ9JeZ1BYHQrqDMzGVIBsHEX7HMBOHQXOVIraZ1vOD5XGHgNKDkB/DuFaHIFGHQXODuBOZ1BYHQBOHgvOVcBUH5B7VENUHQNwZkFUD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuzGVcFKDWFaVENUD9JmZ1X7Z1BeHQX7HgBYDkFeV5FaHMJsD9NwH9X7Z1rwD5XGHuzGVIBODWFaDoXGDcBwZ1FGHANOV5JeDEBOHEFiDWFqDoXGHQXGZSBiZ1N7D5JwHuBYVcFeV5FYVoB/D9JmH9B/D1zGD5FaDEvsDkXKHEB7DoB/D9NmZSFGHIrwVWXGHuzGVIBOV5X7VoraD9BiZ1FUZ1BeD5JeDMBYZSJGDWr/VoXGD9NwDQJwD1veV5FGHgvsVcFCH5FqDoraHQFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuvmVcFKV5X7VoFGD9BiZ1X7Z1BeZMB/DMzGHEJGDWr/DoraD9NwDQJwHAveV5BqHuzGDkBODWFYVoX7D9BiZSB/HArYD5XGHgBeHEFiV5B3DoF7D9XsDuFaHANKV5BODMvOVcBUDWrmVEraHQNmZ1BiD1NaD5BqHgveZSJ3DWF/VoBiDcJUZSX7Z1BYHuFaDMNOVcFCDur/VEF7DcFYZkBiHIBeHuBODMvCZSJ3H5F/HMJeDcBwZSX7D1BeHuF7DMvmVcFKV5BmVoBqD9BsZkFGHArKHQJsDEBOHEFiDWFqVoJsDcJeDQX7Z1N7D5JsHuzGVIBOV5FGVoFaHQBsZ1F7HArYV5FGDMzGZSXeDWX7VoFaD9XsZSBiHAveD5NUHgNKDkBOV5FYHMBiHQBqZkFUZ1vmD5Bq";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['Gera_log_access'] = true;
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['initialize']      = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['embutida_init']) 
      {
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
          }
          if (!isset($_SESSION['usr_centrocostos'])) 
          {
              $this->nm_falta_var .= "usr_centrocostos; ";
          }
          if (!isset($_SESSION['cotiza_hotel'])) 
          {
              $this->nm_falta_var .= "cotiza_hotel; ";
          }
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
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
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date1'];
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
       if (isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'blank_NEWPOS_newdesing', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'blank_NEWPOS_newdesing', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'blank_NEWPOS_newdesing', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_NEWPOS_newdesing']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_NEWPOS_newdesing_apl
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

      $this->Ini = new blank_NEWPOS_newdesing_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_NEWPOS_newdesing']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_NEWPOS_newdesing'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_NEWPOS_newdesing']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_NEWPOS_newdesing']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_NEWPOS_newdesing') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_NEWPOS_newdesing']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_NEWPOS_newdesing")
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing']['Gera_log_access'])
      {
          $this->Ini->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing']['Gera_log_access'] = false;
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_NEWPOS_newdesing']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_NEWPOS_newdesing']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_NEWPOS_newdesing']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      if (!function_exists("SC_Mail_Image"))
      {
          include_once("blank_NEWPOS_newdesing_sc_mail_image.php");
      }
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
      include_once($this->Ini->path_aplicacao . "blank_NEWPOS_newdesing_erro.class.php"); 
      $this->Erro      = new blank_NEWPOS_newdesing_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['cotiza_hotel'])) {$_SESSION['cotiza_hotel'] = "";}
if (!isset($this->sc_temp_cotiza_hotel)) {$this->sc_temp_cotiza_hotel = (isset($_SESSION['cotiza_hotel'])) ? $_SESSION['cotiza_hotel'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
   
      $nm_select = "SELECT tiene_articulo_atributo FROM empresa_matriz LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tiene_atributo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tiene_atributo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tiene_atributo = false;
          $this->ds_tiene_atributo_erro = $this->Db->ErrorMsg();
      } 
;
$usa_atributos_en_articulos = !empty($this->ds_tiene_atributo ) ? $this->ds_tiene_atributo[0][0] : 0;

 
      $nm_select = "SELECT * FROM ptv WHERE (cajero=(SELECT name FROM sec_users WHERE login='$this->sc_temp_usr_login') and estado=1 and centro_costo = $this->sc_temp_usr_centrocostos) and tipo_venta < 2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_caja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_caja = false;
          $this->ds_caja_erro = $this->Db->ErrorMsg();
      } 
;


 
      $nm_select = "SELECT funciones, parametro, impresion, cliente_default, lista_1 FROM sec_users WHERE login='$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cajax = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cajax[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cajax = false;
          $this->ds_cajax_erro = $this->Db->ErrorMsg();
      } 
;

$diasi  = 0;
$c_n    = "''";
$c_n2   = "''";
 
      $nm_select = "select id,medio_pago from dia_sin_iva where estado=1 and fecha_aplica=CURDATE()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsiv = array();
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
                        $this->dsiv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsiv = false;
          $this->dsiv_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dsiv )){
    $mobj = $this->dsiv[0][1];
     
      $nm_select = "SELECT id_medio,nombre,if(id_medio in ($mobj),tipo_medio,0) FROM medios_pago WHERE estado=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datt = false;
          $this->datt_erro = $this->Db->ErrorMsg();
      } 
;
    $datos  = [];
    $datos2 = [];
    $datos[0]="";
    foreach($this->datt  as $centro){
        $datos[$centro[0]]  = $centro[1];
        $datos2[$centro[0]] = $centro[2];
    }
    $c_n    = json_encode($datos);
    $c_n2   = json_encode($datos2);
    $diasi  = $this->dsiv[0][0];
}

 
      $nm_select = "SELECT (UVT_venta*cant_uvt), cant_uvt FROM empresa_matriz where 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dat_emp = array();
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
                        $this->dat_emp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dat_emp = false;
          $this->dat_emp_erro = $this->Db->ErrorMsg();
      } 
;
$utv_vlr = $this->dat_emp[0][0];
$utv_cant = $this->dat_emp[0][1];

 
      $nm_select = "SELECT par_resolucion FROM empresa_matriz LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_empresamatriz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_empresamatriz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_empresamatriz = false;
          $this->ds_empresamatriz_erro = $this->Db->ErrorMsg();
      } 
;
$uvt_condicion = !empty($this->ds_empresamatriz[0][0]) ? "OR parametro_cont > 0" : "";

 
      $nm_select = "
	SELECT 
		id_factp, 
		CASE
			WHEN res_electronica = 1 AND es_pos_electronico = 0  THEN CONCAT(prefijo, ' - ELECTRONICA')
			WHEN res_electronica = 1 AND es_pos_electronico = 1  THEN CONCAT(prefijo, ' - POS ELECTRONICO')
			ELSE CONCAT(prefijo, ' - POS')
		END
	FROM 
		factura_parametros 
	WHERE 
		idcentrocosto IN (0, $this->sc_temp_usr_centrocostos) AND 
		movimiento IN (5, 6, 99) AND 
		res_electronica = 1 AND 
		CAST(consecutivo AS SIGNED) < CAST(valor_final AS SIGNED) AND 
		fecha_vence >= CURDATE() AND 
		(parametro_cont < 1 OR parametro_cont IS NULL) $uvt_condicion
	ORDER BY res_electronica ASC
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dat_res = array();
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
                        $this->dat_res[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dat_res = false;
          $this->dat_res_erro = $this->Db->ErrorMsg();
      } 
;

$lista_resol = "''";
if(!empty($this->dat_res )){
	$datax = [];
	foreach($this->dat_res  as $rslx){
		$datax[" " . $rslx[0]]  = $rslx[1];
	}
	
	$lista_resol = json_encode($datax);
}


 
      $nm_select = "SELECT cod_autoriza, coalesce((Select (1) as val from config_facturacion where 1 limit 1),''), (dscto_gen/100), valor_consignacion 
FROM centrocostos WHERE codigoempresa = $this->sc_temp_usr_centrocostos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pass = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_pass[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pass = false;
          $this->ds_pass_erro = $this->Db->ErrorMsg();
      } 
;
$codig = (!empty($this->ds_pass )) ? $this->ds_pass[0][0] : '';
$codf  = (!empty($this->ds_pass )) ? $this->ds_pass[0][1] : '';

$caja_fisica = (!empty($this->ds_caja[0][33])) ? $this->ds_caja[0][33] : 0;
$valor_cons  = (!empty($this->ds_pass )) ? $this->ds_pass[0][3] : 0;
$valor_caja  = 0;
$noti_consig  = 0;
if($caja_fisica > 0 and $valor_cons > 0){
	 
      $nm_select = "SELECT (TRUNCATE(SUM(if(tipo_mov=32,0,valor)),0)) vlr FROM caja WHERE DATE(fecha)=CURDATE() 
	AND medio IN (SELECT id_medio FROM medios_pago WHERE tipo_medio=1) AND anulado=0 AND idcaja_ptv=$caja_fisica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dtptvx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dtptvx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dtptvx = false;
          $this->dtptvx_erro = $this->Db->ErrorMsg();
      } 
;
	$valor_caja = !empty($this->dtptvx ) ? $this->dtptvx[0][0] : 0;
	
	if($valor_caja > $valor_cons){
		$noti_consig = 1;
	}
}


$data_resolucion= null;
$basc       = "style='display:none'";
$cuentares  = 0;
$editpre    = "disabled";
$pagx       = 1;
$seriall    = '';
$FERSL      = 0;
$printer    = 1;
$tcuenta    = 0;
$idcedl     = 0;
$dsctgen 	= 0;
$prx_cc 	= (!empty($this->ds_pass )) ? $this->ds_pass[0][2] : 0;

$caja_lista_precio = 1;

if(!empty($this->ds_caja )){

    $data_caja = $this->ds_caja[0];
    $funciones = explode(";",$data_caja[5]);
    if(in_array("P", $funciones)){$editpre="";}
	if(in_array("DG", $funciones)){$dsctgen=1;}
	
	$caja_lista_precio = $data_caja[30]; 

    $delp = (in_array("X", $funciones)) ? "row_del2" : "row_del";
    $dall = (in_array("X", $funciones)) ? "btn_refresh2" : "btn_refresh";
    $vouc = (in_array("Q", $funciones)) ? 1 : 0;
    $printer = $data_caja[6];
    $resolu  = $data_caja[11];
    $seriall = $data_caja[1];
    $idcedl = $data_caja[26];
    $data_resolucion = $this->get_resolucion_x_id($resolu);
    $cuentares = $this->ds_caja[0][27];
    if($resolu == 0){
         if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
 if (isset($this->sc_temp_cotiza_hotel)) {$_SESSION['cotiza_hotel'] = $this->sc_temp_cotiza_hotel;}
 if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('blank_autorizado') . "/", $this->nm_location, "message?#?" . NM_encode_input('Lo sentimos. No hay parametros de facturación para la venta de contado.') . "?@?","_self", 440, 630, "ret_self");
 };
    }
     
      $nm_select = "SELECT res_electronica FROM factura_parametros WHERE id_factp=$resolu"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfe = array();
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
                        $this->dsfe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfe = false;
          $this->dsfe_erro = $this->Db->ErrorMsg();
      } 
;
    $FERSL = (!empty($this->dsfe )) ? $this->dsfe[0][0] : 0;
    
    
     
      $nm_select = "SELECT id_ptv FROM ptv WHERE (cajero = 
    (SELECT name FROM sec_users WHERE login='".$this->ds_caja[0][29] ."') and centro_costo = $this->sc_temp_usr_centrocostos) and id_caja_ptv > 0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cajx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cajx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cajx = false;
          $this->ds_cajx_erro = $this->Db->ErrorMsg();
      } 
;
    if(empty($this->ds_cajx ) and $this->ds_caja[0][29] != ""){
        $pagx = 0;
    }
    
     
      $nm_select = "SELECT (if(iva=1,COALESCE((select porcentaje/100 from tabla_iva where id=porce_iva_modelo),0),0)), iva FROM tipo_cuenta WHERE   
    id_t=".$data_caja[7]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->prmt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->prmt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->prmt = false;
          $this->prmt_erro = $this->Db->ErrorMsg();
      } 
;
    $tcuenta=$data_caja[7];

}elseif(!empty($this->ds_cajax[0][0])){
    
    $data_caja  = $this->ds_cajax[0];
    $printer    = $data_caja[2];
    $funciones 	= explode(";",$data_caja[0]);
	$idcedl 	= $data_caja[3];
    if(in_array("P", $funciones)){$editpre="";}
	if(in_array("DG", $funciones)){$dsctgen=1;}
	
	$caja_lista_precio = $data_caja[4]; 

    $delp = (in_array("X", $funciones)) ? "row_del2" : "row_del";
    $dall = (in_array("X", $funciones)) ? "btn_refresh2" : "btn_refresh";
    $vouc = (in_array("Q", $funciones)) ? 1 : 0;

    $pagx = 0;
    
     
      $nm_select = "SELECT (if(iva=1,COALESCE((select porcentaje/100 from tabla_iva where id=porce_iva_modelo),0),0)), iva FROM tipo_cuenta WHERE   
    id_t=".$data_caja[1]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->prmt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->prmt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->prmt = false;
          $this->prmt_erro = $this->Db->ErrorMsg();
      } 
;
    $tcuenta=$data_caja[1];
    
}else{
     if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
 if (isset($this->sc_temp_cotiza_hotel)) {$_SESSION['cotiza_hotel'] = $this->sc_temp_cotiza_hotel;}
 if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('blank_autorizado') . "/", $this->nm_location, "message?#?" . NM_encode_input('Lo sentimos. Usted no está autorizado para utilizar las funciones de caja.') . "?@?","_self", 440, 630, "ret_self");
 };
}

$porcp = (!empty($this->prmt )) ? $this->prmt[0][0] : 0;
$ivacp = (!empty($this->prmt )) ? $this->prmt[0][1] : 0;

$preciio = ($editpre == "") ? 1 : 0;
$hab_cant = (in_array("H", $funciones)) ? 1 : 0;
$hab_sm = (!in_array("SM", $funciones)) ? 1 : 0;
$descc = (!(in_array("M", $funciones))) ? 1 : 0;
$cantti = (!(in_array("H", $funciones))) ? 1 : 0;

$hab_uniids = in_array("HUM", $funciones) ? 1 : 0;
$saldo_x_sede_actual = in_array("SSA", $funciones) ? 1 : 0;

?>

<!DOCTYPE>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js" integrity="sha384-3ceskX3iaEnIogmQchP8opvBy3Mi7Ce34nWjpBIwVTHfGYWQS9jwHDVRnpKKHJg7" crossorigin="anonymous"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!--<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css" integrity="sha512-okE4owXD0kfXzgVXBzCDIiSSlpXn3tJbNodngsTnIYPJWjuYhtJ+qMoc0+WUwLHeOwns0wm57Ka903FqQKM1sA==" crossorigin="anonymous" referrerpolicy="no-referrer" >
<!--<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />-->

<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!--<link rel="stylesheet" href="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/bootstrap/3.3.7/css/bootstrap.min.css'); ?>">-->

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/bootstrap/3.3.7/js/bootstrap.min.js'); ?>"></script>-->

<script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/datatables/1.10.13/js/jquery.dataTables.min.js'); ?>"></script>-->

<script src="https://cdn.datatables.net/plug-ins/1.10.13/api/fnFilterClear.js"></script> 
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/datatables/plug-ins/1.10.13/api/fnFilterClear.js'); ?>"></script>-->

<script src="https://cdn.datatables.net/1.10.13/js/dataTables.bootstrap.min.js"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/datatables/1.10.13/js/dataTables.bootstrap.min.js'); ?>"></script>-->

<link rel="stylesheet" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css">
<!-- <link rel="stylesheet" href="/_lib/prod/third/font-awesome/css/all.min.css"> -->
<!--<link rel="stylesheet" href="/scriptcase/prod/third/font-awesome/css/all.min.css">
<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">-->

<!-- <link href="https://code.jquery.com/ui/1.12.0/themes/smoothness/jquery-ui.css" rel="stylesheet" > -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.min.css" integrity="sha512-+0Vhbu8sRUlg+R/NKgTv7ahM+szPDF10G6J5PcHb1tOrAaquZIUiKUV3TH16mi6fuH4NjvHqlok6ppBhR6Nxuw==" crossorigin="anonymous" referrerpolicy="no-referrer" >


<link href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css" rel="stylesheet">
<!--<link rel="stylesheet" href="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/datatables/1.10.13/css/jquery.dataTables.min.css'); ?>">-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
<!--<link rel="stylesheet" href="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css'); ?>">-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js'); ?>"></script>-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css" />
<!--<link rel="stylesheet" href="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/animate.css/3.5.2/animate.min.css'); ?>">-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.css" integrity="sha512-NvuRGlPf6cHpxQqBGnPe7fPoACpyrjhlSNeXVUY7BZAj1nNhuNpRBq3osC4yr2vswUEuHq2HtCsY2vfLNCndYA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.js" integrity="sha512-Z4QYNSc2DFv8LrhMEyarEP3rBkODBZT90RwUC7dYQYF29V4dfkh+8oYZHt0R6T3/KNv32/u0W6icGWUUk9V0jA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/limonte-sweetalert2/6.6.5/sweetalert2.min.js'); ?>"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.8.0/JsBarcode.all.min.js" integrity="sha256-Sn7Nc8AnxmGowdskGhw0MWxW5pndPzQ4B6LQukBttRM=" crossorigin="anonymous"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/jsbarcode/3.8.0/JsBarcode.all.min.js'); ?>"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/autonumeric/4.1.0/autoNumeric.min.js" integrity="sha256-1i9ngu0Ngx8mGl5baEWYIf0G1ls16HPMafbVlk6vYo0=" crossorigin="anonymous"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/autonumeric/4.1.0/autoNumeric.min.js'); ?>"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js" integrity="sha512-ZDSPMa/JM1D+7kdg2x3BsruQ6T/JpJo3jWDWkCZsP+5yVyp1KfESqLI+7RqB5k24F7p2cV7i2YHh/890y6P6Sw==" crossorigin="anonymous"></script>
<!--<script src="< ?php echo sc_url_library('prj', 'venta_librerias', 'contado/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js'); ?>"></script>-->

<!-- circle progress bar -->
<!--<link rel="stylesheet" href="< ?php echo sc_url_library('prj', 'css-circle', 'circle.css'); ?>">-->
    
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

<style>
    
    .select2-container {
        z-index: 99999;
    }
    
    *:not(i){
        font-family: 'Play', sans-serif !important;
    }

    #btnmae .btn-default {
        font-size: 110%;
        font-weight: bold;
        padding-left: 5px;
        padding-right: 5px;
    }

    
    .ui-menu-item .ui-menu-item-wrapper.ui-state-active {
        background: #6693bc !important;
        font-weight: bold !important;
        color: #ffffff !important;
    } 

    body{
        height: 100%;
    }

    .aiu{
        display:none;
    }

    .modal-dialog {
        width: 60%;
    }

    .table input[type=number]{
        width: 60%;
    }

    .disable{
        display: none !important;
    }

    .row-menu{
        width: 100%;
        background: white;
        padding: 0.4em 1em;
    }

    #main-content{
        height: 100%;
        display: flex;
        align-items: center;
        background: #f7f7f7;
    }

    .subcontent{
        margin: 0;
        width: 100%;
    }

    [class*="col-"]{
        padding: 0 0.5em;
        margin: 0;
    }


    #form_tipo_venta{
        width: 85%;
        margin: 10px auto;
    }

    #form_articulos{
        width: 30% !important;
        float: left;
    }

    #btn_search_art{
        float: right;
    }

    #form_articulos .form-group{
        width: 100% !important;
    }

    #form_articulos .form-group input{
        width: inherit !important;
    }

    #panel_form_articulo{
        display: block;
        float: left;
    }

    form{
        margin: 0;
    }

    form .form-group, #table-l{
        margin: 0;
        font-weight: bolder !important;
        font-size: 1.1em;
    }

    table tr.tr_detalle{
        font-size: 0.9em;
    }

    table tr.tr_detalle td button.btn{
        padding: 4px 4px;
    }

    #modalArticulo .modal-dialog{
        width: 95%;
    }

    #table-summary{
        font-size: 0.93em;
        font-weight: bold;
    }

    #detalles>tbody>tr>td{
        padding: 0 4px;
        vertical-align: inherit;
    }

    
    .edit:focus {
      background: darkturquoise;
    }

    .detalle_articulo tbody tr td{
        padding: 0 3px !important;
        vertical-align: inherit !important;
        font-size: 12px !important;
    }

    .detalle_articulo thead tr th{
        padding: 0 3px !important;
        vertical-align: inherit !important;
        font-size: 13px !important;
    }
	
	 documents3 tbody tr td{
        padding: 4px 12px !important;
        vertical-align: inherit !important;
        font-size: 14px !important;
        width: 1%;
        white-space: nowrap;
    }
	
	documents4 tbody tr td{
        padding: 4px 12px !important;
        vertical-align: inherit !important;
        font-size: 14px !important;
        width: 1%;
        white-space: nowrap;
    }

    table.dataTable thead th, table.dataTable thead td {
        font-size: 15px !important;
        padding: 0px 12px !important;
        border-bottom: 1px solid #111;
    }


    .detalle_panel{
        background: gray !important;
        padding: 0.7em !important;
    }

    #sec_detalles{
        display: flex;
        flex-direction: column;
    }

    #sec_detalles .detalles-venta-footer{
        display: flex;
        border-top: 1px solid #ebeff3;
        padding-top: 5px;
    }

    .control-info{
        display: flex;
        align-items: center;
        
        justify-content: space-between;
        padding: 0 5px;
         
    }

    .control-info .control-info-body{
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .control-info-body .control-info-badge{
            height: 8px;
            width: 8px;
            background: red;
            position: absolute;
            margin: 2px;
            border-radius: 50%;
            right: 0;
            background: none;
    }

    @keyframes notify_on {
      0% { transform: scale(1.1) }
      15% { scale(2) }
      30% { scale(3.5) }
      50%, { scale(5) }
      75% { scale(3.5) }
      90% { scale(2.7) }
      100% { scale(1) }
    }

    .notify_on{
        background: red !important;
        animation: notify_on 1s infinite;
    }

    .control-info .control-info-body > *{
        margin: 0 ;
    }

    li.list-cot-item .check_nota{
        position: relative !important;
    }

    .tag_success{
        padding: 0.1em;
        background: #23e277;
        color: white;
        text-align: center;
    }

    .tag_warning{
        padding: 0.1em;
        background: #dac146;
        color: white;
        text-align: center;
    }

    .tag_error{
        padding: 0.1em;
        background: #e2545a;
        color: white;
        text-align: center;
    }

    .control-info .control-info-icon{
            margin: 0 4px;
    }

    

    .flex-column{
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .flex-row{
        display: flex;
        justify-content: space-between;
    }

    .cliente-card > * {
        margin: 0.4em auto !important;
    }

    .cliente-card-header > * {
        margin: 0.1em auto !important;
    }

    .cliente-card-body{
        width: 80%;
    }

    .cliente-card ul.card-list-tags, .cliente-card ul.card-list-tags-col{
        list-style: none;
        padding: 0 1em;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    ul.card-list-tags li{
        font-size: 1.03em;
        border-radius: 0.5em;
        text-align: right;
    }

    ul.card-list-tags-col li{
        font-size: 1.03em;
        display: flex;
        flex-direction: row;
        items-align: center;
        justify-content: space-between;
        width: 100%;
    }

    .card-body-col{
        display: flex;
        flex-direction: column;
        padding: 0.2em 0.5em;
        width: 50% !important;
    }

    .card-body-col > *:not(.card-col-title){         
        width: 96%;
    }

    .card-body-col .card-col-title{
        margin-bottom: 0.5em;
        text-align: center;
        border-bottom: 1px solid gray;
        width: 100%;
    }

    #modalArticulo2 .modal-dialog{
        width: 80% !important;
        margin-top: 6px;
        margin-bottom: 0px;
    }

    #myModal .modal-body{
        padding: 15px 3em !important;
    }

    #myModal form span.help-block{
        margin: 0 !important;
    }

    #modalArticulo2 .modal-body{
        padding-bottom: 0 !important;
    }

    #table-summary>tbody>tr>td{
        padding: 3px;
        vertical-align: inherit;
    }

    #art_result{
        font-size: 0.93em !important;
    }

    #detalles tr td input{
        padding: 2px;
        width: 100%;
        width: 6em;
        font-size: auto;
        height: 1.5em !important;
    }

     #detalles tr td select{

    padding: 2px;

    width: 100%;

    font-size: auto;

    height: 1.6em !important;

  }

    #art_result_wrapper .row{
        margin: 0;
    }

    #art_result thead th {
        white-space: nowrap;
    }

    .scrollable{
        height: 60vh; 
        overflow-y: scroll;
        display: block;
        margin: 0;
        float: left;
        width: 100%;
    }
    .scrollable::-webkit-scrollbar {
        height: 4px;
        width: 4px;
    }

    .scrollable::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .scrollable::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .scrollable::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .scrollable-med{
        height: 60vh;
    }

    .scrollable-mini{
        height: 19.2em;
        overflow-y: scroll;
        display: block;
        margin: 0;
        float: left;
        width: 100%;
    }

    #modal_message{
        margin: 0 !important;
    }

    .btn_input{
        padding: 0.65em 0.5em;
    }

    .box-0{
        margin: 0.2em auto !important;
    }

    .br-down{
        border-radius: 0px 0px 20px 20px !important;
        box-shadow: 0px 5px 5px #ccc;
        margin-bottom: 5px;
    }

    .br-up{
        border-radius: 20px 20px 0px 0px !important;
        box-shadow: 0px -2px 5px #ccc;
        border-bottom: 1px solid #ccc;
    }

    .h-header{
        border-bottom: 1px solid gray;
        padding-bottom: 3px;
    }

    .box-0 > *{
        margin: 0;
    }

    
    ul.list-cot{
        padding: 0 1em;
        margin: 1em auto;
        height: 45%;
        overflow-y: auto;
    }

    ul{
        padding: 0 0.6em !important;
    }

    .text-success{
        color: #5cb85c;
    }

    li.list-cot-item{
        list-style: none;
        align-items: center;
        margin: 2px auto !important;
        padding: 0.5em;
        display: flex;
        justify-content: space-between;
        box-shadow: 0px 0px 1px;
    }

    .vencida{
        background: red !important;
    }

    .vigente{
        color: white !important;
        background: green !important;
    }


    li.list-cot-item *{
        margin: 0;
    }

    li.list-cot-item:hover{
        cursor: pointer;
        background: #f3f2f2;
    }

    [name*=cotizacion_cod]{
         float: right;
    }

    #modalPagar .modal-dialog{
        width: 80% !important;
    }

    #modalPagar .modal-footer{
        justify-content: space-between;
        padding: 15px;
        text-align: right;
        border-top: 1px solid #e5e5e5;
        display: flex;
        flex-direction: row;
        align-items: center;
    }

    #modalPagar .row{
        padding: 0 2em !important;
    }

    .cont_opcion_pago{
        margin: auto !important;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        flex-direction: row;
        height: 16em;
        overflow-y: auto;
        cursor: pointer;
    }


    table#pago_detalles tbody tr{
        font-size: 0.7em;
    }

    table#pago_detalles tbody tr [name=monto]{
        font-size: 1.3em;
    }

    .pago_detalles_container{
        position: relative;
    }

    .container-capa{
        background: white;
        position: absolute;
        height: 100%;
        width: 100%;
        z-index: 2;
        display: flex;
        flex-direction: column;
    }

    #detalles_anticipo{
        font-size: 1em;
        margin: 0;
    }

    #detalles_anticipo caption{
        font-size: 1.7em;
    }

    #detalles_anticipo tbody tr > td{
        padding: 0.3em;
    }

    #pago_anticipos{
        background: white;
        box-shadow: 0px 2px 3px lightgray;
    }

    #anticipos_panel{
        padding: 0.3em 0;
        background: lightgray;
    }

    #notas_panel{
        padding: 0.3em 0;
        background: lightgray;
    }

    .container-resume{
        padding: 0.1 0.7em;
        background: #adaaaa;
        color: white;
    }

    .tot_panel{
        margin: 0;
    }

    .panel_summary{
        width: 70%;
        height: 5em;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .box-anticipo-nc {
        background: green !important;
        color: white !important;
        padding: 5px !important;
        font-weight: bold !important;
    }

    #aPagar{
        color: green;
        font-weight: bold;
    }

    #pago_cambio{
        color: blue;
    }

    #pago_pendiente{
        color: red;
    }

    .panel_summary *{
        margin: 0;
    }

    .opcion_pago.selected{
        background: #33ff00;
    }

    .opcion_pago.selected_multi{
        background: #ffb100;
    }

    .opcion_pago{
        background: #ccc;
        margin: 3px 3px;
        width: 11em;
        padding: 0.8em 0.4em;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        height: 3.4em;
        justify-content: center;
    }

    .opcion_pago > *{
        margin: 0;
    }

    .opcion_pago h5{
        font-weight: bold;
    }

    .opcion_pago h6{
        font-size: 0.77em;
    }

    #cotizacion_save{
        background: #e8e6e6;
        padding: 0.2em 1em;
        border-radius: 1em;
        float: right;
    }

    .changed{
        background: #fbe286 !important;
    }

    .saved{
        background: #78f9a0 !important;
    }

    #loading{
        float: right;
        font-size: 1.1em;
        font-weight: 900;
    }

    td.details-control {
        background: url('https://www.iconninja.com/files/128/166/560/plus-icon.png') no-repeat center center !important;
        cursor: pointer;
        background-size: 24px 24px !important;
        background-color: #d4d4d4 !important;
    }
    tr.shown td.details-control {
        background: url('https://www.iconninja.com/files/517/304/1000/less-minus-icon.png') no-repeat center center !important;
        background-size: 24px 24px !important;
        background-color: #d4d4d4 !important;
        cursor: pointer;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0 !important;
        margin-left: 0 !important;
    }


    .datatable_style{
        background: red !important;
    }

    #art_result_filter{
        width: 100%;
    }


    #art_result_filter > label{
        width: 100% !important;
    }

    #art_result_filter input{
        width: 76% !important;
    }

    .cont_filter{
        display: flex;
        justify-content: space-between;
    }

    .cont_filter > div{
        width: 30% !important;
    }

    .detail_panel{
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1em 2em !important;
    }

    form legend{
        margin: 4px auto !important;
    }

    form fieldset .row{
        margin: 0px !important;
    }

    input[type=number]::-webkit-outer-spin-button,

    input[type=number]::-webkit-inner-spin-button {

        -webkit-appearance: none;

        margin: 0;
    }

    input[type=number] {
        -moz-appearance:textfield;
    }

    input[type=date]::-webkit-outer-spin-button,

    input[type=date]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=date] {
        -moz-appearance:textfield;
    }

    @media (min-device-width: 1500px) and (max-device-width: 3000px){
        .subcontent{
            height: 95% !important;
        }

        .subcontent > div[class*="col-"]{
            height: 100% !important;
        }

        .subcontent > div:first-child{
            font-size: 1.3em !important;
        }

        table tr.tr_detalle{
            font-size: 0.9em !important;
        }

        .scrollable{
            height: 60vh !important;
        }

        .scrollable-med{
            height: 60vh;
        }

    }

    @media (max-width: 1000px){
        #main-content{
            display: initial !important;
        }

    }

    @media (max-width: 600px){

        #modalPagar .modal-dialog{
            width: 95% !important;
        }
         .panel_summary{
            width: 60% !important;
        }

        .panel_summary h3{
            font-size: 14px !important;
        }

        .modal-dialog {
            width: 100% !important;
        }

        #modalArticulo2 .modal-dialog {
            width: 100% !important;
        }
        
        #modalCotizacion2 .modal-dialog {
            width: 100% !important;
        }

        #modalCotizacion .modal-dialog {
            max-width: 100% !important;
        }

    }
    
    #modalCotizacion2 .modal-dialog{
        width: 80% !important;
        margin-top: 6px;
        margin-bottom: 0px;
    }

    #modalCotizacion2 .modal-body{
        padding-bottom: 0 !important;
    }

    .modal-backdrop{
        background-color:transparent !important;
    }
    .modal-backdrop.in {
        opacity: 1 !important;
    }

    #ui-id-4 { height: 300px !important; overflow-y: auto !important; overflow-x: hidden !important;}
    #ui-id-4::-webkit-scrollbar {
      height: 4px;
      width: 4px;
    }

    #ui-id-4::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    #ui-id-4::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 10px;
    }

    #ui-id-4::-webkit-scrollbar-thumb:hover {
      background: #555;
    }

    ul.ui-autocomplete {
        z-index: 99999 !important;
        padding: 0px !important;
    }

    .row_refresh2, .row_refresh, .row_del{
        padding: 6px 4px !important;
    }

    #detalles thead tr th {
        padding: 6px 4px !important;
    }

    .jconfirm{
         z-index: 9999 !important;
    }
    
    .fecha-input {
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 100%; 
        padding: 5px;
        cursor: pointer;
    }

    .container-flex {
        -ms-box-orient: horizontal;
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -moz-flex;
        display: -webkit-flex;
        display: flex;
    }
    .space-between { 
        justify-content: space-between; 
    } 
    
    .row-reverse    { 
      -webkit-flex-direction: row-reverse; 
      flex-direction: row-reverse;
    }
    
    .row-wrap {
        flex-flow: row wrap;
    }
    
    
    .float-left {
        float: left !important;
    }
    
    .float-right {
        float: right !important;
    }
    
    .w-30 {
        width: 30% !important;
    }
    
    .m-5 {
        margin: 5px !important;
    }
    
    .mr-5 {
        margin-right: 5px !important;
    }
    
    .mb-5 {
        margin-bottom: 5px !important;
    }
    
    .mb-0 {
        margin-bottom: 0px !important;
    }
    
    .mt-5 {
        margin-top: 5px !important;
    }
    
    .mx-5 {
        margin-left: 5px !important;
        margin-right: 5px !important;
    }
    
    .pl-5 {
        padding-left: 5px !important;
    }
    
    .pr-5 {
        padding-right: 5px !important;
    }
    
    .px-5 {
        padding-left: 5px !important;
        padding-right: 5px !important;
    }
    
    .p-0 {
        padding: 0px !important;
    }
    
    .px-0 {
        padding-left: 0px !important;
        padding-right: 0px !important;
    }
    
    .py-0 {
        padding-top: 0px !important;
        padding-bottom: 0px !important;
    }
    
    .no-form-control {
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        font-size: 1.1em !important;
    }
    
    .fw-100 {
        font-weight: 100 !important;
    }

    .fw-700 {
        font-weight: 700 !important;
    }
    
    .fs-2 {
        font-size: 2em !important;
    }
    
    .fs-1-4 {
        font-size: 1.4em !important;
    }
    
    .h-1-4 {
        height: 1.4em !important;
    }
    
    .progress-meta {
        width: 100px; 
        height: 32px; 
        background-color: #fff; 
        border: 1px solid #ccc;
    }
    
    .progress-bar-meta {
        line-height: 32px; 
        font-size: 13px; 
        color: #2d2d2d; 
        font-weight: 600;
    }
    .thead-blue {
        background: #339ef5;
        color: #fff;
    }
    .card-venta {
        background: #fff;
        padding: 5px;
        border-radius: .25rem;
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
    }
    .bg-default {
        background: #ebeff3 !important;
    }
    .text-white {
        color: #fff !important;
    }
    .thead-blue {
        background-color: #339ef5;
        color: #fff;
        border-color: #454d55;
    }
    .showexi{
        cursor: pointer;
    }
    .badge-light {
        color: #545454 !important;
        background-color: #FFFFFF !important;
    }
    .badge-red {
        background-color: #d9534f !important;
    }
    .badge-orange {
        background-color: #f0ad4e !important;
    }
    .badge-green {
        background-color: #5cb85c !important;
    }
    .swal2-wide{
        width:370px !important;
    }
    .swal2-popup {
        font-size: 1.1em !important;
    }
	
	.text-tachado {
	  text-decoration: line-through !important;
	}

</style>
</head>
<body>
<section class="container-fluid bg-default" id="main-content">
    <div class="row subcontent card-venta">
        <!-- Columna panel cotizacion -->
        <div class="col-sm-3 col-lg-3 col-md-3 hide">
            <div class="row-menu br-down">
                <h4 class="h-header auiii" style="margin: 0px;">RESUMEN</h4>
                <table id="table-summary" class="table table-striped" style="margin-bottom: 5px !important;">
                    <tr><td>Items</td><td name="tot_cant">0.00</td></tr>
                    <tr><td>Subtotal</td><td name="tot_sub">$0.00</td></tr>
                    <tr><td>Descuento</td><td name="tot_desc">$0.00</td></tr>
                    <tr class="verr aiu"><td>Administracion</td><td name="tot_adm">$0.00</td></tr>
                    <tr class="verr aiu"><td>Imprevistos</td><td name="tot_imp">$0.00</td></tr>
                    <tr class="verr aiu"><td>Utilidad</td><td name="tot_uti">$0.00</td></tr>
                    <tr class="verr aiu"><td>Iva AIU (+)</td><td name="tot_iva_aiu">$0.00</td></tr>
                    <tr><td>Iva (+) </td><td name="tot_iva">$0.00</td></tr>
                    <tr class="espp"><td>Imp. Consumo</td><td name="tot_impo">$0.00</td></tr>
                    <tr class="espp"><td>Otros Imp.</td><td name="tot_impo2">$0.00</td></tr>
                    <tr><td>Rete Fuente (-)</td><td name="tot_retef">$0.00</td></tr>
                    <tr><td>Rete IVA (-)</td><td name="tot_reteiv">$0.00</td></tr>
                    <tr><td>Rete ICA (-)</td><td name="tot_reteic">$0.00</td></tr>
                    <tr><td>Otros Dsto (-)</td><td name="t_otrdsto">$0.00</td></tr>
                    <tr><td>Otros Dscto (-)</td><td name="t_otrdsto2">$0.00</td></tr>
                    <tr><td>TOTAL</td><td name="tot">$0.00</td></tr>
                </table>
            </div>
            
        </div>
        <!-- Columna panel articulos -->
        <div class="col-sm-12 col-lg-12 col-md-12">
            <section id="sec_detalles">
                <div class="row-menu detalles-venta-header px-0" id="panel_form_cliente">
                    <form id="cotizacion" class="w-30 float-left mr-5">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="cedula" id="cedula" placeholder="Ingrese N° identificación / nombre" required>
                                <datalist id="datalist_cedula"></datalist>
                              <span class="input-group-btn">
                                  <button title="Cambiar Cliente" type="button" id="camcli" class="btn btn-default btn_input" disabled><i class="fa fa-users" aria-hidden="true" ></i></button>
                                <button title="Agregar Cliente" type="button" id="btn_new_client" class="btn btn-default btn_input" data-toggle="modal" data-target="#myModal" data-backdrop='static'><i class="fa fa-user-plus" aria-hidden="true"></i></button>

                              </span>
                            </div>
                        </div>
                        <!--<div class="form-group">
                            <button type="submit" class="btn btn-default" style="display:none">Confirm identity</button>
                        </div>-->
                    </form>
                    <div id="up-detalle-cliente" class="form-inline float-left hide">
                        <div class="form-group">
                            <label class="fw-100">Tipo cliente:</label>
                            <span id="type_client" class="form-control no-form-control pl-5 fw-700" readonly></span>
                        </div>
                        <div class="form-group">
                            <label class="fw-100">NIT/CC:</label>
                            <span id="name_client" class="form-control no-form-control pl-5 fw-700" readonly></span>
                        </div>
                    </div>
                    <div  class="form-inline float-left">
                        <div class="form-group">
                            <input type="text" class="form-control" name="upcot" id="upcot" placeholder="Cargar Cotizacion" autocomplete="off" style="width: 70%;">
                        </div>
                    </div>
                    <div class="form-inline float-right">
                        <div class="form-group">
                            <label>Cant:</label>
                            <span class="form-control no-form-control text-success py-0 fw-700 fs-2 pr-5" readonly id="up-cant-total">0.00</span>
                        </div>
                    </div>
                </div>
                <div class="row-menu detalles-venta-header px-0" id="panel_form_articulos">
                    <!-- FORM ARTICULO -->
                    <form class="form-inline mr-5 disable" id="form_articulos">
                      <div class="form-group">
                        <input type="text" class="form-control" name="code_bar" id="code_bar" placeholder="Buscar artículo ..." list="list_arti">
                      </div>
                      <!--<div class="form-group">
                          <button type="submit" class="btn btn-default" style="display:none">Confirm identity</button>
                      </div>-->
                    </form>
                    
                    <div class="btn-group float-left mr-5">
                        <button 
                            id="artmodal" 
                            type="button" 
                            class="btn btn-default dropdown-toggle" title="Ver articulos (F8)">
                            <i class="fa fa-search" aria-hidden="true" style="font-size: 20px;"></i>
                        </button>
                    </div>
                    
                    <div class="btn-group float-left" role="group" aria-label="...">
                            <?php
                                if(isset($funciones) and (count($funciones) > 1)){
                                    $li_list = "";
                                    echo '<div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="ÚLTIMA COTIZACION (F7)" >Cotización <span class="caret"></span></button><ul class="dropdown-menu" style="height: 30px; cursor: pointer;">';
                                    foreach($funciones as $fun){
                                        switch($fun){
                                            case 'U':
                                                $li_list .= '<li><a id="btn_actualizar_cot" class="disable"><i class="fa fa-save" aria-hidden="true"></i> Actualizar </a></li>';
                                            break;
                                            case 'C':
                                                $li_list .= '<li><a id="btn_cotizar"><i class="fa fa-print" aria-hidden="true"></i> Generar </a></li>';
                                            break;
                                        }
                                    }
                                    echo "$li_list</ul></div>";
                                }else{
                                    echo '<div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Cotización <span class="caret"></span></button disabled></div>';
                                }

                                if(isset($funciones) and (count($funciones) > 1)){
                                    $li_list = "";
                                    echo '<div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="ÚLTIMA REMISION (F6)"> Remision <span class="caret"></span></button><ul class="dropdown-menu" style="height: 90px; cursor: pointer;">';
                                    foreach($funciones as $fun){
                                        switch($fun){
                                            case 'CR':
                                                $li_list .= '<li><a data-toggle="modal" href="#modalCotizacion2" id="docrem" title="Ver Remisiones (F10)"><i class="far fa-file-word" aria-hidden="true" ></i> Remisiones </a></li>';
                                            break;
                                            case 'EC':
                                                $li_list .= '<li><a id="fac_pro" class="disable" ><i class="fas fa-cash-register" aria-hidden="true"></i> Facturar </a></li>';
                                                $li_list .= '<li><a id="btn_remisionar"><i class="fa fa-print" aria-hidden="true"></i> Generar </a></li>';

                                            break;
                                        }
                                    }
                                    echo "$li_list</ul></div>";
                                }else{
                                    echo '<div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Remision <span class="caret"></span></button disabled></div>';
                                }
                            ?>
                        <?php
                            if(isset($funciones)){
                                if(in_array("S",$funciones)){
                                    echo '<div class="btn-group"><button id="docsmodal" title="Ver Docuemntos (F9)" type="button" class="btn btn-default dropdown-toggle" data-toggle="modal" data-target="#modalCotizacion" aria-expanded="false"><i class="fa fa-file-text-o" aria-hidden="true"></i> Documentos</button></div>';
                                }
                            }
                        ?>
                    </div>
					<?php
						if(in_array("OC",$funciones)){
							echo '<div class="btn-group float-left mr-5"><button id="ord_ref" type="button" class="btn btn-default " title="Orden Compra"><i class="fa fa-book" aria-hidden="true" style="font-size: 20px;"></i></button></div>';
							
						}

						if(in_array("LF",$funciones) and $caja_fisica > 0){
							echo '<div class="btn-group float-left mr-5"><button id="factmodal" type="button" class="btn btn-default dropdown-toggle" title="Facturas"><i class="fa fa-file-alt" aria-hidden="true" style="font-size: 20px;"></i></button></div>';
							
						}

						if($caja_fisica > 0){
							echo '<div class="btn-group float-left mr-5"><button id="consigmodal" type="button" class="btn btn-default dropdown-toggle" title="Consignaciones"><i class="fa fa-file-invoice-dollar" aria-hidden="true" style="font-size: 20px;"></i></button></div>';
							
						}
					?>
                    <div class="form-inline float-right">
                        <div class="form-group">
                            <label>Total:</label>
                            <span id="up-valor-total" class="form-control no-form-control text-success py-0 fw-700 fs-2 pr-5" readonly>$0.00</span>
                        </div>
                    </div>
                    <p id="loading" class="float-left disable">
                        <i class="fa fa-spinner fa-spin fs-1-4 mx-5 mt-5" aria-hidden="true"></i>
                    </p>
                    <h4 name="cotizacion_cod" class="float-left mx-5" style="line-height: 11px;"></h4>
                    <h5 id="cotizacion_save" class="float-left disable"></h5>
                    <h5 style="display:none;" id="mastercode" class="float-left"><svg id="barcode"></svg></h5>
                </div>

                <!--- TABLA DE RESULTADOS -->
                <div id="inbox2" class="scrollable detalles-venta-body">
                    <table class="table table-striped" id="detalles">
                        <colgroup>
                            <col style="">
                            <col style="width: 44%">
                            <col style="width: 7%">
                            <col>
                            <col>
                            <col>
                            <col>
                            <col>
                            <col>
                            <col style="width: 11%;">
                            <col >
                        </colgroup>
                        <thead class="thead-blue">
                        <tr>
                            <th>REF</th>
                            <th>NOMBRE</th>
                            <th title="Unidad de Presentacion">UNID</th>
                            <th>IVA</th>
                            <th>PRECIO</th>
                            <th>EXIST</th>
                            <th>CANT</th>
                            <th></th>
                            <th title="Unidad de Presentacion">DSCTO</th>
                            <th>TOTAL</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                
                <!-- START NEW DESING DEIVERJC -->
                <div class="row-menu container-flex row-wrap space-between py-0 thead-blue" id="panel_imps_cliente">
                        <div class="text-center">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">SUBTOTAL</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-subtotal">$0.00</span>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">DSCTO</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-descuento">$0.00</span>
                            </div>
                        </div>

                        <!-- START AIU -->
                        <div class="text-center verr aiu">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100" title="Administración">AIU (A)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-adm">$0.00</span>
                            </div>
                        </div>
                        <div class="text-center verr aiu">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100" title="Imprevistos">AIU (I)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-imp">$0.00</span>
                            </div>
                        </div>
                        <div class="text-center verr aiu">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100" title="Utilidad">AIU (U)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-uti">$0.00</span>
                            </div>
                        </div>
                        <div class="text-center verr aiu">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">IVA AIU (+)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-iva-aiu">$0.00</span>
                            </div>
                        </div>
                        <!-- END AIU -->

                        <div class="text-center">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">IVA (+)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-iva-mas">$0.00</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">INC</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-imp-consumo">$0.00</span>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">OTROS IMP</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-otros-imp">$0.00</span>
                            </div>
                        </div>

                        <!-- START RETE -->
                        <div id="block-rete-fuente" class="text-center hide">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">RTE FTE (-)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-rete-fuente">$0.00</span>
                            </div>
                        </div>
                        <div id="block-rete-iva" class="text-center hide">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">RTE IVA (-)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-rete-iva">$0.00</span>
                            </div>
                        </div>
                        <div id="block-rete-ica" class="text-center hide">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">RTE ICA (-)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-rete-ica">$0.00</span>
                            </div>
                        </div>
                        <!-- END RETE -->

                        <div class="text-center">
                            <div class="form-group mb-0">
                                <label class="mb-0 fw-100">OTROS DSCTO (-)</label>
                                <span class="form-control no-form-control fw-700 px-5 py-0 text-white h-1-4" readonly id="up-otros-dsto">$0.00</span>
                            </div>
                        </div>        
                    </div>
                <!-- END NEW DESING DEIVERJC -->

                <!-- FOOTER DE ARTICULOS  -->
                <div class="detalles-venta-footer space-between">
                    
                    <!-- START NEW DESING DEIVERJC -->
                    <!-- OPCIONES PRINCIPALES -->
                    <div id="btnmae" class="w-30"> <!-- btn-group  role="group" aria-label="..." -->
                        <div class="btn-group">
                        <?php 
                        $cajero["es"] = false;
                        $cajero["vigencia"] = "false";
                        $cajero["message"] = '';

                        if(!empty($this->ds_caja )){
                            $cajero["es"] = true;
                            if($data_resolucion["vigente"] == true){
                                $cajero["vigencia"] = "true";
                            }else{

                                $cajero["vigencia"] = "false";
                                if($data_resolucion["vencida_conse"] == true){
                                    $cajero["message"] = "No está apto para facturar: ¡Ha excedido el limite del rango proporcionado por la resolución!";
                                }
                                if($data_resolucion["vencida_fecha"] == true){
                                    $cajero["message"] = "No está apto para facturar: ¡La vigencia de la resolución ha caducado o no hay resolución aplicable para facturación!";
                                }

                            }
                            if(in_array("F", $funciones) and $pagx == 1){
                                echo '<button type="button" class="btn btn-default btn-lg btn-success" id="btnModalPagar" title="Pagar (F2)" disabled><i class="fas fa-credit-card"></i> Pagar </button>';  
                            }
                        }else{
                            $cajero["vigencia"] = "false";
                            $cajero["message"] = "No es cajero";
                        }
                        ?>

                        <button type="button" id="<?php echo $dall;?>" class="btn btn-default btn-lg btn-danger"><i class="fas fa-window-close" aria-hidden="true"></i> Cancelar </button>
                        <button type="button" id="btn_print" class="btn btn-default btn-lg btn-warning" disabled><i class="fa fa-print" aria-hidden="true"></i> Imp. </button>
                        </div>
                        
                        <button class="btn btn-info" onClick="newVenta()" title="ABRIR NUEVA PESTAÑA PARA VENTA (ctrl + i)"><i class="fas fa-plus-circle" style="font-size: 28px;"></i></button>
                    </div>
                    <!-- END NEW DESING DEIVERJC -->

                    <div class="container-flex space-between">
                        <div class="control-info" title="DETALLES CLIENTE">
                            <div class="control-info-body">
                                <button type="button disable" class="btn btn-primary" id="btn_cliente_det" disabled>
                                    <i class="far fa-id-card fs-1-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="control-info" title="AGREGAR OBSERVACIÓN">
                            <div class="control-info-body">
                                <button type="button" class="btn btn-primary" id="btn_add_obs">
                                    <i class="far fa-comment-alt fs-1-4"></i>
                                </button>
                            </div>
                        </div>
                        <?php if(in_array('J',$funciones)): ?>
                            <div class="control-info" title="FECHA DE FACTURA">
                                <div class="control-info-body">
									<!-- date('Y-m-d',strtotime(date('Y-m-d').'- 10 days'));  --> 
                                    <p><input id="fecha_fact" type="date" max="<?php echo date('Y-m-d'); ?>" onkeydown="return false" name="fecha_fact" class="fecha-input"></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if(in_array('Z',$funciones)): ?>
                            <div class="control-info">
                                <div class="control-info-body">
                                    <div class="control-info-badge" id="badge_seriales"></div>
                                    <button type="button disable" class="btn btn-default" id="btn_serializar" title="Solicitar seriales">
                                        <i class="fa fa-tags fs-1-4" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ( $this->has_indicador_ventas($this->sc_temp_usr_centrocostos) ): ?>
                            <?php $meta = $this->get_porcentaje_meta_diaria($this->sc_temp_usr_centrocostos); ?>
                        
                            <div class="control-info" title="META DIARIA">
                                <div class="control-info-body">
                                    
                                    <div class="progress progress-meta">
                                      <div 
                                           class="progress-bar progress-bar-meta px-5 <?php echo $meta['color']; ?>" 
                                           role="progressbar" 
                                           aria-valuenow="<?php echo $meta['porcentaje']; ?>" 
                                           aria-valuemin="0" 
                                           aria-valuemax="100" 
                                           style="width:<?php echo $meta['numero']; ?>%;">
                                        <?php echo $meta['porcentaje']; ?>%
                                      </div>
                                    </div>

                                </div>
                            </div>
                        
                        <?php endif; ?>
                    </div>
                    
                    <div class="container-flex space-between">
                        <?php
                             
      $nm_select = "
                                SELECT 
                                    sigla, (SELECT CONCAT(primer_nombre,' ',primer_apellido) FROM empleados WHERE id_t = cajero),
                                    tipo_cuenta
                                FROM ptv 
                                WHERE 
                                    estado = 1 and
                                    centro_costo = $this->sc_temp_usr_centrocostos and 
                                    cajero = (SELECT name FROM sec_users WHERE login='$this->sc_temp_usr_login')
                            "; 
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

							$tipo_cuenta_usuario = 0;

							if (empty($this->ds_cajero )) {
								 
      $nm_select = "SELECT parametro FROM sec_users WHERE login='$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_parametro = array();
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
                        $this->ds_parametro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_parametro = false;
          $this->ds_parametro_erro = $this->Db->ErrorMsg();
      } 
;
								$tipo_cuenta_usuario = !empty($this->ds_parametro ) ? $this->ds_parametro[0][0] : 0;
							}

                            $caja_nombre = (!empty($this->ds_cajero )) ? $this->ds_cajero[0][0] : "Sin caja" ;
                            $cajero_nombre = (!empty($this->ds_cajero )) ? $this->ds_cajero[0][1] : "No encontrado" ;
                            $tipo_cuenta = (!empty($this->ds_cajero )) ? $this->ds_cajero[0][2] : $tipo_cuenta_usuario ;
                        ?>
                        <!-- informacion de la ultima factura -->
                        <?php 
                            
							$fecha_hoy = date("Y-m-d");
							$fecha_manana = date('Y-m-d', strtotime('+1 day'));

                             
      $nm_select = "
                                SELECT 
									doc_factura, 
									TIME(fecha_fact) 
                                FROM 
									factura_caja 
                                WHERE
									(fecha_fact >= '".$fecha_hoy." 00:00:00' AND fecha_fact < '".$fecha_manana." 00:00:00') AND 
									centrocost = $this->sc_temp_usr_centrocostos AND 
                                    usuario = '$this->sc_temp_usr_login' AND 
                                    tipo_venta = 1
								ORDER BY id_t DESC 
								LIMIT 1
                            "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_last_fac = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->sc_last_fac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->sc_last_fac = false;
          $this->sc_last_fac_erro = $this->Db->ErrorMsg();
      } 
;

                            if (!empty($this->sc_last_fac )) {
                                $ultima_factura = "<strong>".$this->sc_last_fac[0][0]."</strong> | <small> ".$this->sc_last_fac[0][1]." </small>";
                            } else {
                                $ultima_factura = "<strong>Ninguna HOY</strong>";
                            }
                        ?>
                        
                        <div class="control-info" title="ÚLTIMA FACTURA (F4)">
                            <div class="control-info-body">
                                <span>Ultima Factura</span>
                                <?php echo "<strong>$ultima_factura</strong>"; ?>
                            </div>
                        </div>

                        <div class="control-info">
                            <div class="control-info-body" title="CAJERO">
                                <span><?php echo $caja_nombre; ?></span>
                                <?php echo "<strong>$cajero_nombre</strong>"; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <br>

    <!-- MODALES -->

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body">
                <form class="form-horizontal" id="form_new_client" action="#">
                  <fieldset>
                      <legend>CREAR CLIENTE</legend>
                  <div class="row">
                    <div class="col-sm-5">
                          <label class="control-label" for="type_id">Tipo de identificación</label>
                          <select id="type_id" class="form-control selectpicker input-sm" name="type_id" required></select>
                    </div>
                    <div class="col-sm-7">
                        <label class="control-label" for="number_id">Identificación</label>
                          <input class="form-control input-sm" type="number" id="number_id" name="number_id" required>
                        <span id="help_cedula" class="help-block" style="display:none;">Validación de usuarios</span>
                    </div>
                  </div>
                <div class="row">
                    <div class="col-sm-4">
                    <label class="control-label" for="cliente_cuenta">Tipo de cuenta</label>
                     <?php 
                         
      $nm_select = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 
                        FROM relacion_tcuenta_tmovimiento where movimiento = 16 ORDER BY tipo_cuenta = $tipo_cuenta DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
                        if(!empty($this->ds_cuentas )){
                            echo '<select id="cliente_cuenta" class="form-control selectpicker input-sm" name="cliente_cuenta" required>';
                            foreach($this->ds_cuentas  as $cuenta){
                                echo "<option value='".$cuenta[0]."'>".$cuenta[1]."</option>";
                            }
                            echo '</select>';

                        }else{
                            echo '<select id="cliente_cuenta" class="form-control selectpicker input-sm" name="cliente_cuenta" required disabled>';
                            echo "<option value='0'>NO EXISTEN CUENTAS</option>";
                            echo '</select>';
                        }
                     ?>
                    </div>
                    <div class="col-sm-4">
                    <label class="control-label" for="cliente_tipo">Tipo de cliente</label>
                     <?php 
                         
      $nm_select = "SELECT id, nombre FROM nom_lista_precios_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipoc = array();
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
                        $this->ds_tipoc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipoc = false;
          $this->ds_tipoc_erro = $this->Db->ErrorMsg();
      } 
;
                        if(!empty($this->ds_tipoc )){
                            echo '<select id="cliente_tipo" class="form-control selectpicker input-sm" name="cliente_tipo" required>';
                            echo "<option value=''></option>";
                            foreach($this->ds_tipoc  as $tipos){
                                echo "<option value='".$tipos[0]."'>".$tipos[1]."</option>";
                            }
                            echo '</select>';

                        }else{
                            echo '<select id="cliente_tipo" class="form-control selectpicker input-sm" name="cliente_tipo" required disabled>';
                            echo "<option value='0'>NO EXISTEN TIPOS</option>";
                            echo '</select>';
                        }
                     ?>
                    </div>
                    <div class="col-sm-4">
                    <label class="control-label" for="cliente_regimen">Régimen</label>
                     <?php 
                         
      $nm_select = "SELECT id, descripcion FROM regimen ORDER BY id = 2 DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_regimen = array();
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
                        $this->ds_regimen[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_regimen = false;
          $this->ds_regimen_erro = $this->Db->ErrorMsg();
      } 
;
                        if(!empty($this->ds_regimen )){
                            echo '<select id="cliente_regimen" class="form-control selectpicker input-sm" name="cliente_regimen" required>';
                            foreach($this->ds_regimen  as $regi){
                                echo "<option value='".$regi[0]."'>".$regi[1]."</option>";
                            }
                            echo '</select>';

                        }else{
                            echo '<select id="cliente_regimen" class="form-control selectpicker input-sm" name="cliente_regimen" required disabled>';
                            echo "<option value='0'>NO EXISTEN CUENTAS</option>";
                            echo '</select>';
                        }
                     ?>
                    </div>
                </div>
                 <div class="row razon_c">
                    <div class="col-sm-6">
                      <label class="control-label" for="primer_nombre">Primer nombre</label>
                      <input class="form-control input-sm" type="text" id="primer_nombre" name="primer_nombre" required>
                    </div>
                    <div class="col-sm-6">
                    <label class="control-label" for="segundo_nombre">Segundo nombre</label>
                      <input class="form-control input-sm" type="text" id="segundo_nombre" name="segundo_nombre">
                    </div>
                  </div>

                    <div class="row razon_c">
                        <div class="col-sm-6">
                          <label class="control-label" for="primer_nombre">Primer apellido</label>
                          <input class="form-control input-sm" type="text" id="primer_apellido" name="primer_apellido" required>
                        </div>
                        <div class="col-sm-6">
                        <label class="control-label" for="segundo_nombre">Segundo apellido</label>
                          <input class="form-control input-sm" type="text" id="segundo_apellido" name="segundo_apellido">
                        </div>
                    </div>
                  <div class="row razon_e disable">
                    <div class="col-sm-12">
                      <label class="control-label" for="razon_empresa">Razón social</label>
                      <input class="form-control input-sm" type="text" id="razon_empresa" name="razon_empresa">
                    </div>
                  </div>
                  <div class="row razon_e ">
                    <div class="col-sm-12">
                      <label class="control-label" for="razon_empresa">Nombre Comercial</label>
                      <input class="form-control input-sm" type="text" id="nom_comer" name="nom_comer">
                    </div>
                  </div>
                </fieldset>
                    <fieldset>
                      <legend>Información de contacto</legend>
                  <div class="row">
                    <div class="col-sm-3">
                      <label class="control-label" for="telefono">Teléfono</label>
                      <input class="form-control input-sm" type="text" id="telefono" name="telefono" >
                    </div>
                    <div class="col-sm-3">
                      <label class="control-label" for="celular">Celular</label>
                      <input class="form-control input-sm" type="text" id="celular" name="celular" value="3" >
                    </div>
                    <div class="col-sm-6">
                    <label class="control-label" for="email">Email</label>
                      <input class="form-control input-sm" type="mail" id="email" name="email">
                    </div>
                  </div>

                 <div class="row">
                    <div class="col-sm-12">
                      <label class="control-label" for="direccion">Dirección</label>
                      <input class="form-control input-sm" type="text" id="direccion" name="direccion" value="C" required>
                    </div>
                  </div>


                </fieldset>
                    <input type="submit" style="display:none;" id="btn_submit_client">
                </form>
              <script>
                  $(function(){
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../blank_service_POS/index.php',
                            data: {funcion: "getTypeID"},
                            success: function(res){
                                var tipos = res.data;
                                tipos.forEach(function(T){
                                    var selector = '<option value="'+T[0]+'">'+T[1]+'</option>';
                                    $("#form_new_client #type_id").append($(selector));
                                });
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                if (jqXHR.status === 0) {
                                    Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                } else if (jqXHR.status == 404) {
                                    Swal.fire("Error!","Pagina no encontrada");
                                } else if (jqXHR.status == 500) {
                                    Swal.fire("Error!","Error interno del servidor");
                                } else if (textStatus === 'timeout') {
                                    Swal.fire("Error!","Error tiempo de espera.");
                                } else if (textStatus === 'abort') {
                                    Swal.fire("Error!","Error peticion abortada.");
                                } else {
                                    Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                }   
                            }
                        });

                  });

              </script>
              <script>
              </script>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btn-save-client">Registrar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL CODIGO COTIZACION -->
    <div class="modal fade" id="modalCotizacion" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body">
              <!-- form codigo -->
              <form id="form-codigo" class="form-horizontal">
                  <div class="container">
                      <div class="row">
                          <div class="col-md-6">
                            <h4> Ingrese el codigo del documento o identificación del tercero </h4>
                            <div class="input-group">
                                <input type="text" class="form-control" name="codcot" id="codcot" placeholder="Ingrese aqui" autofocus required>
                              <span class="input-group-btn"> 
                                 <button id="btn_limpiar_cot" title="Limpiar busqueda" type="reset" class="btn btn-default btn_input" ><i class="fas fa-window-close" aria-hidden="true"></i></button>
                                <button id="btn_buscar_cot" title="Buscar cotización" type="submit" class="btn btn-default btn_input"><i class="fa fa-search" aria-hidden="true"></i></button> 
                              </span>
                            </div>
                             <label class="radio-inline">
                              <input type="radio" name="tipo_docum" value="F" required> FACTURA
                            </label>
                            <label class="radio-inline">
                              <input type="radio" name="tipo_docum" value="C" checked required> COTIZACIÓN
                            </label>
                        </div>
                      </div>
                  </div>
            </form>
              <!-- mensaje de existencia -->
              <div id="codigo-message">
                  <ul class="list-cot">
                    <p id="loading_codigo" class="disable">
                        <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                        <span class='loading_text'>Cargando ...</span>
                    </p>
                      <!-- listado de cotizaciones AQUI -->
                  </ul>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>


    <!-- MODAL CODIGO Remiciones -->
    <div class="modal fade" id="modalCotizacion2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Remisiones</h4>
        <center><button type="button" class="btn btn-primary" id="mult_remisiones"><span aria-hidden="true">FACTURAR</span></button></center>   
          </div>
          <div class="modal-body">
              <!-- form codigo -->
              <div class="row">
                  <!-- columna de resultados -->
                  <div class="col-lg-12">
                      <!-- tabla de resultados -->
                      <table class="table table-striped" id="documents2">
                          <thead>
                              <th class="item_blank"></th><th>Fecha creación</th><th>Código</th><th>Usuario</th><th>Sede</th><th>Valor</th><th class="edit_doc"></th>
                          </thead>
                      </table>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
	
	
	<!-- MODAL CODIGO facturas -->
    <div class="modal fade" id="modalFacturas" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document" style="width: 80% !important;">
        <div class="modal-content">
            <div class="modal-header">
                
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Facturas</h4>
                
          </div>
          <div class="modal-body">
              <div class="row">
                  <div class="col-lg-12">
                      <table class="table table-striped" id="documents3">
                          <thead>
                            	<th id="ref_docs"></th><th>Fecha</th><th>Factura</th><th>Cliente</th><th>Items</th><th>Valor</th><th></th><th></th>
                          </thead>
                      </table>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
	
	
	<!-- MODAL CODIGO facturas -->
    <div class="modal fade" id="modalconsig" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document" style="width: 80% !important;">
        <div class="modal-content">
            <div class="modal-header">
                
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Consignaciones</h4>
                
          </div>
          <div class="modal-body">
              <div class="row">
                  <div class="col-lg-12">
                      <table class="table table-striped" id="documents4">
                          <thead>
                            	<th id="ref_docsx"></th><th>Fecha</th><th>Doc</th><th>Cuenta</th><th>Valor</th><th>Tipo</th><th></th><th></th>
                          </thead>
                      </table>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
	
	<div id="modalanular" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg">
          <div class="modal-content">
              <div class="modal-header">
                  <h3 id="modalTitle">Anular Documento</h3>
              </div>
              <div class="modal-body">
                  <p class="modalContent">
                      content
                  </p>
              </div>
              <div class="modal-footer">
                  <button id="anularcerrar" class="btn" data-dismiss="modal" aria-hidden="true">Cerrar</button>
              </div>
          </div>
      </div>
    </div>

    <!-- MODAL ARTICULO 2 -->
    <div class="modal fade" id="modalArticulo2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel">Articulos disponibles</h4>
          </div>
          <div class="modal-body">
              <div class="row">
                  <!-- columna de resultados -->
                  <div class="col-lg-12">
                      <!-- tabla de resultados -->
                      <table class="table table-striped" id="art_result">
                          <thead>
                              <th id="ref_product"></th>
                              <th>Ref.</th>
                              <th>Nombre</th>
                              <th>Marca</th>
							  <th>Modelos</th>
                              <th>Precio</th>
                              <th>Parte numero</th>
                              <th>Existencia</th>

                            <?php if(isset($funciones) and (count($funciones) > 0)): ?>
                                <?php if(in_array("A", $funciones)): ?>
                                    <th class='add_art'></th>
                                <?php endif; ?>
                            <?php endif; ?>

                          </thead>
                      </table>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
    

    <!-- MODAL PAGAR -->
    <div class="modal fade" id="modalPagar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body">
              <div class="row">
                  <div class="col-md-7">
                      <!--- TABLA DE RESULTADOS -->
                      <div class='scrollable-med pago_detalles_container'>
						  
                          <div class="container-capa disable" id="pago_anticipos">
                              <div class="scrollable-mini">
                                  <table class="table table-striped" id="detalles_anticipo">
                                      <caption>Anticipos del cliente</caption>
                                      <thead>
                                          <tr>
                                              <th>Valor a Descontar</th><th>Saldo</th><th>Saldo Restante</th><th>Codigo Anticipo</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      </tbody>
                                  </table>
                              </div>
                              <div class='flex-row' id="anticipos_panel">
                                  <div class="btn-group" role="group">
                                      <button type="button" class="btn btn-primary btn-lg" id="btn_ant_save" > <i class="fas fa-save" aria-hidden="true" ></i> </button>
                                      <button type="button" class="btn btn-danger btn-lg"id="btn_ant_cancel" > <i class="fa fa-times" aria-hidden="true" ></i>  </button>
                                      <button type="button" class="btn btn-warning btn-lg" data-toggle="tooltip" data-placement="top" title="Actualizar anticipos" id="btn_ant_refresh" > 
										<i class="fas fa-sync" aria-hidden="true"></i>  
									  </button>
                                  </div>
                                  <div class="container-resume">
                                      <span>Total anticipo: </span>
                                      <h3 id="tot_anticipos" class="tot_panel">$0</h3>
                                  </div>
                              </div>
                          </div>
						  
						  <!-- START CREDITOS APROBADOS CLIENTE -->
						  <div class="container-capa disable" id="pago_cred_aprobados">
                              <div class="scrollable-mini">
                                  <table class="table table-striped" id="detalles_cred_aprobados">
                                      <caption>Créditos aprobados del cliente</caption>
                                      <thead>
                                          <tr>
                                              <th class="text-center">Usar crédito</th>
											  <th class="text-right">Monto aprobado</th>
											  <th class="text-center">Código del crédito</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      </tbody>
                                  </table>
                              </div>
							  <div class='flex-row' id="anticipos_panel">
                                  <div class="btn-group" role="group">
                                      <button type="button" class="btn btn-primary btn-lg" id="btn_cred_apro_save" > <i class="fas fa-save" aria-hidden="true" ></i> </button>
                                      <button type="button" class="btn btn-danger btn-lg"id="btn_cred_apro_cancel" > <i class="fa fa-times" aria-hidden="true" ></i>  </button>
                                      <button type="button" class="btn btn-warning btn-lg" data-toggle="tooltip" data-placement="top" title="Actualizar crédito" id="btn_cred_apro_refresh" > 
										<i class="fas fa-sync" aria-hidden="true"></i>  
									  </button>
                                  </div>
                                  <div class="container-resume">
                                      <span>Total crédito: </span>
                                      <h3 id="tot_cred_aprobados" class="tot_panel">$0</h3>
                                  </div>
                              </div>
                          </div>
						  <!-- END CREDITOS APROBADOS CLIENTE -->
						  
						  <!-- start puntos -->
						  <!--
                          <div class="container-capa disable" id="pago_puntos">
                              <div class="scrollable-mini">
                                  <table class="table table-striped" id="detalles_puntos">
                                      <caption>Puntos de fidelización</caption>
                                      <thead>
                                          <tr>
                                              <th>Valor a Descontar</th>
                                              <th>Saldo</th>
                                              <th>Saldo Restante</th>
                                              <th>Total puntos</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      </tbody>
                                  </table>
                              </div>
                              <div class='flex-row' id="anticipos_panel">
                                  <div class="btn-group" role="group">
                                      <button type="button" class="btn btn-primary btn-lg" id="btn_punt_save" > <i class="fas fa-save" aria-hidden="true" ></i> </button>
                                      <button type="button" class="btn btn-danger btn-lg"id="btn_punt_cancel" > <i class="fa fa-times" aria-hidden="true" ></i>  </button>
                                      <button type="button" class="btn btn-warning btn-lg" data-toggle="tooltip" data-placement="top" title="Actualizar puntos" id="btn_punt_refresh" > 
                                        <i class="fas fa-sync" aria-hidden="true"></i>  
                                      </button>
                                  </div>
                                  <div class="container-resume">
                                      <span>Total anticipo: </span>
                                      <h3 id="tot_anticipos" class="tot_panel">$0</h3>
                                  </div>
                              </div>
                          </div>
						  -->
						  
                          <div class="container-capa disable" id="notas_credito">
                              <div class="scrollable-mini">
                                  <table class="table table-striped" id="lista_notas">
                                      <caption>Notas de crédito</caption>
                                      <thead>
                                          <tr>
                                              <th>Valor a Descontar</th><th>Saldo</th><th>Saldo Restante</th><th>Código Nota</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      </tbody>
                                  </table>
                              </div>
                              <div class='flex-row' id="notas_panel">
                                  <div class="btn-group" role="group">
                                      <button type="button" class="btn btn-primary btn-lg" id="btn_nota_save" > <i class="fas fa-save" aria-hidden="true" ></i> </button>
                                      <button type="button" class="btn btn-danger btn-lg"id="btn_nota_cancel" > <i class="fa fa-times" aria-hidden="true" ></i>  </button>
                                      <button type="button" class="btn btn-warning btn-lg" title="Actualizar notas" id="btn_nota_refresh" > <i class="fas fa-sync" aria-hidden="true"></i>  </button>
                                  </div>
                                  <div class="container-resume-notas">
                                      <span>Total: </span>
                                      <h3 id="tot_notas" class="tot_panel">$0</h3>
                                  </div>
                              </div>
                          </div>
                          <table class="table table-striped" id="pago_detalles">
                              <colgroup>
                                  <col style="width: 20%">
                                  <col style="width: 40%">
                                  <col style="width: 30%">
                              </colgroup>
                              <thead>
                                  <tr>
                                      <th>Monto</th><th>Detalles</th><th>Cod. Voucher</th><th></th>
                                  </tr>
                              </thead>
                              <tbody>
                              </tbody>
                          </table>
                      </div>
                  </div>
                  <div class="col-md-5">
                      <div class="alert alert-info" role="alert" style="text-align: center; padding: 0.3em;">
                          <strong>Seleccione un medio de pago</strong>
                          e ingrese el monto a pagar
                      </div>
                      <div class="cont_opcion_pago">
                      <?php
							$sedx = $this->sc_temp_usr_centrocostos;
                             
      $nm_select = "SELECT * FROM medios_pago WHERE estado = 1 AND tipo_medio != 10"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_medios = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_medios[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_medios = false;
          $this->ds_medios_erro = $this->Db->ErrorMsg();
      } 
;
                            $medio_defecto["nombre"] = "EFECTIVO";
                            $medio_defecto["id"] = 0;
                            $medio_defecto["clase"] = "selected";
                            $encontrado = false;

                            if(!empty($this->ds_medios )){
								
                                $iter_medio = 0; 
								
                                foreach($this->ds_medios  as $medio){
                                    $id_medio = $medio[0];
                                    $nombre_medio = $medio[1];
                                    $tipo_medio = $medio[3];
									
                                    if (!empty($id_medio)) {
                                         
      $nm_select = "SELECT id_comi, tarjeta FROM comision_bancos WHERE tipo = ".$medio[0]." AND sede IN (0, $sedx)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_comi = array();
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
                        $this->ds_comi[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_comi = false;
          $this->ds_comi_erro = $this->Db->ErrorMsg();
      } 
;
										
                                        if ($medio[2] == 1 && $encontrado == false) {
											
                                            $medio_defecto["nombre"] = $nombre_medio;
                                            $medio_defecto["id"] = $id_medio;
											
                                            if(!empty($this->ds_comi )){
                                                $medio_defecto["clase"] = "selected_multi";
                                            }else{
                                                $medio_defecto["clase"] = "selected";
                                            }
                                            $encontrado = true;
                                        }else{
                                            if($encontrado == false){
                                                $medio_defecto["clase"] = "fghfh";
                                            }
                                        }

                                        if(!empty($this->ds_comi )){
                                            foreach($this->ds_comi  as $operador){
                                                $id = $operador[0];
                                                $tarjeta = $operador[1];
                                                if($medio[2] == 1){
                                                    echo "<button id='medpre' data-mid='M$iter_medio' class='opcion_pago ".$medio_defecto['clase']."' data-medio='$id_medio' data-id='$id' data-tipo='$tipo_medio'><h5 name='operador_nombre'>$tarjeta</h5><h6 name='medio_nombre'>$nombre_medio</h6></button>";
                                                }else{
                                                    echo "<button data-mid='M$iter_medio' class='opcion_pago' data-medio='$id_medio' data-id='$id' data-tipo='$tipo_medio'><h5 name='operador_nombre'>$tarjeta</h5><h6 name='medio_nombre'>$nombre_medio</h6></button>";
                                                }
                                                $iter_medio++;
                                            }
                                        }else{
                                            if($medio[2] == 1){
                                                echo "<button id='medpre' data-mid='M$iter_medio' class='opcion_pago ".$medio_defecto['clase']."' data-medio='$id_medio' data-id='0' data-tipo='$tipo_medio'><h5 name='medio_nombre'>$nombre_medio</h5></button>";  
                                            }else{
                                                echo "<button data-mid='M$iter_medio' class='opcion_pago' data-medio='$id_medio' data-id='0' data-tipo='$tipo_medio'><h5 name='medio_nombre'>$nombre_medio</h5></button>";
                                            }
                                            $iter_medio++;
                                        }

                                    }
                                }
                            }
                       ?>
                    </div> <!-- cont_pagos -->
                     <div class="box-0">
                         <form id="form_tipo_venta">
                             <div class="form-group">
                                 <div class="input-group">
                                     <input type="text" min="0" class="form-control" name="monto" id="monto" placeholder="Ingrese monto" required>
                                     <span class="input-group-btn">
                                         <button type="submit" id="btn_add_pago" class="btn btn-info" disabled>Agregar pago</button>
                                     </span>
                                 </div>
                             </div>
                             <br>
                             <div class="form-group">
                                 <div class="input-group">
                                    <?php 
                                        if(!(in_array("G", $funciones))){
                                            echo "<input type='text' class='form-control'  name='vendedor' id='vendedor' placeholder='escribir vendedor...' disabled>";
                                        }else{
                                            echo "<input type='text' class='form-control'  name='vendedor' id='vendedor' placeholder='escribir vendedor...'>";
                                        }
                                    ?>
                                     <span class="input-group-btn">
                                         <button class="btn btn-info" disabled>Vendedor</button>
                                     </span>
                                 </div>
                             </div>
							 <?php if(in_array("EPA", $funciones)): ?>
							 <div class="form-group" style="margin-top: 14px;" id="section_entrega_parcial">
								 <label style="margin-bottom: 0;">¿La entrega de articulos es?</label>
								 <div class="radio">
									 <label><input type="radio" name="optionsRadiosEntregaParcial" id="optionsRadios1" value="PARCIAL">PARCIAL</label>
								 </div>
								 <div class="radio">
									 <label><input type="radio" name="optionsRadiosEntregaParcial" id="optionsRadios2" value="TOTAL">TOTAL</label>
								 </div>
							 </div>
							 <?php endif; ?>
                             <div class="form-group">
                                 <input type="hidden" name="tipo_venta" value="5" checked>
                                 <input type="hidden" name="tipo_venta_mov" value="1" checked>
                             </div>
                         </form>
                     </div>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
              <div class='panel_summary'>
                  <div class="box-anticipo-nc text-center animated bounce disable" title="ANTICIPOS Y NOTAS CREDITO DISPONIBLE DEL CLIENTE">
                      <strong>Anticipos & NC <i class="fas fa-exclamation-circle"></i></strong>
                      <h3 id="anti_nc_total"></h3>
                  </div>
                  <div>
                      <strong>Vlr Pagado: </strong>
                      <h3 id="pago_total"></h3>
                  </div>
                  <div>
                      <strong>Vlr Pendiente: </strong>
                      <h3 id="pago_pendiente"></h3>
                  </div>
                  <div>
                      <strong>Cambio: </strong>
                      <h3 id="pago_cambio"></h3>
                  </div>
                  <div>
                      <strong>Vlr a pagar: </strong>
                      <h3 id="aPagar"></h3>
                  </div>
              </div>
              <div class="btn-group" role="group">
                 <button type="button" class="btn btn-success btn-lg" id="pagar"><i class="fa fa-money" aria-hidden="true"></i> Pagar</button>
            <button type="button" class="btn btn-default btn-lg" data-dismiss="modal"><i class="fa fa-angle-left" aria-hidden="true"></i> volver</button>
              </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL PAGAR -->
    <div class="modal fade" id="modalImp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel">IMPRESION DE TIQUET</h4>
          </div>
          <div class="modal-body">
              <div class="row">
                  <!-- columna de resultados -->
                  <div style="width:80%; margin: 0 auto;">
                        <form id="form_tipo_print">
							<label class="checkbox-inline" <?php if(!(in_array("HI", $funciones))){echo $basc;}?>>
                                <input type="radio" name="tipo_print_cot" value="T" data-sizepdf="1" checked> PDF MEDIA CARTA
                            </label>
                            <label class="checkbox-inline" <?php if(!(in_array("HI", $funciones))){echo $basc;}?>>
                                <input type="radio" name="tipo_print_cot" value="T" data-sizepdf="0" checked> PDF CARTA
                            </label>
                            <label class="checkbox-inline">
                                <input type="radio" name="tipo_print_cot" value="P" data-sizepdf="0" checked> SOLO CÓDIGO
                            </label>
                        </form>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
             <button type="button" class="btn btn-primary" id="imp_cot">IMPRIMIR</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="client_cambio" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="width: 50%;margin: auto;">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:0px;">
                    <div style="width:100%; margin: 0 auto;">
                        <fieldset>
                            <legend align="center">Cambiar Cliente</legend>
                            <div align="center" class="row">
                                <div class="col-sm-12">
                                    <label class="control-label" for="auto_cli_cambio"> NOMBRE o IDENTIFICACION:</label>
                                    <input style="text-transform: uppercase; width: 70%;" type="text" class="form-control input-sm" id="auto_cli_cambio" required>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_cli_cam" style="text-align: center; margin-top: 5px;margin-bottom: 5px;">Cambiar</button>
                                <button type="button" class="btn btn-danger" style="text-align: center;margin-top: 5px;margin-bottom: 5px;" data-dismiss="modal">Cancelar</button>
                            </div>
                        </fieldset>                         
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="fel_cambio" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="width: 50%;margin: auto;">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:0px;">
                    <div style="width:100%; margin: 0 auto;">
                        <fieldset>
                            <legend align="center">Factura Electronica</legend>
                            <div align="center" class="row">
                                <div class="col-sm-12">
                                    <label class="control-label" for="auto_fel"> Numero:</label>
                                    <input style="text-transform: uppercase; width: 70%;" type="text" class="form-control input-sm" id="auto_fel" required>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_fel_cam" style="text-align: center; margin-top: 5px;margin-bottom: 5px;">Cambiar</button>
                                <button type="button" class="btn btn-danger" style="text-align: center;margin-top: 5px;margin-bottom: 5px;" data-dismiss="modal">Cancelar</button>
                            </div>
                        </fieldset>                         
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="fel_ctg" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="width: 50%;margin: auto;">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:0px;">
                    <div style="width:100%; margin: 0 auto;">
                        <fieldset>
                            <legend align="center">Documento</legend>
                            <div align="center" class="row">
                                <div class="col-sm-12">
                    
                            <input style="width: 35%; margin-bottom: 5px;" type="text" class="form-control input-sm" id="auto_ctg" placeholder="Numero" required>
                            <span id="help_ctg" class="help-block" style="display:none;"></span>

                            <input style="width: 35%; margin-bottom: 5px;" type="date" class="form-control input-sm" id="fech_ctg" placeholder="Fecha" required>

                                    <label class="radio-inline">
                                      <input type="radio" name="tipo_ctg" value="FG" checked required>CONTINGENCIA
                                    </label>
                                    <label class="radio-inline">
                                      <input type="radio" name="tipo_ctg" value="FC" required>CORRECCION
                                    </label>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_fel_ctg" style="text-align: center; margin-top: 5px;margin-bottom: 5px;">Guardar</button>
                                <button type="button" class="btn btn-danger" style="text-align: center;margin-top: 5px;margin-bottom: 5px;" data-dismiss="modal">Cancelar</button>
                            </div>
                        </fieldset>                         
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="opc_detalle" tabindex="-1" role="dialog"  data-backdrop="static" data-keyboard="false" aria-labelledby="myModalLabel" style="width: 70%;margin: auto;">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:0px;">
                    <div aling="center">
                        <div  class="col-md-12" style="background: rgb(219, 225, 228);">
                            <div id="tabledet" class="table-editable">
                                <button id="add_opc" class="table-add float-right mb-3 mr-2" title="Agregar línea">
                                    <i class="fas fa-plus fa-2x text-success" aria-hidden="true"></i>
                                </button> 
                                <table id="product" class="table table-striped table-bordered">
                                    <thead class="thead-blue">
                                      <tr>
                                        <th class="text-center" width="80%">Producto</th>
                                        <th class="text-center">Cantidad</th>
                                        <th class="text-center">Eliminar</th>
                                      </tr>
                                    </thead>
                                    <tbody style="font-weight: bold;">
                                      <tr class="hide">
                                        <td name="nom" class="auto_cli pt-3" contenteditable="true" required></td>
                                        <td name="cant" class="valid pt-3" contenteditable="true" required></td>
                                        <td class=" text-center">
                                          <button type="button" class="table-remove btn btn-danger btn-rounded btn-sm my-0 waves-effect waves-light" title="Eliminar">
                                            <i class="fas fa-trash text-light"></i>
                                          </button>
                                        </td>
                                      </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div style="text-align: center;"><button id="export-btn" class="btn btn-primary" >Guardar</button></div>
                            <p id="export"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center; display: block;">
                    <label for="w3review" style="font-size: 1.2em;font-weight: bold;color: #339ef5;">Productos Relacionados En El Servicio</label>

                    <textarea id="w3review" disabled name="w3review" rows="4" cols="50" style="margin-top: 0px; margin-bottom: 0px; height: 103px; resize: none; text-transform: uppercase; text-transform: uppercase;font-family: cursive; font-weight: bold;"></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade in" id="opc_colors" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="myModalLabel" style="width: 50%; margin: auto; ">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:0px;">
                    <div aling="center">
                        <div id="color_exi" class="col-md-12" style="background: rgb(219, 225, 228);padding: 2px 2px;">
                        </div>
                        <div style="text-align: center;"><button id="export-color" class="btn btn-primary" style="margin-top: 10px;">Guardar</button></div>
                        <p id="export"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE ERRORES -->
    <div class="modal fade bs-example-modal-sm" id="modal_info" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">

            </div>
        </div>
    </div>

    <!-- Modal Confirm pagina guardada -->
    <div class="modal fade modal-backdrop" id="myModal_confirmacion" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" style="margin-top: 15%; margin-left: 48%;">
            <div class="modal-content" style="width: 40px;text-align: center;vertical-align: middle;">
                <i dismiss="modal" data-dismiss="modal" class="fa fa-spinner fa-pulse fa-2x fa-fw"></i>
            </div>
        </div>
    </div>

</section>
	
<div id="idParaImprimir"></div>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'jQuery-print', 'js/jQuery.print.min.js'); ?>"></script>
	
<script>
    
    function newVenta() {
        
        var genID = Math.floor(Math.random() * 100);
        
        javascript:window.parent.createIframe(
            "vnt_"+genID, 
            "Nueva venta", 
            "Nueva venta", 
            "", 
            "",
            "../blank_NEWPOS_newdesing/blank_NEWPOS_newdesing.php", 
            ""
        );
    }

    $(window).ready(function(){
		clearLocalStorage();
        obtenerUsuarioVendedor();
		
		
		$(document).keydown(function(event) {
			if (event.which === 121) { 
				event.preventDefault(); 

				$("#upcot").focus(); 
			}
		});



        var $TABLE = $('#tabledet');
        var $BTN = $('#export-btn');
        var $btn_color = $('#export-color');
        var $EXPORT = $('#export');

        $('.table-add').click(function () {
          var $clone = $TABLE.find('tr.hide').clone(true).removeClass('hide table-line');
          var rowCount = ($('#product tr').length)-1;
          $clone.attr("id",'fila'+rowCount);
          $TABLE.find('table').append($clone);
          $clone.find('[name="nom"]').click();
          $clone.find('[name="nom"]').focus();
      });

        $('.table-remove').click(function () {
          $(this).parents('tr').detach();
        });

        $(document).on("click", '.auto_cli', function(){
            var control = $(this).parent().attr("id");
            $(this).autocomplete({
                minLength:2,
                source: function (request, response) {
                    var request =  $.ajax({
                        url: '../blank_service_POS/index.php',
                        type: 'POST',
                        dataType: "json",
                        data: {
                          funcion: "getArticleName",
                          term: request.term,
                          tip_ven: 5,
						  cliente:  $("#type_client").data("id_client")
                        }

                    });

                    request.done(function (productList) {
                        response($.map(productList?.data?.slice(0,10), function (product) {
                            return {
                                label: product.label,
                                value: product.id
                            }
                        }));
                    });

                    request.fail(function (jqXHR, textStatus, errorThrown) {
                        response({
                            label: 'No Hay Producto',
                            value: 0
                        });
                    });

                },
                minLength: 2,
                focus: function (event, ui) {
                    event.preventDefault();
                    $('#'+control).find('[name="nom"]').text(ui.item.label);
                    $('#'+control).find('[name="nom"]').data("id",ui.item.value);

                },
                select: function (event, ui) {
                    event.preventDefault();
                    $('#'+control).find('[name="nom"]').text(ui.item.label);
                    $('#'+control).find('[name="nom"]').data("id",ui.item.value);
                },
                enter: function (event, ui) {
                    event.preventDefault();
                    $('#'+control).find('[name="nom"]').text(ui.item.label);
                    $('#'+control).find('[name="nom"]').data("id",ui.item.value);
                }
            });
        });

        $('#upcot').keyup(function(e){
            if(e.keyCode == 13){
                $('#upcot').submit();
            }
        });

        $(document).on("keydown", '.auto_cli', function(e){
            var control = $(this).parent().attr("id");
            if(e.which == 13) {
                $('#'+control).find('[name="cant"]').focus();
                return false;
            }
        });

        $(document).on("keydown", '.valid', function(e){

            var control = $(this).parent().attr("id");
            if(e.which == 13) {
                $('.table-add').click();
                return false;
            }
            if((e.keyCode == 8) || (e.keyCode == 9) || (e.keyCode == 190) || (e.keyCode == 110)){

                var valor2 = $('#'+control).find('[name="cant"]').html();

                if ((e.keyCode == 8) || (e.keyCode == 9)){ return true}
                if((valor2 == "" || valor2.indexOf('.') != -1) && (e.keyCode != 8)){
                    e.preventDefault();
                    return false;
                 }
                return true;
            }

            if((e.keyCode > 47 && e.keyCode < 58) || ((e.keyCode > 95 && e.keyCode < 106))) {

                var valor = $('#'+control).find('[name="cant"]').html();

                if (valor == ""){ return true}
                var auxval= valor + String(e.key);
                var expresion=/^\d+,?\d{0,3}$/;
                var resultado=expresion.test(auxval.replace(".", ","));
                if(resultado != true && e.keyCode != 8){
                    e.preventDefault();
                    return false;
                }
                return true;
             }

            return false;
        });
    
        
        jQuery.fn.pop = [].pop;
        jQuery.fn.shift = [].shift;

        $BTN.click(function () {
            var savee = $(this).parent().parent();
            Swal.fire({
                title: "¿Está seguro?",
                text: "Los datos ingresados serán almacenados",
                type: "question",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, guardarlos',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                
                    var $rows = $TABLE.find('tr:not(:hidden)');
                    var headers = [];
                    var data = [];
                    var ver = 0;

                    $($rows.shift()).find('th:not(:empty)').each(function () {
                        headers.push($(this).text().toLowerCase());
                    });

                    $rows.each(function () {
                        var $td = $(this).find('td');
                        if($td.eq(0).text() != ''){
                            var h = {};
                            headers.forEach(function (header, i) {
                                if(i == 0){
                                    h[ header] = $td.eq(i).data("id"); 
                                }
                                if((i == 1) ){
                                    h[ header] = $td.eq(i).text();  
                                }
                            });
                            data.push(h);
                        }
                    });

                    $rows.each(function () {
                        var $td = $(this).find('td');
                        if($td.eq(0).text() != ''){
                            headers.forEach(function (header, i) {
                                if((i == 1)){
                                    if(parseFloat($td.eq(i).text()) == 0 || $td.eq(i).text() == ""){
                                        ver = 1;
                                    }
                                }
                            });
                        }else{
                            if($td.eq(0).data("id") == null){

                                ver = 1;

                            }
                        }
                    });
                    
                    if(ver != 1){
                        var dataux = JSON.stringify(data);
                        var idds = $('#opc_detalle').data("id");
                        $("#detalles tbody tr").eq(idds).data("dataux",dataux);
                        Swal.fire(
                            'Guardado!',
                            'Los datos ingresados han sido almacenados exitosamente.',
                            'success'
                        );
                        $('#opc_detalle').modal('hide');
                    }else{
                        Swal.fire({
                          type: 'error',
                          title: 'Error!',
                          text: 'Articulo Mal Digitado o Sin Cantidad'
                        });  
                    }
                }      
            });
        });

        $('#opc_detalle').on('hide.bs.modal', function () {
             $("#product tbody").find('tr:not(:hidden)').remove();
             $('#opc_detalle').data("id","");
             $("#w3review").text("");
        });


         $(document).on("click", '.ellipsis', function(){
            var fils = $(this).parent().parent();
            var id_ar = fils.index();
            $("#w3review").text(fils.data("extra"));
            $('#opc_detalle').data("id",id_ar);
            $('#opc_detalle').modal('show');
         });
        
        
        $('#opc_colors').on('hide.bs.modal', function () {
             $("#opc_colors #color_exi").empty();
             $('#opc_colors').data("id","");
        });

        $(document).on("click", '.btn-colors', function(){
            var filsx = $(this).parent().parent();
            var id_arx = filsx.index();
            $('#opc_colors').data("id",id_arx);
            var id_art = filsx.attr("data-art");
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getcolors", art: id_art},
                success: function(res){
                    res.data.forEach(function(W){
                        var obj_color = $("<div class='custom-control custom-radio col-md-4'><input type='radio' class='custom-control-input' id='color_"+W.id+"' name='Colors' data-nom='"+W.aux+"' data-cant='"+W.aux2+"' value='"+W.id+"'><label class='custom-control-label'>"+W.nombre+"</label></div>");
                        $("#opc_colors #color_exi").append(obj_color);   
                    });
                    if(filsx.data("dacolors") != undefined){ 
                        var posx = filsx.data("dacolors");
                        $('#color_exi #color_'+posx).prop('checked',true);
                    }  
                    $('#opc_colors').modal('show');  
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            }); 
        });

        $btn_color.click(function () {
            if($('[name*="Colors"]:checked').val() != null){
                var dtx  = $('[name*="Colors"]:checked').val();
                var dtx2 = $('[name*="Colors"]:checked').attr("data-nom");
                var dtx3 = $('[name*="Colors"]:checked').attr("data-cant");
                var idds = $('#opc_colors').data("id");
                $("#detalles tbody tr").eq(idds).data("dacolors",dtx);
                $("#detalles tbody tr").eq(idds).data("nocolors",dtx2);
                $("#detalles tbody tr").eq(idds).data("colcant",dtx3);
                $("#detalles tbody tr").eq(idds).find('[name=cant]').change();
                Swal.fire(
                    'Guardado!',
                    'Los datos ingresados han sido almacenados exitosamente.',
                    'success'
                );
                $('#opc_colors').modal('hide');
            }else{
                Swal.fire({
                  type: 'error',
                  title: 'Error!',
                  text: 'Color no escogido'
                });  
            } 
        });

        $(this).keydown(function(e) {
            
            if (e.ctrlKey && e.keyCode == 73) { 
                newVenta();
            }

            if(e.ctrlKey && e.keyCode == 77){ 
                e.preventDefault(); 
                $("#fel_cambio").modal('show');
                $("#auto_fel").data("id","0");
                $('#auto_fel').val("");
            }

            if(e.ctrlKey && e.keyCode == 89){ 
                e.preventDefault(); 
                Swal.fire({
                    title: 'Codigo de Autorizacion',
                    text:  'Digite Aqui Contraseña',
                    input: 'password',
                    confirmButtonText: 'Aceptar',
                    showLoaderOnConfirm: true,
                    showCancelButton: true,
                    inputValidator: (password) => {
                        return new Promise((resolve) => {
                            var idclienteee = $("#cedula").data("id");
                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {funcion: "getClient", clien: idclienteee},
                                success: function(res){
                                    
                                    if(res.data != null && password  == res.data[0][15]) {

                                        valr = parseInt(res.data[0][13]*res.data[0][14]);
                                        $("#btn_add_obs").data("puntos",valr);
                                        
                                        resolve(); 
                                    } else {
                                        resolve('Contraseña incorrecta.');
                                    }
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                    if (jqXHR.status === 0) {
                                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                    } else if (jqXHR.status == 404) {
                                        Swal.fire("Error!","Pagina no encontrada");
                                    } else if (jqXHR.status == 500) {
                                        Swal.fire("Error!","Error interno del servidor");
                                    } else if (textStatus === 'timeout') {
                                        Swal.fire("Error!","Error tiempo de espera.");
                                    } else if (textStatus === 'abort') {
                                        Swal.fire("Error!","Error peticion abortada.");
                                    } else {
                                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                    }   
                                }
                            });
                        })
                    },
                    allowOutsideClick: false,
                    allowEscapeKey: false
                });
            }

            if(e.ctrlKey && e.keyCode == 75){ 
                e.preventDefault(); 
                $("#fel_ctg").modal('show');
                $("#auto_ctg").data("id","");
                $('#auto_ctg').val("");

                var fecok = '<?php echo date("Y-m-d"); ?>';
                $("#fech_ctg").val(fecok);
            }
			
			if(e.ctrlKey && e.keyCode == 81){ 
                e.preventDefault(); 
                consignax()
            }
			
			if(e.altKey && e.keyCode == 81){ 
                e.preventDefault(); 
                $("#modalconsig").modal('show');
            }

            if(e.keyCode == 113){ 
                e.preventDefault(); 
                $("#btnModalPagar").click();
            }

            if(e.keyCode == 114){ 
                e.preventDefault();
                if('B' == '<?php if(!(in_array("B", $funciones))){echo "OK";}else{echo "B";}?>'){
                    var filaa = $('#detalles tbody tr:first').find('[name="cant"]');
                    var serr = '<?php echo $seriall;?>';
                    $.ajax({
                        async: false,
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {funcion: "getpeso", seria: serr},
                        success: function(res){
							
							
							if(res.data != null) {
								
								let pesoGramos = parseFloat(res.data.peso);
								let cantidaPresentacion = parseFloat(filaa.find('[name="unids"]').val());
								let cantidaLinea = pesoGramos / cantidaPresentacion;

								filaa.find('[name="cant"]').val(cantidaLinea);
								filaa.find('[name="cant"]').change();
								
							}
							
                            
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                Swal.fire("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                Swal.fire("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                Swal.fire("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                Swal.fire("Error!","Error peticion abortada.");
                            } else {
                                Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                            }
                        }
                    });
                } 
            }
            if(e.keyCode == 115){ 
               e.preventDefault();
                var factt = '<?php if(!empty($this->sc_last_fac )){ echo $this->sc_last_fac[0][0]; }else{ echo ''; }?>';
                if(factt != ''){
                    $.when(
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            async: false,
                            url: '../blank_service_POS/index.php',
                            data: {funcion: "PrintUltima", codfact: factt  }
                        })
                    ).then(function(data, status, objRes){
                        if(objRes.statusText == "OK" || objRes.statusText == "success"){
                            if((data.data.cots != null) && (data.data.cots.length > 0)){
                                var lista_cots = data.data.cots;
                                lista_cots.forEach(function(obj_cot){
                                    var factu = obj_cot.factura;
                                    <?php 
                                        if(isset($printer)){
                                            if($printer == 2){
                                                echo 'printFact(obj_cot.id_fact);';
                                            }
                                            if($printer == 1){
                                                echo 'var html_obj = $(""+factu+"");';
                                                echo 'PrintElem2(html_obj);';
                                            }
                                            if($printer == 3){
                                                echo 'var html_obj = $(""+factu+"");';
                                                echo 'PrintElem2(html_obj);';
                                            }
                                        }
                                    ?>
                                });
                            }
                        }
                    });
                }
            }

            if(e.keyCode == 117){ 
                e.preventDefault();
                var htmcod='completa';
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "printCotizacion_remi",codcot:'U',htm:htmcod,tpv:5},
                    success: function(res){
                        if(res.data){
                            var html_obj = $(""+res.data.tiquete+"");
                            <?php 
                                if(isset($printer)){
                                    if($printer == 2){
                                        echo 'printRem(res.data.id_cot);';
                                    }else{
                                        echo 'var html_obj = $(""+res.data.tiquete+"");';
                                        echo 'PrintElem2(html_obj);';
                                    }
                                }
                            ?>
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
            }
			
			var tipoxc = '<?php if((in_array("HI", $funciones))){echo 'T';}else{echo 'P';}?>';
            if(e.keyCode == 118 && tipoxc == 'T'){ 
                e.preventDefault();
				
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "printCotizacion", codcot: 'U', tipo_imp: 'T', htm:'completa', tventa:5},
                    success: function(res){
                        if(res.data){
                            var html_obj = $(""+res.data.tiquete+"");
                            <?php 
                                if(isset($printer)){
                                    if($printer == 2){
                                        echo 'printCot(res.data.id_cot);';
                                    }
                                    if($printer == 1){
                                        echo 'var html_obj = $(""+res.data.tiquete+"");';
                                        echo 'PrintElem3(html_obj);';
                                    }
                                    if($printer == 3){
                                        echo 'var html_obj = $(""+res.data.tiquete+"");';
                                        echo 'PrintElem3(html_obj);';
                                    }
                                }
                            ?>
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });                     
            }

            if(e.keyCode == 119){ 
                e.preventDefault(); 
                $("#btn_add_obs").data("exia",1);   
                $("#artmodal").click();
            }

            if(e.keyCode == 120){ 
                e.preventDefault(); 
                $("#docsmodal").click();
            }

            if(e.keyCode == 121){ 
                e.preventDefault(); 
                $("#docrem").click();
            }
        });

        $('#auto_fel').on({
            "keydown": function(e) {
                $("#auto_fel").data("id","0");
                if((e.keyCode == 8) || (e.keyCode == 9) || (e.keyCode == 13) || (e.keyCode > 47 && e.keyCode < 58) || (e.keyCode > 95 && e.keyCode < 106)){
                    return true;
                }
                return false;
            }
        }); 

        $(document).on("keydown", ".edit.uniids", function(e){
            if(e.keyCode == 39){ 
                e.preventDefault();
                let salpre = <?php echo $preciio; ?>;
				let salcantt = <?php echo $cantti; ?>;
				let saldesct = <?php echo $descc; ?>;
				
                if (salpre) {
                    $(this).parent().parent().find('[name="vlr_venta"]').select();
                } else if (!salcantt) {
					$(this).parent().parent().find('[name="cant"]').select();
				} else if (!saldesct) {
					$(this).parent().parent().find('[name="dscto"]').select();
				} else {
					$("#code_bar").focus();
				}
            }
        });
		
        $(document).on("keydown", ".edit.prec", function(e){
            if(e.keyCode == 13){ 
                e.preventDefault();
                var descr = <?php echo $cantti ?>;
                if(descr){
                    var desdfg = <?php echo $descc ?>;
                    if(desdfg){
                        $("#code_bar").focus();
                    }else{
                        $(this).parent().parent().find('[name="dscto"]').select();
                    }
                }else{
                    $(this).parent().parent().find('[name="cant"]').select();
                }
            }
			
            if (e.keyCode == 37) { 
                e.preventDefault();

                let habUniid = <?php echo $hab_uniids; ?>;

                if (habUniid) {
                    $(this).parent().parent().find('[name="unids"]').focus();                    
                } else {
                    $("#code_bar").focus();
                }
            }
			
            if(e.keyCode == 39){ 
                e.preventDefault();
                var descr = <?php echo $cantti ?>;
                if(descr){
                    var desdfg = <?php echo $descc ?>;
                    if(desdfg){
                        $("#code_bar").focus();
                    }else{
                        $(this).parent().parent().find('[name="dscto"]').select();
                    }
                }else{
                    $(this).parent().parent().find('[name="cant"]').select();
                }
            }

            <?php
                if(!in_array('O',$funciones)){
                    echo '
                    if(e.keyCode == 188 || e.keyCode == 190 || e.keyCode == 110){ 
                        e.preventDefault();
                        return false;
                    }';
                }
            ?>

            var numero2 = $(this).parent().parent().find('input[name="vlr_venta"]');
            if(numero2.prop('selectionStart') == 0 && numero2.prop('selectionEnd') == numero2.val().length){
                if((e.keyCode == 188) || (e.keyCode == 190) || (e.keyCode == 110)){
                    e.preventDefault();
                    return false;
                }
                if((e.keyCode > 47 && e.keyCode < 58) || ((e.keyCode > 95 && e.keyCode < 106))) {
                    return true;
                }
                return false;
            }

            if((e.keyCode == 8) || (e.keyCode == 9) || (e.keyCode == 190) || (e.keyCode == 110)){
                var valor2 = $(this).val().toString();
                if ((e.keyCode == 8) || (e.keyCode == 9)){ return true}
                if((valor2 == "" || valor2.indexOf('.') != -1) && (e.keyCode != 8)){
                    e.preventDefault();
                    return false;
                }
                return true;
            }


            if((e.keyCode > 47 && e.keyCode < 58) || ((e.keyCode > 95 && e.keyCode < 106))) {
                var valor = $(this).val().toString();
                if (valor == ""){ return true}
                var auxval= valor + String(e.key);
                var expresion=/^\d+,?\d{0,2}$/;
                var resultado=expresion.test(auxval.replace(".", ","));
                if(resultado != true && e.keyCode != 8){
                    e.preventDefault();
                    return false;
                }
                return true;
            }

            return false;
        });

        $(document).on("keydown", ".edit.cant", function(e){
            if(e.keyCode == 13){ 
				
				<?php if(in_array("B", $funciones)): ?>
				
                const filaa = $(this).parent().parent();
                let serr = '<?php echo $seriall;?>';
                let pesoant = filaa.find('[name="cant"]').val();
                $.ajax({
                    async: false,
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "getpeso", seria: serr},
                    success: function(res){
                        if(res.data != null){
							
							let pesoGramos = parseFloat(res.data.peso);
                            let cantidaPresentacion = parseFloat(filaa.find('[name="unids"]').val());
                            let cantidaLinea = pesoGramos / cantidaPresentacion;
							
                            filaa.find('[name="cant"]').val(cantidaLinea);
                            filaa.find('[name="cant"]').change();
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }
                    }
                });
				
				<?php endif; ?>
				
                e.preventDefault();
                var descr = <?php echo $descc ?>;
                if(descr){
                    $("#code_bar").focus();
                }else{
                    $(this).parent().parent().find('[name="dscto"]').select();
                }
            }
            if(e.keyCode == 37){ 
                e.preventDefault();
				
				let habUniid = <?php echo $hab_uniids; ?>;
                let salpre = <?php echo $preciio ?>;
				
                if (salpre){
                    $(this).parent().parent().find('[name="vlr_venta"]').select();
                } else if (habUniid) {
					$(this).parent().parent().find('[name="unids"]').focus();
				}
            }
			
            if(e.keyCode == 39){ 
                e.preventDefault();
                var descr = <?php echo $descc ?>;
                if(descr){
                    $("#code_bar").focus();
                }else{
                    $(this).parent().parent().find('[name="dscto"]').select();
                }
            }


            var numero2 = $(this).parent().parent().find('input[name="cant"]');
            if(numero2.prop('selectionStart') == 0 && numero2.prop('selectionEnd') == numero2.val().length){
                if((e.keyCode == 188) || (e.keyCode == 190) || (e.keyCode == 110)){
                    e.preventDefault();
                    return false;
                }
                if((e.keyCode > 47 && e.keyCode < 58) || ((e.keyCode > 95 && e.keyCode < 106))) {
                    return true;
                }
                return false;
            }

            if((e.keyCode == 8) || (e.keyCode == 9) || (e.keyCode == 190) || (e.keyCode == 110)){
                var valor2 = $(this).val().toString();
                if ((e.keyCode == 8) || (e.keyCode == 9)){ return true}
                if((valor2 == "" || valor2.indexOf('.') != -1) && (e.keyCode != 8)){
                    e.preventDefault();
                    return false;
                }
                return true;
            }


            if((e.keyCode > 47 && e.keyCode < 58) || ((e.keyCode > 95 && e.keyCode < 106))) {
                var valor = $(this).val().toString();
                if (valor == ""){ return true}
                var auxval= valor + String(e.key);
                var expresion=/^\d+,?\d{0,3}$/;
                var resultado=expresion.test(auxval.replace(".", ","));
                if(resultado != true && e.keyCode != 8){
                    e.preventDefault();
                    return false;
                }
                return true;
            }

            return false;
        });

        $(document).on("keydown", ".edit.dscto", function(e){
            if(e.keyCode == 13){ 
                e.preventDefault();
                $("#code_bar").focus();
            }
            if(e.keyCode == 37){ 
                e.preventDefault();
				
				let habUniid = <?php echo $hab_uniids; ?>;
                let salpre = <?php echo $preciio ?>;
				
                var descr = <?php echo $descc ?>;
				
                if(!descr){
                    $(this).parent().parent().find('[name="cant"]').select();
                } else if (salpre) {
                    $(this).parent().parent().find('[name="vlr_venta"]').select();
                } else if (habUniid) {
					$(this).parent().parent().find('[name="unids"]').focus();
				}	
				
				
            }
			
            if(e.keyCode == 39){ 
                e.preventDefault();
                var descr = <?php echo $descc ?>;
                if(!descr){
                    e.preventDefault();
                    $("#code_bar").focus();
                }
            }
            if(e.keyCode == 188  || e.keyCode == 110){ 
                e.preventDefault();
                return false;
            }
        });
		
		$(document).on("keyup", "#montox", function(event){
            $(event.target).val(function(index, value) {
              return value.replace(/\D/g, "")
                .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
            });
        });

        $(document).on("focus", "#montox", function(event){
            $(event.target).select();
        });

        $(function () {

            var feok = '<?php echo date("Y-m-d"); ?>';
            $("#fecha_fact").val(feok);
            $('[data-toggle="tooltip"]').tooltip()
            $("#cedula").focus();
            var modell = <?php echo $tcuenta;?>;
            var pormodel = <?php echo $porcp;?>;
            var ivamodel = <?php echo $ivacp;?>;
            var rfe = <?php echo $FERSL;?>;
            var noti_consig = <?php echo $noti_consig;?>;
            $("#btn_add_obs").data("usucot",'');
            $("#btn_add_obs").data("dircl",'');
            $("#btn_add_obs").data("obb",'');
            $("#btn_add_obs").data("nfel",'');
            $("#btn_add_obs").data("nctg",'');
            $("#btn_add_obs").data("climod",modell);
            $("#btn_add_obs").data("pormod",pormodel);
            $("#btn_add_obs").data("ivamod",ivamodel);
            $("#btn_add_obs").data("RFE",rfe);
            $("#btn_add_obs").data("remi","");
			
			$("#btn_add_obs").data("cot", "");
			
            $("#btn_add_obs").data("resolu","");
            $("#btn_add_obs").data("subg","");
            $("#btn_add_obs").data("hotel","");
            $("#btn_add_obs").data("puntos",0);
            $("#btn_add_obs").data("exia",0);
			$("#btn_add_obs").data("surica",0);
			$("#btn_add_obs").data("uuidx",'');
			$("#btn_add_obs").data("orden_ref",'');
			$("#btn_add_obs").data("orden_fec",'');
            var v_dc = <?php if(in_array("I", $funciones)){echo '1';}else{echo '0';}?>;

            var idced = '<?php echo $idcedl;?>';
            var clidefault = <?php if(in_array("V", $funciones)){echo '1';}else{echo '0';}?>;

            var codigo = '<?php echo $this->sc_temp_cotiza_hotel; ?>';
            codigo = codigo.trim();
			
			if(noti_consig){
                 consigna()
            }
			
            if(codigo.length > 0){

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {
						funcion: "getDocumento", 
						codcot: codigo, 
						tipo_docu : 'C',
						tip_ven: $('#form_tipo_venta [name*="tipo_venta"]').val(), 
					},
                    success: function(res){
                        if(res.data.cots != undefined){

                            var coti = res.data.cots[0];
                            var cotcliente = coti.cliente_id;
    
                            clearLocalStorage();

                            $("#cotizacion_save").data("codcot",codigo);
                            $("#cotizacion_save").data("changed",false);
                            $("#cotizacion_save").data("cot_action","UPDATE");

                            $("#btn_cotizar").addClass("disable");
                            $("#btn_actualizar_cot").removeClass("disable");
                            $("#form_articulos").removeClass("disable");

                            $("#btnModalPagar").prop("disabled", false);
							
							$("#btn_add_obs").data("cot","cot");

                            var strcod = " " + codigo;  
                            if(strcod.search("RSV") > 0){
                                var reservaresol = <?php echo $cuentares ?>;
                                if(reservaresol != 0){
                                    $("#btn_add_obs").data("climod",reservaresol);
                                    $("#btn_add_obs").data("pormod",0);
                                    $("#btn_add_obs").data("ivamod",2);
                                }
                            }

                            generar_cot(coti);

                            $("#detalles_anticipo tbody").empty();
                           	$.when(
                                $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../blank_service_POS/index.php',
                                    data: {
										funcion: "getClientAnticipo", 
										id_cliente: cotcliente,
										anti_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
									}
                                })
                            ).then(function(data, status, objRes){
                                if(objRes.statusText == "OK" || objRes.statusText == "success"){
                                    if(data.data != null){
                                        var lista_anticipos = data.data;
                                        
                                        lista_anticipos.forEach(function(anti){
                                            var col_anticipo = $(
												"<tr class='fila-anticipo'>"+
													"<td class='disable'>"+anti.id_mov+"</td>"+
													"<td>"+
														"<input type='number' min='0' name='monto' class='form-control anticipo-monto' />"+
													"</td>"+
													"<td class='saldo'>"+number_for(parseInt(anti.saldo))+"</td>"+
													"<td class='saldo-pendiente'>"+number_for(parseInt(anti.saldo))+"</td>"+
													"<td>"+anti.id_ban_caj+"</td>"+
													"<td class='mov_ban_caj disable'>"+anti.id_mov_bancaj+"</td>"+
													"<td class='tipo_fuente disable'>"+anti.tipo_fuente+"</td>"+
												"</tr>"
											);
											
                                            $("#detalles_anticipo tbody").append(col_anticipo);
                                        });
                                    }
                                }
                            }); 
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
            }


            if(clidefault==1 && codigo.length == 0 && idced > 0){
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "getClient", clien: idced},
                    success: function(res){
                        if(res.data != null && res.data.length == 1){

                            if(v_dc){
                                $("#btn_cliente_det").prop("disabled",false);
                                $("#btn_cliente_det").addClass("animated bounce");
                            }

                            $("#camcli").prop("disabled",false);

                            $("#cedula").data("id",idced);
                            $('#cedula').val(res.data[0][0]);

                            $("#name_client").text(res.data[0][4]);
                            $("#type_client").text(res.data[0][1]);
                            $("#type_client").data("type",res.data[0][2]);
                            $("#type_client").data("id_client",res.data[0][3]);
                            $("#type_client").data("excento",res.data[0][5]);
                            $("#btn_add_obs").data("puntos",0);


                            $("#cedula").prop("readonly",true);
                            
                            
                            getAnticiposConNC(res.data[0][11], res.data[0][12]);
                            $("#up-detalle-cliente").removeClass("hide");
                            
                            
                            $("#btnModalPagar").prop("disabled",false);
                            if($("#sec_detalles").length > 0){
                                var seccion = $("#form_articulos");
                                if(seccion.hasClass("disable")){
                                    seccion.removeClass("disable");
                                }
                            }

                            if(res.data[0][7] != 0){
                                $(".aiu").removeClass("aiu");
                                $("#table-summary tbody tr td").css("padding", "3px");
                                $(".auiii").css("margin", "1px");
                            }
                            
                            
                            if(res.data[0][8] != 0){$("#block-rete-fuente").removeClass("hide");}
                            if(res.data[0][9] != 0){$("#block-rete-iva").removeClass("hide");}
                            if(res.data[0][10] != 0){$("#block-rete-ica").removeClass("hide");}
                            

                            $("#btn_cliente_det").data("id_cliente",res.data[0][4]);
                            $("#code_bar").focus();
                            $("#loading").addClass("disable");

                            var idcliente = $("#type_client").data("id_client");

                            $("#detalles_anticipo tbody").empty();
                            
							
							if(res.data[0][16] != "{\"\":\"\",\"0\":\"SUCURSAL PRINCIPAL\",}"){
								var dtx_dir = JSON.parse(res.data[0][17]);
								Swal.fire({
								  title: "SUCURSAL",
								  text:  "Elija la sucursal del cliente",
								  input: "select",
								  inputOptions: JSON.parse(res.data[0][16]),
								  confirmButtonText: "Continuar",
								  showLoaderOnConfirm: true,
								  inputValidator: (value) => {
                                    return new Promise((resolve) => {
										if(value != ''){
											$("#btn_add_obs").data("surica",parseInt(value)); 
											$("#btn_add_obs").data("dircl", dtx_dir[parseInt(value)]);
											resolve();
										}else{
											resolve("No ha seleccionado la sucursal");
										}
									})
								  },
								  allowOutsideClick: false,
								  allowEscapeKey: false
								});
							}
							$("#btn_add_obs").data("uuidx",res.data[0][18]);
							
                        }else{
                            $("#client_cambio").modal('hide');
                            Swal.fire("Error!","Cliente No Existe");
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
            }


            var diass = <?php echo $diasi; ?>;
            if(diass > 0){
                var cn = <?php echo $c_n; ?>;
                var cn2 = <?php echo $c_n2; ?>;
                Swal.fire({
                  title: "DIA SIN IVA",
                  text:  "Elija el medio de pago con el cual desea pagar el CLIENTE",
                  input: "select",
                  inputOptions: cn,
                  confirmButtonText: "Continuar",
                  showLoaderOnConfirm: true,
                  inputValidator: (value) => {
                    return new Promise((resolve) => {
                        if(value != 0){
                            var vlrv = (cn2[parseInt(value)] != '0') ? diass : 0 ;
                            $("#btn_add_obs").data("siniva",vlrv); 
                            $("#modalPagar div.cont_opcion_pago button").each(function(){
                                if($(this).data("tipo") != cn2[parseInt(value)] && vlrv > 0){
                                    $(this).addClass("disable");
                                }               
                            });
                            resolve();
                        }else{
                            resolve("No ha seleccionado el Medio");
                        }
                    })
                  },
                  allowOutsideClick: false,
                  allowEscapeKey: false
                });
            }
        });
		
		function UVT(){
			var cnx = <?php echo $lista_resol; ?>;
			Swal.fire({
			  title: "SOBREPASA UVT",
			  text:  "EL monto de la venta ha sobrepasado el valor de <?php echo $utv_cant; ?> UVT, debe generar una factura electrónica, por favor escoja una resolución electrónica",
			  input: "select",
			  inputOptions: cnx,
			  inputPlaceholder: "Elija una resolución",
			  confirmButtonText: "Continuar",
			  focusConfirm: false,
			  showCancelButton: false,
			  showDenyButton: true,
			  denyButtonText: 'Cancelar',
			  inputValidator: (value) => {
				return new Promise((resolve) => {
					if(value != 0){
						$("#btn_add_obs").data("resolu",value);
						resolve();
					}else{
						resolve("No ha seleccionado la resolución");
					}
				})
			  },
			  allowOutsideClick: false,
			  allowEscapeKey: false
			}).then((result) => {
				if(result.isDenied){
					$('#modalPagar').modal("hide");
					$("#btn_add_obs").data("resolu","");
				}
			});
		}
		
		function consigna(){
			<?php if($valor_cons > 0){echo '
				Swal.fire({
				  title: "CAJA",
				  text:  "Sobre pasa el valor maximo en caja, por favor hacer respectiva consignacion",
                  showCancelButton: true,
				  confirmButtonText: "Consignacion",
				  showLoaderOnConfirm: true,
				  allowOutsideClick: false,
				  allowEscapeKey: false
				}).then((result) => {
                  if (result.isConfirmed) {';}?>
                  	consignax();
                <?php if($valor_cons > 0){echo "}
                })";}?>
		}
		
		function consignax(){
			<?php if($caja_fisica > 0): ?>
			Swal.fire({
			  title: 'CONSIGNACION',
			  width: 600,
			  html: `<input type="text" id="montox" class="swal2-input" placeholder="Monto" style="width: 50%;" >
			  <div style="width: 100%; display: flex; justify-content: center;">
			  <label for="swal2-checkbox" class="swal2-checkbox" style="display: flex; margin-left: 4px; margin-right: 4px;">
			  <input type="checkbox" value="1" id="inc_base"><span class="swal2-label">Inc. Base</span></label>
			  <label for="swal2-checkbox" class="swal2-checkbox" style="display: flex; margin-left: 4px; margin-right: 4px;">
			  <input type="checkbox" value="1" id="ult_consig"><span class="swal2-label">Cierre Caja</span></label>
			  <label for="swal2-checkbox" id="v_omitir" class="swal2-checkbox" style="display: none; margin-left: 4px; margin-right: 4px;">
			  <input type="checkbox" value="1" id="omitir"><span class="swal2-label">Omitir</span></label></div>
			  <textarea  id="obsx" class="swal2-textarea" placeholder="Observacion" style="width: 70%;">`,
			  confirmButtonText: 'Consignar',
			  focusConfirm: false,
			  showCancelButton: true,
			  allowOutsideClick: false,
			  allowEscapeKey: false,
			  didOpen: () => {
				const inputNumber = Swal.getHtmlContainer().querySelector('#ult_consig')
				inputNumber.addEventListener('change', () => {
					var ultiy = Swal.getPopup().querySelector('#ult_consig').checked
					if(ultiy){
						Swal.getHtmlContainer().querySelector('#v_omitir').style.display = 'flex'
					}else{
						Swal.getHtmlContainer().querySelector('#v_omitir').style.display = 'none'
						Swal.getPopup().querySelector('#omitir').checked = false
					}
				})
			  },
			  preConfirm: () => {

				var montox = Swal.getPopup().querySelector('#montox').value.replace(",", "").replace(",", "").replace(",", "") ;
				var obsx = Swal.getPopup().querySelector('#obsx').value
				var basex = Swal.getPopup().querySelector('#inc_base').checked
				var ultix = Swal.getPopup().querySelector('#ult_consig').checked
				var omitix = Swal.getPopup().querySelector('#omitir').checked

				basex = (basex) ? 1 : 0;
				ultix = (ultix) ? 1 : 0;

				if (!montox || !obsx) {
				  Swal.showValidationMessage(`Campos Obligatorios`)
				}

				var cajax = '<?php echo $caja_fisica; ?>';
				$.ajax({
					async: false,
					type: 'POST',
					dataType: 'json',
					url: '../blank_service_POS1/index.php',
					data: {funcion: "Consignacion", caja: cajax,monto: montox, obs:obsx, valida:1, base: basex, ult: ultix},
					success: function(res){
						if(res.data.mensaje != ''){
							Swal.showValidationMessage(res.data.mensaje)
						}else if(res.data.mensaje2 != '' && omitix == false){
							Swal.showValidationMessage(res.data.mensaje2)
						}
					},
					error: function( jqXHR, textStatus, errorThrown ) {
						if (jqXHR.status === 0) {
							Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
						} else if (jqXHR.status == 404) {
							Swal.fire("Error!","Pagina no encontrada");
						} else if (jqXHR.status == 500) {
							Swal.fire("Error!","Error interno del servidor");
						} else if (textStatus === 'timeout') {
							Swal.fire("Error!","Error tiempo de espera.");
						} else if (textStatus === 'abort') {
							Swal.fire("Error!","Error peticion abortada.");
						} else {
							Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
						}   
					}
				});
				return {monto: montox, obs: obsx, caja:cajax, basex: basex, ultx: ultix}
			  }
			}).then((result) => {

			  $.ajax({
					async: false,
					type: 'POST',
					dataType: 'json',
					url: '../blank_service_POS1/index.php',
					data: {funcion: "Consignacion", caja: result.value.caja,monto: result.value.monto, obs:result.value.obs, valida:0, base: result.value.basex, ult: result.value.ultx, consix: 1},
					success: function(res){
						if(res.data.mensaje == ''){
							Swal.fire("Info","Consignacion Exitosa");
							var html_into = $(res.data.print);
							PrintConsig(html_into,result.value.ultx);
						}else{
							 Swal.fire("Error!",res.data.mensaje);
						}
					},
					error: function( jqXHR, textStatus, errorThrown ) {
						if (jqXHR.status === 0) {
							Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
						} else if (jqXHR.status == 404) {
							Swal.fire("Error!","Pagina no encontrada");
						} else if (jqXHR.status == 500) {
							Swal.fire("Error!","Error interno del servidor");
						} else if (textStatus === 'timeout') {
							Swal.fire("Error!","Error tiempo de espera.");
						} else if (textStatus === 'abort') {
							Swal.fire("Error!","Error peticion abortada.");
						} else {
							Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
						}   
					}
				});
			})
			<?php endif; ?>	
		}
			
		function opencaja(){
			window.location.href='../servicio_cajapos/index.php';	
		}

		function PrintConsig(elem,ultimax){

			let contenido = '<html><head><title>' + document.title  + '</title>';
			contenido += '<style> @media print{ h1 { font-size: 100%;text-align: center} h2{font-size:90%;text-align:center} h3{font-size:80%;text-align:center} hr{height:1px;background-color:black;} table{width:100%;font-size:80%} td{font-size:100%;} #td1{width:10%;text-align:center} #td2{width:10%;text-align:center} #td3{width:60%;text-align:left;} #td4{width:20%;text-align:right;} #td4a{width:20%;text-align:right;} #tdc1{width:70%;} #tdc2{font-size:120%;width:100%;text-align:right;} #firma{width:100%;text-align:rigth;} footer{font-size:70%;text-align:center} p{font-size:80%} #de{font-size:70%;text-align:center;}  }</style></head><body>';
			contenido += elem.html();
			contenido += '</body></html>';

			let plantillaTirilla = $(contenido);

			$("#idParaImprimir").append(plantillaTirilla);

			$("#idParaImprimir").print({
				globalStyles: false,
				mediaPrint: false,
				stylesheet: null,
				noPrintSelector: ".no-print",
				iframe: true,
				append: null,
				prepend: null,
				manuallyCopyFormValues: true,
				deferred: $.Deferred().done(() => {
					$("#idParaImprimir").empty();
					if(ultimax){
						opencaja();
					}
				}),
				timeout: 750,
				title: null,
				doctype: '<!doctype html>'
			});
		}
		
		function orden_referencia(){
			
			Swal.fire({
			  title: 'Orden Referencia',
			  width: 300,
			  html: `
			  <input type="text" id="referencia" class="swal2-input" placeholder="Referencia" style="width: 60%;" >
			  <label for="swal2-checkbox" class="swal2-checkbox" style="margin-left: 4px; margin-right: 4px;">
			  <span class="swal2-label">Fecha (Opcional)</span></label>
			  <input type="date" id="fecha_orden" max="<?php echo date('Y-m-d'); ?>" onkeydown="return false" class="fecha-input" style="width: 50%;">
			  `,
			  confirmButtonText: 'Guardar',
			  focusConfirm: false,
			  showCancelButton: true,
			  allowOutsideClick: false,
			  allowEscapeKey: false,
			  preConfirm: () => {

				var referencia = Swal.getPopup().querySelector('#referencia').value.replace(",", "").replace(",", "").replace(",", "") ;
				var fecha = Swal.getPopup().querySelector('#fecha_orden').value
				return {ref: referencia, fec: fecha}
			  }
			}).then((result) => {
				if (result.isConfirmed) {
					$("#btn_add_obs").data("orden_ref",result.value.ref);
					$("#btn_add_obs").data("orden_fec",result.value.fec);
				}
			})
		}

        $("#auto_cli_cambio").autocomplete({
            source: function (request, response) {
                var request =  $.ajax({
                    url: '../blank_service_POS/index.php',
                    type: 'POST',
                    dataType: "json",
                    data: {
                        funcion: "getClientName",
                        term: request.term
                    }
                });

                request.done(function (clientList) {
                    response($.map(clientList.data.slice(0,9), function (client) {
                        return {
                            label: client.razon,
                            value: client.id
                        }
                    }));
                });

                request.fail(function (jqXHR, textStatus, errorThrown) {
                    response({
                        label: 'No Hay Cliente',
                        value: 0
                    });
                });

            },
            minLength: 2,
            focus: function (event, ui) {
                event.preventDefault();
                $('#auto_cli_cambio').val(ui.item.label);
                $('#auto_cli_cambio').data("id",ui.item.value);
            },
            select: function (event, ui) {
                event.preventDefault();
                $('#auto_cli_cambio').val(ui.item.label);
                $('#auto_cli_cambio').data("id",ui.item.value);
            },
            enter: function (event, ui) {
                event.preventDefault();
                $('#auto_cli_cambio').val(ui.item.label);
                $('#auto_cli_cambio').data("id",ui.item.value);
            }
        });

        $("#auto_fel").autocomplete({
            source: function (request, response) {
                var request =  $.ajax({
                    url: '../blank_service_POS/index.php',
                    type: 'POST',
                    dataType: "json",
                    data: {
                        funcion: "getFel",
                        term: request.term,
                        tipo: 1
                    }
                });

                request.done(function (felList) {
                    response($.map(felList.data.slice(0,9), function (fact) {
                        return {
                            label: fact.razon,
                            value: fact.id
                        }
                    }));
                });

                request.fail(function (jqXHR, textStatus, errorThrown) {
                    response({
                        label: 'No Hay Factura',
                        value: 0
                    });
                });

            },
            minLength: 1,
            focus: function (event, ui) {
                event.preventDefault();
                $('#auto_fel').val(ui.item.label);
                $('#auto_fel').data("id",ui.item.value);
            },
            select: function (event, ui) {
                event.preventDefault();
                $('#auto_fel').val(ui.item.label);
                $('#auto_fel').data("id",ui.item.value);
            },
            enter: function (event, ui) {
                event.preventDefault();
                $('#auto_fel').val(ui.item.label);
                $('#auto_fel').data("id",ui.item.value);
            }
        });

        

        notificar_seriales();

        if($(".control-info-badge").length > 0){
            setInterval(function(){
                notificar_seriales();
            },30000);
        }
		
        function notificar_seriales(){
			
			var estddd = <?php if(in_array('Z',$funciones)){echo '1';}else{echo '0';} ?>;
			if(estddd == 1){
				$.when(
					$.ajax({
						type: 'POST',
						dataType: 'json',
						url: '../blank_service_POS/index.php',
						data: {funcion: "serialesEstado" }
					})
				).then(
					function(data, status, objRes){
						if(objRes.statusText == "OK" || objRes.statusText == "success"){
							var canti_packs = data.data.cantidad;
							$("#btn_serializar").data("cant_packs",canti_packs);
							if(canti_packs > 0){
								$(".control-info-badge#badge_seriales").addClass("notify_on");
							}else{
								$(".control-info-badge#badge_seriales").removeClass("notify_on");
							}
						}else{
							alert("no trajo datos");
						}
					}
				);
			}
        }
		

        $("#btn_serializar").on("click",function(){
            $.confirm({
                    content: function () {
                        var self = this;
                        return $.ajax({
                            url: '../blank_service_POS/index.php',
                            dataType: 'json',
                            method: 'post',
                            data: { funcion : 'getSolicitudesSeriales' }
                        }).done(function (response) {
                            var $html = "";
                            if(response.data != undefined && response.data != null){
                                var lista_solicitudes = response.data;
                                var container = $('<div class="scrollable-mini"></div>');
                                var ul_list = $('<ul></ul>');
                                lista_solicitudes.forEach(function(obj_solicitud){
                                    var class_estado = "";
                                    var class_button = "";
                                    switch(obj_solicitud.estado){
                                        case "SIN SERIALIZAR":
                                            class_estado = "tag_warning";
                                            class_button = '<button type="button" class="btn btn-default btn_factura_serial" disabled> Imprimir factura </button>';
                                        break;
                                        case "SERIALIZADA":
                                            class_estado = "tag_success";
                                            class_button = '<button type="button" class="btn btn-primary btn_factura_serial" > Imprimir factura </button>';
                                        break;
                                    }
                                    $soli_gui = $('<li class="list-cot-item item-docxserial"><h4 class="cot-item-cod" style="padding: 0.2em;">FACTURA N° '+obj_solicitud.factura+'</h4><div class="cot-item-details"><h5 name="cot-fecha">'+obj_solicitud.fecha+'</h5><h6 name="cot-state" class="'+class_estado+'">'+obj_solicitud.estado+'</h6></div><div class="cot-item-details"><h5 name="cot-fecha"><strong>BODEGUERO: </strong>'+obj_solicitud.bodeguero+'</h5><h6 name="cot-state">'+obj_solicitud.subcentro+'</h6></div>'+class_button+'</li>').data("id_soli",obj_solicitud.codigo);
                                    $soli_gui.data("cod_factura",obj_solicitud.factura);
                                    ul_list.append($soli_gui);
                                });
                                $html = ul_list;
                            }else{
                                $html = $("<center><h3>NO SE ENCONTRARON SOLICITUDES PENDIENTES </h3></center>");
                            }

                            self.setContent(container.append($html));
                        }).fail(function(){
                            self.setContent('Ocurrió un error al realizar la petición');
                        });
                    },
                    useBootstrap: false,
                    boxWidth: '70%',
                    title: '',
                    buttons: { cancelar: {title: 'cancelar'} },
                    backgroundDismiss : true
                });
        });
		
		

        $(document).on("click",".btn_factura_serial",function(){
             var $fila = $(this).parent();
             var cod_fact = $fila.data("cod_factura");
             var soli = $fila.data("id_soli");
             if(soli != undefined ){
                $.when(
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {funcion: "printDocumentOne", documento: cod_fact, tipo_doc : 'F', tipo_print : 'C', cod_solicitud : soli }
                    })
                ).then(
                    function(data, status, objRes){
                        if(objRes.statusText == "OK" || objRes.statusText == "success"){
                            if(data.data.generada != undefined){
                                if(data.data.generada == 'ok'){
                                    var html_into = $(data.data.documento);
                                    PrintElem(html_into);
                                }else{
                                    $.alert({
                                        title : 'Error',
                                        content: 'Ocurrió un error al imprimir la factura',
                                        buttons : {
                                            ok : {
                                                action : function(){
                                                    refrescar();
                                                }
                                            }
                                        }
                                    });
                                }
                            }else{
                                $.alert({
                                    title : 'Error',
                                    content: 'Ocurrió un error al imprimir la factura',
                                    buttons : {
                                        ok : {
                                            action : function(){
                                                refrescar();
                                            }
                                        }
                                    }
                                });
                            }
                        }else{
                            alert("no trajo datos");
                        }
                    }
                );
             }
        });

        <?php 
            if(isset($cajero["es"]) && $cajero["es"] == true && in_array("F",$funciones) ){
                echo 'var vigencia = '.$cajero["vigencia"].';';
                echo 'if(vigencia == false){';
                echo 'var message = $(`<div class="alert alert-danger" id="modal_message" role="alert">'.$cajero["message"].'</div>`);';
                echo "$('#modal_info .modal-content').append(message);";
                echo "$('#modal_info').modal('show');";
                echo "setTimeout(function(){";
                echo "$('#modal_info .modal-content').empty();";
                echo "$('#modal_info').modal('hide');";
                echo "},7000); }";
            }
        ?>


        $(document).on("change","#type_id",function(){
            var valor_tipo = $(this).val();
            if(valor_tipo == 5){
                $(".razon_c").addClass("disable");
                $(".razon_e").removeClass("disable");

                $('#primer_nombre').prop('required', false);
                $('#primer_apellido').prop('required', false);
                $('#razon_empresa').prop('required', true);
            }else{
                $(".razon_c").removeClass("disable");   
                $(".razon_e").addClass("disable");

                $('#primer_nombre').prop('required', true);
                $('#primer_apellido').prop('required', true);
                $('#razon_empresa').prop('required', false);
            }
        });

        $("#cotizacion_save").data("cot_action","NEW");
        var selected = '<?php echo $medio_defecto["clase"]; ?>' ;

        $("#number_id").on("change", function(){
            var input = $(this);
            var id_cliente = $(this).val();
            var group = $(this).parent();
            var help = group.find(".help-block");
            if(id_cliente != ""){
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "getClientName", term:id_cliente},
                    success: function(res){
                        if(res.data != null){
                            group.addClass("has-error");
                            group.removeClass("has-success");
                            help.text("¡El numero "+id_cliente+" ya está registrado!");
                            help.show();
                            input.val("");

                            cargarcliente(id_cliente);
                            $("#myModal").modal('hide');
                            Swal.fire("Información!", "Cliente con identificación "+id_cliente+" ya existe. Ha sido cargado automaticamente a la venta");

                        }else{
                            group.removeClass("has-error");
                            
                            help.hide();
                        }
                    },  
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
            }
        }); 

        formulario_pago = document.querySelector("#form_tipo_venta");
        formulario_pago.onsubmit = function(){

            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined") ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            var medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== "undefined") ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
            var medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== "undefined") ? $(".opcion_pago.selected").attr("data-id") : 0 ;
            var tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== "undefined") ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
            var medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== "undefined") ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
            var operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== "undefined") ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
            var monto_cant = $("#monto").val().replace(",", "");
            monto_cant = monto_cant.replace(",", "");
            monto_cant = monto_cant.replace(",", "");

            if (isNaN(parseInt(monto_cant))) {
                return false; 
            }
            
            var template_row = null;
            
            if(tipo_medio == 1){
                
                template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-window-close' aria-hidden='true'></i></button></td></tr>");
                
                
            } else if (tipo_medio == 6) {
                var bankOptions = '<option value="" disabled selected>Elija cuenta bancaría</option>';
                
                $.ajax({
                    type: 'POST',
                    async: false,
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "get_cuentas_bancarias", caja_fisica_id: '<?php echo $caja_fisica; ?>'}, 
                    success: function(res){
                        res.data.forEach(item => {
                            bankOptions += "<option value='"+ item.id +"'>"+ item.nombre +"</option>"
                        });
                    }
                 });
                
                template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td><select name='bank_accounts' class='form-control'>"+bankOptions+"</select></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-window-close' aria-hidden='true'></i></button></td></tr>");
                
            } else {
                
                template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td><input style='height: 25px !important;' name='baucher' type='text' class='form-control bauch'><span id='help_baucher' class='help-block' style='display:none;'></span></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-window-close' aria-hidden='true'></i></button></td></tr>");
                
            }
            
            template_row.data("id_medio",medio_selected);
            template_row.data("id_operador",medio_operador);
            template_row.data("monto",monto_cant);
            template_row.data("tipo_medio",tipo_medio);

            

            if($("table#pago_detalles tbody tr").length > 0){
                if(tipo_medio == 1 || tipo_medio == 5){
                    if($("table#pago_detalles tbody tr[data-mid="+MID+"]").length > 0){
                        var fila_pagos = $("table#pago_detalles tbody tr[data-mid="+MID+"]");
                        var cant_anter = parseInt(number_unfor(fila_pagos.eq(0).find('[name=monto]').text()));

                        var tot = number_for(parseInt(cant_anter+parseInt(monto_cant)));
                        fila_pagos.eq(0).find('[name=monto]').text(tot);
                        fila_pagos.eq(0).data("monto",parseInt(cant_anter+parseInt(monto_cant)));

                    }else{
                        $("table#pago_detalles tbody").append(template_row);
                    }
                }else{
                    var verifi = parseInt(number_unfor($("#pago_pendiente").text()));
                    if(parseInt(monto_cant) > verifi){
                         Swal.fire({
                            title: 'Operacion no permitida',
                            type: 'info',
                            text:  'No debe sobre pasar el monto a pagar'
                        });   
                    }else{
                        
                        $("table#pago_detalles tbody").append(template_row);  
                        
                    }   
                }
            }else{
                if(tipo_medio == 1){
                    $("table#pago_detalles tbody").append(template_row);
                }else{
                    var verifi = parseInt(number_unfor($("#aPagar").text()));
                    if(parseInt(monto_cant) > verifi){
                         Swal.fire({
                            title: 'Operacion no permitida',
                            type: 'info',
                            text:  'No debe sobre pasar el monto a pagar'
                        });
                    }else{
                        $("table#pago_detalles tbody").append(template_row);      
                    }
                }   
            }
            $("#monto").val('');
            $("#btn_add_pago").prop("disabled",true);
            $(".opcion_pago.selected").removeClass("selected");
            summaryPagos();
            return false;   
        };


        $(document).on("change", 'input.bauch', function(){
            var input = $(this);
            var id_baucher = $(this).val();
            var group = $(this).parent();
            var help = group.find(".help-block");
                if(id_baucher != ""){
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante/index.php',
                        data: {funcion: "baucher", term:id_baucher},
                        success: function(res){
                            if(res.data != null){
                                group.addClass("has-error");
                                group.removeClass("has-success");
                                help.text("Ya está registrado");
                                help.show();
                                input.val("");
                                setTimeout(function() {help.hide();},3000);
                            }else{
                                group.removeClass("has-error");
                                help.hide();
                            }
                        },  
                        error: function( jqXHR, textStatus, errorThrown ) {
                          if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                          } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                          } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                          } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                          } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                          } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                          } 
                        }
                    });
                }
            });

        var formulario_cliente = document.querySelector("#form_new_client");
        formulario_cliente.onsubmit = function(){
            var array_form = $("#form_new_client").serializeArray();
            var data_json = {};
            if($('#type_id').val() ==5 && $('#number_id').val().toString().length != 9){
                Swal.fire("Info!","NIT INVALIDO");
                return false;
            }
            array_form.forEach(function(input){
                data_json[""+input.name+""] = input.value;
            });

            $.when(
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {funcion: "createClient", data: JSON.stringify(data_json) }
                    })
                ).then(function(data, status, objRes){
                    if(objRes.statusText == "OK" || objRes.statusText == "success"){
                        if(data.data.inserted){
                            $("#myModal").modal('hide');

                            var message = $('<div class="alert alert-success" id="modal_message" role="alert">El cliente se ha creado con exito! <h3>IDENTIFICACION: '+data_json["number_id"]+'</h3> </div>');
                            $("#modal_info .modal-content").append(message);
                            $("#modal_info").modal("show");
                            setTimeout(function(){
                                $("#modal_info .modal-content").empty();
                                $("#modal_info").modal('hide');
                            },3000);
                            cargarcliente(data_json["number_id"]);
                        }else{
                            var message = $('<div class="alert alert-danger" id="modal_message" role="alert">Ocurrió un error al guardar el cliente! POR FAVOR CONTACTESE CON EL ADMINISTRADOR DEL SISTEMA. </div>');
                            $("#modal_info .modal-content").append(message);
                            $("#modal_info").modal("show");
                            setTimeout(function(){
                                $("#modal_info .modal-content").empty();
                                $("#modal_info").modal('hide');
                            },3000);
                        }
                    }else{
                        console.log("error de respuesta al crear cliente");
                    }
                });
            $("#form_new_client")[0].reset();
            return false;
        };

        $("#btn-save-client").on("click", function(){
             $("#form_new_client input[type=submit]").click();
        });


        $('#myModal').on('hide.bs.modal', function () {
             $("#form_new_client")[0].reset();
        });

        function summaryPagos(){
            var detalle_p = $("table#pago_detalles tbody tr");
            if(detalle_p.length > 0){
                var total_p = 0;
                detalle_p.each(function(){
                    var suma = (Math.round(parseInt(number_unfor($(this).find('[name="monto"]').text()))) != null) ? Math.round(parseInt(number_unfor($(this).find('[name="monto"]').text()))) : 0 ;
                    total_p += suma ;
                });
                var totalAPagar = number_unfor($('#aPagar').text());
                var pendiente = (parseInt(totalAPagar) - total_p);
                var cambio = (parseInt(totalAPagar) - total_p);
                if(0>cambio){
                    $("#pago_cambio").text(number_for(Math.abs(cambio)));
                }else{
                    $("#pago_cambio").text(0);
                }
                if(totalAPagar > total_p){
                    $("#pago_pendiente").text(number_for(pendiente));
                }else{
                    $("#pago_pendiente").text(0);
                }
                $("#pago_total").text(number_for(total_p));
            }else{
                $("#pago_cambio").text(number_for(0));
                $("#pago_pendiente").text($('#aPagar').text());
                $("#pago_total").text(number_for(0));
            }
        }

        
		
        $(document).on("click", ".row_del_pago", function(){
            if(confirm("¿Deseea eliminar este detalle de pago?")){

                const linea_pago = $(this).parent().parent();

                linea_pago.remove();

                let MID = linea_pago.data('mid');
                let medio_pago_tipo = $('.opcion_pago[data-mid="'+MID+'"]').data('tipo');

                switch (medio_pago_tipo) {
                    case 7: 
                        $("#btn_ant_cancel").click();
                    break;
                    case 8: 
                        $("#btn_nota_cancel").click();
                    break;
                    case 9: 
                        $("#btn_cred_apro_cancel").click();
                    break;
                }

                summaryPagos();
            }else{
                return false;
            }
        });

        var table_arts = $("#art_result").DataTable({
            "dom": "<'cont_filter'<f><l>>"+"t"+"ip",
            "serverSide" : true,
            "processing" : true,
            "pageLength": 20,
			"searchDelay": 1000,
            "language": {
                "lengthMenu": "Mostrar 20 por página",
                "zeroRecords": "No se han encontrado resultados",
                "info": "Mostrando _PAGE_ de _PAGES_",
                "infoEmpty": "0 resultados",
                "infoFiltered": "(filtrados de _MAX_ en total)",
                "loadingRecords": "Cargando resultados...",
                "processing":     "Procesando...",
                "search":         "Buscar: ",
                "paginate": {
                    "first":      "Primero",
                    "last":       "Ultimo",
                    "next":       "Sig.",
                    "previous":   "Ant."
                }
            },
            "ajax": {
                "type": "POST",
                "url": "../blank_service_POS/index.php",
                "data": {
                    funcion: "getArts", 
                    tip_ven: 5,
                    v_exia: function() { return $("#btn_add_obs").data("exia")}
                 }              
            },
            columns: [
                {
                    "className":      'details-control',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": ''
                },
                { data: 'ref_ant' },
                { data: 'nombre' },
                { data: 'marca' },
				{ data: 'modelos' },
                { data: 'precio', "searchable" : false },
                { data: 'parte_numero' },
                { data: 'exists', "searchable" : false }
                <?php 
                    if(isset($funciones) and (count($funciones) > 0)){
                        if(in_array("A",$funciones)){
                            $col_add = [
                            "className" => "col_add",
                            "orderable" => false,
                            "data" => null,
                            "defaultContent" => '<button type="button" class="btn btn-default btn-xs btn_add_detail "><i class="fa fa-plus-square" aria-hidden="true"></i> Agregar </button>'
                        ];
                            echo ",".json_encode($col_add);
                        }else{
                            echo ",";
                        }
                    }else{
                        echo ",";
                    }
                ?>
            ],
            scrollY:        '52vh',
            scrollCollapse: true
        }); 
		
		<?php if(in_array("LF",$funciones) and $caja_fisica > 0): ?>
		var table_facturas = $("#documents3").DataTable({
            "dom": "<'cont_filter'<f><l>>"+"t"+"ip",
            "serverSide" : true,
            "processing" : true,
            "pageLength": 10,
			"searchDelay": 1000,
            "language": {
                "lengthMenu": "Mostrar 20 por página",
                "zeroRecords": "No se han encontrado resultados",
                "info": "Mostrando _PAGE_ de _PAGES_",
                "infoEmpty": "0 resultados",
                "infoFiltered": "(filtrados de _MAX_ en total)",
                "loadingRecords": "Cargando resultados...",
                "processing":     "Procesando...",
                "search":         "Buscar: ",
                "paginate": {
                    "first":      "Primero",
                    "last":       "Ultimo",
                    "next":       "Sig.",
                    "previous":   "Ant."
                }
            },
            "ajax": {
                "type": "POST",
                "url": "../blank_service_POS/index.php",
                "data": {
                    funcion: "getFacturas", 
					tipo : 1,
                    caja: <?php echo $caja_fisica; ?>
                 }              
            },
            columns: [
				{
                    "orderable": false,
                    "data":   null,
                    "defaultContent": ''
                },
                { data: 'fecha' },
                { data: 'factura' },
                { data: 'cliente' },
				{ data: 'items' , "searchable" : false},
                { data: 'valor', "searchable" : false },  
                { data: 'factura_id', "searchable" : false },
				{ data: 'factura_id', "searchable" : false },
            ],
			"columnDefs": [
				{
					"targets": 6,
					"data": "factura_id",
					"render": function ( id_factura, type, full, meta ) {
						return '<a href="javascript:void(0)" data-factura="'+full.documento+'"><img src="../_lib/img/scriptcase__NM__ico__NM__receipt_printer_24.png" class="ticket_factura" border="0" title="Imprimir tirilla"></a>';
					}
				},
				{
					"targets": 7,
					"data": "factura_id",
					"render": function ( id_factura, type, full, meta ) {
						var img = '<img src="../_lib/img/scriptcase__NM__ico__NM__delete2_24.png" border="0" style="opacity:0.3" title="No puede solicitar anulación">';

					if (full.puede_anular == 1) {
						var url='/control_anulacion_all/index.php?id_doc='+full.factura_id+'&tipo='+full.formulario+
							'&formulario=blank_NEWPOS_newdesing';

							return '<button class="btn btn-light" data-toggle="modal" data-url="'+url+'" data-factura="'+ full.documento +
							'" data-target="#modalanular">'+
							'<img src="../_lib/img/scriptcase__NM__ico__NM__delete2_24.png" border="0" title="Solicitar anulación">'+'</button>';
						}

						return '<div style="margin: 13px">'+img+'</div>';
					}
				}
			],
            scrollY:        '52vh',
            scrollCollapse: true
        });
		<?php endif; ?>		
		<?php if($caja_fisica > 0): ?>	
		var table_consigna = $("#documents4").DataTable({
            "dom": "<'cont_filter'<f><l>>"+"t"+"ip",
            "serverSide" : true,
            "processing" : true,
            "pageLength": 10,
			"searchDelay": 1000,
            "language": {
                "lengthMenu": "Mostrar 20 por página",
                "zeroRecords": "No se han encontrado resultados",
                "info": "Mostrando _PAGE_ de _PAGES_",
                "infoEmpty": "0 resultados",
                "infoFiltered": "(filtrados de _MAX_ en total)",
                "loadingRecords": "Cargando resultados...",
                "processing":     "Procesando...",
                "search":         "Buscar: ",
                "paginate": {
                    "first":      "Primero",
                    "last":       "Ultimo",
                    "next":       "Sig.",
                    "previous":   "Ant."
                }
            },
            "ajax": {
                "type": "POST",
                "url": "../blank_service_POS/index.php",
                "data": {
                    funcion: "getFacturas", 
					tipo : 2,
                    caja: <?php echo $caja_fisica; ?>									
                 }              
            },
            columns: [
				{
                    "orderable": false,
                    "data":   null,
                    "defaultContent": ''
                },
                { data: 'fecha' },
                { data: 'doc' },
                { data: 'cuenta', "searchable" : false },
				{ data: 'valor' , "searchable" : false},
                { data: 'tipo', "searchable" : false },  
                { data: 'factura_id', "searchable" : false },
				{ data: 'factura_id', "searchable" : false },
            ],
			"columnDefs": [
				{
					"targets": 6,
					"data": "factura_id",
					"render": function ( id_factura, type, full, meta ) {
						return '<a href="javascript:void(0)" data-factura="'+full.factura_id+'"><img src="../_lib/img/scriptcase__NM__ico__NM__receipt_printer_24.png" class="ticket_consigna" border="0" title="Imprimir tirilla"></a>';
					}
				},
				{
					"targets": 7,
					"data": "factura_id",
					"render": function ( id_factura, type, full, meta ) {
						var img = '<img src="../_lib/img/scriptcase__NM__ico__NM__delete2_24.png" border="0" style="opacity:0.3" title="No puede solicitar anulación">';

					if (full.puede_anular == 0) {
						var url='/control_anulacion_all/index.php?id_doc='+full.factura_id+'&tipo='+full.formulario+
							'&formulario=blank_NEWPOS_newdesing';

							return '<button class="btn btn-light" data-toggle="modal" data-url="'+url+'" data-factura="'+ full.documento +
							'" data-target="#modalanular">'+
							'<img src="../_lib/img/scriptcase__NM__ico__NM__delete2_24.png" border="0" title="Solicitar anulación">'+'</button>';
						}

						return '<div style="margin: 13px">'+img+'</div>';
					}
				}
			],
            scrollY:        '52vh',
            scrollCollapse: true
        });
		<?php endif; ?>
		
		<?php if($caja_fisica > 0): ?>
			$("#modalanular").on('show.bs.modal', function (e) {
				$('#modalFacturas').modal('hide');
				let triggerLink = $(e.relatedTarget);
				let url = triggerLink.data("url");
				let factura = triggerLink.data("factura");

				$("#modalTitle").text("Anular Documentos - " + factura);
				$(this).find(".modal-body").html('<iframe src="'+url+'" width="100%" height="360" frameborder="0" allowfullscreen></iframe>');
			});
		<?php endif; ?>
            
		
		<?php if(in_array("LF",$funciones) and $caja_fisica > 0): ?>
			$("#factmodal").on("click", function () {
            	$("#modalFacturas").modal("show");
        	});
			
			$("#modalFacturas").on("shown.bs.modal", function () {
				table_facturas.search("").draw();
				table_facturas.columns.adjust().draw();
				$("#ref_docs").click();
			}); 
	
			$(document).on("click", ".ticket_factura", function(){

            	var factt = $(this).parent().data("factura");

				if(factt != ''){
					$.when(
						$.ajax({
							type: 'POST',
							dataType: 'json',
							async: false,
							url: '../blank_service_POS/index.php',
							data: {funcion: "PrintUltima", codfact: factt }
						})
					).then(function(data, status, objRes){
						if(objRes.statusText == "OK" || objRes.statusText == "success"){
							if((data.data.cots != null) && (data.data.cots.length > 0)){
								var lista_cots = data.data.cots;
								lista_cots.forEach(function(obj_cot){
									var factu = obj_cot.factura;
									<?php 
										if(isset($printer)){
											if($printer == 2){
												echo 'printFact(obj_cot.id_fact);';
											}
											if($printer == 1 or $printer == 3){
												echo 'var html_obj = $(""+factu+"");';
												echo 'PrintElem2(html_obj);';
											}
										}
									?>
								});
							}
						}
					});
				}
			});
		<?php endif; ?>	
		
		<?php if($caja_fisica > 0): ?>
			$("#consigmodal").on("click", function () {
				$("#modalconsig").modal("show");
			});

			$("#modalconsig").on("shown.bs.modal", function () {
				table_consigna.search('').draw();
				table_consigna.columns.adjust().draw();
				$("#ref_docsx").click();
			});
	
			$(document).on("click", ".ticket_consigna", function(){

				var factt = $(this).parent().data("factura");

				if(factt != ''){
					$.when(
						$.ajax({
							type: 'POST',
							dataType: 'json',
							async: false,
							url: '../blank_service_POS1/index.php',
							data: {funcion: "Consignacion", imp: factt }
						})
					).then(function(data, status, objRes){
						if(objRes.statusText == "OK" || objRes.statusText == "success"){
							if(data.data.mensaje == ''){
								var html_into = $(data.data.print);
								PrintConsig(html_into,0);
							}
						}
					});
				}
			});
		<?php endif; ?>	
		
		
        $('#artmodal').on('click', function () {
            $("#modalArticulo2").modal('show');
        });

		$('#ord_ref').on('click', function () {
            orden_referencia();
        });

        $('#modalArticulo2').on('shown.bs.modal', function () {
            table_arts.search('').draw();
			table_arts.columns.adjust().draw();
            $("#ref_product").click();
            $("#art_result_filter input").focus();
        }); 

        $('#modalArticulo2').on('hide.bs.modal', function () {
            $("#btn_add_obs").data("exia",0);
            var filas = $("td.details-control");
            if(filas.length >  0){
                filas.each(function(){
                    var tr = $(this).closest('tr');
                    var row = table_arts.row(tr);

                    if ( row.child.isShown() ) {
                        row.child.hide();
                        tr.removeClass('shown');
                    }
                });
            }
        });
        
        
        $('#idArtVence').on('click', function () {
            $("#modalArtVence").modal('show'); 
        });

        
        $("#art_result tbody").on("click", ".btn_add_detail", function(){
            $("#myModal_confirmacion").modal('show');
            var tr = $(this).parent().closest('tr');
            var row = table_arts.row(tr);
            var d = row.data();
            var id_articulo = d.id_art;
			
			<?php if($usa_atributos_en_articulos): ?>
			id_articulo = id_articulo.replace("'", "-");
			<?php endif; ?>
			
            var cliente = $("#type_client").data("id_client");
            var desbase = $("#btn_add_obs").data("pormod");
            var desivaa = $("#btn_add_obs").data("ivamod");
            var dsiva = $("#btn_add_obs").data("siniva"); 
            
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
					funcion: "getArticle2", 
					codbar: id_articulo, 
					client: cliente, 
					desb: desbase, 
					tip_ven: 5, 
					dsi: dsiva, 
					desiva:desivaa
				},
                success: function(res){
                    if(res.data != null && $("#type_client").data("id_client") !== undefined){
                        var data_row = res.data.data;
                        var canta = 0;
                        $("#detalles tbody tr[data-art='"+data_row.id_art+"']").find('[name=cant]').each(
                            function(){
                            canta += parseFloat($(this).val());
                        });
                        var sololect3 = '';
                        var oxd = 0;
                        if(res.data.dayiva == 1 && 3 > canta){
                            var ides = Math.abs(100-((res.data.desct*100)/data_row.vlr_venta)); 
                            var ireal = ((data_row.vlr_venta/(res.data.base))*(data_row.vlrIva/100));
                            data_row.vlr_venta = Math.round(data_row.vlr_venta - ireal);
                            data_row.dscto =(data_row.dscto > 0) ? ((data_row.vlr_venta*ides)/100) : 0;
                            res.data.desct = (data_row.vlr_venta - data_row.dscto);
                            data_row.total = Math.round((data_row.vlr_venta - data_row.dscto),2);
                            data_row.vlrIva = 0;
                            data_row.iva = 0;
                            res.data.base = 1;
                            sololect3 = ' readonly';
                        }else{
                            if(res.data.dayiva == 1 && 3 <= canta){oxd = 1;}
                            if(res.data.opcol == 1){oxd = 1;}
                            res.data.dayiva =0;  
                        }

                        var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");
						if(fila_art.length > 0 && res.data.bolsa == 1){
							var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
							cant_anter++;
							fila_art.eq(0).find('[name=cant]').val(cant_anter);
							fila_art.eq(0).find('[name=cant]').change();
							oxd = 1;
							$("#modalArticulo2").modal("hide");
                    		$("#btn_actualizar_rem").addClass("disable");
							return true;
						}
						
                        <?php if(!(in_array("L", $funciones))){echo "
                        if(fila_art.length > 0 && oxd == 0){
                            var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
                            cant_anter++;
                            fila_art.eq(0).find('[name=cant]').val(cant_anter);
                            fila_art.eq(0).find('[name=cant]').change();
                        }else{";}?>
						
                            var opc_pla = "<select class='form-control edit uniids' name='unids'>";
						
						
                            res.data.unids.forEach(function(W){
                                opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
                            });
                
                            opc_pla = opc_pla + "</select>";

                            var sololect = '';
                            var ivvaa = parseFloat(res.data.otro);
                            var ivvaa2 = parseFloat(res.data.otro2);
                            if(res.data.bolsa == 1){
                                var impcom = (1*ivvaa);
                                var impcom2 = 0;
                                sololect = ' readonly';
                            }else{
                                ipo_desc = res.data.base;
                                var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
                                var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
                            }

                            var sololect2 = " style='display:none' ";
                            var hpo = <?php if(in_array("OB", $funciones)){echo '1';}else{echo '0';}?>;
                            if((res.data.promo == 2 || res.data.promo == 3 || res.data.promo == 6) && (hpo == 1)){
                                sololect2 = "  ";
                            }
                        
                            var hpox = <?php if(in_array("BC", $funciones)){echo '1';}else{echo '0';}?>;
                            if(res.data.promo == 4  && hpox == 1){
                                sololect = ' readonly';
                            }

                            var nover = (res.data.opc == 0) ? " style='display:none' " : " ";
                            var nover2 = (res.data.opcol == 0) ? " disabled " : " ";
                                    

                            var fila = $("<tr data-art='"+data_row.id_art+"' class='tr_detalle'></tr>");
                            var fila_ref = $("<td name='ref'>"+data_row.referencia+"</td>");
                            var fila_nom = $("<td class='obsopc' name='nombre'>"+data_row.nombre+"</td>");
                            var fila_unidad = $("<td name='unidad'>"+opc_pla+"</td>");
                        
                            var fila_iva2 = $("<td name='iva2'>"+Math.round(data_row.vlrIva)+"%</td>");
						
                        
                            var fila_vlrventa = $("<td><input name='vlr_venta' data-id='"+data_row.id_art+"' type='text' value='"+data_row.vlr_venta.toFixed(2)+"' maxlength='15' min='0' class='form-control edit prec' "+sololect+" <?php echo $editpre;?>></input></td>");
                            var fila_cantinv = $("<td class='showexi'><abbr title='Existencias'>"+res.data.cant_inv.toString()+"</abbr></td>");
                            var fila_cant = $("<td><input name='cant' data-id='"+data_row.id_art+"' type='text' value='"+data_row.cant+"' maxlength='15' min='0' class='form-control edit cant' <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()'"+sololect3+"></input></td>");
                            var fila_color = $("<td><button type='button' class='btn btn-default btn-colors' "+nover2+"><i class='fas fa-ellipsis-v' style='font-size: 1em;'></i></button></td>");
                            var fila_dscto = $("<td></td>");
                            var fila_in_dscto = $("<input type='text' name='dscto' data-id='"+data_row.id_art+"' value='"+data_row.dscto+"' maxlength='11' min='0' class='form-control edit dscto' <?php if(!(in_array("M", $funciones)) or in_array("DA", $funciones)){echo 'readonly';}?> onclick='this.select()'></input>");
                            fila_in_dscto.data("dscto_und",data_row.dscto);
                            fila_dscto.append(fila_in_dscto);
                            fila_iva = $("<td name='iva' style='display:none'>"+data_row.iva+"</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td>");
                            var fila_total = $("<td name='total'>"+number_for1(data_row.total)+"</td>");
                            var fila_vlriva = $("<td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td>");
                            var fila_refresh2 = $("<td><button type='button' "+sololect2+" class='btn btn-default row_refresh2' data-id='"+data_row.id_art+"'><i class='fas fa-check' aria-hidden='true'></i></button></td>");
                            var fila_refresh = $("<td><button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+data_row.id_art+"'><i class='fa fa-upload' aria-hidden='true'></i></button></td>");
                            var fila_btn_del = $("<td><button type='button' class='btn btn-default <?php echo $delp;?>' data-id='"+data_row.id_art+"'><i class='fas fa-window-close' aria-hidden='true'></i></button></td><td><button type='button' "+nover+" class='btn btn-default ellipsis' style='border-radius: 0px !important;'><i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i></button></td>");
                            fila.append(fila_ref); 
                            fila.append(fila_nom);
                            fila.append(fila_unidad); 
                            fila.append(fila_iva2);
                            fila.append(fila_vlrventa); 
                            fila.append(fila_cantinv); 
                            fila.append(fila_cant); 
                            fila.append(fila_color); 
                            fila.append(fila_dscto); 
                            fila.append(fila_iva); 
                            fila.append(fila_total); 
                            fila.append(fila_vlriva); 
                            fila.append(fila_refresh2); 
                            fila.append(fila_refresh); 
                            fila.append(fila_btn_del);
						
							var costox_iva= (parseFloat(res.data.costpro)+(parseFloat(res.data.costpro)*parseFloat(data_row.vlrIva/100)));
							var desc_costox = parseFloat(res.data.desct);
							if(res.data.promo != 4  && costox_iva > desc_costox){
								fila.data("desct",costox_iva);
							}else{
								fila.data("desct",res.data.desct);
							}
						
                            fila.data("existe_inv",res.data.existe_inv);
                            fila.data("cant_inv",(res.data.cant_inv-canta));
                            fila.data("servv",res.data.servicio);
                            fila.data("bolsa",res.data.bolsa);
                            fila.data("otro",res.data.otro);
                            fila.data("otro2",res.data.otro2);
                            fila.data("costo",res.data.costpro);
                            fila.data("grupo",res.data.grupo);
                            fila.data("base",res.data.base);
                            
                            fila.data("viva",data_row.vlrIva);
                            fila.data("promo",res.data.promo);
                            fila.data("vlrvt",data_row.vlr_venta);
                            fila.data("grts",0);
                            fila.data("excl",res.data.excl);
                            fila.data("dayiva",res.data.dayiva);
                            fila.data("eqvlcia",data_row.eqv);
							fila.data("idund",data_row.art_unidad);
                            fila.data("nomeqvl","");
                            fila.data("lotee",res.data.lotee);
                            fila.data("extra",res.data.extra);
                            fila.data("cntpx",res.data.cntpx);
                            fila.data("atrib",res.data.opcol);
                            fila.data("stock",res.data.stock);

                            $("#detalles tbody").prepend(fila);

                            var v_ext = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;

                            if(res.data.servicio != 3){
                                if((res.data.cant_inv-canta) <= 0 && res.data.bolsa != 1 && v_ext==1){
                                    fila.find('[name="cant"]').val(0);
                                    fila.find('[name="total"]').text('$0.00');
                                    fila.find('[name="iva"]').text(0);
                                    fila.find('[name="impoo"]').text(0);
                                    fila.find('[name="impoo2"]').text(0);
                                    fila.css("background","#d9534f");
                                }else if((res.data.cant_inv-(canta+1)) <= res.data.stock && res.data.bolsa != 1 && res.data.stock > 0){

                                    $("#detalles tbody tr[data-art='"+data_row.id_art+"']").css("background","#ff9823");
                                }
                            }
							
							
                            fila.find('[name="vlr_venta"]').change();
						
							var saluniids = <?php echo $hab_uniids ?>;
						
                            var salpre = <?php echo $preciio ?>;
							var salcant = <?php echo $hab_cant ?>;
							var HSM = <?php echo $hab_sm ?>;
							
							if (HSM) {
								if (saluniids && res?.data?.unids?.length > 1) {
									fila.find('[name="unids"]').focus();
								} else if(salpre){
									fila.find('[name="vlr_venta"]').select();
								}else if(salcant){
									fila.find('[name="cant"]').select();
								}  
							}

                        <?php if(!(in_array("L", $funciones))){echo "}";}?>
                        summary();
						
						<?php if($usa_atributos_en_articulos): ?>
						if (res?.data?.atributo_id) {
							var iddss = 0;

							$("#detalles tbody tr").eq(iddss).data("dacolors", res.data.atributo_existencia_id);
							$("#detalles tbody tr").eq(iddss).data("nocolors", res.data.atributo_nombre);
							$("#detalles tbody tr").eq(iddss).data("colcant", res.data.atributo_existencia_cantida);
							$("#detalles tbody tr").eq(iddss).find('[name=cant]').change();
						}
						<?php endif; ?>
						
                    }else{
                        $("#myModal_confirmacion").modal('hide');
                        $('div.modal-backdrop.fade.in').remove()
                        mostrar_notificacion("¡NO SE PUEDE AGREGAR DETALLE! POR FAVOR INGRESE UN CLIENTE PRIMERO O ARTICULO ESTA EN INVENTARIO FISICO",3000);
                    }   
                    $("#modalArticulo2").modal("hide");
                    $("#btn_actualizar_rem").addClass("disable");
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    $("#myModal_confirmacion").modal('hide');
                    $('div.modal-backdrop.fade.in').remove()
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });

            return false;
        });
        

        $("#art_result tbody").on("click", "td.details-control", function(){

            var tr = $(this).closest('tr');
            var row = table_arts.row(tr);

            if ( row.child.isShown() ) {
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                var d = row.data();
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "getArtsDet", codbar: d.id_art, tip_ven: 5},
                    success: function(data){
                        var html ="";
                        if(data.data){

                            if(data.data.existencia.length > 0){
                               table_html = '<table class="table table-striped detalle_articulo"><thead><th>Centro. Costo</th><th>Cant. Existente</th><th>Vlr. Venta</th></thead><tbody>';  
                                var lista_cc = data.data.existencia;
                                var items = "";

                                lista_cc.forEach(function(ccexis){
                                    table_html = table_html+"<tr><td>"+ccexis.cc+"</td><td>"+ccexis.cant+"</td><td>"+ccexis.valor+"</td></tr>";
                                });
                                table_html = table_html+"</tbody></table>";
                            }
                            else{
                                table_html = "No hay información sobre existencias";
                            }

                            if(data.data.descuento.length > 0){
                                table_html2 = '<table class="table table-striped detalle_articulo"><thead><th>Tipo cliente</th><th>% Dscto. </th></thead><tbody>';  
                                var lista_desc = data.data.descuento;
                                var items = "";
                                lista_desc.forEach(function(ccdesc){
                                    table_html2 = table_html2+"<tr><td>"+ccdesc.concepto+"</td><td>%"+ccdesc.porcentaje+"</td></tr>";
                                });

                                table_html2 = table_html2+"</tbody></table>";
                            }else{
                                table_html2 = "No hay información sobre descuentos";
                            }

                            if(data.data.ubicacion.length > 0){
                                table_html3 = '<table class="table table-striped detalle_articulo"><thead><th>Bodega </th><th>Pasillo</th><th>Columna</th><th>Fila</th></thead><tbody>';    
                                var lista_ubi = data.data.ubicacion;
                                var items_u = "";
                                lista_ubi.forEach(function(ubi){
                                    table_html3 = table_html3+"<tr><td>"+ubi.bodega+"</td><td>"+ubi.pasillo+"</td><td>"+ubi.columna+"</td><td>"+ubi.fila+"</td></tr>";
                                });

                                table_html3 = table_html3+"</tbody></table>";
                            }else{
                                table_html3 = "No hay ubicación relacionada a este artículo";
                            }

                            var prop = '<?php echo ($cajero["es"] == true) ? "hidden" : ""; ?>';

                            var html_master = '<div class="row detalle_panel"><div class="col-lg-8">'+table_html+'</div><div class="col-lg-4">'+table_html2+'</div></div>';
                            var tabs = '<ul class="nav nav-tabs" role="tablist"><li role="presentation" class="active"><a href="#caracteristicas'+d.id_art+'" aria-controls="caracteristicas" role="tab" data-toggle="tab">Caracteristicas</a></li><li role="presentation"><a href="#existencia'+d.id_art+'" aria-controls="profile" role="tab" data-toggle="tab">Existencia</a></li><li role="presentation"><a href="#ubicacion_art'+d.id_art+'" aria-controls="profile" role="tab" data-toggle="tab">Ubicación</a></li></ul><div class="tab-content"><div role="tabpanel" class="tab-pane active" id="caracteristicas'+d.id_art+'"><div class="detail_panel"><img src="'+data.data.logo+'" alt="" height="120px"><div style="padding: 1em 5em;"><h4>'+d.nombre+'</h4><p>'+d.carac+'</p><h4 '+prop+'>'+d.codbar+'</h4></div></div></div><div role="tabpanel" class="tab-pane" id="existencia'+d.id_art+'">'+html_master+'</div><div role="tabpanel" class="tab-pane" id="ubicacion_art'+d.id_art+'"><div class="row detalle_panel"><div class="col-lg-12">'+table_html3+'</div></div></div></div>';
                            row.child(tabs).show();
                            tr.addClass('shown');

                        }

                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
            }
        }); 
        
        function capitalize(str) {
          const lower = str.toLowerCase();
          return str.charAt(0).toUpperCase() + lower.slice(1);
        }
    
        $(document).on("click", ".showexi", function(){

            var fila = $(this).parent();   
            var ref = fila.find('[name="ref"]').text();
            var nombre = fila.find('[name="nombre"]').text();
            var pos = (nombre.indexOf("(Dscto") > 1) ? nombre.indexOf("(Dscto") : nombre.length;
            nombre = nombre.substring(0,pos);

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getExiDet", codbar: fila.data("art")},
                success: function(data){
                    var table_html ="";
                    if(data.data){
                        table_html = '<h6 class="mb-2" style="font-weight: bold; padding-top: 10px;">'+ref+' - '+nombre+'</h6>';
                        table_html += '<ul class="list-group mt-1">';
                        table_html += '<li class="list-group-item py-1 text-left">';
                        table_html += '<span class="badge badge-light">EXIST.</span>';
                        table_html += '<strong><small>SEDE</small></strong>';
                        table_html += '</li>';
                        if(data.data.existencia.length > 0){
                            var lista_cc = data.data.existencia;
                            lista_cc.forEach(function(ccexis){
                                var col = ccexis.cant < 1 ? "badge-red" : "";
                                table_html += '<li class="list-group-item py-0 text-left" style="padding-top: 2px !important;">';
                                table_html += '<span class="badge ' + col + '">'+ccexis.cant+'</span>';
                                table_html += '<small>'+capitalize(ccexis.cc)+'</small>';
                                table_html += '</li>';
                            });
                        } else {
                            table_html += '<li class="list-group-item text-center py-1 px-1">';
                            table_html += '<small>No hay información de existencias</small>';
                            table_html += '</li>';
                        }

                        table_html += '</ul>';

                        Swal.fire({
                            html: table_html,
                            showConfirmButton: false,
                            showCloseButton: true,
                            animation: false,
                            customClass: "swal2-wide",
                        });
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });

        }); 


        $("#cotizacion #cedula").autocomplete({
            source: function (request, response) {
                var request =  $.ajax({
                    url: '../blank_service_POS/index.php',
                    type: 'POST',
                    dataType: "json",
                    data: {
                        funcion: "getClientName",
                        term: request.term
                    }
                });

                request.done(function (clientList) {
                    response($.map(clientList.data.slice(0,10), function (client) {
                        return {
                            label: client.razon,
                            value: client.id
                        }
                    }));
                });

                request.fail(function (jqXHR, textStatus, errorThrown) {
                    response({
                        label: 'No Hay Cliente',
                        value: 0
                    });
                });

            },
            minLength: 2,
            select: function (event, ui) {
                event.preventDefault();
                $('#cedula').val(ui.item.label);
                $('#cedula').data("id",ui.item.value);
				$("#cotizacion").submit();
            },
            enter: function (event, ui) {
                event.preventDefault();
                $('#cedula').val(ui.item.label);
                $('#cedula').data("id",ui.item.value);
				$("#cotizacion").submit();
            }
        });

        $("#form_articulos #code_bar").autocomplete({
            minLength:2,
            source: function( request, response ) {
                $.ajax({
                  url: '../blank_service_POS/index.php',
                  type: 'POST',
                  dataType: "json",
                  data: {
                    funcion: "getArticleName",
                    term: request.term,
                    tip_ven: $('#form_tipo_venta [name*="tipo_venta"]').val(),
					cliente:  $("#type_client").data("id_client"),
                  },
                  success: function( data ) {
					  response($.map(data?.data?.slice(0,100), function (product) {
						return {
							label: product.label,
							value: product.label,
							ref: product.ref
						}
                     }));
                  }
                });
            },
			select: function (event, ui) {
				event.preventDefault();
				$("#form_articulos #code_bar").val(ui.item.ref);
				$("#form_articulos #code_bar").submit();
			},
			enter: function (event, ui) {
				event.preventDefault();
				$("#form_articulos #code_bar").val(ui.item.ref);
				$("#form_articulos #code_bar").submit();
			}
        });

        $( "#vendedor" ).autocomplete({
            source: function (request, response) {
                var request =  $.ajax({
                    url: '../blank_service_POS/index.php',
                    dataType: "json",
                    data: {
                        funcion: "getVendedorName",
                        term: request.term
                    }
                });

                request.done(function (vendedorList) {
                    response($.map(vendedorList.data.slice(0,10), function (vendedor) {
                        return {
                            label: vendedor.razon,
                            value: vendedor.id
                        }
                    }));
                });

                request.fail(function (jqXHR, textStatus, errorThrown) {
                    response({
                        label: 'No Hay Cliente',
                        value: 0
                    });
                });

            },
            minLength: 3,
            select: function (event, ui) {
                event.preventDefault();
                $('#vendedor').val(ui.item.label);
                $('#vendedor').data("id",ui.item.value);
            }
        });
        
        

        var formulario = document.querySelector("#cotizacion");
        formulario.onsubmit = function(){
            var cedulaID = $("#cedula").data("id");
            var v_dc = <?php if(in_array("I", $funciones)){echo '1';}else{echo '0';}?>;
            $("#loading").removeClass("disable");
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getClient", clien: cedulaID },
                success: function(res){
                    if(res.data != null && res.data.length == 1){

                        <?php
                        if(in_array("X", $funciones)){
                        echo "
                        window.parent.document.getElementById('div_contrl_abas').style.pointerEvents = 'none';
                        window.parent.document.getElementById('css3menut').querySelector('li ul li a#item_115').parentNode.style.pointerEvents='none';";
                        }
                        ?>

                        if(v_dc){
                            $("#btn_cliente_det").prop("disabled",false);
                            $("#btn_cliente_det").addClass("animated bounce");
                        }
                        $("#name_client").text(res.data[0][4]);
                        $("#type_client").text(res.data[0][1]);
                        $("#type_client").data("type",res.data[0][2]);
                        $("#type_client").data("id_client",res.data[0][3]);
                        $("#camcli").prop("disabled",false);
                        $("#btn_add_obs").data("puntos",0);

                        $("#type_client").data("excento",res.data[0][5]);
                        $("#cedula").prop("readonly",true);
                        
                        
                        getAnticiposConNC(res.data[0][11], res.data[0][12]);
                        $("#up-detalle-cliente").removeClass("hide");
                        
                        
                        $("#btnModalPagar").prop("disabled",false);
                        if($("#sec_detalles").length > 0){
                            var seccion = $("#form_articulos");
                            if(seccion.hasClass("disable")){
                                seccion.removeClass("disable");
                            }
                        }

                        if(res.data[0][7] != 0){
                            $(".aiu").removeClass("aiu");
                            $("#table-summary tbody tr td").css("padding", "3px");
                            $(".auiii").css("margin", "1px");
                        }
                        
                        
                        if(res.data[0][8] != 0){$("#block-rete-fuente").removeClass("hide");}
                        if(res.data[0][9] != 0){$("#block-rete-iva").removeClass("hide");}
                        if(res.data[0][10] != 0){$("#block-rete-ica").removeClass("hide");}
                        

                        $("#btn_cliente_det").data("id_cliente",res.data[0][4]);
                        $("#code_bar").focus();
                        $("#loading").addClass("disable");


                        var idcliente = $("#type_client").data("id_client");
                        <?php if(in_array("CR",$funciones)){ echo 'get_remisiones_client();';} ?>
                        buscar_notas_credito();

                        $("#detalles_anticipo tbody").empty();
                        $.when(
                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {
									funcion: "getClientAnticipo", 
									id_cliente: idcliente,
									anti_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
								}
                            })
                        ).then(function(data, status, objRes){
                            if(objRes.statusText == "OK" || objRes.statusText == "success"){
                                if(data.data != null){
                                    var lista_anticipos = data.data;
                                    
                                    lista_anticipos.forEach(function(anti){
                                        var col_anticipo = $(
											"<tr class='fila-anticipo'>"+
												"<td class='disable'>"+anti.id_mov+"</td>"+
												"<td>"+
													"<input type='number' min='0' name='monto' class='form-control anticipo-monto' />"+
												"</td>"+
												"<td class='saldo'>"+number_for(parseInt(anti.saldo))+"</td>"+
												"<td class='saldo-pendiente'>"+number_for(parseInt(anti.saldo))+"</td>"+
												"<td>"+anti.id_ban_caj+"</td>"+
												"<td class='mov_ban_caj disable'>"+anti.id_mov_bancaj+"</td>"+
												"<td class='tipo_fuente disable'>"+anti.tipo_fuente+"</td>"+
											"</tr>"
										);
										
                                        $("#detalles_anticipo tbody").append(col_anticipo);
                                    });
                                }
                            }else{
                                console.log("error de respuesta al crear cliente");
                            }
                        });
						
						$("#detalles_cred_aprobados tbody").empty();
                        $.when(
                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {funcion: "getClientCreditosAprobados", id_cliente: idcliente }
                            })
                        ).then(function (data, status, objRes) {
                            if (objRes.statusText == "OK" || objRes.statusText == "success") {
                                if (data.data != null) {
                                    var lista_cred_aprobados = data.data;
                                    
                                    lista_cred_aprobados.forEach(function(credi){
                                        var col_cred_aprobads = $(
											"<tr class='fila-cred_aprobados'>"+
												"<td class='disable'>"+credi.id+"</td>"+
												"<td class='text-center'>"+
                                                    "<input type='checkbox' class='cred-monto'>"+ 
												"</td>"+
												"<td class='text-right saldo-credapro' data-cred_aprobado_id='"+ credi.id +"'>" + number_for(parseInt(credi.saldo)) + "</td>"+
												"<td class='text-center'>" + credi.serial + "</td>"+
											"</tr>"
										);
										
                                        $("#detalles_cred_aprobados tbody").append(col_cred_aprobads);
                                    });
                                }
                            }else{
                                console.log("error de respuesta al crear cliente");
                            }
                        });
						
						
						
						if(res.data[0][16] != "{\"\":\"\",\"0\":\"SUCURSAL PRINCIPAL\",}"){
							var dtx_dir = JSON.parse(res.data[0][17])
							Swal.fire({
							  title: "SUCURSAL",
							  text:  "Elija la sucursal del cliente",
							  input: "select",
							  inputOptions: JSON.parse(res.data[0][16]),
							  confirmButtonText: "Continuar",
							  showLoaderOnConfirm: true,
							  inputValidator: (value) => {
                                    return new Promise((resolve) => {
									if(value != ''){
										$("#btn_add_obs").data("surica",parseInt(value)); 
										$("#btn_add_obs").data("dircl", dtx_dir[parseInt(value)]);
										resolve();
									}else{
										resolve("No ha seleccionado la sucursal");
									}
								})
							  },
							  allowOutsideClick: false,
							  allowEscapeKey: false
							});
						}
						$("#btn_add_obs").data("uuidx",res.data[0][18]);

                    }else{
                        $("#loading").addClass("disable");
                        $.confirm({
                            icon: 'fa fa-warning',
                            title: 'Error',
                            content: '<center>EL CLIENTE NO EXISTE</center>',
                            useBootstrap: false, 
                            boxWidth: '50%',
                            buttons: { cerrar: { text: 'OK' } },
                            autoClose: 'cerrar|1500',
                            type: 'red'
                        });
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   

                    var seccion = $("#form_articulos");
                    if(!seccion.hasClass("disable")){
                        seccion.addClass("disable");
                    }
                    $("#name_client").val('');
                    $("#type_client").val('');
                }
            });

            return false;
        }


        $("#fac_pro").on("click",function(){

            $("#form_articulos").addClass("disable");
            var cliente = $("#type_client").data("id_client");

            clearLocalStorage();
            $("[name*=cotizacion_cod]").data("codcot",'');
            $("#btn_add_obs").data("obb",'');
            $("#btn_cotizar").removeClass("disable");
            $("#btn_actualizar_cot").addClass("disable");
            $("#btn_remisionar").removeClass("disable");
            $("#btn_actualizar_rem").addClass("disable");
            $("#btn_add_obs").data("remi","");
			
            $("#artmodal").addClass("disable");
            $("[name*=cotizacion_cod]").text("");

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
					funcion: "getDocumento_remi",
					cli: cliente, 
					proj: 0,
					rem_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
				},
                asyn: false,
                success: function(res){
                    if(res.data.items.length > 0){
						
						$("#section_entrega_parcial").addClass("disable");
                        $("#section_entrega_parcial").data("tiene_remi", true);
						
                        $("#btn_add_obs").data("remi","rem");
						
                        $("#modalCotizacion").modal('hide');
                        $("#modalCotizacion2").modal('hide');
                        $("#detalles tbody").empty();
                        $("#btn_add_obs").data("obb",res.data.obs);
						
						
                        generar_detalle_rem(res.data.items);
                        $("#btn_remisionar").addClass("disable");
                        $("#btn_actualizar_rem").addClass("disable");
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        });


        function generar_detalle_rem(items){
            items.forEach(function(item){
                var edl = 0;
                var edl2 = '';
                var opc_pla = "<select class='form-control edit' name='unids'>";
				
                item.unids.forEach(function(W){
					
                    opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
                    edl = W[1];
                    edl2 = W[3];
                });
                
                var iva_pp = parseFloat((item.vlrIva/100)); 
                var iva_por_rr = parseFloat(iva_pp+1);
                var subtot = ((item.precio_v*item.cant)-(item.dscto*item.cant)); 

                var ivvaa = parseFloat(item.otro);
                var ivvaa2 = parseFloat(item.otro2);
                if(item.bolsa == 1){
                    var impcom = (item.cant*ivvaa);
                    var impcom2 = 0;
                }else{
                    ipo_desc = item.base;
                    var impcom = (parseFloat(item.otro) < 1) ? ((subtot/ipo_desc)*(ivvaa)) : (item.cant*ivvaa);
                    var impcom2 = (parseFloat(item.otro2) < 1) ? ((subtot/ipo_desc)*(ivvaa2)) : (item.cant*ivvaa2);
                }
                var iva_pes = parseFloat((subtot/item.base)*iva_pp);
				
                var lineaRTotal = (item.precio_v * parseFloat(item.cant))  + impcom + impcom2;

                var fila = $(
					"<tr data-art='"+item.id_art+"' data-idac='"+item.id_ac+"' class='tr_detalle'>"+
						"<td name='ref'>"+item.ref+"</td>"+
						"<td class='obsopc' name='nombre'>"+item.nombre+"</td>"+
						"<td name='unidad'>"+opc_pla+"</td>"+
						"<td name='iva2'>"+Math.round(item.vlrIva)+"%</td>"+
						"<td>"+
							"<input name='vlr_venta' data-id='"+item.id_art+"' type='text' value='"+item.precio_v.toFixed(2)+"' maxlength='15' min='0' class='form-control edit' disabled />"+
						"</td>"+
						"<td class='showexi'>"+
							"<abbr title='Existencias'>"+item.cant_inv.toString()+"</abbr>"+
						"</td>"+
						"<td>"+
							"<input name='cant' data-id='"+item.id_art+"' type='text' value='"+item.cant+"' maxlength='15' min='0' class='form-control edit cant' <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()' />"+
						"</td>"+
						"<td>"+
							"<button type='button' class='btn btn-default btn-colors' disabled>"+
								"<i class='fas fa-ellipsis-v' style='font-size: 1em;'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<input type='text' name='dscto' data-id='"+item.id_art+"' value='"+item.dscto+"' maxlength='11' min='0' class='form-control edit dscto' disabled readonly onclick='this.select()' />"+
						"</td>"+
						"<td name='iva' style='display:none'>"+iva_pes+"</td>"+
						"<td name='impoo' style='display:none'>"+impcom+"</td>"+
						"<td name='impoo2' style='display:none'>"+impcom2+"</td>"+
					
						"<td name='total' style='display:none'>"+number_for1(parseFloat(item.tot))+"</td>"+
                        "<td name='vlr_total_new'>"+number_for1(parseFloat(lineaRTotal))+"</td>" +
					
						"<td name='vlr_iva' style='display:none'>"+item.vlrIva+"</td>"+
						"<td>"+
							"<button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+item.id_art+"'>"+
								"<i class='fa fa-upload' aria-hidden='true'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<button type='button' class='btn btn-default row_del' data-id='"+item.id_art+"'>"+
								"<i class='fas fa-window-close' aria-hidden='true'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<button type='button' style='display:none' class='btn btn-default ellipsis' style='border-radius: 0px !important;'>"+
								"<i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i>"+
							"</button>"+
						"</td>"+
					"</tr>"
				);
                
                fila.data("cant_irem", item.cant_inv);
				
				
				fila.data("eqvlcia",edl);
				fila.data("idund",item.art_unidad);
                fila.data("nomeqvl",edl2);
                fila.data("lotee",'0');
                fila.data("extra",'');
                fila.data("existe_inv",item.existe_inv);
                fila.data("servv",item.servicio);
                fila.data("bolsa",item.bolsa);
                fila.data("otro",item.otro);
                fila.data("otro2",item.otro2);
                fila.data("grupo",item.grupo);
                fila.data("base",item.base);
                fila.data("viva",item.vlrIva);
                fila.data("promo",0);
                fila.data("vlrvt",item.precio_v);
                fila.data("grts",0);
                fila.data('excl',item.excl);
                fila.data("dayiva",0);
                fila.data("dacolors",item.opcol);
                var verc = (item.opcol != '0') ? 1 : 0;
                fila.data("atrib",verc);
                fila.data("colcant",item.excol);
				fila.data("stock",0);

                $("#detalles tbody").append(fila);

                setTimeout(function(){
                  fila.eq(0).find('[name=cant]').change();
                }, 300);
            });
        }

        function verificar_existencia2(filas){
            filas.each(function(i,e){
                var fila = $(this);
                var id_ar = fila.attr("data-art");
                var comp = fila.find('[name="cant"]').val();
                fila.data("existe_inv","ok");
                fila.data("cant_inv",comp);
                fila.find('[name="vlr_venta"]').parent().next().text(comp);
            }); 
        }


        


        $("#btn_cliente_det").on("click",function(){
            var identi = $(this).data("id_cliente");
            $.confirm({
                content: function () {
                    var self = this;
                    return $.ajax({
                        url: '../blank_service_POS/index.php',
                        dataType: 'json',
                        method: 'post',
                        data: { funcion : 'getClientDet', id_cliente : identi, tipo: 16, tipo_venta: 5}
                    }).done(function (response) {
                        var detallesp = $("#detalles tbody tr");
                        if(detallesp.length > 0){
							
							let searchString = /disabb/g;
							let replacementString = 'disabled';
							
                            self.setContent(response.data.replace(searchString, replacementString));
                        }else{
							let searchString = /disabb/g;
							let replacementString = '';
							
                            self.setContent(response.data.replace(searchString, replacementString));
                        }
                        setTimeout(function(){
                            $('#cotizador').select2();
                        },500);
                    }).fail(function(){
                        self.setContent('Ocurrió un error al realizar la petición');
                    });
                },
                useBootstrap: false,
                boxWidth: '50%',
                title: ''
            });
            
        });

        $("#btn_add_obs").on("click",function(){
            var txt='';
            if($("#btn_add_obs").data("obb") != '' && $("#btn_add_obs").data("obb") != undefined){
                txt=$("#btn_add_obs").data("obb");
            }
            Swal.fire({
                title: 'Observacion',
                input: 'textarea',
                inputValue: txt,
                inputPlaceholder: 'Observacion',
                confirmButtonText: 'Continuar',
                showLoaderOnConfirm: true,
                showCancelButton: true,
                allowOutsideClick: false,
                allowEscapeKey: false,
                inputValidator: (value) => {
                    $("#btn_add_obs").data("obb",value);
                }
            })
        });
						
		function agregarPromoProductoCruzado(productoPromo) {
			
			if (!productoPromo.codbar || !productoPromo.articulo_cruzado_valor) {
				return;
			}
			
			$.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
                    funcion: "getArticle", 
                    codbar: productoPromo.codbar, 
                    client: productoPromo.client, 
                    tip_ven: productoPromo.tip_ven, 
                    desb: productoPromo.desb, 
                    dsi: productoPromo.dsi, 
                    desiva: productoPromo.desiva 
                },
                success: function (res) {
                    if (res.data != null && res.data.lotee != 'ven') {
                        var data_row = res.data.data;
                        var canta = 0;
                        
                        let art_promocion_id = data_row?.promocion_id || 0;
                        let art_promocion_tipo = data_row?.promocion_tipo || 0;
                        const PROMO_DOS_X_UNO = 7;
                        
                        $("#detalles tbody tr[data-art='"+data_row.id_art+"']").find('[name=cant]').each(
                            function(){
                            canta += parseFloat($(this).val());
                        });

                        sololect3 = '';

                        let oxd = 0;
						
						data_row.vlr_venta = parseFloat(productoPromo.articulo_cruzado_valor);

                        if (res.data.dayiva == 1 && 3 > canta) {
                            var ides = Math.abs(100 - ((res.data.desct * 100) / data_row.vlr_venta)); 

                            var ireal = ((data_row.vlr_venta / (res.data.base)) * (data_row.vlrIva / 100));

                            data_row.vlr_venta = Math.round(data_row.vlr_venta - ireal);

                            data_row.dscto =(data_row.dscto > 0) ? ((data_row.vlr_venta * ides) / 100) : 0;

                            res.data.desct = (data_row.vlr_venta - data_row.dscto);
                            data_row.total = Math.round((data_row.vlr_venta - data_row.dscto), 2);
                            data_row.vlrIva = 0;
                            data_row.iva = 0;
                            res.data.base = 1;
                            sololect3 = ' readonly';
                        } else {
                            if(res.data.dayiva == 1 && 3 <= canta) {
                                oxd = 1;
                            }

                            

                            res.data.dayiva = 0;
                        }

                        var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");

                        if (fila_art.length > 0 && res.data.bolsa == 1) {
                            var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(), 10);
                            cant_anter++;
                            fila_art.eq(0).find('[name=cant]').val(cant_anter);
                            fila_art.eq(0).find('[name=cant]').change();
                            oxd = 1;

                            return true;
                        }
					
                        const mainArtPromoId = $("#detalles tbody tr[data-art='"+productoPromo.main_art_promo_id+"']");
                        let mainArtPromoCant = mainArtPromoId.eq(0).find('[name=cant]').val();

                        <?php 
                            if (!in_array("L", $funciones)) {
                                echo "
                                    if(fila_art.length > 0 && oxd == 0){
                                        fila_art.eq(0).find('[name=cant]').val(mainArtPromoCant); // cant_anter
                                        fila_art.eq(0).find('[name=cant]').change();
                                    }else{ ";
                            }
                        ?>

                        var opc_pla = "<select class='form-control edit uniids' name='unids'>";
                        res.data.unids.forEach(function(W){


                            opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
                        });

                        opc_pla = opc_pla + "</select>";

                        var sololect = '';
                        var ivvaa = parseFloat(res.data.otro);
                        var ivvaa2 = parseFloat(res.data.otro2);
                        if(res.data.bolsa == 1){
                            var impcom = (1*ivvaa);
                            var impcom2 = 0;
                            sololect = ' readonly';
                        }else{
                            ipo_desc = res.data.base;
                            var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
                            var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
                        }

                        var sololect2 = " style='display:none' ";
                        var hpo = <?php if(in_array("OB", $funciones)){echo '1';}else{echo '0';}?>;
                        if((res.data.promo == 2 || res.data.promo == 3 || res.data.promo == 6) && (hpo == 1)){
                            sololect2 = "  ";
                        }

                        var hpox = <?php if(in_array("BC", $funciones)){echo '1';}else{echo '0';}?>;
                        if(res.data.promo == 4  && hpox == 1){
                            sololect = ' readonly';
                        }

                        var nover = (res.data.opc == 0) ? " style='display:none' " : " ";
                        var nover2 = (res.data.opcol == 0) ? " disabled " : " ";

                        var fila = $(
                            "<tr data-art='" + data_row.id_art + "' class='tr_detalle' data-promoart='" + productoPromo.main_art_promo_id + "'>" +
                                "<td name='ref'>" + data_row.referencia + "</td>" +
								"<td class='obsopc' name='nombre'>" + data_row.nombre + " <b style='background-color: yellow; color: black;'>PROMO</b>" + "</td>" +
                                "<td name='unidad'>" + opc_pla + "</td>" +
                                "<td name='iva2'>" + Math.round(data_row.vlrIva) + "%</td>" + 
                                "<td>" + 
                                    "<input name='vlr_venta' data-id='" + data_row.id_art + "' type='text' value='" + data_row.vlr_venta.toFixed(2) + "' maxlength='15' min='0' class='form-control edit prec' "+sololect+" <?php echo $editpre;?>/>" + 
                                "</td>" + 
                                "<td class='showexi'>" +
                                    "<abbr title='Existencias'>" + res.data.cant_inv.toString() + "</abbr>" + 
                                "</td>" +
                                "<td>" + 
                                    "<input name='cant' data-id='" + data_row.id_art + "' type='text' value='" + data_row.cant + "' maxlength='15' min='0' class='form-control edit cant' <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()'"+sololect3+"></input>" +
                                "</td>" +
                                "<td>" + 
                                    "<button type='button' class='btn btn-default btn-colors' " + nover2 + ">" +
                                        "<i class='fas fa-ellipsis-v' style='font-size: 1em;'></i>" +
                                    "</button>" + 
                                "</td>" + 
                                "<td>" + 
                                    "<input type='text' name='dscto' data-id='"+data_row.id_art+"' value='"+data_row.dscto+"' min='0' maxlength='11' class='form-control edit dscto' <?php if(!(in_array("M", $funciones)) or in_array("DA", $funciones)){echo 'readonly';}?> onclick='this.select()' />" +
                                "</td>" +
                                "<td name='iva' style='display:none'>" + data_row.iva + "</td>" +
                                "<td name='impoo' style='display:none'>" + impcom + "</td>" +
                                "<td name='impoo2' style='display:none'>" + impcom2 + "</td>" +

                                "<td name='total' style='display:none'>"+number_for1(data_row.total)+"</td>" +
                                "<td name='vlr_total_new'>"+number_for1(data_row.vlr_venta)+"</td>" +

                                "<td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td>"+
                                "<td>" + 
                                    "<button type='button' "+sololect2+" class='btn btn-default row_refresh2' data-id='"+data_row.id_art+"'>" +
                                        "<i class='fas fa-check' aria-hidden='true'></i>" +
                                    "</button>" +
                                "</td>" + 
                                "<td>" + 
                                    "<button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+data_row.id_art+"'>" + 
                                        "<i class='fa fa-upload' aria-hidden='true'></i>" + 
                                    "</button>" + 
                                "</td>" + 
                                "<td>" + 
                                    "<button type='button' class='btn btn-default <?php echo $delp;?>' data-id='"+data_row.id_art+"'>" + 
                                        "<i class='fas fa-window-close' aria-hidden='true'></i>" + 
                                    "</button>" + 
                                "</td>" + 
                                "<td>" + 
                                    "<button type='button' "+nover+" class='btn btn-default ellipsis' style='border-radius: 0px !important;'>" + 
                                        "<i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i>" + 
                                    "</button>" + 
                                "</td>" + 
                            "</tr>"
                        );



                        var costox_iva= (parseFloat(res.data.costpro)+(parseFloat(res.data.costpro)*parseFloat(data_row.vlrIva/100)));
                        var desc_costox = parseFloat(res.data.desct);
                        if(res.data.promo != 4  && costox_iva > desc_costox){
                            fila.data("desct",costox_iva);
                        }else{
                            fila.data("desct",res.data.desct);
                        }

                        fila.data("existe_inv",res.data.existe_inv);
                        fila.data("cant_inv",(res.data.cant_inv-canta));
                        fila.data("servv",res.data.servicio);
                        fila.data("bolsa",res.data.bolsa);
                        fila.data("otro",res.data.otro);
                        fila.data("otro2",res.data.otro2);
                        fila.data("costo",res.data.costpro);
                        fila.data("grupo",res.data.grupo);
                        fila.data("base",res.data.base);

                        fila.data("viva",data_row.vlrIva);

                        fila.data("promo", productoPromo.promo_tipo);
                        fila.data("promocion_id", productoPromo.promo_id);

                        fila.data("vlrvt",data_row.vlr_venta);
                        fila.data("grts",0);
                        fila.data("excl",res.data.excl);
                        fila.data("dayiva",res.data.dayiva);
                        fila.data("eqvlcia",data_row.eqv);
                        fila.data("idund",data_row.art_unidad);
                        fila.data("nomeqvl","");
                        fila.data("lotee",res.data.lotee);
                        fila.data("extra",res.data.extra);
                        fila.data("cntpx",res.data.cntpx);
                        fila.data("atrib",res.data.opcol);
                        fila.data("stock",res.data.stock);

                        $("#detalles tbody").prepend(fila);

                        var v_ext = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;

                        if(res.data.servicio != 3){
                            if((res.data.cant_inv-canta) <= 0 && res.data.bolsa != 1 && v_ext==1){
                                fila.find('[name="cant"]').val(0);
                                fila.find('[name="total"]').text('$0.00');
                                fila.find('[name="iva"]').text(0);
                                fila.find('[name="impoo"]').text(0);
                                fila.find('[name="impoo2"]').text(0);
                                fila.css("background","#d9534f");
                            }else if((res.data.cant_inv-(canta+1)) <= res.data.stock && res.data.bolsa != 1 && res.data.stock > 0){

                                $("#detalles tbody tr[data-art='"+data_row.id_art+"']").css("background","#ff9823");
                            }
                        }

                        fila.find('[name="vlr_venta"]').change();
                        var saluniids = <?php echo $hab_uniids; ?>;

                        var salpre = <?php echo $preciio ?>;
                        var salcant = <?php echo $hab_cant ?>;
                        var HSM = <?php echo $hab_sm ?>;

                        if (HSM) {
                            if (saluniids && res?.data?.unids?.length > 1) {
                                fila.find('[name="unids"]').focus();
                            } else if(salpre){
                                fila.find('[name="vlr_venta"]').select();
                            } else if (salcant) {
                                fila.find('[name="cant"]').select();
                            }  
                        }
								
						fila.find('[name=unids]').prop("disabled", true);
						fila.find('[name=vlr_venta]').prop("readonly", true);
						fila.find('[name=dscto]').prop("readonly", true);
						fila.find('[name=cant]').prop("readonly", true);

                        agregar_cambiado(fila,"I");

                        <?php if(!(in_array("L", $funciones))){echo "}";}?>
						$("#code_bar").focus();
                        summary();

                        <?php if($usa_atributos_en_articulos): ?>
                        if (res?.data?.atributo_id) {
                            var iddss = 0;

                            $("#detalles tbody tr").eq(iddss).data("dacolors", res.data.atributo_existencia_id);
                            $("#detalles tbody tr").eq(iddss).data("nocolors", res.data.atributo_nombre);
                            $("#detalles tbody tr").eq(iddss).data("colcant", res.data.atributo_existencia_cantida);
                            $("#detalles tbody tr").eq(iddss).find('[name=cant]').change();
                        }
                        <?php endif; ?>
                        
                    }else{
                        $("#myModal_confirmacion").modal('hide');
                        $('div.modal-backdrop.fade.in').remove();

                        if(res.data != null){
                                var message = $('<div class="alert alert-danger" id="modal_message" role="alert"><strong>NO SE HA ENCONTRADO EL ARTICULO </strong></div>');
                        }else{
                            var message = $('<div class="alert alert-danger" id="modal_message" role="alert"><strong>EL ARTICULO ESTA VENCIDO O ESTA EN INVENTARIO FISICO</strong></div>');
                        }

                        $("#modal_info .modal-content").append(message);
                        $("#modal_info").modal("show");
                        setTimeout(function(){
                            $("#modal_info .modal-content").empty();
                            $("#modal_info").modal('hide');
                            $("#code_bar").focus();
                        },2000);
                    }
                    $("#btn_actualizar_rem").addClass("disable");
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    $("#myModal_confirmacion").modal('hide');
                    $('div.modal-backdrop.fade.in').remove()
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
		}

        var f_articulo = document.querySelector("#form_articulos");
						
        f_articulo.onsubmit = function(){
            
            if ($("#type_client").data("id_client") !== undefined) {
                var cc = <?php echo $this->sc_temp_usr_centrocostos ; ?> ;
                var cb = $("#form_articulos #code_bar").val();
                var cb2 = "";
				
				<?php if($usa_atributos_en_articulos): ?>
				cb = cb.replace("'", "-");
				<?php endif; ?>
				
                if (cb != "") {

                    $("#myModal_confirmacion").modal('show');
                    var cliente = $("#type_client").data("id_client");
                    var tiip2 = $('#form_tipo_venta [name*="tipo_venta"]').val();
                    var desbase = $("#btn_add_obs").data("pormod");
                    var desivaa = $("#btn_add_obs").data("ivamod");
                    var dsiva = $("#btn_add_obs").data("siniva"); 
					
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {
							funcion: "getArticle", 
							codbar: cb, 
							client: cliente, 
							tip_ven: tiip2, 
							desb: desbase, 
							dsi:dsiva, 
							desiva:desivaa 
						},
                        success: function (res) {
                            if (res.data != null && res.data.lotee != 'ven') {
                                var data_row = res.data.data;
                                var canta = 0;
								
								let art_promocion_id = data_row?.promocion_id || 0;
                                let art_promocion_tipo = data_row?.promocion_tipo || 0;
                                const PROMO_DOS_X_UNO = 7;
								const PROMO_PRODUCTO_CRUZADO = "8";
								
								if (art_promocion_tipo != PROMO_DOS_X_UNO) { 
									$("#detalles tbody tr[data-art='"+data_row.id_art+"']").find('[name=cant]').each(
										function(){
										canta += parseFloat($(this).val());
									});

									sololect3 = '';

									var oxd = 0;
								
									if (data_row?.promocion_datos?.valor_venta_sugerido) {
										data_row.vlr_venta = parseFloat(data_row?.promocion_datos?.valor_venta_sugerido);
									}

									if (res.data.dayiva == 1 && 3 > canta) {
										var ides = Math.abs(100 - ((res.data.desct * 100) / data_row.vlr_venta)); 

										var ireal = ((data_row.vlr_venta / (res.data.base)) * (data_row.vlrIva / 100));

										data_row.vlr_venta = Math.round(data_row.vlr_venta - ireal);

										data_row.dscto =(data_row.dscto > 0) ? ((data_row.vlr_venta * ides) / 100) : 0;

										res.data.desct = (data_row.vlr_venta - data_row.dscto);
										data_row.total = Math.round((data_row.vlr_venta - data_row.dscto), 2);
										data_row.vlrIva = 0;
										data_row.iva = 0;
										res.data.base = 1;
										sololect3 = ' readonly';
									} else {
										if(res.data.dayiva == 1 && 3 <= canta) {
											oxd = 1;
										}

										if(res.data.opcol == 1){
											oxd = 1;
										}

										res.data.dayiva = 0;
									}
									
									var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");

									if (fila_art.length > 0 && res.data.bolsa == 1 && !fila_art.data("promoart")) {
										var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(), 10);
										cant_anter++;
										fila_art.eq(0).find('[name=cant]').val(cant_anter);
										fila_art.eq(0).find('[name=cant]').change();
										oxd = 1;

										return true;
									}

									<?php 
										if (!in_array("L", $funciones)) {
											echo "
												if(fila_art.length > 0 && oxd == 0 && !fila_art.data('promoart')){
													var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
													cant_anter++;
													fila_art.eq(0).find('[name=cant]').val(cant_anter);
													fila_art.eq(0).find('[name=cant]').change();
												}else{ ";
										}
									?>

										var opc_pla = "<select class='form-control edit uniids' name='unids'>";
										res.data.unids.forEach(function(W){


											opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
										});

										opc_pla = opc_pla + "</select>";

										var sololect = '';
										var ivvaa = parseFloat(res.data.otro);
										var ivvaa2 = parseFloat(res.data.otro2);
										if(res.data.bolsa == 1){
											var impcom = (1*ivvaa);
											var impcom2 = 0;
											sololect = ' readonly';
										}else{
											ipo_desc = res.data.base;
											var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
											var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
										}

										var sololect2 = " style='display:none' ";
										var hpo = <?php if(in_array("OB", $funciones)){echo '1';}else{echo '0';}?>;
										if((res.data.promo == 2 || res.data.promo == 3 || res.data.promo == 6) && (hpo == 1)){
											sololect2 = "  ";
										}

										var hpox = <?php if(in_array("BC", $funciones)){echo '1';}else{echo '0';}?>;
										if(res.data.promo == 4  && hpox == 1){
											sololect = ' readonly';
										}

										var nover = (res.data.opc == 0) ? " style='display:none' " : " ";
										var nover2 = (res.data.opcol == 0) ? " disabled " : " ";


										var fila = $(
											"<tr data-art='" + data_row.id_art + "' class='tr_detalle'>" +
												"<td name='ref'>" + data_row.referencia + "</td>" +
												"<td class='obsopc' name='nombre'>" + data_row.nombre + "</td>" +
												"<td name='unidad'>" + opc_pla + "</td>" +
												"<td name='iva2'>" + Math.round(data_row.vlrIva) + "%</td>" + 
												"<td>" + 
													"<input name='vlr_venta' data-id='" + data_row.id_art + "' type='text' value='" + data_row.vlr_venta.toFixed(2) + "' maxlength='15' min='0' class='form-control edit prec' "+sololect+" <?php echo $editpre;?>/>" + 
												"</td>" + 
												"<td class='showexi'>" +
													"<abbr title='Existencias'>" + res.data.cant_inv.toString() + "</abbr>" + 
												"</td>" +
												"<td>" + 
													"<input name='cant' data-id='" + data_row.id_art + "' type='text' value='" + data_row.cant + "' maxlength='15' min='0' class='form-control edit cant' <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()'"+sololect3+"></input>" +
												"</td>" +
												"<td>" + 
													"<button type='button' class='btn btn-default btn-colors' " + nover2 + ">" +
														"<i class='fas fa-ellipsis-v' style='font-size: 1em;'></i>" +
													"</button>" + 
												"</td>" + 
												"<td>" + 
													"<input type='text' name='dscto' data-id='"+data_row.id_art+"' value='"+data_row.dscto+"' min='0' maxlength='11' class='form-control edit dscto' <?php if(!(in_array("M", $funciones)) or in_array("DA", $funciones)){echo 'readonly';}?> onclick='this.select()' />" +
												"</td>" +
												"<td name='iva' style='display:none'>" + data_row.iva + "</td>" +
												"<td name='impoo' style='display:none'>" + impcom + "</td>" +
												"<td name='impoo2' style='display:none'>" + impcom2 + "</td>" +

												"<td name='total' style='display:none'>"+number_for1(data_row.total)+"</td>" +
												"<td name='vlr_total_new'>"+number_for1(data_row.vlr_venta)+"</td>" +

												"<td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td>"+
												"<td>" + 
													"<button type='button' "+sololect2+" class='btn btn-default row_refresh2' data-id='"+data_row.id_art+"'>" +
														"<i class='fas fa-check' aria-hidden='true'></i>" +
													"</button>" +
												"</td>" + 
												"<td>" + 
													"<button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+data_row.id_art+"'>" + 
														"<i class='fa fa-upload' aria-hidden='true'></i>" + 
													"</button>" + 
												"</td>" + 
												"<td>" + 
													"<button type='button' class='btn btn-default <?php echo $delp;?>' data-id='"+data_row.id_art+"'>" + 
														"<i class='fas fa-window-close' aria-hidden='true'></i>" + 
													"</button>" + 
												"</td>" + 
												"<td>" + 
													"<button type='button' "+nover+" class='btn btn-default ellipsis' style='border-radius: 0px !important;'>" + 
														"<i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i>" + 
													"</button>" + 
												"</td>" + 
											"</tr>"
										);



										var costox_iva= (parseFloat(res.data.costpro)+(parseFloat(res.data.costpro)*parseFloat(data_row.vlrIva/100)));
										var desc_costox = parseFloat(res.data.desct);
										if(res.data.promo != 4  && costox_iva > desc_costox){
											fila.data("desct",costox_iva);
										}else{
											fila.data("desct",res.data.desct);
										}

										fila.data("existe_inv",res.data.existe_inv);
										fila.data("cant_inv",(res.data.cant_inv-canta));
										fila.data("servv",res.data.servicio);
										fila.data("bolsa",res.data.bolsa);
										fila.data("otro",res.data.otro);
										fila.data("otro2",res.data.otro2);
										fila.data("costo",res.data.costpro);
										fila.data("grupo",res.data.grupo);
										fila.data("base",res.data.base);

										fila.data("viva",data_row.vlrIva);

										fila.data("promo",res.data.promo);
							
										if (data_row?.promocion_datos?.valor_venta_sugerido) {
											fila.data("promo_4_valorsugerido", 1);
										}

										fila.data("promocion_id", PROMO_PRODUCTO_CRUZADO != art_promocion_tipo ? res.data?.data?.promocion_id : 0);

										fila.data("vlrvt",data_row.vlr_venta);
										fila.data("grts",0);
										fila.data("excl",res.data.excl);
										fila.data("dayiva",res.data.dayiva);
										fila.data("eqvlcia",data_row.eqv);
										fila.data("idund",data_row.art_unidad);
										fila.data("nomeqvl","");
										fila.data("lotee",res.data.lotee);
										fila.data("extra",res.data.extra);
										fila.data("cntpx",res.data.cntpx);
										fila.data("atrib",res.data.opcol);
										fila.data("stock",res.data.stock);

										$("#detalles tbody").prepend(fila);

										var v_ext = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;

										if(res.data.servicio != 3){
											if((res.data.cant_inv-canta) <= 0 && res.data.bolsa != 1 && v_ext==1){
												fila.find('[name="cant"]').val(0);
												fila.find('[name="total"]').text('$0.00');
												fila.find('[name="iva"]').text(0);
												fila.find('[name="impoo"]').text(0);
												fila.find('[name="impoo2"]').text(0);
												fila.css("background","#d9534f");
											}else if((res.data.cant_inv-(canta+1)) <= res.data.stock && res.data.bolsa != 1 && res.data.stock > 0){

												$("#detalles tbody tr[data-art='"+data_row.id_art+"']").css("background","#ff9823");
											}
										}

										fila.find('[name="vlr_venta"]').change();
										var saluniids = <?php echo $hab_uniids; ?>;

										var salpre = <?php echo $preciio ?>;
										var salcant = <?php echo $hab_cant ?>;
										var HSM = <?php echo $hab_sm ?>;

										if (HSM) {
											if (saluniids && res?.data?.unids?.length > 1) {
												fila.find('[name="unids"]').focus();
											} else if(salpre){
												fila.find('[name="vlr_venta"]').select();
											} else if (salcant) {
												fila.find('[name="cant"]').select();
											}  
										}
										
										if (art_promocion_tipo == PROMO_PRODUCTO_CRUZADO) {
											fila.find('[name=unids]').prop("disabled", true);
											fila.find('[name=vlr_venta]').prop("readonly", true);
											fila.find('[name=dscto]').prop("readonly", true);
											fila.find('[name=cant]').prop("readonly", true);
									  	}

									agregar_cambiado(fila,"I");

									<?php if(!(in_array("L", $funciones))){echo "}";}?>

									summary();

									<?php if($usa_atributos_en_articulos): ?>
									if (res?.data?.atributo_id) {
										var iddss = 0;

										$("#detalles tbody tr").eq(iddss).data("dacolors", res.data.atributo_existencia_id);
										$("#detalles tbody tr").eq(iddss).data("nocolors", res.data.atributo_nombre);
										$("#detalles tbody tr").eq(iddss).data("colcant", res.data.atributo_existencia_cantida);
										$("#detalles tbody tr").eq(iddss).find('[name=cant]').change();
									}
									<?php endif; ?>
											
									if (art_promocion_tipo == PROMO_PRODUCTO_CRUZADO) {
										const promo_data = data_row?.promocion_datos;
												  
										agregarPromoProductoCruzado({
											funcion: "getArticle",
											codbar: promo_data?.articulo_cruzado_ref || "",
											client: cliente,
											tip_ven: tiip2,
											desb: desbase,
											dsi: dsiva, 
											desiva: desivaa,
											articulo_cruzado_valor: promo_data?.articulo_cruzado_valor || 0,
											promo_tipo: art_promocion_tipo,
											promo_id: art_promocion_id,
											main_art_promo_id: data_row.id_art,
										});
									}
												  
								} else { 
                                    let iiw = 0;
												  
									while (iiw < 2) {
												  
										if (iiw === 0) { 
											$("#detalles tbody tr[data-art='"+data_row.id_art+"']").find('[name=cant]').each(function(){
												canta += parseFloat($(this).val());
											});

											sololect3 = '';

											var oxd = 0;

											if (res.data.dayiva == 1 && 3 > canta) {
												var ides = Math.abs(100 - ((res.data.desct * 100) / data_row.vlr_venta)); 

												var ireal = ((data_row.vlr_venta / (res.data.base)) * (data_row.vlrIva / 100));

												data_row.vlr_venta = Math.round(data_row.vlr_venta - ireal);

												data_row.dscto =(data_row.dscto > 0) ? ((data_row.vlr_venta * ides) / 100) : 0;

												res.data.desct = (data_row.vlr_venta - data_row.dscto);
												data_row.total = Math.round((data_row.vlr_venta - data_row.dscto), 2);
												data_row.vlrIva = 0;
												data_row.iva = 0;
												res.data.base = 1;
												sololect3 = ' readonly';
											} else {
												if(res.data.dayiva == 1 && 3 <= canta) {
													oxd = 1;
												}

												if(res.data.opcol == 1){
													oxd = 1;
												}

												res.data.dayiva = 0;
											}

											var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");

											if (fila_art.length > 0 && res.data.bolsa == 1) {
												var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(), 10);
												cant_anter++;
												fila_art.eq(0).find('[name=cant]').val(cant_anter);
												fila_art.eq(0).find('[name=cant]').change();
												oxd = 1;

												return true;
											}

											<?php 
												if (!in_array("L", $funciones)) {
													echo "
														if(fila_art.length > 0 && oxd == 0){
															var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
															cant_anter++;
															fila_art.eq(0).find('[name=cant]').val(cant_anter);
															fila_art.eq(0).find('[name=cant]').change();
														}else{ ";
												}
											?>
												var opc_pla = "<select class='form-control edit uniids' name='unids'>";
												res.data.unids.forEach(function(W){
													opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
												});

												opc_pla = opc_pla + "</select>";

												var sololect = '';
												var ivvaa = parseFloat(res.data.otro);
												var ivvaa2 = parseFloat(res.data.otro2);
												if(res.data.bolsa == 1){
													var impcom = (1*ivvaa);
													var impcom2 = 0;
													sololect = ' readonly';
												}else{
													ipo_desc = res.data.base;
													var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
													var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
												}

												var sololect2 = " style='display:none' ";
												var hpo = <?php if(in_array("OB", $funciones)){echo '1';}else{echo '0';}?>;
												if((res.data.promo == 2 || res.data.promo == 3 || res.data.promo == 6) && (hpo == 1)){
													sololect2 = "  ";
												}

												var hpox = <?php if(in_array("BC", $funciones)){echo '1';}else{echo '0';}?>;
												if(res.data.promo == 4  && hpox == 1){
													sololect = ' readonly';
												}

												var nover = (res.data.opc == 0) ? " style='display:none' " : " ";
												var nover2 = (res.data.opcol == 0) ? " disabled " : " ";


												var fila = $(
													"<tr data-art='" + data_row.id_art + "' class='tr_detalle'>" +
														"<td name='ref'>" + data_row.referencia + "</td>" +
														"<td class='obsopc' name='nombre'>" + data_row.nombre + "</td>" +
														"<td name='unidad'>" + opc_pla + "</td>" +
														"<td name='iva2'>" + Math.round(data_row.vlrIva) + "%</td>" + 
														"<td>" + 
															"<input name='vlr_venta' data-id='" + data_row.id_art + "' type='text' value='" + data_row.vlr_venta.toFixed(2) + "' maxlength='15' min='0' class='form-control edit prec' "+sololect+" <?php echo $editpre;?>/>" + 
														"</td>" + 
														"<td class='showexi'>" +
															"<abbr title='Existencias'>" + res.data.cant_inv.toString() + "</abbr>" + 
														"</td>" +
														"<td>" + 
															"<input name='cant' data-id='" + data_row.id_art + "' type='text' value='" + data_row.cant + "' maxlength='15' min='0' class='form-control edit cant' <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()'"+sololect3+"></input>" +
														"</td>" +
														"<td>" + 
															"<button type='button' class='btn btn-default btn-colors' " + nover2 + ">" +
																"<i class='fas fa-ellipsis-v' style='font-size: 1em;'></i>" +
															"</button>" + 
														"</td>" + 
														"<td>" + 
															"<input type='text' name='dscto' data-id='"+data_row.id_art+"' value='"+data_row.dscto+"' min='0' maxlength='11' class='form-control edit dscto' <?php if(!(in_array("M", $funciones)) or in_array("DA", $funciones)){echo 'readonly';}?> onclick='this.select()' />" +
														"</td>" +
														"<td name='iva' style='display:none'>" + data_row.iva + "</td>" +
														"<td name='impoo' style='display:none'>" + impcom + "</td>" +
														"<td name='impoo2' style='display:none'>" + impcom2 + "</td>" +

														"<td name='total' style='display:none'>"+number_for1(data_row.total)+"</td>" +
														"<td name='vlr_total_new'>"+number_for1(data_row.vlr_venta)+"</td>" +

														"<td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td>"+
														"<td>" + 
															"<button type='button' "+sololect2+" class='btn btn-default row_refresh2' data-id='"+data_row.id_art+"'>" +
																"<i class='fas fa-check' aria-hidden='true'></i>" +
															"</button>" +
														"</td>" + 
														"<td>" + 
															"<button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+data_row.id_art+"'>" + 
																"<i class='fa fa-upload' aria-hidden='true'></i>" + 
															"</button>" + 
														"</td>" + 
														"<td>" + 
															"<button type='button' class='btn btn-default <?php echo $delp;?>' data-id='"+data_row.id_art+"'>" + 
																"<i class='fas fa-window-close' aria-hidden='true'></i>" + 
															"</button>" + 
														"</td>" + 
														"<td>" + 
															"<button type='button' "+nover+" class='btn btn-default ellipsis' style='border-radius: 0px !important;'>" + 
																"<i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i>" + 
															"</button>" + 
														"</td>" + 
													"</tr>"
												);

												var costox_iva= (parseFloat(res.data.costpro)+(parseFloat(res.data.costpro)*parseFloat(data_row.vlrIva/100)));
												var desc_costox = parseFloat(res.data.desct);
												if(res.data.promo != 4  && costox_iva > desc_costox){
													fila.data("desct",costox_iva);
												}else{
													fila.data("desct",res.data.desct);
												}

												fila.data("existe_inv",res.data.existe_inv);
												fila.data("cant_inv",(res.data.cant_inv-canta));
												fila.data("servv",res.data.servicio);
												fila.data("bolsa",res.data.bolsa);
												fila.data("otro",res.data.otro);
												fila.data("otro2",res.data.otro2);
												fila.data("costo",res.data.costpro);
												fila.data("grupo",res.data.grupo);
												fila.data("base",res.data.base);

												fila.data("viva",data_row.vlrIva);

												fila.data("promo",res.data.promo);

												fila.data("promocion_id", res.data?.data?.promocion_id ?? 0);

												fila.data("vlrvt",data_row.vlr_venta);
												fila.data("grts",0);
												fila.data("excl",res.data.excl);
												fila.data("dayiva",res.data.dayiva);
												fila.data("eqvlcia",data_row.eqv);
												fila.data("idund",data_row.art_unidad);
												fila.data("nomeqvl","");
												fila.data("lotee",res.data.lotee);
												fila.data("extra",res.data.extra);
												fila.data("cntpx",res.data.cntpx);
												fila.data("atrib",res.data.opcol);
												fila.data("stock",res.data.stock);

												$("#detalles tbody").prepend(fila);

												var v_ext = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;

												if(res.data.servicio != 3){
													if((res.data.cant_inv-canta) <= 0 && res.data.bolsa != 1 && v_ext==1){
														fila.find('[name="cant"]').val(0);
														fila.find('[name="total"]').text('$0.00');
														fila.find('[name="iva"]').text(0);
														fila.find('[name="impoo"]').text(0);
														fila.find('[name="impoo2"]').text(0);
														fila.css("background","#d9534f");
													}else if((res.data.cant_inv-(canta+1)) <= res.data.stock && res.data.bolsa != 1 && res.data.stock > 0){

														$("#detalles tbody tr[data-art='"+data_row.id_art+"']").css("background","#ff9823");
													}
												}

												fila.find('[name="vlr_venta"]').change();
												var saluniids = <?php echo $hab_uniids; ?>;

												var salpre = <?php echo $preciio ?>;
												var salcant = <?php echo $hab_cant ?>;
												var HSM = <?php echo $hab_sm ?>;

												if (HSM) {
													if (saluniids && res?.data?.unids?.length > 1) {
														fila.find('[name="unids"]').focus();
													} else if(salpre){
														fila.find('[name="vlr_venta"]').select();
													} else if (salcant) {
														fila.find('[name="cant"]').select();
													}  
												}

												fila.find('[name=unids]').prop("disabled", true);
												fila.find('[name=vlr_venta]').prop("readonly", true);
												fila.find('[name=dscto]').prop("readonly", true);
												fila.find('[name=cant]').prop("readonly", true);
												summary();

												agregar_cambiado(fila,"I");

											<?php if(!(in_array("L", $funciones))){echo "}";}?>

											summary();

											<?php if($usa_atributos_en_articulos): ?>
											if (res?.data?.atributo_id) {
												var iddss = 0;

												$("#detalles tbody tr").eq(iddss).data("dacolors", res.data.atributo_existencia_id);
												$("#detalles tbody tr").eq(iddss).data("nocolors", res.data.atributo_nombre);
												$("#detalles tbody tr").eq(iddss).data("colcant", res.data.atributo_existencia_cantida);
												$("#detalles tbody tr").eq(iddss).find('[name=cant]').change();
											}
											<?php endif; ?>
										}
											
										if (iiw === 1) { 

											$("#detalles tbody tr[data-art='"+data_row.id_art+"R']").find('[name=cant]').each(function(){
												canta += parseFloat($(this).val());
											});

											sololect3 = '';

											var oxd = 0;
											
											if ((res.data.dayiva == 1 && 3 > canta)) {
												var ides = Math.abs(100 - ((res.data.desct * 100) / data_row.vlr_venta)); 

												var ireal = ((data_row.vlr_venta / (res.data.base)) * (data_row.vlrIva / 100));

												data_row.vlr_venta = Math.round(data_row.vlr_venta - ireal);

												data_row.dscto =(data_row.dscto > 0) ? ((data_row.vlr_venta * ides) / 100) : 0;

												res.data.desct = (data_row.vlr_venta - data_row.dscto);
												data_row.total = Math.round((data_row.vlr_venta - data_row.dscto), 2);
												data_row.vlrIva = 0;
												data_row.iva = 0;
												res.data.base = 1;
												sololect3 = ' readonly';
											} else {
												if(res.data.dayiva == 1 && 3 <= canta) {
													oxd = 1;
												}

												if(res.data.opcol == 1){
													oxd = 1;
												}

												res.data.dayiva = 0;
											}
			
											if (true) {
												data_row.vlrIva = 0;
												data_row.iva = 0;
												res.data.base = 1;
												sololect3 = ' readonly';
											}

											var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"R']");

											if (fila_art.length > 0 && res.data.bolsa == 1) {
												var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(), 10);
												cant_anter++;
												fila_art.eq(0).find('[name=cant]').val(cant_anter);
												fila_art.eq(0).find('[name=cant]').change();
												oxd = 1;

												return true;
											}

											<?php 
												if (!in_array("L", $funciones)) {
													echo "
														if(fila_art.length > 0 && oxd == 0){
															var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
															cant_anter++;
															fila_art.eq(0).find('[name=cant]').val(cant_anter);
															fila_art.eq(0).find('[name=cant]').change();
														}else{ ";
												}
											?>

												var opc_pla = "<select class='form-control edit uniids' name='unids'>";
												res.data.unids.forEach(function(W){
													opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
												});

												opc_pla = opc_pla + "</select>";

												var sololect = '';
												var ivvaa = parseFloat(res.data.otro);
												var ivvaa2 = parseFloat(res.data.otro2);
												if(res.data.bolsa == 1){
													var impcom = (1*ivvaa);
													var impcom2 = 0;
													sololect = ' readonly';
												}else{
													ipo_desc = res.data.base;
													var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
													var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
												}

												var sololect2 = " style='display:none' ";
												var hpo = <?php if(in_array("OB", $funciones)){echo '1';}else{echo '0';}?>;
												if((res.data.promo == 2 || res.data.promo == 3 || res.data.promo == 6) && (hpo == 1)){
													sololect2 = "  ";
												}

												var hpox = <?php if(in_array("BC", $funciones)){echo '1';}else{echo '0';}?>;
												if(res.data.promo == 4  && hpox == 1){
													sololect = ' readonly';
												}

												var nover = (res.data.opc == 0) ? " style='display:none' " : " ";
												var nover2 = (res.data.opcol == 0) ? " disabled " : " ";
			
                                                impcom = 0;
                                                impcom2 = 0;
			
												var fila = $(
													"<tr data-art='" + data_row.id_art + "R' class='tr_detalle'>" +
														"<td name='ref'>" + data_row.referencia + "</td>" +
														"<td class='obsopc' name='nombre'>" + data_row.nombre + " <b style='background-color: yellow; color: black;'>(2x1)</b>" + "</td>" +
														"<td name='unidad'>" + opc_pla + "</td>" +
														"<td name='iva2'>" + Math.round(data_row.vlrIva) + "%</td>" + 
														"<td>" + 
															"<input name='vlr_venta' data-id='" + data_row.id_art + "R' type='text' value='" + data_row.vlr_venta.toFixed(2) + "' maxlength='15' min='0' class='form-control edit prec' "+sololect+" <?php echo $editpre;?>/>" + 
														"</td>" + 
														"<td class='showexi'>" +
															"<abbr title='Existencias'>" + res.data.cant_inv.toString() + "</abbr>" + 
														"</td>" +
														"<td>" + 
															"<input name='cant' data-id='" + data_row.id_art + "R' type='text' value='" + data_row.cant + "' maxlength='15' min='0' class='form-control edit cant' <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()'"+sololect3+"></input>" +
														"</td>" +
														"<td>" + 
															"<button type='button' class='btn btn-default btn-colors' " + nover2 + ">" +
																"<i class='fas fa-ellipsis-v' style='font-size: 1em;'></i>" +
															"</button>" + 
														"</td>" + 
														"<td>" + 
															"<input type='text' name='dscto' data-id='"+data_row.id_art+"R' value='"+data_row.dscto+"' min='0' maxlength='11' class='form-control edit dscto' <?php if(!(in_array("M", $funciones)) or in_array("DA", $funciones)){echo 'readonly';}?> onclick='this.select()' />" +
														"</td>" +
														"<td name='iva' style='display:none'>" + data_row.iva + "</td>" +
														"<td name='impoo' style='display:none'>" + impcom + "</td>" +
														"<td name='impoo2' style='display:none'>" + impcom2 + "</td>" +

														"<td name='total' style='display:none'>"+number_for1(data_row.total)+"</td>" +
														"<td name='vlr_total_new'>0</td>" +

														"<td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td>"+
														"<td>" + 
															"<button type='button' "+sololect2+" class='btn btn-default row_refresh2' data-id='"+data_row.id_art+"R'>" +
																"<i class='fas fa-check' aria-hidden='true'></i>" +
															"</button>" +
														"</td>" + 
														"<td>" + 
															"<button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+data_row.id_art+"R'>" + 
																"<i class='fa fa-upload' aria-hidden='true'></i>" + 
															"</button>" + 
														"</td>" + 
														"<td>" + 
															"<button type='button' class='btn btn-default <?php echo $delp;?>' data-id='"+data_row.id_art+"R'>" + 
																"<i class='fas fa-window-close' aria-hidden='true'></i>" + 
															"</button>" + 
														"</td>" + 
														"<td>" + 
															"<button type='button' "+nover+" class='btn btn-default ellipsis' style='border-radius: 0px !important;'>" + 
																"<i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i>" + 
															"</button>" + 
														"</td>" + 
													"</tr>"
												);

												var costox_iva= (parseFloat(res.data.costpro)+(parseFloat(res.data.costpro)*parseFloat(data_row.vlrIva/100)));
												var desc_costox = parseFloat(res.data.desct);
												if(res.data.promo != 4  && costox_iva > desc_costox){
													fila.data("desct",costox_iva);
												}else{
													fila.data("desct",res.data.desct);
												}

												fila.data("existe_inv",res.data.existe_inv);
												fila.data("cant_inv",(res.data.cant_inv-canta));
												fila.data("servv",res.data.servicio);
												fila.data("bolsa",res.data.bolsa);
												fila.data("otro", 0); 
												fila.data("otro2", 0); 
												fila.data("costo",res.data.costpro);
												fila.data("grupo",res.data.grupo);
												fila.data("base",res.data.base);

												fila.data("viva",data_row.vlrIva);

												fila.data("promo",res.data.promo);

												fila.data("promocion_id", res.data?.data?.promocion_id ?? 0);

												fila.data("vlrvt",data_row.vlr_venta);
												fila.data("grts",0);
												fila.data("excl",res.data.excl);
												fila.data("dayiva",res.data.dayiva);
												fila.data("eqvlcia",data_row.eqv);
												fila.data("idund",data_row.art_unidad);
												fila.data("nomeqvl","");
												fila.data("lotee",res.data.lotee);
												fila.data("extra",res.data.extra);
												fila.data("cntpx",res.data.cntpx);
												fila.data("atrib",res.data.opcol);
												fila.data("stock",res.data.stock);

												$("#detalles tbody").prepend(fila);

												var v_ext = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;

												if(res.data.servicio != 3){
													if((res.data.cant_inv-canta) <= 0 && res.data.bolsa != 1 && v_ext==1){
														fila.find('[name="cant"]').val(0);
														fila.find('[name="total"]').text('$0.00');
														fila.find('[name="iva"]').text(0);
														fila.find('[name="impoo"]').text(0);
														fila.find('[name="impoo2"]').text(0);
														fila.css("background","#d9534f");
													}else if((res.data.cant_inv-(canta+1)) <= res.data.stock && res.data.bolsa != 1 && res.data.stock > 0){

														$("#detalles tbody tr[data-art='"+data_row.id_art+"R']").css("background","#ff9823");
													}
												}

												fila.find('[name="vlr_venta"]').change();
												var saluniids = <?php echo $hab_uniids; ?>;

												var salpre = <?php echo $preciio ?>;
												var salcant = <?php echo $hab_cant ?>;
												var HSM = <?php echo $hab_sm ?>;

												if (HSM) {
													if (saluniids && res?.data?.unids?.length > 1) {
														fila.find('[name="unids"]').focus();
													} else if(salpre){
														fila.find('[name="vlr_venta"]').select();
													} else if (salcant) {
														fila.find('[name="cant"]').select();
													}  
												}
														  
												fila.find('[name=unids]').prop("disabled", true);
												fila.find('[name=vlr_venta]').prop("readonly", true);
												fila.find('[name=dscto]').prop("readonly", true);
												fila.find('[name=cant]').prop("readonly", true);
												var vltR = parseFloat(fila.find('[name=iva]').text());
												var vlpR = parseFloat(number_unfor1(fila.find('[name="total"]').text()));

												fila.data("grts",1);
												fila.data("prefin",vlpR);
												fila.find('[name="total"]').text(number_for1((vltR)));
												$("#code_bar").focus();
												summary();

												agregar_cambiado(fila,"I");

											<?php if(!(in_array("L", $funciones))){echo "}";}?>

											summary();

											<?php if($usa_atributos_en_articulos): ?>
											if (res?.data?.atributo_id) {
												var iddss = 0;

												$("#detalles tbody tr").eq(iddss).data("dacolors", res.data.atributo_existencia_id);
												$("#detalles tbody tr").eq(iddss).data("nocolors", res.data.atributo_nombre);
												$("#detalles tbody tr").eq(iddss).data("colcant", res.data.atributo_existencia_cantida);
												$("#detalles tbody tr").eq(iddss).find('[name=cant]').change();
											}
											<?php endif; ?>
										  }
										
										iiw++;
									} 
								} 
								
                            }else{
                                $("#myModal_confirmacion").modal('hide');
                                $('div.modal-backdrop.fade.in').remove();

                                if(res.data != null){
                                        var message = $('<div class="alert alert-danger" id="modal_message" role="alert"><strong>NO SE HA ENCONTRADO EL ARTICULO </strong></div>');
                                }else{
                                    var message = $('<div class="alert alert-danger" id="modal_message" role="alert"><strong>EL ARTICULO ESTA VENCIDO O ESTA EN INVENTARIO FISICO</strong></div>');
                                }

                                $("#modal_info .modal-content").append(message);
                                $("#modal_info").modal("show");
                                setTimeout(function(){
                                    $("#modal_info .modal-content").empty();
                                    $("#modal_info").modal('hide');
                                    $("#code_bar").focus();
                                },2000);
                            }
                            $("#btn_actualizar_rem").addClass("disable");
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            $("#myModal_confirmacion").modal('hide');
                            $('div.modal-backdrop.fade.in').remove()
                            if (jqXHR.status === 0) {
                                Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                Swal.fire("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                Swal.fire("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                Swal.fire("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                Swal.fire("Error!","Error peticion abortada.");
                            } else {
                                Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    });
                }
            }else{
                mostrar_notificacion("¡NO SE PUEDE AGREGAR DETALLE! POR FAVOR INGRESE UN CLIENTE PRIMERO",3000);
            }
            $("#form_articulos #code_bar").val('');
            $("#form_articulos #code_bar").attr('value','');
            return false;
        }


        function summaryAJSON(){
            var obscf='';
            if($("#btn_add_obs").data("obb") != '' && $("#btn_add_obs").data("obb") != undefined){
                obscf=$("#btn_add_obs").data("obb");
            }
            
            var usucott='';
            if($("#btn_add_obs").data("usucot") != '' && $("#btn_add_obs").data("usucot") != undefined){
                usucott=$("#btn_add_obs").data("usucot");
            }
            
            var dircll='';
            if($("#btn_add_obs").data("dircl") != '' && $("#btn_add_obs").data("dircl") != undefined){
                dircll=$("#btn_add_obs").data("dircl");
            }
			
			var uuidx='';
            if($("#btn_add_obs").data("uuidx") != '' && $("#btn_add_obs").data("uuidx") != undefined){
                uuidx=$("#btn_add_obs").data("uuidx");
            }
			
			var orden_ref='';
            if($("#btn_add_obs").data("orden_ref") != '' && $("#btn_add_obs").data("orden_ref") != undefined){
                orden_ref=$("#btn_add_obs").data("orden_ref");
            }
			
			var orden_fec='';
            if($("#btn_add_obs").data("orden_fec") != '' && $("#btn_add_obs").data("orden_fec") != undefined){
                orden_fec=$("#btn_add_obs").data("orden_fec");
            }

            var grupos_art2= [];
            var repetido2 = 0;
            var filas =  $("#detalles tbody tr.tr_detalle");

            filas.each(function(i,e){

                var fila = $(this);
                
                var iva_por_real = parseFloat(fila.data("base"));
                var grupd = fila.data("grupo");
                var subtot= (parseFloat(fila.find('[name="vlr_venta"]').val())*parseFloat(fila.find('[name="cant"]').val()))/(iva_por_real);
                var desct = (parseFloat(fila.find('[name="dscto"]').val())/(iva_por_real))*parseFloat(fila.find('[name="cant"]').val());
                var basegru = 0;
       
                if(fila.data("grts") == 0){
                    basegru = (subtot-desct);
                }

                if(grupos_art2.length > 0 ){
                    grupos_art2.forEach(function(obj_val){
                        if (obj_val.id_grupo == grupd) {
                            obj_val.base = parseInt(obj_val.base) + basegru;
                            repetido2 = 1;
                        }
                    });
                }

                if(repetido2 == 0){
                    var obj_grupo = {
                        "id_grupo" : grupd,
                        "base" : basegru
                    };
                    grupos_art2.push(obj_grupo);
                }
                repetido2 = 0;
                
            });

            obj_data = {
                "cant" : number_unfor1($('#table-summary [name="tot_cant"]').text()),
                "subtotal": number_unfor1($('#table-summary [name="tot_sub"]').text()),
                "descuento": number_unfor1($('#table-summary [name="tot_desc"]').text()),
                "iva": number_unfor1($('#table-summary [name="tot_iva"]').text()),
                "total" : number_unfor1($('#table-summary [name="tot"]').text()),
                "tipo_cliente" : $("#type_client").data("type"),
                "tot_retef" : number_unfor1($('#table-summary [name="tot_retef"]').text()),
                "tot_reteiv" : number_unfor1($('#table-summary [name="tot_reteiv"]').text()),
                "tot_reteic" : number_unfor1($('#table-summary [name="tot_reteic"]').text()),
                "tot_adm" : number_unfor1($('#table-summary [name="tot_adm"]').text()),
                "tot_imp" : number_unfor1($('#table-summary [name="tot_imp"]').text()),
                "tot_uti" : number_unfor1($('#table-summary [name="tot_uti"]').text()),
                "tot_iva_aiu" : number_unfor1($('#table-summary [name="tot_iva_aiu"]').text()),
                "tot_impo" : number_unfor1($('#table-summary [name="tot_impo"]').text()),
                "tot_impo2" : number_unfor1($('#table-summary [name="tot_impo2"]').text()),
                "otrdsto" : number_unfor1($('#table-summary [name="t_otrdsto"]').text()),
                "otrdsto2" : number_unfor1($('#table-summary [name="t_otrdsto2"]').text()),
                "id_cliente": $("#type_client").data("id_client"),
                "obser": obscf,
                "ajust": $('#table-summary [name="tot"]').data("ajust"),
                "grupos" : grupos_art2,
				"uuidw"	: uuidx,
                "dirclt" : dircll,
                "usucotz": usucott,
                "orden_ref": orden_ref,
                "orden_fec": orden_fec	
            }
            return obj_data;
        }


        function verificar_existencia(filas){
            var v_exi = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;
            var v_exi3 = <?php if(in_array("RV", $funciones)){echo '1';}else{echo '0';}?>;
            var vhotel = ($("#btn_add_obs").data("hotel") != "HT") ? 0 : 1;

            
			
            const arr_items = [];
			
            filas.each(function(i,e){
                const fila = $(this);
                let id_ar = fila.attr("data-art");
                id_ar = id_ar.trim();
				
                id_ar = id_ar.replace("R", "");

                arr_items.push(id_ar);
            });
			
            var obj_art = arr_items.join(",");

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getExistencia", id_art: obj_art},
                success: function(res){
                    if(res.data != null && (v_exi != 0 || v_exi3 != 0)){
                        var art_exi = res.data;
                        art_exi.forEach(function(T){
                            if(T.exitt != 'ok'){
                                window.parent.parent.location.href='../treemenu/index.php';
                            }

                            var comp = 0;
                            filas.each(function(i,e){
                                var fila2 = $(this);

								let artidc = fila2.attr("data-art");
                                artidc = artidc.replace("R", "");
                                
                                if(T.art == artidc){
                                    comp = comp + parseFloat(fila2.find('[name="cant"]').val()*fila2.data("eqvlcia"));
                                }
                            });

                            $("#detalles tbody tr[data-art='"+T.art+"']").each(function(){

                                if(T.servicio != 3 && vhotel == 0){
                                    $(this).data("existe_inv",T.existe_inv);
                                    $(this).data("cant_inv",T.cant_inv);
                                    $(this).find('[name="vlr_venta"]').parent().next().text(T.cant_inv);
                                    if(comp > T.cant_inv){
                                        $(this).data("existe_inv","ko");
                                        $(this).css("background","#d9534f");
                                    }else{
                                        $(this).css("background","#92ce92");
                                    }

                                    if(comp > T.cant_inv && T.aux_bolsa == 1){
                                        $(this).data("existe_inv","ok");
                                        $(this).data("cant_inv",comp);
                                        $(this).find('[name="vlr_venta"]').parent().next().text(comp);
                                        $(this).css("background","#92ce92");
                                    }
                                }else{
                                    $(this).data("existe_inv","ok");
                                    $(this).data("cant_inv",comp);
                                    $(this).find('[name="vlr_venta"]').parent().next().text(comp);
                                    $(this).css("background","#92ce92");
                                }
                                aux_cant = comp;
                            });
                        });
                    }
                    var total = number_unfor2($('#table-summary [name="tot"]').text());
                    $("#aPagar").text(total);
                    summaryPagos();
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }
                }
            });                         
        }

        function filaAJSON(filas,metodo){
            var v_exi = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;
            var v_exi2 = <?php if(in_array("KL", $funciones)){echo '1';}else{echo '0';}?>;
            var v_exi3 = <?php if(in_array("RV", $funciones)){echo '1';}else{echo '0';}?>;
            var falla = false;
            var mensaje_error = "";
            var articulos = [];

            filas.each(function(i,e){
                var fila = $(this);
				
				
                var id_art = fila.attr("data-art");
				
				<?php if($usa_atributos_en_articulos): ?>
				id_art = id_art.split("-")[0];
				<?php endif; ?>
				
                id_art = id_art.replace("R", "");
				
                var iddrem = fila.attr("data-idac");
                var equiv = fila.data("eqvlcia");
                var idund = fila.data("idund");
                var nomuv = fila.data("nomeqvl");
                var art_uni = fila.find('[name="unids"] option:selected').text();
                var lotecod = fila.data("lotee");
                var datauxs =  (fila.data("dataux") != undefined) ? fila.data("dataux") : ""; 
                var datallas = (fila.data("dacolors") != undefined) ? fila.data("dacolors") : "0"; 
                var nocolrs = (fila.data("nocolors") != undefined) ? ' Color: ' + fila.data("nocolors")  : ""; 

                <?php
                    
                    if(in_array('VP',$funciones)){
                        echo 'var valvlr = 1;';
                    }else{
                        echo 'var valvlr = 0;'; 
                    }
                ?>

                var tot_sub = precision((parseFloat((fila.find('[name="vlr_venta"]').val())) * parseFloat(fila.find('[name="cant"]').val())),2);
                var tot_iva =  precision(parseFloat(fila.find('[name="iva"]').text()),2);
                var tot_ipo =  precision(parseFloat(fila.find('[name="impoo"]').text()),2);
                var tot_ipo2 =  precision(parseFloat(fila.find('[name="impoo2"]').text()),2);
                var tot_desc = precision(parseFloat(fila.find('[name="dscto"]').val()),2);

                var tot = (number_unfor1(fila.find('[name="total"]').text()));
                var tot_cant = parseFloat(fila.find('[name="cant"]').val());
                var valor_v = precision(parseFloat((fila.find('[name="vlr_venta"]').val())),2);
                var ref = fila.find('[name="ref"]').text();
                var nombre = fila.find('[name="nombre"]').text();
                var pos = (nombre.indexOf("(Dscto") > 1) ? nombre.indexOf("(Dscto") : nombre.length;
                nombre = nombre.substring(0,pos) + nocolrs;
                var exis_inv = fila.data("existe_inv");
                var exis_cant = parseFloat(fila.data("cant_inv"))/equiv;
                var serrv = fila.data("servv");
                var bolsas = fila.data("bolsa");
                var basse = fila.data("base");
                var vivva = fila.data("viva");
                var ivaob = parseFloat(fila.find('[name=iva]').text());
                var incob = parseFloat(fila.find('[name=impoo]').text());
                var otrob = parseFloat(fila.find('[name=impoo2]').text());
                var dayiv = fila.data("dayiva");
				
				var promocion_id = fila.data("promocion_id");
                

                if(fila.data("grts")==1){
                    var gratis = fila.data("promo");
                    var prefi = fila.data("prefin");
                }else{
                    var gratis  = 0;
                    var prefi   = tot;
                }

                if(valvlr == 1 && $("[name*=cotizacion_cod]").text() != ""){
                    mensaje_error += '<li>EL ARTICULO <strong>'+ref+' - '+nombre+'</strong> EL VALOR DE VENTA NO CORRESPONDE CON EL PRECIO ACTUAL</li>';
                    if(fila.data("vlr_vta") > valor_v){
                        falla = true;
                    } 
                }

                if(exis_inv != "ok" && metodo == "F" && v_exi != 0){
                    mensaje_error += '<li>LO SENTIMOS! <strong>NO PUEDE GENERARSE</strong> LA FACTURA NO EXISTEN CANTIDADES SUFICIENTES DEL ARTICULO <strong>'+ref+'-'+nombre+'</strong></li>';
                    falla = true;
                }

                if( tot_cant > exis_cant && v_exi != 0){
                    if(v_exi2 != 1 && metodo == "C"){
                        mensaje_error +="<li>LA CANTIDAD A VENDER DEL ARTICULO <strong>"+ref+" - "+nombre+"</strong> SOBREPASA LA EXISTENCIA ACTUAL </li>";
                        falla = true;
                    }
                    if(metodo == "F"){
                        mensaje_error +="<li>LA CANTIDAD A VENDER DEL ARTICULO <strong>"+ref+" - "+nombre+"</strong> SOBREPASA LA EXISTENCIA ACTUAL </li>";
                        falla = true;
                    } 
                }

                if(fila.data("atrib") > 0 && fila.data("colcant")>0){
                    if( tot_cant > (fila.data("colcant")/equiv) && v_exi != 0 && metodo == "F"){
                        mensaje_error +="<li>LA CANTIDAD A VENDER DEL ARTICULO <strong>"+ref+" - "+nombre+"</strong> SOBREPASA LA EXISTENCIA ACTUAL </li>";
                        falla = true;
                    }
                    if( tot_cant > (fila.data("colcant")/equiv) && v_exi != 0 && v_exi2 != 1 && metodo == "C"){
                        mensaje_error +="<li>LA CANTIDAD A VENDER DEL ARTICULO <strong>"+ref+" - "+nombre+"</strong> SOBREPASA LA EXISTENCIA ACTUAL </li>";
                        falla = true;
                    }
                }

                if( tot_cant > exis_cant && metodo == "CG" && v_exi3==1){
                    mensaje_error +="<li>LA CANTIDAD A REMISIONAR DEL ARTICULO <strong>"+ref+" - "+nombre+"</strong> SOBREPASA LA EXISTENCIA ACTUAL </li>";
                    falla = true;
                }

                if( tot_cant == 0 ){
                    mensaje_error += '<li>EL ARTICULO CON REFERENCIA <strong>'+ref+' - '+nombre+'</strong> NO PUEDE TENER CANTIDADES EN 0</li>';
                    if(metodo != "CG"){ 
                        falla = true;
                    }
                }

                if( 0 >= valor_v && bolsas == 0 && fila.data("grts")==0){
                    mensaje_error += '<li>EL ARTICULO CON REFERENCIA <strong>'+ref+'</strong> NO TIENE PRECIO DE VENTA </li>';
                    falla = true;
                }

                if(datallas == '0'  && fila.data("atrib") > 0){
                    mensaje_error += '<li>EL ARTICULO CON REFERENCIA <strong>'+ref+'</strong> DEBE ESCOGER EL COLOR </li>';
                    falla = true;
                }

                var obj_art = {
                    "id_art" : id_art,
                    "nombre" : nombre,
                    "ref" : ref,
                    "valor_v" : valor_v,
                    "tot_sub" : tot_sub,
                    "tot_iva" : tot_iva,
                    "tot_ipo" : tot_ipo,
                    "tot_ipo2" : tot_ipo2,
                    "tot_desc" : tot_desc,
                    "tot" : tot,
                    "tot_cant" : tot_cant,
                    "servicio" : serrv,
                    "basee" : basse,
                    "viva" : vivva,
                    "iddet" :iddrem,
                    "gratis" : gratis,
                    "ivaobs" : ivaob,
                    "incobs" : incob,
                    "otrobs" : otrob,
                    "prefin" : prefi,
                    "dsiva"  : dayiv,
                    "equv"   : equiv,
                    "nomed"  : nomuv,
                    "artuni" : art_uni,
                    "lote"   : lotecod,
                    "opcs"   : datauxs,
                    "atrib"  : datallas,
					"id_und" : idund,
					"promocion_id" : promocion_id ?? 0,
                };

                articulos.push(obj_art);

            });

            if(falla == true){
                $.alert({
                    title: "ERROR",
                    content: "<ul>"+mensaje_error+"</ul>",
                    type: 'red',
                    useBootstrap: false,
                    boxWidth: '50%'
                });
                return false;
            }else{
                return articulos;
            }
        }


        $("#btn_actualizar_rem").on("click", function(){

            var articulos = Array();

            if($("#cotizacion_save").data("rem_action")){

                var cod_cot = $("#cotizacion_save").data("codrem");
                if($("#detalles tbody tr.tr_detalle").length > 0){

                    if(confirm("¿Está seguro que desea actualizar los datos?")){

                        articulos = filaAJSON($("#detalles tbody tr.tr_detalle"),"CG");

                        if(articulos == false){
                            return false;
                        }else{
                            data_ajax = summaryAJSON();
                            data_ajax["codcot"] = cod_cot;

                            if(articulos.length > 0){
                                data_ajax["items"] = articulos; 
                            }

                            if($("#btn_add_obs").data("obb") != ''){
                                data_ajax["obbs"] = $("#btn_add_obs").data("obb");
                            }else{
                                data_ajax["obbs"] = '';
                            }
                            data_ajax["desivaa"] = $("#btn_add_obs").data("ivamod");
                            data_ajax["desbase"] = $("#btn_add_obs").data("pormod");

                            datajax = JSON.stringify(data_ajax);

                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {funcion: "saveCotizacion_remi" , data: datajax },
                                success: function(res){
                                    if(res.data.inserted != undefined){
                                        var message = $('<div class="alert alert-success" id="modal_message" role="alert"><center><strong> DATOS GUARDADOS </strong></center></div>');

                                        refrescar2()

                                        $("#modal_info .modal-content").append(message);
                                        $("#modal_info").modal("show");
                                        setTimeout(function(){
                                            $("#modal_info .modal-content").empty();
                                            $("#modal_info").modal('hide');
                                        },5000);
                                    }
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                    if (jqXHR.status === 0) {
                                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                    } else if (jqXHR.status == 404) {
                                        Swal.fire("Error!","Pagina no encontrada");
                                    } else if (jqXHR.status == 500) {
                                        Swal.fire("Error!","Error interno del servidor");
                                    } else if (textStatus === 'timeout') {
                                        Swal.fire("Error!","Error tiempo de espera.");
                                    } else if (textStatus === 'abort') {
                                        Swal.fire("Error!","Error peticion abortada.");
                                    } else {
                                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                    }   
                                }
                            });
                        }
                    }

                }else{
                    var message = $('<div class="alert alert-danger" id="modal_message" role="alert">¡No hay articulos agregado para generar la cotización!  Por favor ingrese articulos e intentelo de nuevo</div>');
                    $("#modal_info .modal-content").append(message);
                    $("#modal_info").modal("show");
                    setTimeout(function(){
                        $("#modal_info .modal-content").empty();
                        $("#modal_info").modal('hide');
                    },3000);
                }
            }
        });


        $("#btn_remisionar").on("click", function(){
            verificar_existencia($("#detalles tbody tr.tr_detalle"));
			
            setTimeout(<?php echo in_array("EPA", $funciones) ? "async " : "" ?>function(){

            var articulos = Array();

            if(($("#detalles tbody tr.tr_detalle").length > 0) && ($("#type_client").data("id_client") != '')){

                if(confirm("¿Está seguro de guardar la remision? Por favor verifique los datos antes de guardar")){

                    articulos = filaAJSON($("#detalles tbody tr.tr_detalle"),"CG");
                    if(articulos == false){

                        return false;
                    }else{

                        data_ajax = summaryAJSON();

                        if(articulos.length > 0){
                            data_ajax["items"] = articulos; 
                        }
                        data_ajax["desivaa"] = $("#btn_add_obs").data("ivamod");
                        data_ajax["desbase"] = $("#btn_add_obs").data("pormod");
                        var datajax = JSON.stringify(data_ajax);

                        var fecrem = '';
                        <?php if(in_array('J',$funciones)){echo 'fecrem = $("#fecha_fact").val();';}?>
						
						<?php if(in_array("EPA", $funciones)): ?>
						
						const {value: formValues} = await Swal.fire({
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            confirmButtonText: "Continuar",
                            showLoaderOnConfirm: true,
                            focusConfirm: false,
                            title: 'Remisión',
                            html:
                                '<div>'+
                                    '<label for="b_total" style="margin-right: 18px;">¿La entrega de artículos es?</label>'+
                                '</div>'+
                                '<div>'+
                                    '<input type="radio" name="swal-remi-parcial" value="TOTAL" id="b_total"> <label for="b_total" style="margin-right: 18px;">TOTAL</label>'+
                                    '<input type="radio" name="swal-remi-parcial" value="PARCIAL" id="b_parcial"> <label for="b_parcial">PARCIAL</label>'+
                                '</div>'+
                                '<label for="swal-remi-observacion" style="margin-top: 15px;">Observación</label>'+
                                '<textarea id="swal-remi-observacion" maxlength="150" class="swal2-textarea" placeholder="Observacion" style="display: flex;width: 358px;margin-top: 2px;"></textarea>',
                            preConfirm: async () => {
                                let entregaParcial = document.querySelector('input[name="swal-remi-parcial"]:checked')?.value || '';
                                let observacion = document.getElementById('swal-remi-observacion').value;

                                if (!entregaParcial) {
                                    Swal.showValidationMessage("Elija si la entrega es PARCIAL o TOTAL");
                                    return false;
                                }

                                if (!observacion) {
                                    Swal.showValidationMessage("La observación es obligatoria");
                                    return false;
                                }

                                return new Promise((resolve) => {
                                    $.ajax({
                                        type: 'POST',
                                        dataType: 'json',
                                        url: '../blank_service_POS/index.php',
                                        data: {
                                            funcion: "cotizar_remi",
                                            data: datajax,
                                            nomb: observacion,
                                            proo: 0,
                                            fec: fecrem,
                                            entregaParcial
                                        },
                                        success: function(res){
                                            if(res.data.inserted){
                                                $("#cotizacion_save").data("codrem",res.data.codigo);
                                                $("#cotizacion_save").data("rem_action","UPDATE");
                                                $("#btn_remisionar").addClass("disable");
                                                $("#btn_actualizar_rem").addClass("disable");
                                                $("#cotizacion_save").data("id_rem",res.data.id_cot);
                                                $("#btn_print").prop("disabled",false);
                                                var message = $('<div class="alert alert-success" id="modal_message" role="alert" style="text-align: center;"> ¡Guardado! </div>');
                                                $("#modal_info .modal-content").append(message);
                                                $("#modal_info").modal("show");
                                                setTimeout(function(){
                                                    $("#modal_info .modal-content").empty();
                                                    $("#modal_info").modal('hide');
                                                    impremi();
                                                    return false;
                                                },1000);

                                            }else{
                                                return false;
                                            }
                                        },
                                        error: function( jqXHR, textStatus, errorThrown ) {
                                            if (jqXHR.status === 0) {
                                                Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                            } else if (jqXHR.status == 404) {
                                                Swal.fire("Error!","Pagina no encontrada");
                                            } else if (jqXHR.status == 500) {
                                                Swal.fire("Error!","Error interno del servidor");
                                            } else if (textStatus === 'timeout') {
                                                Swal.fire("Error!","Error tiempo de espera.");
                                            } else if (textStatus === 'abort') {
                                                Swal.fire("Error!","Error peticion abortada.");
                                            } else {
                                                Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                            }   
                                        }
                                    });
                                    resolve();
                                });
                          	}
                        });
				
						<?php else: ?>

                        Swal.fire({
                              title: "Observacion",
                              input: "textarea",
                              inputPlaceholder: 'Observacion',
                              confirmButtonText: "Continuar",
                              showLoaderOnConfirm: true,
                              inputAttributes: {
                                'maxlength': 150
                              },
                              inputValidator: (value) => {
                                return new Promise((resolve) => {
                                    if(value != ''){
                                        $.ajax({
                                            type: 'POST',
                                            dataType: 'json',
                                            url: '../blank_service_POS/index.php',
                                            data: {funcion:"cotizar_remi",data:datajax,nomb:value,proo:0,fec:fecrem},
                                            success: function(res){
                                                if(res.data.inserted){
                                                    $("#cotizacion_save").data("codrem",res.data.codigo);
                                                    $("#cotizacion_save").data("rem_action","UPDATE");
                                                    $("#btn_remisionar").addClass("disable");
                                                    $("#btn_actualizar_rem").addClass("disable");
                                                    $("#cotizacion_save").data("id_rem",res.data.id_cot);
                                                    $("#btn_print").prop("disabled",false);
                                                    var message = $('<div class="alert alert-success" id="modal_message" role="alert" style="text-align: center;"> ¡Guardado! </div>');
                                                    $("#modal_info .modal-content").append(message);
                                                    $("#modal_info").modal("show");
                                                    setTimeout(function(){
                                                        $("#modal_info .modal-content").empty();
                                                        $("#modal_info").modal('hide');
                                                        impremi();
                                                        return false;
                                                    },1000);

                                                }else{
                                                    return false;
                                                }
                                            },
                                            error: function( jqXHR, textStatus, errorThrown ) {
                                                if (jqXHR.status === 0) {
                                                    Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                                } else if (jqXHR.status == 404) {
                                                    Swal.fire("Error!","Pagina no encontrada");
                                                } else if (jqXHR.status == 500) {
                                                    Swal.fire("Error!","Error interno del servidor");
                                                } else if (textStatus === 'timeout') {
                                                    Swal.fire("Error!","Error tiempo de espera.");
                                                } else if (textStatus === 'abort') {
                                                    Swal.fire("Error!","Error peticion abortada.");
                                                } else {
                                                    Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                                }   
                                            }
                                        });
                                        resolve();
                                    }else{
                                        resolve("Ingrese una observacion");
                                    }
                                })
                              },
                              allowOutsideClick: false,
                              allowEscapeKey: false
                        });
						
						<?php endif; ?>

                    }
                    return false;

                }else{
                    console.log("canceló la solicitud");
                    return false;
                }

            }else{
                var message = $('<div class="alert alert-danger" id="modal_message" role="alert">¡NO HA SELECCIONADO ARTICULOS O CLIENTE!</div>');
                $("#modal_info .modal-content").append(message);
                $("#modal_info").modal("show");
                setTimeout(function(){
                    $("#modal_info .modal-content").empty();
                    $("#modal_info").modal('hide');
                },3000);
                return false;
            }
             },500);

        });



        $("#btn_actualizar_cot").on("click", function(){

            var articulos = Array();

            if($("#cotizacion_save").data("cot_action")){

                var cod_cot = $("#cotizacion_save").data("codcot");
                if($("#detalles tbody tr.tr_detalle").length > 0){

                    if(confirm("¿Está seguro que desea actualizar los datos?")){

                        articulos = filaAJSON($("#detalles tbody tr.tr_detalle"),"C");

                        if(articulos == false){
                            return false;
                        }else{

                            data_ajax = summaryAJSON();
                            data_ajax["codcot"] = cod_cot;

                            if(articulos.length > 0){
                                data_ajax["items"] = articulos; 
                            }
                            data_ajax["desivaa"] = $("#btn_add_obs").data("ivamod");
                            data_ajax["desbase"] = $("#btn_add_obs").data("pormod");
							data_ajax["surica"] = $("#btn_add_obs").data("surica");

                            datajax = JSON.stringify(data_ajax);

                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {funcion: "saveCotizacion" , data: datajax },
                                success: function(res){
                                    refrescar();
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                    if (jqXHR.status === 0) {
                                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                    } else if (jqXHR.status == 404) {
                                        Swal.fire("Error!","Pagina no encontrada");
                                    } else if (jqXHR.status == 500) {
                                        Swal.fire("Error!","Error interno del servidor");
                                    } else if (textStatus === 'timeout') {
                                        Swal.fire("Error!","Error tiempo de espera.");
                                    } else if (textStatus === 'abort') {
                                        Swal.fire("Error!","Error peticion abortada.");
                                    } else {
                                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                    }   
                                }
                            });
                        }
                    }

                }else{
                    var message = $('<div class="alert alert-danger" id="modal_message" role="alert">¡No hay artículos agregados para generar la cotización!  Por favor ingrese articulos e intentelo de nuevo</div>');
                    $("#modal_info .modal-content").append(message);
                    $("#modal_info").modal("show");
                    setTimeout(function(){
                        $("#modal_info .modal-content").empty();
                        $("#modal_info").modal('hide');
                    },3000);
                }
            }else{

            }


        });

        $("#btn_cotizar").on("click", function(){
            verificar_existencia($("#detalles tbody tr.tr_detalle"));
            setTimeout(function(){
                var articulos = Array();

                if(($("#detalles tbody tr.tr_detalle").length > 0) && ($("#type_client").data("id_client") != '')){

                    if(confirm("¿Está seguro de generar la cotización? Por favor verifique los datos antes de guardar")){

                        articulos = filaAJSON($("#detalles tbody tr.tr_detalle"),"C");
                        if(articulos == false){
                            return false;
                        }else{

                            data_ajax = summaryAJSON();

                            if(articulos.length > 0){
                                data_ajax["items"] = articulos; 
                            }
                            data_ajax["desivaa"] = $("#btn_add_obs").data("ivamod");
                            data_ajax["desbase"] = $("#btn_add_obs").data("pormod");
                            data_ajax["surica"] = $("#btn_add_obs").data("surica");

                            var datajax = JSON.stringify(data_ajax);

                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {funcion: "cotizar" , data: datajax },
                                success: function(res){
                                    if(res.data.inserted){
                                        $("#cotizacion_save").data("codcot",res.data.codigo);
                                        $("#cotizacion_save").data("id_cot",res.data.id_cot);
                                        $("#btn_cotizar").addClass("disable");
                                        $("#btn_actualizar_cot").removeClass("disable");
                                        $("#btn_print").prop("disabled",false);
                                        $("#btn_add_obs").data("usucot",'');
                                        $("#btn_add_obs").data("dircl",'');
                                        var message = $('<div class="alert alert-success" id="modal_message" role="alert">¡La cotización se ha generado con exito!<h3> Código: '+res.data.codigo+' </h3></div>');
                                        $("#modal_info .modal-content").append(message);
                                        $("#modal_info").modal("show");
                                        setTimeout(function(){
                                            $("#modal_info .modal-content").empty();
                                            $("#modal_info").modal('hide');
                                            $("#modalImp").modal("show");
                                            return false;
                                        },3000);

                                    }else{
                                        return false;
                                    }
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                    if (jqXHR.status === 0) {
                                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                    } else if (jqXHR.status == 404) {
                                        Swal.fire("Error!","Pagina no encontrada");
                                    } else if (jqXHR.status == 500) {
                                        Swal.fire("Error!","Error interno del servidor");
                                    } else if (textStatus === 'timeout') {
                                        Swal.fire("Error!","Error tiempo de espera.");
                                    } else if (textStatus === 'abort') {
                                        Swal.fire("Error!","Error peticion abortada.");
                                    } else {
                                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                    }   
                                }
                            });
                        }
                        return false;
                    }else{
                        return false;
                    }

                }else{
                    var message = $('<div class="alert alert-danger" id="modal_message" role="alert">¡NO HA SELECCIONADO ARTICULOS O CLIENTE!</div>');
                    $("#modal_info .modal-content").append(message);
                    $("#modal_info").modal("show");
                    setTimeout(function(){
                        $("#modal_info .modal-content").empty();
                        $("#modal_info").modal('hide');
                    },3000);
                    return false;
                }

            },500);
        });

        $('#modalPagar').on('hide.bs.modal', function () {
            $("table#pago_detalles tbody").empty();
            $("#pago_anticipos").addClass("disable");
			
            $("#notas_credito").addClass("disable");
            $("#pago_cred_aprobados").addClass("disable");
			
            $("#form_tipo_venta").removeClass("disable");
            refrescar_pagos();
        });


        $('#modalPagar').on('shown.bs.modal', function () {
			
			var vld_uvt = parseFloat(number_unfor1($('#table-summary [name="tot_sub"]').text())) - 
			parseFloat(number_unfor1($('#table-summary [name="tot_desc"]').text()));
			var vld_rsx = <?php if($data_resolucion["electronica"] != 1){echo '1';}else{echo '0';}?>; 
			
			
			
			var utv_vlr = <?php echo $utv_vlr; ?>; 
			if(utv_vlr > 0 && vld_uvt > utv_vlr && vld_rsx == 1 && $("#btn_add_obs").data("RFE") != 1){
			  	$("#btn_add_obs").data("resolu","");
			   	UVT();
			}
			
			$("#btn_nota_cancel").click();
			$("#btn_ant_cancel").click();
			$("#btn_cred_apro_cancel").click();
            $(".opcion_pago.selected").removeClass("selected");
			
            var v_aut = <?php if(in_array("N", $funciones)){echo '1';}else{echo '0';}?>;
            if(v_aut == 1){
                $("#monto").val(parseFloat(number_unfor1($('#table-summary [name="tot"]').text())));
            }

            if($("#btn_add_obs").data("remi") != "rem"){
                verificar_existencia($("#detalles tbody tr.tr_detalle"));
            }
            var total = number_unfor2($('#table-summary [name="tot"]').text());

            $("#medpre").addClass("selected");
            if(typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ){
                $("#monto").focus();
                $("#btn_add_pago").prop("disabled", false);
                $("#pagar").prop("disabled",false);
            }

            $("#aPagar").text(total);
            
            $("#pago_cambio").text("$0");
            $("#pago_pendiente").text(total);
            $("#pago_total").text("$0");
        });


        $("#btnModalPagar").on("click", function(){
            if(($("#type_client").data("id_client") != null) && ($("#detalles tbody tr.tr_detalle").length > 0)){

                var mytot = parseInt(number_unfor($('#table-summary [name="tot"]').text()));
                setTimeout(function(){
                    $("#modalPagar").modal("show");
                },500);

            }else{
                var message = $('<div class="alert alert-danger" id="modal_message" role="alert">Por favor consulte o genere la venta o cotización a un cliente antes de generar el pago</div>');
                $("#modal_info .modal-content").append(message);
                $("#modal_info").modal("show");
                setTimeout(function(){
                    $("#modal_info .modal-content").empty();
                    $("#modal_info").modal('hide');
                },3000);
            }
            return false;
        });

        function refrescar_pagos(){
            $("#pago_total").text('0');
            $("#pago_cambio").text('0');
            $("#pago_pendiente").text('0');
        }

        <?php 
            if(isset($printer)){
                if($printer == 2){
					echo "function printFact(id_fact){
                    var mywindow = window.open('../blank_documento_electronico_pdf/index.php?input_fact='+id_fact+'&in_dest=1', '_blank');}";   
                    echo "function printCot(id_cot,sizepdf=0){
                    var mywindow = window.open('../cotizacion_pdf/index.php?input_coti='+id_cot+'&usr_empresa=".$this->sc_temp_usr_empresa."&in_dest=1&usr_login=".$this->sc_temp_usr_login."&pdf_size='+sizepdf, '_blank');}";
                    echo "function printRem(id_cot){
                    var mywindow = window.open('../remision_pdf/index.php?input_coti='+id_cot+'&usr_empresa=".$this->sc_temp_usr_empresa."&in_dest=1&usr_login=".$this->sc_temp_usr_login."', '_blank');}";   
                }                           
            }
        ?>
		function PrintElem(elem)
		{
			

			let contenido = '<html><head><title>' + document.title  + '</title>';
			contenido += '<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;}  .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right;} .item-detail{display:flex;justify-content: space-between;}  }</style></head><body>';
			contenido += elem.html();
			contenido += '</body></html>';

			let plantillaTirilla = $(contenido);

			$("#idParaImprimir").append(plantillaTirilla);

			$("#idParaImprimir").print({
				globalStyles: false,
				mediaPrint: false,
				stylesheet: null,
				noPrintSelector: ".no-print",
				iframe: true,
				append: null,
				prepend: null,
				manuallyCopyFormValues: true,
				deferred: $.Deferred().done(() => {
					$("#idParaImprimir").empty();
                	refrescar();
				}),
				timeout: 750,
				title: null,
				doctype: '<!doctype html>'
			});
		}



		function PrintElem2(elem)
		{
			

			let contenido = '<html><head><title>' + document.title  + '</title>';
			contenido += '<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;}  .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right;} .item-detail{display:flex;justify-content: space-between;}  }</style></head><body>';
			contenido += elem.html();
			contenido += '</body></html>';

			let plantillaTirilla = $(contenido);

			$("#idParaImprimir").append(plantillaTirilla);

			$("#idParaImprimir").print({
				globalStyles: false,
				mediaPrint: false,
				stylesheet: null,
				noPrintSelector: ".no-print",
				iframe: true,
				append: null,
				prepend: null,
				manuallyCopyFormValues: true,
				deferred: $.Deferred().done(() => {
					$("#idParaImprimir").empty();
				}),
				timeout: 750,
				title: null,
				doctype: '<!doctype html>'
			});

		}

		function PrintElem3(elem, recargar = false)
		{
			

			let contenido = '<html><head><title>' + document.title  + '</title>';
			contenido += '<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;}  .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right;} .item-detail{display:flex;justify-content: space-between;} body:after{content: "COTIZACION"; font-size: 4em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;position: fixed;top: 33%;right: 0;bottom: 0;left: 0;  -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>';
			contenido += elem.html();
			contenido += '</body></html>';

			let plantillaTirilla = $(contenido);

			$("#idParaImprimir").append(plantillaTirilla);

			$("#idParaImprimir").print({
				globalStyles: false,
				mediaPrint: true,
				stylesheet: null,
				noPrintSelector: ".no-print",
				iframe: true,
				append: null,
				prepend: null,
				manuallyCopyFormValues: true,
				deferred: $.Deferred().done(() => {
					$("#idParaImprimir").empty();
					if (recargar) {
						refrescar();
					}
				}),
				timeout: 750,
				title: null,
				doctype: '<!doctype html>'
			});
		}

			

			



        $(".opcion_pago").on("click", function(){

                if(($("table#pago_detalles tbody tr.generated").length > 0)){
                    $("table#pago_detalles tbody").empty();
                }

                if(($(".opcion_pago.selected").length > 0)){
                    $(".opcion_pago.selected").removeClass("selected");
                }

                if($(".opcion_pago.selected_multi").length > 0){
                    $(".opcion_pago.selected_multi").each(function(){
                        $(this).removeClass("selected_multi");
                    });
                }


                var tipo_med = parseInt($(this).attr("data-tipo"));
                switch(tipo_med){
                    case 5:

                        $("#form_tipo_venta").removeClass("disable");
                        $(".container-capa").each(function(i,e){
                            $("#notas_credito").removeClass("flipInX");
                            $(this).addClass("flipOutX disable");
                        });
                        $("#pagar").prop("disabled",false);
                        $("#btn_add_pago").prop("disabled", false);


                        var auxmt = parseInt($("#btn_add_obs").data("puntos"));

                        var MID2 = (typeof $(".cont_opcion_pago button[data-tipo=5]").attr("data-mid") !== "undefined") ? $(".cont_opcion_pago button[data-tipo=5]").attr("data-mid") : 0 ;

                        if($("table#pago_detalles tbody tr[data-mid="+MID2+"]").length > 0){
                            var fila_pagos = $("table#pago_detalles tbody tr[data-mid="+MID2+"]");
                            auxmt -= parseInt(number_unfor(fila_pagos.eq(0).find('[name=monto]').text()));
                        }

                        var verifi = parseInt(number_unfor($("#pago_pendiente").text()));
                        if(auxmt > verifi){
                            $("#monto").val(verifi);      
                        }else{
                            $("#monto").val(auxmt);  
                        } 

                        if(auxmt > 0){
                            setTimeout(function() {$("#btn_add_pago").click();},100);
                        }else{
                            $("#monto").text(""); 
                        }
						
						
						
						
                    

                    break;
                    case 7:
                        $("#pago_anticipos").removeClass("disable");
                        $("#pago_anticipos").removeClass("flipOutX");
                        $("#form_tipo_venta").addClass("disable");
                        $(".container-capa").not("#pago_anticipos").each(function(i,e){
                            $("#pago_anticipos").removeClass("animated flipInX");
                            $(this).addClass("flipOutX disable");
                        });
                        $("#pago_anticipos").addClass("animated flipInX");
                        $("#pagar").prop("disabled",true);
                        $("#btn_add_pago").prop("disabled", true);
                    break;
                    case 8:
                        $("#notas_credito").removeClass("disable");
                        $("#notas_credito").removeClass("flipOutX");
                        $("#form_tipo_venta").addClass("disable");
                        $(".container-capa").not("#notas_credito").each(function(i,e){
                            $("#notas_credito").removeClass("animated flipInX");
                            $(this).addClass("flipOutX disable");
                        });
                        $("#notas_credito").addClass("animated flipInX");
                        $("#pagar").prop("disabled",true);
                        $("#btn_add_pago").prop("disabled", true);
                    break;
						
					case 9:
                        $("#pago_cred_aprobados").removeClass("disable");
                        $("#pago_cred_aprobados").removeClass("flipOutX");
                        $("#form_tipo_venta").addClass("disable");
                        $(".container-capa").not("#pago_cred_aprobados").each(function(i,e){
                            $("#pago_cred_aprobados").removeClass("animated flipInX");
                            $(this).addClass("flipOutX disable");
                        });
                        $("#pago_cred_aprobados").addClass("animated flipInX");
                        $("#pagar").prop("disabled",true);
                        $("#btn_add_pago").prop("disabled", true);
                    break;
						
                    default:
                        $("#form_tipo_venta").removeClass("disable");
                        $(".container-capa").each(function(i,e){
                            $("#notas_credito").removeClass("flipInX");
                            $(this).addClass("flipOutX disable");
                        });
                        $("#pagar").prop("disabled",false);
                        $("#btn_add_pago").prop("disabled", false);
                    break;
                }

                $(this).addClass("selected");
                $("#monto").focus();
        });


        

        $(document).on("click", "#btn_ant_refresh",function(){
            $("#tot_anticipos").text("$0");
            var idcliente = $("#type_client").data("id_client");
            $("#detalles_anticipo tbody").empty();
            $.when(
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {
						funcion: "getClientAnticipo", 
						id_cliente: idcliente,
						anti_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
					}
                })
            ).then(function(data, status, objRes){
                if(objRes.statusText == "OK" || objRes.statusText == "success"){
                    if(data.data != null){
                        var lista_anticipos = data.data; 
                        
                        lista_anticipos.forEach(function(anti){
                            var col_anticipo = $("<tr class='fila-anticipo'><td class='disable'>"+anti.id_mov+"</td><td><input type='number' min='0' name='monto' class='form-control anticipo-monto' /></td><td class='saldo'>"+number_for(parseInt(anti.saldo))+"</td><td class='saldo-pendiente'>"+number_for(parseInt(anti.saldo))+"</td><td>"+anti.id_ban_caj+"</td><td class='mov_ban_caj disable'>"+anti.id_mov_bancaj+"</td><td class='tipo_fuente disable'>"+anti.tipo_fuente+"</td></tr>");
                            $("#detalles_anticipo tbody").append(col_anticipo);                         
                        });
                    }
                }else{
                    console.log("error de respuesta al crear cliente");
                }
            });
            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
            summaryPagos();
        });

        $(document).on("click", "#btn_ant_cancel",function(){
            $("#tot_anticipos").text("$0");
            $(".anticipo-monto").each(function(i,e){
                var mifila = $(this).parent().parent();
                var saldo = mifila.find(".saldo").text();
                mifila.find(".saldo-pendiente").text(saldo)
                $(this).prop("disabled",false);
                $(this).val("");
            });
            $("#pago_anticipos").removeClass("flipInX");
            $("#pago_anticipos").addClass("flipOutX");
            $("#pago_anticipos").addClass("disable");
            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
            summaryPagos();
        });

        $(document).on("click", "#btn_ant_save",function(){
            $(".anticipo-monto").each(function(i,e){
                $(this).prop("disabled",true);
            });
            var res_anticipos = summary_anticipos();
            if(res_anticipos.tot_asignado > number_unfor($("#pago_pendiente").text())){
                Swal.fire({
                    title: 'Operacion no permitida',
                    type: 'info',
                    text:  'No debe sobre pasar el monto a pagar'
                });
                $(".anticipo-monto").each(function(i,e){
                    $(this).prop("disabled",false);
                });
            }else if(res_anticipos.tot_asignado == undefined || 0 > res_anticipos.tot_asignado){
                Swal.fire({
                     title: 'Operacion no permitida',
                     type: 'info',
                     text:  'No debe haber cantidades vacias en los abonos de anticipo. ingrese una cantidad'
                });
                $(".anticipo-monto").each(function(i,e){
                    $(this).prop("disabled",false);
                });
            }else{

                var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined") ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
                var medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== "undefined") ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
                var medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== "undefined") ? $(".opcion_pago.selected").attr("data-id") : 0 ;
                var tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== "undefined") ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
                var medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== "undefined") ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
                var operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== "undefined") ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
                var monto_cant = res_anticipos.tot_asignado;
                var template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-window-close' aria-hidden='true'></i></button></td></tr>");
                template_row.data("id_medio",medio_selected);
                template_row.data("id_operador",medio_operador);
                template_row.data("monto",monto_cant);
                template_row.data("tipo_medio",tipo_medio);

                if($("table#pago_detalles tbody tr[data-mid="+MID+"]").length > 0){
                    if(confirm("Ya existe y una nota crédito en los detalles del pago, el sistema borrará este registro y lo sobrescribirá por el nuevo que acaba de hacer")){
                        $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
                        $("table#pago_detalles tbody").append(template_row);
                    }
                }else{
                    $("table#pago_detalles tbody").append(template_row);
                }

                $("#pagar").prop("disabled",false);
                $(".opcion_pago.selected").removeClass("selected");
                summaryPagos();             
                $("#pago_anticipos").removeClass("flipOutX");
                $("#pago_anticipos").addClass("flipInX");
                $("#pago_anticipos").addClass("disable");
                $("#form_tipo_venta").removeClass("disable");
            }
        });

        $(document).on("keypress",".anticipo-monto",function(e){
            if(e.which == 13) {
                var index = $('.anticipo-monto').index(this) + 1;
                if(index != undefined ){
                    $('.anticipo-monto').eq(index).focus();
                }
            }
        });

        $(document).on("change",".anticipo-monto",function(e){
             var fila = $(this).parent().parent();
             var saldo_anticipo = Math.round(number_unfor(fila.find(".saldo").text()));
             var cant_descontar = Math.round($(this).val());
             if(cant_descontar > saldo_anticipo){
                 $(this).val(0);
                 alert("la cantidad que desea descontar supera el valor del anticipo");
             }else{
                var saldo_pend = Math.round(saldo_anticipo - cant_descontar);
                fila.find(".saldo-pendiente").text(number_for(saldo_pend)); 
             }
             var res_anticipos =  summary_anticipos();
             $("#tot_anticipos").text(number_for(res_anticipos.tot_asignado));
        });
					
		$(document).on("change",".cred-monto", function(e) {
            const fila = $(this).parent().parent();

            let cred_aprob_usar_credito = $(this).prop('checked');

            if (cred_aprob_usar_credito) {
                let cred_aprob_id = fila.find(".saldo-credapro").data("cred_aprobado_id");

                let format_saldo_cred_aprob = fila.find(".saldo-credapro").text();
                let saldo_cred_aprob = Math.round(number_unfor(format_saldo_cred_aprob));

                let format_pago_pendiente = $("#pago_pendiente").text();
                let pago_pendiente = Math.round(number_unfor(format_pago_pendiente));

                if (pago_pendiente < saldo_cred_aprob) {
                    alert("No puede usar el crédito.\nEl valor a pagar (" + format_pago_pendiente + ") es inferior al monto aprobado (" + format_saldo_cred_aprob + ")");
                    
                    $(this).prop('checked', false);
                    $(this).attr("disabled", true);

                    return;
                }
				
				$("#tot_cred_aprobados").text('$0');
                $("#tot_cred_aprobados").data("total_cred_aprobado", 0);
                $("#tot_cred_aprobados").data("cred_aprobado_id", 0);
				
				$(".cred-monto").each(function(i,e){
					const fila = $(this).parent().parent();

					fila.find(".saldo-credapro").removeClass('text-tachado');

					$(this).prop('checked', false);
					$(this).attr("disabled", false);
				});
                
				$(this).prop('checked', true);
                fila.find(".saldo-credapro").addClass('text-tachado');
                $("#tot_cred_aprobados").text(format_saldo_cred_aprob);
                $("#tot_cred_aprobados").data("total_cred_aprobado", saldo_cred_aprob);
                $("#tot_cred_aprobados").data("cred_aprobado_id", cred_aprob_id);
            } else {
                fila.find(".saldo-credapro").removeClass('text-tachado');
                $("#tot_cred_aprobados").text('$0');
                $("#tot_cred_aprobados").data("total_cred_aprobado", 0);
                $("#tot_cred_aprobados").data("cred_aprobado_id", 0);
            }
        });
					
		$(document).on("click", "#btn_cred_apro_save", function() {
            let total_cred_aprobado = $("#tot_cred_aprobados").data("total_cred_aprobado");

            if (total_cred_aprobado) {
                $(".cred-monto").each(function(i, e){
                    $(this).prop("disabled", true);
                });

                
                let MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined") ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
                let medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== "undefined") ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
                let medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== "undefined") ? $(".opcion_pago.selected").attr("data-id") : 0 ;
                let tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== "undefined") ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
                let medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== "undefined") ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
                let operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== "undefined") ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
                let monto_cant = total_cred_aprobado;
                
				let template_row = $(
					"<tr data-mid='"+MID+"'>"+
						"<td name='monto'>"+ number_for(parseInt(monto_cant)) + "</td>"+
						"<td>"+
							"<strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span>"+
						"</td>"+
						"<td></td>"+
						"<td>"+
							"<button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'>"+
								"<i class='fas fa-window-close' aria-hidden='true'></i>"+
							"</button>"+
						"</td>"+
					"</tr>"
				);
				
                template_row.data("id_medio",medio_selected);
                template_row.data("id_operador",medio_operador);
                template_row.data("monto",monto_cant);
                template_row.data("tipo_medio",tipo_medio);

                if($("table#pago_detalles tbody tr[data-mid="+MID+"]").length > 0){
                    if(confirm("Ya existe y un crédito en los detalles del pago, el sistema borrará este registro y lo sobrescribirá por el nuevo que acaba de hacer")){
                        $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
                        $("table#pago_detalles tbody").append(template_row);
                    }
                }else{
                    $("table#pago_detalles tbody").append(template_row);
                }

                $("#pagar").prop("disabled",false);
                $(".opcion_pago.selected").removeClass("selected");
                summaryPagos();             
                $("#pago_cred_aprobados").removeClass("flipOutX");
                $("#pago_cred_aprobados").addClass("flipInX");
                $("#pago_cred_aprobados").addClass("disable");
                $("#form_tipo_venta").removeClass("disable");
            }
        });
					
		$(document).on("click", "#btn_cred_apro_refresh", function() {
            $("#tot_cred_aprobados").text('$0');
            $("#tot_cred_aprobados").data("total_cred_aprobado", 0);
            $("#tot_cred_aprobados").data("cred_aprobado_id", 0);

            var idcliente = $("#type_client").data("id_client");

            $("#detalles_cred_aprobados tbody").empty();
            $.when(
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "getClientCreditosAprobados", id_cliente: idcliente }
                })
            ).then(function (data, status, objRes) {
                if (objRes.statusText == "OK" || objRes.statusText == "success") {
                    if (data.data != null) {
                        var lista_cred_aprobados = data.data;
                        
                        lista_cred_aprobados.forEach(function(credi){
                            var col_cred_aprobads = $(
                                "<tr class='fila-cred_aprobados'>"+
                                    "<td class='disable'>"+credi.id+"</td>"+
                                    "<td class='text-center'>"+
                                        "<input type='checkbox' class='cred-monto'>"+ 
                                    "</td>"+
                                    "<td class='text-right saldo-credapro' data-cred_aprobado_id='"+ credi.id +"'>" + number_for(parseInt(credi.saldo)) + "</td>"+
                                    "<td class='text-center'>" + credi.serial + "</td>"+
                                "</tr>"
                            );
                            
                            $("#detalles_cred_aprobados tbody").append(col_cred_aprobads);
                        });
                    }
                }else{
                    console.log("error de respuesta al crear cliente");
                }
            });
            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
            summaryPagos();
        });
					
		$(document).on("click", "#btn_cred_apro_cancel",function(){
            $("#tot_cred_aprobados").text('$0');
            $("#tot_cred_aprobados").data("total_cred_aprobado", 0);
            $("#tot_cred_aprobados").data("cred_aprobado_id", 0);

            $(".cred-monto").each(function(i,e){
                const fila = $(this).parent().parent();

                fila.find(".saldo-credapro").removeClass('text-tachado');

                $(this).prop('checked', false);
                $(this).attr("disabled", false);
            });

            $("#pago_cred_aprobados").removeClass("flipInX");
            $("#pago_cred_aprobados").addClass("flipOutX");
            $("#pago_cred_aprobados").addClass("disable");
            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
            summaryPagos();
        });
		
        function summary_anticipos(){
             var result = {};
             var tot_asignado = 0;
             var tot_saldo = 0;
             var tot_pendiente = 0;
             var array_anticipo = [];
             $("#detalles_anticipo tbody tr.fila-anticipo").each(function(i,e){
                  if($(this).find(".anticipo-monto").val() != ""){
                        if(parseInt($(this).find(".anticipo-monto").val()) > 0){
                            var vlr_asignado = parseInt($(this).find(".anticipo-monto").val());
                        }else{
                            var vlr_asignado = 0;
                        }
                        tot_asignado += vlr_asignado;
                  }else{
                        var vlr_asignado = 0;
                        tot_asignado += vlr_asignado;
                  }
                  tot_saldo += parseInt(number_unfor($(this).find(".saldo").text()));
                  tot_pendiente += parseInt(number_unfor($(this).find(".saldo").text()));

                  obj_anticipo = {
                        id_mov : $(this).find("td").eq(0).text(),
                        asignado : vlr_asignado,
                        saldo: number_unfor($(this).find(".saldo").text()),
                        saldo_pendiente: number_unfor($(this).find(".saldo").text()),
                        serial: $(this).find("td").eq(4).text(),
                        mov_ban_caj: $(this).find("td.mov_ban_caj").text(),
                        tipo_fuente: $(this).find("td.tipo_fuente").text()
                  };
                  array_anticipo.push(obj_anticipo);
             });

            result.tot_asignado = tot_asignado;
            result.tot_saldo = tot_saldo;
            result.tot_pendiente = tot_pendiente;
            result.anticipos = array_anticipo;
            return result;

        }

        

        var formulario_notas = document.querySelector("#form_notas");
        function buscar_notas_credito(){
            var idcliente = $("#name_client").text();
            $("#lista_notas tbody").empty();
            $.when(
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {
							funcion: "getClientNotasCre", 
							id_cliente: idcliente,
							nc_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
						}
                    })
                ).then(function(data, status, objRes){
                    if(objRes.statusText == "OK" || objRes.statusText == "success"){
                        
                        if(data.data != null){
                            var lista_not = data.data;
                            lista_not.forEach(function(obj_not){
                                obj_not.cod = (obj_not.codigo != '') ? obj_not.codigo : 'Sin Cod' ;
                                obj_not.fecha = (obj_not.fecha != '') ? obj_not.fecha : 'Ninguno' ;
                                var class_vence = "";
                                $cot_gui = $("<tr class='fila-nota'><td class='disable'>"+obj_not.idnotac+"</td><td><input type='number' min='0' name='monto' class='form-control nota-monto' /></td><td class='saldo'>"+number_for(parseInt(obj_not.saldo))+"</td><td class='saldo-pendiente'>"+number_for(parseInt(obj_not.saldo))+"</td><td>"+obj_not.codigo+"</td></tr>");
                                $("#lista_notas tbody").append($cot_gui);
                            });
                        }else{
                            $("#lista_notas").append($("<tr><td colspan='4'>No se encontraron resultados</td></tr>"));
                        }
                    }
                });

            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
            summaryPagos();

            return false;
        };

        $(document).on("click", "#btn_nota_cancel",function(){
            $("#tot_notas").text("$0");
            $(".nota-monto").each(function(i,e){
                var mifila = $(this).parent().parent();
                var saldo = mifila.find(".saldo").text();
                mifila.find(".saldo-pendiente").text(saldo)
                $(this).prop("disabled",false);
                $(this).val("");
            });
            $("#notas_credito").removeClass("flipInX");
            $("#notas_credito").addClass("flipOutX");
            $("#notas_credito").addClass("disable");
            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
            $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
            summaryPagos();
        });

        $(document).on("click", "#btn_nota_refresh",function(){
            $("#tot_notas").text("$0");
            buscar_notas_credito();
        });

        $(document).on("click", "#btn_nota_save",function(){
            $(".nota-monto").each(function(i,e){
                $(this).prop("disabled",true);
            });
            var res_notas = summary_notas();
            if(res_notas.tot_asignado > number_unfor($("#pago_pendiente").text())){
                Swal.fire({
                    title: 'Operacion no permitida',
                    type: 'info',
                    text:  'No debe sobre pasar el monto a pagar'
                }); 
                $(".nota-monto").each(function(i,e){
                    $(this).prop("disabled",false);
                });
            }else if(res_notas.tot_asignado == undefined || 0 > res_notas.tot_asignado){
                Swal.fire({
                    title: 'Operacion no permitida',
                    type: 'info',
                    text:  'No debe haber cantidades vacias en los abonos de notas crédito. ingrese una cantidad'
                });
                $(".nota-monto").each(function(i,e){
                    $(this).prop("disabled",false);
                });
            }else{

                var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
                var medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
                var medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== "undefined") ? $(".opcion_pago.selected").attr("data-id") : 0 ;
                var tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== "undefined" ) ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
                var medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== "undefined" ) ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
                var operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== "undefined" ) ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
                var monto_cant = res_notas.tot_asignado;
                var template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-window-close' aria-hidden='true'></i></button></td></tr>");
                template_row.data("id_medio",medio_selected);
                template_row.data("id_operador",medio_operador);
                template_row.data("monto",monto_cant);
                template_row.data("tipo_medio",tipo_medio);

                if($("table#pago_detalles tbody tr[data-mid="+MID+"]").length > 0){
                    if(confirm("Ya existe y una nota crédito en los detalles del pago, el sistema borrará este registro y lo sobrescribirá por el nuevo que acaba de hacer")){
                        $("table#pago_detalles tbody tr[data-mid="+MID+"]").remove();
                        $("table#pago_detalles tbody").append(template_row);
                    }
                }else{
                    $("table#pago_detalles tbody").append(template_row);
                }

                $("#pagar").prop("disabled",false);
                $(".opcion_pago.selected").removeClass("selected");
                summaryPagos();             
                $("#notas_credito").removeClass("flipOutX");
                $("#notas_credito").addClass("flipInX");
                $("#notas_credito").addClass("disable");
                $("#form_tipo_venta").removeClass("disable");
            }
        });

        $(document).on("keypress",".nota-monto",function(e){
            if(e.which == 13) {
                var index = $('.nota-monto').index(this) + 1;
                if(index != undefined ){
                    $('.nota-monto').eq(index).focus();
                }
            }
        });

        $(document).on("change",".nota-monto",function(e){
             var fila = $(this).parent().parent();
             var saldo_nota = Math.round(number_unfor(fila.find(".saldo").text()));
             var cant_descontar = Math.round($(this).val());
             if(cant_descontar > saldo_nota){
                 $(this).val(0);
                 alert("la cantidad que desea descontar supera el monto de la nota crédito");
             }else{
                var saldo_pend = Math.round(saldo_nota - cant_descontar);
                fila.find(".saldo-pendiente").text(number_for(saldo_pend)); 
             }
             var res_notas =  summary_notas();
             $("#tot_notas").text(number_for(res_notas.tot_asignado));
        });


        function summary_notas(){
             var result = {};
             var tot_asignado = 0;
             var tot_saldo = 0;
             var tot_pendiente = 0;
             var array_nota = [];
             $("#lista_notas tbody tr.fila-nota").each(function(i,e){
                  if($(this).find(".nota-monto").val() != ""){
                        if(parseInt($(this).find(".nota-monto").val()) > 0){
                            var vlr_asignado = parseInt($(this).find(".nota-monto").val());
                        }else{
                            var vlr_asignado = 0;
                        }
                        tot_asignado += vlr_asignado;
                  }else{
                      var vlr_asignado = 0;
                      tot_asignado += vlr_asignado;
                  }
                  tot_saldo += parseInt(number_unfor($(this).find(".saldo").text()));
                  tot_pendiente += parseInt(number_unfor($(this).find(".saldo").text()));

                  obj_nota = {
                        id_mov : $(this).find("td").eq(0).text(),
                        asignado : vlr_asignado,
                        saldo: number_unfor($(this).find(".saldo").text()),
                        saldo_pendiente: number_unfor($(this).find(".saldo-pendiente").text()),
                        serial: $(this).find("td").eq(4).text()
                  };
                  array_nota.push(obj_nota);
             });

            result.tot_asignado = tot_asignado;
            result.tot_saldo = tot_saldo;
            result.tot_pendiente = tot_pendiente;
            result.notas = array_nota;
            return result;

        }
        
        var msg_global = '';
        function vld_anticipo(){
            msg_global = '';
            $("#btn_add_obs").data("msg_global",'');
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
					funcion: "getClientAnticipo", 
					id_cliente: $("#type_client").data("id_client"),
					anti_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
				},
                success: function(res){
                    if(res.data){
                        var lista_anticipos = res.data;
                        $("#detalles_anticipo tbody tr.fila-anticipo").each(function(i,e){
                            vrant = $(this);
                            var vld = 0;
                            var vlde = 0;
                            if(vrant.find(".anticipo-monto").val() != ""){
                                lista_anticipos.forEach(function(anti){

                                    if(vrant.find("td").eq(0).text() == anti.id_mov){
                                        if(parseInt(vrant.find(".anticipo-monto").val()) > 0 && number_unfor(vrant.find(".saldo").text()) != parseInt(anti.saldo)){
                                            vrant.find(".saldo").text(number_for(parseInt(anti.saldo)));
                                            vrant.find(".anticipo-monto").val(0);

                                            var sral = vrant.find("td").eq(4).text();
                                            msg_global = "<ul><li>EL ANTICIPO N° <strong>"+sral+"</strong> HA CAMBIADO SU SALDO ACTUALICE EL MEDIO DE PAGO</li></ul>";  

                                            var Mix =$(".cont_opcion_pago button[data-medio=5]").attr("data-mid");
                                            $("table#pago_detalles tbody tr[data-mid="+Mix+"]").remove();
                                            vld = 1;
                                        }
                                        vlde = 1;
                                    }
                                });

                                if(vlde == 0){
                                    vrant.find(".saldo").text(number_for(0));
                                    vrant.find(".anticipo-monto").val(0);

                                    var sral = vrant.find("td").eq(4).text();

                                    msg_global = "<ul><li>EL ANTICIPO N° <strong>"+sral+"</strong> NO EXISTE ACTUALICE EL MEDIO DE PAGO</li></ul>";

                                    var Mix =$(".cont_opcion_pago button[data-medio=5]").attr("data-mid");
                                    $("table#pago_detalles tbody tr[data-mid="+Mix+"]").remove();
                                    vld = 1;
                                }
                            }
                        });
                        $("#btn_add_obs").data("msg_global",msg_global);
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });


            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
					funcion: "getClientNotasCre", 
					id_cliente: $("#name_client").text(),
					nc_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
				},
                success: function(res){
                    if(res.data){
                        var lista_nota = res.data;
                        $("#lista_notas tbody tr.fila-nota").each(function(i,e){
                            vrant = $(this);
                            var vld = 0;
                            var vlde = 0;
                            if(vrant.find(".nota-monto").val() != ""){
                                lista_nota.forEach(function(obj){

                                    if(vrant.find("td").eq(0).text() == obj.idnotac){
                                        if(parseInt(vrant.find(".nota-monto").val()) > 0 && number_unfor(vrant.find(".saldo").text()) != parseInt(obj.saldo)){
                                            vrant.find(".saldo").text(number_for(parseInt(obj.saldo)));
                                            vrant.find(".nota-monto").val(0);

                                            var sral = vrant.find("td").eq(4).text();
                                            msg_global += "<ul><li>LA NOTA N° <strong>"+sral+"</strong> HA CAMBIADO SU SALDO ACTUALICE EL MEDIO DE PAGO</li></ul>";  

                                            var Mix =$(".cont_opcion_pago button[data-medio=6]").attr("data-mid");
                                            $("table#pago_detalles tbody tr[data-mid="+Mix+"]").remove();
                                            vld = 1;
                                        }
                                        vlde = 1;
                                    }
                                });

                                if(vlde == 0){
                                    vrant.find(".saldo").text(number_for(0));
                                    vrant.find(".nota-monto").val(0);

                                    var sral = vrant.find("td").eq(4).text();

                                    msg_global += "<ul><li>LA NOTA N° <strong>"+sral+"</strong> NO EXISTE ACTUALICE EL MEDIO DE PAGO</li></ul>";

                                    var Mix =$(".cont_opcion_pago button[data-medio=6]").attr("data-mid");
                                    $("table#pago_detalles tbody tr[data-mid="+Mix+"]").remove();
                                    vld = 1;
                                }
                            }
                        });
                        $("#btn_add_obs").data("msg_global",msg_global);
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        }

        $("#pagar").on("click", function(){
            $("#pagar").prop("disabled",true);
            vld_anticipo();
            summaryPagos();
            setTimeout(function(){
            if(confirm("¿Está seguro de generar la factura?")){
                
                var articulos = filaAJSON($("#detalles tbody tr.tr_detalle"),"F");
                if($("#btn_add_obs").data("msg_global") != ''){
                    $.alert({
                        title: "ERROR",
                        content: $("#btn_add_obs").data("msg_global"),
                        type: 'red',
                        useBootstrap: false,
                        boxWidth: '50%'
                    });
                }

                if(articulos != false && $("#btn_add_obs").data("msg_global") == ''){
                    var data_ajax = summaryAJSON();
                    var cedula = $("#cedula").val();

                    var pagos_array = [];
                    var detallesPago = $("table#pago_detalles tbody tr");
                    var validt = 0;
					
					<?php if(in_array("EPA", $funciones)): ?>
					var entregaParcial = $('input[name="optionsRadiosEntregaParcial"]:checked').val();
					data_ajax["entrega_parcial_articulos"] = entregaParcial;
					
					let tiene_remision = $("#section_entrega_parcial").data("tiene_remi");
					
					if (!entregaParcial && !tiene_remision) {
						$.alert({
                            type: 'orange',
                            title: 'Advertencia',
                            content: "Elija si la entrega de articulos es PARCIAL o TOTAL",
                            boxWidth: '50%',
                            useBootstrap: false
                        });
						$("#pagar").prop("disabled", false);
                        return false;
					}
					<?php endif;?>
					
					
                    if(detallesPago.length > 0){
                        detallesPago.each(function(){

                            if($(this).find('[name*=baucher]').val() == ''){
                                validt = <?php echo $vouc;?>;
                            }
                            
                            if($(this).data("tipo_medio") == 6){
                                var bauche = $(this).find('[name*=bank_accounts]').val();
                                validt = (bauche != null) ? 0 : 1;
                            }else{
                                var bauche = $(this).find('[name*=baucher]').val(); 
                            }
                            
                            var monto = $(this).data("monto"); 
                            var medio = $(this).data("id_medio"); 
                            var operador = $(this).data("id_operador"); 
                            var tipo_venta = $('#form_tipo_venta [name*="tipo_venta"]');
                            var tipo_venta_mov = $('#form_tipo_venta [name*="tipo_venta_mov"]');
                            var obj_pago = {"monto":monto, "medio":medio, "operador":operador, "baucher":bauche};
                            pagos_array.push(obj_pago);
                        });
                        if(validt > 0){
                            $("#pagar").prop("disabled",false);
                            Swal.fire("Info!", "Falta Agregar Voucher O Cuenta Bancaria");
                            return false;
                        }
                    }else{
                        $.alert({
                            type: 'orange',
                            title: 'Advertencia',
                            content: "¡Aun no ha agregado detalles del pago por favor revise!",
                            boxWidth: '50%',
                            useBootstrap: false
                        });
                        return false;
                    }

                    data_ajax["cedula"] = cedula;
                    data_ajax["cliente_nombre"] = $("#name_client").text();
                    data_ajax["detalles_pago"] = pagos_array;
                    data_ajax["tot_pagado"] = number_unfor($("#pago_total").text());
                    data_ajax["tipo_venta"] = $('#form_tipo_venta [name*="tipo_venta"]').val();
                    data_ajax["tipo_venta_mov"] = $('#form_tipo_venta [name*="tipo_venta_mov"]').val();
                    data_ajax["cambio"] = number_unfor($("#pago_cambio").text());
                    data_ajax["usuario_vendedor"] = $("#vendedor").data("id");
                    data_ajax["ica_sucursal"] = $("#btn_add_obs").data("surica");


                    if($("#btn_add_obs").data("remi") != ''){
                        data_ajax["sucursal"] = 1;
                    }

                    if(articulos.length > 0){
                        data_ajax["items"] = articulos; 
                    }

                    var obj_anticipos = summary_anticipos();
                    if(obj_anticipos.tot_asignado > 0){
                        data_ajax["anticipos"] = obj_anticipos;
                    }
					
                    let credito_aprobado_id = $("#tot_cred_aprobados").data("cred_aprobado_id");
                    if (credito_aprobado_id) {
						let credito_aprobado_valor = $("#tot_cred_aprobados").data("total_cred_aprobado");
                        data_ajax["credito_aprobado"] = {
							id: credito_aprobado_id,
							valor: credito_aprobado_valor
						};
                    }


                    var obj_notas = summary_notas();
                    if(obj_notas.tot_asignado > 0){
                        data_ajax["notas_credito"] = obj_notas;
                    }

                    if($("#cotizacion_save").data("cot_action")){
                        if($("#cotizacion_save").data("cot_action") == "UPDATE" || $("[name*=cotizacion_cod]").text() != ""){
                            data_ajax["cotizacion"] = ($("#cotizacion_save").data("codcot")) ? $("#cotizacion_save").data("codcot") : null ;
                        }
                    }
					
					if ($("#type_client").data("impuestos_client")) {
						data_ajax["impuestos_client"] = $("#type_client").data("impuestos_client");
					}
					
					data_ajax["ptv_lista_precio"] = '<?php echo $caja_lista_precio; ?>';
					

                    var datajax = JSON.stringify(data_ajax);

                    var tot_pagado = number_unfor($("#pago_total").text());
                    var tot_pagar = number_unfor($("#aPagar").text());

                    vlrx = 0; 
                    $("#detalles tbody tr").each(
                        function(){
                            if(($(this).data('promo') == 3 || $(this).data('promo') == 6) && $(this).data("grts") == 1){
                                vlrx += 1;
                            }
                        
                    });


                    if((parseInt(tot_pagar,10) > parseInt(tot_pagado,10)) || ((parseInt(tot_pagar,10) == 0) && vlrx == 0)){
                        var message = $('<div class="alert alert-danger" id="modal_message" role="alert">LO SENTIMOS! <strong>NO PUEDE GENERARSE</strong> LA FACTURA, EL MONTO A PAGAR NO CORRESPONDE CON EL TOTAL A PAGAR</div>');
                        $("#modal_info .modal-content").append(message);
                        $("#modal_info").modal("show");
                        setTimeout(function(){
                            $("#modal_info .modal-content").empty();
                            $("#modal_info").modal('hide');
                        },4000);
                    }else{
                        $("#pagar").prop("disabled",true);

var alert_generando = Swal.fire({html: '<h2><i class="fa fa-spinner fa-ticket fa-2x" aria-hidden="true"></i></h2><h3><i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span class="loading_text"> Generando factura ...</span></h3>',showConfirmButton: false });

                        var cli_resolu='';
                        if($("#btn_add_obs").data("resolu") != ''){
                            cli_resolu = $("#btn_add_obs").data("resolu");
                        }
                        
                        var nfel='';
                        var nfel2='';
                        var ctgf='';
                        if($("#btn_add_obs").data("nfel") != ''){
                            nfel = $("#btn_add_obs").data("nfel");
                        }

                        var opctg = $("input:radio[name*=tipo_ctg]:checked").val();
                        if($("#btn_add_obs").data("nctg") != '' &&  opctg == 'FG'){
                            nfel = $("#btn_add_obs").data("nctg");
                            ctgf = $("#fech_ctg").val();
                            cli_resolu = $("#auto_ctg").data("rsl");
                            $("#btn_add_obs").data("RFE",1);
                        }

                        if($("#btn_add_obs").data("nctg") != '' &&  opctg == 'FC'){
                            nfel2 = $("#btn_add_obs").data("nctg"); 
                            $("#btn_add_obs").data("RFE",1);
                        }

                        var obbb='';
                        if($("#btn_add_obs").data("obb") != ''){
                            obbb = $("#btn_add_obs").data("obb");
                        }

                        var cli_mode='';
                        if($("#btn_add_obs").data("climod") != ''){
                            cli_mode = $("#btn_add_obs").data("climod");
                        }

                        var cli_sub='';
                        if($("#btn_add_obs").data("subg") != ''){
                            cli_sub = $("#btn_add_obs").data("subg");
                        } 
                        
                        var few = '';
                        <?php if(in_array('J',$funciones)){echo 'few = $("#fecha_fact").val();';}?>
                        var urll = "<?php echo $codf; ?>";

                        
						
                        var urlf = '../blank_service_POS1/index.php';

                        $.ajax({
							type: 'POST',
							dataType: 'json',
							url: urlf,
							data:{funcion:"pagar",data:datajax,obss:obbb,cli_modelo:cli_mode,resu:cli_resolu,fec:few,numfel:nfel,ctgfec:ctgf,ncc:nfel2,subgasto:cli_sub},
							success: function(res){
								$("#loading").addClass("disable");
								$("#modalPagar").modal("hide");

								if(res.data.inserted){
									var cod_fact = res.data.codigo;
									refrescar_pagos();
									<?php 
										if(in_array('Z',$funciones)){
											echo "$.confirm({
											title : 'Factura creada',
											content : 'Se ha generado la factura, y está pendiente por descargar los seriales, en la barra inferior de la pantalla encontrará un icono como este '+'<i class=\"fa fa-tags fa-2x control-info-icon\" aria-hidden=\"true\"></i> '+' que le notificará que tiene facturas pendientes para imprimir con seriales ¿desea imprimir el codigo de la factura?',
											useBootstrap: false, 
											boxWidth: '50%',
											type: 'blue',
											buttons: {  
												cerrar: {
													title: 'cancelar',
													action: function(){
														refrescar();
													}
												},
												aceptar: { 
													title : 'Aceptar',
													action : function(){ 
														$.ajax({
															dataType: 'json',
															type: 'POST',
															url: '../blank_service_POS/index.php',
															data: {funcion: \"printDocumentOne\", documento: cod_fact, tipo_doc : 'F', tipo_print : 'P' },
															success: function(datos){
																if(datos.data.generada != undefined){
																	if(datos.data.generada == 'ok'){
																		var html_into = $(datos.data.documento);
																		PrintElem(html_into);
																		/*setTimeout(function(){refrescar();}, 75);*/
																	}else{
																		$.alert({
																		 title : 'Error',
																		 content: 'Ocurrió un error al imprimir la factura',
																		 buttons : {
																			ok : {
																				action : function(){
																					refrescar();
																				}
																			}
																		 }
																		});
																	}
																}else{
																	$.alert({
																		 title : 'Error',
																		 content: 'Ocurrió un error al imprimir la factura',
																		 buttons : {
																			ok : {
																				action : function(){
																					refrescar();
																				}
																			}
																		 }
																	});
																}
															},
															error: function(err){
																$.alert({
																	title : 'Error',
																	content: 'Ocurrió un error al imprimir la factura',
																	buttons : {
																		ok : {
																			action : function(){
																				refrescar();
																			}
																		}
																	}
																});
															}
														});
													}
												}
											}
											});";
										}else{
											if(isset($printer)){
												if($printer == 2){
													echo 'if (!res?.data?.ocultar_impresion) {';
													echo 'printFact(res.data.id_fact);';
													echo 'refrescar();';
													echo '} else { refrescar(); }';
												}
												if($printer == 3){
													echo 'if (!res?.data?.ocultar_impresion) {';
													echo 'var html_obj = $(""+res.data.factura+"");';
													echo 'PrintElem(html_obj);';
													echo '} else { refrescar(); }';
												}
												if($printer == 1){
													echo 'if (!res?.data?.ocultar_impresion) {';
													echo 'var html_obj = $(""+res.data.factura+"");';
													echo 'PrintElem(html_obj);';
													echo '} else { refrescar(); }';
												}
											}   
										}
									?>
								}else{
									if(res.data.mensaje != ''){ 
										 Swal.fire("Información",res.data.mensaje).then(result => {

											 if (res?.data?.uuidx_duplicado) {
												 $.when(
													$.ajax({
														type: 'POST',
														dataType: 'json',
														async: false,
														url: '../blank_service_POS/index.php',
														data: {funcion: "PrintUltima", codfact: res?.data?.factura_id  }
													})
												).then(function(data, status, objRes){
													if(objRes.statusText == "OK" || objRes.statusText == "success"){
														if((data.data.cots != null) && (data.data.cots.length > 0)){
															var lista_cots = data.data.cots;
															lista_cots.forEach(function(obj_cot){
																var factu = obj_cot.factura;
																<?php 
																	if(isset($printer)){
																		if($printer == 2){
																			echo 'printFact(obj_cot.id_fact);';
																			echo 'refrescar();';
																		}
																		if($printer == 1){
																			echo 'var html_obj = $(""+factu+"");';
																			echo 'PrintElem(html_obj);';
																		}
																		if($printer == 3){
																			echo 'var html_obj = $(""+factu+"");';
																			echo 'PrintElem(html_obj);';
																		}
																	}
																?>
															});
														}
													}
												});
											}

										 });
									}else{
										alert("Ocurrió un error al ingresar la factura");
										refrescar();
									}
								}
							},
							error: function( jqXHR, textStatus, errorThrown ) {
								if (jqXHR.status === 0) {
									Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
								} else if (jqXHR.status == 404) {
									Swal.fire({title:"Error!",content:"Pagina no encontrada"});
								} else if (jqXHR.status == 500) {
									Swal.fire("Error!","Error interno del servidor");
								} else if (textStatus === 'timeout') {
									Swal.fire("Error!","Error tiempo de espera");
								} else if (textStatus === 'abort') {
									Swal.fire("Error!","Error peticion abortada.");
								} else {
									Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
								}

								$("#pagar").prop("disabled", false);
							}
						});

                        clearLocalStorage();
                    }   
                }
            }},1000);   
            return false;
        });




        var formCod = document.querySelector("#upcot");
        formCod.onsubmit = function(){

            var codigo = $("#upcot").val();
            codigo = codigo.trim();
            $.when(
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {
						funcion: "getDocumento", 
						codcot: codigo, 
						tipo_docu : "C",
						tip_ven: $('#form_tipo_venta [name*="tipo_venta"]').val(), 
					}
                })
            ).then(function(data, status, objRes){
                if(objRes.statusText == "OK" || objRes.statusText == "success"){

                    if((data.data.cots != null) && (data.data.cots.length > 0)){
                        var lista_cots = data.data.cots;
                        var tipo_doc = data.data.tipo_doc;
                        lista_cots.forEach(function(obj_cot){

                            obj_cot.cod = (obj_cot.cod != '') ? obj_cot.cod : 'Sin Cod' ;
                            obj_cot.fecha = (obj_cot.fecha != '') ? obj_cot.fecha : 'Ninguno' ;

                            if(obj_cot.vencida == false){

                                $("#btn_add_obs").data("remi","");
								
                                var tipo_documento = $(this).data("tipo_doc");
                                
                                if($("[name*=cotizacion_cod]").length > 0){

                                    clearLocalStorage();

                                    $("#btn_cotizar").addClass("disable");
                                    $("#btn_actualizar_cot").removeClass("disable");
                                    $("#btn_remisionar").removeClass("disable");
                                    $("#btn_actualizar_rem").addClass("disable");
                                    $("#form_articulos").removeClass("disable");
                                    $("[name*=cotizacion_cod]").text("COT: "+obj_cot.cod);

                                    $("#cotizacion_save").data("codcot",obj_cot.cod);
                                    $("#cotizacion_save").data("changed",false);
                                    $("#cotizacion_save").data("cot_action","UPDATE");
                                    $("#btn_print").prop("disabled",false);

                                    $("#btnModalPagar").prop("disabled", false);
                                    
                                    obtenerUsuarioVendedor();
                                }
                                var strcod = " " + obj_cot.cod;  
                                if(strcod.search("RSV") > 0){
                                    var reservaresol = <?php echo $cuentares ?>;
                                    if(reservaresol != 0){
                                        $("#btn_add_obs").data("climod",reservaresol);
                                        $("#btn_add_obs").data("pormod",0);
                                        $("#btn_add_obs").data("ivamod",2);
                                    }
                                }
								$("#btn_add_obs").data("cot","cot");
								
                                generar_cot(obj_cot);
                            }
                        });
                    }
                }else{
                    $message = $('<div class="alert alert-danger" role="alert"> Ocurrió un error al acceder a la informaión </div>');
                    $("#modalCotizacion #codigo-message").empty();
                    $("#modalCotizacion #codigo-message").append($message); 
                }
                $("#upcot").val('');
            });
            return false;
        };

        var formCod = document.querySelector("#form-codigo");
        formCod.onsubmit = function(){
            $("#loading_codigo").removeClass("disable");

            var codigo = $("#form-codigo #codcot").val();
            var tipo_docs = $("#form-codigo input:radio[name*=tipo_docum]:checked").val();
            codigo = codigo.trim();
            $.when(
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {
							funcion: "getDocumento", 
							codcot: $("#form-codigo #codcot").val(), 
							tipo_docu : tipo_docs.toString(),
							tip_ven: $('#form_tipo_venta [name*="tipo_venta"]').val(), 
						}
                    })
                ).then(function(data, status, objRes){
                    if(objRes.statusText == "OK" || objRes.statusText == "success"){

                        if((data.data.cots != null) && (data.data.cots.length > 0)){
                            var lista_cots = data.data.cots;
                            var tipo_doc = data.data.tipo_doc;
                            $("ul.list-cot").empty();
                            lista_cots.forEach(function(obj_cot){

                                obj_cot.cod = (obj_cot.cod != '') ? obj_cot.cod : 'Sin Cod' ;
                                obj_cot.fecha = (obj_cot.fecha != '') ? obj_cot.fecha : 'Ninguno' ;
                                var class_vence = "";
                                if(obj_cot.vencida == true){
                                    class_vence = "vencida";
                                }else{
                                    class_vence = "vigente";
                                }

                                $cot_gui = $('<li class="list-cot-item"><h4 class="cot-item-cod '+class_vence+'"  style="padding: 0.2em;">'+obj_cot.cod+'</h4><div class="cot-item-details"><h5 name="cot-fecha">'+obj_cot.fecha+'</h5><h6 name="cot-state">'+obj_cot.estado+'</h6></div></li>').data("tipo_doc",tipo_doc);
                                $cot_gui.data("factura",obj_cot.factura);

                                if(obj_cot.vencida == false){
                                    $cot_gui.on("click", function(tipo){

                                        $("#btn_add_obs").data("remi","");
										
                                        var tipo_documento = $(this).data("tipo_doc");
                                        if(tipo_documento == "C"){

                                            if($("[name*=cotizacion_cod]").length > 0){

                                                clearLocalStorage();

                                                $("#btn_cotizar").addClass("disable");
                                                $("#btn_actualizar_cot").removeClass("disable");
                                                $("#btn_remisionar").removeClass("disable");
                                                $("#btn_actualizar_rem").addClass("disable");
                                                $("#form_articulos").removeClass("disable");
                                                $("[name*=cotizacion_cod]").text("COT: "+obj_cot.cod);

                                                $("#cotizacion_save").data("codcot",obj_cot.cod);
                                                $("#cotizacion_save").data("changed",false);
                                                $("#cotizacion_save").data("cot_action","UPDATE");
                                                $("#btn_print").prop("disabled",false);

                                                $("#btnModalPagar").prop("disabled", false);
                                                
                                                obtenerUsuarioVendedor();
                                            }
                                            var strcod = " " + obj_cot.cod;  
                                            if(strcod.search("RSV") > 0){
                                                var reservaresol = <?php echo $cuentares ?>;
                                                if(reservaresol != 0){
                                                    $("#btn_add_obs").data("climod",reservaresol);
                                                    $("#btn_add_obs").data("pormod",0);
                                                    $("#btn_add_obs").data("ivamod",2);
                                                }
                                            }
											
											$("#btn_add_obs").data("cot","cot");
											
                                            generar_cot(obj_cot);
											
                                            $("ul.list-cot").empty();
                                            $("#modalCotizacion").modal("hide");

                                        }else{
                                            var factu = $(this).data("factura");
                                            <?php 
                                            if(isset($printer)){
                                                    if($printer == 2){
                                                        echo 'printFact(obj_cot.id_fact);';
                                                    }
                                                    if($printer == 3){
                                                        echo 'var html_obj = $(""+factu+"");';
                                                        echo 'PrintElem2(html_obj);';
                                                    }
                                                    if($printer == 1){
                                                        echo 'var html_obj = $(""+factu+"");';
                                                        echo 'PrintElem2(html_obj);';
                                                    }
                                                }
                                            ?>
                                        }

                                    });
                                }

                                $("#loading_codigo").addClass("disable");
                                $("ul.list-cot").append($cot_gui);
                            });

                        }else{
                            $("ul.list-cot").empty();
                            $("ul.list-cot").append($("<h5>No se encontraron resultados</h5>"));
                        }
                    }else{
                        $message = $('<div class="alert alert-danger" role="alert"> Ocurrió un error al acceder a la informaión </div>');
                        $("#modalCotizacion #codigo-message").empty();
                        $("#modalCotizacion #codigo-message").append($message); 
                    }
                    $("#form-codigo #codcot").val('');
                });
            return false;
        };

        $('#modalCotizacion').on('hide.bs.modal', function (){
            $("ul.list-cot").empty();
        });

        $("#btn_limpiar_cot").on("click", function(){
            $("ul.list-cot").empty();
        });

        $("#btn_refresh").on("click", refrescar);

        $("#btn_print").on("click", function(){
             $("#modalImp").modal('show');
        });

        $(document).on("click",".check_nota",function(){
            var li_nota = $(this).parent().parent().parent();
            li_nota.find(".fa-check-circle").toggleClass("text-success");
        });


        function impremi(){
            var codremi = $("#cotizacion_save").data("codrem");
            htmcod='completa';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "printCotizacion_remi" , codcot: codremi, htm:htmcod, tpv : 5},
                success: function(res){
                    if(res.data){
                        var html_obj = $(""+res.data.tiquete+"");
                        <?php 
                            if(isset($printer)){
                                if($printer == 2){
                                    echo 'printRem(res.data.id_cot);';
                                }else{
                                    echo 'var html_obj = $(""+res.data.tiquete+"");';
                                    echo 'PrintElem2(html_obj);';
                                }
                            }
                        ?>
                        setTimeout(function(){refrescar();}, 75);
                    }else{
                        alert("Ocurrió un error al ingresar la remision");
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        }; 


        $("#imp_cot").on("click", function(){
            if($('input[name*="tipo_print_cot"]:checked').length > 0){
                if($("#cotizacion_save").data("codcot") != null){
                    if($("#cotizacion_save").data("codcot") != null){
                        var codcoti = $("#cotizacion_save").data("codcot");
                        var tipo = $('[name*="tipo_print_cot"]:checked').val();
						
						var cotizacionSizePDF = $('[name*="tipo_print_cot"]:checked').data("sizepdf");
						
                        var tip_v = $('#form_tipo_venta [name*="tipo_venta"]').val();
                        if(tipo == 'P'){
                            JsBarcode("#barcode", codcoti, {width: 2,height: 50,format: "CODE128",displayValue: true,textAlign:"center",fontSize: 18,lineColor:"#000",fontOptions: "bold"});
                            $("#mastercode g text").addClass("codd");
                            htmcod= $("#mastercode").html();
                        }else{
                            htmcod='completa';
                        }
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../blank_service_POS/index.php',
                            data: {funcion: "printCotizacion", codcot: codcoti, tipo_imp: tipo, htm:htmcod, tventa:tip_v},
                            success: function(res){
                                if(res.data){
                                    var html_obj = $(""+res.data.tiquete+"");
                                    $("#modalImp").modal("hide");
                                    if(tipo == 'P'){
                                        PrintElem(html_obj);
                                    }else{
                                        <?php 
                                            if(isset($printer)){
                                                if($printer == 2){
                                                    echo 'printCot(res.data.id_cot, cotizacionSizePDF);';
													echo 'setTimeout(function(){refrescar();}, 75)';
                                                }
                                                if($printer == 1){
                                                    echo 'var html_obj = $(""+res.data.tiquete+"");';
                                                    echo 'PrintElem3(html_obj, true);';
                                                }
                                                if($printer == 3){
                                                    echo 'var html_obj = $(""+res.data.tiquete+"");';
                                                    echo 'PrintElem3(html_obj, true);';
                                                }
                                            }
                                        ?>
                                    }
                                }else{
                                    alert("Ocurrió un error al ingresar la factura");
                                }
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                if (jqXHR.status === 0) {
                                    Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                } else if (jqXHR.status == 404) {
                                    Swal.fire("Error!","Pagina no encontrada");
                                } else if (jqXHR.status == 500) {
                                    Swal.fire("Error!","Error interno del servidor");
                                } else if (textStatus === 'timeout') {
                                    Swal.fire("Error!","Error tiempo de espera.");
                                } else if (textStatus === 'abort') {
                                    Swal.fire("Error!","Error peticion abortada.");
                                } else {
                                    Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                }   
                            }
                        });
                    }
                }else{
                    alert("ERROR: ¡NO SE HA ENCONTRADO ALGUN DOCUMENTO PARA IMPRIMIR!");
                }
            }else{
                alert("¡ERROR! NO HA SELECCIONADO UN TIPO DE IMPRESIÓN");
            }

        }); 

        

        function refrescar(){
            clearLocalStorage();
            location.reload();
        }

        function refrescar2(){
            clearLocalStorage();

            $("#table-summary").data("fecha_ven", '');
            $("[name*=cotizacion_cod]").data("codcot",'');
            $("#btn_add_obs").data("obb",'');
            $("#detalles tbody").empty();
            summary();

            var seccion = $("#form_articulos");
            if(seccion.hasClass("disable")){
                seccion.removeClass("disable");
            }

            $("#btn_add_obs").data("remi","");
			
            $("#btn_cotizar").removeClass("disable");
            $("#btn_actualizar_cot").addClass("disable");
            $("#btn_remisionar").removeClass("disable");
            $("#btn_actualizar_rem").addClass("disable");
        }


        $('#modalCotizacion2').on('hide.bs.modal', function (){
            $("ul.list-cot").empty();
        });

        $('#modalCotizacion2').on('shown.bs.modal', function (){
            $(".edit_doc").eq(0).click();
        });


        function get_remisiones_client(){

            $("#fac_pro").removeClass("disable");
            if ( $.fn.DataTable.isDataTable('#documents2') ) {
              $('#documents2').DataTable().destroy();
            }

            $('#documents2 tbody').empty();
            var dt_documentos2 = $("#documents2").DataTable({
                "dom": "<'cont_filter'<f><l>>"+"t"+"p",
                "serverSide" : true,
                "processing" : true,
                "language": {
                    "paginate": {
                        "next":       "Sig.",
                        "previous":   "Ant."
                    },
                    url:"//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
                },
                "ajax": {
                    "type": "POST",
                    "url": "../blank_service_POS/index.php",
                    "data": {
						funcion: "getDocsRemision", 
						id_cliente: $("#type_client").data("id_client"), 
						suc: 0,
						rem_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
					}
                },
                info: true,
                columns: [
                    {
                        "className": 'order',
                        "orderable": false,
                        "data":      'id_t',
                        "defaultContent": ''
                    },
                    { data: 'fecha_creacion' },
                    { data: 'codigo' },
                    { data: 'usuario' },
                    { data: 'sede'},
                    { data: 'valor', "searchable" : false },
                    { className : "col_edit", ordenable : false, data : null, defaultContent: '<button type="button" class="btn btn-dark btn_edit_col "><i class="fa fa-search" aria-hidden="true"></i></button>' }
                ],
                scrollY:        '52vh',
                scrollCollapse: true
            });     

            $("#documents2 tbody").on("click", "button.btn_edit_col", function(){
                var tr = $(this).parent().closest('tr');
                var row = dt_documentos2.row(tr);
                var d = row.data();

                var cod_cot = d.codigo;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {
						funcion: "getDocumento", 
						codcot: cod_cot, 
						tipo_docu : 'R',
						proj: 0,
						tip_ven: $('#form_tipo_venta [name*="tipo_venta"]').val(), 
					},
                    success: function(res){
                        if(res.data.cots != undefined){

                            $("#form_articulos").addClass("disable");
							
							
							$("#section_entrega_parcial").addClass("disable");
                            $("#section_entrega_parcial").data("tiene_remi", true);
							
                            $("[name*=cotizacion_cod]").data("codcot",'');
                            $("#btn_add_obs").data("obb",'');
                            $("#artmodal").addClass("disable");
                            $("[name*=cotizacion_cod]").text("");
                            $("#btn_add_obs").data("remi","rem");
                            
                            $("#modalCotizacion2").modal('hide');
                            var coti = res.data.cots[0];
                            generar_cot(coti);
                            clearLocalStorage();

                            $("#cotizacion_save").data("codrem",cod_cot);
                            $("#cotizacion_save").data("changed",false);
                            $("#cotizacion_save").data("rem_action","UPDATE");

                            $("#btn_remisionar").addClass("disable");
                            $("#btn_actualizar_rem").removeClass("disable");
                            $("[name*=cotizacion_cod]").data("codcot",'');
                            $("#btn_cotizar").removeClass("disable");
                            $("#btn_actualizar_cot").addClass("disable");
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
            });
			
			
			$('#documents2 tbody').on('click', 'tr', function () {
				$(this).toggleClass('selected');
			});

			$('#mult_remisiones').click(function () {
				
				let proj = $("#documents2 tbody tr.selected").map(function(){
					  return  $(this).eq(0).children(0)[0].innerText;
			    }).get().join(",")

				$("#form_articulos").addClass("disable");
				
				$("#section_entrega_parcial").addClass("disable");
				$("#section_entrega_parcial").data("tiene_remi", true);
				
				var cliente = $("#type_client").data("id_client");

				clearLocalStorage();
				$("[name*=cotizacion_cod]").data("codcot",'');
				$("#btn_add_obs").data("obb",'');
				$("#btn_cotizar").removeClass("disable");
				$("#btn_actualizar_cot").addClass("disable");
				$("#btn_remisionar").removeClass("disable");
				$("#btn_actualizar_rem").addClass("disable");
				$("#btn_add_obs").data("remi","");
				
				$("#artmodal").addClass("disable");
				$("[name*=cotizacion_cod]").text("");

				$.ajax({
					type: 'POST',
					dataType: 'json',
					url: '../blank_service_POS/index.php',
					data: {
						funcion: "getDocumento_remi",
						cli: cliente, 
						proj: 0, 
						idts: proj,
						rem_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
					},
					asyn: false,
					success: function(res){
						if(res.data.items.length > 0){
							$("#btn_add_obs").data("remi","rem");
							
							$("#modalCotizacionG").modal('hide');
							$("#modalCotizacion").modal('hide');
							$("#modalCotizacion2").modal('hide');
							$("#detalles tbody").empty();
							$("#btn_add_obs").data("obb",res.data.obs);
							generar_detalle_rem(res.data.items);
							$("#btn_remisionar").addClass("disable");
							$("#btn_actualizar_rem").addClass("disable");
						}
					},
					error: function( jqXHR, textStatus, errorThrown ) {
						if (jqXHR.status === 0) {
							Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
						} else if (jqXHR.status == 404) {
							Swal.fire("Error!","Pagina no encontrada");
						} else if (jqXHR.status == 500) {
							Swal.fire("Error!","Error interno del servidor");
						} else if (textStatus === 'timeout') {
							Swal.fire("Error!","Error tiempo de espera.");
						} else if (textStatus === 'abort') {
							Swal.fire("Error!","Error peticion abortada.");
						} else {
							Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
						}   
					}
				});
			});
        }

        function generar_cot(objCot){
            var mav_dc = <?php if(in_array("I", $funciones)){echo '1';}else{echo '0';}?>;
            if(mav_dc){
                $("#btn_cliente_det").prop("disabled",false);
                $("#btn_cliente_det").addClass("animated bounce");
            }
            
            if(objCot.rft != 0){$("#block-rete-fuente").removeClass("hide");}
            if(objCot.riv != 0){$("#block-rete-iva").removeClass("hide");}
            if(objCot.ric != 0){$("#block-rete-ica").removeClass("hide");}
			
			$("#btn_add_obs").data("surica",objCot.scrsal);
            
            $("#btn_cliente_det").data("id_cliente",objCot.cedula);
            
            $("#camcli").prop("disabled",false);
            $("#btn_add_obs").data("obb",objCot.obbs);
            $("#name_client").text(objCot.cedula);

            $("#type_client").text(objCot.cliente_tipo);

            $("#type_client").data("type",objCot.cliente_id_tipo);
            $("#type_client").data("id_client",objCot.cliente_id);
            
            $("#cedula").val(objCot.cliente);
            $("#cedula").prop("readonly",true);
            
            
            $("#up-detalle-cliente").removeClass("hide");
            
            
            $('#detalles tbody').empty();
            
            if(objCot.formu==1){
                $("#form_articulos").addClass("disable");
                $("#artmodal").addClass("disable");
                $("#btn_add_obs").data("hotel","HT");
            }
			
			$("#btn_add_obs").data("uuidx",objCot.uuidx);

            var tot_sub = parseFloat(objCot.tot_sub);
            var tot_iva = parseFloat(objCot.tot_iva);
            var tot_desc = parseFloat(objCot.tot_desc);
            var tot_cant = parseFloat(objCot.cant);
            var tot_retef = parseFloat(objCot.rete_f);
            var tot_rete_iv = parseFloat(objCot.rete_iva);
            var tot_rete_ic = parseFloat(objCot.rete_ica);
            var tot = parseFloat(objCot.tot);

            $('#table-summary [name="tot_sub"]').text(number_for1((tot_sub)));
            $('#table-summary [name="tot_iva"]').text(number_for1((tot_iva)));
            $('#table-summary [name="tot_desc"]').text(number_for1(tot_desc));
            $('#table-summary [name="tot_cant"]').text(number_for2(tot_cant));
            $('#table-summary [name="tot_retef"]').text(number_for1(tot_retef));
            $('#table-summary [name="tot_reteiv"]').text(number_for1(tot_rete_iv));
            $('#table-summary [name="tot_reteic"]').text(number_for1(tot_rete_ic));
            $('#table-summary [name="tot"]').text(number_for1(Math.round(tot)));
            
            
            $('#up-subtotal').text(number_for1((tot_sub)));
            $('#up-descuento').text(number_for1(tot_desc));
            $('#up-iva-mas').text(number_for1((tot_iva)));
            $('#up-rete-fuente').text(number_for1(tot_retef));
            $('#up-rete-iva').text(number_for1(tot_rete_iv));
            $('#up-rete-ica').text(number_for1(tot_rete_ic));
            $('#up-cant-total').text(number_for2(tot_cant));
            $('#up-valor-total').text(number_for1(Math.round(tot)));
            

            $("#table-summary").data("fecha_ven", objCot.fecha_ven);
            $("[name*=cotizacion_cod]").data("codcot",objCot.cod);
            $("#detalles tbody").empty();
            generar_detalle(objCot.items);

        }

        function generar_detalle(items){
            items.forEach(function(item){

                var edl = 0;
                var edl2 = '';
                var opc_pla = "<select class='form-control edit' name='unids'>";
                item.unids.forEach(function(W){
					
                    opc_pla = opc_pla + "<option data-vlr='"+W[2]+"' data-nom='"+W[3]+"' data-undid='"+W[4]+"' data-dscto='"+W[5]+"' value='"+W[1]+"'>"+W[0]+"</option>";
                    edl = W[1];
                    edl2 = W[3];
                });

                var iva_pp = parseFloat((item.vlrIva/100)); 
                var iva_por_rr = parseFloat(iva_pp+1);
                var subtot = ((item.precio_v*item.cant)-(item.dscto*item.cant)); 

                var ivvaa = parseFloat(item.otro);
                var ivvaa2 = parseFloat(item.otro2);
                if(item.bolsa == 1){
                    var impcom = (item.cant*ivvaa);
                    var impcom2 = 0;
                }else{
                    ipo_desc = item.base;
                    var impcom = (parseFloat(item.otro) < 1) ? ((subtot/ipo_desc)*(ivvaa)) : (item.cant*ivvaa);
                    var impcom2 = (parseFloat(item.otro2) < 1) ? ((subtot/ipo_desc)*(ivvaa2)) : (item.cant*ivvaa2);
                }
                var iva_pes = parseFloat((subtot/item.base)*iva_pp);
                var ediiit = (item.editt != 1) ? ' readonly ' : '';
                var ediiit2 = (item.remov == 1) ? ' readonly ' : '';
				
                var lineaTotal = item.tot + impcom2 + impcom;
                
                var sololect2 = (item.remov == 1) ? " style='display:none' " : " ";
                var nover = (item.opc == 0) ? " style='display:none' " : " ";
                var sololect3 = (item.promo != 6) ? " style='display:none' " : " ";

                var fila = $(
					"<tr data-art='"+item.id_art+"' data-idac='"+item.id_ac+"' class='tr_detalle'>"+
						"<td name='ref'>"+item.ref+"</td>"+
						"<td class='obsopc' name='nombre'>"+item.nombre+"</td>"+
						"<td name='unidad'>"+opc_pla+"</td>"+
						"<td name='iva2'>"+Math.round(item.vlrIva)+"%</td>"+
						"<td>"+
							"<input name='vlr_venta' data-id='"+item.id_art+"' type='text' value='"+item.precio_v.toFixed(2)+"' maxlength='15' min='0' class='form-control edit' disabled/>"+
						"</td>"+
						"<td class='showexi'>"+
							"<abbr title='Existencias'>"+item.cant_inv.toString()+"</abbr>"+
						"</td>"+
						"<td>"+
							"<input name='cant' data-id='"+item.id_art+"' type='text' value='"+item.cant+"' maxlength='15' min='0' class='form-control edit cant' "+ediiit+"  <?php if(!(in_array("H", $funciones))){echo 'readonly';}?> onclick='this.select()'/>"+
						"</td>"+
						"<td>"+
							"<button type='button' class='btn btn-default btn-colors' disabled>"+
								"<i class='fas fa-ellipsis-v' style='font-size: 1em;'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<input type='text' name='dscto' data-id='"+item.id_art+"' value='"+item.dscto+"' maxlength='11' min='0' class='form-control edit dscto' "+ediiit2+" <?php if(!(in_array("M", $funciones))){echo 'readonly';}?> onclick='this.select()'/>"+
						"</td>"+
						"<td name='iva' style='display:none'>"+iva_pes+"</td>"+
						"<td name='impoo' style='display:none'>"+impcom+"</td>"+
						"<td name='impoo2' style='display:none'>"+impcom2+"</td>"+
					
						"<td name='total' style='display:none'>"+number_for1(parseFloat(item.tot))+"</td>"+
						"<td name='vlr_total_new'>"+number_for1(parseFloat(lineaTotal))+"</td>" +
					
						"<td name='vlr_iva' style='display:none'>"+item.vlrIva+"</td>"+
						"<td>"+
							"<button type='button' "+sololect3+" class='btn btn-default row_refresh2' data-id='"+item.id_art+"'>"+
								"<i class='fas fa-check' aria-hidden='true'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<button type='button' <?php if(!(in_array("B", $funciones))){echo $basc;}?> class='btn btn-default row_refresh' data-id='"+item.id_art+"'>"+
								"<i class='fa fa-upload' aria-hidden='true'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<button type='button' "+sololect2+" class='btn btn-default <?php echo $delp;?>' data-id='"+item.id_art+"'>"+
								"<i class='fas fa-window-close' aria-hidden='true'></i>"+
							"</button>"+
						"</td>"+
						"<td>"+
							"<button type='button' "+nover+" class='btn btn-default ellipsis' style='border-radius: 0px !important;'>"+
								"<i class='fas fa-ellipsis-v' style='font-size: 1.5em;'></i>"+
							"</button>"+
						"</td>"+
					"</tr>"
				);


                fila.data("eqvlcia",edl);
				fila.data("idund",item.art_unidad);
                fila.data("nomeqvl",edl2);
                fila.data("lotee",'0');
                fila.data("extra",item.extra);
                fila.data("existe_inv",item.existe_inv);
                fila.data("servv",item.servicio);
                fila.data("bolsa",item.bolsa);
                fila.data("otro",item.otro);
                fila.data("otro2",item.otro2);
                fila.data("grupo",item.grupo);              
                fila.data("base",item.base);
                fila.data("viva",item.vlrIva);              
                fila.data("vlrvt",item.precio_v);
                fila.data("dayiva",item.dayiva);
                fila.data("vlr_vta",item.vlr_vta);
                fila.data("cntpx",item.cntpx);
                fila.data("dacolors",item.opcol);
                var verc = (item.opcol != '0') ? 1 : 0;
                fila.data("atrib",verc);
                fila.data("colcant",item.excol);
				fila.data("stock",item.stock);

                fila.data("grts",0);
                fila.data("promo",0);
                if(item.promo == 6){ fila.data("promo",item.promo); }
                if(item.promo == 2 && item.promo == 3){

                    fila.data("grts",1);

                    var iva_por = parseFloat((item.vlrIva/100)); 
                    var iva_por_real = parseFloat(item.base); 
                    var subtotal = ((item.precio_v*item.cant)-(item.dscto*item.cant));                      
                    var ivva = parseFloat(item.otro);
                    var ivva2 = parseFloat(item.otro2);
                    var impcon = (ivva < 1) ? ((subtotal/iva_por_real)*(ivva)) : (cant*ivva);
                    var impcon2 = (ivva2 < 1) ? ((subtotal/iva_por_real)*(ivva2)) : (cant*ivva2);
                    var iva_pesos = parseFloat((subtotal/iva_por_real)*iva_por);

                    fila.find('[name="iva"]').text(iva_pesos);
                    fila.find('[name="impoo"]').text(impcon);
                    fila.find('[name="impoo2"]').text(impcon2);
                    fila.data("promo",item.promo);
                    fila.data("prefin",subtotal);

                    fila.find('[name=vlr_venta]').prop("readonly", true);
                    fila.find('[name=dscto]').prop("readonly", true);
                    fila.find('[name=cant]').prop("readonly", true);
                }

                fila.data("excl",item.excl);
                $("#detalles tbody").append(fila);
                setTimeout(function(){
					
                    if($("#btn_add_obs").data("remi") == "rem" || $("#btn_add_obs").data("cot") == "cot"){
                        fila.eq(0).find('[name=cant]').change();
                    }               
                }, 300);
            });
            setTimeout(function(){
                summary();
            }, 1000);

        }

        function generar_cambio(msg, clase){
            if(($("#cotizacion_save").text() != null) || ($("#cotizacion_save").text() != null) ){
                $("#cotizacion_save").removeClass();
                $("#cotizacion_save").addClass(clase);
                $("#cotizacion_save").text(msg);
            }
        }

        var obj_changed = [];

        function agregar_cambiado(id,action){
            obj_changed[""+id+""] = {"idac": id , "act": action };
        }

        $(document).on("dblclick", ".obsopc", function(){
            var fila = $(this).parent(); 
            var v_camnom = <?php if(in_array("CN", $funciones)){echo '1';}else{echo '0';}?>;
            if(v_camnom){
                Swal.fire({
                    title: 'Cambiar Nombre',
                    input: 'text',
                    inputValue: '',
                    inputAttributes: {
                        maxlength: 299
                    },
                    inputPlaceholder: 'Nombre',
                    confirmButtonText: 'Cambiar',
                    showLoaderOnConfirm: true,
                    showCancelButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    inputValidator: (value) => {
                        if(value){
                          fila.find('[name="nombre"]').text(value);
                        }
                    }
                })
            }
        });

        $(document).on("change", ".edit", function(){
            $("#myModal_confirmacion").modal('show');
            $("#cotizacion_save").data("changed", true);
            var vlrvta = $('option:selected',this).data("vlr");
            var v_dp = <?php if(in_array("O", $funciones)){echo '1';}else{echo '0';}?>;
            
            if($(this).val() == "" && ($(this).attr("name")== "vlr_venta" || $(this).attr("name") == "cant")){
                $(this).val(0);
            }

            if($(this).val() == "" && $(this).attr("name") == "dscto"){
                $(this).val(0);
            }

            var fila = $(this).parent().parent(); 
            if($(this).attr("name") == "unids"){
				
				<?php if(in_array("B", $funciones)): ?>
				
                fila.find('[name="cant"]').val(parseFloat(0));
                fila.find('[name="cant"]').focus();
				<?php endif ?>
				
                fila.data("eqvlcia",$(this).val());
                fila.data("nomeqvl",$('option:selected',this).data("nom"));
                fila.data("idund",$('option:selected',this).data("undid"));
				fila.data("desct",$('option:selected',this).data("dscto"));
            }   
            
            <?php
            $vlsd = 'input[name="vlr_venta"]';
            if(!in_array('O',$funciones)){
                echo "var vlr_venta = parseInt(fila.find('$vlsd').val());";
            }else{
                echo "var vlr_venta = parseFloat((fila.find('$vlsd').val()));";
            }
            ?> ;   
			$('#table-summary [name="t_otrdsto2"]').text("$0.00");
            var dscto = (vlr_venta > 0) ? fila.find('input[name="dscto"]').val() : 0;
            var iva = parseFloat(fila.find('[name="vlr_iva"]').text());
            var cant = parseFloat(fila.find('input[name="cant"]').val());
            var eqv = fila.data("eqvlcia");
			var basecosto = parseFloat(fila.data("base")-1);
            var costo_iva = (parseFloat(fila.data("costo"))+(parseFloat(fila.data("costo"))*parseFloat(basecosto)));
            var desc_costo = parseFloat(fila.data("desct"));
            var cant_ant = parseFloat(fila.data("cant_inv")/eqv);
            var v_e = <?php if(in_array("K", $funciones)){echo '1';}else{echo '0';}?>;
            var v_e2 = <?php if(in_array("KL", $funciones)){echo '1';}else{echo '0';}?>;
            var v_d = <?php if(in_array("P", $funciones)){echo '1';}else{echo '0';}?>;
            var v_d2 = <?php if(in_array("PZ", $funciones)){echo '1';}else{echo '0';}?>;
            var v_d3 = <?php if(in_array("T", $funciones)){echo '1';}else{echo '0';}?>;
            var dimp =  (parseFloat(fila.data("otro") ) > 1) ? parseFloat(fila.data("otro" )) * eqv : 0;
                dimp += (parseFloat(fila.data("otro2")) > 1) ? parseFloat(fila.data("otro2")) * eqv : 0;

            costo_iva   = Math.round((costo_iva*eqv)+dimp);
            if($(this).attr("name") == "unids"){
				
				
				vlrvta = parseFloat(vlrvta);
				vlrvta   = parseFloat(vlrvta.toFixed(2));
				
                vlr_venta   = vlrvta;
                fila.data("vlrvt",vlrvta);
                fila.find('[name="vlr_venta"]').parent().next().text(Math.round(cant_ant));
                fila.find('input[name="vlr_venta"]').val(vlrvta);
                dscto = 0;
                fila.find('[name="dscto"]').val(0);
                fila.find('[name="dscto"]').data("dscto_und",0); 
            }
            
            if(dimp > 0 && (($(this).attr("name")=="vlr_venta") || $(this).attr("name") == "unids") && fila.data("bolsa") != 1){
				if((vlr_venta-dimp) < 0 || (desc_costo - dimp) < 0){
                    alert("EL valor de venta es menor al total de impuestos");
                    fila.data("vlrvt",costo_iva);
                    fila.find('[name="vlr_venta"]').val(costo_iva);
                    fila.find('input[name="vlr_venta"]').focus();
                    fila.find('input[name="vlr_venta"]').select();
                    vlr_venta = costo_iva;
                    dscto = 0;
                    fila.find('[name="dscto"]').val(0);
                    fila.find('[name="dscto"]').data("dscto_und",0);
                    validar(null);
                }
				
				if (v_d  || fila.data("promo_4_valorsugerido") == 1){ 
					vlr_venta -= dimp;
				}
                
                fila.find('input[name="vlr_venta"]').val(vlr_venta);
            }  

            cantx = 0; 
            $("#detalles tbody tr[data-art='"+$(this).data("id")+"']").find('[name=cant]').each(function(){
                    cantx += parseFloat($(this).val());      
            });

            if((fila.data("promo") == 2 || fila.data("promo") == 3 || fila.data("promo") == 6) && (dscto != 0 || fila.data("vlrvt")!=vlr_venta || (cantx > fila.data("cntpx") && fila.data("cntpx") != 0))){
                fila.find("button.btn.btn-default.row_refresh2").css("display", "none");
				$('#table-summary [name="t_otrdsto2"]').text("$0.00");
            }

            if((fila.data("promo") == 2 || fila.data("promo") == 3 || fila.data("promo") == 6) && dscto == 0 && fila.data("vlrvt")==vlr_venta && fila.data("cntpx") == 0){
                fila.find("button.btn.btn-default.row_refresh2").css("display", "inherit");
            }else if(cantx <= fila.data("cntpx") && fila.data("cntpx") != 0 && dscto == 0 && fila.data("vlrvt")==vlr_venta){
                fila.find("button.btn.btn-default.row_refresh2").css("display", "inherit");
				$('#table-summary [name="t_otrdsto2"]').text("$0.00");
            }
            
            
            if(($(this).attr("name") == "vlr_venta" || $(this).attr("name") == "unids") && fila.data("bolsa") != 1){
                if(fila.data("promo")!=4 && fila.data("promo")!=8 && desc_costo > (vlr_venta + dimp) && v_d == 1 && v_d2 == 0 && vlr_venta > 0){
					desc_costo = parseInt(desc_costo) + 1;
					alert("Sobrepasa el valor del descuento");
                    vlr_venta = desc_costo - dimp;
                    fila.find('[name="vlr_venta"]').val(vlr_venta);
					fila.find('input[name="vlr_venta"]').focus();
					fila.find('input[name="vlr_venta"]').select();
					dscto = 0;
					fila.find('[name="dscto"]').val(0);
					fila.find('[name="dscto"]').data("dscto_und",0);
					validar(null);
				}else if(fila.data("promo")!=4 && fila.data("promo")!=8 && costo_iva > (vlr_venta + dimp) && v_d3 == 0 && vlr_venta > 0 ){
                    costo_iva = parseInt(costo_iva) + 1;
                    alert("Sobrepasa el valor del costo");
                    vlr_venta = costo_iva - dimp;
                    fila.find('[name="vlr_venta"]').val(vlr_venta);
                    fila.find('input[name="vlr_venta"]').focus();
                    fila.find('input[name="vlr_venta"]').select();
                    dscto = 0;
                    fila.find('[name="dscto"]').val(0);
                    fila.find('[name="dscto"]').data("dscto_und",0);
                    validar(null);
                }else if(fila.data("promo")!=4 && fila.data("promo")!=8 && v_d != 1  && (vlr_venta + dimp) != fila.data("vlrvt") && $(this).attr("name") != "unids"){
                    vlr_venta = fila.data("vlrvt");
					
					if (v_d) {
						alert("Sobrepasa El Valor Permitido");
						vlr_venta -= dimp;
					}
					
                    fila.find('[name="vlr_venta"]').val(vlr_venta);
                    fila.find('input[name="vlr_venta"]').focus();
                    fila.find('input[name="vlr_venta"]').select();
                    dscto = 0;
                    fila.find('[name="dscto"]').val(0);
                    fila.find('[name="dscto"]').data("dscto_und",0);
                    validar(null);
                }else if(fila.data("promo")!=8 && (fila.data("vlrvt")!=vlr_venta || costo_iva > (vlr_venta + dimp))){
					if(costo_iva > (vlr_venta + dimp)){
						costo_iva = parseInt(costo_iva) + 1;
						vlr_venta = costo_iva - dimp;
						fila.find('[name="vlr_venta"]').val(vlr_venta);
					}else if(fila.data("vlrvt") != vlr_venta &&  v_d == 0 && fila.data("promo_4_valorsugerido") != 1){ 
						vlr_venta = fila.data("vlrvt");
						fila.find('[name="vlr_venta"]').val(vlr_venta);
					}
					
					dscto = 0;
					fila.find('[name="dscto"]').val(0);
					fila.find('[name="dscto"]').data("dscto_und",0);    
					validar(null);
				}else{
					validar(null);	
				}
            }

            if ($(this).attr("name") == "cant") {
				
				let r_item_cant = parseFloat(fila.find('[name="cant"]').val());
                let r_item_cant_exist = parseFloat(fila.data("cant_irem"));

                if ($("#btn_add_obs").data("remi") == "rem" && r_item_cant > r_item_cant_exist) {

                    alert("Cantidad mayor a la existente en la remisión");
					
                    fila.find('[name="cant"]').val(r_item_cant_exist); 
                    fila.find('input[name="cant"]').focus();
                    fila.find('input[name="cant"]').select();
                    cant = r_item_cant_exist; 
                    validar(null);

                }
				
				var vf_exi = parseFloat(fila.find('[name="vlr_venta"]').parent().next().text());
				
				if((vf_exi-cantx) <= fila.data("stock") && (fila.data("bolsa") != 1) && fila.data("stock") > 0){
					$("#detalles tbody tr[data-art='"+$(this).data("id")+"']").css("background","#ff9823");
				}else{
					$("#detalles tbody tr[data-art='"+$(this).data("id")+"']").css("background","#f9f9f9");	
				}
				
                if((cant > cant_ant) && (v_e==1) && (v_e2!=1) && (fila.data("bolsa") != 1) && (fila.data("servv")!= 3)){
                    alert("Cantidad Mayor A La Existente En El Sistema");
                    fila.find('[name="cant"]').val(cant_ant); 
                    fila.find('input[name="cant"]').focus();
                    fila.find('input[name="cant"]').select();
                    cant = cant_ant; 
                    validar(null);
					
                }else if(fila.data("atrib") > 0 && fila.data("colcant")>0){
					
                    if((cant > (fila.data("colcant")/eqv)) && (v_e==1) && (v_e2!=1) && (fila.data("bolsa") != 1) && (fila.data("servv")!= 3)){
                        alert("Cantidad Mayor A La Existente En El Sistema");
                        fila.find('[name="cant"]').val(0);
                        fila.find('input[name="cant"]').focus();
                        fila.find('input[name="cant"]').select();
                        cant = 0;
                        dscto = 0;
                        validar(null);
                        fila.find('[name="dscto"]').val(0);
                        fila.find('[name="dscto"]').data("dscto_und",0);
                    }else{
						validar(null);	
					}
                }else{
					validar(null);
				}
            }

            if($(this).attr("name") == "dscto" && vlr_venta > 0){
                var regg = /\D/;
                var tiene_letras = dscto.search(regg);
                

                if(tiene_letras == -1){
                    var Dvlr = Math.round(parseFloat(dscto));
                    dscto = 0;
                    var tipo = $("#type_client").data("type");
                    var id_art = $(this).data("id");
					var vlr_vimp = (vlr_venta + dimp);
                    $.ajax({
                        async: false,
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {funcion: "getDesc",id_art:id_art,tipo:tipo,cant_actual:cant,val_venta:vlr_vimp,val_desc:Dvlr, tip_ven: 5},
                        success: function(res){
                            validar(res);
                        },  
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                Swal.fire("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                Swal.fire("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                Swal.fire("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                Swal.fire("Error!","Error peticion abortada.");
                            } else {
                                Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                            }
                            fila.find('[name="dscto"]').val(0);
                            dscto = 0;
                            validar(null);
                        }
                    });
                }else{
                    if(tiene_letras == 0){
                        alert("Caracter NO válido al inicio del valor ingresado. Debe agregar un porcentaje como el siguiente ejemplo: 15p");
                        fila.find('[name="dscto"]').val(0);
                        fila.find('input[name="dscto"]').focus();
                        fila.find('input[name="dscto"]').select();
                        dscto = 0;
                        validar(null);
                    }else{
                        var regexp = /^\d{0,2}.?\d{0,2}p$/;
                        var dscto_temp = dscto;
                        var formato_okk = dscto_temp.search(regexp);
                        if(formato_okk == -1){
                            alert("FORMATO NO válido. Debe agregar un porcentaje como el siguiente ejemplo: 15p por favor");
                            fila.find('[name="dscto"]').val(0);
                            fila.find('input[name="dscto"]').focus();
                            fila.find('input[name="dscto"]').select();
                            dscto = 0;
                            validar(null);
                        }else{

                            var vlr_vimp = (vlr_venta + dimp);
							var porcen_val = dscto.split('p')[0];
                            var vlr_porce = Math.round((vlr_vimp) * (porcen_val / 100 ));
                            fila.find('[name="dscto"]').val(vlr_porce);
                            dscto = 0;
							
                            var tipo = $("#type_client").data("type");
                            var id_art = $(this).data("id");
                            $.ajax({
                                async: false,
                                type: 'POST',
                                dataType: 'json',
                                url: '../blank_service_POS/index.php',
                                data: {funcion: "getDesc", id_art:id_art, tipo:tipo, cant_actual:cant, val_venta:vlr_vimp, val_desc:vlr_porce, tip_ven: 5},
                                success: function(res){
                                    validar(res);
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                    if (jqXHR.status === 0) {
                                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                    } else if (jqXHR.status == 404) {
                                        Swal.fire("Error!","Pagina no encontrada");
                                    } else if (jqXHR.status == 500) {
                                        Swal.fire("Error!","Error interno del servidor");
                                    } else if (textStatus === 'timeout') {
                                        Swal.fire("Error!","Error tiempo de espera.");
                                    } else if (textStatus === 'abort') {
                                        Swal.fire("Error!","Error peticion abortada.");
                                    } else {
                                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                                    }
                                    fila.find('[name="dscto"]').val(0);
                                    dscto = 0;
                                    validar(null);
                                }
                            });
                        }
                    }
                }                   
            }

            function validar(obj){
				let vlr_venta = precision(parseFloat((fila.find('[name="vlr_venta"]').val())),2);

                if(obj != null){
                    if(obj.data.valido == "NO"){
                        alert("El descuento aplicado supera lo permitido según el tipo de cliente");
                        fila.find('input[name="dscto"]').focus();
                        fila.find('input[name="dscto"]').select();
                        dscto = obj.data.valor;
                        
                        if((desc_costo) > ((vlr_venta + dimp) - dscto) && v_d2 == 0){
                            dscto = parseInt((vlr_venta + dimp) - desc_costo);
                        }else if((costo_iva) > ((vlr_venta + dimp) - dscto) && v_d3 == 0){
                            dscto = parseInt((vlr_venta + dimp) - costo_iva);
                        }
                    }
                    if(obj.data.valido == "SI"){
                        dscto = obj.data.valor;

                        if((desc_costo) > ((vlr_venta + dimp) - dscto) && v_d2 == 0 && fila.data("bolsa") != 1){
                            alert("Descuento Sobrepasa Valor Permitido");
                            fila.find('input[name="dscto"]').focus();
                            fila.find('input[name="dscto"]').select();
							dscto = (parseInt((vlr_venta + dimp) - desc_costo) > 0) ? parseInt((vlr_venta + dimp) - desc_costo) : 0;
                        }else if((costo_iva) > ((vlr_venta + dimp) - dscto) && v_d3 == 0 && fila.data("bolsa") != 1){
                            alert("Descuento Por Debajo Del Costo");
                            fila.find('input[name="dscto"]').focus();
                            fila.find('input[name="dscto"]').select();
							dscto = (parseInt((vlr_venta + dimp) - costo_iva)  > 0) ? parseInt((vlr_venta + dimp) - costo_iva) : 0;
                        }
                    }
                    if(obj.data == null){
                        fila.find('[name="dscto"]').val(0);
                        fila.find('input[name="dscto"]').focus();
                        fila.find('input[name="dscto"]').select();
                    }
                }else{
					
                    if(fila.data("promo")!=4 && fila.data("promo")!=7 && fila.data("promo")!=8 && desc_costo > ((vlr_venta + dimp) - dscto) && v_d2 == 0 && fila.data("bolsa") != 1){
                        alert("Descuento Sobrepasa Valor Permitido");
                        dscto = 0;
                    }else if(fila.data("promo")!=4 && fila.data("promo")!=7 && fila.data("promo")!=8 && costo_iva > ((vlr_venta + dimp) - dscto) && v_d3 == 0 && fila.data("bolsa") != 1){
                        alert("Descuento Por Debajo Del Costo");
                        dscto = 0;
                    }
                }


                var iva_por = parseFloat((iva/100)); 
                var iva_por_real = parseFloat(fila.data("base")); 
                var subtotal = ((vlr_venta*cant)-(dscto*cant));

                var ivva = parseFloat(fila.data("otro")) * eqv;
                var ivva2 = parseFloat(fila.data("otro2")) * eqv;
                if(fila.data("bolsa") == 1){
                    var impcon = (cant*ivva);
                    var impcon2 = 0;
                }else{
                    var impcon = (parseFloat(fila.data("otro")) < 1) ? ((subtotal/iva_por_real)*(ivva/eqv)) : (cant*ivva);
                    var impcon2 = (parseFloat(fila.data("otro2")) < 1) ? ((subtotal/iva_por_real)*(ivva2/eqv)) : (cant*ivva2);
                }

                var iva_pesos = parseFloat((subtotal/iva_por_real)*iva_por);
                var total = subtotal;

                fila.find('[name="iva"]').text(iva_pesos);
                fila.find('[name="impoo"]').text(impcon);
                fila.find('[name="impoo2"]').text(impcon2);
                fila.find('[name="total"]').text(number_for1((total)));
				
				
				var lineaVTotal = ((precision(vlr_venta, 2) + precision(dimp, 2)) * cant) - (dscto * cant);
				
                fila.find('[name="vlr_total_new"]').text(number_for1((lineaVTotal)));
				
				let lineaProdArtiid = fila.data("art");
				
                if (String(lineaProdArtiid)?.endsWith('R')) {
                    fila.find('[name="vlr_total_new"]').text(number_for1(0));
                } else {
                    fila.find('[name="vlr_total_new"]').text(number_for1(lineaVTotal));
                }
				
                fila.find('[name="dscto"]').val(Math.round(dscto));
                fila.find('[name="dscto"]').data("dscto_und",Math.round(dscto));

                setTimeout(function(){
                  summary();
                }, 100);
            }
        });


        $(document).on("click", ".row_refresh", function(i,e){
            var filaa = $(this).parent().parent();
            var serr = '<?php echo $seriall;?>';
            var pesoant = filaa.find('[name="cant"]').val();
            $.ajax({
                async: false,
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getpeso", seria: serr},
                success: function(res){
                    if(res.data != null){
						
						let pesoGramos = parseFloat(res.data.peso);
						let cantidaPresentacion = parseFloat(filaa.find('[name="unids"]').val());
						let cantidaLinea = pesoGramos / cantidaPresentacion;
						
                        filaa.find('[name="cant"]').val(parseFloat(cantidaLinea));
                        filaa.find('[name="cant"]').change();
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }
                }
            });
        });

        $(document).on("click", ".row_refresh2", function(i,e){
            var filaa = $(this).parent().parent();
            filaa.find('[name=vlr_venta]').prop("readonly", true);
            filaa.find('[name=dscto]').prop("readonly", true);
            filaa.find('[name=cant]').prop("readonly", true);
            var vlt = parseFloat(filaa.find('[name=iva]').text());
            var vlp = parseFloat(number_unfor1(filaa.find('[name="total"]').text()));
			$('#table-summary [name="t_otrdsto2"]').text("$0.00");

            filaa.data("grts",1);
            filaa.data("prefin",vlp);
            filaa.find('[name="total"]').text(number_for1((vlt)));
            $("#code_bar").focus();
            summary();

            $(this).css("display", "none");
        });

        $(document).on("click", ".row_del", function(i,e){
			var filar = $(this).parent().parent();
            
            const dataId = String(filar.data("art"));
            const baseId = dataId?.endsWith('R') ? dataId.slice(0, -1) : dataId;
            const idConR = baseId + 'R';
            const idSinR = baseId;
            const trConR = document.querySelector('tr[data-art="'+idConR+'"]');
            const trSinR = document.querySelector('tr[data-art="'+idSinR+'"]');

            if (trConR && trSinR) {
                if (confirm("Esta seguro que desea remover este elemento?")) {
                    trConR.remove();
                    trSinR.remove();
                    summary();
                } else{
                    return false;
                }
            } else {
				if(confirm("Esta seguro que desea remover este elemento?")){
					var filar = $(this).parent().parent();
					if(filar.data("idac") != null){
						agregar_cambiado(filar.data("idac"),"D");
					}
					
					const trConPromo = document.querySelector('tr[data-promoart="'+dataId+'"]');
                    if (trConPromo) {
                        trConPromo.remove();
                    }
					
					$(this).parent().parent().remove();
					summary();  
				}else{
					return false;
				}
			}
        });

        $(document).on("click", ".row_del2", function(i,e){ 
            var filar = $(this).parent().parent();
            Swal.fire({
              title: 'Codigo de Autorizacion',
              text: 'Digite Aqui',
              input: 'password',
              confirmButtonText: 'Aceptar',
              showLoaderOnConfirm: true,
              showCancelButton: true,
              inputValidator: (password) => {
                return new Promise((resolve) => {
                  setTimeout(function() {
                    if (password  == '<?php echo $codig;?>') {
                        if(filar.data("idac") != null){
                            agregar_cambiado(filar.data("idac"),"D");
                        }
                        filar.remove();
                        summary(); 
                       resolve(); 
                    } else {
                       resolve('Contraseña incorrecta.');
                    }
                  }, 100)
                })
              },
              allowOutsideClick: false,
              allowEscapeKey: false
            })
        });

        $("#btn_refresh2").on("click", function(i,e){   
            Swal.fire({
              title: 'Codigo de Autorizacion',
              text: 'Digite Aqui',
              input: 'password',
              confirmButtonText: 'Aceptar',
              showLoaderOnConfirm: true,
              showCancelButton: true,
              inputValidator: (password) => {
                return new Promise((resolve) => {
                  setTimeout(function() {
                    if (password  == '<?php echo $codig;?>') {
                        refrescar();
                       resolve(); 
                    } else {
                       resolve('Contraseña incorrecta.');
                    }
                  }, 100)
                })
              },
              allowOutsideClick: false,
              allowEscapeKey: false
            })
        });

        

        function number_unfor(number){
            return number.replace("$","").replace(/\./g, "");
        }

        function number_unfor1(number){
            var auu = number_unfor(number);
            var adf = number.substring(number.length,number.length-3);
            if (adf.indexOf('.') != -1){
                return auu.substring(0, auu.length-2) + "." + auu.substring(auu.length,auu.length-2);
            }else{
                return auu;
            }
        }

        function number_unfor2(number){
            return number.substring(0, number.length-3);
        }

        function number_for(number){

            return "$"+number.toFixed(0).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
        }
        
        function getAnticiposConNC(anticipos, notas_creditos) {
            let suma_saldo_cliente = parseInt(anticipos) + parseInt(notas_creditos);

            $("#anti_nc_total").text(number_for(suma_saldo_cliente));
        }

        function number_forx(number){

            return "$"+number.toFixed(2).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
        }

        function number_for1(number){

            return "$"+number.toFixed(2).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
        }

        function number_for2(number){
            return number.toFixed(2);
        }

        function precision(numero, decimal){
            var str_numero = parseFloat(numero).toFixed(decimal);
            return parseFloat(str_numero);
        }

        function get_iva(valor,ivapor){
            return Math.abs( (valor/ivapor) - valor );
        }

        function get_precio_siniva(valor,ivapor){
            return Math.abs(valor/ivapor);
        }

        function summary(){

            if($("#detalles tbody tr.tr_detalle").length > 0){

                var tot_sub = 0;
                var tot_sub2 = 0;
                var tot_iva = 0;
                var tot_iva2 = 0;
                var tot_desc = 0;
                var tot_desc2 = 0;
                var tot = 0;
                var tot_cant = 0;
                var rete_f = 0;
                var rete_iva = 0;
                var rete_ica = 0;
                var tot_impcon = 0;
                var tot_impcon2 = 0;
                var ajuu = 0;
                var tot_dif = 0;
                var t_otrdsct = 0;

                var grupos_art= [];
                var repetido = 0;

                $("#detalles tbody tr.tr_detalle").each(function(i,e){

                    var iva = parseFloat($(this).find('[name="vlr_iva"]').text()); 
                    var iva_por = parseFloat((iva/100)); 
                    var iva_por_real = parseFloat($(this).data("base"));
                    var row = $(this);
					

                    tot_cant += parseFloat($(this).find('[name="cant"]').val());
                    var grupd = $(this).data("grupo");
                    var subtot= (parseFloat($(this).find('[name="vlr_venta"]').val())*parseFloat($(this).find('[name="cant"]').val()))/(iva_por_real);
                    var desct = (parseFloat($(this).find('[name="dscto"]').val())/(iva_por_real))*parseFloat($(this).find('[name="cant"]').val());
                    var t_iva = parseFloat($(this).find('[name="iva"]').text());
                    var impp1 = parseFloat($(this).find('[name="impoo"]').text());
                    var impp2 = parseFloat($(this).find('[name="impoo2"]').text());
                    var basegru = 0;
                    var aplbase = 0;
                    tot_desc    += desct; 
                    tot_iva     += t_iva;
                    tot_impcon  += impp1;
                    tot_impcon2 += impp2;

                    tot_iva2  += t_iva;
                    if(row.data("grts") == 0){
                        tot_sub2  += subtot;
                        tot_desc2 += desct;
                        basegru = (subtot-desct);
                    }

                    if((row.data('promo') != 3 && row.data('promo') != 6 && row.data('promo') != 7) || row.data("grts") == 0){
                        if(row.data("grts") != 1){
                            tot_sub += subtot;
                            aplbase = (subtot-desct);
                        }
                    }else{
                        t_otrdsct += t_iva + impp1 + impp2;
                        t_iva = 0;
                        impp1 = 0;
                        impp2 = 0;
                    }

                    tot_dif+=parseFloat(aplbase.toFixed(2))+parseFloat(t_iva.toFixed(2))+parseFloat(impp1.toFixed(2))+parseFloat(impp2.toFixed(2));

                    if(grupos_art.length > 0 ){
                        grupos_art.forEach(function(obj_val){
                            if (obj_val.id_grupo == grupd) {
                                obj_val.base = parseInt(obj_val.base) + basegru;
                                repetido = 1;
                            }
                        });
                    }

                    if(repetido == 0){
                        var obj_grupo = {
                            "id_grupo" : grupd,
                            "base" : basegru
                        };
                        grupos_art.push(obj_grupo);
                    }
                    repetido = 0;
                });


                $id_client = $("#type_client").data("id_client");
                var tot_dsct_gen = parseFloat(number_unfor1($("#table-summary [name='t_otrdsto2']").text()));
                var totp = ((precision(tot_sub,2)+precision(tot_impcon,2)+precision(tot_impcon2,2)+precision(tot_iva,2))-(precision(tot_desc,2)+precision(t_otrdsct,2)+precision(tot_dsct_gen,2)));

                if((totp + tot_dsct_gen) < tot_dsct_gen){
                    $('#table-summary [name="t_otrdsto2"]').text(number_for1(parseFloat(0)));
					totp += tot_dsct_gen;
                    tot_dsct_gen = 0;
                }

                var json_data = JSON.stringify({
                    "id_client": $id_client,
                    "base_iva": tot_iva2,
                    "base_rete" : (tot_sub2-tot_desc2),
                    "tipo_ven" : $("#btn_add_obs").data("climod"),
                    "det" : grupos_art,
					"vlrica" : $("#btn_add_obs").data("surica"),
                    "total_factura" : (totp + tot_dsct_gen)
                });
               

                $('#table-summary [name="tot_sub"]').text(number_for1(tot_sub)); 
                $('#table-summary [name="tot_iva"]').text(number_for1(tot_iva));
                $('#table-summary [name="tot_desc"]').text(number_for1(tot_desc));
                $('#table-summary [name="tot"]').text(number_for1(Math.round(totp)));
                $('#table-summary [name="tot_cant"]').text(number_for2(tot_cant));
                $('#table-summary [name="tot_impo"]').text(number_for1(tot_impcon));
                $('#table-summary [name="tot_impo2"]').text(number_for1(tot_impcon2));
                $('#table-summary [name="t_otrdsto"]').text(number_for1(t_otrdsct));
                
                
                $('#table-summary [name="tot"]').data("ajust",0);
                
                
                $('#up-subtotal').text(number_for1(tot_sub));
                $('#up-iva-mas').text(number_for1(tot_iva));
                $('#up-descuento').text(number_for1(tot_desc));
                $('#up-valor-total').text(number_for1(Math.round(totp)));
                $('#up-cant-total').text(number_for2(tot_cant));
                $('#up-imp-consumo').text(number_for1(tot_impcon));
                $('#up-otros-imp').text(number_for1(tot_impcon2));
                $('#up-otros-dsto').text(number_for1(parseFloat(t_otrdsct+tot_dsct_gen)));
                
				
				

                $.ajax({
                    async: false,
                    type: 'POST',
                    dataType: 'json',
                    url: '../blank_service_POS/index.php',
                    data: {funcion: "getRete", data: json_data },
                    success: function(res){
                        if(res.data != null){
                            var rete_f = res.data.rete_f;
                            var rete_iva = res.data.rete_iva;
                            var rete_ica = res.data.rete_ica;
                            $('#table-summary [name="tot_retef"]').text(number_for1(rete_f));
                            $('#table-summary [name="tot_reteiv"]').text(number_for1(rete_iva));
                            $('#table-summary [name="tot_reteic"]').text(number_for1(rete_ica));
                            
                            
                            $('#up-rete-fuente').text(number_for1(rete_f));
                            $('#up-rete-iva').text(number_for1(rete_iva));
                            $('#up-rete-ica').text(number_for1(rete_ica));
                            
                            
                            var a1=0;
                            var a2=0;
                            var a3=0;
                            var a4=0;
                            var a5=tot_sub;
                            var a6=tot_desc;

                            if(res.data.aiuu != 0){

                                a1=Math.round((a5-a6)*(res.data.adm/100));
                                a2=Math.round((a5-a6)*(res.data.imp/100));
                                a3=Math.round((a5-a6)*(res.data.uti/100));
                                a4=Math.round((a3)*(res.data.ivaa/100));

                                tot = (((precision(a5,2)+precision(a1,2)+precision(a2,2)+precision(a3,2)+precision(a4,2)+precision(tot_impcon,2)+precision(tot_impcon2,2)+precision(tot_iva,2))-precision(a6,2))-(precision(rete_f,2)+precision(rete_iva,2)+precision(rete_ica,2)+precision(t_otrdsct,2)+precision(tot_dsct_gen,2)));

                                ajuu=((tot_dif)+precision(a1,2)+precision(a2,2)+precision(a3,2)+precision(a4,2))-(precision(rete_f,2)+precision(rete_iva,2)+precision(rete_ica,2)+precision(tot_dsct_gen,2));

                                $('#table-summary [name="tot_adm"]').text(number_for1(a1));
                                $('#table-summary [name="tot_imp"]').text(number_for1(a2));
                                $('#table-summary [name="tot_uti"]').text(number_for1(a3));
                                $('#table-summary [name="tot_iva_aiu"]').text(number_for1(a4));

                                var fullaju = (((ajuu - Math.round(tot)) * 100) / 100);
								fullaju = parseFloat(fullaju.toFixed(2));
								
								
                                $('#table-summary [name="tot"]').text(number_for1(Math.round(tot)));
                                
                                
                                $('#up-adm').text(number_for1(a1));
                                $('#up-imp').text(number_for1(a2));
                                $('#up-uti').text(number_for1(a3));
                                $('#up-iva-aiu').text(number_for1(a4));
                                $('#up-valor-total').text(number_for1(Math.round(tot)));
                                
                                
                                $('#table-summary [name="tot"]').data("ajust",fullaju);
                            }else{

                                tot = (((precision(tot_sub,2)+precision(tot_impcon,2)+precision(tot_impcon2,2)+precision(tot_iva,2))-precision(tot_desc,2))-(precision(rete_f,2)+precision(rete_iva,2)+precision(rete_ica,2)+precision(t_otrdsct,2)+precision(tot_dsct_gen,2)));

                                ajuu=(tot_dif)-(precision(rete_f,2)+precision(rete_iva,2)+precision(rete_ica,2)+precision(tot_dsct_gen,2));
                                    
                                $('#table-summary [name="tot_adm"]').text("$0.00");
                                $('#table-summary [name="tot_imp"]').text("$0.00");
                                $('#table-summary [name="tot_uti"]').text("$0.00");
                                $('#table-summary [name="tot_iva_aiu"]').text("$0.00");
                                
                                var fullaju = (((ajuu - Math.round(tot)) * 100) / 100);
								fullaju = parseFloat(fullaju.toFixed(2));
								
								
                                $('#table-summary [name="tot"]').text(number_for1(Math.round(tot)));
                                $('#table-summary [name="tot"]').data("ajust",fullaju);
                                
                                
                                
                                $('#up-valor-total').text(number_for1(Math.round(tot)));
                                
                            }
                        }
                        $("#myModal_confirmacion").modal('hide');
                        $('body.modal-open div.modal-backdrop.fade.in').remove();
                        $('div.modal-backdrop.fade.in').remove();
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        $("#myModal_confirmacion").modal('hide');
                        $('body.modal-open div.modal-backdrop.fade.in').remove();
                        $('div.modal-backdrop.fade.in').remove();
                        if (jqXHR.status === 0) {
                            Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            Swal.fire("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            Swal.fire("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            Swal.fire("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            Swal.fire("Error!","Error peticion abortada.");
                        } else {
                            Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
    

            }else{
                tot = ((tot_sub+tot_iva)-tot_desc);
                $('#table-summary [name="tot_impo"]').text("$0.00");
                $('#table-summary [name="tot_impo2"]').text("$0.00");
                $('#table-summary [name="tot_sub"]').text("$0.00");
                $('#table-summary [name="tot_iva"]').text("$0.00");
                $('#table-summary [name="tot_desc"]').text("$0.00");
                $('#table-summary [name="tot_cant"]').text("0.00");
                $('#table-summary [name="tot_retef"]').text("$0.00");
                $('#table-summary [name="tot_reteiv"]').text("$0.00");
                $('#table-summary [name="tot_reteic"]').text("$0.00");
                $('#table-summary [name="t_otrdsto"]').text("$0.00");
                $('#table-summary [name="t_otrdsto2"]').text("$0.00");
                $('#table-summary [name="tot"]').text("$0.00");
                
                
                $('#table-summary [name="tot_adm"]').text("$0.00");
                $('#table-summary [name="tot_imp"]').text("$0.00");
                $('#table-summary [name="tot_uti"]').text("$0.00");
                $('#table-summary [name="tot_iva_aiu"]').text("$0.00");
                
                
                
                $('#up-imp-consumo').text("$0.00");
                $('#up-otros-imp').text("$0.00");
                $('#up-subtotal').text("$0.00");
                $('#up-iva-mas').text("$0.00");
                $('#up-descuento').text("$0.00");
                $('#up-cant-total').text("0.00");
                $('#up-rete-fuente').text("$0.00");
                $('#up-rete-iva').text("$0.00");
                $('#up-rete-ica').text("$0.00");
                $('#up-otros-dsto').text("$0.00");
                $('#up-valor-total').text("$0.00");
                $('#up-adm').text("$0.00");
                $('#up-imp').text("$0.00");
                $('#up-uti').text("$0.00");
                $('#up-iva-aiu').text("$0.00");
                

                $("#myModal_confirmacion").modal('hide');
                $('body.modal-open div.modal-backdrop.fade.in').remove();
                $('div.modal-backdrop.fade.in').remove();
            }
        }

        $("#up-otros-dsto").on("dblclick", function(){
			var dsctgen = <?php echo $dsctgen;?>;
			if(dsctgen == 1){	
				<?php if(in_array("X", $funciones)){echo "
				Swal.fire({
				  title: 'Codigo de Autorizacion',
				  width : '32e',
				  text: 'Digite Aqui',
				  input: 'password',
				  confirmButtonText: 'Aceptar',
				  showLoaderOnConfirm: true,
				  showCancelButton: true,
				  inputValidator: (password) => {
                    return new Promise((resolve) => {
					  setTimeout(function() {
					  if (password  == '$codig') {
						   resolve(); 
						} else {
						   resolve('Contraseña incorrecta.');
						}
					  }, 100)
					})
				  },
				  allowOutsideClick: false,
				  allowEscapeKey: false
				}).then((result) => {
                    if (result.isConfirmed) {";}?>
					Swal.fire({
						title: 'Otros Descuento',
						width : '32e',
						input: 'text',
						inputPlaceholder: 'Valor',
						confirmButtonText: 'Modificar',
						showLoaderOnConfirm: true,
						showCancelButton: true,
						allowOutsideClick: false,
						allowEscapeKey: false,
						inputValidator: (value) => {
                            return new Promise((resolve) => {

								var regg = /\D/;
								var tiene_letras = value.search(regg);

								var regexp = /^\d{0,2}p$/;
								var dscto_temp = value;
								var formato_okk = dscto_temp.search(regexp);

								if(tiene_letras == 0){
									resolve("Caracter NO válido. Debe agregar un porcentaje como el siguiente ejemplo: 15p");
								}else if(formato_okk == -1 && tiene_letras > -1){
									resolve("FORMATO NO válido. Debe agregar un porcentaje como el siguiente ejemplo: 15p por favor");                        
								}else{
									if(value){
										var gts = 0;
										$("#detalles tbody tr.tr_detalle").each(function(i,e){
											var fila = $(this);
											if(fila.data("grts") == 1 || parseFloat(fila.find('[name="dscto"]').val()) > 0){
												gts = 1;    
											}
										});
										if(gts == 0){

											var prx_cc = <?php echo $prx_cc;?>;
											var regg = /\D/;
											var tiene_letras = value.search(regg);
											var vlr_tot = parseInt(number_unfor1($('#table-summary [name="tot"]').text()));
											var tot_dsctx = parseInt(number_unfor1($("#table-summary [name='t_otrdsto2']").text()));
											var tot_vld = Math.round((vlr_tot + tot_dsctx) * prx_cc);
											var Dvlr = 0;

											if(tiene_letras == -1){
												var Dvlr = Math.round(parseFloat(value));
											}else{
												var porcen_val = value.split('p')[0];
												var Dvlr = Math.round((vlr_tot + tot_dsctx) * (porcen_val / 100 ));
											}

											if(Dvlr <= tot_vld){
												$('#table-summary [name="t_otrdsto2"]').text(number_for1(parseFloat(Dvlr)));
												summary();
											}else{
												resolve("Descuento No Permitido"); 
											}
										}
									}
									resolve()
								}
							})
						}
					});
				<?php if(in_array("X", $funciones)){echo "}});";}?>
			}
        });

        function mostrar_notificacion(msj,time){
            var message = $('<div class="alert alert-danger" id="modal_message" role="alert">'+msj+'</div>');
            $("#modal_info .modal-content").append(message);
            $("#modal_info").modal("show");
            setTimeout(function(){
                $("#modal_info .modal-content").empty();
                $("#modal_info").modal('hide');
            },time);
        }
	
		$(document).on("change", "#cliente_lista_precio", function(){ 
            let numero_lista = $("#cliente_lista_precio").val();
            let cliente_id = $("#type_client").data("id_client");
			
            $.ajax({
                async: false,
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
                    funcion: "updateaiu", 
					cli: cliente_id, 
                    numero_lista
                },
                success: function(res){
                    if(res.data == null){
                        Swal.fire("Info","No se pudo cambiar el valor");
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        });
	
        $(document).on("change",".utiaiu",function(){
            var aaii = 0;
            var aaii1 = '';
            var aaii2 = '';
            var aaii3 = '';
			var aaii4 = '';
			var aaii5 = '';
			
            var iid_clie = $("#type_client").data("id_client");
			
            if($('#utiaiu').prop('checked')){ aaii=1;}  
            if($('#retefu').prop('checked')){ aaii1='4';}  
            if($('#reteiv').prop('checked')){ aaii2='3';}   
            if($('#reteic').prop('checked')){ aaii3='5';}   
			
			if ($('#rete_garantia').prop('checked')) { aaii4 = '6';}
			if ($('#inc_sobretasa').prop('checked')) { aaii5 = '7';}
			
            $.ajax({
                async: false,
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {
					funcion: "updateaiu", 
					cli: iid_clie, 
					est: aaii,
					est1: aaii1,
					est2: aaii2,
					est3: aaii3,
					est4: aaii4,
					est5: aaii5,
				},
                success: function(res){
                    if(res.data != null){
                        
                        
                        if($('#retefu').prop('checked')){ 
                            $("#block-rete-fuente").removeClass("hide");
                        } else {
                            $("#block-rete-fuente").addClass("hide");
                        }
                        
                        if($('#reteiv').prop('checked')){ 
                            $("#block-rete-iva").removeClass("hide");
                        } else {
                            $("#block-rete-iva").addClass("hide");
                        }
                        
                        
                        if($('#reteic').prop('checked')) { 
                            $("#block-rete-ica").removeClass("hide");
                        } else {
                            $("#block-rete-ica").addClass("hide");
                        }
                        
                        
                        
                        if($('#utiaiu').prop('checked')){
                            $("#table-summary tbody tr td").css("padding", "3px");
                            $(".auiii").css("margin", "1px");
                            $(".verr").removeClass("aiu");
                            summary();
                        }else{
                            $(".verr").addClass("aiu");
                            $("#table-summary tbody tr td").css("padding", "4px");
                            $(".auiii").css("margin", "1px");
                            summary();
                        }
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        });

        $(document).on("change","#utipla",function(){
            var aplaz= $(this).val();
            var iid_clie = $("#type_client").data("id_client");
            $.ajax({
                async: false,
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "updateplaz", cli:iid_clie, valor: aplaz},
                success: function(res){
                    if(res.data == null){
                        Swal.fire("Info","No se pudo cambiar el valor");
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        });

        $(document).on("change","#cli_modelo",function(){
            if($(this).val() != "0"){
                $("#btn_add_obs").data("climod",$(this).val());
                $("#btn_add_obs").data("pormod",$('option:selected',this).data("por"));
                $("#btn_add_obs").data("ivamod",$('option:selected',this).data("iva"));
            }else{
                var modell = <?php echo $tcuenta;?>;
                var pormodel = <?php echo $porcp;?>;
                var ivamodel = <?php echo $ivacp;?>;
                $("#btn_add_obs").data("climod",modell);
                $("#btn_add_obs").data("pormod",pormodel);
                $("#btn_add_obs").data("ivamod",ivamodel);
            }
            summary();
        });

        $(document).on("change","#cli_resol", async function () {
            if($(this).val() != "0"){
                $("#btn_add_obs").data("resolu",$(this).val());
                $("#btn_add_obs").data("RFE",$('option:selected',this).data("pre"));
            }else{
                var rfeb = <?php echo $FERSL;?>;
                $("#btn_add_obs").data("resolu","");
                $("#btn_add_obs").data("RFE",rfeb);
            }
			
			const resolucion_id = $(this).val();
			const client_id = $("#type_client").data("id_client"); 
			const client_impuestos = $("#type_client").data("impuestos_client") || '' ;
			
			try {
				const rawResponse = await fetch('../blank_utilidades_venta_service/index.php', {
					method: 'POST',
					headers: {
						'Accept': 'application/json',
						'Content-Type': 'application/json'
					},
					body: JSON.stringify({
						type: "RESU_QUITAR_PONER_IMPUESTO_CLIENTE", 
						client_id,
						resolucion_id,
						client_impuestos
					})
				});
				const content = await rawResponse.json();
				
				if (content?.ok) {
                    $("#type_client").data("impuestos_client", content?.cliente_impuestos);
					
					if (content?.res_con_parametro === true) {
						$('#retefu').prop('checked', false);
						$('#reteiv').prop('checked', false);
						$('#reteic').prop('checked', false);
						$('#rete_garantia').prop('checked', false);
						$('#inc_sobretasa').prop('checked', false);

						if($('#retefu').prop('checked')){ 
							$("#block-rete-fuente").removeClass("hide");
						} else {
							$("#block-rete-fuente").addClass("hide");
						}

						if($('#reteiv').prop('checked')){ 
							$("#block-rete-iva").removeClass("hide");
						} else {
							$("#block-rete-iva").addClass("hide");
						}

						if($('#reteic').prop('checked')) { 
							$("#block-rete-ica").removeClass("hide");
						} else {
							$("#block-rete-ica").addClass("hide");
						}

						summary();

						$('#retefu').attr("disabled", true);
						$('#reteiv').attr("disabled", true);
						$('#reteic').attr("disabled", true);
						$('#rete_garantia').attr("disabled", true);
						$('#inc_sobretasa').attr("disabled", true);
					} else {
						const split_impuestos = content?.cliente_impuestos.split(";")
					
						if (split_impuestos.includes("4")) {
							$('#retefu').prop('checked', true);
						}
						if (split_impuestos.includes("3")) {
							$('#reteiv').prop('checked', true);
						}
						if (split_impuestos.includes("5")) {
							$('#reteic').prop('checked', true);
						}
						if (split_impuestos.includes("6")) {
							$('#rete_garantia').prop('checked', true);
						}
						if (split_impuestos.includes("7")) {
							$('#inc_sobretasa').prop('checked', true);
						}

						if($('#retefu').prop('checked')){ 
							$("#block-rete-fuente").removeClass("hide");
						} else {
							$("#block-rete-fuente").addClass("hide");
						}

						if($('#reteiv').prop('checked')){ 
							$("#block-rete-iva").removeClass("hide");
						} else {
							$("#block-rete-iva").addClass("hide");
						}

						if($('#reteic').prop('checked')) { 
							$("#block-rete-ica").removeClass("hide");
						} else {
							$("#block-rete-ica").addClass("hide");
						}

						summary();

						$('#retefu').removeAttr("disabled");
						$('#reteiv').removeAttr("disabled");
						$('#reteic').removeAttr("disabled");
						$('#rete_garantia').removeAttr("disabled");
						$('#inc_sobretasa').removeAttr("disabled");
					}
                }

			} catch (error) {
				console.log(error);
			}
			
        });
        
         $(document).on("change","#cotizador",function(){
            if($(this).val() != ""){
                $("#btn_add_obs").data("usucot",$(this).val());
            }else{
                $("#btn_add_obs").data("usucot","");
            }
        });
        
         $(document).on("change","#dircli",function(){
            if($(this).val() != ""){
                $("#btn_add_obs").data("dircl",$(this).val());
            }else{
                $("#btn_add_obs").data("dircl","");
            }
        });

        $(document).on("change","#clisub",function(){
            $("#btn_add_obs").data("subg",$(this).val());               
        });

        $(document).on("click","#camcli",function(){
            $("#client_cambio").modal('show');
            $("#auto_cli_cambio").data("id","");
            $('#auto_cli_cambio').val("");

        });

        $('#client_cambio').on('shown.bs.modal', function () {
            $("#auto_cli_cambio").focus();
        }); 


        $("#save_cli_cam").on("click", function(){
            Swal.fire({
                title: "¿Está seguro que desea cambiar el cliente?",
                type: "question",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "OK"
            }).then((result) => {
                if (result.isConfirmed) {

                    var idclienteee = $("#auto_cli_cambio").data("id");
                    var tipcli = $("#type_client").data("type");
                    var cliexec = $("#type_client").data("excento");
                    var nommc = $("#auto_cli_cambio").val();

                    var  detallesart = $("#detalles tbody tr.tr_detalle");

                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../blank_service_POS/index.php',
                        data: {funcion: "getClient", clien: idclienteee},
                        success: function(res){
                            if(res.data != null && res.data.length == 1){
                                var tipc = res.data[0][2];
                                var cliex = res.data[0][5];
                                var $vld = 1;
                                if(detallesart.length > 0){
                                    if((tipcli!= tipc) || (cliexec!=cliex)){$vld = 0;}
                                }

                                if($vld){                       

                                    $("#cedula").data("id",idclienteee);
                                    $('#cedula').val(res.data[0][0]);

                                    $("#name_client").text(res.data[0][4]);
                                    $("#type_client").text(res.data[0][1]);
                                    $("#type_client").data("type",res.data[0][2]);
                                    $("#type_client").data("id_client",res.data[0][3]);
                                    $("#type_client").data("excento",res.data[0][5]);
                                    $("#btn_add_obs").data("puntos",0);

                                    if(res.data[0][7] != 0){
                                        $(".aiu").removeClass("aiu");
                                        $("#table-summary tbody tr td").css("padding", "3px");
                                        $(".auiii").css("margin", "1px");
                                    }
                                    
                                    
                                    getAnticiposConNC(res.data[0][11], res.data[0][12]);
                                    if(res.data[0][8] != 0){$("#block-rete-fuente").removeClass("hide");}
                                    if(res.data[0][9] != 0){$("#block-rete-iva").removeClass("hide");}
                                    if(res.data[0][10] != 0){$("#block-rete-ica").removeClass("hide");}
                                    

                                    $("#btn_cliente_det").data("id_cliente",res.data[0][4]);
                                    var idcliente = $("#type_client").data("id_client");

                                    <?php if(in_array("CR",$funciones)){ echo 'get_remisiones_client();';} ?>

                                    
                                    summary();
                                    $("#client_cambio").modal('hide');
                                }else{
                                    $("#client_cambio").modal('hide');
                                    Swal.fire("Error!","Cliente No Cumple Con Las Condiciones De Ser Reemplazado");
                                }
                            }else{
                                $("#client_cambio").modal('hide');
                                Swal.fire("Error!","Cliente NO Existe");
                            }
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                Swal.fire("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                Swal.fire("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                Swal.fire("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                Swal.fire("Error!","Error peticion abortada.");
                            } else {
                                Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    });
                    return false;
                }
            });
        }); 

        $('#fel_cambio').on('shown.bs.modal', function () {
            $("#auto_fel").focus();
        }); 

        $("#save_fel_cam").on("click", function(){
            if($("#auto_fel").data("id") != "0"){
                Swal.fire({
                    title: "¿Está seguro que desea cambiar el numero de factura?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "OK"
                }).then((result) => {
                    if (result.isConfirmed) {
                    
                        var nommcf = $("#auto_fel").val();
                        $("#btn_add_obs").data("nfel",nommcf);
                        $("#btn_add_obs").data("nctg","");
                        $("#btn_add_obs").data("resolu",$("#auto_fel").data("id"));
                        $("#btn_add_obs").data("RFE",1);    
                        $("#fel_cambio").modal('hide'); 
                        Swal.fire("Factura", "Numero guardado", "success")       
                        
                        return false;
                    }
                });
            }else{
                Swal.fire("Factura", "Numero Incorrecto!", "error")
                $("#auto_fel").val("");
            }
        }); 

        $('#fel_ctg').on('shown.bs.modal', function () {
            $("#auto_ctg").focus();
        }); 

        $("#save_fel_ctg").on("click", function(){
            Swal.fire({
                title: "¿Está seguro de guardar este numero?",
                type: "question",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "OK"
            }).then((result) => {
                    if (result.isConfirmed) {

                    var noctg = $("#auto_ctg").val();
                    $("#btn_add_obs").data("nctg",noctg);
                    $("#btn_add_obs").data("nfel","");

                    $("#fel_ctg").modal('hide');
                    return false;
                }
            });
        }); 

        $('input:radio[name="tipo_ctg"]').change(function(){
            if($(this).is(':checked') && $(this).val() == 'FC') {
               $("#fech_ctg").addClass("disable");
            }else{
                $("#fech_ctg").removeClass("disable");
            }

            $("#auto_ctg").data("id","");
            $('#auto_ctg').val("");
            $("#btn_add_obs").data("nctg","");
            var fecok = '<?php echo date("Y-m-d"); ?>';
            $("#fech_ctg").val(fecok);
        });

         $("#auto_ctg").on("change", function(){
            var input = $(this);
            var doc = $(this).val();
            var group = $(this).parent();
            var help = group.find(".help-block");
            var opcaux = $("input:radio[name*=tipo_ctg]:checked").val();
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getFel", term:doc,tipo:1,opc:opcaux},
                success: function(res){
                    if(res.data == null){
                        group.addClass("has-error");
                        group.removeClass("has-success");
                        help.text("¡Numero "+doc+" no permitido!");
                        help.show();
                        input.val("");
                    }else{
                        group.removeClass("has-error");
                        group.addClass("has-success");
                        help.text("¡Numero "+doc+" permitido!");
                        input.data("rsl",res.data[0][0]);
                        help.hide();
                    }
                },  
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
            
        }); 


        $('#monto').on({
          "focus": function(event) {
            $(event.target).select();
          },
          "keyup": function(event) {
            $(event.target).val(function(index, value) {
              return value.replace(/\D/g, "")
                .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
            });
          }
        }); 
	

        function cargarcliente(identi){
            var v_dc = <?php if(in_array("I", $funciones)){echo '1';}else{echo '0';}?>;
            
            var tipcli = $("#type_client").data("type");
            var cliexec = $("#type_client").data("excento");

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../blank_service_POS/index.php',
                data: {funcion: "getClient", clien: identi},
                success: function(res){
                    if(res.data != null && res.data.length == 1){
                        
                        var tipc = res.data[0][2];
                        var cliex = res.data[0][5];
                        var vlxx = 1;
                        if(tipcli > 0){
                            if((tipcli!= tipc) || (cliexec!=cliex)){
                                Swal.fire("Error!","Cliente No Cumple Con Las Condiciones De Ser Reemplazado");
                                var vlxx = 0;
                            }
                        }

                        if(vlxx){

                            if(v_dc){
                                $("#btn_cliente_det").prop("disabled",false);
                                $("#btn_cliente_det").addClass("animated bounce");
                            }

                            $("#camcli").prop("disabled",false);

                            $("#cedula").data("id",identi);
                            $('#cedula').val(res.data[0][0]);

                            $("#name_client").text(res.data[0][4]);
                            $("#type_client").text(res.data[0][1]);
                            $("#type_client").data("type",res.data[0][2]);
                            $("#type_client").data("id_client",res.data[0][3]);
                            $("#type_client").data("excento",res.data[0][5]);
                            $("#btn_add_obs").data("puntos",0);

                            $("#cedula").prop("readonly",true);

                            
                            getAnticiposConNC(res.data[0][11], res.data[0][12]);
                            $("#up-detalle-cliente").removeClass("hide");
                            

                            $("#btnModalPagar").prop("disabled",false);
                            if($("#sec_detalles").length > 0){
                                var seccion = $("#form_articulos");
                                if(seccion.hasClass("disable")){
                                    seccion.removeClass("disable");
                                }
                            }

                            if(res.data[0][7] != 0){
                                $(".aiu").removeClass("aiu");
                                $("#table-summary tbody tr td").css("padding", "3px");
                                $(".auiii").css("margin", "1px");
                            }

                            
                            if(res.data[0][8] != 0){$("#block-rete-fuente").removeClass("hide");}
                            if(res.data[0][9] != 0){$("#block-rete-iva").removeClass("hide");}
                            if(res.data[0][10] != 0){$("#block-rete-ica").removeClass("hide");}
                            
							
							$("#btn_add_obs").data("uuidx",res.data[0][18]);

                            $("#btn_cliente_det").data("id_cliente",res.data[0][4]);
                            $("#code_bar").focus();
                            $("#loading").addClass("disable");

                            var idcliente = $("#type_client").data("id_client");
                            <?php if(in_array("CR",$funciones)){ echo 'get_remisiones_client();';} ?>
                            
							buscar_notas_credito();

                            $("#detalles_anticipo tbody").empty();
							
                            $.when(
                                $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../blank_service_POS/index.php',
                                    data: {
										funcion: "getClientAnticipo", 
										id_cliente: idcliente,
										anti_x_sedes: '<?php echo $saldo_x_sede_actual; ?>'
									}
                                })
                            ).then(function(data, status, objRes){
                                if(objRes.statusText == "OK" || objRes.statusText == "success"){
                                    if(data.data != null){
                                        var lista_anticipos = data.data;

                                        lista_anticipos.forEach(function(anti){
                                            var col_anticipo = $("<tr class='fila-anticipo'><td class='disable'>"+anti.id_mov+"</td><td><input type='number' min='0' name='monto' class='form-control anticipo-monto' /></td><td class='saldo'>"+number_for(parseInt(anti.saldo))+"</td><td class='saldo-pendiente'>"+number_for(parseInt(anti.saldo))+"</td><td>"+anti.id_ban_caj+"</td><td class='mov_ban_caj disable'>"+anti.id_mov_bancaj+"</td><td class='tipo_fuente disable'>"+anti.tipo_fuente+"</td></tr>");
                                            $("#detalles_anticipo tbody").append(col_anticipo);
                                        });
                                    }
                                }
                            });
							
                            $.when(
                                $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../blank_service_POS/index.php',
                                    data: {funcion: "getClientCreditosAprobados", id_cliente: idcliente}
                                })
                            ).then(function(data, status, objRes){
                                if(objRes.statusText == "OK" || objRes.statusText == "success"){
                                    if(data.data != null){
                                        var lista_creditos_aprobados = data.data;
										

                                        
                                    }
                                }
                            }); 
							
                        }
                    }else{
                        $("#client_cambio").modal('hide');
                        Swal.fire("Error!","Cliente No Existe");
                    }
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                    if (jqXHR.status === 0) {
                        Swal.fire("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        Swal.fire("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        Swal.fire("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        Swal.fire("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        Swal.fire("Error!","Error peticion abortada.");
                    } else {
                        Swal.fire("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
        }

window.parent.document.getElementById('div_contrl_abas').style.pointerEvents = 'auto';
window.parent.document.getElementById('css3menut').querySelector('li ul li a#item_115').parentNode.style.pointerEvents='auto';

    });

    function obtenerUsuarioVendedor () {
        $codi_cotiz = $("#cotizacion_save").data('codcot') ? $("#cotizacion_save").data('codcot').trim() : null;

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '../blank_service_POS/index.php',
            data: {
                funcion: "getVendedorUsuario",
                codigo_cot: $codi_cotiz
            },
            success: function(res){
                $('#vendedor').val(res.data[0]["razon"]);
                $('#vendedor').data("id", res.data[0]["id"]);

                if ($codi_cotiz != null) {
                    $("#vendedor").prop("disabled", true);
                }
            }
        });
    }

	function clearLocalStorage() {
		localStorage.removeItem("codcot");
		localStorage.removeItem("changed");
		localStorage.removeItem("cot_action");
		localStorage.removeItem("codrem");
		localStorage.removeItem("id_rem");
		localStorage.removeItem("id_cot");
		localStorage.removeItem("rem_action");
	}
</script>
</body>
</html>
<?php
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_cotiza_hotel)) {$_SESSION['cotiza_hotel'] = $this->sc_temp_cotiza_hotel;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off'; 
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
              <HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
               <HEAD>
                <TITLE></TITLE>
               <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
           if ($_SESSION['scriptcase']['proc_mobile'])
           {
?>
                <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
           }
?>
                <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>                <META http-equiv="Pragma" content="no-cache"/>
                <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
                <script type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></script>
        <script type="text/javascript">
          var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
          var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_close'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
          var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_esc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
        </script>
                <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></script>
                <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
                <script type="text/javascript"><?php echo $this->redir_modal ?></script>
               </HEAD>
              </HTML>
<?php
       } 
       exit;
   } 
function get_acumulado_actual($centro_costo)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
$fecha_actual = date('Y-m-d');

 
      $nm_select = "
	SELECT 
		COALESCE(ROUND(SUM(r.ventas) - SUM(r.devolucion),2), 0) AS acum
	FROM 
		(SELECT
			COALESCE(SUM((d.precio_venta-d.dscto_siniva_venta)*d.cant), 0) AS ventas,
			(0) AS devolucion
		FROM 
			factura_detalle_caja d 
			JOIN factura_caja m ON d.id_factura = m.id_t
		WHERE 
			(m.fecha_fact >= '$fecha_actual 00:00:00' AND m.fecha_fact <= '$fecha_actual 23:59:59') AND
			d.centroc = $centro_costo AND 
			m.estado != 2
		GROUP BY d.centroc
		UNION ALL
		SELECT
			(0) AS ventas,
			COALESCE(SUM((v.precio_venta-v.dsctosiniva)*v.cant), 0) AS devolucion
		FROM 
			devolucion_venta_detalle v 
			JOIN devolucion_venta b ON v.id_devolucion = b.id_t
		WHERE 
			b.centro_costo = $centro_costo AND 
			(b.fecha >= '$fecha_actual 00:00:00' AND b.fecha <= '$fecha_actual 23:59:59') AND
			b.estado = 2
		GROUP BY b.centro_costo
	) AS r
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_acumulado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_acumulado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_acumulado = false;
          $ds_acumulado_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($ds_acumulado ) ? $ds_acumulado[0][0] : 0;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_mes_corto()
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
switch(date('n')) {
	case 1:
		return 'ene';
	break;
	case 2:
		return 'feb';
	break;
	case 3:
		return 'mar';
	break;
	case 4:
		return 'abr';
	break;
	case 5:
		return 'may';
	break;
	case 6:
		return 'jun';
	break;
	case 7:
		return 'jul';
	break;
	case 8:
		return 'ago';
	break;
	case 9:
		return 'sep';
	break;
	case 10:
		return 'oct';
	break;
	case 11:
		return 'nov';
	break;
	case 12:
		return 'dic';
	break;
}


$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_meta_diaria($centro_costo)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
$prefix = 'g.';
$mes = $this->get_mes_corto();
$query_mes = $prefix . $mes;
$periodo = date('Y');

$numero_dias = cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'));
$numero_dias = ($numero_dias == 0) ? 1 : $numero_dias;

 
      $nm_select = "
	SELECT 
		(0) as vacio,
		$query_mes
	FROM 
		indicador_vta_detalle g 
		JOIN indicadores_ventas p on p.id = g.idmaestro 
	WHERE 
		p.sede = '$centro_costo' AND 
		p.periodo = '$periodo'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_meta_mes = array();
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
                        $ds_meta_mes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_meta_mes = false;
          $ds_meta_mes_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($ds_meta_mes ) ? ($ds_meta_mes[0][1] / $numero_dias) : 0;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_porcentaje_meta_diaria($centrocosto)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
$acumulado_actual = $this->get_acumulado_actual($centrocosto);
$meta_diaria = $this->get_meta_diaria($centrocosto);
$meta_diaria = ($meta_diaria == 0) ? 1 : $meta_diaria;

$porcentaje = round(($acumulado_actual / $meta_diaria) * 100);

$color = '';

if ($porcentaje <= 50) {
	$color = 'progress-bar-danger';
}
if ($porcentaje > 50 && $porcentaje < 100) {
	$color = 'progress-bar-warning';
}
if ($porcentaje >= 100) {
	$color = 'progress-bar-success';
}


return [
	'porcentaje' => $porcentaje,
	'color' => $color,
	'numero' => $porcentaje > 100 ? 100 : $porcentaje
];

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function has_indicador_ventas($centro_costo)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
$periodo = date('Y');

 
      $nm_select = "
	SELECT 
		id
	FROM 
		indicadores_ventas 
	WHERE 
		sede = '$centro_costo' AND 
		periodo = '$periodo'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_indicador = array();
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
                        $ds_indicador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_indicador = false;
          $ds_indicador_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($ds_indicador ) ? true : false;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function validar_cierre_mensual_cont($fec_docu){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT id FROM cierre_mensual_cont WHERE estado=2 and ano_cierre=YEAR('$fec_docu') 
	and mes_cierre=MONTH('$fec_docu')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $Dataset = array();
      $dataset = array();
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
                        $Dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                        $dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $Dataset = false;
          $Dataset_erro = $this->Db->ErrorMsg();
          $dataset = false;
          $dataset_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($dataset )){
		$resul_cierre =1;
	}else{
		$resul_cierre =2;
	}
	return $resul_cierre;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function control_inv_grupo($id_grupo_new){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT f.control_inv FROM grupo as f WHERE f.idgrupo=$id_grupo_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsf = array();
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
                        $dsf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsf = false;
          $dsf_erro = $this->Db->ErrorMsg();
      } 
;
	$resu_control=$dsf[0][0];

	return $resu_control;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calcular_inc_otro_imp_lib($grupo_articulo){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "select impuestos_venta from grupo where idgrupo=$grupo_articulo"; 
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
	$cadena_impuestos=$ds_cont[0][0];

	$vector_impu = explode(";", $cadena_impuestos);
	$contar_v= count($vector_impu);
	$ret_imp=0;
	$ret_sob=0;

	for($num_imp=0;$num_imp<$contar_v;$num_imp++)
	{
		$recibe_imp=$vector_impu[$num_imp];

		switch($recibe_imp){
			case 1:
				$ret_imp=1;
				break;

			case 2:
				$ret_sob=1;

				break;
		}
	}

	return array ($ret_imp,$ret_sob);
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calc_impuestos_compras($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstipocuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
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

	$id_reteiva=$dstipocuenta[0][12];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retiva = array();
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
		$ret_ivapor=$ds_retiva[0][0];
		$ret_baseiva=$ds_retiva[0][1];
	}
	else
	{
		$ret_ivapor=0;
	}

	$id_rete=$dstipocuenta[0][4];
	 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_rete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ret = array();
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

	$id_reteica=$dstipocuenta[0][5];
	if( $id_reteica > 0){
		 
      $nm_select = "select porcentaje,base from tabla_otros_impuestos where id =$id_reteica"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
		$ret_icapor=$ds_retica[0][0];
		$ret_baseica=$ds_retica[0][1];
	}
	else{
		$ret_icapor=0;
	}

	$tot_concep=$dstipocuenta[0][9];


	if($rx_imp==3)
	{

		if($valor_base>=$ret_baseiva)
		{							
			$riva=($base_iva*$ret_ivapor)/100;


		}

	}


	if($rx_imp==4)
	{
		if($valor_base>=$ret_base)
		{							
			$rfuente=($valor_base*$ret_por)/100;

		}
	}


	if($rx_imp==5)
	{
		if($base_reteica>=$ret_baseica)
		{							
			$rica=($base_reteica*$ret_icapor)/100;

		}

	}



	return array($riva,$rica,$rfuente,$tot_concep);
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function buscar_matriz($sede_func){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "select (select id_matriz from empresa where codigoempresa=m.idmatriz) from centrocostos as m where 		m.codigoempresa=$sede_func"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsemp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsemp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsemp = false;
          $dsemp_erro = $this->Db->ErrorMsg();
      } 
;
	$id_matriz_func=$dsemp[0][0];
	return $id_matriz_func;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function validar_cierre_contable($fec_doc){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "select id from cierre_contable_ano where ano_cierre=Year('$fec_doc') 
	and estado=1 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsc = false;
          $dsc_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($dsc )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "NO ES POSIBLE PROCESAR ESTE DOCUMENTO, LA FECHA PERTENECE A UN AÑO CONTABLE CERRADO";
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function servicio_compra_af ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice_serv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pro = array();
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
                        $ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pro = false;
          $ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($ds_pro );

	 
      $nm_select = "select articulo,total, subc from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_art = array();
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


			 
      $nm_select = "select cuenta_contable from detalle_activosfijos_tmovimiento where id_master =(select id 
			from relacion_tcuenta_tmovimiento where tipo_cuenta=(select cuenta from _tmp_orden_compra where id=$indice_serv) 
			and movimiento=$movimiento_ser ) and servicio_art=$art_id and (cuenta_contable <> 0 or 
			cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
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


			if(($variable_ser==6 or $variable_ser==177) and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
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

					$valor_iva=$dsconiva[0][0];
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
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

					$valor_iva=$dsconiva[0][0];
				}


			}

			if(($variable_ser==25 or $variable_ser==178) and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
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

					$valor_iva=$dssiniva[0][0];
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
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

					$valor_iva=$dssiniva[0][0];

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				if(!empty ($ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$ds_pro[$p][0];
						$vlr_pro=$ds_pro[$p][1];


						$vlrfinalpr=(round(($valor_iva*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));


						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sd = array();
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
                        $ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sd = false;
          $ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($serv_cuenta);
						$result_natu=$this->debito_credito($tipo_serv,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
													  $sedepr, $prov_ser, $id_mov_ser, $fuente_ser, $movimiento_ser, 1,$sub_cent,    												$tipo_asi_serv, $indice_serv,0, NULL,$variable_ser,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($serv_cuenta);
					$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
												  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc_n, 														$tipo_asi_serv,$indice_serv,0,NULL,$variable_ser,NULL,NULL,NULL,$valor_base);
				}

			}


		}


	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insertar_vehiculo_a_historial($vehiculo_1, $conductori_1, $estado_1, $kilometraje_1, $fecha_creacion_1, $observacion) {
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  

	$insert_table  = 'flota_vehiculos_historial';      
	$insert_fields = array(   
		'vehiculos_id' => "'$vehiculo_1'",
		'conductores_id' => "'$conductori_1'",
		'estados' => "'$estado_1'",
		'kilometrajes' => "'$kilometraje_1'",
		'fecha_inicio' => "'$fecha_creacion_1'",
		'observacion' => "'$observacion'",
		'usuario' => "'$this->sc_temp_usr_login'"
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
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function actualizar_historial_ultimo_vehiculo($vehiculo_id, $fecha_actual) {
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT id 
		FROM flota_vehiculos_historial 
		WHERE vehiculos_id = ".$vehiculo_id."
		ORDER BY id DESC
		LIMIT 1
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_historial = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_historial[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_historial = false;
          $ds_historial_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($ds_historial )) {
		
     $nm_select = "UPDATE flota_vehiculos_historial SET fecha_fin = '".$fecha_actual."' WHERE id = ".$ds_historial[0][0] ; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden, $desc_mov, $obser_mov, $f_doc, $f_movi, $f_vence=NULL, $movi_inv, $mov_ban=0,$tar=0,$id_notasprov=0,$sald=0){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	if($f_vence == NULL){
		$momento_actual_movp=date("Y-m-d");
	}else{
		$momento_actual_movp=$f_vence;	
	}


	$insert_table  = 'mov_proveedor';      
	$insert_fields = array(   
		'id_causacion' => "'$iden'", 
		'descripcion' => "'$desc_mov'",	
		'tipo' => "'$movi_inv'",
		'valor' => "'$total_cau'", 
		'fecha_documento' => "'$f_doc'", 
		'provee' => "'$proved'",
		'observacion' => "'$obser_mov'",
		'empresa_matriz' => "'$this->sc_temp_usr_empresa'",
		'fecha_vence' => "'$momento_actual_movp'",	
		'fecha_mov' => "'$f_movi'",
		'id_banco_mov' => "'$mov_ban'",
		'tarjeta' => "'$tar'",
		'doc_aux' => "'$id_notasprov'",	
		'saldo_anticipo' => "'$sald'",		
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
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$momento_actual_kardexaf=date('Y-m-d H:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardexaf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscaract = array();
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
	$graf=$dscaract[0][0];
	$sgraf=$dscaract[0][1];
	$maraf=$dscaract[0][2];

	$total_kardexaf=abs($cant_kardexaf*$valor_kardexaf);

	$insert_table_kardexaf  = 'existencia_x_cc_af';      
	$insert_fields__kardexaf = array(   
		'fecha' => "'$momento_actual_kardexaf'",
		'tipo_mov' => "'$tipo_mov_kardexaf'",
		'centro_costo' => "'$centro_kardexaf'",
		'articulos' => "'$art_kardexaf'",	
		'documento' => "'$docid_kardexaf'",
		'cantidad' => "'$cant_kardexaf'",	
		'valor_un' => "'$valor_kardexaf'",
		'total' => "'$total_kardexaf'",	
		'factura' => "'$factura_kardexaf'",
		'fechaopera' => "'$momento_actual_kardexaf'",	
		'usuario' => "'$usr_kardexaf'",	
		'matriz' => "'$emp_kardexaf'",
		'tipo_contabilidad' => "'$tipo_cont_kardexaf'",	
		'subcentro' => "'$subcentro_kardexaf'",	
		'observacion' => "'$observacion_kardexaf'",
		'grupo' => "'$graf'",
		'subgrupo' => "'$sgraf'",
		'marca' => "'$maraf'",
	);


	$insert_sql__kardexaf = 'INSERT INTO ' . $insert_table_kardexaf
		. ' ('   . implode(', ', array_keys($insert_fields__kardexaf))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields__kardexaf)) . ')';

	
     $nm_select = $insert_sql__kardexaf; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	 
      $nm_select = "select naturaleza from puc where CONCAT(cuenta_cmp,cuenta)  = $cta_in"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nat = array();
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
                        $ds_nat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nat = false;
          $ds_nat_erro = $this->Db->ErrorMsg();
      } 
;

	$nat=$ds_nat[0][0];

	return $nat;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_autorizacion,resp_autorizacion1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_an = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_an[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_an = false;
          $ds_an_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_an )){
		foreach($ds_an  as $value)
			$array_ivas[0] = $value[0];
		$array_ivas[1] = $value[1]; 
		$auto = implode(",", $array_ivas);

	}else{
		$auto='';
	}

	return $auto;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_dev,resp_dev1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_an = array();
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
                        $ds_an[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_an = false;
          $ds_an_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_an )){
		foreach($ds_an  as $value)
			$array_ivas[0] = $value[0];
		$array_ivas[1] = $value[1]; 
		$auto = implode(",", $array_ivas);

	}else{
		$auto='';
	}

	return $auto;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';


	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indiceret group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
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

	if(!empty ($ds_grup )){
		$contar=count($ds_grup );
		for($g=0;$g<$contar;$g++)
		{
			$grup_cau=$ds_grup[$g][0];
			 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo),(select base from 
		tipo_retenciones where id=retegrupo),retefuente_compras,retegrupo from grupo  where idgrupo=$grup_cau"; 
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
			if(!empty ($ds_grup ))
			{
				$ret=$ds_cuentas[0][0]/100;
				$baseret=$ds_cuentas[0][1];

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 
										where idcausacion=$indiceret and grupo_art=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrete = array();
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
					$total_rete=$base_gru*$ret;
					$cta_ret=$this->traer_cuenta_puc($ds_cuentas[0][2]);
					$observ_final=$observ_rete.' '."Retefuente del ".$ds_cuentas[0][0].'%';
					$result_natu=$this->debito_credito($tipo_ret,$total_rete);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecrete,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
												  $sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$subrete,$tipo_asi
												  ,$indiceret,NULL,$ds_cuentas[0][3],$caso,NULL,NULL,NULL,$base_gru);

				}

			}
		}
	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice_serv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pro = array();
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
                        $ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pro = false;
          $ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($ds_pro );

	 
      $nm_select = "select articulo,total, subc from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by  articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_art = array();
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


			 
      $nm_select = "select cuenta_contable from detalle_servicos_tmovimiento where id_master =(select id 
			from relacion_tcuenta_tmovimiento where tipo_cuenta=(select cuenta from _tmp_orden_compra where id=$indice_serv) 
			and movimiento=$movimiento_ser ) and servicio_art=$art_id and (cuenta_contable <> 0 or 
			cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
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


			if(($variable_ser==6 or $variable_ser==177) and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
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

					$valor_iva=$dsconiva[0][0];
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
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

					$valor_iva=$dsconiva[0][0];
				}


			}

			if(($variable_ser==25 or $variable_ser==178) and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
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

					$valor_iva=$dssiniva[0][0];
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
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

					$valor_iva=$dssiniva[0][0];

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				if(!empty ($ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$ds_pro[$p][0];
						$vlr_pro=$ds_pro[$p][1];


						$vlrfinalpr=(round(($valor_iva*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));


						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sd = array();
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
                        $ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sd = false;
          $ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($serv_cuenta);
						$result_natu=$this->debito_credito($tipo_serv,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
													  $sedepr, $prov_ser, $id_mov_ser, $fuente_ser, $movimiento_ser, 1,$sub_cent,    												$tipo_asi_serv, $indice_serv,0, NULL,$variable_ser,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($serv_cuenta);
					$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
												  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc_n, 														$tipo_asi_serv,$indice_serv,0,NULL,$variable_ser,NULL,NULL,NULL,$valor_base);
				}

			}


		}


	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc1 , $fecha_grupo, $indice,
								 $bandera_gastos,$bandera_edit){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pro = array();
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
                        $ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pro = false;
          $ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($ds_pro );

	 
      $nm_select = "SELECT exento_iva FROM proveedores where idproveedores=(select proveedorid from _tmp_orden_compra 
	where id=$indice)"; 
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
	$resuliva=$dsiva[0][0]; 

	 
      $nm_select = "select d.grupo_art from _tmp_detalle_orden_compra as d where d.idcausacion=$indice group by d.grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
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

		$basegra=0;
		$por_base=0;
		$tipo_grupo=0;
		$valor_iva=0;
		$grup=$ds_grup[$g][0];

		 
      $nm_select = "select base_grav_sinflecomp,(select porcentaje from tabla_iva 
			where id=iva_compra),grupo_tipo,iva_compra,base_gastos_compra from grupo where idgrupo=$grup"; 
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

		$basegra=$ds_cuentas[0][0];	
		$por_base=$ds_cuentas[0][1];
		$tipo_grupo=$ds_cuentas[0][2];
		$ivacompras=$ds_cuentas[0][3];
		$grupo_gastos_new=$ds_cuentas[0][4];



		if($bandera_gastos==1){
			if($grupo_gastos_new > 0){
				 
      $nm_select = "select base_grav_sinflecomp,(select porcentaje from tabla_iva 
              where id=iva_compra),grupo_tipo,iva_compra from grupo where idgrupo=$grupo_gastos_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_new = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_new[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_new = false;
          $ds_new_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($ds_new )){
					$basegra=$ds_new[0][0];	
					$por_base=$ds_new[0][1];
					$tipo_grupo=$ds_new[0][2];
					$ivacompras=$ds_new[0][3];
				}
			}
		}





		if(($variable_case==6 or $variable_case==177) and $por_base > 0)
		{

			if($resuliva==2){

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice and iva>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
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
			else{

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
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


		}

		if(($variable_case==25 or $variable_case==178)  and $por_base == 0)
		{

			if($resuliva==2){
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and iva=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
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



			}else{
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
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
		}

		if($por_base > 0){
			$valor_base=0;
		}
		else{
			$valor_base=$valor_iva;
		}

		if($basegra > 0)
		{
			if(!empty ($ds_pro )){
				for($p=0;$p<$contarpr;$p++){
					$sub_cent=$ds_pro[$p][0];
					$vlr_pro=$ds_pro[$p][1];


					$vlrfinalpr=(round(($valor_iva*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));


					 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sd = array();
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
                        $ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sd = false;
          $ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
					$sedepr=$ds_sd[0][0];


					$cta_con=$this->traer_cuenta_puc($basegra);


					$result_natu=$this->debito_credito($tipo_con,$vlrfinalpr);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
												  $sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																$sub_cent,$tipo_asi,$indice,0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);

				}

			}else{	

				$cta_con=$this->traer_cuenta_puc($basegra);
				if($bandera_edit==1){
					 
      $nm_select = "SELECT cuenta_asi, caso, idpuc_cta FROM asientos_detalles_formularios 
						WHERE maestro_asi=$indice and idformulario_asi=1 and bandera_act=1 and caso=$variable_case"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsct = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsct[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsct = false;
          $dsct_erro = $this->Db->ErrorMsg();
      } 
;
					if(!empty($dsct )){
						$cta_con=$dsct[0][0];
					}
				}


				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc1,$tipo_asi,$indice,
											  0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);
			}

		}else{

			if($tipo_grupo==3 or $tipo_grupo==4)
			{
				switch ($tipo_grupo){
					case 3:		
						$this->servicio_compra($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
										$id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc1,
										$fecha_grupo,$indice,$ivacompras);
						break;
					case 4:
						$this->servicio_compra_af($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
										   $id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc1,
										   $fecha_grupo,$indice,$ivacompras);
						break;

				}
			}else{
				if(!empty ($ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$ds_pro[$p][0];
						$vlr_pro=$ds_pro[$p][1];


						$vlrfinalpr=(round(($vlr_pro*($valor_iva/100)), 4, PHP_ROUND_HALF_ODD));


						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sd = array();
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
                        $ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sd = false;
          $ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($basegra);
						$result_natu=$this->debito_credito($tipo_con,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
													  $sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																$sub_cent,$tipo_asi,$indice,0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($cta_dafault);
					$result_natu=$this->debito_credito($tipo_con,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
												  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc1,$tipo_asi,$indice,
												  0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);
				}
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0,$pror, $bandera_gastos_iva,
							 $bandera_editar){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indicec group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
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
	$tot_iva=0;	

	for($g=0;$g<$contar;$g++){
		$grup=$ds_grup[$g][0];
		 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_compra), iva_compra, 					base_gastos_compra  
		from grupo where idgrupo=$grup"; 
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
		$porivac=($ds_cuentas[0][1]/100);
		$por_concepto=$ds_cuentas[0][1];
		$grupo_gastos_new=$ds_cuentas[0][3];

		if($bandera_gastos_iva==1){

			 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_compra), iva_compra  
			from grupo where idgrupo=$grupo_gastos_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas_new = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cuentas_new[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuentas_new = false;
          $ds_cuentas_new_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($ds_cuentas_new )){
				$iva_comp=$ds_cuentas_new[0][0];
				$porivac=($ds_cuentas_new[0][1]/100);
				$por_concepto=$ds_cuentas_new[0][1];
			}

		}

		 
      $nm_select = "select  COALESCE((SUM((recibida*valor)-dscto)*$porivac),0),COALESCE(SUM((recibida*valor)-dscto),0)
		from _tmp_detalle_orden_compra 	where idcausacion=$indicec and  grupo_art=$grup"; 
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
		if($pror==0)

			$tot_iva=$ds_ivagru[0][0];
		else{

			 
      $nm_select = "select valor from _tmp_prorratear where id_causa=$indicec"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pro = array();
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
                        $ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pro = false;
          $ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty ($ds_pro )){
				$contarpror=count($ds_pro );
				for($p=0;$p<$contarpror;$p++){
					$porv=$ds_pro[$p][0];
					$tot_iva=$tot_iva+(round(($ds_ivagru[0][0]*($porv/100)), 4, PHP_ROUND_HALF_ODD));

				}
			}
		}

		$base_iva=$ds_ivagru[0][1];

		if($iva_comp > 0){
			$cta_ivag=$this->traer_cuenta_puc($iva_comp);
			if($bandera_editar == 1){
				 
      $nm_select = "SELECT cuenta_asi FROM asientos_detalles_formularios WHERE maestro_asi=$indicec 
				and idformulario_asi=1 and bandera_act=1 and caso=$caso"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsct = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsct[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsct = false;
          $dsct_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($dsct )){
					$cta_ivag=$dsct[0][0];
				}

			}

			$observ_finalivag=$observ_ivag.' '."IVA del ".$por_concepto.'%';
			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fec_ivag,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $ds_cuentas[0][2],NULL,$caso,NULL,NULL,NULL,$base_iva);



		}else{


			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fec_ivag,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $ds_cuentas[0][2],NULL,$caso,NULL,NULL,NULL,$base_iva);

		}


		$tot_iva=0;
		$iva_comp=0;
		$por_concepto=0;
		$grupo_gastos_new=0;
	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= (($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= (($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	 
      $nm_select = "select porcentaje,cta_contable,base from tipo_retenciones where id=$id_conceptorete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retetabla = array();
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
                        $ds_retetabla[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retetabla = false;
          $ds_retetabla_erro = $this->Db->ErrorMsg();
      } 
;

	$porcentaje_rete=$ds_retetabla[0][0];
	$cta_reteid=$ds_retetabla[0][1];
	$base_reteid=$ds_retetabla[0][2];

	return array($porcentaje_rete,$cta_reteid,$base_reteid);
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	 
      $nm_select = "select porcentaje,cta_contable from tabla_iva where id=$id_concept"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivatabla = array();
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
                        $ds_ivatabla[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivatabla = false;
          $ds_ivatabla_erro = $this->Db->ErrorMsg();
      } 
;

	$porcentaje_iva=$ds_ivatabla[0][0];
	$cta_ivaid=$ds_ivatabla[0][1];

	return array($porcentaje_iva,$cta_ivaid);
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	
     $nm_select = "UPDATE cuentas_bancarias SET saldo=saldo+$valor_act WHERE id_cuenta=$cuenta_banc"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	$total_rete=0;

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$causa group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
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


	if(!empty ($ds_grup ))
	{
		for($g=0;$g<$contar;$g++)
		{
			$grup_cau=$ds_grup[$g][0];
			 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo),
			(select base from tipo_retenciones where id=retegrupo) from grupo where idgrupo=$grup_cau"; 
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
			$ret=$ds_cuentas[0][0]/100;
			$baseret=$ds_cuentas[0][1];

			 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$causa and grupo_art=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrete = array();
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


			if($baseret > 0){
				if($base_gru >= $baseret )
					$total_rete=$total_rete+($base_gru*$ret);
			}

		}
	}
	else
	{

		$total_rete=0;
	}


	return $total_rete;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select dscto,cod_provee,codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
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

	$contador=count($ds );

	if(!empty ($ds ))
	{
		for($p=0;$p<$contador;$p++){

			$descuento=$ds[$p][0];		
			$cod_proveedor=$ds[$p][1];		
			$cod_artiprov=$ds[$p][2];		


			 
      $nm_select = "select valor,proveedor,cod from lista_precios where proveedor=$cod_prov and cod ='$cod_artiprov' and valor >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsprov = array();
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
                        $dsprov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsprov = false;
          $dsprov_erro = $this->Db->ErrorMsg();
      } 
;

			if(!empty ($dsprov )){

				$val=$dsprov[0][0];	

				$resultado=round(($val*$descuento)/100);


				$valor_minimo[$p]=$val-$resultado;

				$razon_prov[$p]=$dsprov[0][1];


				$codigo[$p]=$dsprov[0][2];	
			}


		}
	}


	$c= min($valor_minimo);

	$clave = array_search($c, $valor_minimo); 

	$idp=$razon_prov[$clave];	

	$cod_art=$codigo[$clave];	

	if($cod_art <> NULL)
	{
		$cod_art=$cod_art;
	}
	else
	{
		 
      $nm_select = "select codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov 
			order by id_artp ASC limit 1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_prim = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_prim[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_prim = false;
          $ds_prim_erro = $this->Db->ErrorMsg();
      } 
;
		$cod_art=$ds_prim[0][0];
	}





	return $cod_art;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo, $centrox, $tipo_venta = 1, $promocion_id = 0){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		
		$condi_prom_id = !empty($promocion_id) ? "p.id = $promocion_id AND" : "";

		 
      $nm_select = "
			SELECT 
				p.id,
				p.descripcion,
				p.tipo_promocion,
				p.valor,
				p.dias,
				p.fecha_final,
				p.hora_final,
				p.tip_promo, 
				d.valor,
				d.arts 
			FROM 
				promociones_detalle d 
				JOIN promociones p ON p.id = d.id_pro 
			WHERE 
				$condi_prom_id d.articulo = $idarti AND 
				p.estado = 1 AND 
				FIND_IN_SET('$centrox', p.sede) > 0 AND 
				INSTR(p.dias, '$dia') > 0 AND 
				'$fecha_actual' >= p.fecha_inicio AND 
				'$fecha_actual' <= p.fecha_final AND 
				TIME_TO_SEC(TIMEDIFF(p.hora_final, '$hora_actual')) > 0 AND
				p.tipo_venta IN (1, $tipo_venta)
			ORDER BY p.fecha_final, p.hora_final ASC
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $promos_arti = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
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
					"arts" => $promo_obj[9]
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function art_fidelizacion($prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	$aux = ($ope == 'B') ? " FIND_IN_SET($idarti,d.arts)>0 " : " d.articulo = $idarti ";
	if($idarti != 0){

		 
      $nm_select = "SELECT p.id,p.descripcion,p.tipo_promocion,p.valor,p.dias,p.fecha_final,p.hora_final,p.tip_promo, 
		d.valor,d.arts,p.vence,d.articulo FROM promociones_detalle d join promociones p on(p.id=d.id_pro) WHERE p.tip_promo=6 AND $aux AND p.estado = 1 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
	$insert_table_det  = 'asientos_detalles_formularios';      
	$insert_fields_det = array(   
		'maestro_asi' => "'$maestro_det'",
		'idformulario_asi' => "'$formulario_det'",	
		'cuenta_asi' => "'$cuenta_det'",
		'debito_asi' => "'$debito_det'",
		'credito_asi' => "'$credito_det'",

	);


	$insert_sql_det = 'INSERT INTO ' . $insert_table_det
		. ' ('   . implode(', ', array_keys($insert_fields_det))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields_det)) . ')';

	
     $nm_select = $insert_sql_det; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  


	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select id_inv,costo_promedioinv from inv_costopromedio where art=$cauarticulo_libinternadev and costo_promedioinv >= 0 and
	ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsinv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv = false;
          $dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($dsinv )){

		$inv_id_libinterna=$dsinv[0][0];
		 
      $nm_select = "SELECT cantidad FROM exist_cc_consolidado WHERE centro_costo=$sede_libinternadev and
		articulo=$cauarticulo_libinternadev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_bc = array();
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
                        $ds_bc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_bc = false;
          $ds_bc_erro = $this->Db->ErrorMsg();
      } 
;

		$cant_antigua_libinterna=$ds_bc[0][0]-$cantidad_1_libinternadev;
		$valor_antiguo_libinterna=$dsinv[0][1];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;
		$cantidades_inv_libinterna = ($cantidades_inv_libinterna <= 0) ? 1 : $cantidades_inv_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/ 	$cantidades_inv_libinterna);

		if(($ds_bc[0][0]-$cantidad_1_libinternadev) >= 0){
			
     $nm_select = "UPDATE inv_costopromedio SET fecha='$momento_inv', cantidad_saldo=$cant_antigua_libinterna, 							c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, cantidad_nueva=$cantidad_1_libinternadev, 			c_nuevo=$valorinv_inicial_libinternadev, total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna,  			costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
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
			
     $nm_select = "UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=0,c_saldo=0,total_saldop=0, 			cantidad_nueva=$cantidad_1_libinternadev,c_nuevo=$valorinv_inicial_libinternadev,total_nuevop=$total_nuevo_libinterna, 			total_unidades=$cantidad_1_libinternadev,costo_promedioinv=$valorinv_inicial_libinternadev  			WHERE id_inv=$inv_id_libinterna"; 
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

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinterna,				$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,
										$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinternadev,
										$tipocontabilidad_libinternadev); 

	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
	if($indice_puc >0){
		 
      $nm_select = "select concat(cuenta_cmp,cuenta) from puc where id_puc=$indice_puc"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	

	$res_df = [];
	 
      $nm_select = "SELECT FM.id_formulario, (SELECT F.formulario FROM tipo_formularios as F WHERE F.id=FM.id_formulario), FM.id_fuente, FM.id_mov,(SELECT count(FP.id_pref) FROM tipo_formulario_prefijo as FP WHERE FP.id_formulario=FM.id_formulario),(SELECT count(I.movimiento) FROM relacion_tcuenta_tmovimiento as I WHERE I.movimiento = FM.id_formulario) FROM tipo_formulario_maestro as FM WHERE FM.id_formulario=$id_form"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$detalles_form = $this->detalles_formulario($id_formulario);
	$template_alert = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	$mensaje_pref = "";
	$mensaje_int = "";

	if($detalles_form["existe"] == true){

		 
      $nm_select = "SELECT nombre FROM movimientos_inventario WHERE id_mov=".$detalles_form["movimiento"]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $lib_ds_nommov = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $lib_ds_nommov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $lib_ds_nommov = false;
          $lib_ds_nommov_erro = $this->Db->ErrorMsg();
      } 
;
		$nom_mov = (!empty($lib_ds_nommov[0][0])) ? $lib_ds_nommov[0][0] : 0 ;

		if($detalles_form["num_prefijos"] == 0){	
			$mensaje_pref = '<li>NO SE ENCONTRARON TIPOS DE MOVIMIENTOS <strong>(PREFIJOS)</strong> REGISTRADOS, HASTA AHORA SOLO CUENTA CON EL TIPO DE MOVIMIENTO POR DEFECTO <strong>('.$nom_mov.')</strong> CONFIGURADO PARA ESTE FORMULARIO.<li>';
		}

		if($detalles_form["num_interfaz"] == 0){
			$mensaje_int = '<li>NO SE ENCONTRARON INTERFACES CONTABLES CONFIGURADOS PARA ESTE FORMULARIO.</li>';
		}

		if(!empty($mensaje_int) || !empty($mensaje_pref) ){
			echo str_replace("#mensaje#","<ul>".$mensaje_pref."".$mensaje_int."</ul>",$template_alert);
		}

	}else{
		echo str_replace("#mensaje#","<ul><li>ESTE FORMULARIO NO TIENE NINGUNA FUENTE CONTABLE ASIGNADA</li></ul>",$template_alert);
	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$insert_table_inv_cpinterno  = 'inv_costopromedio';      
	$insert_fields_inv_cpinterno = array(   
		'fecha' => "'$fecha_inv_cpinterno'",
		'art' => "'$articuloinv_cpinterno'",
		'ccosto' => "'$sedesinv_cpinterno'",
		'cantidad_saldo' => "'$c_antiguo_cpinterno'",
		'c_saldo' => "'$v_antiguo_cpinterno'",	
		'total_saldop' => "'$t_antiguo_cpinterno'",
		'cantidad_nueva' => "'$cantidadinv_cpinterno'",
		'c_nuevo' => "'$costoinv_cpinterno'",
		'total_nuevop' => "'$t_nuevo_cpinterno'",
		'total_unidades' => "'$c_inv_cpinterno'",
		'costo_promedioinv' => "'$cp_cpinterno'",	
		'idinventarioini' => "'$invini_cpinterno'",
		'tipo_contabilidad' => "'$tipo_cont_cpinterno'",	
	);


	$insert_sql_inv_cpinterno = 'INSERT INTO ' . $insert_table_inv_cpinterno
		. ' ('   . implode(', ', array_keys($insert_fields_inv_cpinterno))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields_inv_cpinterno)) . ')';

	
     $nm_select = $insert_sql_inv_cpinterno; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna,$precioventa=0){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and costo_promedioinv>=0 and ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsinv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv = false;
          $dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($dsinv )){

		$inv_id_libinterna=$dsinv[0][0];
		 
      $nm_select = "SELECT `cantidad` FROM `exist_cc_consolidado` WHERE `centro_costo`=$sede_libinterna and 			`articulo`=$cauarticulo_libinterna"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_bc = array();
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
                        $ds_bc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_bc = false;
          $ds_bc_erro = $this->Db->ErrorMsg();
      } 
;
		$cant_antigua_libinterna=$ds_bc[0][0]-$cantidad_1_libinterna;
		$valor_antiguo_libinterna=$dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;
		$cantidades_inv_libinterna = ($cantidades_inv_libinterna <= 0) ? 1 : $cantidades_inv_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		

		if(($ds_bc[0][0]-$cantidad_1_libinterna) >= 0){

			
     $nm_select = "UPDATE inv_costopromedio SET fecha='$momento_inv', cantidad_saldo=$cant_antigua_libinterna, 			c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, cantidad_nueva=$cantidad_1_libinterna, 			c_nuevo=$valorinv_inicial_libinterna, total_nuevop=$total_nuevo_libinterna,total_unidades=$cantidades_inv_libinterna, 			costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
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
			
     $nm_select = "UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=0,c_saldo=0,total_saldop=0, 			cantidad_nueva=$cantidad_1_libinterna,c_nuevo=$valorinv_inicial_libinterna,total_nuevop=$total_nuevo_libinterna, 			total_unidades=$cantidad_1_libinterna,costo_promedioinv=$valorinv_inicial_libinterna  			WHERE id_inv=$inv_id_libinterna"; 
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

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 

	}

	if($tipocontabilidad_libinterna==1 and $precioventa==0){
		$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
			existencia_x_cc where articulos =$cant_art_pro and  tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cant_verifica = array();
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
                        $ds_cant_verifica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cant_verifica = false;
          $ds_cant_verifica_erro = $this->Db->ErrorMsg();
      } 
;

	$cant_total_art=$ds_cant_verifica[0][0];

	 
      $nm_select = "select COALESCE(valor_un,0) FROM existencia_x_cc WHERE articulos = $cant_art_pro 
		and tipo_contabilidad=1 order by id_existe DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsult_costo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsult_costo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsult_costo = false;
          $dsult_costo_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($dsult_costo )){
		$ultimov=$dsult_costo[0][0];
	}
	else{
		$ultimov=0;
	}

	
     $nm_select = "UPDATE articulo SET cantidad=$cant_total_art,ultimo_costo=$ultimov  WHERE idarticulo =$cant_art_pro"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='',$fechaop=NULL,$valor_new_niff=0, $mmedida=0, $c_mmedida=0, $atributo_id = 0)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$momento_actual_kardex=date('Y-m-d H:i:s');
	if($fechaop==NULL){
		$fechaop=$momento_actual_kardex;
	}


	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardex"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscaract = array();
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

	$total_kardex=abs($cant_kardex*$valor_kardex);
	$total_new_niff=abs($cant_kardex*$valor_new_niff);

	$insert_table_kardex  = 'existencia_x_cc';      
	$insert_fields__kardex = array(   
		'fecha' => "'$fechaop'",
		'tipo_mov' => "'$tipo_mov_kardex'",
		'centro_costo' => "'$centro_kardex'",
		'articulos' => "'$art_kardex'",	
		'documento' => "'$docid_kardex'",
		'cantidad' => "'$cant_kardex'",	
		'valor_un' => "'$valor_kardex'",
		'total' => "'$total_kardex'",	
		'factura' => "'$factura_kardex'",
		'fechaopera' => "'$momento_actual_kardex'",	
		'usuario' => "'$usr_kardex'",	
		'matriz' => "'$emp_kardex'",
		'tipo_contabilidad' => "'$tipo_cont_kardex'",	
		'subcentro' => "'$subcentro_kardex'",	
		'observacion' => "'$observacion_kardex'",
		'grupo' => "'$gr'",
		'subgrupo' => "'$sgr'",
		'marca' => "'$mar'",
		'valor_un_niff' => "'$valor_new_niff'",
		'total_niff' => "'$total_new_niff'",
		'uni_med' => "'$mmedida'",
		'cant_uni_med' => "'$c_mmedida'",
		'atributo_id' => "'$atributo_id'"
	);


	$insert_sql__kardex = 'INSERT INTO ' . $insert_table_kardex
		. ' ('   . implode(', ', array_keys($insert_fields__kardex))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields__kardex)) . ')';

	
     $nm_select = $insert_sql__kardex; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
	 
      $nm_select = "select id_inv,total_unidades from inv_costopromedio where art=$cauarticulo and ccosto=$sede and 					tipo_contabilidad = $libro_cont order by id_inv DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsinv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv = false;
          $dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($dsinv ))
	{
		$inv_id=$dsinv[0][0];

		 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
				existencia_x_cc where articulos =$cauarticulo and  tipo_contabilidad=$libro_cont and centro_costo=$sede"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cant_cp = array();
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
                        $ds_cant_cp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cant_cp = false;
          $ds_cant_cp_erro = $this->Db->ErrorMsg();
      } 
;

		$cant_total_art=$ds_cant_cp[0][0];

		
     $nm_select = "UPDATE inv_costopromedio SET total_unidades=$cant_total_art WHERE id_inv = $inv_id"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	


	$obj_consecutivo = [];
	$log_errores = "";
	$paramm = null;
	$si_no = 0;

	$obj_consecutivo["con_prefijo"] = 'ok';

	 
      $nm_select = "Select concat(id_formulario,prefijo,fuente_con) AS id, (select nombre from movimientos_inventario where 
	id_mov = $mov_inve), coalesce(fuente_con,0),id_pref,consecutivo, prefijo FROM tipo_formulario_prefijo WHERE 
	id_formulario=$formulario and subcentro=$subcen and mov_inventario=$mov_inve limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_conse = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_conse[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_conse = false;
          $ds_conse_erro = $this->Db->ErrorMsg();
      } 
;
	$paramm = $ds_conse ;
	if(empty($ds_conse )){
		 
      $nm_select = "Select concat(id_formulario,prefijo,fuente_con) AS id,(select nombre from movimientos_inventario 
		where id_mov = $mov_inve), coalesce(fuente_con,0),id_pref,consecutivo, prefijo FROM tipo_formulario_prefijo WHERE 
		id_formulario=$formulario and subcentro=$subcen and mov_inventario=0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_consedos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_consedos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_consedos = false;
          $ds_consedos_erro = $this->Db->ErrorMsg();
      } 
;
		$paramm = $ds_consedos ;
		if(empty($ds_consedos )){
			$obj_consecutivo["con_prefijo"] = 'ko';
			$si_no = 1;
			 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form 
			where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto='')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_consetres = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_consetres[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_consetres = false;
          $ds_consetres_erro = $this->Db->ErrorMsg();
      } 
;
			$paramm = $ds_consetres ;
		}
	}


	if(!empty($paramm)){

		$obj_consecutivo["mov_dinamico"] = $paramm[0][0];
		$obj_consecutivo["descripcion"] = $paramm[0][1];
		$obj_consecutivo["fuente_contable"] = $paramm[0][2];
		$obj_consecutivo["formulario"] = $formulario;
		$obj_consecutivo["mov_inventario"] = $mov_inve;
		$obj_consecutivo["subcentro"] = $subcen;


		if(!empty($paramm[0][2])){
			if($si_no==1){
				 
      $nm_select = "SELECT prefijo,consecutivo FROM fuentes_contables WHERE id=".$paramm[0][2]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_conseff = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_conseff[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_conseff = false;
          $ds_conseff_erro = $this->Db->ErrorMsg();
      } 
;
				$obj_consecutivo["conse_actual"] = (int)$ds_conseff[0][1];
				$obj_consecutivo["estado"] = "ok";
				$obj_consecutivo["prefijo"] = (!empty($ds_conseff[0][0])) ? $ds_conseff[0][0] : '';
			}else{
				$obj_consecutivo["prefijo"] = $paramm[0][5];
				$obj_consecutivo["id_pref"] = $paramm[0][3];
				$obj_consecutivo["conse_actual"] = $paramm[0][4];
				$obj_consecutivo["estado"] = "ok";
			}
		}else{
			$log_errores .= "El movimiento no tiene fuente contable.";
			$obj_consecutivo["estado"] = "error";
		}

	}else{
		$log_errores .= "No se encontró movimiento dinámico. para formulario=$formulario, movinve=$mov_inve, subcen=$subcen";
		$obj_consecutivo["estado"] = "error";
	}

	if($log_errores != ""){
		$obj_consecutivo["errores"] = $log_errores;
	}

	return $obj_consecutivo;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$realizado = false;
	if($objconse != null){
		if($objconse["con_prefijo"] == 'ko'){
			
     $nm_select = "UPDATE fuentes_contables SET consecutivo=consecutivo + 1 WHERE id=".$objconse["fuente_contable"]; 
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
			
     $nm_select = "UPDATE tipo_formulario_prefijo SET consecutivo=consecutivo + 1 WHERE id_pref=".$objconse["id_pref"]; 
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
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $consecutivo_pref = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $consecutivo_pref[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $consecutivo_pref = false;
          $consecutivo_pref_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($consecutivo_pref )){
		$res_conse["tipo"] = "prefijo";
		$res_conse["prefijo"] = $consecutivo_pref[0][0];
		$res_conse["consecutivo"] = $consecutivo_pref[0][1];
		$res_conse["fuente"] = (!empty($consecutivo_pref[0][4])) ? $consecutivo_pref[0][4] : $consecutivo_pref[0][2];
		$res_conse["movimiento"] = $consecutivo_pref[0][3];
	}else{
		$res_conse = null;
	}
	return $res_conse;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$res_conse = [];
	if($movimiento_lib != 0){
		 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib),mov_inventario FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario_lib and mov_inventario=$movimiento_lib)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $consecutivo_pref = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $consecutivo_pref[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $consecutivo_pref = false;
          $consecutivo_pref_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($consecutivo_pref[0][0])){
			$res_conse["tipo"] = "prefijo";
			$res_conse["prefijo"] = $consecutivo_pref[0][0];
			$res_conse["consecutivo"] = $consecutivo_pref[0][1];
			$res_conse["fuente"] = $consecutivo_pref[0][2];
			$res_conse["movimiento"] = $consecutivo_pref[0][3];
		}
	}else{
		 
      $nm_select = "SELECT (SELECT consecutivo FROM fuentes_contables WHERE id=id_fuente), id_fuente, id_mov FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $consecutivo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $consecutivo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $consecutivo = false;
          $consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($consecutivo )){
			$res_conse["tipo"] = "general";
			$res_conse["consecutivo"] = $consecutivo[0][0];
			$res_conse["fuente"] = $consecutivo[0][1];
			$res_conse["movimiento"] = $consecutivo[0][2];
		}else{
			$res_conse = null;
		}
	}
	return $res_conse;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	if($tipo == "general"){
		$sql_update = "UPDATE fuentes_contables SET consecutivo = $nuevo_id WHERE id=(SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario)";
	}else{
		$sql_update = "UPDATE tipo_formulario_prefijo SET consecutivo = $nuevo_id WHERE (id_formulario=$formulario and prefijo='$fuente_pref')";
	}
	
     $nm_select = $sql_update; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id = 
		(select otros_imp_ventas from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  


	$insert_table  = 'trazabilidad_seriales';      
	$insert_fields = array(   
		'serial' => "'$cod'",
		'articulo' => "'$art'",
		'fecha_mov' => "'$momento'",
		'usuario' => "'$user'",
		'tipo_mov' => "'$tmov'",
		'nombre_articulo' => "'$nomart'",
		'centro_costo' => "'$centroc'",
		'matriz' => "'$empres'",
		'documento' => "'$numdoc'",
		'observacion' => "'$texto'",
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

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
		$result_res["parametro_cont"] = $ds_resolid[0][17];
		$result_res["es_pos_electronico"] = !empty($ds_resolid[0][20]) ? $ds_resolid[0][20] : 0;

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	
     $nm_select = "UPDATE factura_parametros SET consecutivo=$newconse WHERE id_factp=$id_resol"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$sql_resol = "select * from factura_parametros where idcentrocosto=$centroc and movimiento in($mov,99)";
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
		$result_res["vencida_conse"] = ($conse_actual > $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["conse_actual"] = $conse_actual = $ds_resolid[0][5];
		$result_res["prefijo"] = $ds_resolid[0][2];
		$result_res["centro_costo"] = $ds_resolid[0][1];
		$result_res["observacion"] = $ds_resolid[0][9];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	if($idresol == null){
		$sql_resol = "select * from factura_parametros where idcentrocosto=$centrocosto and CURDATE()<=fecha_vence and movimiento in #list_in#";
	}else{
		$sql_resol = "select * from factura_parametros where idcentrocosto=$centrocosto and CURDATE()<=fecha_vence and movimiento in #list_in# and id_factp <> $idresol";
	}

	if($mov == 99){
		$sql_resol = str_replace("#list_in#","(5,6)",$sql_resol);
	}else{
		$sql_resol = str_replace("#list_in#","($mov,99)",$sql_resol);
	}

	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_resol = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_resol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_resol = false;
          $ds_resol_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_resol )){

		$pre=$ds_resol[0][2];
		$consecutivo=$ds_resol[0][5]+1;
		$final=$ds_resol[0][7];
		$identifica=$ds_resol[0][0];

		if($consecutivo>$final){

			$response = false;

		}else{
			$response = true;
		}

	}else{
		$response = false;
	}

	return $response;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from factura_parametros where idcentrocosto=$centro_c and CURDATE()<=fecha_vence and 						movimiento in ($mov,99)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from factura_parametros where idcentrocosto=$centro_c and CURDATE()<=fecha_vence and 						movimiento in ($mov,99)"; 
      }
      else
      { 
          $nm_select = "select * from factura_parametros where idcentrocosto=$centro_c and CURDATE()<=fecha_vence and 						movimiento in ($mov,99)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[22] = str_replace(',', '.', $SCrx->fields[22]);
                 $SCrx->fields[23] = str_replace(',', '.', $SCrx->fields[23]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[21] = (strpos(strtolower($SCrx->fields[21]), "e")) ? (float)$SCrx->fields[21] : $SCrx->fields[21];
                 $SCrx->fields[21] = (string)$SCrx->fields[21];
                 $SCrx->fields[22] = (strpos(strtolower($SCrx->fields[22]), "e")) ? (float)$SCrx->fields[22] : $SCrx->fields[22];
                 $SCrx->fields[22] = (string)$SCrx->fields[22];
                 $SCrx->fields[23] = (strpos(strtolower($SCrx->fields[23]), "e")) ? (float)$SCrx->fields[23] : $SCrx->fields[23];
                 $SCrx->fields[23] = (string)$SCrx->fields[23];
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

	if(!empty($ds ))
	{
		$pre=$ds[0][2];
		$consecutivo=$ds[0][5]+1;
		$final=$ds[0][7];
		$identifica=$ds[0][0];

		if($consecutivo>$final)
		{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No exite facturación vigente por consecutivo excedido";
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
$pre="";
			$consecutivo="";
		}



	}
	else
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No exite facturación vigente";
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}

	return array ($pre,$consecutivo,$identifica);
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$response = false;
	if($mov != null){
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM factura_parametros WHERE (movimiento in($mov,99) and idcentrocosto=$cc)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM factura_parametros WHERE (movimiento in($mov,99) and idcentrocosto=$cc)"; 
      }
      else
      { 
          $nm_select = "SELECT * FROM factura_parametros WHERE (movimiento in($mov,99) and idcentrocosto=$cc)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_valido = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[22] = str_replace(',', '.', $SCrx->fields[22]);
                 $SCrx->fields[23] = str_replace(',', '.', $SCrx->fields[23]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[21] = (strpos(strtolower($SCrx->fields[21]), "e")) ? (float)$SCrx->fields[21] : $SCrx->fields[21];
                 $SCrx->fields[21] = (string)$SCrx->fields[21];
                 $SCrx->fields[22] = (strpos(strtolower($SCrx->fields[22]), "e")) ? (float)$SCrx->fields[22] : $SCrx->fields[22];
                 $SCrx->fields[22] = (string)$SCrx->fields[22];
                 $SCrx->fields[23] = (strpos(strtolower($SCrx->fields[23]), "e")) ? (float)$SCrx->fields[23] : $SCrx->fields[23];
                 $SCrx->fields[23] = (string)$SCrx->fields[23];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_valido[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_valido = false;
          $ds_valido_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($ds_valido )){
			$response = true;
		}
	}
	return $response;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0),(select nombre from articulo where idarticulo=$art_pro) FROM 
			existencia_x_cc where articulos =$art_pro and centro_costo=	$centro_verifica and tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsverifica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsverifica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsverifica = false;
          $dsverifica_erro = $this->Db->ErrorMsg();
      } 
;

	$total_verifica = $dsverifica[0][0];
	$nom_verifica= $dsverifica[0][1];
	$resultado_ex = array($total_verifica,$nom_verifica);

	return $resultado_ex;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select redondear,calculo_rent from empresa  where codigoempresa=(SELECT idmatriz FROM centrocostos 
	WHERE codigoempresa=$centro)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_redon = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_redon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_redon = false;
          $ds_redon_erro = $this->Db->ErrorMsg();
      } 
;
	$vr_red=$ds_redon[0][0];
	$calc_renta_1=$ds_redon[0][1];


	 
      $nm_select = "SELECT grupo,  inc_porcentaje, inc_valor, sobretasa FROM articulo WHERE idarticulo=$idproducto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsg = array();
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsg = false;
          $dsg_erro = $this->Db->ErrorMsg();
      } 
;
	$grupo_articulo=$dsg[0][0];

	$calcular_imp=$this->calcular_inc_otro_imp_lib($grupo_articulo);



	 
      $nm_select = "select 
					c.utilidad,
					c.id,
					c.automatico,
					c.un_medida,
					COALESCE((SELECT if(f.cantidad >0 , f.cantidad,1)  FROM articulo_presenta AS f
 					WHERE f.arti_id=$idproducto AND f.un_medida IN  (c.un_medida) ),1) AS cant_p
 					from lista_precios_venta as c 
					where c.id_articulo=$idproducto and c.centro_costo=$centro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsutil = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsutil[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsutil = false;
          $dsutil_erro = $this->Db->ErrorMsg();
      } 
;

	$contar_precio=count($dsutil );
	for($u=0;$u<$contar_precio;$u++){
		$auto=$dsutil[$u][2];
		$canti_presenta=$dsutil[$u][4];


		$porivac2=($dsg[0][1])*$calcular_imp[0];
		$dinimp=($dsg[0][2]*$calcular_imp[0])*$canti_presenta;
		$dinimp2=($dsg[0][3]*$calcular_imp[1])*$canti_presenta;


		if($auto==1)
		{

			if(!empty ($dsutil ))
			{
				$util=$dsutil[$u][0];
				$identifica=$dsutil[$u][1];

				$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

				if($calc_renta_1==1){

					$valor_utilidad=((($costo_p*$canti_presenta)*$util)/100); 

					$valor_iva=((($valor_utilidad+($costo_p*$canti_presenta))*($porcentaje_iva+$porivac2))/100);

					$valor_venta=(($costo_p*$canti_presenta)+$valor_utilidad+$valor_iva+$dinimp+$dinimp2);




				}else{
					$valor_iva=1+(($porcentaje_iva+$porivac2)/100);

					$valor_utilidad=1-($util/100);

					$valor_venta=((($costo_p*$canti_presenta)*$valor_iva)/$valor_utilidad)+$dinimp+$dinimp2;





				}

				if($vr_red > 0){
					$y = ceil($valor_venta / $vr_red);

					$valor_venta= $y * $vr_red ;

				}

				
     $nm_select = "UPDATE lista_precios_venta SET valor_venta= $valor_venta  WHERE id = $identifica"; 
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

			else
			{
				$util=0;

				$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

				$valor_utilidad=0;

				$valor_iva=((($valor_utilidad+($costo_p*$canti_presenta))*($porcentaje_iva+$porivac2))/100);

				$costo_mas_iva=($costo_p*$canti_presenta)+$valor_iva;

				$valor_venta=(($costo_p*$canti_presenta)+$valor_utilidad+$valor_iva+$dinimp+$dinimp2); 

				if($vr_red > 0){
					$y = ceil($valor_venta / $vr_red);

					$valor_venta= $y * $vr_red ;

				}


				for($i=1;$i<6;$i++){

					$insert_table  = 'lista_precios_venta';      
					$insert_fields = array(   
						'id_articulo' => "'$idproducto'", 	
						'centro_costo' => "'$centro '",
						'utilidad' => "'$util'",
						'valor_venta' => "'$valor_venta'",
						'maestro_id' => "'$i'",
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
				}

			}

		}
	}
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstipocuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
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

	$id_reteiva=$dstipocuenta[0][3];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tabla_iva where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retiva = array();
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
		$ret_ivapor=$ds_retiva[0][0];
		$ret_baseiva=$ds_retiva[0][1];
	}
	else
	{
		$ret_ivapor=0;
	}

	$id_rete=$dstipocuenta[0][4];
	 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_rete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ret = array();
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

	$id_reteica=$dstipocuenta[0][5];
	if( $id_reteica > 0){
		 
      $nm_select = "select porcentaje,base from tabla_otros_impuestos where id =$id_reteica"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
		$ret_icapor=$ds_retica[0][0];
		$ret_baseica=$ds_retica[0][1];
	}
	else{
		$ret_icapor=0;
	}

	$tot_concep=$dstipocuenta[0][9];


	if($rx_imp==3)
	{

		if($valor_base>=$ret_baseiva)
		{							
			$riva=($base_iva*$ret_ivapor)/100;


		}

	}


	if($rx_imp==4)
	{
		if($valor_base>=$ret_base)
		{							
			$rfuente=($valor_base*$ret_por)/100;

		}
	}


	if($rx_imp==5)
	{
		if($base_reteica>=$ret_baseica)
		{							
			$rica=($base_reteica*$ret_icapor)/100;

		}

	}



	return array($riva,$rica,$rfuente,$tot_concep);
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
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

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
	 
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM exist_cc_consolidado WHERE articulo=$articulo1 and 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  	


	$insert_table1  = 'calendar';      
	$insert_fields1 = array(   
		'title' => "'$titulo'",
		'description' => "'$descripcion'",
		'start_date' => "'$f_inicio'",
		'end_date' => "'$f_final'",
		'autor' => "'$autor'",
		'usuario' => "'$usu'",	
		'recurrence' => "'$recurrencia'",
		'period' => "'$periodo'",
		'tipo' => "'$tipo'",
	);

	$insert_sql1 = 'INSERT INTO ' . $insert_table1
		. ' ('   . implode(', ', array_keys($insert_fields1))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields1)) . ')';

	
     $nm_select = $insert_sql1; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "select porcentaje from tabla_iva where id = 
		(select $iva_tipo from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';

	 
      $nm_select = "SELECT `id_puc` FROM `puc` WHERE concat(TRIM(`cuenta_cmp`),`cuenta`) =$cuenta_cont_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsctaas = array();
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

	if($tipo_as==NULL){	



		$insert_table_as  = 'asientos';      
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

		$sql_as="insert into asientos_detalles_formularios (maestro_asi,idformulario_asi,cuenta_asi,debito_asi,credito_asi,caso, tercero,idpuc_cta) VALUES
($identificacion_as, $tipomov_as,$cuenta_cont_as, truncate(($valor_debito_as),4),truncate(($valor_credito_as),4), $por_ret_ica, $tercero_as,$id_puccta)";


		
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
	 
      $nm_select = "select * from smtpcorreo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmtp = array();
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
                        $dsmtp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmtp = false;
          $dsmtp_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($dsmtp )){

		 
      $nm_select = "select email from sec_users where login ='$correo_usu'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmail = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsmail[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmail = false;
          $dsmail_erro = $this->Db->ErrorMsg();
      } 
;


		$mail_smtp_server    =  $dsmtp[0][1];
		$mail_smtp_user      =  $dsmtp[0][2];
		$mail_smtp_pass      =  $dsmtp[0][3];
		$mail_from           =  $dsmtp[0][4];
		$mail_to             =  !empty($dsmail ) ? $dsmail[0][0] : $correo_usu;
		$mail_subject		= $asunto;
		$mail_message        = $mensaje; 
		$mail_format         = 'H';                       
		$mail_copies         = $lista[0];                        
		$mail_tp_copies      = 'BCC';                        
		$mail_port           = $dsmtp[0][6];
		$mail_tp_connection  = 'S';                       

		if($archivo !== null){
			$mail_attachments 		= array($archivo );                  
			    include_once($this->Ini->path_third . "/swift/swift_required.php");
    $sc_mail_port     = "$mail_port";
    $sc_mail_tp_port  = "$mail_tp_connection";
    $sc_mail_tp_mens  = "$mail_format";
    $sc_mail_tp_copy  = "$mail_tp_copies";
    $sc_mail_count = 0;
    $sc_mail_erro  = "";
    $sc_mail_ok    = true;
    if ($sc_mail_tp_port == "S" || $sc_mail_tp_port == "Y")
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 465;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'ssl');
    }
    elseif ($sc_mail_tp_port == "T")
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 587;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'tls');
    }
    else
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 25;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port);
    }
    $Con_Mail->setUsername($mail_smtp_user);
    $Con_Mail->setpassword($mail_smtp_pass);
    $Send_Mail = Swift_Mailer::newInstance($Con_Mail);
    if ($sc_mail_tp_mens == "H")
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject)->setBody($mail_message)->setContentType("text/html");
    }
    else
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject)->setBody($mail_message);
    }
    if (!empty($_SESSION['scriptcase']['charset']))
    {
        $Mens_Mail->setCharset($_SESSION['scriptcase']['charset']);
    }
    $Temp_mail = $mail_attachments;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_attachments);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Mens_Mail->attach(Swift_Attachment::fromPath($NM_dest));
        }
    }
    $Temp_mail = $mail_to;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_to);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            $Mens_Mail->addTo($Arr_addr[0], $Arr_addr[1]);
        }
    }
    $Temp_mail = $mail_copies;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_copies);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            if (strtoupper(substr($sc_mail_tp_copy, 0, 2)) == "CC")
            {
                $Mens_Mail->addCc($Arr_addr[0], $Arr_addr[1]);
            }
            else
            {
                $Mens_Mail->addBcc($Arr_addr[0], $Arr_addr[1]);
            }
        }
    }
    $Arr_addr = SC_Mail_Address($mail_from);
    $Err_mail = array();
    $sc_mail_count = $Send_Mail->send($Mens_Mail->setFrom($Arr_addr[0], $Arr_addr[1]), $Err_mail);
    if (!empty($Err_mail))
    {
        $sc_mail_erro = $Err_mail;
        $sc_mail_ok   = false;
    }
;

		}else{
			    include_once($this->Ini->path_third . "/swift/swift_required.php");
    $sc_mail_port     = "$mail_port";
    $sc_mail_tp_port  = "$mail_tp_connection";
    $sc_mail_tp_mens  = "$mail_format";
    $sc_mail_tp_copy  = "$mail_tp_copies";
    $sc_mail_count = 0;
    $sc_mail_erro  = "";
    $sc_mail_ok    = true;
    if ($sc_mail_tp_port == "S" || $sc_mail_tp_port == "Y")
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 465;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'ssl');
    }
    elseif ($sc_mail_tp_port == "T")
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 587;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'tls');
    }
    else
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 25;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port);
    }
    $Con_Mail->setUsername($mail_smtp_user);
    $Con_Mail->setpassword($mail_smtp_pass);
    $Send_Mail = Swift_Mailer::newInstance($Con_Mail);
    if ($sc_mail_tp_mens == "H")
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject)->setBody($mail_message)->setContentType("text/html");
    }
    else
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject)->setBody($mail_message);
    }
    if (!empty($_SESSION['scriptcase']['charset']))
    {
        $Mens_Mail->setCharset($_SESSION['scriptcase']['charset']);
    }
    $Temp_mail = $mail_to;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_to);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            $Mens_Mail->addTo($Arr_addr[0], $Arr_addr[1]);
        }
    }
    $Temp_mail = $mail_copies;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_copies);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            if (strtoupper(substr($sc_mail_tp_copy, 0, 2)) == "CC")
            {
                $Mens_Mail->addCc($Arr_addr[0], $Arr_addr[1]);
            }
            else
            {
                $Mens_Mail->addBcc($Arr_addr[0], $Arr_addr[1]);
            }
        }
    }
    $Arr_addr = SC_Mail_Address($mail_from);
    $Err_mail = array();
    $sc_mail_count = $Send_Mail->send($Mens_Mail->setFrom($Arr_addr[0], $Arr_addr[1]), $Err_mail);
    if (!empty($Err_mail))
    {
        $sc_mail_erro = $Err_mail;
        $sc_mail_ok   = false;
    }
;
		}


		if ($sc_mail_ok ){
			$resultado=1;
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $sc_mail_erro ;
;
			$resultado=0;	
		}
	}
	else{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No existen los parametros de correo del sistema";
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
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
		$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';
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

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function base_articulo($grup,$iva_tipo){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	switch($iva_tipo){

		case "V":
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_ventas),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_ventas2),0))
			from grupo where idgrupo=$grup"; 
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
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_dev),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_dev),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_dev2),0))
			from grupo where idgrupo=$grup"; 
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
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_compra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=imp_consumo_compra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=sob_tasa_devcompra),0))
			from grupo where idgrupo=$grup"; 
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
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_dev_compra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=imp_consumo_devcompra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=sob_tasa_devcompra),0))
			from grupo where idgrupo=$grup"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_dev($grupart)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  		
	 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
		(select otros_imp_dev from grupo where idgrupo=$grupart)"; 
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

	 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
		(select otros_imp_dev2 from grupo where idgrupo=$grupart)"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function base_articulox($art,$iva_tipo){
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  

	switch($iva_tipo){

		case "V":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_grupo),0) + 
			IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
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
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_dev),0) + 
			IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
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
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_compra),0) + 
			IF(FIND_IN_SET('3',replace(g.impuestos_compra,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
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
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_dev_compra),0) + 
			IF(FIND_IN_SET('3',replace(g.impuestos_devcompra,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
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
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_devx($art)
{
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'on';
  		
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$art"; 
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
	}else{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $ds_ivart[0][2];
	}else{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
}
   function nmgp_redireciona_form($nm_apl_dest, $nm_apl_retorno, $nm_apl_parms, $nm_target="", $alt_modal=0, $larg_modal=0, $opc="")
   {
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
                  $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing'][substr($val, 1, -1)];
              }
              else
              {
                  $tmp_parms .= $val;
              }
              $tmp_parms .= "?@?";
          }
          $nm_apl_parms = $tmp_parms;
      }
      $target = (empty($nm_target)) ? "_self" : $nm_target;
      if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
      {
          echo "<SCRIPT language=\"javascript\">";
          if (strtolower($target) == "_blank")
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
          $nm_apl_dest = $this->Ini->path_link . $nm_apl_dest . "/" . $nm_apl_dest . ".php";
      }
      if ($nm_target == "modal")
      {
          if (!empty($nm_apl_parms))
          {
              $nm_apl_parms = str_replace("?#?", "*scin", $nm_apl_parms);
              $nm_apl_parms = str_replace("?@?", "*scout", $nm_apl_parms);
              $nm_apl_parms = "nmgp_parms=" . $nm_apl_parms . "&";
          }
          $par_modal = "?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_outra_jan=true&nmgp_url_saida=modal&NMSC_modal=ok&";
          $this->redir_modal = "$(function() { tb_show('', '" . $nm_apl_dest . $par_modal . $nm_apl_parms . "TB_iframe=true&modal=true&height=" . $alt_modal . "&width=" . $larg_modal . "', '') })";
          return;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing']['iframe_print']) && $_SESSION['sc_session'][$this->Ini->sc_page]['blank_NEWPOS_newdesing']['iframe_print'] )
      {
          $target = "_parent";
      }
   ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
      <HTML>
      <HEAD>
      <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
      if ($_SESSION['scriptcase']['proc_mobile'])
      {
?>
            <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
      }
?>
       <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
       <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
       <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
       <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
       <META http-equiv="Pragma" content="no-cache"/>
       <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
      </HEAD>
      <BODY>
   <form name="Fredir" method="post" 
                     target="_self"> 
     <input type="hidden" name="nmgp_parms" value="<?php echo NM_encode_input($nm_apl_parms) ?>"/>
<?php
   if ($target == "_blank")
   {
?>
       <input type="hidden" name="nmgp_outra_jan" value="true"/> 
<?php
   }
   else
   {
?>
     <input type="hidden" name="nmgp_url_saida" value="<?php echo NM_encode_input($nm_apl_retorno) ?>">
     <input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page) ?>"/> 
<?php
   }
?>
   </form> 
      <SCRIPT language="javascript">
          window.onload = function(){
             submit_Fredir();
          };
          function submit_Fredir()
          {
              document.Fredir.target = "<?php echo $target ?>"; 
              document.Fredir.action = "<?php echo $nm_apl_dest ?>";
              document.Fredir.submit();
          }
      </SCRIPT>
      </BODY>
      </HTML>
   <?php
      if ($target != "_blank")
      {
          exit;
      }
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
   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_NEWPOS_newdesing($nmgp_val);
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
            nm_limpa_str_blank_NEWPOS_newdesing($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_NEWPOS_newdesing") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_POST["usr_login"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_login"]);
   }
   if (isset($_GET["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_GET["usr_login"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_login"]);
   }
   if (!isset($_SESSION["usr_login"])) 
   {
       $_SESSION["usr_login"] = "";
   }
   if (isset($_POST["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_POST["usr_centrocostos"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_centrocostos"]);
   }
   if (isset($_GET["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_GET["usr_centrocostos"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_centrocostos"]);
   }
   if (!isset($_SESSION["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = "";
   }
   if (isset($_POST["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = $_POST["cotiza_hotel"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["cotiza_hotel"]);
   }
   if (isset($_GET["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = $_GET["cotiza_hotel"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["cotiza_hotel"]);
   }
   if (!isset($_SESSION["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = "";
   }
   if (isset($_POST["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_POST["usr_empresa"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_empresa"]);
   }
   if (isset($_GET["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_GET["usr_empresa"];
       nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_empresa"]);
   }
   if (!isset($_SESSION["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_NEWPOS_newdesing";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_NEWPOS_newdesing' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_NEWPOS_newdesing' == $sReferer || 'blank_NEWPOS_newdesing_' == substr($sReferer, 0, 23))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   $STR_lang    = (isset($_SESSION['scriptcase']['str_lang']) && !empty($_SESSION['scriptcase']['str_lang'])) ? $_SESSION['scriptcase']['str_lang'] : "es";
   if (isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['lang'])) {
       $STR_lang = $_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['lang'];
   }
     $STR_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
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
   $_SESSION['scriptcase']['charset'] = "UTF-8";
   ini_set('default_charset', $_SESSION['scriptcase']['charset']);
   foreach ($Nm_lang as $ind => $dados)
   {
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
      {
          $Nm_lang[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
   }
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_NEWPOS_newdesing')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_NEWPOS_newdesing_erro.php");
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
                nm_limpa_str_blank_NEWPOS_newdesing($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($usr_login)) 
       {
           $_SESSION['usr_login'] = $usr_login;
           nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_login"]);
       }
       if (isset($usr_centrocostos)) 
       {
           $_SESSION['usr_centrocostos'] = $usr_centrocostos;
           nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_centrocostos"]);
       }
       if (isset($cotiza_hotel)) 
       {
           $_SESSION['cotiza_hotel'] = $cotiza_hotel;
           nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["cotiza_hotel"]);
       }
       if (isset($usr_empresa)) 
       {
           $_SESSION['usr_empresa'] = $usr_empresa;
           nm_limpa_str_blank_NEWPOS_newdesing($_SESSION["usr_empresa"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
       if (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N") 
       { 
           $_SESSION['scriptcase']['sc_apl_seg']['blank_NEWPOS_newdesing'] = "on";
       } 
       if (!$_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['opc_psq'] && !isset($_SESSION['scriptcase']['blank_NEWPOS_newdesing']['session_timeout']['redir'])) 
       { 
          if (!isset($_SESSION['scriptcase']['sc_apl_seg']['blank_NEWPOS_newdesing']) || $_SESSION['scriptcase']['sc_apl_seg']['blank_NEWPOS_newdesing'] != "on")
          { 
              $NM_Mens_Erro = $Nm_lang['lang_errm_unth_user'];
              $nm_botao_ok = ($_SESSION['sc_session'][$script_case_init]['blank_NEWPOS_newdesing']['iframe_menu']) ? false : true;
              if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
              {
                  foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
                  {
                      if (in_array("blank_NEWPOS_newdesing", $apls_aba))
                      {
                          $nm_botao_ok = false;
                           break;
                      }
                  }
              }
              $str_schema_app = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
              <HTML>
               <HEAD>
                <TITLE></TITLE>
               <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
              if ($_SESSION['scriptcase']['proc_mobile'])
              {
?>
                <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
              }
?>
                <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>                <META http-equiv="Pragma" content="no-cache"/>
                <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
                <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $str_schema_app ?>_grid.css" /> 
                <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $str_schema_app ?>_grid<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
               </HEAD>
               <body>
                <table align="center" class="scGridBorder"><tr><td style="padding: 0">
                <table style="width: 100%" class="scGridTabela"><tr class="scGridFieldOdd"><td class="scGridFieldOddFont" style="padding: 15px 30px; text-align: center">
                 <?php echo $NM_Mens_Erro; ?>
<?php
              if ($nm_botao_ok)
              {
?>
                <br />
                <form name="Fseg" method="post" 
                                    action="<?php echo $nm_url_saida; ?>" 
                                    target="_self"> 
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
<table align="center" class="scGridBorder" style="width: 450px"><tr><td style="padding: 0">
 <table style="width: 100%" class="scGridTabela">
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
       } 
   $contr_blank_NEWPOS_newdesing = new blank_NEWPOS_newdesing_apl();
   $contr_blank_NEWPOS_newdesing->controle();
//
   function nm_limpa_str_blank_NEWPOS_newdesing(&$str)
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

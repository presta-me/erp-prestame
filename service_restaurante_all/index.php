<?php
   include_once('service_restaurante_all_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class service_restaurante_all_ini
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
      $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "service_restaurante_all"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "camilocorrea"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20170724"; 
      $this->nm_hr_criacao   = "082813"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20250320"; 
      $this->nm_hr_ult_alt   = "165236"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['service_restaurante_all']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['service_restaurante_all']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['service_restaurante_all']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/service_restaurante_all';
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
      $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['service_restaurante_all']['actual_lang']) || $_SESSION['scriptcase']['service_restaurante_all']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['service_restaurante_all']['actual_lang'] = $this->str_lang;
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
          include_once("service_restaurante_all_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["service_restaurante_all"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["service_restaurante_all"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "service_restaurante_all_erro.class.php"); 
      $this->Erro = new service_restaurante_all_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('service_restaurante_all'); 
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
      if (isset($_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['service_restaurante_all']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1D9NwDQB/HIrKHQB/HgvsVIBOV5X7DoFGHQXGZ1BOZ1BeHQFUDEvsHArsDuFaZuJeD9NwH9BiHAveD5NUHgNKDkBOV5FYHMBiHQNmZSBqHArKV5FUDMrYZSXeV5FqHIJsHQXGDuBqHABYD5BqDMzGVcFeH5XCVoB/HQXGH9B/HAN7HQJsDMvCDkXKDWXCHMB/HQJKDQJsZ1vCV5FGHuNOV9FeDWXCDoraD9XOZ1X7Z1BeD5F7DErKVkXeV5FaVoBiD9FYH9X7HABYHuFaHuNOZSrCH5FqDoXGHQJmZ1FUZ1BeD5JeDMzGHEJGDWr/ZuBOD9JKDQX7D1BeD5JwHgrYDkFCDWJeDoraD9XOH9FaD1rKD5NUDEvsHEJGDWr/DoraD9XsH9FGD1veD5JwHgrYDkBODWFaDoJeD9BsZ1FUZ1NOD5BqDEBeHEBUDWF/HIJsD9XsZ9JeD1BeD5F7DMvmVcFeHEX7VoJwHQNmVINUD1rKD5JwHgBOZSJqHEXCVoBiD9JKH9FUHArYVWXGHuBYVcBOHEX7HMFUDcBqZSBqHArKV5FUDMrYZSXeV5FqHIJsHQNmDuBqDSN7HuBiDMNOVcXKH5XKVoX7HQXGZkFUZ1rYHQBiHgNKDkXKH5F/DoJsDcBiZ9JeZ1BYHuBiHgrwVIB/H5XCHINUHQXGZ1FUZ1rYHQBODMveHErCDuFaHMBiDcXGZ9rqD1BeD5rqHuvmVcBOH5B7VoBqHQBiZkBiDSNOHQJeHgvsHENiH5BmZuJeDcXGDQBOZ1zGVWXGDMvmDkBsDWFaHMX7HQXOVIraZ1vOZMJeHgNKVkJqDWFqHMJsHQJeDQBOZ1BYHuraHgrwVcXKDWXCHIBiDcNmVIraD1rwV5FGDEBeHEXeH5X/DoF7HQNwDQBqDSN7HQXGHgrwV9BUDWFYHMX7DcFYVIraZ1rYHuXGHgBeHArCDuFaHIJwHQFYDuBOZ1BYHuJeDMzGVIB/H5XCHMXGHQBiVIraZ1rYHuFGHgNOHENiDWFqHMJsHQBiZ9rqD1BeD5rqHuvmVcBOH5B7VoBqHQXOZkBiDSNOHuFaHgBOHEJqHEFqDoJsHQFYDQBOZ1BYHQrqDMNOZSJqH5FqVoBiHQBsVIJwZ1rYHQJeHgNKDkXKDuFaHIFGDcXGZ9rqZ1BYV5FaDMvmV9BUH5XCHMJeHQXGZ1FUD1rwV5FGDEBeHEXeH5X/DoF7HQNwDuBqDSvCVWXGDMBOVIB/HEBmVErqHQNmVIraZ1rYHuFGHgrKVkJ3HEFaHIrqHQNwZ9JeZ1zGV5BODMrYZSJqDuX7HMXGHQNwZkFUZ1rYHuXGDMveHErsH5X/ZuFaHQXODuBOD1BeD5rqHuvmVcBOH5B7VoBqD9XOH9B/D1rwD5BiDErKHEFiDWX7ZuFaD9JKDQB/Z1rwHuF7DMvsZSrCV5X7HIBiD9XOZSB/Z1BeV5BODErKVkXeDWX7VoFGDcJUDQFaHAN7D5BqHuNOVcFKDWFYVoFGHQFYH9BqZ1NOV5FaDEvsHErCV5FqDoraD9JKZSX7D1vOV5JwHuBYZSNiHEX/VoraD9BiH9FaHIBeZMBODErKVkXeV5FaDoB/D9NmDQBOZ1rwV5BqHgvsDkFCDWJeDoFGD9XOZ1rqD1rKD5rqDMBYHEJGH5FYVoB/HQXGZ9rqD1BeD5rqHuvmVcBOH5B7VoBqD9XOH9B/D1rwD5BiDEBeHEFiV5FaDoXGD9NmDQB/Z1rwVWJsHgrKVcFCDWJeVoB/D9XOZ1rqHArKD5JeDErKZSXeDWFqDoJeD9NmH9X7HABYV5BODMvmVcFKV5BmVoBqD9BsZkFGHAvsD5XGHgveHErsDWrGZuB/HQBiDQBqD1BOV5BODMvOVcFeDWXCDoJsDcBwH9B/Z1rYHQJwHgvCHEJGDWB3ZuJeHQBiZSFGD1BeVWBqHuBOVcFeDWJeHMraDcNwH9BqHArKV5FUDMrYZSXeV5FqHIJsHQJKDQX7HIBeD5JwHuvmVIBODWFaDoJsDcJUZ1rqHAN7D5FaDMrYHErCH5F/VoB/D9XsDQJsHIrwV5FUHgrKVcFKV5X7HMBiD9BsVIraD1rwV5X7HgBeHErsHEB7VoBiHQBiDQNUZ1rKVWFU";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['Gera_log_access'] = true;
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['initialize']      = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao']) && $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil']) && $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['service_restaurante_all']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['service_restaurante_all']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['embutida_init']) 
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
          if (!isset($_SESSION['usr_centrocostos'])) 
          {
              $this->nm_falta_var .= "usr_centrocostos; ";
          }
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
          }
          if (!isset($_SESSION['usr_subcentrocostos'])) 
          {
              $this->nm_falta_var .= "usr_subcentrocostos; ";
          }
          if (!isset($_SESSION['nit_emp'])) 
          {
              $this->nm_falta_var .= "nit_emp; ";
          }
          if (!isset($_SESSION['usr_name'])) 
          {
              $this->nm_falta_var .= "usr_name; ";
          }
          if (!isset($_SESSION['cotiza_hotel'])) 
          {
              $this->nm_falta_var .= "cotiza_hotel; ";
          }
          if (!isset($_SESSION['nit_dig'])) 
          {
              $this->nm_falta_var .= "nit_dig; ";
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
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['service_restaurante_all']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date1'];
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
       if (isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'service_restaurante_all', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'service_restaurante_all', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'service_restaurante_all', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['service_restaurante_all']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class service_restaurante_all_apl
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

      $this->Ini = new service_restaurante_all_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['service_restaurante_all']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['service_restaurante_all']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['service_restaurante_all']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['service_restaurante_all'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['service_restaurante_all']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['service_restaurante_all']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('service_restaurante_all') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['service_restaurante_all']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "service_restaurante_all")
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['service_restaurante_all']['Gera_log_access'])
      {
          $this->Ini->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['service_restaurante_all']['Gera_log_access'] = false;
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['service_restaurante_all']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['service_restaurante_all']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['service_restaurante_all']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      if (!function_exists("SC_Mail_Image"))
      {
          include_once("service_restaurante_all_sc_mail_image.php");
      }
      include_once($this->Ini->path_aplicacao . 'modelo.php');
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
      include_once($this->Ini->path_aplicacao . "service_restaurante_all_erro.class.php"); 
      $this->Erro      = new service_restaurante_all_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_dig'])) {$_SESSION['nit_dig'] = "";}
if (!isset($this->sc_temp_nit_dig)) {$this->sc_temp_nit_dig = (isset($_SESSION['nit_dig'])) ? $_SESSION['nit_dig'] : "";}
if (!isset($_SESSION['cotiza_hotel'])) {$_SESSION['cotiza_hotel'] = "";}
if (!isset($this->sc_temp_cotiza_hotel)) {$this->sc_temp_cotiza_hotel = (isset($_SESSION['cotiza_hotel'])) ? $_SESSION['cotiza_hotel'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['usr_subcentrocostos'])) {$_SESSION['usr_subcentrocostos'] = "";}
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($_SESSION['usr_name'])) {$_SESSION['usr_name'] = "";}
if (!isset($this->sc_temp_usr_name)) {$this->sc_temp_usr_name = (isset($_SESSION['usr_name'])) ? $_SESSION['usr_name'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

sc_include_library("prj", "php-jwt", "php-jwt/utils/responseMessages.php", true, true);
$dataRequest = json_decode(file_get_contents("php://input"), true);
$returnData = [];

$WebService = new WebService();
$options = array('exceptions' => true, 'trace' => true);

$cc = $this->sc_temp_usr_centrocostos;
$emp = $this->sc_temp_usr_empresa;
$nit = $this->sc_temp_nit_emp;
$idusu = $this->sc_temp_usr_name;
$sub_cc = $this->sc_temp_usr_subcentrocostos;

 
      $nm_select = "Select tokenEmp,tokenPass,prefijo,ambiente,save,emproser from config_facturacion where 1 order by id desc limit 1"; 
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
$tokk       = (!empty($this->datfel )) ? $this->datfel[0][0] : '';
$tokkpa     = (!empty($this->datfel )) ? $this->datfel[0][1] : '';
$manpreff   = (!empty($this->datfel )) ? $this->datfel[0][2] : '';
$ambiente   = (!empty($this->datfel )) ? $this->datfel[0][3] : '';
$FEsave     = (!empty($this->datfel )) ? $this->datfel[0][4] : 0;

$ambiente2  = (!empty($this->datfel )) ? $this->datfel[0][3] : '';
$empser     = (!empty($this->datfel )) ? $this->datfel[0][5] : 1;
$env_dian   = ($ambiente2 == "PRODUCCION") ? true : false;

$TokenEnterprise = $tokk;
$TokenAutorizacion = $tokkpa;
$WSDL = $ambiente;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($dataRequest['type']) ) {
	
	
	switch ($dataRequest['type']) {
			
		case 'CREAR_FACTURA':
			
			if(isset($dataRequest['data'])){

				$data = $dataRequest['data'];

				
				$observ 	= "";
				$mresu      = !empty($data["resolucion_id"]) ? $data["resolucion_id"] : ""; 
				
				unset($data["resolucion_id"]);
				
				$fecha_doc  = "";
				$datos_grup = "";
				$mensajj    = "";
				$cedula     = "";
				$cliente_id = $data["id_cliente"];

				 
      $nm_select = "SELECT identificacion,plazo,dscto_pago,razon_social,tipo FROM clientes 
            	WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cedula = array();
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
					$data["cedula"] = $this->ds_cedula[0][0];
					$data["cliente_nombre"] = $this->ds_cedula[0][3];
					$data["tipo_cliente"] = $this->ds_cedula[0][4];
				}

				$cliente_tipo   = $data["tipo_cliente"];
				$tipo_venta     = (isset($data["tipo_venta"]))      ? $data["tipo_venta"] : 5 ;
				$tipo_venta_mov = (isset($data["tipo_venta_mov"]))  ? $data["tipo_venta_mov"] : 1 ; 
				$dscto_pp       = (isset($this->ds_cedula[0][2])) ? $this->ds_cedula[0][2] : 0 ;
				$plazo_cliente  = (isset($this->ds_cedula[0][1]) and $tipo_venta == 6) ? $this->ds_cedula[0][1] : 0 ;
				$tot_sub        = (isset($data["subtotal"])) ? $data["subtotal"] : 0;
				$tot_retef  = (isset($data["tot_retef"] )) ? $data["tot_retef"] : 0;
				$tot_reteiv = (isset($data["tot_reteiv"])) ? $data["tot_reteiv"]: 0;
				$tot_reteic = (isset($data["tot_reteic"])) ? $data["tot_reteic"]: 0;
				$medio_pago = (isset($data["detalles_pago"])) ? $data["detalles_pago"] : null ;
				$tot_cant   = (isset($data["cant"])) ? $data["cant"]     : 0;
				$tot_iva    = (isset($data["iva"] )) ? $data["iva"]      : 0;
				$tot_ipo    = (isset($data["tot_impo"])) ? $data["tot_impo"] : 0;
				$tot_ipo2    = (isset($data["tot_impo2"])) ? $data["tot_impo2"] : 0;
				$tot_desc   = (isset($data["descuento"])) ? $data["descuento"]: 0;
				$tot        = (isset($data["total"])) ? $data["total"] : 0;
				$tot_pagado = (isset($data["tot_pagado"])) ? $data["tot_pagado"] : 0;
				$tot_cambio = (isset($data["cambio"]))  ? $data["cambio"] : 0;
				$tot_propina= (isset($data["propina"])) ? $data["propina"] : 0;
				$otrdsto    = (isset($data["otrdsto"])) ? $data["otrdsto"] : 0;
				$letras     = $this->numtoletras($tot);
				$idped      = (isset($data["id_pedido"])) ? $data["id_pedido"] : 0;
				$locali     = (isset($data["localizador"])) ? $data["localizador"] : 0;

				if($empser == 1){
					$Efactura = new FacturaGeneral();
					$Efactura->cantidadDecimales = "2";
					$Efactura->cliente = new Cliente();
				}else{
					$Efactura = [];
					$Efactura["env"] = $ambiente2;
					$Efactura["dataico_account_id"] = $tokk; 
				}

				switch($tipo_venta){
					case 5:
						if(count($medio_pago) > 1){
							$data["medio_pago_name"] = "MIXTO";
							$m_p = 5;
						}else{
							$m_p = $medio_pago[0]["medio"];
							if($m_p != 4 and $m_p != 2){
								 
      $nm_select = "SELECT nombre from medios_pago WHERE id_medio=$m_p"; 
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
								 
      $nm_select = "SELECT tarjeta FROM comision_bancos WHERE id_comi=$oper and tipo=$m_p"; 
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

				$user = $this->sc_temp_usr_login;
				$fecha_act = ($fecha_doc != '') ? $fecha_doc.' '.date("H:i:s") : date("Y-m-d H:i:s");

				$lista_articulos = $data["items"];

				 
      $nm_select = "Select centrocostos, razonsocial, direccion, telempresa, correo, 
            	(SELECT nombremunicipio FROM municipio WHERE idmunicipios = CC.municipio) as municipio, 
            	(SELECT nombre FROM departamento WHERE iddepartamento = CC.departamento) as departamento 
            	from centrocostos as CC where codigoempresa=$cc"; 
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

				 
      $nm_select = "SELECT M.razonsocial,(SELECT R.descripcion FROM regimen as R WHERE R.id=M.regimen), 
            	(SELECT C.descripcion FROM clase_contribuyente as C WHERE C.id=M.clase_contribuyente),correo,telempresa 
            	FROM empresa_matriz as M"; 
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
				$cc_matriz          = (!empty($this->info_matriz )) ? $this->info_matriz[0][0] : "Empresa matriz";
				$cc_matriz_regimen  = (!empty($this->info_matriz )) ? $this->info_matriz[0][1] : "";
				$cc_matriz_clase    = (!empty($this->info_matriz ) and $this->info_matriz[0][2]!='') ? " - ".$this->info_matriz[0][2] : "";
				$cc_correo          = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][3] : "";
				$cc_tel             = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][4] : "";
				$MTel               = (!empty($this->info_matriz )) ? $this->info_matriz[0][4] : "";

				 
      $nm_select = "
					SELECT 
						sigla,
						(SELECT CONCAT_WS(' ', primer_nombre, segundo_nombre, primer_apellido, segundo_apellido) FROM empleados WHERE id_t = cajero),
						tipo_cuenta,
						tipo_cuenta2,
						id_ptv,
						tipo_imp,
						tipo_imp2,
						resolucion_dian,
						resolucion_dian2,
						cajero,
						caja_principal 
					FROM 
						ptv 
					WHERE 
						cajero = (SELECT name FROM sec_users WHERE login = '$user' AND estado = 1 AND centro_costo = $cc)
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

				$pvt_caja       = (!empty($this->ds_cajero[0][0])) ? $this->ds_cajero[0][0] : "CAJA" ;
				$pvt_cajero     = (!empty($this->ds_cajero[0][1])) ? $this->ds_cajero[0][1] : "CAJERO" ;
				$id_ptv         = $this->ds_cajero[0][4];
				$tipo_printer   = ($tipo_venta != 6) ? $this->ds_cajero[0][5] : $this->ds_cajero[0][6];
				$resolu_fact    = ($tipo_venta != 6) ? $this->ds_cajero[0][7] : $this->ds_cajero[0][8];
				$id_ptv_cajero  = $this->ds_cajero[0][9];

				if($tipo_venta != 6){
					$cliente_cuenta = (!empty($this->ds_cajero[0][2])) ? $this->ds_cajero[0][2] : 0 ; 
					$saldo_cre = 0;
					$formrio = 43;
				}else{
					$cliente_cuenta = (!empty($this->ds_cajero[0][3])) ? $this->ds_cajero[0][3] : 0 ; 
					$saldo_cre = $tot;
					$formrio = 47;
				}

				$resolu_fact = !empty($mresu) ? $mresu : $resolu_fact;

				$obj_resolucion = $this->get_resolucion_x_id($resolu_fact);
				$resolucion     = $obj_resolucion["resolucion"];
				$prefijo        = $obj_resolucion["prefijo"];
				$consecutivo    = $obj_resolucion["conse_actual"];
				$rangoo         = $obj_resolucion["conse_inicial"];
				$FEH            = ($obj_resolucion["electronica"] != 1) ? 0 : 1;
				$tipores        = $obj_resolucion["electronica"];
				$numres         = strval($obj_resolucion["numero"]);
				$FEsave         = ($FEH == 0) ? 0 : $FEsave;

				$mensajj = (!empty($this->sc_temp_usr_login)) ? '' : 'La sesión ha expirado.';

				if($obj_resolucion["vigente"] != true){
					if(($obj_resolucion["vencida_conse"] == true) or ($obj_resolucion["vencida_fecha"] == true)){
						$mensajj = 'La RESOLUCIÓN se encuentra vencida o no cuenta con consecutivos disponibles.';
					}
				}

				if($FEH){
					 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
                coalesce(zona_postal,''),length(identificacion),coalesce(tributos,'ZY'),digito_verifica,identificacion 
                FROM clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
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
						$mensajj .= 'Las OBLIGACIONES del cliente son requeridas.';
					}
					if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
						$mensajj .= 'El EMAIL del cliente es requerido';
					}
					if($this->clival[0][2] == ''){
						$mensajj .= 'La DIRECCIÓN del cliente es requerida';
					}
					if($this->clival[0][4] < 5 or $this->clival[0][4] > 12){
						$mensajj .= 'El NÚMERO DE IDENTIFICACIÓN del cliente no es válido.';
					}
					if($this->clival[0][5] == ''){
						$mensajj .= 'Los TRIBUTOS del cliente son obligatorios.';
					}
					if($this->clival[0][6] == '' or $this->clival[0][6] != $this->digito_verificacion($this->clival[0][7]) ){
						$mensajj .= 'El DÍGITO DE VERIFICACIÓN del cliente es requerido.';
					}
				}

				$FEH2 = 1;
				if($mensajj == ''){

					 
      $nm_select = "select TRIM(identificacion),razon_social,
					(SELECT d.nombre FROM departamento d WHERE d.iddepartamento=departamento)  AS dep,
					(SELECT m.nombremunicipio FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
					coalesce(direccion,''),coalesce(TRIM(mail),''),SUBSTRING(razon_social,1,100),
					(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
					concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
					if(regimen=1,'48','49'),
					(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
					(SELECT if($empser = 1, m.cod_dane_mun, substring(m.cod_dane_mun,3)) FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
					digito_verifica,coalesce((select codigo_ciiu from actividad_economica where idactividad=actividad_eco),''),
					if(LENGTH(zona_postal)>4, LPAD(zona_postal, 6, '0'),''),coalesce(tributos,'ZY'),coalesce(obligaciones,''),
					CASE
						WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN 'GRAN_CONTRIBUYENTE'
						WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN 'AUTORRETENEDOR'
						WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN 'AGENTE_RETENCION_IVA'
						WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN 'SIMPLE'
						ELSE 'ORDINARIO'
					END,
					(select coalesce(TRIM(email),'') from sec_users where login='$user'),
					(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi)
                	FROM clientes WHERE id_cliente=$cliente_id"; 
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
						$datacli    = $this->ds_cliente[0];
						$cedula     = $datacli[0];
						$emailopc   = $datacli[18];

						if($empser == 1){

							$Efactura->cliente->actividadEconomicaCIIU = strval($datacli[13]);
							$destinatarios = new Destinatario();    
							$destinatarios->canalDeEntrega = "0";

							$correodestinatario = new strings();     
							$correodestinatario->string[0]=$datacli[18];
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
							$DireccionFiscal->ciudad = $datacli[3];
							$DireccionFiscal->codigoDepartamento = $datacli[10];
							$DireccionFiscal->departamento = $datacli[2];
							$DireccionFiscal->direccion = $datacli[4];
							$DireccionFiscal->lenguaje = "es";
							$DireccionFiscal->municipio = $datacli[11];
							$DireccionFiscal->pais = "CO";

							$Efactura->cliente->direccionCliente = $DireccionFiscal;
							$Efactura->cliente->email = $datacli[5];

							$InfoLegalCliente = new InformacionLegalCliente;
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
								$obligacionesCliente->regimen = $datacli[9];

								array_push($Efactura->cliente->responsabilidadesRut, $obligacionesCliente);
							}
							$tlf = (filter_var($datacli[8],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[8]) : '';
							$Efactura->cliente->telefono = $tlf;
							$Efactura->cliente->tipoIdentificacion = $datacli[7];
							$Efactura->cliente->tipoPersona = ($datacli[7] == '31') ? "1" : "2";
						}else{
							$tlf=(filter_var($datacli[8],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[8]) : '301';
							$customer = [
								"email"                     => $datacli[5], 
								"party_type"                => ($datacli[7] == '31') ? "PERSONA_JURIDICA" : "PERSONA_NATURAL", 
								"party_identification"      => $datacli[0], 
								"party_identification_type" => $datacli[19], 
								"tax_level_code"            => ($datacli[9] == '48') ? "COMUN" : "SIMPLIFICADO",
								"regimen"                   => $datacli[17], 
								"department"                => $datacli[10],
								"city"                      => $datacli[11],
								"address_line"              => $datacli[4],
								"country_code"              => "CO",
								"company_name"              => ($datacli[7] == '31') ? $datacli[6] : "",
								"first_name"                => ($datacli[7] != '31') ? $datacli[6] : "",
								"family_name"               => ($datacli[7] != '31') ? "." : ""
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

					$conse = $consecutivo + 1;
					$cod   = $prefijo."".$conse;

					if($empser != 1){
						$Efactura["number"]             = strval($conse);                   
						$Efactura["issue_date"]         = date("d/m/Y", strtotime($fecha_act)).' '.date("H:i:s");
						$Efactura["payment_date"]       = date("d/m/Y", strtotime($fecha_ven)).' '.date("H:i:s");
						$Efactura["invoice_type_code"]  = "FACTURA_VENTA";
						$Efactura["payment_means"]      = "CASH";
						$Efactura["payment_means_type"] = ($tipo_venta != 6) ? "DEBITO" : "CREDITO";
						$Efactura["numbering"]          = ["resolution_number" => $numres,"prefix" => $prefijo,"flexible" => true];
					}
					$cc_nombre      = (!empty($this->ds4[0][1])) ? $this->ds4[0][1] : "Nombre del centro de costos" ;
					$cc_direccion   = (!empty($this->ds4[0][2])) ? $this->ds4[0][2] : "dirección del centro de costos" ;
					$cc_tel         = (!empty($this->ds4[0][3])) ? $this->ds4[0][3] : "Teléfono" ;
					$cc_correo      = (!empty($this->ds4[0][4])) ? $this->ds4[0][4] : "Correo" ;
					$cc_mun         = (!empty($this->ds4[0][5])) ? $this->ds4[0][5] : "Municipio" ;
					$cc_dep         = (!empty($this->ds4[0][6])) ? $this->ds4[0][6] : "Departamento" ;

					$estado_factura = ($tipo_venta == 6) ? 1 : 0 ;
					$datar = json_encode($data,JSON_UNESCAPED_UNICODE);

					
     $nm_select = "INSERT INTO datos_factura(factura, dat) VALUES ('$cod','$datar')"; 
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
					$user_log_ven = !empty($data["usuario_vendedor"]) ? $data["usuario_vendedor"] : $user;  

					
     $nm_select = "INSERT INTO factura_caja(cliente,usuario,centrocost,concepto,fecha_fact,valor_neto,                 dscto,valor_iva,subtotal,reteiva,reteica,retefuente,vf_letras,cant_total,doc_factura,fecha_vence,                 identificacion,tipo_pago,valor_pagado,valor_cambio,tipo_venta,tipo_cuenta,id_ptv,resolucion_dian,                 subcentro,estado,plazo_dias,descuento_pronto,saldo_credito,observacion,impo_consumo,propina,                 otros_dscto_excento,tipo_res,form,usu_ventas)                  VALUES ($cliente_id,'$user',$cc,$cliente_tipo,'$fecha_act',$tot,$tot_desc,$tot_iva,$tot_sub,$tot_reteiv,                 $tot_reteic,$tot_retef,'$letras',$tot_cant,ACF($resolu_fact),'$fecha_ven','$cedula',$m_p,$tot_pagado,$tot_cambio,                 $tipo_venta_mov,$cliente_cuenta,$id_ptv,'$resolucion',$sub_cc,$estado_factura,$plazo_cliente,$dscto_pp,                 $saldo_cre,'$observ',$tot_ipo,$tot_propina,$otrdsto,$tipores,$formrio,'$user_log_ven')"; 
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

					 
      $nm_select = "SELECT id_t,doc_factura,(select total_concepto from tipo_cuenta where id_t=tipo_cuenta) FROM factura_caja WHERE id_t=$new_id"; 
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

					
     $nm_select = "UPDATE res_pedido SET cantidad_pro = $tot_cant, iva = $tot_iva, subtotal =                  $tot_sub, total = $tot, val_letras = '$letras', tipo_pago = $m_p, val_pagado = $tot_pagado,                  val_cambio = $tot_cambio, tipo_venta = $tipo_venta_mov, tipo_cuenta = $cliente_cuenta, estado = 1, factura_id=$new_id                  WHERE idpedido = $idped"; 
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

					
     $nm_select = "UPDATE res_mesa SET estado=1 WHERE id=(select idmesa from res_pedido where idpedido=$idped)"; 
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

					$tot_fact = 0;
					if(!empty($this->inserted )){

						$cod = $this->inserted[0][1];
						$inserte = true;
						$num_reg = count($lista_articulos);

						$itemsg  = [];
						$auxcont = 0;
						$baseimp = 0;
						$baseimp2= 0;
						$baseimp3= 0;
						$ivagrts = 0;
						$Mgrts   = 0;
						$totdsct = 0;
						foreach($lista_articulos as $arti){

							$art_dsi      = 0;
							$grts         = 0;
							$art_tot      = $arti["tot"];
							$art_tot_iva  = $arti["tot_iva"];
							$valimpp1     = $arti["tot_ipo"];
							$valimpp2     = (isset($arti["tot_ipo2"])) ? $arti["tot_ipo2"] : 0;
							$art_tot_desc = (isset($arti["tot_desc"])) ? $arti["tot_desc"] : 0;                      
							$art_tot_cant = $arti["tot_cant"];
							$art_id       = $arti["id_art"];
							$prefin       = $arti["tot"];
							$vlrvent      = $arti["valor_v"];

							$iva_art      = $this->iva_articulo($arti["id_art"],'iva_grupo');

							 
      $nm_select = "select grupo,coalesce((select nemonico from medidas where id=unidad),'UNI'),
                        codigo_bar,(select g.impuesto_bolsa from grupo as g where g.idgrupo=grupo),
                        (select g.excluido from grupo as g where g.idgrupo=grupo),referencia_anter, nombre from articulo where idarticulo=$art_id"; 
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
							$grupo_arti = $this->dsgr[0][0];
							$uni_arti   = $this->dsgr[0][2];                     
							$bols       = $this->dsgr[0][3];
							$exluid     = $this->dsgr[0][4];
							$art_ref    = $this->dsgr[0][5];
							$art_nombre = $this->dsgr[0][6];

							$p_base = $this->base_articulox($art_id, 'V');

							$iva_desc = ($iva_art/100)+1;
							$art_precio_fact = round(($vlrvent/($p_base)),2); 
							$art_desc_siniv = round(($art_tot_desc / $iva_desc),2);

							$art_costoprom = $this->buscar_costo_promedio($art_id,$cc,1);
							$art_costoprom_niif = $this->buscar_costo_promedio($art_id,$cc,8);
							$costoprom_total = $art_costoprom * $arti["tot_cant"];
							$costoprom_total_niif = $art_costoprom_niif * $arti["tot_cant"];

							$bass     = round((($vlrvent*$art_tot_cant)-($art_tot_desc*$art_tot_cant))/$p_base,2);
							$imp_cons = $this->impuesto_otro_articulo($art_id);

							$bass1   = ((float)$imp_cons["porcc"] > 0) ? $bass : '0.00';
							$bass2   = ((float)$imp_cons["porcc2"] > 0) ? $bass : '0.00';
							$porimp1 = ((float)$imp_cons["porcc"] > 0) ? (float)$imp_cons["porcc"]  : '0.00';
							$porimp2 = ((float)$imp_cons["porcc2"] > 0) ? (float)$imp_cons["porcc2"] : '0.00';

							$codimp  = ((float)$imp_cons["porcc"] > 0) ? "04" : "02";
							$codimp  = ($bols == 1) ? "22" : $codimp;

							$unimed1 = ($bass1 == '0.00') ? "94" : "";
							$unimed2 = ($bass2 == '0.00') ? "94" : "";

							if($empser == 1){
								$basmed1 = ($bass1 == '0.00') ? number_format(($valimpp1/$art_tot_cant), 2, '.', '') : "";
								$basmed2 = ($bass2 == '0.00') ? number_format(($valimpp2/$art_tot_cant), 2, '.', '') : "";
							}else{
								$basmed1 = ($bass1 == '0.00') ? ($valimpp1/$art_tot_cant) : 0;
								$basmed2 = ($bass2 == '0.00') ? ($valimpp2/$art_tot_cant) : 0;
							}

							$vlr_auxx =  ((float)$imp_cons["porcc"] > 0)  ? 0  : $valimpp1;
							$vlr_auxx += ((float)$imp_cons["porcc2"] > 0) ? 0  : $valimpp2;

							if($empser == 1){
								$auxcont = $auxcont + 1;
								$factDetalle = new FacturaDetalle();
								$factDetalle->cantidadPorEmpaque = "1";
								$factDetalle->cantidadReal = number_format($art_tot_cant, 2, '.', '');
								$factDetalle->cantidadRealUnidadMedida = "WSD"; 
								$factDetalle->cantidadUnidades = number_format($art_tot_cant, 2, '.', '');
								$factDetalle->codigoProducto = $art_ref;
								$factDetalle->codigoTipoPrecio = '01';
								if($grts == 3){$Mgrts=1;}
								$factDetalle->descripcion = $art_nombre;
								$factDetalle->descripcionTecnica = "";
								$factDetalle->estandarCodigo = "999";
								$factDetalle->estandarCodigoProducto = $this->dsgr[0][2];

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

								$pre_ven_ref    = $art_precio_fact; 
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
							}else{

								$dporx = 0;
								$impust = [];
								$retenciones2 = [];

								$itemss = [
									"sku" => $art_ref,
									"quantity" => (float)$art_tot_cant,
									"description" => $art_nombre,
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
												$full= ["tax_category" => "IMP_CONSUMO_DEPARTAMENTAL", "tax_amount"=> (int)$valimpp1];
											}
										}
										array_push($impust, $full); 
									}

									if($valimpp2 > 0 ){
										$full= ["tax_category" => "IMP_CONSUMO_LICOR", "tax_amount" => (int)$valimpp2];
										array_push($impust, $full); 
									}

									$itemss["taxes"] = $impust;

									if($tot_retef > 0){


										if($this->inserted[0][2] == 2 and !empty($datos_grup)){

											$gpuax = implode(",", array_column($datos_grup, 'id_grupo'));

											 
      $nm_select = "select t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje
                                        FROM grupo gr JOIN tipo_retenciones t 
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
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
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

							$tot_fact += ($bols == 1) ? $valimpp1 : ($art_tot+$vlr_auxx);

							$sql = "INSERT INTO factura_detalle_caja(id_factura, articulo, cant, precio_venta, dscto_apli,
							iva_valor,preciofinal,usuario,centroc,tipodescuento,vr_costopromedio,costopromedio_total,
							vr_costopromedioniif,costopromedioniif_total,dscto_siniva_venta,grupo_art,impoconsumo_valor,impo_valor2,
							porbase,apliva,ivaobs,incobs,otrobs,pre_real,nombre,iva) 
							VALUES ($new_id,$art_id,$art_tot_cant,$art_precio_fact,$art_tot_desc,$art_tot_iva,$art_tot,'$user',$cc,
							$cliente_tipo,$art_costoprom,$costoprom_total,$art_costoprom_niif,$costoprom_total_niif,$art_desc_siniv,
							$grupo_arti,$valimpp1,$valimpp2,$p_base,$iva_art,$art_tot_iva,$valimpp1,$valimpp2,$art_tot,'$art_nombre',$art_dsi)";
								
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
						}

						if($empser == 1){
							$sumiva=0;
							$sumimp=0;
							$sumotr=0;

							 
      $nm_select = "select (apliva),sum(round(pre_real/porbase,2)),sum(ivaobs) 
                        from factura_detalle_caja where id_factura=$new_id and pre_real>0 and
                        (select g.excluido from grupo as g where g.idgrupo=grupo_art) !=1 group by apliva order by apliva desc"; 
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
								 
      $nm_select = "select coalesce(round(((d.incobs/(d.pre_real/d.porbase))*100),2),0) imp,
								sum(d.pre_real/d.porbase),
								sum(d.incobs),
								sum((d.incobs/d.cant)),
								g.impuesto_bolsa,
								COALESCE((select porcentaje from tabla_otros_impuestos where id=g.otros_imp_ventas),0) imp2,
								COALESCE((select CONCAT(porcentaje+dinero) from tabla_otros_impuestos where id=g.otros_imp_ventas),'') agr
								from factura_detalle_caja d left join grupo g ON(d.grupo_art=g.idgrupo) 
								where d.id_factura=$new_id AND d.incobs>0 group by agr order by imp2 asc"; 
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

									if($sumimp1 >0){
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
								 
      $nm_select = "select coalesce(round(((d.otrobs/(d.pre_real/d.porbase))*100),2),0) as imp,
								sum(d.pre_real/d.porbase),sum(d.otrobs),sum(d.otrobs/d.cant),
								COALESCE((select porcentaje from tabla_otros_impuestos where id=g.otros_imp_ventas),0) imp2,
								COALESCE((select CONCAT(porcentaje+dinero) from tabla_otros_impuestos where id=g.otros_imp_ventas2),'') agr
								from factura_detalle_caja d left join grupo g ON(d.grupo_art=g.idgrupo) where d.id_factura=$new_id 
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

									 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
									SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
									SUM((SELECT SUM($badd) FROM factura_detalle_caja WHERE id_factura=$new_id AND grupo_art=gr.idgrupo)) as BT
									FROM grupo gr JOIN tipo_retenciones t 
									ON (t.id=gr.retegrupo_vta) 
									WHERE gr.idgrupo IN 
									(SELECT grupo_art FROM factura_detalle_caja WHERE id_factura=$new_id GROUP BY grupo_art) 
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
									 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from 
                                	tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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


									$dtprx = (!empty($this->dsret )) ? $this->dsret[0][0] : round(($tot_retef/$base_rete)*100,2);
									$tot_rete = ((int)(($base_rete*($dtprx/100)) * 100)) /100; 

									$objImpGen1 = new FacturaImpuestos();
									$objImpGen1->baseImponibleTOTALImp = number_format($base_rete, 2,'.','');
									$objImpGen1->codigoTOTALImp = "06";
									$objImpGen1->controlInterno = "";
									$objImpGen1->porcentajeTOTALImp = (!empty($dtprx)) ? number_format($dtprx, 2,'.','') : "0.00";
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

							if($tot_reteiv > 0){

								 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta 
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
								 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
                            	tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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

							$Efactura->consecutivoDocumento=($manpreff != 1) ? strval($conse) : str_replace(' ', '', $cod);
							$Efactura->fechaEmision = $fecha_act;

							$Efactura->moneda = "COP";
							$Efactura->rangoNumeracion = $prefijo."-".$rangoo;
							$Efactura->tipoDocumento =  "01";
							$Efactura->tipoOperacion =  "10";

							$Efactura->totalBaseImponible = number_format($baseimp, 2,'.','');
							$TBCI2 = $baseimp3 + $sumiva + $sumimp + $sumotr;

							if($otrdsto > 0){
								$IA = new strings();
								$IA->string[0] = strval($observ);   
								$Efactura->informacionAdicional = $IA;

								$dectot = new CargosDescuentos;
								$dporxt=round(($otrdsto/$baseimp3)*100,2);

								$dectot->codigo = "11";
								$dectot->descripcion = "OTRO DESCUENTO";
								$dectot->indicador = "0";
								$dectot->monto = number_format($otrdsto, 2, '.', '');
								$dectot->montoBase = number_format($baseimp3, 2, '.', '');
								$dectot->porcentaje = number_format($dporxt, 2, '.', '');
								$dectot->secuencia = "1";  

								array_push($Efactura->cargosDescuentos, $dectot);
								$Efactura->totalDescuentos = number_format($otrdsto, 2, '.', '');
							}else{
								$IA = new strings();     
								$IA->string[0] = strval($observ);
								$Efactura->informacionAdicional = $IA;

								$Efactura->totalDescuentos = '0.00';    
							}

							$totmon = ($TBCI2-$ivagrts);
							$rdapl = round($totmon - $tot_fact,2);

							$Efactura->totalBrutoConImpuesto = number_format($TBCI2, 2,'.','');
							$Efactura->totalMonto = number_format(($totmon+($rdapl*-1)), 2,'.','');
							$Efactura->totalProductos = strval($auxcont);
							$Efactura->totalSinImpuestos = number_format($baseimp3, 2,'.','');

							$totreten = ($tot_reteic + $tot_reteiv + $tot_retef);
							$vlrtot   = ($totmon+($rdapl*-1)) - $totreten;
							$letras2  = $this->numtoletras($vlrtot);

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
						}else{

							$Efactura["items"] = $itemsg;
							$retenciones = [];
							if($tot_retef > 0){
								if($this->inserted[0][2] != 2){
									 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente 
                                from tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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

								 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from 
                            tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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

								 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come 
                            from tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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

							if($otrdsto > 0){
								$Efactura["charges"] = [[
									"base_amount" => $otrdsto,
									"reason" => "DESCUENTO GENERAL",
									"discount" => true
								]];
							}

							if($tot_retef > 0 or $tot_reteiv > 0 or $tot_reteic > 0){
								$Efactura["retentions"] = $retenciones;
							}   
							if($observ != ''){$Efactura["notes"][0] = strval($observ);} 
						}

						$cajapal = (!empty($this->ds_cajero[0][10])) ? $this->ds_cajero[0][10] : $user;

						if($medio_pago != null and $FEsave != 1){
							if(count($medio_pago) == 1){
								$medio = $medio_pago[0]["medio"];
								$operador = $medio_pago[0]["operador"];
								$baucher = (!empty($medio_pago[0]["baucher"])) ? $medio_pago[0]["baucher"] : "" ;
								 
      $nm_select = "SELECT tipo_medio FROM medios_pago WHERE id_medio=".$medio; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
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
										
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,monto,                                     	operador_name) VALUES ($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal);

										if($empser == 1){
											$pagos = new MediosDePago();
											$pagos->medioPago = "10";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "01";  

											$Efactura->mediosDePago[0] = $pagos;
										}else{
											$Efactura["payment_means"] = "CASH";
										}
										break;
									case 2:
										 
      $nm_select = "SELECT tarjeta FROM comision_bancos WHERE id_comi=$operador and tipo=2"; 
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
										$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "CREDIT_CARD" ;
										$arr_tarj=$this->comision_tarjetas($tot,$tot_iva,$operador);
										
     $nm_select = "INSERT INTO factura_detalle_pago (id_factura, medio_pago, medio_pago_operador,                                     	monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva)                                      	VALUES ($new_id, $medio, $operador, $tot,'$nombre_oper', '$baucher', $arr_tarj[0],                                     	$arr_tarj[1],$arr_tarj[2],$arr_tarj[3])"; 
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
																 $arr_tarj[0],$arr_tarj[1],$arr_tarj[2],$arr_tarj[3],$fecha_act);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal);

										if($empser == 1){
											$pagos = new MediosDePago();
											$pagos->medioPago = "48";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "02";  

											$Efactura->mediosDePago[0] = $pagos;
										}else{
											$Efactura["payment_means"] = "CREDIT_CARD";
										}
										break;
									case 4:
										 
      $nm_select = "SELECT tarjeta FROM comision_bancos WHERE id_comi=$operador and tipo=4"; 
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
										$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "DEBIT_CARD" ;
										$arr_tarjcre=$this->comision_tarjetas($tot,$tot_iva,$operador);
										
     $nm_select = "INSERT INTO factura_detalle_pago (id_factura, medio_pago, medio_pago_operador,                        										monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva)                                    	 	VALUES($new_id,$medio,$operador,$tot,'$nombre_oper','$baucher', $arr_tarjcre[0],                                     	$arr_tarjcre[1],$arr_tarjcre[2],$arr_tarjcre[3])"; 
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
																 $arr_tarjcre[0],$arr_tarjcre[1],$arr_tarjcre[2],$arr_tarjcre[3],$fecha_act);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal);   

										if($empser == 1){
											$pagos = new MediosDePago();
											$pagos->medioPago = "49";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "03";  

											$Efactura->mediosDePago[0] = $pagos;
										}else{
											$Efactura["payment_means"] = "DEBIT_CARD";
										}
										break;

									case 6:					
										
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador, 										monto,operador_name,numero_tarjeta) VALUES($new_id,$medio,$operador,$tot,'TRANSFERENCIA','$baucher')"; 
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

										 
      $nm_select = "SELECT id, (select nombre from tipos_movimiento where id_mov=$tipo_venta) 
										FROM terceros WHERE trim(identificacion) = (SELECT trim(identificacion) 
										from entidad_banco where id = (select banco FROM cuentas_bancarias WHERE id_cuenta = $baucher))"; 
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

										
     $nm_select = "INSERT INTO movimientos_cuentas_bancarias(fecha, centro_costo, matriz,tipo_mov,nombre_mov, usuario, 										tercero, valor_movimiento, detalle, cuenta, documento, cod_documento, subcentro) VALUES 										('$fecha_act',$cc,$emp,$tipo_venta,'$nommov','$user',$id_banco,$tot,'$texto',$baucher,$new_id,'$cod',$sub_cc)"; 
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

										$this->act_saldo_cuenta_bancaria($baucher,$tot);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal);

										if($empser == 1){
											$pagos = new MediosDePago();
											$pagos->medioPago = "31";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "08";  

											$Efactura->mediosDePago[0] = $pagos;
										}else{
											$Efactura["payment_means"] = "DEBIT_TRANSFER";
										}   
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

													
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                                             		monto,operador_name) VALUES ($new_id,$medio,$idmov_ban_caja,$vr_anti_cruce,'$aser')"; 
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

													
     $nm_select = "INSERT INTO cruce_anticipos(id_mov_cliente,valor_anticipo,vr_anti_cruce,                                             		idmov_ban_caja,id_fact) VALUES ($id_mov_cliente,$valor_anticipo,$vr_anti_cruce,                                             		$idmov_ban_caja,$new_id)"; 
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

													
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=$nuevo_saldo WHERE                                              		id_movcliente=$id_mov_cliente"; 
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

													$this->guardar_movimiento_caja($new_id,$tot_antic,$medio,$tipo_venta,$fecha_act,$cajapal);
													if($tipo_venta == 6){
														
     $nm_select = "UPDATE factura_caja SET saldo_credito=saldo_credito-$vr_anti_cruce                                                 		WHERE id_t=$new_id"; 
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

											if($empser == 1){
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
											}else{
												$Efactura["payment_means"] = "CASH";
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

													
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                                             		monto,operador_name) VALUES($new_id,$medio,$idnota,$tot_nota,'$sernota')"; 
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

													
     $nm_select = "UPDATE notas_credito SET saldo=$new_saldo WHERE idnota=$idnota and                                              		serial='$sernota' and saldo=$salnota"; 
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

													 
      $nm_select = "SELECT mov_cli FROM notas_credito WHERE idnota=$idnota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnot = array();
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

														
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=$new_saldo                                                  		WHERE id_movcliente=".$this->dsnot[0][0] ; 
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

														$this->guardar_movimiento_caja($new_id,$tot_nota,$medio,$tipo_venta,$fecha_act,$cajapal);
														if($tipo_venta == 6){
															
     $nm_select = "UPDATE factura_caja SET saldo_credito=saldo_credito-$tot_nota                                                     		WHERE id_t = $new_id"; 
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
											if($empser == 1){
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
											}else{
												$Efactura["payment_means"] = "CASH";
											}

										}
										break;
									default:
										if($tipo_venta != 6){
											
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                                     		monto,operador_name) VALUES ($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal);

											if($empser == 1){
												$pagos = new MediosDePago();
												$pagos->medioPago = "1";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "07";  

												$Efactura->mediosDePago[0] = $pagos;
											}else{
												$Efactura["payment_means"] = "CASH";
											}
										}
										break;
								}
							}else{
								if($empser != 1){$Efactura["payment_means"] = "CASH";}
								foreach($medio_pago as $MP){

									$monto = $MP["monto"];
									$medio = $MP["medio"];
									$operador = $MP["operador"];
									$baucher = (!empty($MP["baucher"])) ? $MP["baucher"] : "" ;
									 
      $nm_select = "SELECT tipo_medio FROM medios_pago WHERE id_medio=".$medio; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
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
											
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,monto,                                         	operador_name) VALUES ($new_id,$medio,$operador,($monto-$tot_cambio),'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,($monto-$tot_cambio),$medio,$tipo_venta,$fecha_act,$cajapal);

											if($empser == 1){
												$pagos = new MediosDePago();
												$pagos->medioPago = "10";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "01";  

												$Efactura->mediosDePago[0] = $pagos;
											}
										break;
										case 2:
											 
      $nm_select = "SELECT tarjeta FROM comision_bancos WHERE id_comi=$operador and tipo=2"; 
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
											$arr_tarj2=$this->comision_tarjetas($monto,-1,$operador);  
											
     $nm_select = "INSERT INTO factura_detalle_pago (id_factura, medio_pago, medio_pago_operador,                                              	monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva)                                          	VALUES($new_id,$medio,$operador,$monto,'$nombre_oper','$baucher',$arr_tarj2[0],                                         	$arr_tarj2[1],$arr_tarj2[2],$arr_tarj2[3])"; 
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
																	 $arr_tarj2[0],$arr_tarj2[1],$arr_tarj2[2],$arr_tarj2[3],$fecha_act);    
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal);

											if($empser == 1){
												$pagos = new MediosDePago();
												$pagos->medioPago = "48";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "02";  

												$Efactura->mediosDePago[0] = $pagos;
											}
											break;
										case 4:
											 
      $nm_select = "SELECT tarjeta FROM comision_bancos WHERE id_comi=$operador and tipo=4"; 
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
											$arr_tarj4=$this->comision_tarjetas($monto,-1,$operador);  
											
     $nm_select = "INSERT INTO factura_detalle_pago (id_factura, medio_pago, medio_pago_operador,                                         	monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva)                                          	VALUES($new_id,$medio,$operador,$monto,'$nombre_oper','$baucher',$arr_tarj4[0],                                         	$arr_tarj4[1],$arr_tarj4[2],$arr_tarj4[3])"; 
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
																	 $arr_tarj4[0],$arr_tarj4[1],$arr_tarj4[2],$arr_tarj4[3],$fecha_act);    
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal);

											if($empser == 1){
												$pagos = new MediosDePago();
												$pagos->medioPago = "49";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "03";  

												$Efactura->mediosDePago[0] = $pagos;
											}
										break;

										case 6:					
											
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador, 											monto,operador_name,numero_tarjeta) VALUES($new_id,$medio,$operador,$monto,'TRANSFERENCIA','$baucher')"; 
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

											 
      $nm_select = "SELECT id, (select nombre from tipos_movimiento where id_mov=$tipo_venta) 
											FROM terceros WHERE trim(identificacion) = (SELECT trim(identificacion) 
											from entidad_banco where id = (select banco FROM cuentas_bancarias WHERE id_cuenta = $baucher))"; 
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

											
     $nm_select = "INSERT INTO movimientos_cuentas_bancarias(fecha, centro_costo, matriz,tipo_mov,nombre_mov, 											usuario,tercero, valor_movimiento, detalle, cuenta, documento, cod_documento, subcentro) VALUES 											('$fecha_act',$cc,$emp,$tipo_venta,'$nommov','$user',$id_banco,$monto,'$texto',$baucher,$new_id, 											'$cod',$sub_cc)"; 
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

											$this->act_saldo_cuenta_bancaria($baucher,$monto);
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal);

											if($empser == 1){
												$pagos = new MediosDePago();
												$pagos->medioPago = "31";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "08";  

												$Efactura->mediosDePago[0] = $pagos;
											}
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

														
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                                                 monto,operador_name) VALUES ($new_id,$medio,$idmov_ban_caja,$vr_anti_cruce,'$aser')"; 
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

														
     $nm_select = "INSERT INTO cruce_anticipos(id_mov_cliente,valor_anticipo,vr_anti_cruce,                                                 idmov_ban_caja,id_fact) VALUES ($id_mov_cliente,$valor_anticipo,$vr_anti_cruce,                                                 $idmov_ban_caja,$new_id)"; 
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

														
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=$nuevo_saldo WHERE                                                  id_movcliente=$id_mov_cliente"; 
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

														$this->guardar_movimiento_caja($new_id,$tot_antic,$medio,$tipo_venta,$fecha_act,$cajapal);
														if($tipo_venta == 6){
															
     $nm_select = "UPDATE factura_caja SET saldo_credito=saldo_credito-$vr_anti_cruce                                                     WHERE id_t=$new_id"; 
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
												if($empser == 1){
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

														
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                                                 		monto,operador_name) VALUES($new_id,$medio,$idnota,$tot_nota,'$sernota')"; 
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

														
     $nm_select = "UPDATE notas_credito SET saldo=$new_saldo WHERE idnota=$idnota and                                                  		serial='$sernota' and saldo=$salnota"; 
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

														 
      $nm_select = "SELECT mov_cli FROM notas_credito WHERE idnota=$idnota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnot = array();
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

															
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=$new_saldo                                                      		WHERE id_movcliente=".$this->dsnot[0][0] ; 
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

															$this->guardar_movimiento_caja($new_id,$tot_nota,$medio,$tipo_venta,$fecha_act,$cajapal);
															if($tipo_venta == 6){
																
     $nm_select = "UPDATE factura_caja SET saldo_credito=saldo_credito-$tot_nota                                                        			WHERE id_t = $new_id"; 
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
												if($empser == 1){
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
											}
											break;
										default:
											if($tipo_venta != 6){
												
     $nm_select = "INSERT INTO factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                                         		monto,operador_name) VALUES($new_id,$medio,$operador,$monto-$tot_cambio,'EFECTIVO')"; 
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
												$this->guardar_movimiento_caja($new_id,$monto-$tot_cambio,$medio,$tipo_venta,$fecha_act,$cajapal); 

												if($empser == 1){
													$pagos = new MediosDePago();
													$pagos->medioPago = "1";
													$pagos->metodoDePago = "1";
													$pagos->numeroDeReferencia = "07";  
													array_push($Efactura->mediosDePago, $pagos);
												}
											}
											break;
									}
								}
								if($tipo_venta != 6 and $auxpago == 1){
									if($empser == 1){
										$pagos = new MediosDePago();
										$pagos->medioPago = "1";
										$pagos->metodoDePago = "1";
										$pagos->numeroDeReferencia = "05";  
										array_push($Efactura->mediosDePago, $pagos);
									}
								}
							}
						}

						if($empser == 1){

							$extt2 = new Extras();
							$extt2->controlInterno1 = "TOTAL a Pagar";
							$extt2->controlInterno2 = "";
							$extt2->nombre = "5170003";
							$extt2->pdf = "1";
							$extt2->valor = number_format($vlrtot, 2,'.',',');
							$extt2->xml = "0";
							array_push($Efactura->extras, $extt2);
						}

						 
      $nm_select = "SELECT saldo_credito FROM factura_caja WHERE id_t=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cred = array();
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
							$this->actualizar_factura($new_id);
							$this->guardar_movimiento_cliente($fecha_ven,$cliente_id,$tipo_venta,$new_id,$tot,$fecha_act);
							
     $nm_select = "UPDATE solicitud_cupo_cliente SET adicion=0 where cliente=$cliente_id and adicion>0 and                          	estado=2 and date(fecha_soli)=CURDATE()"; 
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
								$formulario_venta = $this->detalles_formulario(16);
								$tipo_formulario=16;
							}else{

								if($empser == 1){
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
								}
								$formulario_venta = $this->detalles_formulario(2);
								$tipo_formulario=2;
							}

							if(!empty($cliente_cuenta) && $formulario_venta["existe"] == true ){
								$this->asientos_contables($new_id,$formulario_venta["fuente"],$tipo_formulario,$fecha_act);
							}

							$reserva = 0 ;
							
							$this->afectar_inventario(
								$new_id,
								$cod,
								$data["tipo_venta"],
								$idped,
								$user,
								$cc,
								$sub_cc,
								$emp,
								$fecha_act
							);
							
							$this->sc_temp_cotiza_hotel='';

						}else{
							if($empser == 1){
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
						}

						if($FEH){
							if($empser == 1){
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
								$EACT = ['send_dian' => $env_dian, 'send_email'  =>  true];
								$url2 = "https://api.dataico.com/direct/dataico_api/v2/invoices";

								$ch   = curl_init($url2);
								$data2 = array(
									'actions'  => $EACT,
									'invoice'  => $Efactura
								);
								$payload = json_encode($data2);
								curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
								curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json','auth-token:'.$tokkpa));
								curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
								$resultadoss = json_decode(curl_exec($ch),true);
								$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
								curl_close($ch);
							}
						}else{
							$resultadoss = NULL;
						}

						 
      $nm_select = "SELECT count(id_factura) FROM factura_detalle_caja WHERE id_factura=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rows = array();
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
								
     $nm_select = "UPDATE ws_datos_facturacion_pedido SET fecha_facturacion=NOW()                                  where res_pedido_id=$idped"; 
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
						if($empser == 1){
							$coddian = $resultadoss["codigo"];
							$resultadoss["xml"] = "";
							$tcude = json_encode($resultadoss,JSON_UNESCAPED_UNICODE); $tcude = str_replace("'","",$tcude);
							if(!empty($resultadoss) and ($coddian == 200 or $coddian == 201)){

								$cufee = $resultadoss["cufe"]; 
								$hashh = $resultadoss["hash"]; 
								$qrr = $resultadoss["qr"]; 
								$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE); $xmll = str_replace("'","",$xmll);

								
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,cufe_cude,hash,qr,estado,datos,fta,client)                              VALUES (1,'$cod','$coddian','$cufee','$hashh','$qrr',2,'$xmll',$new_id,$cliente_id)"; 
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

									$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);
									$coig = (!empty($coddian)) ? $coddian : '500';
									$msgg = str_replace("'","",$msgg);


									
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client)                                  VALUES (1,'$cod','$coig','$tcude','$xmll','$msgg',1,$new_id,$cliente_id)"; 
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

									
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,cufe_cude,qr,estado,fta,client)                                  	VALUES (1,'$cod','200','$cufee','$qrr',2,$new_id,$cliente_id)"; 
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
									
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,datos,mensaje,estado,fta,client)                                  	VALUES (1,'$cod','500','$xmll','Error Interno En Web Service',1,$new_id,$cliente_id)"; 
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

									
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,cufe_cude,qr,estado,fta,client)                                  VALUES (1,'$cod','200','$cufee','$qrr',2,$new_id,$cliente_id)"; 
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
							$coddian = $codcurl;
							if(!empty($resultadoss) and ($coddian == 200 or $coddian == 201)){

								$rpstdian = ($resultadoss["dian_status"] != "DIAN_ACEPTADO" and $ambiente2 == "PRODUCCION") ? 1 : 2;
								$cufee= $resultadoss["cufe"];  
								$qrr  = $resultadoss["qrcode"]; 
								$hashh= $resultadoss["uuid"]; 
								$xmll = json_encode($data2); $xmll = str_replace("'","",$xmll);
								$rsp2 = ($rpstdian == 1) ? str_replace("'","",json_encode($resultadoss,JSON_UNESCAPED_UNICODE)) : '';

								if(!empty($nfel_doc)){
									
     $nm_select = "DELETE FROM factura_dian WHERE tipo in (1,4) and estado=1 and factura = '$cod' "; 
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
								
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,cufe_cude,hash,qr,datos,tipocufe,                             	estado,fta,client)  								VALUES (1,'$cod','$coddian','$cufee','$hashh','$qrr','$xmll','$rsp2',$rpstdian,$new_id,$cliente_id)"; 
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
									
     $nm_select = "DELETE FROM factura_dian WHERE tipo in (1,4) and estado=1 and factura = '$cod' "; 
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
								
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,datos,tipocufe,mensaje,estado,fta,client)                              	VALUES (1,'$cod','$coddian','$xmll','$xmll2','$msgg',1,$new_id,$cliente_id)"; 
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
								
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,datos,mensaje,estado,fta,client)                              	VALUES (1,'$cod','500','$xmll','Error Interno En Web Service',1,$new_id,$cliente_id)"; 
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
						}
					}else{
						$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE); 
						
     $nm_select = "UPDATE datos_factura SET dian='$xmll' WHERE factura='$cod'"; 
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

					if(isset($tipo_printer) and ($tipo_venta == 5)){
						if($tipo_printer == 2){
							$params = [
								"id_fact" => $new_id,
								"codigo" => $cod,
								"inserted" => $inserte,
								"complete" => $complete, 
								"FE" => $Efactura,
								"message" => $mensajj,
								"REE" => $resultadoss  
							];
						}else{

							$data["resolucion"] = $resolucion;
							$data["nit"] = $this->sc_temp_nit_dig;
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
							$data["tipo_doc"] = 'ORIGINAL';

							 
      $nm_select = "Select nit_oculto, razon_oculto from centrocostos as CC where codigoempresa=$cc"; 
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
									$data["cc_matriz"] = $this->evado[0][1];  
								}
								if(!empty($this->evado[0][0])){
									$data["nit"] = $this->evado[0][0];       
								}
							}

							if($data["s_comedor"] != 1){
								$factura = $this->renderizar_factura($data,$observ,$reserva);
							}else{
								$data["id_fac"] = $new_id;
								$factura = $this->servicio_comedor($data);
							}

							$data_res = json_encode($data,JSON_UNESCAPED_UNICODE);

							$params = [
								"id_cot" => $new_id,
								"codigo" => $cod,
								"inserted" => $inserte,
								"complete" => $complete,
								"data" => $data_res,
								"factura" => $factura, 
								"FE" => $Efactura, 
								"message" => $mensajj,
								"REE" => $resultadoss
							];
						}
					}

					if(isset($tipo_printer) and ($tipo_venta == 6)){
						if($tipo_printer == 2){
							$params = [
								"id_fact" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"FE" => $Efactura, 
								"message" => $mensajj,
								"REE" => $resultadoss 
							];
						}else{

							$data["resolucion"] = $resolucion;
							$data["nit"] = $this->sc_temp_nit_dig;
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
							$data["tipo_doc"] = 'ORIGINAL';

							 
      $nm_select = "Select nit_oculto, razon_oculto from centrocostos as CC where codigoempresa=$cc"; 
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
									$data["cc_matriz"] = $this->evado[0][1];  
								}
								if(!empty($this->evado[0][0])){
									$data["nit"] = $this->evado[0][0];       
								}
							}

							if($data["s_comedor"] != 1){
								$factura = $this->renderizar_factura($data,$observ,$reserva);
							}else{
								$data["id_fac"] = $new_id;
								$factura = $this->servicio_comedor($data);
							}

							$data_res = json_encode($data,JSON_UNESCAPED_UNICODE);

							$params = [
								"id_cot" => $new_id,
								"codigo" => $cod,
								"inserted" => $inserte,
								"complete" => $complete,
								"data" => $data_res,
								"factura" => $factura, 
								"FE" => $Efactura, 
								"message" => $mensajj,
								"REE" => $resultadoss
							];
						}
					}
					if($FEsave == 1){
						
     $nm_select = "UPDATE factura_caja SET estado=2 WHERE id_t=$new_id"; 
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
					$params = ["inserted" => false, "message" => $mensajj];
				}
			}else{
				$params = ["inserted" => false];
			}
			
			$returnData = $params;
			
		break;
			
		case 'IMPRIMIR_FACTURA':
			
			$params = null;
			
			if(isset($dataRequest['invoice_id'])) {
				$factura_id = $this->Db->qstr($dataRequest['invoice_id']);
				$order_id = $this->Db->qstr($dataRequest['order_id']);

				 
      $nm_select = "
					SELECT 
						id_t,
						usuario,
						fecha_fact,
						tipo_pago,
						cant_total,
						subtotal,
						impo_consumo,
						valor_neto,
						valor_pagado,
						valor_cambio,
						tipo_venta,
						id_ptv,
						resolucion_dian,
						propina,
						impo_consumo2,
						otros_dscto_excento,
						valor_iva,
						saldo_credito,
						reteiva,
						reteica,
						retefuente,
						doc_factura
					FROM 
						factura_caja 
					WHERE 
						id_t = $factura_id
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fac = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_fac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fac = false;
          $this->ds_fac_erro = $this->Db->ErrorMsg();
      } 
;
				
				if (!empty($this->ds_fac )) {
					$id_fac 	= $this->ds_fac[0][0];
					$user 		= $this->ds_fac[0][1];
					$fecha_act 	= $this->ds_fac[0][2];
					$m_p 		= $this->ds_fac[0][3];
					
					if ($m_p == -1) {
						$data["medio_pago_name"] = "MIXTO";
					} else {
						 
      $nm_select = "SELECT nombre from medios_pago WHERE id_medio=$m_p"; 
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
						$data["medio_pago_name"] = $m_p == 3 ? 'CREDITO' : $this->ds_mediop[0][0]; 
					}
					
					$data["cant"] 		= $this->ds_fac[0][4];
					$data["subtotal"] 	= $this->ds_fac[0][5];
					$data["descuento"] 	= 0;
					$data["tot_retef"] 	= $this->ds_fac[0][20];
					$data["tot_reteiv"] = $this->ds_fac[0][18];
					$data["tot_reteic"] = $this->ds_fac[0][19];
					$data["tot_impo"] 	= $this->ds_fac[0][6];
					$data["tot_impo2"] 	= $this->ds_fac[0][14];
					$data["otrdsto"] 	= $this->ds_fac[0][15];
					$data["iva"] 		= $this->ds_fac[0][16];
					$data["total"] 		= $this->ds_fac[0][7];
					$data["tot_pagado"] = $this->ds_fac[0][8];
					$data["cambio"] 	= $this->ds_fac[0][9];
					$data["propina"]	= $this->ds_fac[0][13];
					$data["saldo"] 		= $this->ds_fac[0][17];

					$idptv 		= $this->ds_fac[0][11];
					$resolucion = $this->ds_fac[0][12];
					
					 
      $nm_select = "Select centrocostos, razonsocial, direccion, telempresa, correo, (SELECT nombremunicipio 
					FROM municipio WHERE idmunicipios = CC.municipio) as municipio, (SELECT nombre FROM departamento WHERE 
					iddepartamento = CC.departamento) as departamento from centrocostos as CC where codigoempresa=$cc"; 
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

					 
      $nm_select = "SELECT sigla as caja, (SELECT CONCAT(primer_nombre,' ',segundo_nombre,' ',
					primer_apellido,' ',segundo_apellido) as cajer FROM empleados WHERE id_t = (SELECT name FROM sec_users WHERE 
					login='$user')),tipo_cuenta FROM ptv WHERE id_ptv = $idptv "; 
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

					$pvt_caja 		= !empty($this->ds_cajero[0][0]) ? $this->ds_cajero[0][0] : "CAJA" ;
					$pvt_cajero		= !empty($this->ds_cajero[0][1]) ? $this->ds_cajero[0][1] : "CAJERO" ;
					$cliente_cuenta = !empty($this->ds_cajero[0][2]) ? $this->ds_cajero[0][2] : 0 ;

					$cc_nombre 		= !empty($this->ds4[0][1]) ? $this->ds4[0][1] : "Nombre del centro de costos" ;
					$cc_direccion 	= !empty($this->ds4[0][2]) ? $this->ds4[0][2] : "dirección del centro de costos" ;
					$cc_tel 		= !empty($this->ds4[0][3]) ? $this->ds4[0][3] : "Teléfono" ;
					$cc_correo 		= !empty($this->ds4[0][4]) ? $this->ds4[0][4] : "Correo" ;
					$cc_mun 		= !empty($this->ds4[0][5]) ? $this->ds4[0][5] : "Municipio" ;
					$cc_dep			= !empty($this->ds4[0][6]) ? $this->ds4[0][6] : "Departamento" ;

					 
      $nm_select = "SELECT M.razonsocial, (SELECT R.descripcion FROM regimen as R WHERE R.id = M.regimen), 
					(SELECT C.descripcion FROM clase_contribuyente as C WHERE C.id=M.clase_contribuyente) FROM empresa_matriz as M"; 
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
					
					$cc_matriz 			= !empty($this->info_matriz ) ? $this->info_matriz[0][0] : "Empresa matriz";
					$cc_matriz_regimen 	= !empty($this->info_matriz ) ? $this->info_matriz[0][1] : "";
					$cc_matriz_clase 	= !empty($this->info_matriz ) && $this->info_matriz[0][2] != '' ? " - ".$this->info_matriz[0][2] : "";

					$data["cc_matriz"] 	= $cc_matriz;
					$data["cc_regimen"] = $cc_matriz_regimen."".$cc_matriz_clase;
					
					$pedido = $this->get_pedido($order_id);

					$data["resolucion"] 		= $resolucion;
					$data["nit"] 				= $this->sc_temp_nit_dig;
					$data["cc_nombre"] 			= $cc_nombre;
					$data["cc_direccion"] 		= $cc_direccion;
					$data["cc_tel"] 			= $cc_tel;
					$data["cc_correo"] 			= $cc_correo;
					$data["cc_municipio"] 		= $cc_mun;
					$data["cc_departamento"] 	= $cc_dep;
					$data["caja"] 				= $pvt_caja;
					$data["cajero"] 			= $pvt_cajero;
					$data["fecha_actual"] 		= $fecha_act;
					$data["codigo_fac"] 		= $this->ds_fac[0][21];
					$data["id_fac"] 			= $id_fac;
					$data["localizador"] 		= $pedido['localizador'];
					$data["mesa"] 				= $pedido['mesa'];
					$data["tipo_doc"] 			= 'COPIA';

					 
      $nm_select = "Select nit_oculto, razon_oculto from centrocostos as CC where codigoempresa=$cc"; 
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
							$data["cc_matriz"] = $this->evado[0][1];  
						}
						if(!empty($this->evado[0][0])){
							$data["nit"] = $this->evado[0][0];       
						}
					}

					$sql3 = "SELECT cliente, (SELECT identificacion FROM clientes WHERE id_cliente = cliente), (SELECT 
					razon_social FROM clientes WHERE id_cliente = cliente) FROM factura_caja WHERE id_t = $id_fac";
					 
      $nm_select = $sql3; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos3 = false;
          $this->datos3_erro = $this->Db->ErrorMsg();
      } 
;

					$data["cedula"] 		= !empty($this->datos3[0][1]) ? $this->datos3[0][1] : 'NINGUNA';
					$data["cliente_nombre"] = !empty($this->datos3[0][2]) ? $this->datos3[0][2] : 'VENTA DE CONTADO';
					
					$params = ["factura" => $this->imp_factura($data)];
					
				}
				
			}
			
			$returnData = $params;
			
		break;
			
		case "IMPRIMIR_PREFACTURA":
			
			if(isset($dataRequest['data'])){
			
				$data = $dataRequest['data'];
				$user = $this->sc_temp_usr_login;
				$fecha_act = date("Y-m-d H:i:s");

				 
      $nm_select = "
					SELECT 
						centrocostos, 
						razonsocial, 
						direccion, 
						telempresa, 
						correo, 
						(SELECT nombremunicipio FROM municipio WHERE idmunicipios = CC.municipio) as municipio, 
						(SELECT nombre FROM departamento WHERE iddepartamento = CC.departamento) as departamento 
					FROM 
						centrocostos as CC 
					WHERE 
						codigoempresa = $cc
				"; 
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

				 
      $nm_select = "
					SELECT 
						M.razonsocial, 
						(SELECT R.descripcion FROM regimen as R WHERE R.id = M.regimen), 
						(SELECT C.descripcion FROM clase_contribuyente as C WHERE C.id=M.clase_contribuyente) 
					FROM 
						empresa_matriz as M
				"; 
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
				$cc_matriz_clase = (!empty($this->info_matriz ) and $this->info_matriz[0][2]!='') ? " - ".$this->info_matriz[0][2] : "";

				 
      $nm_select = "
					SELECT 
						sigla as caja, 
						(SELECT CONCAT_WS(' ', primer_nombre, segundo_nombre, primer_apellido, segundo_apellido) as cajer 
						FROM empleados 
						WHERE id_t = cajero),
						tipo_cuenta 
					FROM 
						ptv 
					WHERE 
						cajero = (SELECT name FROM sec_users WHERE login = '$user')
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

				$pvt_caja = (!empty($this->ds_cajero[0][0])) ? $this->ds_cajero[0][0] : "CAJA" ;
				$pvt_cajero= (!empty($this->ds_cajero[0][1])) ? $this->ds_cajero[0][1] : "CAJERO" ;

				$cc_nombre = (!empty($this->ds4[0][1])) ? $this->ds4[0][1] : "Nombre del centro de costos" ;
				$cc_direccion = (!empty($this->ds4[0][2])) ? $this->ds4[0][2] : "dirección del centro de costos" ;
				$cc_tel = (!empty($this->ds4[0][3])) ? $this->ds4[0][3] : "Teléfono" ;
				$cc_correo = (!empty($this->ds4[0][4])) ? $this->ds4[0][4] : "Correo" ;
				$cc_mun = (!empty($this->ds4[0][5])) ? $this->ds4[0][5] : "Municipio" ;
				$cc_dep= (!empty($this->ds4[0][6])) ? $this->ds4[0][6] : "Departamento" ;

				$data["nit"] = $this->sc_temp_nit_dig;
				$data["cc_nombre"] = $cc_nombre;
				$data["cc_direccion"] = $cc_direccion;
				$data["cc_tel"] = $cc_tel;
				$data["cc_correo"] = $cc_correo;
				$data["cc_municipio"] = $cc_mun;
				$data["cc_departamento"] = $cc_dep;
				$data["caja"] = $pvt_caja;
				$data["cajero"] = $pvt_cajero;
				$data["fecha_actual"] = $fecha_act;
				$data["cc_matriz"] = $cc_matriz;
				$data["cc_regimen"] = $cc_matriz_regimen."".$cc_matriz_clase;
				$data["saldo"] = 0;
				$data["tipo_doc"] = 'PRE-FACTURA';
				
				$factura = $this->renderizar_preimpresion($data);
				
				$params = ["impresion" => $factura, 'datos' => $data, 'ok' => true];
			} else {
				$params = ['ok' => false];
			}
			
			$returnData = $params;
        break;
			
	}
	
	
} else {
	$returnData = msg(0, 405, 'Method Not Allowed');
}

echo json_encode($returnData);
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_usr_name)) {$_SESSION['usr_name'] = $this->sc_temp_usr_name;}
if (isset($this->sc_temp_usr_subcentrocostos)) {$_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_cotiza_hotel)) {$_SESSION['cotiza_hotel'] = $this->sc_temp_cotiza_hotel;}
if (isset($this->sc_temp_nit_dig)) {$_SESSION['nit_dig'] = $this->sc_temp_nit_dig;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off'; 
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
function actualizar_factura($idfact)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_matriz'])) {$_SESSION['usr_matriz'] = "";}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

 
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


 
      $nm_select = "select COALESCE(SUM((precio_venta*cant)-(cant*dscto_apli)),0), COALESCE(SUM(precio_venta*cant),0), COALESCE(sum(cant*dscto_apli),0), COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja where id_factura=$idfact and iva_valor=0 and (select impuesto_bolsa from grupo where idgrupo=grupo_art)=0"; 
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

 
      $nm_select = "select COALESCE(SUM((precio_venta*cant)-(cant*dscto_apli)),0), COALESCE(SUM(precio_venta*cant),0), COALESCE(sum(cant*dscto_apli),0), COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja where id_factura=$idfact and iva_valor>0 and (select impuesto_bolsa from grupo where idgrupo=grupo_art)=0"; 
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
$otrodescuentoconiva=$dsconiva[0][2];
$mcia_inv_cpiva=$dsconiva[0][3];


 
      $nm_select = "select SUM((precio_venta*cant)-(cant*dscto_apli)),SUM(precio_venta*cant) from factura_detalle_caja where id_factura=$idfact"; 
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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


     $nm_select = "UPDATE factura_caja SET  base= $valor_brutoconiva,base_sin_iva=$sin_iva, valor_bruto=$valorbruto, base_calculo= $valor_base_rete, base_con_iva=$con_iva, bruto_sin_iva=$valor_brutosiniva, otros_dscto_gravado= $otrodescuentoconiva, costo_mcia_gravada=$mcia_inv_cpiva, costo_mcia_excenta=$mcia_inv_cpsiniva, costo_inv_gravado=$mcia_inv_cpiva,costo_inv_excenta=$mcia_inv_cpsiniva,cree=$valor_cree,descuento_pronto=$valor_pp  WHERE id_t = $idfact"; 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function afectar_inventario($new_id, $cod, $tipo_venta, $idpedido, $userr, $cent, $sub, $emp, $fechaf)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

$PRODUCTO_UNICO  = 1;
$PRODUCTO_INSUMO = 2;
$PRODUCTO_MENU   = 3;
$PRODUCTO_COMBO  = 4;

$momento_actual = date("Y-m-d");

 
      $nm_select = "
	SELECT 
		p.idproducto, 
		p.id_detalle, 
		(SELECT tipo_art_restaurante FROM articulo WHERE idarticulo = p.idproducto), 
		p.cantidad
	FROM 
		res_detalle_pedido p 
	WHERE 
		p.idpedido = $idpedido
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle_pedido = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_detalle_pedido[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_detalle_pedido = false;
          $ds_detalle_pedido_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty($ds_detalle_pedido )) {
	foreach ($ds_detalle_pedido  as $detalle_pedido) {
		$producto_id 				= $detalle_pedido[0];
		$res_detalle_pedido_id 		= $detalle_pedido[1];
		$tipo_producto_restaurante 	= $detalle_pedido[2];
		$producto_cantidad 			= $detalle_pedido[3];
		
		if ($tipo_producto_restaurante == $PRODUCTO_UNICO) {
			
			 
      $nm_select = "
				SELECT 
					cantidad 
				FROM 
					exist_cc_consolidado 
				WHERE 
					centro_costo = $cent AND 
					articulo = $producto_id
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_producto_existencia = array();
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
                        $ds_producto_existencia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_producto_existencia = false;
          $ds_producto_existencia_erro = $this->Db->ErrorMsg();
      } 
;

			$producto_existencias = !empty($ds_producto_existencia ) ? $ds_producto_existencia[0][0] : 0;
			$producto_valor = $this->buscar_costo_promedio($producto_id, $cent, 1);

			if ($producto_cantidad <= $producto_existencias) {

				$producto_cantidad_negativa = $producto_cantidad * -1;

				$this->insertar_kardex(
					$tipo_venta, 
					$cent, 
					$producto_id, 
					$new_id, 
					$producto_cantidad_negativa, 
					$producto_valor, 
					$userr, 
					$emp, 
					1, 
					$cod, 
					$sub, 
					'', 
					$fechaf
				);
			} else {
				$insert_table  = 'res_sin_existencia';
				$insert_fields = array(
					 'fecha' 		=> "NOW()",
					 'producto' 	=> "'$producto_id'",
					 'art' 			=> "'$producto_id'",
					 'cant' 		=> "'$producto_cantidad'",
					 'valor' 		=> "'$producto_valor'",
					 'tipo' 		=> "'2'",
					 'cod' 			=> "'$cod'",
					 'id_pedido' 	=> "'$new_id'",
					 'usuario' 		=> "'$userr'",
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
		
		if (in_array($tipo_producto_restaurante, [$PRODUCTO_COMBO, $PRODUCTO_MENU])) {
			 
      $nm_select = "
				SELECT 
					rfp.idproducto, 
					rfp.cantidad,
					a.tipo_art_restaurante
				FROM 
					res_formula_pedido rfp
					JOIN articulo a ON a.idarticulo = rfp.idproducto
				WHERE 
					id_det_pedido = $res_detalle_pedido_id
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle_combo = array();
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
                        $ds_detalle_combo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_detalle_combo = false;
          $ds_detalle_combo_erro = $this->Db->ErrorMsg();
      } 
;
			
			$combo_valor = 0;
			
			if (!empty($ds_detalle_combo )) {
				foreach ($ds_detalle_combo  as $detalle_combo) {
					
					$combo_producto_id 					= $detalle_combo[0];
					$combo_producto_cantidad 			= $detalle_combo[1];
					$combo_tipo_producto_restaurante 	= $detalle_combo[2];
					
					if ($combo_tipo_producto_restaurante == $PRODUCTO_MENU) {
						 
      $nm_select = "
							SELECT 
								rdc.articulo_res, 
								rdc.cantidad,
								COALESCE(IF(ecc.cantidad > 0, ecc.cantidad, 0), 0),
								COALESCE(IF(ecc.costoprom > 0, ecc.costoprom, 0), 0)
							FROM 
								res_detalle_comerciales rdc 
								LEFT JOIN exist_cc_consolidado ecc ON ecc.articulo = rdc.articulo_res AND ecc.centro_costo = $cent
							WHERE 
								rdc.id_producto = $combo_producto_id
						"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_menu_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_menu_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_menu_detalle = false;
          $ds_menu_detalle_erro = $this->Db->ErrorMsg();
      } 
;

						$combo_menu_valor = 0;
						
						if (!empty($ds_menu_detalle )) {
							foreach ($ds_menu_detalle  as $menu_detalle) {
								
								$menu_producto_id 			  = $menu_detalle[0];
								$menu_producto_cantidad 	  = $menu_detalle[1];
								$menu_producto_existencias 	  = $menu_detalle[2];
								$menu_producto_valor 		  = $menu_detalle[3];
								
								if ( $menu_producto_cantidad <= $menu_producto_existencias ) {
									$menu_producto_cantidad_negativo = $menu_producto_cantidad * -1;
									
									$this->insertar_kardex(
										18, 
										$cent, 
										$menu_producto_id, 
										$new_id, 
										$menu_producto_cantidad_negativo, 
										$menu_producto_valor, 
										$userr, 
										$emp, 
										1, 
										$cod, 
										$sub, 
										'', 
										$fechaf
									);
								} else {
									$insert_table  = 'res_sin_existencia';
									$insert_fields = array(
										 'fecha' 		=> "NOW()",
										 'producto' 	=> "'$combo_producto_id'",
										 'art'			=> "'$menu_producto_id'",
										 'cant'			=> "'$menu_producto_cantidad'",
										 'valor'		=> "'$menu_producto_valor'",
										 'tipo'			=> "'2'",
										 'cod'			=> "'$cod'",
										 'id_pedido'	=> "'$new_id'",
										 'usuario'		=> "'$userr'",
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
								
								$combo_menu_valor += $menu_producto_valor * $menu_producto_cantidad;
							}
							
							$this->insertar_kardex(
								17, 
								$cent, 
								$combo_producto_id, 
								$new_id, 
								$combo_producto_cantidad, 
								$combo_menu_valor, 
								$userr, 
								$emp, 
								1, 
								$cod, 
								$sub, 
								'', 
								$fechaf
							);
							
							$this->calcular_costopromedio_lib_interna(
								$combo_producto_id, 
								$cent, 
								$momento_actual, 
								$combo_producto_cantidad, 
								$combo_menu_valor, 
								$cod, 
								1
							);
							
							$combo_producto_cantidad_negativo = $combo_producto_cantidad * -1;
							
							$this->insertar_kardex(
								23, 
								$cent, 
								$combo_producto_id, 
								$new_id, 
								$combo_producto_cantidad_negativo, 
								$combo_menu_valor, 
								$userr, 
								$emp, 
								1, 
								$cod, 
								$sub, 
								'', 
								$fechaf
							);

							$combo_valor += $combo_menu_valor;
						}
					}
					
					if (in_array($combo_tipo_producto_restaurante, [$PRODUCTO_UNICO, $PRODUCTO_INSUMO])) {
						 
      $nm_select = "
							SELECT 
								cantidad 
							FROM 
								exist_cc_consolidado 
							WHERE 
								centro_costo = $cent AND 
								articulo = $combo_producto_id
						"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_combo_producto_existencia = array();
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
                        $ds_combo_producto_existencia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_combo_producto_existencia = false;
          $ds_combo_producto_existencia_erro = $this->Db->ErrorMsg();
      } 
;
						
						$combo_producto_existencias = !empty($ds_combo_producto_existencia ) ? $ds_combo_producto_existencia[0][0] : 0;
						$combo_producto_valor = $this->buscar_costo_promedio($combo_producto_id, $cent, 1);
						
						if ( $combo_producto_cantidad <= $combo_producto_existencias ) {
							$combo_producto_cantidad_negativo = $combo_producto_cantidad * -1;
							
							$this->insertar_kardex(
								23, 
								$cent, 
								$combo_producto_id, 
								$new_id, 
								$combo_producto_cantidad_negativo, 
								$combo_producto_valor, 
								$userr, 
								$emp, 
								1, 
								$cod, 
								$sub, 
								'', 
								$fechaf
							);
						} else {
							$insert_table  = 'res_sin_existencia';
							$insert_fields = array(
								 'fecha' 		=> "NOW()",
								 'producto' 	=> "'$producto_id'",
								 'art' 			=> "'$combo_producto_id'",
								 'cant' 		=> "'$combo_producto_cantidad'",
								 'valor' 		=> "'$combo_producto_valor'",
								 'tipo' 		=> "'2'",
								 'cod' 			=> "'$cod'",
								 'id_pedido' 	=> "'$new_id'",
								 'usuario' 		=> "'$userr'",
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

						$combo_valor += ($combo_producto_valor * $combo_producto_cantidad);
					}
				}
			}
			
			$this->insertar_kardex(
				17,
				$cent,
				$producto_id,
				$new_id,
				$producto_cantidad,
				$combo_valor,
				$userr,
				$emp,
				1,
				$cod,
				$sub,
				'',
				$fechaf
			);

			$this->calcular_costopromedio_lib_interna(
				$producto_id, 
				$cent, 
				$momento_actual, 
				$producto_cantidad, 
				$combo_valor, 
				$cod, 
				1
			);

			
     $nm_select = " 				UPDATE  					factura_detalle_caja  				SET  					vr_costopromedio=$combo_valor, 					costopromedio_total = (costopromedio_total + $combo_valor) 				WHERE  					id_factura = $new_id and  					articulo = $producto_id 			"; 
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

			$producto_cantidad_negativa = $producto_cantidad * -1;

			$this->insertar_kardex(
				$tipo_venta,
				$cent,
				$producto_id,
				$new_id,
				$producto_cantidad_negativa,
				$combo_valor,
				$userr,
				$emp,
				1,
				$cod,
				$sub,
				'',
				$fechaf
			);

		}
	}
}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function anula_factura($new_id2, $tipp, $fech, $mov)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
if($tipp==16){
	$tipm=43;
}

if($tipp==2){
	$tipm=47;
}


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

     $nm_select = "DELETE FROM asientos WHERE fecha_asiento=date('$fech') and tipo_movimiento=$tipm and iddocumento=$new_id2"; 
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
			 
      $nm_select = "SELECT iddevolucion FROM notas_credito WHERE idnota=$id_docu"; 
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
				
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=saldo_anticipo+$monto WHERE devolucion=".$dsnot[0][0] ; 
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

     $nm_select = "DELETE FROM factura_detalle_pago WHERE id_factura=$new_id2"; 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function asientos_contables($id_fact, $fuente, $movimiento_inv, $fecha_acc)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
$momento_actual=$fecha_acc;
if($movimiento_inv==16){
	$movimiento_inv=43;
}

if($movimiento_inv==2){
	$movimiento_inv=47;
}

 
      $nm_select = "select doc_factura,ROUND(retefuente,2),ROUND(reteiva,2),ROUND(reteica,2),base,dscto,base_con_iva,ROUND(valor_iva),valor_neto,flete,
bruto_sin_iva,cliente,centrocost,doc_factura,base_sin_iva,valor_bruto,otros_dscto_excento,otros_dscto_gravado,base_calculo,costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado,costo_inv_excenta,cree,descuento_pronto,subcentro,(select COALESCE(SUM(monto),0) from factura_detalle_pago where id_factura=$id_fact and medio_pago=5),(select COALESCE(SUM(monto),0) from factura_detalle_pago where id_factura=$id_fact and medio_pago=6),(subtotal-dscto),comision_bancaria,total_adm,total_imp,total_uti,iva_aiu,(select iva_aiu from clientes where id_cliente=cliente),(select (IF(exento_iva = 1 OR (aplica_aiu=1 and compra_aiu=0), 1, 0)) from clientes where id_cliente=cliente),impo_consumo,impo_consumo2,
propina,(select COALESCE(SUM(monto),0) from factura_detalle_pago where id_factura=$id_fact and medio_pago IN (SELECT id_medio FROM medios_pago  WHERE tipo_medio=3)),id_ptv from factura_caja where id_t=$id_fact"; 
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

 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from relacion_tcuenta_tmovimiento where tipo_cuenta=(select tipo_cuenta from factura_caja where id_t=$id_fact) and movimiento=$movimiento_inv)  and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 or cuenta_trib_deb <>0 or cuenta_trib_cre <>0) order by interfaz ASC"; 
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
$ptvcta=$dsvta[0][40];
 
      $nm_select = "select t.id from terceros as t where TRIM(t.identificacion)=(select TRIM(c.identificacion) from clientes as c where c.id_cliente=$prove_causa) limit 1"; 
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

 
      $nm_select = "select id from terceros where identificacion=(select nit  from empresa_matriz limit 1) limit 1"; 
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
$prove_empresa=$dsemp[0][0];


 
      $nm_select = "select total_concepto,rete_fuente,iva_rete,indu_come,iva,porce_iva_modelo from tipo_cuenta where id_t=(select tipo_cuenta from factura_caja where id_t=$id_fact)"; 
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

 
      $nm_select = "select COALESCE(cta_contable,0) from tabla_iva where id=$reteiva_cuenta"; 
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
if(!empty($ds_retiva )){
	$cta_iva=$this->traer_cuenta_puc($ds_retiva[0][0]);
}else{
	$cta_iva=0;	
}
 
      $nm_select = "select COALESCE(cta_contable,0) from tipo_retenciones where id=$reteica_cuenta"; 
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
	$cta_ica=$this->traer_cuenta_puc($ds_retica[0][0]);
}else{
	$cta_ica=0;	
}
 
      $nm_select = "select COALESCE(cta_contable,0) from tabla_iva where id=$cta_iva_modelo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivamodelo = array();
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
if(!empty($ds_ivamodelo )){
	$cta_modeloiva=$this->traer_cuenta_puc($ds_ivamodelo[0][0]);
}else{
	$cta_modeloiva=0;	
}

if((!empty($ds ) and ($prov != 0))){

	$contar = count($ds );
	if($movimiento_inv==43){

		for($i=0;$i<$contar;$i++){
			$dato=$ds[$i][2];
			$cta=$this->traer_cuenta_puc($ds[$i][3]);
			$tipo=$ds[$i][4];
			$cta_nif_deb= $ds[$i][6];
			$cta_nif_cre=$ds[$i][7];

			$cta_tribu_deb=$this->traer_cuenta_puc($ds[$i][8]);
			$cta_tribu_cre=$this->traer_cuenta_puc($ds[$i][9]);

			$tribu_por=$ds[$i][10]/100;


			switch($dato){
				case 370:
					if(($cta<>0))
					{

						if($tot_con==1){
							$result_natu=$this->debito_credito($tipo,$dsvta[0][1]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
														  $retefuente_cuenta,NULL,NULL,NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
						}
						else
						{
							$retcero=$dsvta[0][1];

							if($retcero > 0)
							{
								$this->retefuente_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$id_fact,
														$momento_actual,$sub_centro,$dato);
							}
						}


					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}
					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 371:

					if($cta_iva<>0){
						$cta=$cta_iva;
					}		
					if($cta<>0)
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][2]);  
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
													  $sede,$prov, $iden_mov, $fuente, $movimiento_inv, 1,$sub_centro, NULL, $id_fact, $reteiva_cuenta,
													  NULL,NULL,NULL,NULL,NULL,$dsvta[0][7]);
					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 372:

					if($cta_ica<>0){
						$cta=$cta_ica;
					}
					if(($cta<>0)){

						$result_natu=$this->debito_credito($tipo,$dsvta[0][3]); 
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,$reteica_cuenta,NULL,NULL,
													  NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 373:
					if(($cta<>0))
					{
						$result_natu=$this->debito_credito($tipo,$dsvta[0][4]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro);
					}


					break;

				case 374:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][5]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 375:
					if(($cta<>0))
					{
						if($asiento_iva_cuenta==1){

							$result_natu=$this->debito_credito($tipo,$dsvta[0][4]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
														  $sede,$prov, $iden_mov, $fuente, $movimiento_inv, 1, $sub_centro, NULL,$id_fact,NULL,NULL,$dato);

						}else{
							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
						}

					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][6]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][6]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][6]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][6]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 376:
					if($resuliva !=1){ 

						if(($cta<>0)){

							if($asiento_iva_cuenta==2){
								$this->iva_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
												 $id_fact,$momento_actual,$sub_centro,$dato);
							}else{
								if($cta_modeloiva<>0){
									$cta=$cta_modeloiva;	

								}
								$result_natu=$this->debito_credito($tipo,$dsvta[0][7]);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,
															  $cta_iva_modelo,NULL,NULL,NULL,NULL,NULL,($dsvta[0][4]-$dsvta[0][5])); 
							}
						}

						if(($cta_nif_deb<>0)){

							$result_natu_nif=$this->debito_credito(1,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0)){

							$result_natu_nif=$this->debito_credito(2,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_tribu_deb<>0)){
							$result_natu_trib=$this->debito_credito(1,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_tribu_cre<>0)){
							$result_natu_trib=$this->debito_credito(2,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
					}
					break;

				case 377:

					 
      $nm_select = "SELECT COALESCE(sum(monto),0) FROM factura_detalle_pago
					WHERE (select tipo_medio from medios_pago where id_medio=medio_pago) = 1 and id_factura=$id_fact"; 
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

					 
      $nm_select = "select p.cta_contable from ptv as p where p.id_ptv=$ptvcta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ptv = array();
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
						$cta=$this->traer_cuenta_puc($ds_ptv[0][0]);
					}

					if(($cta<>0)){

						$result_natu=$this->debito_credito($tipo,$total_efectivo);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][8]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][8]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][8]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][8]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;
				case 378:

					if(($cta<>0)){

						$result_natu=$this->debito_credito($tipo,$dsvta[0][9]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 379:

					if(($cta<>0)){

						$result_natu=$this->debito_credito($tipo,$dsvta[0][10]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 380:

					if(($cta<>0)){
						if($asiento_iva_cuenta==1){

							$result_natu=$this->debito_credito($tipo,$dsvta[0][10]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{

							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
						}
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][14]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][14]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 381:

					if(($cta<>0)){

						$result_natu=$this->debito_credito($tipo,$dsvta[0][15]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 382:

					if(($cta<>0)){

						$result_natu=$this->debito_credito($tipo,$dsvta[0][16]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro);
					}

					if(($cta_nif_deb<>0)){

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 383:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][17]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 384:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 385:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 386:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 387:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;



				case 388:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][24]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 389:

					 
      $nm_select = "SELECT d.monto,d.comision,d.reteiva,d.reteica,d.retefuente,d.medio_pago_operador FROM factura_detalle_pago d 
				join medios_pago m on (m.id_medio=d.medio_pago)
				WHERE m.tipo_medio in (2,4) and d.id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pagobank = array();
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

							$arreglo_co=$this->buscar_rete_tarjeta($tarjeta_co);

							if($arreglo_co[0] >0 ){
								$cta=$arreglo_co[0];

							}

							if(($cta<>0)){
								$result_natu=$this->debito_credito($tipo,($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c))); 
								if(($result_natu[0]<>0) or ($result_natu[1]<>0)){

									$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
															  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

								}
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c)));
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0))
							{

								$result_natu_nif=$this->debito_credito(2,($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c)));
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0))
							{
								$result_natu_trib=$this->debito_credito(1,(($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c))*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


							}

							if(($cta_tribu_cre<>0) )
							{
								$result_natu_trib=$this->debito_credito(2,(($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c))*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}
					}

					 
      $nm_select = "SELECT d.monto, coalesce((select cuanta_contable FROM cuentas_bancarias WHERE id_cuenta = numero_tarjeta),'') 
				FROM factura_detalle_pago d join medios_pago m on (m.id_medio=d.medio_pago)
				WHERE m.tipo_medio = 6 and d.id_factura=$id_fact"; 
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
									$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
															  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,$monto_c);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0)){

								$result_natu_nif=$this->debito_credito(2,$monto_c);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0)){
								$result_natu_trib=$this->debito_credito(1,($monto_c*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_tribu_cre<>0)){
								$result_natu_trib=$this->debito_credito(2,($monto_c*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}	
					}
					break;

				case 390:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][26]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],
													  $result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 391:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][27]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 392:

					if($dsvta[0][29] >0 ){	

						 
      $nm_select = "SELECT medio_pago_operador,comision FROM factura_detalle_pago WHERE ((select tipo_medio 
				from medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from medios_pago where
				id_medio=medio_pago) = 4)  and id_factura=$id_fact"; 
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

								$arreglo_c=$this->buscar_rete_tarjeta($tarjetac);

								if($arreglo_c[1] >0 ){
									$prov=$arreglo_c[1];

								}



								if(($cta<>0)){
									$result_natu=$this->debito_credito($tipo,$comic);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))
										$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_deb<>0)){
									$result_natu_nif=$this->debito_credito(1,$comic);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_cre<>0))
								{

									$result_natu_nif=$this->debito_credito(2,$comic);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
								if(($cta_tribu_deb<>0))
								{
									$result_natu_trib=$this->debito_credito(1,($comic*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


								}

								if(($cta_tribu_cre<>0) )
								{
									$result_natu_trib=$this->debito_credito(2,($comic*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}}}
					break;


				case 393:

					if(($cta<>0)){

						$this->impoconsumo($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									$id_fact,$momento_actual,$sub_centro,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;



				case 397:

					if(($cta<>0)){
						$this->impoconsumo2($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									 $id_fact,$momento_actual,$sub_centro,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;	



				case 394:
					if($dsvta[0][29] >0 ){	

						 
      $nm_select = "SELECT medio_pago_operador,reteiva FROM factura_detalle_pago WHERE ((select tipo_medio 
				from medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from medios_pago where
				id_medio=medio_pago) = 4)  and id_factura=$id_fact"; 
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

								$arreglo_rete=$this->buscar_rete_tarjeta($tarjeta1);

								if($arreglo_rete[1] >0 ){
									$prov=$arreglo_rete[1];

								}

								if(($cta<>0)){


									$result_natu=$this->debito_credito($tipo,$rete_tarjeta1);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))
										$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_deb<>0)){
									$result_natu_nif=$this->debito_credito(1,$rete_tarjeta1);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_cre<>0))
								{

									$result_natu_nif=$this->debito_credito(2,$rete_tarjeta1);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
								if(($cta_tribu_deb<>0))
								{
									$result_natu_trib=$this->debito_credito(1,($rete_tarjeta1*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


								}

								if(($cta_tribu_cre<>0) )
								{
									$result_natu_trib=$this->debito_credito(2,($rete_tarjeta1*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}
						}
					}
					break;
				case 395:
					if($dsvta[0][29] >0 ){

						 
      $nm_select = "SELECT medio_pago_operador,reteica FROM factura_detalle_pago WHERE ((select tipo_medio 
				from medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from medios_pago where
				id_medio=medio_pago) = 4)  and id_factura=$id_fact"; 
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

								$arreglo_rete1=$this->buscar_rete_tarjeta($tarjeta2);


								if($arreglo_rete1[1] >0 ){
									$prov=$arreglo_rete1[1];

								}


								if(($cta<>0)){
									$result_natu=$this->debito_credito($tipo,$reteiva_tarjeta2);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))
										$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_deb<>0)){
									$result_natu_nif=$this->debito_credito(1,$reteiva_tarjeta2);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_cre<>0))
								{

									$result_natu_nif=$this->debito_credito(2,$reteiva_tarjeta2);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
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
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}
						}
					}
					break;
				case 396:
					if($dsvta[0][29] >0 ){

						 
      $nm_select = "SELECT medio_pago_operador,retefuente FROM factura_detalle_pago WHERE ((select tipo_medio 
				from medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from medios_pago where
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

								$arreglo_rete3=$this->buscar_rete_tarjeta($tarjeta3);

								if($arreglo_rete3[1] >0 ){
									$prov=$arreglo_rete3[1];

								}



								if(($cta<>0)){
									$result_natu=$this->debito_credito($tipo,$reteica_tarjeta3);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))
										$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_deb<>0)){
									$result_natu_nif=$this->debito_credito(1,$reteica_tarjeta3);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_cre<>0))
								{

									$result_natu_nif=$this->debito_credito(2,$reteica_tarjeta3);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
								if(($cta_tribu_deb<>0))
								{
									$result_natu_trib=$this->debito_credito(1,($reteica_tarjeta3*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


								}

								if(($cta_tribu_cre<>0) )
								{
									$result_natu_trib=$this->debito_credito(2,($reteica_tarjeta3*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
										$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
																  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}
						}
					}
					break;	
				case 439:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][38]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][38]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][38]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][38]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][38]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 467:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][39]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][39]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][39]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][39]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][39]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;	





			}
		}
	}
	else
	{
		for($i=0;$i<$contar;$i++){
			$dato=$ds[$i][2];
			$cta=$this->traer_cuenta_puc($ds[$i][3]);
			$tipo=$ds[$i][4];
			$cta_nif_deb=$this->traer_cuenta_puc($ds[$i][6]);
			$cta_nif_cre=$this->traer_cuenta_puc($ds[$i][7]);

			$cta_tribu_deb=$this->traer_cuenta_puc($ds[$i][8]);
			$cta_tribu_cre=$this->traer_cuenta_puc($ds[$i][9]);

			$tribu_por=$ds[$i][10]/100;




			switch($dato){
				case 406://31
					if(($cta<>0))
					{


						if($tot_con==1){
							$result_natu=$this->debito_credito($tipo,$dsvta[0][1]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
														  $retefuente_cuenta,NULL,NULL,NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
						}
						else
						{
							$retcero=$dsvta[0][1];

							if($retcero > 0)
							{
								$this->retefuente_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$id_fact,
														$momento_actual,$sub_centro);
							}
						}


					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 407://32:

					if($cta_iva<>0){
						$cta=$cta_iva;
					}
					if(($cta<>0))
					{				
						$result_natu=$this->debito_credito($tipo,$dsvta[0][2]); 
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,$reteiva_cuenta,NULL,NULL,
													  NULL,NULL,$dsvta[0][7]);
					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}




					break;

				case 408://33:

					if($cta_ica<>0){
						$cta=$cta_ica;
					}
					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][3]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,$reteica_cuenta,NULL,NULL,
													  NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 409://34:
					if(($cta<>0))
					{
						$result_natu=$this->debito_credito($tipo,$dsvta[0][4]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 410://35:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][5]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 411://36:
					if(($cta<>0))
					{

						if($asiento_iva_cuenta==1){

							$result_natu=$this->debito_credito($tipo,$dsvta[0][4]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{
							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][6]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][6]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][6]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][6]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}



					break;

				case 412://37:
					if($resuliva !=1){ 
						if(($cta<>0))
						{
							if($asiento_iva_cuenta==2){
								$this->iva_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
												 $id_fact,$momento_actual,$sub_centro);
							}else{
								if($cta_modeloiva<>0){
									$cta=$cta_modeloiva;	
								}
								$result_natu=$this->debito_credito($tipo,$dsvta[0][7]);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,
															  $cta_iva_modelo,NULL,NULL,NULL,NULL,NULL,($dsvta[0][4]-$dsvta[0][5])); 

							}





						}

						if(($cta_nif_deb<>0))
						{

							$result_natu_nif=$this->debito_credito(1,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,										 $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

					}
					break;

				case 413://39:

					$pagar_cre=($dsvta[0][8]-$dsvta[0][26]-$dsvta[0][27]);

					 
      $nm_select = "select p.cta_contable from ptv as p where p.id_ptv=$ptvcta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ptv = array();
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
						$cta=$this->traer_cuenta_puc($ds_ptv[0][0]);
					}

					if(($cta<>0))
					{


						$result_natu=$this->debito_credito($tipo,($pagar_cre+$dsvta[0][38]));
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$pagar_cre);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$pagar_cre);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($pagar_cre*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($pagar_cre*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;
				case 414://40:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][9]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 415://41:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][10]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 416://44:

					if(($cta<>0))
					{
						if($asiento_iva_cuenta==1){

							$result_natu=$this->debito_credito($tipo,$dsvta[0][10]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{

							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
						}
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][14]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][14]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;



				case 417://45:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][15]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 418://53:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][16]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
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
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 419://54:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][17]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 420://70:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 421://71:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 422://72:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 423://73:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;



				case 424://75:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][24]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 425://76:

					 
      $nm_select = "SELECT COALESCE(sum(monto),0) FROM factura_detalle_pago WHERE ((select tipo_medio 
				from medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from medios_pago where 								id_medio=medio_pago) = 4)  and id_factura=$id_fact"; 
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
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$monto_bancos);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$monto_bancos);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($monto_bancos*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($monto_bancos*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 426://203:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][26]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;


				case 427://204:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][27]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 428://232:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][30]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][30]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][30]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][30]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][30]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 429://233:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][31]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
													  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][31]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][31]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][31]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][31]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 430://234:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][32]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
													  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][32]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][32]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][32]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][32]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 431://235:

					if(($cta<>0)){

						 
      $nm_select = "select cta_contable from tabla_iva where id=".$dsvta[0][34] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $cta_aiu = array();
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
							$cta=$this->traer_cuenta_puc($cta_aiu[0][0]);
						}
						$result_natu=$this->debito_credito($tipo,$dsvta[0][33]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,
													  $iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,$dsvta[0][34],NULL,$dato,NULL,
													  NULL,NULL,$dsvta[0][32]);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][33]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][33]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][33]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][33]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;


				case 432://238:

					if(($cta<>0)){

						$this->impoconsumo($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									$id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;


				case 433://300:

					if(($cta<>0)){

						$this->impoconsumo2($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									 $id_fact,$momento_actual,$sub_centro);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					break;

				case 440:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][38]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][38]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][38]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][38]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][38]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prove_empresa,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;	



			}
		}
	}

	 
      $nm_select = "select b.anticipo_cree,(select a.cta_contable from tipo_retenciones a where a.id=b.retencion_cree),b.retencion_cree from empresa b where b.codigoempresa=$this->sc_temp_usr_empresa"; 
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

	$rete_cree=$this->traer_cuenta_puc($rete_creetmp);




	$retecree_conc=$dscreenew[0][2];

	if(($anti_cree<>0))
	{

		$result_natu=$this->debito_credito(1,$dsvta[0][23]);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento_actual,$anti_cree,$observ,$result_natu[0],$result_natu[1],$sede,
									  $prov_cree,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
									  NULL,$dato);
	}

	if(($rete_cree<>0))
	{

		$result_natu=$this->debito_credito(2,$dsvta[0][23]);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento_actual,$rete_cree,$observ,$result_natu[0],$result_natu[1],$sede,
									  $prov_cree,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
									  $retecree_conc,$dato,NULL,NULL,NULL,$dsvta[0][28]);
	}		

}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function buscar_rete_tarjeta($tarjeta_as)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
 
      $nm_select = "select  cuenta,(select cuanta_contable from cuentas_bancarias where id_cuenta=cuenta) from 					 comision_bancos where id_comi=$tarjeta_as"; 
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
	 
      $nm_select = "SELECT id FROM terceros WHERE trim(identificacion) = (SELECT trim(identificacion) from entidad_banco
	where id=(select banco FROM cuentas_bancarias WHERE id_cuenta = $t_cuenta))"; 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function comision_tarjetas($valor, $valor_iva, $tarjeta)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
$momento_actual = date("Y-m-d H:i:s");

$comi_t=0; 
$rete_t=0;
$reica_t=0;
$retiva_t=0;

 
      $nm_select = "select cuenta,tasa,rete_fuente,rete_iva,rete_ica,porc_iva_data from comision_bancos where id_comi=$tarjeta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstarjeta = array();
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
	 
      $nm_select = "select porcentaje from tipo_retenciones where id=$fuente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrf = array();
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
	 
      $nm_select = "select porcentaje from tabla_iva where id=$iva_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsiva = array();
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
	 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id=$icaid"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsica = array();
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function createJSON($data, $state)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$JSON = ["data" => $data, "state" => $state]; 
   return json_encode($JSON);

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function cta_grupocon_iva_vta($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $identifica, $momento, $sub)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

 
      $nm_select = "SELECT exento_iva FROM clientes where id_cliente=(select cliente from factura_caja 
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


 
      $nm_select = "select grupo_art from factura_detalle_caja where id_factura=$identifica group by grupo_art"; 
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

$valor_iva=0;

for($g=0;$g<$contar;$g++){

	$grup=$ds_grup[$g][0];
	 
      $nm_select = "select base_grav_ventas,COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0),
	iva_grupo,grupo_tipo from grupo where idgrupo=$grup"; 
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
	if($resuliva==1){
		$por_base=0;
	}else{		
		$por_base=$ds_cuentas[0][1];
	}

	$tipo_grupo=$ds_cuentas[0][3];

	if($variable_case==375 and $por_base > 0){

		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from factura_detalle_caja 
		where id_factura=$identifica 
		and iva_valor>0 and grupo_art=$grup"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

	if($variable_case==380 and $por_base == 0)
	{

		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from factura_detalle_caja 
		where id_factura=$identifica 
		and iva_valor=0 and grupo_art=$grup"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

	if($variable_case==411 and $por_base > 0)
	{

		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from factura_detalle_caja where id_factura=$identifica 
		and iva_valor>0 and grupo_art=$grup"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

	if($variable_case==416 and $por_base == 0)
	{
		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from factura_detalle_caja where id_factura=$identifica 
		and iva_valor=0 and grupo_art=$grup"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
		$por_divisor=($dssiniva[0][0]);


	}

	if($por_base > 0){
		$valor_base=0;
	}else{
		$valor_base=$valor_iva;
	}

	if($basegra > 0 ){
		$cta_con=$this->traer_cuenta_puc($basegra);
		$result_natu=$this->debito_credito($tipo_con,ROUND($valor_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0)){				
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
									  $identifica,NULL,NULL,$variable_case,NULL,NULL,NULL,NULL);
		}

	}else{

		if($tipo_grupo==3){
			$this->servicio($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
					 $id_mov_con,$fuente_con,$variable_case, $por_base,$ds_cuentas[0][2],$identifica,$por_divisor,$momento,$sub);
		}else{		
			$cta_con=$this->traer_cuenta_puc($cta_dafault);
			$result_natu=$this->debito_credito($tipo_con,ROUND($valor_iva,2));
			if(($result_natu[0]<>0) or ($result_natu[1]<>0)){				
				$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function get_pedido($pedido_id)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		rp.localizador,
		COALESCE(rm.num, 0)
	FROM
		res_pedido rp
		LEFT JOIN res_mesa rm ON rp.idmesa = rm.id
	WHERE 
		rp.idpedido = $pedido_id
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pedido = array();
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
                        $ds_pedido[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pedido = false;
          $ds_pedido_erro = $this->Db->ErrorMsg();
      } 
;

return [
	'localizador' 	=> !empty($ds_pedido ) ? $ds_pedido[0][0] : 0,
	'mesa' 			=> !empty($ds_pedido ) ? $ds_pedido[0][1] : 0,
];
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function guardar_movimiento_banco($valor, $tipo_mov, $tarjeta, $fact, $doc, $id_clientes, $incomision, $inretefuente, $inretnte, $inreteiva, $momento_actual)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_subcentrocostos'])) {$_SESSION['usr_subcentrocostos'] = "";}
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['concepto'])) {$_SESSION['concepto'] = "";}
if (!isset($this->sc_temp_concepto)) {$this->sc_temp_concepto = (isset($_SESSION['concepto'])) ? $_SESSION['concepto'] : "";}
if (!isset($_SESSION['datos'])) {$_SESSION['datos'] = "";}
if (!isset($this->sc_temp_datos)) {$this->sc_temp_datos = (isset($_SESSION['datos'])) ? $_SESSION['datos'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';



 
      $nm_select = "select nombre from tipos_movimiento where id_mov=$tipo_mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmov = array();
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

 
      $nm_select = "select razonsocial from empresa where codigoempresa=$this->sc_temp_usr_empresa"; 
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

 
      $nm_select = "select cuenta,tasa,rete_fuente,rete_iva,rete_ica from comision_bancos where id_comi=$tarjeta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstarjeta = array();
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

	 
      $nm_select = "SELECT id FROM terceros WHERE trim(identificacion) = (SELECT TRIM(identificacion) FROM clientes WHERE id_cliente=$id_clientes)"; 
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
		$insert_table  = 'movimientos_cuentas_bancarias';      
		$insert_fields = array(   
			'fecha' => "'$momento_actual'",
			'centro_costo' => "'$this->sc_temp_usr_centrocostos'",
			'matriz' => "'$this->sc_temp_usr_empresa'",
			'tipo_mov' => "'$tipo_mov'",
			'nombre_mov' => "'$nombremov'",
			'usuario' => "'$this->sc_temp_usr_login'",
			'tercero' => "$id_banco",
			'nombre_tercero' => "'$nombretercero'",
			'valor_movimiento' => "'$inser_valor'",
			'detalle' => "'$texto'",
			'cuenta' => "'$t_cuenta'",
			'documento' => "$doc",
			'cod_documento' => "'$fact'",
			'subcentro' => "$this->sc_temp_usr_subcentrocostos"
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


		$this->act_saldo_cuenta_bancaria($t_cuenta,$inser_valor);

	}


	
     $nm_select = "UPDATE factura_caja SET comision_bancaria=comision_bancaria+$incomision where id_t=$doc"; 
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
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_datos)) {$_SESSION['datos'] = $this->sc_temp_datos;}
if (isset($this->sc_temp_concepto)) {$_SESSION['concepto'] = $this->sc_temp_concepto;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_subcentrocostos)) {$_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function guardar_movimiento_caja($id_fact, $valor_venta, $medio_pago, $movimiento, $momento_actual, $usrs)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_subcentrocostos'])) {$_SESSION['usr_subcentrocostos'] = "";}
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
 
      $nm_select = "SELECT id_ptv, id_caja_ptv, if(curdate() = date('$momento_actual'), 1, 0)
FROM ptv WHERE cajero=(SELECT name FROM sec_users WHERE login='$usrs') AND centro_costo=$this->sc_temp_usr_centrocostos limit 1"; 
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
$idptv 		= !empty($dtptv ) ? $dtptv[0][0] : 0;
$idcajaptv 	= !empty($dtptv ) ? $dtptv[0][1] : 0;
$fec_act 	= !empty($dtptv ) ? $dtptv[0][2] : 0;
$id_turno 	= 0;

if($fec_act){
	 
      $nm_select = "select turno from caja_apertura_cierre where DATE(fecha)<=date('$momento_actual') and idcaja_ptv=$idcajaptv and anulado=0 
	order by id desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmxx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsmxx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmxx = false;
          $dsmxx_erro = $this->Db->ErrorMsg();
      } 
;
	$id_turno = !empty($dsmxx ) ? $dsmxx[0][0] : 0;
}else{
	 
      $nm_select = "select turno from caja_apertura_cierre where DATE(fecha)=date('$momento_actual') and idcaja_ptv=$idcajaptv and anulado=1 
	order by id desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmxx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsmxx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmxx = false;
          $dsmxx_erro = $this->Db->ErrorMsg();
      } 
;
	$id_turno = !empty($dsmxx ) ? $dsmxx[0][0] : 0;
}

$insert_table  = 'caja';    
$insert_fields = array(  
     'fecha' => "'$momento_actual'",
     'factura' => "'$id_fact'",
	 'usuario' => "'$this->sc_temp_usr_login'",
	 'tipo_mov' => "'$movimiento'",
	 'valor' => "'$valor_venta'",
	 'centro_costo' => "'$this->sc_temp_usr_centrocostos'",
	 'medio' => "'$medio_pago'",
	 'subcentro' => "$this->sc_temp_usr_subcentrocostos",
	 'ptv' => "'$idptv'",
	 'idcaja_ptv' => "'$idcajaptv'",
	 'idturno' => "'$id_turno'"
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
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_subcentrocostos)) {$_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function guardar_movimiento_cliente($fecha_vence, $cliente, $tipo_mov, $documento, $valor, $fecha_actual)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT nombre FROM movimientos_inventario WHERE id_mov=$tipo_mov"; 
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

$sql = "INSERT INTO mov_cliente (fecha,fecha_vence,cliente,tipo,valor,factura,descripcion) VALUES('$fecha_actual','$fecha_vence',$cliente,$tipo_mov,$valor,$documento,'$desc_mov')";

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function imp_comanda($data_json, $verif)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
if($verif == 'S'){
	$filtro =' and (select tipo_grup from articulo where idarticulo = res_formula_pedido.idproducto) != 1';
}else{
	$filtro ='';
}

$sql = 'select localizador from res_pedido WHERE idpedido = ' . $data_json["idpedido"];
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dat = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dat = false;
          $dat_erro = $this->Db->ErrorMsg();
      } 
;
$localizador = (!empty($dat )) ? $dat[0][0] : NULL;

$html_comanda  ='<div class="factura_content">
<h5 style="font-weight: bold;">COMANDA Nº ' .$data_json["idpedido"].'</h5>
<h5 style="font-weight: bold;">VENDEDOR: ' .$data_json["cajero"]. '</h5>
<h5 style="font-weight: bold;">FECHA: '.$data_json["fecha_actual"].'</h5>
<hr>
<br>
#articulos#
<br>
<hr>
<p style="font-size: 22px !important; text-align: center;padding: 0px; margin: 0px auto;">
<span style="font-size: 22px !important; font-weight: bold;">MESA: </span>'.$localizador.'
</p>
<br>
<h5>'.$data_json["tipo_doc"].' </h5> 
<br>
</div>';


$html_arts = "";

$sql = 'select dat,comer, count(distinct id_det_pedido),id_det_pedido from (SELECT id_det_pedido,idcomer,(select idproducto from res_detalle_pedido where id_detalle = id_det_pedido) as dat,(select imp from res_detalle_pedido where id_detalle = id_det_pedido) as impr,(select nombre from articulo where idarticulo = dat) as comer,(select nombre from articulo where idarticulo = idcomer) as detalle,(select nombre from articulo where idarticulo = res_formula_pedido.idproducto) as formula,estado,obs FROM res_formula_pedido WHERE idpedido = ' . $data_json["idpedido"]. $filtro. ') as res where impr != 1 group by id_det_pedido';
 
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
$params = (!empty($datos )) ? $datos  : NULL;

if(!empty($datos )){
	foreach($params as $articulo){

		$html_arts .= '<p class="item-detail item1" ><span>'.$articulo[2].'-'.$articulo[1].'</span></p>';

		$sql1 = 'select distinct idcomer,detalle, count(formula) from (SELECT id_det_pedido,idcomer,(select idproducto from 
		res_detalle_pedido where id_detalle = id_det_pedido) as dat,(select nombre from articulo where idarticulo = dat) as comer,
		(select nombre from articulo where idarticulo = idcomer) as detalle,(select nombre from articulo where idarticulo = 
		res_formula_pedido.idproducto) as formula,estado,obs FROM res_formula_pedido WHERE idpedido = ' . $data_json["idpedido"]
			. $filtro . ') as res where dat = '. $articulo[0].' and id_det_pedido = '. $articulo[3].' group by detalle, formula';

		 
      $nm_select = $sql1; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos1 = false;
          $datos1_erro = $this->Db->ErrorMsg();
      } 
;
		$params1 = (!empty($datos1 )) ? $datos1  : NULL;
		if($params1 != NULL){
			foreach($params1 as $articulo1){
				if($articulo[1]!=$articulo1[1]){
					$html_arts .= '<p class="item-detail item2" ><span>'.$articulo1[2].'-'.$articulo1[1].'</span></p>';
				}

				$sql2 = 'select obs from (SELECT id_det_pedido,idcomer,(select idproducto from res_detalle_pedido where id_detalle = 
				id_det_pedido) as dat,(select nombre from articulo where idarticulo = dat) as comer,(select nombre from articulo where 
				idarticulo = idcomer) as detalle,(select nombre from articulo where idarticulo = res_formula_pedido.idproducto) as 
				formula,estado,obs FROM res_formula_pedido WHERE idpedido =' . $data_json["idpedido"]. $filtro .') as res where dat=' 
					. $articulo[0] .' and idcomer =' . $articulo1[0] . ' and id_det_pedido = '.$articulo[3];

				 
      $nm_select = $sql2; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos2 = false;
          $datos2_erro = $this->Db->ErrorMsg();
      } 
;
				$params2 = (!empty($datos2 )) ? $datos2  : NULL;
				if($params2 != NULL){
					foreach($params2 as $articulo2){
						if($articulo2[0]!=''){
							$data_val = str_replace(":","",$articulo2[0]);
							$html_arts .= '<p class="item-detail item3"><span>'.$data_val .'</span></p>';
						}
					}
				}
			}
		}
	}
	$html_res = str_replace("#articulos#",$html_arts,$html_comanda);
	
     $nm_select = "UPDATE res_detalle_pedido SET imp = 1 WHERE idpedido =" .$data_json["idpedido"]; 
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
	$html_res = str_replace("#articulos#",$html_arts,$html_comanda);
	
     $nm_select = "UPDATE res_detalle_pedido SET imp = 1 WHERE idpedido =" .$data_json["idpedido"]; 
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
	return '';
}

return $html_res;
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function imp_factura($data_json)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_matriz'])) {$_SESSION['usr_matriz'] = "";}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
sc_include_library("sys", "phpqrcode", "qrlib.php", true, true);
$doc = $data_json["codigo_fac"];

 
      $nm_select = "SELECT if(logo = '',(select m.logo from empresa_matriz m where m.codigoempresa = $this->sc_temp_usr_matriz),logo)
FROM empresa WHERE codigoempresa=$this->sc_temp_usr_empresa"; 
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

 
      $nm_select = "Select CC.piepos,CC.pie_facturapos,(SELECT pie_facturapos FROM empresa WHERE codigoempresa=CC.idmatriz),logo_op from centrocostos as CC where codigoempresa=$this->sc_temp_usr_centrocostos"; 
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

 
      $nm_select = "
	SELECT 
		(CASE
			WHEN tipo_res = 1 THEN 'FACTURA ELECTRONICA'
			WHEN tipo_res = 2 THEN 'TIQUETE DE VENTA'
		ELSE 'FACTURA DE VENTA'
		END) nom,
		tipo_venta,
		tipo_res,
		COALESCE((SELECT cufe_cude FROM factura_dian WHERE tipo = 1 and (factura = '$doc' or pos = '$doc') and estado = 2 limit 1),''),
		COALESCE((SELECT qr FROM factura_dian WHERE tipo = 1 and (factura = '$doc' or pos = '$doc') and estado = 2 limit 1),'')
	FROM 
		factura_caja 
	WHERE 
		doc_factura='$doc' 
	LIMIT 1
"; 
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

$tipodocc 	= "";
$firm 		= "";
$cufe 		= "";
$qrr  		= "";

if (!empty($datfa )) {
	
	$tipodocc 	= $datfa[0][0];
	$firm 		= $datfa[0][1];
	$cufe 		= wordwrap($datfa[0][3], 40, "<br>" , true);
	$qrr  		= $datfa[0][4];
	
}


$textpie='';
$selpie=$ds4[0][0];
if($selpie==1){
	$textpie=$ds4[0][1];
}else{
	$textpie=$ds4[0][2];
}

$nomarchivo= (!empty($ds4[0][3])) ? $ds4[0][3] : $dsline[0][0];
$sald ='';
if((int)$data_json["saldo"] > 0){
	$sald = '<p class="hfont vlr"><span> SALDO :</span><span>$'.number_format((int)$data_json["saldo"],2,'.',',').'</span></p>';
}

$subfijo =  '';
$path = "../_lib/file/img".$this->sc_temp_nit_emp; 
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

$loc_mesa = "";

if($data_json["localizador"] > 0){
	$loc_mesa = '<p> Localizador: '.$data_json["localizador"].' </p>';
}
if($data_json["mesa"] > 0){
	$loc_mesa = '<p> Mesa &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["mesa"].' </p>';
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
<p><strong>'.$tipodocc.'</strong></p>  
'.$loc_mesa.'
<p> Caja &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["caja"].' </p>
<p> Cajero &nbsp;&nbsp;&nbsp;&nbsp;: '.substr($data_json["cajero"],0,24).' </p>
<p> Fecha &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["fecha_actual"].' </p> 
<p> <strong>Factura N° : '.$data_json["codigo_fac"].' </strong></p>     
<p> Tipo Pago &nbsp;: '.$data_json["medio_pago_name"].' </p>      
<p> Cliente &nbsp;&nbsp;&nbsp;: '.substr($data_json["cliente_nombre"],0,24).'</p>     
<p> CC/NIT &nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["cedula"].'</p>
<br>
<p>PRODUCTOS</p>
<hr>
<p class="vlr"><span class="izq"> Descripción </span><span class="der"> Vlr. Tot. </span></p>
</p>
<hr>
#articulos#
<br>
<p>RESUMEN</p>
<hr>
<p class="vlr"><span> Cant. Articulo :</span><span>'.number_format($data_json["cant"],2,'.',',').'</span></p>    
<p class="vlr"><span> Subtotal :</span><span>$'.number_format($data_json["subtotal"],2,'.',',').'</span></p>     
<p class="vlr"><span> Descuento :</span><span>$'.number_format($data_json["descuento"],2,'.',',').'</span></p>       
#ivas#         
';
if($data_json["tot_retef"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. fuente :</span><span>$'.number_format($data_json["tot_retef"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteiv"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. IVA :</span><span>$'.number_format($data_json["tot_reteiv"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteic"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. ICA :</span><span>$'.number_format($data_json["tot_reteic"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo"] > 0){ 
	$html_fact .='<p class="vlr"><span> Impoconsumo :</span><span>$'.number_format($data_json["tot_impo"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo2"] > 0){ 
	$html_fact .='<p class="vlr"><span> SobreTasa :</span><span>$'.number_format($data_json["tot_impo2"],2,'.',',').'</span></p>';
}
if($data_json["otrdsto"] > 0){ 
	$html_fact .='<p class="vlr"><span> Otros Dto (-) :</span><span>$'.number_format($data_json["otrdsto"],2,'.',',').'</span></p>';
}

$html_fact .= '<hr>
<p class="vlr"><span> Total Pagado :</span><span>$'.number_format((int)$data_json["tot_pagado"],2,'.',',').'</span></p>        
<p class="vlr"><span> Cambio :</span><span>$'.((isset($data_json["cambio"])) ? number_format((int)$data_json["cambio"],2,'.',',') : "$0" ).'</span></p>
<hr>
<p class="vlr neg"><span> TOTAL :</span><span>$'.number_format((int)$data_json["total"]-(int)$data_json["propina"],2,'.',',').'</span></p>'.$sald.'<br>
<p class="vlr "><span> Propina(voluntaria) :</span><span>$'.number_format((int)$data_json["propina"],2,'.',',').'</span></p>
<p class="vlr neg"><span> Total + Propina : </span><span>$'.number_format((int)$data_json["total"],2,'.',',').'</span></p>
<hr>
<br>';



if($firm == 2){ 
	$html_fact .='<p style="text-align: center;">________________________</p>
	<p style="text-align: center;">ACEPTADO POR</p><br>';
}

$html_fact .= '
<h3>¡GRACIAS POR SU COMPRA!</h3>';

if($textpie != ''){ 
	$html_fact .='<p style="text-align: center;">'.$textpie.'</p>';
}else{
	$html_fact .='<p style="text-align: center;">¡Estamos para ofrecerte un mejor servicio, contactenos por todos nuestro medios de comunicación!</p>';
}

$html_fact .='<br>
<h5>'.$data_json["cc_regimen"].'</h5>
<h5>'.$data_json["resolucion"].'</h5>'.$FELQR.' 
<br>
<h3>Software: T-ONE</h3>
<h3>NIT: 900740206</h3>
<h3>www.terapps.net</h3>
</div>';

$sql = 'SELECT cant,preciofinal,articulo FROM factura_detalle_caja WHERE id_factura=' . $data_json["id_fac"];
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $items = false;
          $items_erro = $this->Db->ErrorMsg();
      } 
;

$html_arts = "";
if(!empty($items )){
	foreach($items  as $arti){
		$sql="SELECT nombre,(select nemonico from medidas where id=unidad) from articulo where idarticulo =".$arti[2];
		 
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
		$nom = (!empty($datos )) ? substr($datos[0][0],0,22) : '';
		$neu = (!empty($datos )) ? substr($datos[0][1],0,3) : '';
		$html_arts .= '
		<p class="vlr">
			<span class="izq">'.floatval($arti[0]).' '.$nom.' </span>
			<span class="der"> $'.number_format((int)$arti[1],0,'.',',').'</span>
		</p>';
	}
	$html_res = str_replace("#articulos#",$html_arts,$html_fact);
}

 
      $nm_select = "select (select (select porcentaje from tabla_iva where id=iva_grupo) from grupo where idgrupo=grupo_art) as ivva, sum(iva_valor) from factura_detalle_caja where iva_valor > 0 and id_factura=(select id_t from factura_caja where doc_factura='".$doc."' limit 1) group by grupo_art order by ivva desc"; 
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
$contar=count($ds_grupos );
$html_arts1 = "";
if($contar > 0){
	for($g=0;$g<$contar;$g++){
		$grup=(int)($ds_grupos[$g][0]);
		
		$valk=($ds_grupos[$g][1]);
		$html_arts1 .='<p class="vlr"><span> Iva '.$grup.'% :</span><span>$'.number_format($valk,2,'.',',').'</span></p>';
	}
}else{
	$html_arts1 .='<p class="vlr"><span> Total Iva :</span><span>$'.number_format($data_json["iva"],2,'.',',').'</span></p>';
}

$html_res = str_replace("#ivas#",$html_arts1,$html_res);

return $html_res;
if (isset($this->sc_temp_usr_matriz)) {$_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function impoconsumo($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
 
      $nm_select = "
SELECT  
	g.otros_imp_ventas,
	ROUND(((COALESCE(SUM(d.pre_real/d.porbase),0))*(a.inc_porcentaje/100)),2) prx, 
	ROUND((COALESCE(SUM(d.pre_real/d.porbase),0)),2) basse,
	SUM(a.inc_valor*(d.cant*d.cant_aux)),
	a.inc_porcentaje
FROM 
	factura_detalle_caja d 
	JOIN articulo a ON (d.articulo=a.idarticulo)
	LEFT JOIN grupo g ON (a.grupo=g.idgrupo) 
WHERE 
	d.id_factura=$identifica AND FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0
GROUP BY a.grupo, if(a.inc_porcentaje>0, a.inc_porcentaje, a.inc_valor) 
"; 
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
	
	$cta_impo 	= $ds_grup[$g][0];
	$din 		= $ds_grup[$g][3];
	$prxx 		= $ds_grup[$g][4];
	$valor_impo = ($din > 0) ? $din : $ds_grup[$g][1];
	$base_iva 	= $ds_grup[$g][2];

	if($cta_impo > 0){

		$cta_ivag=$this->traer_cuenta_puc($cta_impo);
		$observ_finalivag=$observ_ivag.' '."INC del ".$prxx.'%';
		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
									  $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,NULL,$identifica,
									  $prxx,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}else{

		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
									  $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
									  $prxx,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}
}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function impoconsumo2($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
 
      $nm_select = "
SELECT  
	g.otros_imp_ventas2,
	SUM(a.sobretasa*(d.cant*d.cant_aux))
FROM 
	factura_detalle_caja d 
	JOIN articulo a ON (d.articulo=a.idarticulo)
	LEFT JOIN grupo g ON (a.grupo=g.idgrupo) 
WHERE 
	d.id_factura=$identifica AND FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0
GROUP BY a.grupo, a.sobretasa 
"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

	$cta_impo	=$ds_grup[$g][0];
	$valor_impo	=$ds_grup[$g][1];

	if($cta_impo > 0){

		$cta_ivag=$this->traer_cuenta_puc($cta_impo);
		$observ_finalivag=$observ_ivag;
		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],$sede_ivag, $prov_ivag, 
			$id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,NULL,$identifica,0,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}else{

		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],$sede_ivag, $prov_ivag, 
			$id_mov_ivag, $fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,0,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}
}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function iva_asientos_vta($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dat)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';


 
      $nm_select = "select grupo_art from factura_detalle_caja where id_factura=$identifica group by grupo_art"; 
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
	$grup=$ds_grup[$g][0];
	 
      $nm_select = "select aux_iva_ventas,COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0), iva_grupo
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
	$iva_por= (($ds_cuentas[0][1])/100);
	$iva_real= $this->base_articulo($grup,'V');

	 
      $nm_select = "select  COALESCE(SUM((preciofinal/$iva_real)*$iva_por),0),
	COALESCE(SUM(preciofinal/$iva_real),0) from 
	factura_detalle_caja where id_factura=$identifica and grupo_art=$grup"; 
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

		$cta_ivag=$this->traer_cuenta_puc($iva_comp);
		$observ_finalivag=$observ_ivag.' '."IVA del ".$ds_cuentas[0][1].'%';
		$result_natu=$this->debito_credito($tipo_ivag,ROUND($tot_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
			$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
			$ds_cuentas[0][2],NULL,$dat,NULL,NULL,NULL,$base_iva);
	}else{

		$result_natu=$this->debito_credito($tipo_ivag,ROUND($tot_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
			$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
			$ds_cuentas[0][2],NULL,$dat,NULL,NULL,NULL,$base_iva);

	}
}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function mcia_inventario($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $identifica, $momento, $sub)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
 
      $nm_select = "SELECT exento_iva FROM clientes where id_cliente=(select cliente from factura_caja 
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


$bandera_inv=0;
$bandera_mcia=0;
$mcia_grav=0;
$cuenta_cont=0;

 
      $nm_select = "select grupo_art from factura_detalle_caja where id_factura=$identifica group by grupo_art"; 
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
	$grup=$ds_grup[$g][0];
	 
      $nm_select = "select (select porcentaje from tabla_iva where id=iva_grupo),costos_grava_ventas,inv_costvta_grav,iva_grupo 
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

	if($resuliva==1){
		$por_base=0;
	}else{	
		$por_base=$ds_cuentas[0][0];
	}
	$costo_vta=$ds_cuentas[0][1];
	$inven_vta=$ds_cuentas[0][2]; 

	

	if(($variable_case == 384 or $variable_case == 420) and $por_base > 0) 
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja
									where id_factura=$identifica and iva_valor>0 and grupo_art=$grup"; 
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
		$mcia_grav=$dssiniva[0][0];
		$bandera_mcia=1;

	}
	
	if(($variable_case==386 or $variable_case==422) and $por_base > 0)
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja
									where id_factura=$identifica and iva_valor>0 and grupo_art=$grup"; 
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
		$mcia_grav=$dssiniva[0][0];
		$bandera_inv=1;

	}

	if(($variable_case==385 or  $variable_case==421) and $por_base == 0)
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja
									where id_factura=$identifica and iva_valor=0 and grupo_art=$grup"; 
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
		$mcia_grav=$dssiniva[0][0];
		$bandera_mcia=1;


	}

	if(($variable_case==387 or $variable_case==423) and $por_base == 0)
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja
									where id_factura=$identifica and iva_valor=0 and grupo_art=$grup"; 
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

	if( $cuenta_cont > 0 )
	{


		$cta_con=$this->traer_cuenta_puc($cuenta_cont);
		$result_natu=$this->debito_credito($tipo_con,$mcia_grav);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
									  $identifica,$ds_cuentas[0][3],NULL,$variable_case,NULL,NULL,NULL);

	}
	else
	{

		$cta_con=$this->traer_cuenta_puc($cta_dafault);
		$result_natu=$this->debito_credito($tipo_con,$mcia_grav);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
									  $identifica,$ds_cuentas[0][3],NULL,$variable_case,NULL,NULL,NULL);

	}

	$bandera_inv=0;
	$bandera_mcia=0;
	$mcia_grav=0;
	$cuenta_cont=0;	

}

$variable_case=0;
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function obtener_impuestos($datos_grup)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$total_rete=0;
$riva = 0;
$rica = 0;

$contar=count($datos_grup);
if(!empty($datos_grup)){
	for($g=0;$g<$contar;$g++){

		$grup_cau=$datos_grup[$g]['id_grupo'];
		$base_gru=$datos_grup[$g]['base'];
		 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo_vta),
		(select base from tipo_retenciones where id=retegrupo_vta) from grupo where idgrupo=$grup_cau"; 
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
		if($ds_cuentas[0][0] > 0){
			$ret=$ds_cuentas[0][0]/100;
			$baseret=$ds_cuentas[0][1];

			if($baseret > 0){
				if($base_gru >= $baseret)
					$total_rete=$total_rete+($base_gru*$ret);
			}
		}
	}
}else{
	$total_rete=0;
}

return array($riva,$rica,$total_rete);
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function renderizar_comanda($data_json, $verif)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
if($verif == 'S'){
	$filtro =' and (select tipo_grup from articulo where idarticulo = res_formula_pedido.idproducto) != 1';
}else{
	$filtro ='';
}

$sql = 'select localizador from res_pedido WHERE idpedido = ' . $data_json["idpedido"];
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dat = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dat = false;
          $dat_erro = $this->Db->ErrorMsg();
      } 
;
$localizador = (!empty($dat )) ? $dat[0][0] : NULL;

$html_comanda  ='<div class="factura_content">
<h5 style="font-weight: bold;">COMANDA Nº ' .$data_json["idpedido"].'</h5>
<h5 style="font-weight: bold;">VENDEDOR: ' .$data_json["cajero"]. '</h5>
<h5 style="font-weight: bold;">FECHA: '.$data_json["fecha_actual"].'</h5>
<hr>
<br>
#articulos#
<br>
<hr>
<br>
<p style="font-size: 22px !important; text-align: center;padding: 0px; margin: 0px auto;">
<span style="font-size: 22px !important; font-weight: bold;">MESA: </span>'.$localizador.'
</p>
<br>
<h5>'.$data_json["tipo_doc"].' </h5> 
<br>
</div>';


$html_arts = "";

$sql = 'select dat,comer, coalesce((SELECT r.cantidad from res_detalle_pedido r WHERE r.id_detalle = id_det_pedido),0),id_det_pedido from (SELECT id_det_pedido,idcomer,(select idproducto from res_detalle_pedido where id_detalle = id_det_pedido) as dat,(select nombre from articulo where idarticulo = dat) as comer,(select nombre from articulo where idarticulo = idcomer) as detalle,(select nombre from articulo where idarticulo = res_formula_pedido.idproducto) as formula,estado,obs FROM res_formula_pedido WHERE idpedido = ' . $data_json["idpedido"]. $filtro .') as res where 1 group by id_det_pedido';
 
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
$params = (!empty($datos )) ? $datos  : NULL;

if(!empty($datos )){
	foreach($params as $articulo){

		$html_arts .= '<p class="item-detail item1" ><span>'.$articulo[2].'-'.$articulo[1].'</span></p>';

		$sql1 = 'select distinct idcomer,detalle, count(formula) from (SELECT id_det_pedido,idcomer,(select idproducto from 
		res_detalle_pedido where	id_detalle = id_det_pedido) as dat,(select nombre from articulo where idarticulo = dat) as comer,
		(select nombre from articulo where idarticulo = idcomer) as detalle,(select nombre from articulo where idarticulo = 
		res_formula_pedido.idproducto) as formula,estado,obs FROM res_formula_pedido WHERE idpedido=' . $data_json["idpedido"]
			.$filtro.') as res where dat = '. $articulo[0].' and id_det_pedido = '. $articulo[3].' group by detalle, formula';


		 
      $nm_select = $sql1; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos1 = false;
          $datos1_erro = $this->Db->ErrorMsg();
      } 
;
		$params1 = (!empty($datos1 )) ? $datos1  : NULL;
		if($params1 != NULL){
			foreach($params1 as $articulo1){
				if($articulo[1]!=$articulo1[1]){
					$html_arts .= '<p class="item-detail item2" ><span>'.$articulo1[2].'-'.$articulo1[1].'</span></p>';
				}

				$sql2 = 'select if(obs ="",coalesce((SELECT r.observacion from res_detalle_pedido r WHERE r.id_detalle = id_det_pedido),""),obs)
				from (SELECT id_det_pedido,idcomer,(select idproducto from res_detalle_pedido where id_detalle = 
				id_det_pedido) as dat,(select nombre from articulo where idarticulo = dat) as comer,(select nombre from articulo 
				where idarticulo = idcomer) as detalle,(select nombre from articulo where idarticulo = res_formula_pedido.idproducto) 
				as formula,estado,obs FROM res_formula_pedido WHERE idpedido ='.$data_json["idpedido"]. $filtro.') as res where dat='
				.$articulo[0] .' and idcomer ='.$articulo1[0] .' and id_det_pedido = '.$articulo[3];

				 
      $nm_select = $sql2; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos2 = false;
          $datos2_erro = $this->Db->ErrorMsg();
      } 
;
				$params2 = (!empty($datos2 )) ? $datos2  : NULL;
				if($params2 != NULL){
					foreach($params2 as $articulo2){
						if($articulo2[0]!=''){
							$data_val = str_replace(":","",$articulo2[0]);
							$html_arts .= '<p class="item-detail item3"><span>'.$data_val .'</span></p>';
						}
					}
				}
			}
		}
	}
}else{
	return '';
}

$html_res = str_replace("#articulos#",$html_arts,$html_comanda);

return $html_res;
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function renderizar_comandalite($data_json)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$sql = 'select localizador from res_pedido WHERE idpedido = ' . $data_json["idpedido"];
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dat = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dat = false;
          $dat_erro = $this->Db->ErrorMsg();
      } 
;
$localizador = (!empty($dat )) ? $dat[0][0] : NULL;

$html_comanda  ='<div class="factura_content">
<h5 style="font-weight: bold;">BEBIDAS Nº ' .$data_json["idpedido"].'</h5>
<h5 style="font-weight: bold;">VENDEDOR: ' .$data_json["cajero"]. '</h5>
<h5 style="font-weight: bold;">FECHA: '.$data_json["fecha_actual"].'</h5>
<hr>
<br>
#articulos#
<br>
<hr>
<br>
<p style="font-size: 22px !important; text-align: center;padding: 0px; margin: 0px auto;">
<span style="font-size: 22px !important; font-weight: bold;">MESA: </span>'.$localizador.'
</p>
<br>
<h5>'.$data_json["tipo_doc"].' </h5> 
<br>
</div>';


$html_arts = "";

$sql = 'SELECT count(idproducto), (select nombre from articulo where idarticulo = idproducto), (select imp from res_detalle_pedido where id_detalle = id_det_pedido) as impr FROM res_formula_pedido WHERE idpedido =' . $data_json["idpedido"]. ' and (select tipo_grup from articulo where idarticulo = idproducto) = 1 group by id_det_pedido having impr != 1';
 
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
$params = (!empty($datos )) ? $datos  : NULL;

if(!empty($datos[0][1])){
	foreach($params as $articulo){
		$html_arts .= '<p class="item-detail item1" ><span>'.$articulo[0].'-'.$articulo[1].'</span></p>';
	}
	$html_res = str_replace("#articulos#",$html_arts,$html_comanda);
}else{
	$html_res = '';
}

return $html_res;
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function renderizar_combo($data_json)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$html_combo  = '<div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button><h4 class="modal-title" id="myModalLabel">SELECCIONAR PRODUCTO</h4><li class="disable" id="id_tmpcombo" value="'.$data_json["id_comer"].'">'.$data_json["comer"].'</li></div><div class="modal-body" style="padding-top: 0px;padding-bottom: 0px;"><div role="tabpanel"><ul class="nav nav-tabs" role="tablist">#tab_combo#</ul></div><div class="tab-content">#articulos#</div></div><div class="modal-footer" style=" text-align: center;"><button type="button" class="btn btn-default" data-dismiss="modal" id="btn-combo_cancel">Cancelar</button><button type="button" data-idped="" data-idpro="" class="btn btn-primary" id="btn-combo">Guardar</button></div>';

$cont = 1;
$dat='';
$dat1='';
foreach($data_json["platos"] as $articulo){
	
	$dat2='';
	$dat3='';
	$dat4='';
	
	$selectd = '  checked';
	$selectd2 = '  checked';
	foreach($data_json["otros"] as $art){
		if($cont <= ((int)$art["cantidad"])){
			if($art["categoria"] == 2){
				$dat2 .= '<input type="radio" name="combo_aco'.$cont.'" value="'.$art["producto"].'" '.$selectd.' > <label>'.$art["nombre"].'</label><br>';
				$selectd ='';
			}else{
				$dat3 .= '<input type="radio" name="combo_beb'.$cont.'" value="'.$art["producto"].'" '.$selectd2.' > <label>'.$art["nombre"].'</label><br>';
				$selectd2=''; 
			}
		}
	}

	foreach($articulo["detalle"] as $art1){
		$mul= 0;
		if($art1["contenido"][5] != null){
			$mul= round($art1["contenido"][4] / $art1["contenido"][5]);
		}
						
		if($art1["contenido"][7] != ""){
			$opc_pla="";	
			$opciones_plato = $art1["opcion"];										

			$opc_pla = '<select class="form-control cambio" name="opc_platos"><option value="" selected ="selected">Opciones</option>';
			if($opciones_plato != null){
				foreach($opciones_plato as $arp){
					$mult= 0;
					if($arp[3] != null){
						$mult= round($arp[2] / $arp[3]);
					}	
					$opc_pla .= '<option data-exi="'.$mult.'" value="'.$arp[0].'">'.$arp[1].'</option>';
				}
			}
			$opc_pla .= '</select>';
	   
			$dat4.= '<tr><td name="est" style="display:none;">0</td><td name="idpro" style="display:none;" value="'.$art1["contenido"][0].'"></td><td class="col-md-3" name="nom" value="'.$art1["contenido"][1].'">'.$art1["contenido"][3].'</td><td class="col-md-2" name="uni" value="'.$mul.'">'.$mul.'</td><td class="col-md-1" name="can"value="1">1</td><td class="col-md-3"><textarea style="text-transform:uppercase;" name="obs" class="form-control" rows="1" id="comment_obs"></textarea></td><td class="col-md-2">'.$opc_pla.'</td><td class="col-md-1"><button type="button" class="btn btn-default row_del1"><i class="fas fa-trash-alt" aria-hidden="true"></i></button></td></tr>';
						
		}else{
			$dat4.= '<tr><td name="est" style="display:none;">0</td><td name="idpro" style="display:none;" value="'.$art1["contenido"][0].'"></td><td class="col-md-3" name="nom" value="'.$art1["contenido"][1].'">'.$art1["contenido"][3].'</td><td class="col-md-2" name="uni" value="'.$mul.'">'.$mul.'</td><td class="col-md-1" name="can"value="1">1</td><td class="col-md-3"><textarea style="text-transform:uppercase;" name="obs" class="form-control" rows="1" id="comment_obs"></textarea></td><td class="col-md-2"></td><td class="col-md-1"><button type="button" class="btn btn-default row_del1"><i class="fas fa-trash-alt" aria-hidden="true"></i></button></td></tr>';
		}
		
		

	}
	
		if($cont == 1){
		
		$dat .= '<li role="presentation" class="active"><a href="#protab_'.$cont.'" aria-controls="'.$articulo["nombre"].$cont.'" role="tab" data-toggle="tab">'.$articulo["nombre"].' - '.$cont.'</a></li>';
		
		$dat1 .= '<div role="tabpanel" class="tab-pane active" id="protab_'.$cont.'"><div style="height: 160px;"><div  class="col-md-4 "><h5 class="htitulo" >PLATO FUERTE</h5><ul id="combo_plato'.$cont.'"><li class="combo_pla'.$cont.'" value = "'.$articulo["producto"].'">'.$articulo["nombre"].'</li></ul></div><div  class="col-md-4 "><h5 class="htitulo" >ACOMPAÑANTE</h5><div style="margin-left: 15px; margin-right: 15px; height: 128px; overflow-y: auto;">'.$dat2.'</div></div><div  class="col-md-4 "><h5 class="htitulo" >BEBIDAS</h5><div style="margin-left: 15px; margin-right: 15px; height: 128px; overflow-y: auto;">'.$dat3.'</div></div></div><div style="height: 200px;"><h5 class="htitulo" >CONTENIDO PLATO FUERTE</h5><table class="table table-fixed4" id="combo_contenido'.$cont.'"><thead><tr><th class="col-md-3">Nombre</th><th class="col-md-2">Existencia</th><th class="col-md-1">Cantidad</th><th class="col-md-3">Obs</th><th class="col-md-2">Opciones</th><th class="col-md-1"></th></tr></thead><tbody>'.$dat4.'</tbody></table></div></div>';
		
	}else{
		
		$dat .= '<li role="presentation"><a href="#protab_'.$cont.'" aria-controls="'.$articulo["nombre"].$cont.'" role="tab" data-toggle="tab">'.$articulo["nombre"].' - '.$cont.'</a></li>';
		
		$dat1 .= '<div role="tabpanel" class="tab-pane " id="protab_'.$cont.'"><div style="height: 160px;"><div  class="col-md-4 "><h5 class="htitulo" >PLATO FUERTE</h5><ul id="combo_plato'.$cont.'"><li class="combo_pla'.$cont.'" value = "'.$articulo["producto"].'">'.$articulo["nombre"].'</li></ul></div><div  class="col-md-4 "><h5 class="htitulo" >ACOMPAÑANTE</h5><div style="margin-left: 15px; margin-right: 15px; height: 128px; overflow-y: auto;">'.$dat2.'</div></div><div  class="col-md-4 "><h5 class="htitulo" >BEBIDAS</h5><div style="margin-left: 15px; margin-right: 15px; height: 128px; overflow-y: auto;">'.$dat3.'</div></div></div><div style="height: 200px;"><h5 class="htitulo" >CONTENIDO PLATO FUERTE</h5><table class="table table-fixed4" id="combo_contenido'.$cont.'"><thead><tr><th class="col-md-3">Nombre</th><th class="col-md-2">Existencia</th><th class="col-md-1">Cantidad</th><th class="col-md-3">Obs</th><th class="col-md-2">Opciones</th><th class="col-md-1"></th></tr></thead><tbody>'.$dat4.'</tbody></table></div></div>';
		
	}
	
	$cont = $cont + 1;
}	

$html = str_replace("#tab_combo#",$dat,$html_combo);
$html_res = str_replace("#articulos#",$dat1,$html);

	
return $html_res;	



$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function renderizar_factura($data_json, $obbs, $alquiler)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_matriz'])) {$_SESSION['usr_matriz'] = "";}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
sc_include_library("sys", "phpqrcode", "qrlib.php", true, true);
$doc = $data_json["codigo_fac"];

 
      $nm_select = "SELECT if(logo = '',(select m.logo from empresa_matriz m where m.codigoempresa = $this->sc_temp_usr_matriz),logo)
FROM empresa WHERE codigoempresa=$this->sc_temp_usr_empresa"; 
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

 
      $nm_select = "Select CC.piepos,CC.pie_facturapos,(SELECT pie_facturapos FROM empresa WHERE codigoempresa=CC.idmatriz),logo_op from centrocostos as CC where codigoempresa=$this->sc_temp_usr_centrocostos"; 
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
tipo_res,
COALESCE((SELECT cufe_cude FROM factura_dian WHERE tipo = 1 and (factura = '$doc' or pos = '$doc') and estado = 2 limit 1),''),
COALESCE((SELECT qr FROM factura_dian WHERE tipo = 1 and (factura = '$doc' or pos = '$doc') and estado = 2 limit 1),'')
from factura_caja where doc_factura='$doc' limit 1"; 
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
$tipodocc = $datfa[0][0];
$firm 	= $datfa[0][1];
$cufe 	= wordwrap($datfa[0][3], 40, "<br>" ,TRUE);
$qrr  	= $datfa[0][4];

$textpie='';
$selpie=$ds4[0][0];
if($selpie==1){
	$textpie=$ds4[0][1];
}else{
	$textpie=$ds4[0][2];
}

$nomarchivo= (!empty($ds4[0][3])) ? $ds4[0][3] : $dsline[0][0];
$sald ='';
if((int)$data_json["saldo"] > 0){
	$sald = '<p class="hfont vlr"><span> SALDO :</span><span>$'.number_format((int)$data_json["saldo"],2,'.',',').'</span></p>';
}

$subfijo = (($alquiler > 0) and ($alquiler!='')) ? 'RENTA DE ' : '';
$path = "../_lib/file/img".$this->sc_temp_nit_emp; 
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

$loc_mesa = "";

if($data_json["localizador"] != '0'){
	$loc_mesa = '<p> Localizador: '.$data_json["localizador"].' </p>';
}
if($data_json["mesa"] != '0'){
	$loc_mesa = '<p> Mesa &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["mesa"].' </p>';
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
'.$loc_mesa.'
<p> Caja &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["caja"].' </p>
<p> Cajero &nbsp;&nbsp;&nbsp;&nbsp;: '.mb_substr($data_json["cajero"],0,24).' </p>
<p> Fecha &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["fecha_actual"].' </p> 
<p> <strong>Factura N° : '.$data_json["codigo_fac"].' </strong></p>     
<p> Tipo Pago &nbsp;: '.$data_json["medio_pago_name"].' </p>      
<p> Cliente &nbsp;&nbsp;&nbsp;: '.mb_substr($data_json["cliente_nombre"],0,24).'</p>     
<p> CC/NIT &nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["cedula"].'</p>
<br>
<p>PRODUCTOS</p>
<hr>
<p class="vlr"><span class="izq"> Descripción </span><span class="der"> Vlr. Tot. </span></p>
</p>
<hr>
#articulos#
<br>
<p>RESUMEN</p>
<hr>
<p class="vlr"><span> Cant. Articulo :</span><span>'.number_format($data_json["cant"],2,'.',',').'</span></p>    
<p class="vlr"><span> Subtotal :</span><span>$'.number_format($data_json["subtotal"],2,'.',',').'</span></p>     
<p class="vlr"><span> Descuento :</span><span>$'.number_format($data_json["otrdsto"],2,'.',',').'</span></p>       
#ivas#         
';
if($data_json["tot_retef"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. fuente :</span><span>$'.number_format($data_json["tot_retef"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteiv"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. IVA :</span><span>$'.number_format($data_json["tot_reteiv"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteic"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. ICA :</span><span>$'.number_format($data_json["tot_reteic"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo"] > 0){ 
	$html_fact .='<p class="vlr"><span> Impoconsumo :</span><span>$'.number_format($data_json["tot_impo"],2,'.',',').'</span></p>';
}


$html_fact .= '<hr>
<p class="vlr"><span> Total Pagado :</span><span>$'.number_format((int)$data_json["tot_pagado"],2,'.',',').'</span></p>        
<p class="vlr"><span> Cambio :</span><span>$'.((isset($data_json["cambio"])) ? number_format((int)$data_json["cambio"],2,'.',',') : "$0" ).'</span></p>
<hr>
<p class="vlr neg"><span> TOTAL :</span><span>$'.number_format((int)$data_json["total"]-(int)$data_json["propina"],2,'.',',').'</span></p>'.$sald.'<br>
<p class="vlr "><span> Propina(voluntaria) :</span><span>$'.number_format((int)$data_json["propina"],2,'.',',').'</span></p>
<p class="vlr neg"><span> Total + Propina : </span><span>$'.number_format((int)$data_json["total"],2,'.',',').'</span></p>
<hr>
<br>';

if($obbs != ''){ 
	$html_fact .='<p> OBS: '.$obbs.'</p><br>';
}

if($firm == 2){ 
	$html_fact .='<p style="text-align: center;">________________________</p>
	<p style="text-align: center;">ACEPTADO POR</p><br>';
}

$html_fact .= '
<h3>¡GRACIAS POR SU COMPRA!</h3>';

if($textpie != ''){ 
	$html_fact .='<p style="text-align: center;">'.$textpie.'</p>';
}else{
	$html_fact .='<p style="text-align: center;">¡Estamos para ofrecerte un mejor servicio, contactenos por todos nuestro medios de comunicación!</p>';
}

$html_fact .='<br>
<h5>'.$data_json["cc_regimen"].'</h5>
<h5>'.$data_json["resolucion"].'</h5>'.$FELQR.' 
<br>
<h3>Software: T-ONE</h3>
<h3>NIT: 900740206</h3>
<h3>www.terapps.net</h3>
</div>';


$html_arts = "";
if(isset($data_json["items"])){
	foreach($data_json["items"] as $articulo){
		
		$sql = "SELECT concat('$subfijo',nombre),(select nemonico from medidas where id=unidad) from articulo where idarticulo =".$articulo["id_art"];
		 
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
		$nom = (!empty($datos )) ? substr($datos[0][0],0,22) : '';
		$neu = (!empty($datos )) ? substr($datos[0][1],0,3) : '';
		$html_arts .= '
		<p class="vlr">
			<span class="izq">'.$articulo["tot_cant"].' '.$nom.' </span>
			<span class="der"> $'.number_format((int)$articulo["tot"],0,'.',',').'</span>
		</p>';
	}
	$html_res = str_replace("#articulos#",$html_arts,$html_fact);
}



 
      $nm_select = "select (select (select porcentaje from tabla_iva where id=iva_grupo) from grupo where idgrupo=grupo_art) as ivva, sum(iva_valor) from factura_detalle_caja where iva_valor > 0 and id_factura=(select id_t from factura_caja where doc_factura='".$doc."' limit 1) group by grupo_art order by ivva desc"; 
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
$contar=count($ds_grupos );
$html_arts1 = "";
if($contar > 0){
	for($g=0;$g<$contar;$g++){
		$grup=(int)($ds_grupos[$g][0]);
		
		$valk=($ds_grupos[$g][1]);
		$html_arts1 .='<p class="vlr"><span> Iva '.$grup.'% :</span><span>$'.number_format($valk,2,'.',',').'</span></p>';
	}
}else{
	$html_arts1 .='<p class="vlr"><span> Total Iva :</span><span>$'.number_format($data_json["iva"],2,'.',',').'</span></p>';
}

$html_res = str_replace("#ivas#",$html_arts1,$html_res);

return $html_res;
if (isset($this->sc_temp_usr_matriz)) {$_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function renderizar_preimpresion($data_json, $firm=0, $checki='', $habit='', $codht='')
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_matriz'])) {$_SESSION['usr_matriz'] = "";}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
 
      $nm_select = "SELECT if(logo = '',(select m.logo from empresa_matriz m where m.codigoempresa = $this->sc_temp_usr_matriz),logo) FROM empresa WHERE codigoempresa=$this->sc_temp_usr_empresa"; 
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

 
      $nm_select = "Select CC.piepos,CC.pie_facturapos,(SELECT pie_facturapos FROM empresa WHERE codigoempresa=CC.idmatriz),logo_op from centrocostos as CC where codigoempresa=$this->sc_temp_usr_centrocostos"; 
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
$nomarchivo= (!empty($ds4[0][3])) ? $ds4[0][3] : $dsline[0][0];

$path = "../_lib/file/img".$this->sc_temp_nit_emp; 
$file = $path."/".$nomarchivo;
$sald ='';
$subfijo ='';

$textpie='';
$selpie=$ds4[0][0];
if($selpie==1){
	$textpie=$ds4[0][1];
}else{
	$textpie=$ds4[0][2];
}

$auxhab='';
if($firm == 1){ 
	$auxhab .='<p> Checkin : '.$checki.' </p>
	<p> Hab. &nbsp;&nbsp;&nbsp;: '.$habit.' </p>
	<p> Cod. &nbsp;&nbsp;&nbsp;: '.$codht.' </p>';
}

$sql3 = 'SELECT identificacion, razon_social FROM clientes WHERE id_cliente =' . $data_json["id_cliente"] ;
 
      $nm_select = $sql3; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos3 = false;
          $datos3_erro = $this->Db->ErrorMsg();
      } 
;

$sql4 = 'SELECT propina FROM empresa WHERE codigoempresa ='.$this->sc_temp_usr_empresa;
 
      $nm_select = $sql4; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos4 = false;
          $datos4_erro = $this->Db->ErrorMsg();
      } 
;

$porc=$datos4[0][0];

$cedula = (!empty($datos3 )) ? $datos3[0][0] : '99';
$nombre_cliente = (!empty($datos3 )) ? $datos3[0][1] : 'VENTA DE CONTADO';

$mesa = empty($data_json["localizador"]) ? $data_json["mesa"] : $data_json["localizador"];


$html_fact  = '<div class="factura_content"><center>
<img src="'.$file.'" alt="Smiley face" height="70" width="100"></center>
<h3 class="hfont">'.$data_json["cc_matriz"].'</h3>
<h4> NIT: '.$data_json["nit"].'</h4>
<h5>'.$data_json["cc_nombre"].'</h5>
<h5>'.$data_json["cc_direccion"].'</h5>
<h5> Tel/Cel:  '.$data_json["cc_tel"].'</h5>
<h5> '.$data_json["cc_municipio"].'  -  '.$data_json["cc_departamento"].'</h5>
<br>
<p> Mesa &nbsp;&nbsp;&nbsp;: '. $mesa .' </p>'.$auxhab.'
<p> Fecha &nbsp;&nbsp;: '.$data_json["fecha_actual"].' </p> 
<p> Cliente : '.$nombre_cliente.'</p>     
<p> CC/NIT &nbsp;: '.$cedula.'</p>
<br>
<hr>
<p class="vlr"><span class="izq"> Descripción </span><span class="der"> Vlr. Tot. </span></p>
</p>
<hr>
#articulos#
<hr>
<p>RESUMEN</p>
<hr>
<p class="vlr"><span> Cant. Articulo :</span><span>'.number_format($data_json["cant"],2,'.',',').'</span></p>    
<p class="vlr"><span> Subtotal :</span><span>$'.number_format($data_json["subtotal"],2,'.',',').'</span></p>     
<p class="vlr"><span> Descuento :</span><span>$'.number_format($data_json["descuento"],2,'.',',').'</span></p>       
#ivas#         
';
if($data_json["tot_retef"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. fuente :</span><span>$'.number_format($data_json["tot_retef"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteiv"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. IVA :</span><span>$'.number_format($data_json["tot_reteiv"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteic"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. ICA :</span><span>$'.number_format($data_json["tot_reteic"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo"] > 0){ 
	$html_fact .='<p class="vlr"><span> Impoconsumo :</span><span>$'.number_format($data_json["tot_impo"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo2"] > 0){ 
	$html_fact .='<p class="vlr"><span> SobreTasa :</span><span>$'.number_format($data_json["tot_impo2"],2,'.',',').'</span></p>';
}

$html_fact .= '
<p class="vlr neg"><span> Total :</span><span>$'.number_format((int)$data_json["total"]-(int)$data_json["propina"],2,'.',',').'</span></p>'.$sald.'<br>
<p class="vlr "><span> Propina(voluntaria) :</span><span>$'.number_format((int)$data_json["propina"],2,'.',',').'</span></p>
<p class="vlr neg"><span> Total + Propina : </span><span>$'.number_format((int)$data_json["total"],2,'.',',').'</span></p>
<hr>';

if($firm == 1){ 
	$html_fact .='<br><p style="text-align: center;">________________________</p>
	<p style="text-align: center;">ACEPTADO POR</p>
	<br>
	<h5>'.$data_json["cc_regimen"].'</h5>
	<h5>'.$data_json["tipo_doc"].' </h5> 
	</div>';
	
}else{
	
	$html_fact .='<br>
	<h5>¡ADVERTENCIA PROPINA!</h5>         
	<br>
	<h6>POR DISPOSICION DE LA SUPERINTENDENCIA DE INDUSTRIA Y COMERCIO, SE INFORMA A LOS CONSUMIDORES QUE ESTE ESTABLECIMIENTO DE COMERCIO SUGIERE A SUS CONSUMIDORES UNA PROPINA CORRESPONDIENTE AL '.$porc.'% DEL VALOR DE LA CUENTA, EL CUAL PODRÁ SER ACEPTADO, RECHAZADO O MODIFICADO POR USTED, DE ACUERDO CON SU VALORACIÓN DEL SERVICIO PRESTADO.</h6> 
	<br> 
	<h6>SI DESEA CANCELAR UN VALOR DIFERENTE POR FAVOR INDIQUELO $_____________.</h6> 
	<br>
	<h5>'.$data_json["cc_regimen"].'</h5>
	<h5>'.$data_json["tipo_doc"].' </h5>  
	</div>';
}


$html_arts = "";
if(isset($data_json["items"])){
	foreach($data_json["items"] as $articulo){
		
		$sql = "SELECT concat('$subfijo',nombre) from articulo where idarticulo =".$articulo["id_art"];
		 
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
		$nom = (!empty($datos )) ? substr($datos[0][0],0,22) : '';
		$html_arts .= '
		<p class="vlr">
			<span class="izq">'.$articulo["tot_cant"].' '.$nom.' </span>
			<span class="der"> $'.number_format((int)$articulo["tot"],0,'.',',').'</span>
		</p>';
	}
	$html_res = str_replace("#articulos#",$html_arts,$html_fact);
}

$html_arts1 ='<p class="vlr"><span> Total Iva :</span><span>$'.number_format($data_json["iva"],2,'.',',').'</span></p>';

$html_res = str_replace("#ivas#",$html_arts1,$html_res);

return $html_res;
if (isset($this->sc_temp_usr_matriz)) {$_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function retefuente_asientos_vta($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, $identifica, $momento, $sub, $datos)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

 
      $nm_select = "select grupo_art from factura_detalle_caja where id_factura=$identifica group by grupo_art"; 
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

for($g=0;$g<$contar;$g++){

	$grup_cau=$ds_grup[$g][0];
	 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo_vta),base_retegrupo,
		retefuente_vta,retegrupo_vta from grupo  where idgrupo=$grup_cau"; 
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
	if(!empty ($ds_grup )){

		$ret=$ds_cuentas[0][0]/100;
		$baseret=$ds_cuentas[0][1];

		 
      $nm_select = "select COALESCE(SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),0) from factura_detalle_caja 
										where id_factura=$identifica and grupo_art=$grup_cau"; 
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

		if($base_gru >= $baseret ){

			$total_rete=round($base_gru*$ret);
			$cta_ret=$this->traer_cuenta_puc($ds_cuentas[0][2]);
			$observ_final=$observ_rete.' '."Retefuente del ".$ds_cuentas[0][0].'%';
			$result_natu=$this->debito_credito($tipo_ret,$total_rete);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($momento,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
										  $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 1, $sub, NULL, 											$identifica, NULL, $ds_cuentas[0][3],$datos,NULL,NULL,NULL,$base_gru);
		}
	}
}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function servicio($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, $variable_ser, $por_ser, $comprasiva, $fact_identifica, $pordiv, $momento_act, $subc)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

 
      $nm_select = "select articulo,preciofinal from factura_detalle_caja where grupo_art=$grupoart and id_factura=$fact_identifica group by articulo"; 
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
		from relacion_tcuenta_tmovimiento where tipo_cuenta=(select tipo_cuenta from factura_caja where id_t=$fact_identifica) 
		and movimiento=$movimiento_ser) and servicio_art=$art_id and (cuenta_contable <> 0 or cuenta_nif_deb <>0 
		or cuenta_nif_cre <>0 or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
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

			 
      $nm_select = "select COALESCE(SUM(preciofinal/$pordiv),0) from factura_detalle_caja 
			where id_factura=$fact_identifica and iva_valor>0 and grupo_art=$grupoart"; 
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
			$valor_iva=round($dsconiva[0][0]);


		}

		if($variable_ser==151 and $por_ser == 0)
		{

			 
      $nm_select = "select COALESCE(SUM(preciofinal/$pordiv),0) 
				from factura_detalle_caja where id_factura=$fact_identifica and iva_valor=0 and grupo_art=$grupoart"; 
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
			$valor_iva=round($dssiniva[0][0]);

		}

		if($variable_ser==36 and $por_ser > 0)
		{

			 
      $nm_select = "select COALESCE(SUM(preciofinal/$pordiv),0) 
				from factura_detalle_caja where id_factura=$fact_identifica and iva_valor>0 and grupo_art=$grupoart"; 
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
			$valor_iva=round($dsconiva[0][0]);

		}

		if($variable_ser==44 and $por_ser == 0)
		{

			 
      $nm_select = "select COALESCE(SUM(preciofinal/$pordiv),0) 
				from factura_detalle_caja where id_factura=$fact_identifica and iva_valor=0 and grupo_art=$grupoart"; 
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
			$valor_iva=round($dssiniva[0][0]);

		}

		if($por_ser > 0){
			$valor_base=0;
		}
		else{
			$valor_base=$valor_iva;
		}		

		if($serv_cuenta > 0){

			$cta_con=$this->traer_cuenta_puc($serv_cuenta);
			$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($momento_act,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
				$sede_ser, $prov_ser, $id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc,NULL,$fact_identifica,
				NULL,NULL,$variable_ser,NULL,NULL,NULL,NULL);

		}
	}
}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function servicio_comedor($data_json)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_matriz'])) {$_SESSION['usr_matriz'] = "";}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$doc = $data_json["codigo_fac"];

 
      $nm_select = "SELECT if(logo = '',(select m.logo from empresa_matriz m where m.codigoempresa = $this->sc_temp_usr_matriz),logo), 
(select tipo_venta from factura_caja where doc_factura='$doc' limit 1) FROM empresa WHERE codigoempresa=$this->sc_temp_usr_empresa"; 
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

 
      $nm_select = "Select CC.piepos,CC.pie_facturapos,(SELECT pie_facturapos FROM empresa WHERE codigoempresa=CC.idmatriz),logo_op from centrocostos as CC where codigoempresa=$this->sc_temp_usr_centrocostos"; 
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

$firm = $dsline[0][1];

$textpie='';
$selpie=$ds4[0][0];
if($selpie==1){
	$textpie=$ds4[0][1];
}else{
	$textpie=$ds4[0][2];
}

$nomarchivo= (!empty($ds4[0][3])) ? $ds4[0][3] : $dsline[0][0];
$sald ='';
if((int)$data_json["saldo"] > 0){
	$sald = '<p class="hfont vlr"><span> SALDO :</span><span>$'.number_format((int)$data_json["saldo"],2,'.',',').'</span></p>';
}

$subfijo =  '';
$path = "../_lib/file/img".$this->sc_temp_nit_emp; 
$file = $path."/".$nomarchivo;


$html_fact  = '<div class="factura_content"><center>
<img src="'.$file.'" alt="Smiley face" height="70" width="100"></center>
<h3 class="hfont">'.$data_json["cc_matriz"].'</h3>
<h4> NIT: '.$data_json["nit"].'</h4>
<h5>'.$data_json["cc_nombre"].'</h5>
<h5>'.$data_json["cc_direccion"].'</h5>
<h5> Tel/Cel:  '.$data_json["cc_tel"].'</h5>
<h5> '.$data_json["cc_municipio"].'  -  '.$data_json["cc_departamento"].'</h5>
<br>
<p> Mesa &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["localizador"].' </p>
<p> Caja &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["caja"].' </p>
<p> Cajero &nbsp;&nbsp;&nbsp;&nbsp;: '.substr($data_json["cajero"],0,24).' </p>
<p> Fecha &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["fecha_actual"].' </p> 
<p> <strong>Factura N° : '.$data_json["codigo_fac"].' </strong></p>     
<p> Tipo Pago &nbsp;: '.$data_json["medio_pago_name"].' </p>      
<p> Cliente &nbsp;&nbsp;&nbsp;: '.substr($data_json["cliente_nombre"],0,24).'</p>     
<p> CC/NIT &nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["cedula"].'</p>
<br>
<p>PRODUCTOS</p>
<hr>
<p class="vlr"><span class="izq"> Descripción </span><span class="der"> Vlr. Tot. </span></p>
</p>
<hr>
#articulos#
<br>
<p>RESUMEN</p>
<hr>
<p class="vlr"><span> Cant. Articulo :</span><span>'.number_format(1,2,'.',',').'</span></p>    
<p class="vlr"><span> Subtotal :</span><span>$'.number_format($data_json["subtotal"],2,'.',',').'</span></p>     
<p class="vlr"><span> Descuento :</span><span>$'.number_format($data_json["descuento"],2,'.',',').'</span></p>       
#ivas#         
';
if($data_json["tot_retef"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. fuente :</span><span>$'.number_format($data_json["tot_retef"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteiv"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. IVA :</span><span>$'.number_format($data_json["tot_reteiv"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteic"] > 0){ 
	$html_fact .='<p class="vlr"><span> Rete. ICA :</span><span>$'.number_format($data_json["tot_reteic"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo"] > 0){ 
	$html_fact .='<p class="vlr"><span> Impoconsumo :</span><span>$'.number_format($data_json["tot_impo"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo2"] > 0){ 
	$html_fact .='<p class="vlr"><span> SobreTasa :</span><span>$'.number_format($data_json["tot_impo2"],2,'.',',').'</span></p>';
}
if($data_json["otrdsto"] > 0){ 
	$html_fact .='<p class="vlr"><span> Otros Dto (-) :</span><span>$'.number_format($data_json["otrdsto"],2,'.',',').'</span></p>';
}

$html_fact .= '<hr>
<p class="vlr"><span> Total Pagado :</span><span>$'.number_format((int)$data_json["tot_pagado"],2,'.',',').'</span></p>        
<p class="vlr"><span> Cambio :</span><span>$'.((isset($data_json["cambio"])) ? number_format((int)$data_json["cambio"],2,'.',',') : "$0" ).'</span></p>
<hr>
<p class="vlr neg"><span> TOTAL :</span><span>$'.number_format((int)$data_json["total"]-(int)$data_json["propina"],2,'.',',').'</span></p>'.$sald.'<br>
<p class="vlr "><span> Propina(voluntaria) :</span><span>$'.number_format((int)$data_json["propina"],2,'.',',').'</span></p>
<p class="vlr neg"><span> Total + Propina : </span><span>$'.number_format((int)$data_json["total"],2,'.',',').'</span></p>
<hr>
<br>';



if($firm == 2){ 
	$html_fact .='<p style="text-align: center;">________________________</p>
	<p style="text-align: center;">ACEPTADO POR</p><br>';
}

$html_fact .= '
<h3>¡GRACIAS POR SU COMPRA!</h3>';

if($textpie != ''){ 
	$html_fact .='<p style="text-align: center;">'.$textpie.'</p>';
}else{
	$html_fact .='<p style="text-align: center;">¡Estamos para ofrecerte un mejor servicio, contactenos por todos nuestro medios de comunicación!</p>';
}

$html_fact .='<br>
<h5>'.$data_json["cc_regimen"].'</h5>
<h5>'.$data_json["resolucion"].'</h5>
<h5>'.$data_json["tipo_doc"].' </h5>  
<br>
<h3>Software: T-ONE</h3>
<h3>NIT: 900740206</h3>
<h3>www.terapps.net</h3>
</div>';

$sql = 'SELECT sum(`preciofinal`) FROM `factura_detalle_caja` WHERE `id_factura`=' . $data_json["id_fac"];
 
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
$params = (!empty($datos )) ? $datos  : NULL;

if(!empty($datos )){
	$html_arts = "";
	foreach($params as $articulo){
		$html_arts .= 
		'<p class="vlr"> 
			<span class="izq"> Servicio de comedor </span> 
			<span class="der"> $'.number_format((int)$articulo[0],0,'.',',').' </span>  
		</p>';
	}
}else{
	return '';
}

$html_res = str_replace("#articulos#",$html_arts,$html_fact);


 
      $nm_select = "select (select (select porcentaje from tabla_iva where id=iva_grupo) from grupo where idgrupo=grupo_art) as ivva, sum(iva_valor) from factura_detalle_caja where iva_valor > 0 and id_factura=(select id_t from factura_caja where doc_factura='".$doc."' limit 1) group by grupo_art order by ivva desc"; 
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
$contar=count($ds_grupos );
$html_arts1 = "";
if($contar > 0){
	for($g=0;$g<$contar;$g++){
		$grup=(int)($ds_grupos[$g][0]);
		
		$valk=($ds_grupos[$g][1]);
		$html_arts1 .='<p class="vlr"><span> Iva '.$grup.'% :</span><span>$'.number_format($valk,2,'.',',').'</span></p>';
	}
}else{
	$html_arts1 .='<p class="vlr"><span> Total Iva :</span><span>$'.number_format($data_json["iva"],2,'.',',').'</span></p>';
}

$html_res = str_replace("#ivas#",$html_arts1,$html_res);

return $html_res;
if (isset($this->sc_temp_usr_matriz)) {$_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function verificar_fun($funcion_res)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
$os = array("error", "prod_com", "info", "info_combo", "info_comercial", "getDesc", "crear_pedido", "cancel_pedido", "savedetped", "savedetped1", "savedetped2", "cancel_pedido", "delete_pro", "info_ped", "info_ped1", "pagar", "print", "info_ped2", "update_ped2", "factura_comanda", "getArts", "createClient", "getTypeID", "buscar_cliente", "opencaja", "pass", "mesas", "getClientName", "mesa_ocupada", "obtener_ped", "createMesa", "opc_mesas", "getMesa", "print_comanda","baucher", "cajas", "buscar_cajero", "autoriza","pre_impresion","cambio_cliente","modifi","uphotel","printhotel","pagar2","crear_pedido2","buscar_cliente2","savedom");

if (in_array($funcion_res, $os)) {
     return true;
}else{
	 return false;
}

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function validar_cierre_mensual_cont($fec_docu){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function control_inv_grupo($id_grupo_new){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calcular_inc_otro_imp_lib($grupo_articulo){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calc_impuestos_compras($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function buscar_matriz($sede_func){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function validar_cierre_contable($fec_doc){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function servicio_compra_af ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insertar_vehiculo_a_historial($vehiculo_1, $conductori_1, $estado_1, $kilometraje_1, $fecha_creacion_1, $observacion) {
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function actualizar_historial_ultimo_vehiculo($vehiculo_id, $fecha_actual) {
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden, $desc_mov, $obser_mov, $f_doc, $f_movi, $f_vence=NULL, $movi_inv, $mov_ban=0,$tar=0,$id_notasprov=0,$sald=0){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';


	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc1 , $fecha_grupo, $indice,
								 $bandera_gastos,$bandera_edit){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0,$pror, $bandera_gastos_iva,
							 $bandera_editar){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= (($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= (($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo, $centrox, $tipo_venta = 1, $promocion_id = 0){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function art_fidelizacion($prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  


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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna,$precioventa=0){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='',$fechaop=NULL,$valor_new_niff=0, $mmedida=0, $c_mmedida=0, $atributo_id = 0)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	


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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  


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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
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

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  	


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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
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
		$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';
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

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['service_restaurante_all']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function base_articulo($grup,$iva_tipo){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_dev($grupart)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function base_articulox($art,$iva_tipo){
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_devx($art)
{
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['service_restaurante_all']['contr_erro'] = 'off';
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
            nm_limpa_str_service_restaurante_all($nmgp_val);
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
            nm_limpa_str_service_restaurante_all($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['service_restaurante_all']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "service_restaurante_all") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['service_restaurante_all']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
       nm_limpa_str_service_restaurante_all($_SESSION["usr_matriz"]);
   }
   if (isset($_GET["usr_matriz"])) 
   {
       $_SESSION["usr_matriz"] = $_GET["usr_matriz"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_matriz"]);
   }
   if (!isset($_SESSION["usr_matriz"])) 
   {
       $_SESSION["usr_matriz"] = "";
   }
   if (isset($_POST["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_POST["usr_empresa"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_empresa"]);
   }
   if (isset($_GET["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_GET["usr_empresa"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_empresa"]);
   }
   if (!isset($_SESSION["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = "";
   }
   if (isset($_POST["datos"])) 
   {
       $_SESSION["datos"] = $_POST["datos"];
       nm_limpa_str_service_restaurante_all($_SESSION["datos"]);
   }
   if (isset($_GET["datos"])) 
   {
       $_SESSION["datos"] = $_GET["datos"];
       nm_limpa_str_service_restaurante_all($_SESSION["datos"]);
   }
   if (!isset($_SESSION["datos"])) 
   {
       $_SESSION["datos"] = "";
   }
   if (isset($_POST["concepto"])) 
   {
       $_SESSION["concepto"] = $_POST["concepto"];
       nm_limpa_str_service_restaurante_all($_SESSION["concepto"]);
   }
   if (isset($_GET["concepto"])) 
   {
       $_SESSION["concepto"] = $_GET["concepto"];
       nm_limpa_str_service_restaurante_all($_SESSION["concepto"]);
   }
   if (!isset($_SESSION["concepto"])) 
   {
       $_SESSION["concepto"] = "";
   }
   if (isset($_POST["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_POST["usr_centrocostos"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_centrocostos"]);
   }
   if (isset($_GET["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_GET["usr_centrocostos"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_centrocostos"]);
   }
   if (!isset($_SESSION["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = "";
   }
   if (isset($_POST["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_POST["usr_login"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_login"]);
   }
   if (isset($_GET["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_GET["usr_login"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_login"]);
   }
   if (!isset($_SESSION["usr_login"])) 
   {
       $_SESSION["usr_login"] = "";
   }
   if (isset($_POST["usr_subcentrocostos"])) 
   {
       $_SESSION["usr_subcentrocostos"] = $_POST["usr_subcentrocostos"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_subcentrocostos"]);
   }
   if (isset($_GET["usr_subcentrocostos"])) 
   {
       $_SESSION["usr_subcentrocostos"] = $_GET["usr_subcentrocostos"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_subcentrocostos"]);
   }
   if (!isset($_SESSION["usr_subcentrocostos"])) 
   {
       $_SESSION["usr_subcentrocostos"] = "";
   }
   if (isset($_POST["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_POST["nit_emp"];
       nm_limpa_str_service_restaurante_all($_SESSION["nit_emp"]);
   }
   if (isset($_GET["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_GET["nit_emp"];
       nm_limpa_str_service_restaurante_all($_SESSION["nit_emp"]);
   }
   if (!isset($_SESSION["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = "";
   }
   if (isset($_POST["usr_name"])) 
   {
       $_SESSION["usr_name"] = $_POST["usr_name"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_name"]);
   }
   if (isset($_GET["usr_name"])) 
   {
       $_SESSION["usr_name"] = $_GET["usr_name"];
       nm_limpa_str_service_restaurante_all($_SESSION["usr_name"]);
   }
   if (!isset($_SESSION["usr_name"])) 
   {
       $_SESSION["usr_name"] = "";
   }
   if (isset($_POST["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = $_POST["cotiza_hotel"];
       nm_limpa_str_service_restaurante_all($_SESSION["cotiza_hotel"]);
   }
   if (isset($_GET["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = $_GET["cotiza_hotel"];
       nm_limpa_str_service_restaurante_all($_SESSION["cotiza_hotel"]);
   }
   if (!isset($_SESSION["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = "";
   }
   if (isset($_POST["nit_dig"])) 
   {
       $_SESSION["nit_dig"] = $_POST["nit_dig"];
       nm_limpa_str_service_restaurante_all($_SESSION["nit_dig"]);
   }
   if (isset($_GET["nit_dig"])) 
   {
       $_SESSION["nit_dig"] = $_GET["nit_dig"];
       nm_limpa_str_service_restaurante_all($_SESSION["nit_dig"]);
   }
   if (!isset($_SESSION["nit_dig"])) 
   {
       $_SESSION["nit_dig"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "service_restaurante_all";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'service_restaurante_all' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('service_restaurante_all' == $sReferer || 'service_restaurante_all_' == substr($sReferer, 0, 24))
       {
           $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'service_restaurante_all')
   {
       $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['service_restaurante_all']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/service_restaurante_all_erro.php");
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
                nm_limpa_str_service_restaurante_all($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($usr_matriz)) 
       {
           $_SESSION['usr_matriz'] = $usr_matriz;
           nm_limpa_str_service_restaurante_all($_SESSION["usr_matriz"]);
       }
       if (isset($usr_empresa)) 
       {
           $_SESSION['usr_empresa'] = $usr_empresa;
           nm_limpa_str_service_restaurante_all($_SESSION["usr_empresa"]);
       }
       if (isset($datos)) 
       {
           $_SESSION['datos'] = $datos;
           nm_limpa_str_service_restaurante_all($_SESSION["datos"]);
       }
       if (isset($concepto)) 
       {
           $_SESSION['concepto'] = $concepto;
           nm_limpa_str_service_restaurante_all($_SESSION["concepto"]);
       }
       if (isset($usr_centrocostos)) 
       {
           $_SESSION['usr_centrocostos'] = $usr_centrocostos;
           nm_limpa_str_service_restaurante_all($_SESSION["usr_centrocostos"]);
       }
       if (isset($usr_login)) 
       {
           $_SESSION['usr_login'] = $usr_login;
           nm_limpa_str_service_restaurante_all($_SESSION["usr_login"]);
       }
       if (isset($usr_subcentrocostos)) 
       {
           $_SESSION['usr_subcentrocostos'] = $usr_subcentrocostos;
           nm_limpa_str_service_restaurante_all($_SESSION["usr_subcentrocostos"]);
       }
       if (isset($nit_emp)) 
       {
           $_SESSION['nit_emp'] = $nit_emp;
           nm_limpa_str_service_restaurante_all($_SESSION["nit_emp"]);
       }
       if (isset($usr_name)) 
       {
           $_SESSION['usr_name'] = $usr_name;
           nm_limpa_str_service_restaurante_all($_SESSION["usr_name"]);
       }
       if (isset($cotiza_hotel)) 
       {
           $_SESSION['cotiza_hotel'] = $cotiza_hotel;
           nm_limpa_str_service_restaurante_all($_SESSION["cotiza_hotel"]);
       }
       if (isset($nit_dig)) 
       {
           $_SESSION['nit_dig'] = $nit_dig;
           nm_limpa_str_service_restaurante_all($_SESSION["nit_dig"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_service_restaurante_all = new service_restaurante_all_apl();
   $contr_service_restaurante_all->controle();
//
   function nm_limpa_str_service_restaurante_all(&$str)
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

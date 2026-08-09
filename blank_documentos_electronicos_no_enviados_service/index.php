<?php
   include_once('blank_documentos_electronicos_no_enviados_service_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_documentos_electronicos_no_enviados_service_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_documentos_electronicos_no_enviados_service"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "deiverjulio"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20230622"; 
      $this->nm_hr_criacao   = "115800"; 
      $this->nm_autor_alt    = "ccastillo"; 
      $this->nm_dt_ult_alt   = "20241112"; 
      $this->nm_hr_ult_alt   = "141852"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_documentos_electronicos_no_enviados_service';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['actual_lang']) || $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['actual_lang'] = $this->str_lang;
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
          include_once("blank_documentos_electronicos_no_enviados_service_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_documentos_electronicos_no_enviados_service"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_documentos_electronicos_no_enviados_service"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_documentos_electronicos_no_enviados_service_erro.class.php"); 
      $this->Erro = new blank_documentos_electronicos_no_enviados_service_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_documentos_electronicos_no_enviados_service'); 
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
      if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXOH9FUDSN7V5BODMvOVcBODWF/HIFGHQNwZ1BiD1rKHuJeDMBYDkB/HEFqHIFUHQBiZSFUDSN7HuFaHuNOZSrCH5FqDoXGHQJmZ1BiHAN7HQJwDEBODkFeH5FYVoFGHQJKDQJsHIrKHQXGDMrYVIFCDWFaHIraHQXGZSBqDSrYHuXGDEBOHArsDuJeHIJsD9XsZ9JeD1BeD5F7DMvmVcFKDWFYVorqDcNwH9B/HAN7D5XGDEBOZSXeV5XCZuJsDcBwDuFaHAveD5NUHgNKDkBOV5FYHMBiHQFYH9B/HAN7V5FGDMBYHEXeV5XCVoJwDcXOZSX7D1veV5JwHgvsDkFCDWFYDoXGDcJUZ1B/Z1NOZMB/DEBOZSJGH5FYDoFUDcBwDQX7HIBeD5JwHgvsDkFCH5XCVoX7D9BsH9B/Z1NOV5JeDMBYZSXeV5FaDoXGDcXOZSX7Z1N7V5JwHgrYDkBODWFYDoJsD9BiZSB/DSrYD5NUDMzGHEFiV5FaDoXGDcXOZSFGD1BeD5JwHuzGVIFCDWF/DoFGDcBqH9B/D1zGV5FUDErKHEFiDuJeDoBOHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VEF7DcNmZkFGHIBeHuX7HgBeDkB/DWFqHIJeD9NmH9FGHAN7VWJeHgvOV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgvsHArsHEXCHINUHQXsDQB/D1vOV5BODMBOV9FiV5FYHMJwHQNwVINUD1rKD5JwDMveDkFeV5FqHINUDcXGH9FUD1veHQJsDMBOVcFiV5FYHMF7DcNmZ1FGHIBeHuFUDMvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMBYV9BUHEF/HMFGHQBiZ1X7D1vsZMXGDMvCHEFKV5B7ZuBqHQJKZSBiHArYHuBODMzGZSrCV5X/VEFGHQNwZSBOHArYHuJwHgBYHEFKV5FqHIFUDcXGDQB/HAveHQFaHgvOZSrCH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHErsHEXCHMBqDcXGDuBqHABYHuBOHgrwZSrCV5FYHIX7HQJmZkFGHIBeHQJsHgNOHAFKV5FqHIBOHQNwH9FUD1veHuF7DMBYZSrCV5FYHIJeHQXGZ1X7HArYHuJwHgveDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMzGV9BUHEF/HIraHQBsZ1BODSrYD5JwHgNOHEFKV5FqHMX7HQXsZ9F7D1BeV5FaDMNOZSJ3V5FYHMFGHQNwVINUHIBeHQX7DMvCDkBsV5FqDoJsHQJKDuBqD1veHurqDMBOVcFiH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHArsHEB3ZuBqHQFYH9FUDSvCVWJeDMvOZSrCV5FYHIJeHQXOZSBqDSBeHQF7HgrKDkFeV5B7DoJeHQXOZ9F7HIrwHuF7DMrYV9FiV5FYHIX7DcNmZ1BiD1NaZMB/HgNKHAFKH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9XOZ1F7HABYZMB/DEBeHENiV5FaHIFGHQJeZ9JeZ1rwHQFaHuzGVIBOV5X7DoF7D9XOZSB/HABYV5X7DMrYHErCDWXCVoXGD9XsDQJsHABYV5BqDMrwDkBsV5F/DoraD9BiZ1FGZ1rYD5NUDEBeZSXeH5FGDoB/D9NmZ9XGDSzGV5JwHuBYDkFCDuX7VEF7D9XOZSB/Z1BeD5FaDEvsHEFKV5FaDoXGDcJeZSFGHANOD5BqHuzGVcrsH5XCVoBqDcBqZ1FaD1rwV5FaHgvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9JmZ1F7Z1BeD5JeDEvsHENiV5FaZuFaDcBwDQFGHANOV5FUHuzGVcrsDWXCVoFGD9XOH9B/HArYD5XGDEvsVkXeDWFqDoJeHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoX7HQNmZ1BiHAvCZMB/HgveHArsDWFGDoBqHQBiH9BiHAveD5NUHgNKDkBOV5FYHMBiD9BiZSBqHABYD5BqHgveZSJ3DuFYVoJsHQJKH9BiZ1N7HuFGDMBYVcFeDWXCDoJsDcBwH9B/Z1rYHQJwHgBeHEXeDuFYVoB/D9JKH9X7HArYD5NUHgrKVcrsDWJeVoraDcBwZ1FGD1rKV5FaDEBOHEFiDuFaDoraDcBwDQJsZ1rwHuFaHuNOZSrCH5FqDoXGHQJmZ1BiDSvOV5FUHgveHEBOV5JeZura";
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['embutida_init']) 
      {
          if (!isset($_SESSION['usr_centrocostos'])) 
          {
              $this->nm_falta_var .= "usr_centrocostos; ";
          }
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
          }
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
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_documentos_electronicos_no_enviados_service']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_documentos_electronicos_no_enviados_service_apl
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

      $this->Ini = new blank_documentos_electronicos_no_enviados_service_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_documentos_electronicos_no_enviados_service']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_documentos_electronicos_no_enviados_service'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_documentos_electronicos_no_enviados_service']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_documentos_electronicos_no_enviados_service']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_documentos_electronicos_no_enviados_service') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_documentos_electronicos_no_enviados_service']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_documentos_electronicos_no_enviados_service")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_documentos_electronicos_no_enviados_service']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_documentos_electronicos_no_enviados_service']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_documentos_electronicos_no_enviados_service']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      if (!function_exists("SC_Mail_Image"))
      {
          include_once("blank_documentos_electronicos_no_enviados_service_sc_mail_image.php");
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
      include_once($this->Ini->path_aplicacao . "blank_documentos_electronicos_no_enviados_service_erro.class.php"); 
      $this->Erro      = new blank_documentos_electronicos_no_enviados_service_erro();
      $this->Erro->Ini = $this->Ini;
      $old_dir = getcwd();
      chdir($this->Ini->path_third . "/tcpdf/");
      include_once("tcpdf.php");
      chdir($old_dir);
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  $dataRequest = json_decode(file_get_contents("php://input"), true);

$type = !empty($dataRequest['type']) ? $dataRequest['type'] : "";


switch ($type) {

	case 'REENVIAR_DOCUMENTO':
		echo $this->reenviar_documento_electronico($dataRequest);
		break;

	case 'REENVIAR_TODOS':
		echo $this->reenviar_all_document_electronic($dataRequest);
		break;

	default:

		$busqueda_text = isset($_POST["search"]["value"]) ? strtoupper($_POST["search"]["value"]) : "";

		$SELECCION =  isset($_POST['seleccion']) ? $_POST['seleccion'] : '';
		$fecha_EI =  isset($_POST['fechaEI']) ? $_POST['fechaEI'] : '';
		$fecha_inicial = isset($_POST['fechaInicio']) ? $_POST['fechaInicio'] : '';
		$fecha_final = isset($_POST['fechaFinal']) ? $_POST['fechaFinal'] : '';

		$id_tipo = isset($_POST['value_tipo']) ? $_POST['value_tipo'] : 0;

		$sql_filter_tipo = "";
		if($id_tipo <> 0){

			$datip  = ($id_tipo == 1) ? 'FACTURA' : '';
			$datip  = ($id_tipo == 2) ? 'NOTA_CREDITO' : $datip;
			$datip  = ($id_tipo == 3) ? 'NOTA_DEBITO' : $datip;
			$datip  = ($id_tipo == 5) ? 'DOCUMENTO_SOPORTE' : $datip;
			$datip  = ($id_tipo == 6) ? 'NOTA_DOCUMENTO_SOPORTE' : $datip;

			$sql_filter_tipo = " WHERE d.tipo = '$datip' ";	
		}



		$sql_fechas = "";

		if($SELECCION === 'entre'){
			$sql_fechas = " BETWEEN '$fecha_inicial 00:00:00' AND '$fecha_final 23:59:59'";
		} else if($SELECCION === 'exactamente_igual') {
			$fecha1 = $fecha_EI;
			$fecha2 = $fecha1;
			$sql_fechas = " BETWEEN '$fecha1 00:00:00' AND '$fecha2 23:59:59'";
		}



		$columns_src = [];
		$index_start = isset($_POST["start"]) ? $_POST["start"] : 0;
		$num_rows = isset($_POST["length"]) ? $_POST["length"] : 0;

		$limit = ($num_rows != -1) ? "LIMIT $index_start,$num_rows" : "";




		$indexes_col = [
			"nombre" => "a.nombre"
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
			$str_search = "AND (".implode(" OR ",$columns_src).")";
		}else{
			$str_search = "";
		}

		$query = "
				SELECT 
					d.fecha,
					d.tipo,
					d.documento,
					d.tercero,
					d.doc_id,
					d.tercero_id
				FROM (
					SELECT 
						fc.fecha_fact AS fecha,
						fc.doc_factura AS documento,
						(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = fc.cliente) AS tercero,
						fc.id_t AS doc_id,
						'FACTURA' AS tipo,
						fc.cliente as tercero_id
					FROM 
						factura_caja fc
						LEFT JOIN factura_dian fd ON fd.fta = fc.id_t AND fd.tipo IN (1, 14)
					WHERE 
						fc.tipo_res = 1 AND 
						fc.fecha_fact $sql_fechas AND 
						fd.factura IS NULL
					UNION
					SELECT 
						toc.fechacausacion AS fecha, 
						toc.serial AS documento,
						(SELECT CONCAT(p.identificacion, ' - ', p.razon_social) FROM proveedores p WHERE p.idproveedores = toc.proveedorid) AS tercero,
						toc.id AS doc_id,
						'DOCUMENTO_SOPORTE' AS tipo,
						toc.proveedorid as tercero_id
					FROM 
						_tmp_orden_compra toc 
						LEFT JOIN factura_dian fd ON fd.fta = toc.id AND fd.tipo = 5
					WHERE 
						toc.band_doc_soporte = 1 AND
						toc.state = 1 AND
						toc.fechacausacion $sql_fechas AND 
						fd.factura IS NULL
					UNION
						SELECT 
							dv.fecha AS fecha,
							fc.doc_factura AS documento, 
							(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = dv.cliente) AS tercero,
							dv.id_t AS doc_id,
							'NOTA_CREDITO' AS tipo,
							dv.cliente  AS tercero_id
						FROM 
							devolucion_venta dv 
							JOIN factura_caja fc ON fc.id_t = dv.factura AND fc.tipo_res = 1
						WHERE 
							NOT EXISTS (SELECT * FROM factura_dian fd WHERE fd.tipo = 2 AND fd.fta = dv.id_t) AND 
							dv.estado = 2 AND 
							dv.fecha $sql_fechas
				) AS d
				$sql_filter_tipo
				ORDER BY d.fecha DESC
				$limit
			";
		 
      $nm_select = $query; 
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

		 
      $nm_select = "
				SELECT 
					COUNT(*)
				FROM (
					SELECT 
						fc.fecha_fact AS fecha,
						fc.doc_factura AS documento,
						(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = fc.cliente) AS tercero,
						fc.id_t AS doc_id,
						'FACTURA' AS tipo,
						fc.cliente as tercero_id
					FROM 
						factura_caja fc
						LEFT JOIN factura_dian fd ON fd.fta = fc.id_t
					WHERE 
						fc.tipo_res = 1 AND 
						fc.fecha_fact $sql_fechas AND 
						fd.factura IS NULL
					UNION
					SELECT 
						toc.fechacausacion AS fecha, 
						toc.serial AS documento,
						(SELECT CONCAT(p.identificacion, ' - ', p.razon_social) FROM proveedores p WHERE p.idproveedores = toc.proveedorid) AS tercero,
						toc.id AS doc_id,
						'DOCUMENTO_SOPORTE' AS tipo,
						toc.proveedorid as tercero_id
					FROM 
						_tmp_orden_compra toc 
						LEFT JOIN factura_dian fd ON fd.fta = toc.id
					WHERE 
						toc.band_doc_soporte = 1 AND
						toc.state = 1 AND
						toc.fechacausacion $sql_fechas AND 
						fd.factura IS NULL
					UNION
					SELECT 
						dv.fecha AS fecha,
						fc.doc_factura AS documento, 
						(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = dv.cliente) AS tercero,
						dv.id_t AS doc_id,
						'NOTA_CREDITO' AS tipo,
						dv.cliente  AS tercero_id
					FROM 
						devolucion_venta dv 
						JOIN factura_caja fc ON fc.id_t = dv.factura AND fc.tipo_res = 1
					WHERE 
						NOT EXISTS (SELECT * FROM factura_dian fd WHERE fd.tipo = 2 AND fd.fta = dv.id_t) AND 
						dv.estado = 2 AND 
						dv.fecha $sql_fechas
				) AS d
				$sql_filter_tipo
			"; 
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

		$array_format = [];

		if (!empty($this->ds_data )) {

			foreach($this->ds_data  as $data){
				$array_format[] = [
					"fecha"				=> $data[0],
					"tipo_documento" 	=> $data[1], 
					"documento"			=> $data[2],
					"cliente"			=> $data[3],
					"factura_id"		=> $data[4],
					"tercero_id"		=> $data[5],
				];
			}

		}

		$JSON = [
			"draw"            => isset ( $_POST['draw'] ) ? intval( $_POST['draw'] ) : 0,
			"recordsTotal"    => intval( $recordsTotal ),
			"recordsFiltered" => intval( $recordsTotal ),
			"data"            => $array_format,
			"sql"			  => $query,
		];

		echo json_encode($JSON, JSON_UNESCAPED_UNICODE);
		break;
}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off'; 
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
function get_observacion_general()
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
 
      $nm_select = "
	SELECT 
		IF(cc.piepdf = 1, cc.pie_facturapdf, (SELECT e.pie_facturapdf FROM empresa e WHERE e.codigoempresa = cc.idmatriz)) 
	FROM 
		centrocostos as cc 
	WHERE 
		codigoempresa = '".$this->sc_temp_usr_centrocostos."'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_obs_general = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_obs_general[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_obs_general = false;
          $ds_obs_general_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($ds_obs_general ) ? $ds_obs_general[0][0] : '';
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function nc_otros_operadores($iddev)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
$emp = $this->sc_temp_usr_empresa;
$nit = $this->sc_temp_nit_emp;
$user = $this->sc_temp_usr_login;

$options = array('exceptions' => true, 'trace' => true);

 
      $nm_select = "Select tokenEmp,tokenPass,prefijo,ambiente,save,emproser from config_facturacion where 1 order by id 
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

$tokk 		= (!empty($datfel )) ? $datfel[0][0] : '';
$tokkpa 	= (!empty($datfel )) ? $datfel[0][1] : '';
$manpreff 	= (!empty($datfel )) ? $datfel[0][2] : '';
$ambiente	= (!empty($datfel )) ? $datfel[0][3] : '';
$FEsave 	= (!empty($datfel )) ? $datfel[0][4] : 0;

$ambiente2	= (!empty($datfel )) ? $datfel[0][3] : '';
$empser		= (!empty($datfel )) ? $datfel[0][5] : 1;
$env_dian   = ($ambiente2 == "PRODUCCION") ? true : false;

$TokenEnterprise = $tokk;
$TokenAutorizacion = $tokkpa;
$WSDL = $ambiente;

$documento = "";
$paramss = array('tokenEmpresa' =>  $TokenEnterprise,'tokenPassword' =>$TokenAutorizacion,'documento' => $documento);

$ordcc = " order by idcentrocosto desc limit 1";

 
      $nm_select = "Select 
d.cliente,
d.centro_costo,
d.subcentro,
(d.fecha),
d.iva,
d.retefuente,
d.reteiva,
d.reteica,
d.impo_consumo,
d.impo_consumo2,
d.tipocuenta,
(Select telempresa from centrocostos where codigoempresa=d.centro_costo),
(select total_concepto from tipo_cuenta where id_t=d.tipocuenta),
date(f.fecha_fact),
(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
(select tipocufe from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
(select id_factp from factura_parametros where idcentrocosto in (0,d.centro_costo) AND movimiento=3 $ordcc),
d.observacion,
d.valor,
(select hash from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
d.tipo_devolucion_venta,
d.descuento_pronto,
d.documento_factura,
d.otros_dscto_excento,
f.fecha_vence,
d.id_sucursal
from devolucion_venta d join factura_caja f on (d.factura=f.id_t) where d.id_t=$iddev"; 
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
	
	$mensajj = '';
	$cliente_id = $data[0];
	$cc = $data[1];
	$sub_cc = $data[2];
	$fecha_doc = $data[3];
	$tot_iva = $data[4];
	$tot_retef = $data[5];
	$tot_reteiv = $data[6];
	$tot_reteic = $data[7];
	$tot_ipo = $data[8];
	$tot_ipo2 = $data[9];
	$cliente_cuenta = $data[10];
	$cc_tel = $data[11];
	$observ = $data[18];
	$tot = $data[19];
	$idfel = $data[20];
	$tipodev = $data[21];
	$dd_pp = $data[22];
	$doc_fta = $data[23];
	$fecha_ven = $data[25];
	$ica_sucur = $data[26];

	
	$objrsl = $this->get_resolucion_x_id($data[17]);
	$rangoo = $objrsl["conse_inicial"];
	$pfijo  = $objrsl["prefijo"];
	$numres = strval($objrsl["numero"]);
	
	$v_cufe_x = $this->estado_documento_x($data[15]);
	if($v_cufe_x > 0){
		return ($v_cufe_x == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
	}

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),coalesce(zona_postal,''),
	length(identificacion),coalesce(tributos,'ZY') FROM clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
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
	if($clival[0][0] == ''){
		$mensajj .= 'Verifique En El Cliente El Campo Obligacion '.PHP_EOL;
	}
	if($clival[0][1] == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
		$mensajj .= 'Verifique En El Cliente El Correo o Email, Son Requeridos '.PHP_EOL;
	}
	if($clival[0][2] == ''){
		$mensajj .= 'Verifique En El Cliente Direccion es Requerido '.PHP_EOL;
	}
	if($clival[0][4] < 5 or $clival[0][4] > 12){
		$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido '.PHP_EOL;
	}
	if($clival[0][5] == ''){
		$mensajj .= 'Verifique En El Cliente El Campo Tributo '.PHP_EOL;
	}

	if($mensajj == ''){
		
		 
      $nm_select = "SELECT ACF(".$data[17].")"; 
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
		$cod = $ds_aux[0][0];
		$conse = str_replace($pfijo,'',$cod);
		
			
			$ENC = [];
			$ENC["env"] = $ambiente2;
			$ENC["number"] 	  = strval($conse);
			$ENC["issue_date"]= date("d/m/Y", strtotime($fecha_doc)).' '.date("H:i:s");
			$ENC["payment_date"]= date("d/m/Y H:i:s", strtotime($fecha_ven));
			$ENC["dataico_account_id"] = $tokk;
			if(!strpos($idfel,'-')){
				$ENC["invoice_cufe"]   = $data[15];
				$ENC["invoice_number"] = $data[14];
				$ENC["invoice_issue_date"] = date("d/m/Y", strtotime($data[13]));
			}else{
				$ENC["invoice_id"] = $idfel;	
			}
						
			$ENC["reason"]    = ($tipodev != 4) ? "DEVOLUCION" : "ANULACION";
			$ENC["numbering"] = ["prefix" => $pfijo,"flexible" => true];

			  if($numres != '0'){
				  $ENC["numbering"]["resolution_number"] = $numres;
			  }
			
			if(!strpos($idfel,'-')){
				
				 
      $nm_select = "select TRIM(identificacion),
				SUBSTRING(razon_social,1,100),
				(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
				(SELECT substring(m.cod_dane_mun,3) FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				(select coalesce(TRIM(email),'') from sec_users where login='$user'),
				(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN 'GRAN_CONTRIBUYENTE'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN 'AUTORRETENEDOR'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN 'AGENTE_RETENCION_IVA'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN 'SIMPLE'
					ELSE 'ORDINARIO'
				END
				FROM clientes WHERE id_cliente=$cliente_id"; 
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
					$emailopc = $datacli[9];

					$tlf = (filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';
					$customer = [
						"email" 					=> $datacli[5], 
						"party_type" 				=> ($datacli[6] == '31') ? "PERSONA_JURIDICA" : "PERSONA_NATURAL", 
						"party_identification_type" => $datacli[10], 
						"party_identification"		=> $datacli[0], 
						"tax_level_code"			=> ($datacli[8] == '48') ? "COMUN" : "SIMPLIFICADO",
						"regimen" 					=> $datacli[11], 
						"department" 				=> $datacli[2],
						"city" 						=> $datacli[3],
						"address_line"				=> $datacli[4],
						"country_code" 				=> "CO",
						"company_name" 				=> ($datacli[6] == '31') ? $datacli[1] : ".",
						"first_name" 				=> ($datacli[6] != '31') ? $datacli[1] : ".",
						"family_name" 				=> ($datacli[6] != '31') ? "." : "."
					];
					if($tlf != ''){$customer["phone"] = $tlf;}
					$ENC["customer"] = $customer;
				}
			}
			
			 
      $nm_select = "Select d.pre_real,d.iva_valor,d.impo_valor,d.impo_valor2,d.dscto_apli,d.cant,d.gratis,d.ivaobs,
			d.incobs,d.otrobs,d.pre_real,d.articulo,d.basepor,d.utiva,d.grupo_art,d.refe,d.nombre,
			(select g.excluido from grupo as g where g.idgrupo=a.grupo),
			(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo),((d.pre_real/cant)+d.dscto_apli),a.codigo_bar,
			coalesce((select fd.iva from factura_detalle_caja fd where fd.id=d.id_art_det_factura),0)
			from devolucion_venta_detalle d left join articulo a on(d.articulo=a.idarticulo) where d.id_devolucion=$iddev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $detalles = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
			$lista_articulos = $detalles ;

			$num_reg = count($lista_articulos);
			
			$itemsg = [];
			$ivagrts= 0;
			$Mgrts 	= 0;
			foreach($lista_articulos as $arti){

				$art_tot 	= $arti[0];
				$art_iva    = $arti[1];
				$valimpp1 	= $arti[2];
				$valimpp2 	= $arti[3];
				$art_desc 	= $arti[4];
				$art_cant 	= $arti[5];
				$grts 		= $arti[6];
				$ivaob 		= $arti[7];
				$incob 		= $arti[8];
				$otrob 		= $arti[9];
				$prefin		= $arti[10];
				$art_id 	= $arti[11];
				$p_base		= $arti[12];
				$iva_art 	= $arti[13];
				$grupo_arti	= $arti[14];
				$art_ref 	= $arti[15];
				$nom_arti   = $arti[16];
				$exluid		= $arti[17];
				$vlrvent 	= $arti[19];
				$iva_desc 	= ($iva_art/100)+1;
				$bols       = $arti[18];
				$vlr_venta  = round(($vlrvent/($p_base)),3);

				if($grts != 0){
					$bass = round($ivaob/($iva_art/100),2);
				}else{
					$bass = round((($vlrvent*$art_cant)-($art_desc*$art_cant))/$p_base,2);
				}
				$imp_cons = $this->impuesto_otro_articulo($art_id);

				$bass1 	 = ((float)$imp_cons["porcc"] > 0) ? $bass : '0.00';
				$bass2 	 = ((float)$imp_cons["porcc2"] > 0) ? $bass : '0.00';
				$porimp1 = ((float)$imp_cons["porcc"] > 0) ? (float)$imp_cons["porcc"]  : '0.00';
				$porimp2 = ((float)$imp_cons["porcc2"] > 0) ? (float)$imp_cons["porcc2"] : '0.00';
				$codimp  = ($bols == 1) ? "IMP_BOLSA_PLASTICA" : "IMP_CONSUMO_NACIONAL";
				$basmed1 = ($bass1 == '0.00') ? ($valimpp1/$art_cant) : 0;
				$basmed2 = ($bass2 == '0.00') ? ($valimpp2/$art_cant) : 0;
				
				if($grts == 3){
					$ivagrts += ($incob + $otrob + $ivaob);
					$Mgrts=1;
				}
				
				$dporx = 0;
				$impust = [];
				$retenciones2 = [];
				
				$itemss = [
					"sku" => $art_ref,
					"quantity" => (float)$art_cant,
					"description" => $nom_arti,
					"price" => ($grts > 0 or $bols == 1) ? 0 : $vlr_venta
				];
				
				if($exluid == 0){
				
					if($bols == 0){
						$prx = (int)$iva_art;
						$full= ["tax_category" => "IVA", "tax_rate" => $prx]; 
						array_push($impust, $full); 
					}
					
					if($valimpp1 > 0 ){
						if($bols == 1){
							$full= ["tax_category" => "IMP_BOLSA_PLASTICA", "tax_amount" => (int)$valimpp1]; 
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
						$full= ["tax_category" => "ZZ", "tax_description"=>"OTROS IMP", "tax_amount" => (int)$valimpp2];
						array_push($impust, $full); 
					}
					
					$itemss["taxes"] = $impust;

					if($tot_retef > 0){
						if($data[12] == 2){
							
							$badd = " ((cant*precio_venta)-(cant*dsctosiniva)) ";
							 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje 
							FROM (SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
									SUM((SELECT SUM($badd) FROM devolucion_venta_detalle where id_devolucion=$iddev AND 
									grupo_art=gr.idgrupo)) as BT
								FROM grupo gr JOIN tipo_retenciones t 
								ON (t.id=gr.retegrupo_vta) 
								WHERE gr.idgrupo IN 
								(select grupo_art from devolucion_venta_detalle where id_devolucion=$iddev group by grupo_art) 
								GROUP BY gr.retegrupo_vta) r 
							WHERE r.BT>r.base and FIND_IN_SET($grupo_arti,r.grp) "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dgru2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dgru2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dgru2 = false;
          $dgru2_erro = $this->Db->ErrorMsg();
      } 
;
							
							if(!empty($dgru2[0][2])){
	
								$prx = (!empty($dgru2 )) ? round($dgru2[0][2], 2) : 0.00;
								$full= ["tax_category" => "RET_FUENTE","tax_rate" => $prx];                 
								array_push($retenciones2, $full); 
								$itemss["retentions"] = $retenciones2;
							}
						}
					}
				}	

				if($art_desc > 0){
					$dtott = (($art_desc*$art_cant)/$p_base);
					$dporx = round(($dtott/($vlr_venta*$art_cant))*100,6);	
					$itemss["discount_rate"] =  $dporx; 
				}
				
				if($grts > 0){
					$itemss["original_price"] = $vlr_venta;
				}

				if($bols == 1){
				  	$itemss["original_price"] = $basmed1;
				}
				array_push($itemsg, $itemss);			
			}
			$ENC["items"] = $itemsg;
			
			$retenciones = [];
			if($tot_retef > 0){
				if($data[12] != 2){
					 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente 
					from tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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

					$prx = (!empty($dsret )) ? round($dsret[0][0], 2) : 0.00;
					$full= ["tax_category" => "RET_FUENTE","tax_rate" => $prx];                 

					array_push($retenciones, $full); 
				}
			}

			if($tot_reteiv > 0){

				 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from 
				tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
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

				$prx = (!empty($dsret1 )) ? round($dsret1[0][0], 2) : 0.00;
				$full= ["tax_category" => "RET_IVA","tax_rate" => $prx];                 
				array_push($retenciones, $full); 
			}	

			if($tot_reteic > 0){
				 
      $nm_select = "SELECT 
				if($ica_sucur > 0, (SELECT ciudad FROM clientes_sucursales WHERE idt = $ica_sucur limit 1), municipio)
				FROM clientes WHERE id_cliente=$cliente_id"; 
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
      $dsret2 = array();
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
                        $dsret2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret2 = false;
          $dsret2_erro = $this->Db->ErrorMsg();
      } 
;
				if(empty($dsret2 )){
					 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
					tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret2 = false;
          $dsret2_erro = $this->Db->ErrorMsg();
      } 
;	
				}

				

				$prx = (!empty($dsret2 )) ? round($dsret2[0][0], 2) : 0.00;
				$full= ["tax_category" => "RET_ICA","tax_rate" => $prx];                 
				array_push($retenciones, $full); 
			}
			
			$dsto_fta = [];
			if($Mgrts == 1){
				array_push($dsto_fta,	[
					"base_amount" => (float)$ivagrts,
					"reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"discount" => true
				]);
			}
			
			if($dd_pp > 0){
				array_push($dsto_fta,	[
					"base_amount" => (float)$dd_pp,
					"reason" => "DESCUENTO PRONTO PAGO",
					"discount" => true
				]);
			}
			
			$otrdsto2 = $data[24];
			if($Mgrts == 0 and $data[24] > 0){
				array_push($dsto_fta,	[
					"base_amount" => (float)$otrdsto2,
					"reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"discount" => true
				]);	
           }
					
			
			$ENC["charges"] = $dsto_fta;
			
			if(($tot_retef > 0) or ($tot_reteiv > 0) or ($tot_reteic > 0)){
				$ENC["retentions"] = $retenciones;
			}
			
			
			if($observ != ''){
				$notsz = [];
				$notsz = explode("\n",trim($observ)." \n.");
				$notsz = array_values(array_diff($notsz, array("",null," ","\n","\r"))); 
				$ENC["notes"] = $notsz;
			} 
			
			$EACT = ['send_dian' => $env_dian, 'send_email'  =>  true];
			$url2 = "https://api.dataico.com/direct/dataico_api/v2/credit_notes";

			$ch   = curl_init($url2);
			$data = array(
			  'actions'  => $EACT,
			  'credit_note'  => $ENC
			);
			
			$payload = json_encode($data);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json','auth-token:'.$tokkpa));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$resultadoss = json_decode(curl_exec($ch),true);
			$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);
			
			$mensajj = '';
			$coddian = $codcurl;
			if($coddian == 200 or $coddian == 201){
				
				$rpstdian = ($resultadoss["dian_status"] != "DIAN_ACEPTADO" and $ambiente2 == "PRODUCCION") ? 1 : 2;
				$cufee= $resultadoss["cufe"];  
				$qrr  = $resultadoss["qrcode"]; 
				$hashh= $resultadoss["uuid"]; 
				$rsp2 = ($rpstdian == 1) ? str_replace("'","",json_encode($resultadoss)) : '';
				$xmll = json_encode($ENC,JSON_UNESCAPED_UNICODE);

				
     $nm_select = "INSERT INTO factura_dian(tipo,factura,cod_dian,datos,cufe_cude,hash,qr,tipocufe,estado,pos,fta,client)  				VALUES(2,'$cod','$coddian','$xmll','$cufee','$hashh','$qrr','$rsp2',$rpstdian,'$doc_fta',$iddev,$cliente_id)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
			}else{
				$msgg='';
				if(!empty($resultadoss)){
					if(is_array($resultadoss['errors'])){
						foreach( $resultadoss['errors'] as $value){ $msgg .= $value["error"].PHP_EOL;}
					}else{
						$msgg = (!empty($resultadoss['errors'])) ? $resultadoss['errors'] : $resultadoss;
					}
				}
				
				$xmll = json_encode($ENC,JSON_UNESCAPED_UNICODE);
				$xmll2 = str_replace("'","",json_encode($resultadoss));
				$msgg = str_replace("'","",$msgg);
				
				
     $nm_select = "INSERT INTO factura_dian(tipo,factura,cod_dian,datos,tipocufe,mensaje,estado,pos,fta,client)  				VALUES (2,'$cod','$coddian','$xmll','$xmll2','$msgg',1,'$doc_fta',$iddev,$cliente_id)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

				$mensajj = $msgg;
				return '';
			}
	}else{
		return $mensajj;
	}
}else{
	return  '';
}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function reenviar_all_document_electronic($datos)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
$SELECCION =  isset($datos['seleccion']) ? $datos['seleccion'] : '';
$fecha_EI =  isset($datos['fechaEI']) ? $datos['fechaEI'] : '';
$fecha_inicial = isset($datos['fechaInicio']) ? $datos['fechaInicio'] : '';
$fecha_final = isset($datos['fechaFinal']) ? $datos['fechaFinal'] : '';

$id_tipo = isset($datos['value_tipo']) ? $datos['value_tipo'] : 0;

$sql_filter_tipo = "";
if($id_tipo <> 0){

	$datip  = ($id_tipo == 1) ? 'FACTURA' : '';
	$datip  = ($id_tipo == 2) ? 'NOTA_CREDITO' : $datip;
	$datip  = ($id_tipo == 3) ? 'NOTA_DEBITO' : $datip;
	$datip  = ($id_tipo == 5) ? 'DOCUMENTO_SOPORTE' : $datip;
	$datip  = ($id_tipo == 6) ? 'NOTA_DOCUMENTO_SOPORTE' : $datip;

	$sql_filter_tipo = " WHERE d.tipo = '$datip' ";	
}



$sql_fechas = "";

if($SELECCION === 'entre'){
	$sql_fechas = " BETWEEN '$fecha_inicial 00:00:00' AND '$fecha_final 23:59:59'";
} else if($SELECCION === 'exactamente_igual') {
	$fecha1 = $fecha_EI;
	$fecha2 = $fecha1;
	$sql_fechas = " BETWEEN '$fecha1 00:00:00' AND '$fecha2 23:59:59'";
}

$query = "
	SELECT 
		d.fecha,
		d.tipo,
		d.documento,
		d.tercero,
		d.doc_id,
		d.tercero_id,
		d.factura_parametros_id
	FROM (
		SELECT 
			fc.fecha_fact AS fecha,
			fc.doc_factura AS documento,
			(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = fc.cliente) AS tercero,
			fc.id_t AS doc_id,
			'FACTURA' AS tipo,
			fc.cliente as tercero_id,
			JSON_EXTRACT(fc.datos_adicionales, '$.factura_parametros_id') AS factura_parametros_id
		FROM 
			factura_caja fc
			LEFT JOIN factura_dian fd ON fd.fta = fc.id_t AND fd.tipo IN (1, 14)
		WHERE 
			fc.tipo_res = 1 AND 
			fc.fecha_fact $sql_fechas AND 
			fd.factura IS NULL
		UNION
		SELECT 
			toc.fechacausacion AS fecha, 
			toc.serial AS documento,
			(SELECT CONCAT(p.identificacion, ' - ', p.razon_social) FROM proveedores p WHERE p.idproveedores = toc.proveedorid) AS tercero,
			toc.id AS doc_id,
			'DOCUMENTO_SOPORTE' AS tipo,
			toc.proveedorid as tercero_id,
			'' AS factura_parametros_id
		FROM 
			_tmp_orden_compra toc 
			LEFT JOIN factura_dian fd ON fd.fta = toc.id AND fd.tipo = 5
		WHERE 
			toc.band_doc_soporte = 1 AND
			toc.state = 1 AND
			toc.fechacausacion $sql_fechas AND 
			fd.factura IS NULL
		UNION
			SELECT 
				dv.fecha AS fecha,
				fc.doc_factura AS documento, 
				(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = dv.cliente) AS tercero,
				dv.id_t AS doc_id,
				'NOTA_CREDITO' AS tipo,
				dv.cliente  AS tercero_id,
				'' AS factura_parametros_id
			FROM 
				devolucion_venta dv 
				JOIN factura_caja fc ON fc.id_t = dv.factura AND fc.tipo_res = 1
			WHERE 
				NOT EXISTS (SELECT * FROM factura_dian fd WHERE fd.tipo = 2 AND fd.fta = dv.id_t) AND 
				dv.estado = 2 AND 
				dv.fecha $sql_fechas
	) AS d
	$sql_filter_tipo
	ORDER BY d.fecha DESC
";

 
      $nm_select = $query; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_data = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_data[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_data = false;
          $ds_data_erro = $this->Db->ErrorMsg();
      } 
;

$array_data = [];
$responses_success = [];
$responses_fails = [];


if(!empty($ds_data )) {

	$fecha = "";
	$tipo = "";
	$documento = "";
	$tercero = "";
	$doc_id = "";
	$tercero_id = "";
	$resolucion_id = "";

	foreach($ds_data  as $data) {


		$array_data[] = [

			'fecha'		 	=> $data[0],
			'tipo'  	 	=> $data[1],
			'documento'  	=> $data[2],
			'tercero'  	 	=> $data[3],
			'doc_id'  	 	=> $data[4],
			'tercero_id' 	=> $data[5],
			'resolucion_id' => $data[6],

		];

		$fecha = $data[0];
		$tipo = $data[1];
		$documento = $data[2];
		$tercero = $data[3];
		$doc_id = $data[4];
		$tercero_id = $data[5];
		$resolucion_id = $data[6];



		switch ($tipo) {
			case "FACTURA":
				$observacion_general = $this->get_observacion_general();

				$respuesta = $this->factura_electonica($doc_id, $resolucion_id, '', $observacion_general);
				break;
			default:
				continue;




		}


		if ($respuesta != "") {

			$responses_fails[] = [
				'documento_id' => $doc_id,
				'error' => "Ha ocurrido un error al reenviar la factura ID: {$doc_id}. Respuesta: {$respuesta}",
				'data_error_detail' => [

					'resolucion' => $resolucion_id,
					'documento_id' => $doc_id,
					'tercero_id' => $tercero_id,
					'tipo_documento' => $tipo,
					'ischeck' => 0,
					'ischeck2' => false,

				]
			];

		} else {

			$responses_success[] = [
				'documento_id' => $doc_id,
				'status' => 'enviado',
				'data_success_detail' => [
					'resolucion' => $resolucion_id,
					'documento_id' => $doc_id,
					'tercero_id' => $tercero_id,
					'tipo_documento' => $tipo,
					'ischeck' => 0,
					'ischeck2' => false,
				]
			];
		}

	}
}

if(!empty($responses_fails)){
	return json_encode([
		'ok' => false,
		'message' => count($responses_fails) . " errores ocurrieron durante el reenvío.",
		'detalles' => $responses_fails,
		'response' => $respuesta,
		'datta' => $array_data,
	], JSON_UNESCAPED_UNICODE);
}

return json_encode([
	'ok' => true,
	'message' => 'Todos los documentos tipo FACTURA han sido reenviados exitosamente.',
	'data' => [
		'documentos_enviados' => count($responses_success),
		'detalles' => $responses_success,
		'response' => $respuesta,
		'datta' => $array_data,
	],
], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function reenviar_documento_electronico($datos)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
if (empty($datos['documento_id'])) {
	return [
		'ok' => false,
		'message' => 'La factura es requerida',
	];
}

if (empty($datos['fel_resolucion'])) {
	return [
		'ok' => false,
		'message' => 'La resolución es requerida',
	];
}

if (empty($datos['tipo_documento'])) {
	return [
		'ok' => false,
		'message' => 'El tipo de documento es requerido',
	];
}

switch ($datos['tipo_documento']) {
		case "FACTURA":
			$observacion_general = $this->get_observacion_general();
		
			$respuesta = $this->factura_electonica($datos['documento_id'], $datos['fel_resolucion'], '', $observacion_general);
		break;
		case "DOCUMENTO_SOPORTE":
			$respuesta = $this->documento_soporte_x($datos['documento_id'], $datos['tercero_id'], $datos['fel_resolucion']);
		break;
		case "NOTA_CREDITO":
			 
      $nm_select = "select emproser from config_facturacion where emproser = 3 limit 1"; 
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
			$new_api = (empty($dat_fel )) ? 0 : 1;
		
			if ($new_api ==  1) {
				
				if(!empty($datos['ischeck'])){ 
					$respuesta = $this->nota_credito_electonica($datos['documento_id'], 14);
				} else {
					 $respuesta = $this->nota_credito_electonica($datos['documento_id'], 13);
				}	
			} else {
				$respuesta = $this->nc_otros_operadores($datos['documento_id']);
			}
		
		
		break;
}


if ($respuesta != "") { 
	return json_encode([
		'ok' => false,
		'message' => "Ha ocurrido un error, vuelva a intentarlo",
		'respuesta' => $respuesta,
		'data' => [
			'fecha' => $datos['fel_fecha'],
			'resolucion' => $datos['fel_resolucion'],
			'documento_id' => $datos['documento_id'],
			'tercero_id' => $datos['tercero_id'],
			'tipo_documento' => $datos['tipo_documento'],
			'ischeck' => $datos['ischeck'],
			'ischeck2' => !empty($datos['ischeck']),
		],
	], JSON_UNESCAPED_UNICODE);
}

return json_encode([
	'ok' => true,
	'message' => 'Documento enviado exitosamente',
	'respuesta' => $respuesta,
	'data' => [
		'fecha' => $datos['fel_fecha'],
		'resolucion' => $datos['fel_resolucion'],
		'documento_id' => $datos['documento_id'],
		'tercero_id' => $datos['tercero_id'],
		'tipo_documento' => $datos['tipo_documento'],
		'ischeck' => $datos['ischeck'],
		'ischeck2' => !empty($datos['ischeck']),
	],
], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function get_datos_api() {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function obtener_observaciones($string_observaciones) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function factura_electonica ($id_factura_new,$id_resulucion, $doc_aux = '', $pie_de_pagina = '') {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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

		

		if($tipo_venta_x == 2){
			$EF["due_date"] = $fecha_ven_x;
			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 2,
				"payment_method_id" => 30,
				"payment_due_date" 	=> $fecha_ven_x, 
				"duration_measure" 	=> !empty($clival[0][0]) ? $clival[0][0] : 0, 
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
				"email"	 				=> $this->esCorreoValido($datacli[5]) ? $datacli[5] : "notienecorreo@correo.com",
				"type_document_identification_id" => $this->type_identifity($datacli[6]),
				"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
				"type_liability_id" 	=> $datacli[10],
				"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
				"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
				"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2, 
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

		

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, $EF["type_document_id"], $doc_aux); 

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function esCorreoValido($correo) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
    return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function nota_credito_electonica ($id_dev_new, $tipo_operacion_x = 13, $es_pos_electox = 0) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
			
			if($v_cufe > 0 && $tipo_operacion_x == 13){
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
					"email"	 				=> $this->esCorreoValido($datacli[5]) ? $datacli[5] : "notienecorreo@correo.com",
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		
		
		$tipoxxDoc = empty($es_pos_electox) ? 2 : 15;

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, $tipoxxDoc, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function nota_debito_electonica ($id_deb_new, $tipo_operacion_x = 16){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
		if($v_cufe > 0 && $tipo_operacion_x == 16){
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
		
		if ($tipo_operacion_x == 16) {
			$EF["billing_reference"] = [
				"number" 		=> strval($doc_factura),
				"uuid" 			=> strval($cufe),
				"issue_date" 	=> strval($fecha_fact) 
			];
		}
		
		if ($tipo_operacion_x == 17) {
			$start_date = date('Y-m-01', strtotime($fecha_fact));
			$end_date = date('Y-m-t', strtotime($fecha_fact));
			
			$EF["invoice_period"] = [
				"start_date" => $start_date,
				"end_date"	=> $end_date
			];
		}

		$EF["number"] = $consecutivo;
		$EF["type_document_id"] = 6;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;
		
		$EF["type_operation_id"] = $tipo_operacion_x;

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
					"email"	 				=> $this->esCorreoValido($datacli[5]) ? $datacli[5] : "notienecorreo@correo.com",
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		

		$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function nota_credito_directa_electonica ($id_cre_new){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
					"email"	 				=> $this->esCorreoValido($datacli[5]) ? $datacli[5] : "notienecorreo@correo.com",
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];	
			}
		}	

		

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);

		return '';
	}else{
		return 'error al generar nota credito';	
	}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function documento_soporte_x($idcausa, $provee, $id_resulucion){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
				"email"                 => $this->esCorreoValido($datacli[1]) ? $datacli[1] : "notienecorreo@correo.com",
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1,
				"country_id"            => 46,
				"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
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

		

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');

		return '';
	}else{
		return 'error al generar documento soporte';
	}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function nota_doc_soporte_x($id_nota, $prov_nota, $idresulucion){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
				"email"                 => $this->esCorreoValido($datacli[1]) ? $datacli[1] : "notienecorreo@correo.com",
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1, 
				"country_id"            => 46,
				"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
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

		

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);

		return '';
	}else{
		return 'error al generar nota de ajuste';	
	}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function replaceNewlinesWithSpaces($text)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
    $text = str_replace("\t", "", $text);
    $text = str_replace("\n", "", $text);
    $text = str_replace("\r\n", "", $text);
    $text = str_replace("\r", "", $text);

    return $text;

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function enviar_documento($datax, $factura_x, $new_id, $cliente_idx, $tipox, $doc_aux = ''){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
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
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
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
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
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
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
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
		
		$datos = $this->replaceNewlinesWithSpaces($datos);
		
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
			
			$q_arr_payload = ["factura_dian_id" => $factura_dian_id, "nit_emp" => $this->sc_temp_nit_emp];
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function reenviar_documento($id_doc){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
						"email"	 				=> $this->esCorreoValido($datacli[5]) ? $datacli[5] : "notienecorreo@correo.com",
						"type_document_identification_id" => $this->type_identifity($datacli[6]),
						"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
						"type_liability_id" 	=> $datacli[10],
						"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
						"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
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
						"email"                 => $this->esCorreoValido($datacli[1]) ? $datacli[1] : "notienecorreo@correo.com",
						"type_document_identification_id" => $this->type_identifity('31'),
						"type_organization_id"  => 1,
						"country_id"            => 46,
						"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function crear_resolucion($tipo_doc_x, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	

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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function update_resolucion($id_api, $tipo_docx, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function sincronizar_resolucion(){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function sincronizar_resolucion_dian(){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function estado_documento($cufe, $tipo_aux){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function estado_documento_x($cufex){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function documento_download($cufe, $tipo_aux){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function obtener_factura_adjuntos($factura_id) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function comprimir_adjuntos($factura_documento_id) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function usar_pdf_proveedor($documento_id, $documento_tipo) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function generar_pdf_base64($documento_id, $documento_tipo, $respuesta) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$x_document_base64 = '';

	$usa_pdf_proveedor = $this->usar_pdf_proveedor($documento_id, $documento_tipo);

	if ($usa_pdf_proveedor == 0) {
		return $x_document_base64;
	}

	if (!empty($documento_id) && !empty($documento_tipo)) {
		$ruta_pdf_s = "";
		switch ($documento_tipo) {

			case 1:
				$ruta_pdf_s = $this->generar_pdf_factura_server($documento_id, $respuesta);
				break;
			case 2:
				$ruta_pdf_s = $this->generar_pdf_nota_credito_server($documento_id, $respuesta);
				break;
			case 3:
				$ruta_pdf_s = $this->generar_pdf_nota_debito_server($documento_id, $respuesta);
				break;
			case 5:
				$ruta_pdf_s = $this->generar_pdf_doc_soporte_server($documento_id, $respuesta);
				break;
			case 6:
				$ruta_pdf_s	= $this->generar_pdf_nota_doc_soporte_server($documento_id, $respuesta);
				break;

		}

		if(!empty($ruta_pdf_s)) {

			$x_document_base64 = $this->convertir_factura_base64($ruta_pdf_s);


			unlink($ruta_pdf_s);
		}
	}

	return $x_document_base64;

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function envio_correo($cufe, $correo, $documento_tipo = 0, $documento_id = 0, $respuesta=[]) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  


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


$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function type_identifity($num){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function type_operations($text){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	switch($text){
		case "09":
			return 9;  
			
			break;
		case "10":
			return 10;
			
			break;
		case "11":
			return 11;
			
			break;
		case "12":
			return 12;
			
			break;
		case "20":
			return 13;
			
			break;
		case "22":
			return 14;
			
			break;
		case "30":
			return 16;
			
			break;
		case "32":
			return 17;
			
			break;
		case "13":
			return 25;
			
			break;
		case "20-POS":
			return 27;
			
			break;
		case "DS10": 
			return 28;
			
			break;
		case "DS11":
			return 29;
			
			break;
	}

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function impuesto_otro_articulox($productoart){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function otros_impuestos_compras_x($art){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  	

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function digito_verificacionx($nit){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function get_resolucion_x($id){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function verificar_documento($factura_dian_id) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function init_tcpdf() {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	
	
	sc_include_library("prj", "tcpdf-header", "header-plantilla-doc.php", true, true);

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function generar_pdf_factura_server($factura_id_, $respuesta){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$archivo = '';

	ini_set('max_execution_time', '600');
	ini_set('memory_limit', '1024M');

	$this->init_tcpdf();

	$id_factura = $factura_id_;

	$cufe = '';
	$qr_factura = '';
	$codigo_factura = '';
	$titulo_tipo_factura = 'Factura de Venta';
	$resolucion = '';
	$observacion = '';
	$fecha_genera_factura = '';
	$fecha_vence_factura = '';
	$es_electronica = false;
	$tiene_orden_compra = false;
	$tiene_contrato = false;
	$orden_compra = '';
	$contrato = '';
	$titulo_proveedor_tech  = '';
	$titulo_proveedor_tech_POS = 'Software: T-ONE, NIT: 900740206 TerApps Tecnología Informática S.A.S.';
	$medio_pago = '';

	$pdf = new DocPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LETTER', true, 'UTF-8', false);


	 
      $nm_select = "
	SELECT 
		fc.cliente,
		fc.subtotal,
		fc.doc_factura,
		fc.fecha_fact,
		fc.fecha_vence,
		fc.tipo_venta,
		(SELECT nombre FROM medios_pago WHERE id_medio = fc.tipo_pago),
		fc.resolucion_dian,
		fc.observacion,
		fc.plazo_dias,
		fc.datos_adicionales,
		fc.retefuente,
		fc.valor_neto,
		fc.dscto,
		fc.propina,
		fc.vf_letras,
		fc.otros_dscto_excento as decuento_general,
		fc.reteiva,
		fc.reteica,
		fc.centrocost,
		fc.datos_adicionales->'$.resolucion_parametro',
		fc.id_t,
		(SELECT if(int_ext = 0, 
			(SELECT CONCAT_WS(' ', e.primer_nombre, e.primer_apellido) FROM empleados e WHERE e.id_t = su.name ),
			(SELECT t.razonsocial FROM terceros t WHERE t.id = su.nom_ext)) as name 
		FROM sec_users su WHERE su.login COLLATE utf8_unicode_ci = fc.usu_ventas)
	FROM 
		factura_caja fc 
	WHERE 
		fc.id_t in ($id_factura)
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_caja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_caja = false;
          $ds_factura_caja_erro = $this->Db->ErrorMsg();
      } 
; 


	$cliente_id = $ds_factura_caja[0][0];
	$subtotal_factura = $ds_factura_caja[0][1];
	$codigo_factura = $ds_factura_caja[0][2];
	$fecha_genera_factura =  date("d/m/Y H:i:s", strtotime($ds_factura_caja[0][3]));
	$fecha_vence_factura =  date("d/m/Y H:i:s", strtotime($ds_factura_caja[0][4]));
	$forma_pago = $ds_factura_caja[0][5] == 1 ? 'CONTADO' : 'CREDITO';
	$resolucion = !empty($ds_factura_caja[0][7]) ? $ds_factura_caja[0][7] : '';
	$observacion =  !empty($ds_factura_caja[0][8]) ? $ds_factura_caja[0][8] : '';
	$plazo_dias =  $ds_factura_caja[0][9];
	$retefuente =  $ds_factura_caja[0][11];
	$rete_iva =  $ds_factura_caja[0][17];
	$rete_ica =  $ds_factura_caja[0][18];

	$valor_neto =  $ds_factura_caja[0][12];
	$descuento =  $ds_factura_caja[0][13];
	$propina =  $ds_factura_caja[0][14];
	$valor_total_letras =  !empty($ds_factura_caja[0][15]) ? "SON: " . $ds_factura_caja[0][15] : "";
	$descuento_general =  !empty($ds_factura_caja[0][16]) ? $ds_factura_caja[0][16] : 0;
	$centro =  !empty($ds_factura_caja[0][19]) ? $ds_factura_caja[0][19] : 0;

	$para_cont=$ds_factura_caja[0][20];
	$idtfact=$ds_factura_caja[0][21];

	$asesor_fact=$ds_factura_caja[0][22];

	if($para_cont==1){
		$titulo_tipo_factura = 'Remisión de Venta';	
		$resolucion = '';
		$forma_pago ='';
		$rete_iva = 0;
		$rete_ica = 0;
		$propina = 0;
		if($ds_factura_caja[0][5]==2){
			$subtotal_factura=$valor_neto;
			$valor_neto=$valor_neto;
		}
		$letra = $this->numtoletras($valor_neto);
		$valor_total_letras ="SON: " .$letra;
	}
	 
      $nm_select = "
	SELECT 
		e.razonsocial,
		(SELECT m.nomcomercial FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.nit FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		e.correo,
		e.telempresa,
		e.direccion,
		CONCAT((select nombremunicipio FROM municipio where idmunicipios=e.municipio),', ',(select nombre from departamento where iddepartamento=e.departamento),' (CO)'),
		(SELECT (SELECT r.descripcion FROM regimen r WHERE r.id = regimen) FROM empresa_matriz WHERE codigoempresa = e.id_matriz),
		e.pie_facturapdf,
		e.logo,
		(SELECT m.logo FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.regimen FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.clase_contribuyente FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		e.refe_art
	FROM 
		empresa e
	WHERE 
		e.codigoempresa = (SELECT cc.idmatriz FROM centrocostos cc WHERE cc.codigoempresa = $centro)
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa = false;
          $ds_empresa_erro = $this->Db->ErrorMsg();
      } 
;

	$empresa_razon_social =  !empty($ds_empresa[0][0]) ? $ds_empresa[0][0] : '';
	$empresa_nom_comercial =  !empty($ds_empresa[0][1]) ? $ds_empresa[0][1] : '';
	$empresa_nit =  !empty($ds_empresa[0][2]) ? $ds_empresa[0][2] : '';
	$empresa_correo =  !empty($ds_empresa[0][3]) ? $ds_empresa[0][3] : '';
	$empresa_telefono =  !empty($ds_empresa[0][4]) ? $ds_empresa[0][4] : '';
	$empresa_direccion =  !empty($ds_empresa[0][5]) ? $ds_empresa[0][5] : '';
	$empresa_ciudad_depa =  !empty($ds_empresa[0][6]) ? $ds_empresa[0][6] : '';
	$empresa_regimen =  !empty($ds_empresa[0][7]) ? $ds_empresa[0][7] : '';
	$pie_factura_pdf =  !empty($ds_empresa[0][8]) ? $ds_empresa[0][8] : '';
	$logo_empresa =  !empty($ds_empresa[0][9]) ? $ds_empresa[0][9] : '';
	$logo_matriz =  !empty($ds_empresa[0][10]) ? $ds_empresa[0][10] : '';
	$regimen =  !empty($ds_empresa[0][11]) ? $ds_empresa[0][11] : 0;
	$clase_contribuyente =  !empty($ds_empresa[0][12]) ? $ds_empresa[0][12] : 0;

	$nomrefe = $ds_empresa[0][13];

	if (!empty($ds_factura_caja[0][10]) ) {
		$datos_adicionales = json_decode($ds_factura_caja[0][10], true);

		if (!empty($datos_adicionales['orden_pedido']) ) {
			$tiene_orden_compra = true;
			$orden_compra = $datos_adicionales['orden_pedido'];
		}
		if(!empty($datos_adicionales['contrato_id'])) {
			$tiene_contrato = true;
			$contrato_id = $datos_adicionales['contrato_id'];
			 
      $nm_select = "SELECT numero_contrato FROM gestion_contratos WHERE id = '$contrato_id'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_contrato = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_contrato[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_contrato = false;
          $ds_contrato_erro = $this->Db->ErrorMsg();
      } 
;
			$contrato = !empty($ds_contrato[0][0]) ? $ds_contrato[0][0] : '';
		}

	}

	if(empty($logo_empresa)) { 
		$logo_empresa = $logo_matriz;
	} 

	$carpeta = 'img'.$empresa_nit; 
	$path = "../_lib/file/".$carpeta;
	$file = $path."/".$logo_empresa;


	 
      $nm_select = "
	SELECT 
		c.razon_social,
		c.nombre_comer,
		c.identificacion,
		c.obligaciones,
		c.mail,
		CONCAT_WS(', ', COALESCE(c.telefono, ''), COALESCE(c.celular, '')) AS tel_cel,
		c.direccion,
		c.celular,
		CONCAT(
			(SELECT m.nombremunicipio FROM municipio m WHERE m.idmunicipios = c.municipio),
			',',
			(SELECT d.nombre FROM departamento d WHERE d.iddepartamento = c.departamento),
			' (CO)'
		),
		c.regimen
	FROM 
		clientes c 	
	WHERE 
		c.id_cliente = $cliente_id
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

	$cliente_razon_social = !empty($ds_cliente[0][0]) ? $ds_cliente[0][0] : '';
	$cliente_nombre_comercial = !empty($ds_cliente[0][1]) ? $ds_cliente[0][1] : '';
	$cliente_identificacion = !empty($ds_cliente[0][2]) ? $ds_cliente[0][2] : '';
	$cliente_obligacion = !empty($ds_cliente[0][3]) ? $ds_cliente[0][3] : '';
	$cliente_email = !empty($ds_cliente[0][4]) ? $ds_cliente[0][4] : '';
	$cliente_telefono = !empty($ds_cliente[0][5]) ? $ds_cliente[0][5] : '';
	$cliente_direccion = !empty($ds_cliente[0][6]) ? $ds_cliente[0][6] : '';
	$cliente_ciudad_dep = !empty($ds_cliente[0][8]) ? $ds_cliente[0][8] : '';
	$cliente_regimen = !empty($ds_cliente[0][9]) ? $ds_cliente[0][9] : 0;

	 
      $nm_select = "
		SELECT 
			fd.cufe_cude,
			fd.qr,
			fd.factura,
			fd.fecha,
			fd.datos 
		FROM 
			factura_dian fd 
		WHERE 
			fd.tipo = 1 AND 
			fd.fta = $idtfact
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_dian = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_dian[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_dian = false;
          $ds_factura_dian_erro = $this->Db->ErrorMsg();
      } 
;


	if(!empty($ds_factura_dian )) {
		$es_electronica = true;

		$cufe = $ds_factura_dian[0][0];
		$qr_factura = $ds_factura_dian[0][1];
		$codigo_factura = $ds_factura_dian[0][2];
		$fecha_genera_factura  = date("d/m/Y H:i:s", strtotime($ds_factura_dian[0][3]));
		$titulo_tipo_factura = "Factura Electrónica de Venta";

		if(!empty($ds_factura_dian[0][4])) {
			$datos_json = json_decode($ds_factura_dian[0][4], true); 

			if (isset($datos_json['dataico_account_id'])) {
				$titulo_proveedor_tech = 'Software DATAICO fabricado por Proveedor Tecnológico DATAICO SAS 901223648';
			} else {
				$titulo_proveedor_tech = 'Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software: T-ONE ERP';
			}
		} 
	} else {

		$es_electronica = true;

		$cufe = $respuesta["uuid"];
		$qr_factura = $respuesta["qr_data"];
		$codigo_factura = $respuesta["number"];
		$fecha_genera_factura  = date("d/m/Y H:i:s", strtotime($respuesta["issue_date"]));
		$titulo_tipo_factura = "Factura Electrónica de Venta";

		$titulo_proveedor_tech = 'Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software: T-ONE ERP';

	}


	 
      $nm_select = "SELECT id_pack FROM factura_seriales WHERE documento = $idtfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $seriales_f = array();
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
                        $seriales_f[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $seriales_f = false;
          $seriales_f_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty ($seriales_f )){
		$ser_f=$seriales_f[0][0];
		$sdf = " '\n (Seriales:',(SELECT  GROUP_CONCAT(' ',serial) FROM factura_seriales_detalle WHERE id_pack =$ser_f and id_articulo = articulo),')'";
	}else{
		$sdf = "''";
	}

	 
      $nm_select = "
		SELECT 
			(SELECT CONCAT(a.referencia_anter) FROM articulo a WHERE a.idarticulo = fdc.articulo),
			CONCAT(if(fdc.gratis=0, fdc.nombre, concat(fdc.nombre,' (OBSEQUIO) ')) ,$sdf) as produc,
			fdc.cant AS cantidad,
			CONCAT(IF(unidad != '', unidad, 'UND'), IF(cant_aux > 1, ' x ', ''), IF(cant_aux > 1, TRUNCATE(cant_aux, 0), '')) AS uni,
			fdc.precio_venta AS precio,
			ROUND(fdc.apliva) AS impuesto,
			(fdc.precio_venta * fdc.cant) AS subtotal,
			fdc.preciofinal AS total_item,
			fdc.dscto_apli,
			fdc.impoconsumo_valor,
			COALESCE((SELECT es.codigo FROM empresa_subcentrocosto es WHERE es.id = concepto), '') AS cod,
			(SELECT IF(a.inc_valor > 0, a.inc_valor, a.inc_porcentaje) FROM articulo a WHERE a.idarticulo = fdc.articulo),
			fdc.impo_valor2,
			(SELECT a.parte_numero FROM articulo a WHERE a.idarticulo = fdc.articulo),
			fdc.es_excluido
		FROM 
			factura_detalle_caja fdc
		WHERE 
			fdc.id_factura = $idtfact
			ORDER BY (SELECT m.prioridad FROM medidas m WHERE m.id = idunidad) = 1 DESC, produc
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_detalle_caja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_detalle_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_detalle_caja = false;
          $ds_factura_detalle_caja_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
		SELECT 
			SUM(fdc.ivaobs)
		FROM 
			factura_detalle_caja fdc
		WHERE 
			fdc.id_factura = $idtfact AND 
			fdc.apliva = 5
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_5 = array();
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
                        $ds_iva_5[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_5 = false;
          $ds_iva_5_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
		SELECT 
			SUM(fdc.ivaobs)
		FROM 
			factura_detalle_caja fdc
		WHERE 
			fdc.apliva = 19 AND
			fdc.id_factura = $idtfact
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_19 = array();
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
                        $ds_iva_19[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_19 = false;
          $ds_iva_19_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
		SELECT 
			SUM(fdc.impoconsumo_valor)
		FROM 
			factura_detalle_caja fdc
		WHERE 
			fdc.id_factura = $idtfact
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_impoconsumo = array();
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
                        $ds_impoconsumo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_impoconsumo = false;
          $ds_impoconsumo_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
		SELECT 
			SUM(fdc.impo_valor2)
		FROM
			factura_detalle_caja fdc
		WHERE fdc.id_factura = $idtfact
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sobretasa = array();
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
                        $ds_sobretasa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sobretasa = false;
          $ds_sobretasa_erro = $this->Db->ErrorMsg();
      } 
; 

	 
      $nm_select = "
		SELECT 
			COALESCE(SUM(monto), 0),
			(SELECT nombre FROM medios_pago WHERE id_medio = medio_pago)
		FROM 
			factura_detalle_pago 
		WHERE 
			id_factura = $idtfact
		GROUP BY medio_pago
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_medios_pago = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_medios_pago[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_medios_pago = false;
          $ds_medios_pago_erro = $this->Db->ErrorMsg();
      } 
;


	$pdf->SetCreator('TerApps'); 
	$pdf->SetAuthor('T-ONE ERP');
	$pdf->SetTitle('Documento ' . $codigo_factura);
	$pdf->SetSubject('Factura');
	$pdf->setUrlLogo($file);
	$pdf->setwidthLeftHeader('45%');
	$pdf->setwidthRightHeader('55%');
	$pdf->setHeaderTitle($titulo_tipo_factura);
	$pdf->setRepresentacionGrafica('Representación Gráfica');
	$pdf->setCodigo($codigo_factura);
	$pdf->setCUFE($cufe);
	$pdf->setNit($empresa_nit);
	$pdf->setRazonSocial($empresa_razon_social);
	$pdf->setFormaPago($forma_pago);
	$pdf->setTipoOperacion('Estandar');


	if($plazo_dias > 0){
		$pdf->setPlazoDias($plazo_dias. ' DIAS');
	}

	if($tiene_orden_compra) {
		$pdf->setOrdenCompra($orden_compra);
	}
	if($tiene_contrato) {
		$pdf->setContrato($contrato);
	}






	$apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

	$size = '500x500';  

	$chl = urlencode($qr_factura);  

	$url = "$apiUrl?size=$size&data=$chl";


	if(!$es_electronica) {
		$pdf->setfooterCotizacion($titulo_proveedor_tech_POS);

	} else {
		$pdf->setTituloProveedorTec($titulo_proveedor_tech);
		if(!empty($cufe)) {
			$pdf->setQr($url);
		}


	}

	$obligacion_empresa =  $regimen == 1 ? 'IVA' : 'NO APLICA';

	$obligacion_cliente =  $cliente_regimen == 1 ? 'IVA' : 'NO APLICA';

	switch ($clase_contribuyente) {
		case 0:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 1:
			$pdf->setContribuyente('Somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 2:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('Somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 3:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('Somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
	}

	$contador_medios_pago = 0;

	if(!empty($ds_medios_pago )){

		foreach($ds_medios_pago  as $value){

			$contador_medios_pago++;

			$medio_pago = $value[1];

		}
	}

	if($contador_medios_pago > 1){
		$pdf->setMedioPago('MIXTO');
	}else{
		$pdf->setMedioPago($medio_pago);
	}

	$pdf->setMoneda('COP');
	$pdf->setRegimen($empresa_regimen);

	$pdf->setTipoDocumento('FACTURA');

	$pdf->setFechaGenera($fecha_genera_factura);
	$pdf->setFechaVence($fecha_vence_factura);
	$pdf->setResolucion($resolucion);

	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

	$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
	$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

	$pdf->SetMargins(6, 10, 6);

	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

	$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	$pdf->setFontSubsetting(true);

	if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
		require_once(dirname(__FILE__).'/lang/eng.php');
		$pdf->setLanguageArray($l);
	}

	$pdf->SetFont('dejavusans', 8);

	$pdf->AddPage();

	$pdf->SetTopMargin(60);

	$html2 = '
	<style>
	h1 {
		text-align: center;
	}
	.right-border {
  		border-right: 1px solid black;
	}
	.top-border {
		border-top: 1px solid black;
	}
	</style>
	<table cellpadding="5">
		<tr>
			<th class="right-border"><h1 style="font-size: 16px; font-weight: normal;">DATOS DEL EMISOR</h1></th>
			<th><h1 style="font-size: 16px; font-weight: normal;">DATOS DEL CLIENTE</h1></th>
		</tr>
		<tr>
			<td class="right-border top-border">

				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 9px">Razón Social</td>
						<td style="width: 70%; font-size: 9px">'.$empresa_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">NIT</td>
						<td style="width: 70%; font-size: 9px">'. $empresa_nit.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Obligación</td>
						<td style="width: 70%; font-size: 9px">'. $obligacion_empresa . '</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Email</td>
						<td style="width: 70%; font-size: 9px">'.$empresa_correo.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Teléfono</td>
						<td style="width: 70%; font-size: 9px">'.$empresa_telefono.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">
							Dirección
						</td>
						<td style="width: 70%; font-size: 9px">'.$empresa_direccion.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 9px">'. $empresa_ciudad_depa.'</td>
					</tr>
				</table>
			</td>
			<td class="top-border">
				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 9px">Razón Social</td>
						<td style="width: 70%; font-size: 9px">'. $cliente_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">NIT</td>
						<td style="width: 70%; font-size: 9px">'.$cliente_identificacion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Obligación</td>
						<td style="width: 70%; font-size: 9px">'. $obligacion_cliente .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Email</td>
						<td style="width: 70%; font-size: 9px">'. $cliente_email .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Teléfono</td>
						<td style="width: 70%; font-size: 9px">'.$cliente_telefono .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Dirección</td>
						<td style="width: 70%; font-size: 9px">'. $cliente_direccion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 9px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 9px">'. $cliente_ciudad_dep .'</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
';

	$pdf->writeHTML($html2, true, false, false, false, '');

	$pos_actual = $pdf->GetY();
	$new_pos = $pos_actual - 5;
	$pdf->SetY($new_pos);

	$titles_table = ''; 

	if(!empty($contrato)) {

		$titles_table = '
			<tr nobr="true">
				<th style="width: 3%; text-align: left; font-size: 8px;">No</th>
				<th style="width: 6%; text-align: left; font-size: 8px;"><b>REF</b></th>
				<th style="width: 28%; text-align: left; font-size: 8px;"><b>DESCRIPCION</b></th>
				<th style="width: 16%; text-align: center; font-size: 8px;"><b>CENTRO COSTO</b></th>
				<th style="width: 7%; text-align: right; font-size: 8px;"><b>CANT</b></th>
				<th style="width: 10%; text-align: right; font-size: 8px;"><b>PRECIO</b></th>
				<th style="width: 10%; text-align: center; font-size: 8px;"><b>IMP</b></th>
				<th style="width: 10%; text-align: right; font-size: 8px;"><b>SUBTOTAL</b></th>
				<th style="width: 10%; text-align: right; font-size: 8px;"><b>TOTAL</b></th>		
			</tr>
		';




	} else {

		$titles_table = '
			<tr nobr="true">
				<th style="width: 3%; text-align: left; font-size: 8px;">No</th>
				<th style="width: 6%; text-align: left; font-size: 8px;"><b>REF</b></th>
				<th style="width: 35%; text-align: left; font-size: 8px;"><b>DESCRIPCION</b></th>
				<th style="width: 6%; text-align: right; font-size: 8px;"><b>CANT</b></th>
				<th style="width: 8%; text-align: center; font-size: 8px;"><b>U/M</b></th>
				<th style="width: 9%; text-align: right; font-size: 8px;"><b>PRECIO</b></th>
				<th style="width: 9%; text-align: right; font-size: 8px;"><b>DESC</b></th>
				<th style="width: 8%; text-align: center; font-size: 8px;"><b>IMP</b></th>
				<th style="width: 8%; text-align: right; font-size: 8px;"><b>SUBTOTAL</b></th>
				<th style="width: 8%; text-align: right; font-size: 8px;"><b>TOTAL</b></th>		
			</tr>
	';
	}


	$table_body = '';

	$cont = 0;

	foreach($ds_factura_detalle_caja  as $value) {

		$cont++;

		if($nomrefe =='PN'){
			$value[0]=$value[13];
		}

		$texto_imc = '';

		if ($value[9] > 0) {
			$texto_imc = ', IC ';
			$texto_imc .= $value[11] == 8 ? '8%' : number_format($value[11], 2, ",", ".");
		}


		if($para_cont==1){
			$value[6]=$value[7]+$value[9]+$value[12];
			$value[5]=0;
			$value[4]=($value[7]+$value[9]+$value[12])/$value[2];
			$value[7]=($value[7]+$value[9]+$value[12]);
			$texto_imc = '';
		}

		$col_iva = ($value[14] == 1) ? '' : 'IVA <span>'. $value[5] .'%</span>' . $texto_imc .'';


		if(!empty($contrato)) {

			$table_body .= '<tr nobr="true">
			<td style="text-align: left; font-size:8px">'. ($cont) .'</td>
			<td style="text-align: left; font-size:8px">'. $value[0] .'</td>
			<td style="text-align: left; font-size:8px">'. $value[1] .'</td>
			<td style="text-align: center; font-size:8px">'. $value[10] .'</td>
			<td style="text-align: right; font-size:8px">'. floatval($value[2]) .'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: center; font-size:6px">'.$col_iva.'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[6], 2, ",", ".") .'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[7], 2, ",", ".") .'</td>
		</tr>';

		} else {

			$table_body .= '<tr nobr="true">
			<td style="text-align: left; font-size:8px">'. ($cont) .'</td>
			<td style="text-align: left; font-size:8px">'. $value[0] .'</td>
			<td style="text-align: left; font-size:8px">'. $value[1] .'</td>
			<td style="text-align: right; font-size:8px">'. floatval($value[2]) .'</td>
			<td style="text-align: center; font-size:8px">'. $value[3] .'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[8], 2, ",", ".") .'</td>
			<td style="text-align: center; font-size:6px">'.$col_iva.'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[6], 2, ",", ".") .'</td>
			<td style="text-align: right; font-size:8px">'. number_format($value[7], 2, ",", ".") .'</td>
		</tr>';

		}

	}


	$html3 = '
	<style>
	th {
		border-top: 1px solid black;
		border-bottom: 1px solid black;
		font-size: 14px;
	}
	td {
		padding 50px;
		font-size: 9px;
		border-bottom: 1px solid black;
	}
	</style>
	<table cellpadding="4">
		'.$titles_table.'
		'.$table_body.'
		<span style="font-size: 9px;">Total items: '.$cont.'</span>
	</table>
';


	$pdf->writeHTML($html3, true, false, true, false, '');

	$factura_resumen = '';

	$td_medios_pago = '';

	if($para_cont==0){

		$factura_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
					<td>Subtotal</td>
					<td style="text-align: right;">$'. number_format($subtotal_factura, 2, ",", ".") .'</td>
				</tr>';

		if($descuento > 0){
			$factura_resumen .=
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>Descuento</td>
					<td style="text-align: right;">$'. number_format($descuento, 2, ",", ".") .'</td>
				</tr>';
		}

		if($ds_iva_5[0][0] > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>IVA <span>5%</span></td>
					<td style="text-align: right;">$'. number_format($ds_iva_5[0][0], 2, ",", ".") .'</td>
				</tr>';
		}

		if($ds_iva_19[0][0] > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>IVA <span>19%</span></td>
					<td style="text-align: right;">$'. number_format($ds_iva_19[0][0], 2, ",", ".") .'</td>
				</tr>';
		}

		if($ds_impoconsumo[0][0] > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>INC</td>
					<td style="text-align: right;">$' . number_format($ds_impoconsumo[0][0], 2, ",", ".") . '</td>
				</tr>';
		}

		if($ds_sobretasa[0][0] > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>Vr. Otros Imp</td>
					<td style="text-align: right;">$' . number_format($ds_sobretasa[0][0], 2, ",", ".") . '</td>
				</tr>';
		}

		if($retefuente > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>RETE FUENTE</td>
					<td style="text-align: right;">-$'. number_format($retefuente, 2, ",", ".") .'</td>
				</tr>';
		}

		if($rete_iva > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>RETE IVA</td>
					<td style="text-align: right;">-$'. number_format($rete_iva, 2, ",", ".") .'</td>
				</tr>';
		}

		if($rete_ica > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>RETE ICA</td>
					<td style="text-align: right;">-$'. number_format($rete_ica, 2, ",", ".") .'</td>
				</tr>';
		}

		if ($descuento_general > 0) {
			$factura_resumen .=  
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>OTROS DSCTO</td>
					<td style="text-align: right;">-$' . number_format($descuento_general, 2, ",", ".") . '</td>
				</tr>';
		}

		if($propina > 0){
			$factura_resumen .= 
				'<tr style="font-weight: normal; font-size: 14px;">
					<td>Propina</td>
					<td style="text-align: right;">$'. number_format($propina, 2, ",", ".") .'</td>
				</tr>';
		}

		$td_medios_pago = '';
		if(!empty($ds_medios_pago )) {
			foreach($ds_medios_pago  as $item){

				$td_medios_pago .= ' <tr style="font-weight: normal; font-size: 10px;">
								<td width = "40%">'. $item[1] .'</td>
								<td width = "40%" style="text-align: right;">$'. number_format($item[0], 2, ",", ".") .'</td>
								<td width = "20%"></td>
							</tr>';

			}
		}
	}

	$table_total_en_letras = "";
	if (! empty($valor_total_letras) ) {
		$table_total_en_letras = 
			'<tr style="font-weight: normal; font-size: 10px;">
			<td width = "80%" colspan="2">'.$valor_total_letras.'</td>
			<td width = "20%"></td>
		</tr>';
	}

	$html4 = '
	<style>
	.bordes {
		border-top: 1px solid black
	}
	</style>
	<table>
			<tr>
				<td>
					<table cellpadding="4">
						'. $td_medios_pago .'
						'.$table_total_en_letras.'
					</table>
				</td>
				<td>
					<table cellpadding="4">

						'.$factura_resumen.'
						<tr style="font-size: 18px;">
							<td class="bordes">Total a Pagar</td>
							<td class="bordes" style="text-align: right;">$' . number_format($valor_neto, 2, ",", ".") . '</td>
						</tr>

					</table>
				</td>
			</tr>
	</table>

';


	$pdf->writeHTML($html4, true, false, false, false, '');

	$html5 = '';

	if(!empty($observacion)){
		$html5 .= '<span style="font-size: 10px;">'. $observacion .'</span><br/>';

	}

	if($forma_pago == 'CREDITO'){
		$html5 .= '<span style="font-size: 10px;">'.$pie_factura_pdf.'</span><br/>';

	}


	$pdf->writeHTML($html5, true, false, false, false, '');

	$html6 = '
	<table cellpadding="5">
		<tr>
			<td width="10%"></td>
			<td width="35%" style="border-bottom: 1px solid black; text-align: center;">'.$asesor_fact.'</td>			
			<td width="10%"></td>			
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>
		</tr>
		<tr>
			<td></td>
			<td align="center">ELABORADO POR</td>			
			<td></td>			
			<td align="center">FIRMA CLIENTE</td>			
			<td></td>
		</tr>
	</table>';


	$pdf->writeHTML($html6, true, false, false, false, '');


	$archivo =  $_SERVER['DOCUMENT_ROOT'] . "_lib/tmp/documento".$codigo_factura.".pdf";

	$pdf->Output($archivo, 'F');

	return $archivo;
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function generar_pdf_nota_credito_server($notacre_id, $respuesta){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$archivo_nota_credito = '';
	$this->init_tcpdf();

	$id_notacre = $notacre_id;
	$cufe = '';
	$qr_factura = '';
	$codigo_nc = '';
	$fecha_genera_factura = '';
	$fecha_vence_factura = '';
	$titulo_tipo_factura = "Nota Crédito de la Factura Electrónica de Venta";
	$tiene_orden_compra = false;
	$orden_compra = '';
	$titulo_proveedor_tech = '';
	$medio_pago = '';

	 
      $nm_select = "
	SELECT 
		e.razonsocial,
		(SELECT m.nomcomercial FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.nit FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		e.correo,
		e.telempresa,
		e.direccion,
		CONCAT((select nombremunicipio FROM municipio where idmunicipios=e.municipio),', ',(select nombre from departamento where iddepartamento=e.departamento),' (CO)'),
		(SELECT (SELECT r.descripcion FROM regimen r WHERE r.id = regimen) FROM empresa_matriz WHERE codigoempresa = e.id_matriz),
		e.pie_facturapdf,
		e.logo,
		(SELECT m.logo FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.regimen FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.clase_contribuyente FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz)
	FROM 
		empresa e
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa = false;
          $ds_empresa_erro = $this->Db->ErrorMsg();
      } 
;

	$empresa_razon_social =  !empty($ds_empresa[0][0]) ? $ds_empresa[0][0] : '';
	$empresa_nom_comercial =  !empty($ds_empresa[0][1]) ? $ds_empresa[0][1] : '';
	$empresa_nit =  !empty($ds_empresa[0][2]) ? $ds_empresa[0][2] : '';
	$empresa_correo =  !empty($ds_empresa[0][3]) ? $ds_empresa[0][3] : '';
	$empresa_telefono =  !empty($ds_empresa[0][4]) ? $ds_empresa[0][4] : '';
	$empresa_direccion =  !empty($ds_empresa[0][5]) ? $ds_empresa[0][5] : '';
	$empresa_ciudad_depa =  !empty($ds_empresa[0][6]) ? $ds_empresa[0][6] : '';
	$empresa_regimen =  !empty($ds_empresa[0][7]) ? $ds_empresa[0][7] : '';
	$pie_factura_pdf =  !empty($ds_empresa[0][8]) ? $ds_empresa[0][8] : '';
	$logo_empresa =  !empty($ds_empresa[0][9]) ? $ds_empresa[0][9] : '';
	$logo_matriz =  !empty($ds_empresa[0][10]) ? $ds_empresa[0][10] : '';
	$regimen =  !empty($ds_empresa[0][11]) ? $ds_empresa[0][11] : 0;
	$clase_contribuyente =  !empty($ds_empresa[0][12]) ? $ds_empresa[0][12] : 0;

	$direct_not=0;


	 
      $nm_select = "
	SELECT 
		fd.cufe_cude,
		fd.qr,
		fd.factura,
		fd.fecha,
		fd.datos,
		fd.nota_directa
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 2 AND 
		fd.fta = '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_dian = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_dian[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_dian = false;
          $ds_factura_dian_erro = $this->Db->ErrorMsg();
      } 
; 

	if(!empty($ds_factura_dian )){
		$direct_not=$ds_factura_dian[0][5];
	}


	if($direct_not==0){
		 
      $nm_select = "
	SELECT 
		dv.reteica, 
		dv.reteiva, 
		dv.retefuente, 
		dv.iva, 
	    (dv.valor_bruto - dv.descuento) AS subtotal,
		dv.descuento, 
		dv.valor, 
		dv.valor_bruto,
		dv.cliente,
		dv.consecutivo,
		dv.fecha,
		dv.observacion,
		(SELECT fc.doc_factura FROM factura_caja fc WHERE fc.id_t = dv.factura),
		dv.v_letras
	FROM 
		devolucion_venta dv
	WHERE 
		dv.id_t = '$id_notacre'

"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nc = false;
          $ds_nc_erro = $this->Db->ErrorMsg();
      } 
;
		$fecha_genera_factura = $ds_nc[0][10];
		$fecha_vence_factura = $ds_nc[0][10];


		 
      $nm_select = "
	SELECT 
		(select CONCAT(ar.referencia_anter) from articulo ar where ar.idarticulo=articulo),
		(select nombre from articulo where idarticulo=articulo), 
		cant,
		unidad,
		precio_venta,
		dsctosiniva,
		iva_valor, 
		preciofinal,
		utiva,
		impo_valor
	FROM 
		devolucion_venta_detalle 
	WHERE id_devolucion= '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $nc_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $nc_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $nc_detalle = false;
          $nc_detalle_erro = $this->Db->ErrorMsg();
      } 
;


	}else{
		 
      $nm_select = "
	SELECT 
    n.tercero,
    n.serial,
    DATE(n.fecha),
    n.saldo,
    n.sede,
    n.iddevolucion,
    n.observacion,
    v.id_cliente,
	n.valor,
	IFNULL(retefuente.total, 0) as retefuente,
	IFNULL(reteiva.total, 0) as reteiva,
	IFNULL(iva.total, 0) as iva,
	IFNULL(subtotal.total, 0) as subtotal
FROM 
    notas_credito AS n
JOIN 
    terceros AS t ON t.id = n.tercero
JOIN 
    clientes AS v ON v.identificacion = t.identificacion
LEFT JOIN 
    (SELECT idmaestro, SUM(vr_ret) as total FROM notas_credito_detalle GROUP BY idmaestro) AS retefuente ON retefuente.idmaestro = n.idnota
LEFT JOIN 
    (SELECT idmaestro, SUM(vr_reteiva) as total FROM notas_credito_detalle GROUP BY idmaestro) AS reteiva ON reteiva.idmaestro = n.idnota
LEFT JOIN 
    (SELECT idmaestro, SUM(vr_iva) as total FROM notas_credito_detalle GROUP BY idmaestro) AS iva ON iva.idmaestro = n.idnota
LEFT JOIN 
    (SELECT idmaestro, SUM(vl_unitario) as total FROM notas_credito_detalle GROUP BY idmaestro) AS subtotal ON subtotal.idmaestro = n.idnota	
WHERE 
    n.idnota = '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $tercero_info = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $tercero_info[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $tercero_info = false;
          $tercero_info_erro = $this->Db->ErrorMsg();
      } 
;
		$fecha_genera_factura = $tercero_info[0][2];
		$fecha_vence_factura = $tercero_info[0][2];

		 
      $nm_select = "
	SELECT 
    ncd.tipo_item,
    tndc.nombre,
    ncd.cant,
    0,
    ncd.vl_unitario,
    0,
    ncd.vr_iva,
    (ncd.vl_unitario+ncd.vr_iva),
    IF(ncd.vr_iva > 0, ti.porcentaje, 0),
    0
FROM 
    notas_credito_detalle AS ncd
LEFT JOIN 
    tabla_notas_deb_cre AS tndc ON ncd.tipo_item = tndc.id
LEFT JOIN 
    tabla_iva AS ti ON tndc.concepto_iva = ti.id
WHERE 
    ncd.idmaestro = '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $nc_detalled = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $nc_detalled[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $nc_detalled = false;
          $nc_detalled_erro = $this->Db->ErrorMsg();
      } 
;

	}


	if(!empty($ds_nc )){
		$cliente_id = $ds_nc[0][8];
		$total_bruto = !empty($ds_nc[0][7]) ? $ds_nc[0][7] : '';
		$descuento = !empty($ds_nc[0][5]) ? $ds_nc[0][5] : '';
		$subtotal_nc = !empty($ds_nc[0][4]) ? $ds_nc[0][4] : '';
		$impuesto_iva = !empty($ds_nc[0][3]) ? $ds_nc[0][3] : '';
		$retefuente = !empty($ds_nc[0][2]) ? $ds_nc[0][2] : '';
		$rete_iva = !empty($ds_nc[0][1]) ? $ds_nc[0][1] : '';
		$rete_ica = !empty($ds_nc[0][0]) ? $ds_nc[0][0] : '';

		$valor_neto = !empty($ds_nc[0][6]) ? $ds_nc[0][6] : ''; 
		$valor_total_letras =  !empty($ds_nc[0][13]) ? "SON: " . $ds_nc[0][13] : '';
		$ref_factura_asociada = !empty($ds_nc[0][12]) ? $ds_nc[0][12] : '';
	}else{
		$cliente_id = '';
		$total_bruto = 0;
		$descuento = 0;
		$subtotal_nc = 0;
		$impuesto_iva = 0;
		$retefuente = 0;
		$rete_iva = 0;
		$rete_ica = 0;
		$valor_neto = 0;
		$valor_total_letras = '';
		$ref_factura_asociada = '';
	}

	$vr_iva_directa = 0;
	if(!empty($tercero_info )){
		$codigo_nc = !empty($tercero_info[0][1]) ? $tercero_info[0][1] : '';
		$observacion = !empty($tercero_info[0][6]) ? $tercero_info[0][6] : '';
		$cliente_id = $tercero_info[0][7];
		$valor_neto = $tercero_info[0][8];
		$retefuente = $tercero_info[0][9];
		$rete_iva = $tercero_info[0][10];
		$vr_iva_directa = $tercero_info[0][11];
		$subtotal_nc = $tercero_info[0][12];
	}

	if(empty($logo_empresa)) { 
		$logo_empresa = $logo_matriz;
	} 

	$carpeta = 'img'.$empresa_nit; 
	$path = "../_lib/file/".$carpeta;
	$file = $path."/".$logo_empresa;


	 
      $nm_select = "
	SELECT 
		c.razon_social,
		c.nombre_comer,
		c.identificacion,
		c.obligaciones,
		c.mail,
		c.telefono,
		c.direccion,
		c.celular,
		CONCAT(
			(SELECT m.nombremunicipio FROM municipio m WHERE m.idmunicipios = c.municipio),
			',',
			(SELECT d.nombre FROM departamento d WHERE d.iddepartamento = c.departamento),
			' (CO)'
		),
		c.regimen
	FROM 
		clientes c 	
	WHERE 
		c.id_cliente = '$cliente_id'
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

	$cliente_razon_social = !empty($ds_cliente[0][0]) ? $ds_cliente[0][0] : '';
	$cliente_nombre_comercial = !empty($ds_cliente[0][1]) ? $ds_cliente[0][1] : '';
	$cliente_identificacion = !empty($ds_cliente[0][2]) ? $ds_cliente[0][2] : '';
	$cliente_obligacion = !empty($ds_cliente[0][3]) ? $ds_cliente[0][3] : '';
	$cliente_email = !empty($ds_cliente[0][4]) ? $ds_cliente[0][4] : '';
	$cliente_telefono = !empty($ds_cliente[0][5]) ? $ds_cliente[0][5] : '';
	$cliente_direccion = !empty($ds_cliente[0][6]) ? $ds_cliente[0][6] : '';
	$cliente_celular = !empty($ds_cliente[0][7]) ? $ds_cliente[0][7] : '';
	$cliente_ciudad_dep = !empty($ds_cliente[0][8]) ? $ds_cliente[0][8] : '';
	$cliente_regimen = !empty($ds_cliente[0][9]) ? $ds_cliente[0][9] : 0;

	if(!empty($ds_factura_dian )){

		$cufe = !empty($ds_factura_dian[0][0]) ? $ds_factura_dian[0][0] : '';
		$qr_factura = !empty($ds_factura_dian[0][1]) ? $ds_factura_dian[0][1] : '';
		$codigo_nc = $ds_factura_dian[0][2];

		if(!empty($ds_factura_dian[0][4])){
			$datos_json = json_decode($ds_factura_dian[0][4], true); 

			if (isset($datos_json['dataico_account_id'])) {

				$titulo_proveedor_tech = 'Software DATAICO fabricado por Proveedor Tecnológico DATAICO SAS 901223648';

			} else {

				$titulo_proveedor_tech = 'Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP ';

			}
		}

	} else {

		$cufe = $respuesta["uuid"];
		$qr_factura = $respuesta["qr_data"];
		$codigo_nc = $respuesta["number"];
		$fecha_genera_factura = $respuesta["issue_date"]; 
		$fecha_vence_factura = $respuesta["issue_date"];
		$titulo_proveedor_tech = 'Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP ';

	}



	 
      $nm_select = "
	SELECT 
		fd.cufe_cude,
		fd.factura,
		fd.fecha
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 1 AND 
		fd.factura = '$ref_factura_asociada'

"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_asociada = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_asociada[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_asociada = false;
          $ds_factura_asociada_erro = $this->Db->ErrorMsg();
      } 
;
	$cufe_header = '';
	$factura_asociada = '';
	$fecha_generacion_CUFE = '';
	if(!empty($ds_factura_asociada )){
		$cufe_header = $ds_factura_asociada[0][0];
		$factura_asociada = $ds_factura_asociada[0][1];
		$fecha_generacion_CUFE = date("d/m/Y H:i:s", strtotime($ds_factura_asociada[0][2]));
	}


	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(dvd.iva_valor), 0)
	FROM 
		devolucion_venta_detalle dvd
	WHERE 
		dvd.utiva = 5 AND
		dvd.id_devolucion = '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_5 = array();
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
                        $ds_iva_5[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_5 = false;
          $ds_iva_5_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(dvd.iva_valor), 0)
	FROM 
		devolucion_venta_detalle dvd
	WHERE 
		dvd.utiva = 19 AND
		dvd.id_devolucion = '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_19 = array();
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
                        $ds_iva_19[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_19 = false;
          $ds_iva_19_erro = $this->Db->ErrorMsg();
      } 
;


	 
      $nm_select = "
	SELECT
		SUM(impo_valor)
	FROM 
		devolucion_venta_detalle
	WHERE id_devolucion = '$id_notacre'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_impoconsumo = array();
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
                        $ds_impoconsumo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_impoconsumo = false;
          $ds_impoconsumo_erro = $this->Db->ErrorMsg();
      } 
;



	$pdf = new DocPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LETTER', true, 'UTF-8', false);


	$pdf->SetCreator('TerApps'); 
	$pdf->SetAuthor('T-ONE ERP');
	$pdf->SetTitle('DOCUMENTO_'.$codigo_nc);
	$pdf->SetSubject('Factura');

	$pdf->setUrlLogo($file);
	$pdf->setwidthLeftHeader('45%');
	$pdf->setwidthRightHeader('55%');
	$pdf->setHeaderTitle($titulo_tipo_factura);
	$pdf->setRepresentacionGrafica('Representación Gráfica');
	$pdf->setCodigo($codigo_nc);
	$pdf->setCUFE($cufe);
	$pdf->setTituloCU('CUDE:');
	$pdf->setNit($empresa_nit);
	$pdf->setRazonSocial($empresa_razon_social);
	$pdf->setTipoOperacion('Estandar');

	$pdf->setFacturaAsociada($factura_asociada);
	$pdf->setFechaGeneracionCUFE($fecha_generacion_CUFE);
	$pdf->setCUFEHEADER($cufe_header);





	$apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

	$size = '500x500';  

	$chl = urlencode($qr_factura);  

	$url = "$apiUrl?size=$size&data=$chl";


	if(!empty($qr_factura)){
		$pdf->setTituloProveedorTec($titulo_proveedor_tech);
		$pdf->setQr($url);
	}

	$obligacion_empresa =  $regimen == 1 ? 'IVA' : 'NO APLICA';

	$obligacion_cliente =  $cliente_regimen == 1 ? 'IVA' : 'NO APLICA';

	switch ($clase_contribuyente) {
		case 0:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 1:
			$pdf->setContribuyente('Somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 2:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('Somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 3:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('Somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
	}


	$pdf->setMoneda('COP');

	$pdf->setTipoDocumento('NOTA_CREDITO');

	$pdf->setFechaGenera($fecha_genera_factura);
	$pdf->setFechaVence($fecha_vence_factura);

	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

	$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
	$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

	$pdf->SetMargins(6, 10, 6);

	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

	$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	$pdf->setFontSubsetting(true);

	if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
		require_once(dirname(__FILE__).'/lang/eng.php');
		$pdf->setLanguageArray($l);
	}

	$pdf->SetFont( 'dejavusans', '', 10 );

	$pdf->AddPage();

	$pdf->SetTopMargin(62);

	$html2 = '
	<style>
	h1 {
		text-align: center;
	}
	.right-border {
  		border-right: 1px solid black;
	}
	.top-border {
		border-top: 1px solid black;
	}
	</style>
	<table cellpadding="5">
		<tr>
			<th class="right-border"><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL EMISOR</h1></th>
			<th><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL CLIENTE</h1></th>
		</tr>
		<tr>
			<td class="right-border top-border">

				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 11px">Razón Social</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">NIT</td>
						<td style="width: 70%; font-size: 11px">'. $empresa_nit.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Obligación</td>
						<td style="width: 70%; font-size: 11px">'. $obligacion_empresa . '</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Email</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_correo.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Teléfono</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_telefono.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">
							Dirección
						</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_direccion.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 11px">'. $empresa_ciudad_depa.'</td>
					</tr>
				</table>
			</td>
			<td class="top-border">
				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 11px">Razón Social</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">NIT</td>
						<td style="width: 70%; font-size: 11px">'.$cliente_identificacion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Obligación</td>
						<td style="width: 70%; font-size: 11px">'. $obligacion_cliente .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Email</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_email .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Teléfono</td>
						<td style="width: 70%; font-size: 11px">'.$cliente_telefono .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Dirección</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_direccion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_ciudad_dep .'</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
';

	$pdf->writeHTML($html2, true, false, false, false, '');

	$table_body = '';

	$cont = 0;
	if($direct_not==0){
		foreach($nc_detalle  as $value){

			$cont++;

			$texto_imc =  $value[9] > 0 ? ', INC' : '';

			$table_body .= '<tr nobr="true">
			<td style="text-align: left;">'. ($cont) .'</td>
			<td style="text-align: left;">'. $value[0] .'</td>
			<td style="text-align: left;">'. $value[1] .'</td>
			<td style="text-align: right;">'. floatval($value[2]) .'</td>
			<td style="text-align: center;">'.$value[3].'</td>
			<td style="text-align: right;">$'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: center; font-size:8px">IVA <span>'. floatval($value[8]) .'%</span>'.$texto_imc.'</td>
			<td style="text-align: right;">$'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: right;">$'. number_format($value[7], 2, ",", ".") .'</td>
		</tr>';
		}
	}else{
		foreach($nc_detalled  as $value){

			$cont++;

			$texto_imc = '';

			$table_body .= '<tr nobr="true">
			<td style="text-align: left;">'. ($cont) .'</td>
			<td style="text-align: left;">'. $value[0] .'</td>
			<td style="text-align: left;">'. $value[1] .'</td>
			<td style="text-align: right;">'. floatval($value[2]) .'</td>
			<td style="text-align: center;">'.$value[3].'</td>
			<td style="text-align: right;">$'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: center; font-size:8px">IVA <span>'. floatval($value[8]) .'%</span>'.$texto_imc.'</td>
			<td style="text-align: right;">$'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: right;">$'. number_format($value[7], 2, ",", ".") .'</td>
		</tr>';
		}

	}

	$html3 = '
	<style>
	th {
		border-top: 1px solid black;
		border-bottom: 1px solid black;
		font-size: 14px;
	}
	td {
		padding 50px;
		font-size: 9px;
		border-bottom: 1px solid black;
	}
	</style>
	<table cellpadding="4">
		<tr nobr="true">
			<th style="width: 3%; text-align: left; font-size: 9px;">No</th>
			<th style="width: 6%; text-align: left;">REF</th>
			<th style="width: 30%; text-align: left;">DESCRIPCION</th>
			<th style="width: 7%; text-align: right;">CANT</th>
			<th style="width: 6%; text-align: center;">U/M</th>
			<th style="width: 12%; text-align: right;">PRECIO</th>
			<th style="width: 10%; text-align: center;">IMP</th>
			<th style="width: 12%; text-align: right;">SUBTOTAL</th>
			<th style="width: 14%; text-align: right;">TOTAL ITEM</th>		
		</tr>
		'.$table_body.'
		<span style="font-size: 9px;">Total items: '.$cont.'</span>
	</table>
';


	$pdf->writeHTML($html3, true, false, true, false, ''); 

	$nota_credito_resumen = '';

	if($total_bruto > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Total Bruto</td>
			<td style="text-align: right;">$'. number_format($total_bruto, 2, ",", ".") .'</td>
		</tr>';
	}

	if($descuento > 0){
		$nota_credito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Descuento</td>
			<td style="text-align: right;">-$'. number_format($descuento, 2, ",", ".") .'</td>
		</tr>';
	}

	if($subtotal_nc > 0){
		$nota_credito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Subtotal</td>
			<td style="text-align: right;">$'. number_format($subtotal_nc, 2, ",", ".") .'</td>
		</tr>';
	}


	if(!empty($ds_iva_5[0][0]) && $ds_iva_5[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>5%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_5[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if(!empty($ds_iva_19[0][0]) && $ds_iva_19[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>19%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_19[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if(!empty($ds_impoconsumo[0][0]) && $ds_impoconsumo[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>INC</td>
			<td style="text-align: right;">$' . number_format($ds_impoconsumo[0][0], 2, ",", ".") . '</td>
		</tr>';
	} 

	if($vr_iva_directa > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span></span></td>
			<td style="text-align: right;">$'. number_format($vr_iva_directa, 2, ",", ".") .'</td>
		</tr>';
	}

	if($retefuente > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE FUENTE</td>
			<td style="text-align: right;">-$'. number_format($retefuente, 2, ",", ".") .'</td>
		</tr>';
	}

	if($rete_iva > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE IVA</td>
			<td style="text-align: right;">-$'. number_format($rete_iva, 2, ",", ".") .'</td>
		</tr>';
	}

	if($rete_ica > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE ICA</td>
			<td style="text-align: right;">-$'. number_format($rete_ica, 2, ",", ".") .'</td>
		</tr>';
	}


	$td_medios_pago = '';


	$table_total_en_letras = "";
	if (! empty($valor_total_letras) ) {
		$table_total_en_letras = 
			'<tr style="font-weight: normal; font-size: 10px;">
			<td width = "80%" colspan="2">'.$valor_total_letras.'</td>
			<td width = "20%"></td>
		</tr>';
	}

	$html4 = '
	<style>
	.bordes {
		border-top: 1px solid black
	}
	</style>
	<table>
			<tr>
				<td>
					<table cellpadding="4">
						'. $td_medios_pago .'
						'.$table_total_en_letras.'
					</table>
				</td>
				<td>
					<table cellpadding="4">

						'.$nota_credito_resumen.'
						<tr style="font-size: 18px;">
							<td class="bordes">Total a Pagar</td>
							<td class="bordes" style="text-align: right;">$' . number_format($valor_neto, 2, ",", ".") . '</td>
						</tr>

					</table>
				</td>
			</tr>
	</table>

'; 


	$pdf->writeHTML($html4, true, false, false, false, '');

	$html5 = '';

	if(!empty($observacion)){
		$html5 = '
	<span style="font-size: 10px;">'. $observacion .'</span><br/>
	<span style="font-size: 10px;">'. $pie_factura_pdf .'</span><br/>
	';
	}else{
		$html5 = '
	<span style="font-size: 10px;">'. $pie_factura_pdf .'</span><br/>
';
	} 



	$pdf->writeHTML($html5, true, false, false, false, ''); 


	$html6 = '
	<table cellpadding="5">
		<tr>
			<td width="10%"></td>
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>			
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>
		</tr>
		<tr>
			<td></td>
			<td align="center">FIRMA EMISOR</td>			
			<td></td>			
			<td align="center">FIRMA CLIENTE</td>			
			<td></td>
		</tr>
	</table>';


	$pdf->writeHTML($html6, true, false, false, false, '');

	$archivo_nota_credito =  $_SERVER['DOCUMENT_ROOT'] . "_lib/tmp/documento_nota_credito".$codigo_nc.".pdf";

	$pdf->Output($archivo_nota_credito, 'F');

	return $archivo_nota_credito;
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function generar_pdf_nota_debito_server($ndebito_id, $respuesta){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$link_nota_debito = "";

	$this->init_tcpdf();

	$id_nd = $ndebito_id;

	$cude = '';

	$qr_notadebito = '';

	$codigo_nd = '';

	$fecha_genera_factura = '';
	$fecha_vence_factura = '';
	$titulo_nota_debito = "Nota Débito de la Factura Electrónica de Venta";
	$tiene_orden_compra = false;
	$orden_compra = '';
	$titulo_proveedor_tech = '';
	$medio_pago = '';


	 
      $nm_select = "
	SELECT 
		e.razonsocial,
		(SELECT m.nomcomercial FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.nit FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		e.correo,
		e.telempresa,
		e.direccion,
		CONCAT((select nombremunicipio FROM municipio where idmunicipios=e.municipio),', ',(select nombre from departamento where iddepartamento=e.departamento),' (CO)'),
		(SELECT (SELECT r.descripcion FROM regimen r WHERE r.id = regimen) FROM empresa_matriz WHERE codigoempresa = e.id_matriz),
		e.pie_facturapdf,
		e.logo,
		(SELECT m.logo FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.regimen FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.clase_contribuyente FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz)
	FROM 
		empresa e
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa = false;
          $ds_empresa_erro = $this->Db->ErrorMsg();
      } 
;

	$empresa_razon_social =  !empty($ds_empresa[0][0]) ? $ds_empresa[0][0] : '';
	$empresa_nom_comercial =  !empty($ds_empresa[0][1]) ? $ds_empresa[0][1] : '';
	$empresa_nit =  !empty($ds_empresa[0][2]) ? $ds_empresa[0][2] : '';
	$empresa_correo =  !empty($ds_empresa[0][3]) ? $ds_empresa[0][3] : '';
	$empresa_telefono =  !empty($ds_empresa[0][4]) ? $ds_empresa[0][4] : '';
	$empresa_direccion =  !empty($ds_empresa[0][5]) ? $ds_empresa[0][5] : '';
	$empresa_ciudad_depa =  !empty($ds_empresa[0][6]) ? $ds_empresa[0][6] : '';
	$empresa_regimen =  !empty($ds_empresa[0][7]) ? $ds_empresa[0][7] : '';
	$pie_factura_pdf =  !empty($ds_empresa[0][8]) ? $ds_empresa[0][8] : '';
	$logo_empresa =  !empty($ds_empresa[0][9]) ? $ds_empresa[0][9] : '';
	$logo_matriz =  !empty($ds_empresa[0][10]) ? $ds_empresa[0][10] : '';
	$regimen =  !empty($ds_empresa[0][11]) ? $ds_empresa[0][11] : 0;
	$clase_contribuyente =  !empty($ds_empresa[0][12]) ? $ds_empresa[0][12] : 0;

	 
      $nm_select = "
	SELECT
		nfc.id,
		nfc.serial,
		nfc.fecha,
		fc.doc_factura,
		nfc.cliente,
		CONCAT(p.cuenta, ' ', p.descripcion) as cuenta,
		nfc.observacion,
		nfc.saldo,
		nfc.vr_notaspend,
		nfc.tot_debito,
		nfc.tot_cre,
		nfc.tota_nota,
		nfc.estado
	FROM
		ndebito_fact_cliente nfc
		LEFT JOIN puc p ON p.id_puc = nfc.cta_cont_nota
		LEFT JOIN factura_caja fc ON fc.id_t = nfc.fact
	WHERE
		nfc.id = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maestro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_maestro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_maestro = false;
          $ds_maestro_erro = $this->Db->ErrorMsg();
      } 
;


	$cliente_id = $ds_maestro[0][4];

	$codigo_nd = !empty($ds_maestro[0][1]) ? $ds_maestro[0][1] : '';

	$observacion = !empty($ds_maestro[0][6]) ? $ds_maestro[0][6] : '';

	$saldo = !empty($ds_maestro[0][7]) ? $ds_maestro[0][7] : 0;
	$nota_pendiente = !empty($ds_maestro[0][8]) ? $ds_maestro[0][8] : 0;
	$total_debito = !empty($ds_maestro[0][9]) ? $ds_maestro[0][9] : 0;
	$total_credito = !empty($ds_maestro[0][10]) ? $ds_maestro[0][10] : 0;
	$total_nota = !empty($ds_maestro[0][11]) ? $ds_maestro[0][11] : 0;


	if(empty($logo_empresa)) { 
		$logo_empresa = $logo_matriz;
	} 

	$carpeta = 'img'.$empresa_nit; 
	$path = "../_lib/file/".$carpeta;
	$file = $path."/".$logo_empresa;


	 
      $nm_select = "
	SELECT 
		c.razon_social,
		c.nombre_comer,
		c.identificacion,
		c.regimen,
		c.mail,
		c.telefono,
		c.direccion,
		c.celular,
		CONCAT(
			(SELECT m.nombremunicipio FROM municipio m WHERE m.idmunicipios = c.municipio),
			',',
			(SELECT d.nombre FROM departamento d WHERE d.iddepartamento = c.departamento),
			' (CO)'
		)
	FROM 
		clientes c 	
	WHERE 
		c.id_cliente = '$cliente_id'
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

	$cliente_razon_social = !empty($ds_cliente[0][0]) ? $ds_cliente[0][0] : '';
	$cliente_nombre_comercial = !empty($ds_cliente[0][1]) ? $ds_cliente[0][1] : '';
	$cliente_identificacion = !empty($ds_cliente[0][2]) ? $ds_cliente[0][2] : '';
	$cliente_regimen = !empty($ds_cliente[0][3]) ? $ds_cliente[0][3] : '';
	$cliente_email = !empty($ds_cliente[0][4]) ? $ds_cliente[0][4] : '';
	$cliente_telefono = !empty($ds_cliente[0][5]) ? $ds_cliente[0][5] : '';
	$cliente_direccion = !empty($ds_cliente[0][6]) ? $ds_cliente[0][6] : '';
	$cliente_ciudad_dep = !empty($ds_cliente[0][7]) ? $ds_cliente[0][7] : '';



	 
      $nm_select = "
		SELECT
		tndc.nombre AS concepto,
		nd.cant,
		nd.vl_unitario,
		nd.vr_iva,
		(CASE
			WHEN nd.tipo_ret = 1 THEN 'RETEFUENTE'
			WHEN nd.tipo_ret = 2 THEN 'RETEIVA'
			ELSE 'RETEICA'
		END) AS tipo_rete,
		nd.vr_ret AS retefuente,
		nd.vr_otro AS impoconsumo,
		nd.total,
		nd.vr_reteiva,
		ti.porcentaje AS porcentaje_iva,
		tr.porcentaje AS porcentaje_ret,
		COALESCE(toi.porcentaje, 0) AS porcentaje_inc
	FROM 
		ndebito_detalle nd
		LEFT JOIN tabla_notas_deb_cre tndc ON tndc.id = nd.tipo_item
		LEFT JOIN tabla_iva ti ON ti.id = tndc.concepto_iva
		LEFT JOIN tipo_retenciones tr ON tr.id = tndc.concepto_ret
		LEFT JOIN tabla_otros_impuestos toi ON toi.id = tndc.otros_imp
	WHERE
		nd.idmaestro = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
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


	 
      $nm_select = "
	SELECT 
		fd.cufe_cude,
		fd.qr,
		fd.factura,
		fd.fecha,
		fd.datos,
		fd.pos
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 3 AND 
		fd.fta = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_dian = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_dian[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_dian = false;
          $ds_factura_dian_erro = $this->Db->ErrorMsg();
      } 
; 

	$ref_factura_asociada = !empty($ds_maestro[0][3]) ? $ds_maestro[0][3] : '';

	if(!empty($ds_factura_dian )){

		$cude = !empty($ds_factura_dian[0][0]) ? $ds_factura_dian[0][0] : '';
		$qr_notadebito = !empty($ds_factura_dian[0][1]) ? $ds_factura_dian[0][1] : '';



		if(!empty($ds_factura_dian[0][4])){
			$datos_json = json_decode($ds_factura_dian[0][4], true); 

			$fecha_genera_factura = date("d/m/Y H:i:s", strtotime($datos_json['date']));
			$fecha_vence_factura = date("d/m/Y H:i:s", strtotime($datos_json['date']));

			if (isset($datos_json['dataico_account_id'])) {
				$titulo_proveedor_tech = '<i>Software DATAICO fabricado por Proveedor Tecnológico DATAICO SAS 901223648</i>';
			} else {
				$titulo_proveedor_tech = '<i>Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP </i>';
			}
		}
	} else {

		$cude = $respuesta["uuid"];
		$qr_notadebito = $respuesta["qr_data"];
		$fecha_genera_factura = $respuesta["issue_date"];
		$fecha_vence_factura = $respuesta["expedition_date"];
		$titulo_proveedor_tech = '<i>Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP </i>';


	}



	 
      $nm_select = "
		SELECT 
		fd.cufe_cude,
		fd.factura,
		fd.fecha
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 1 AND 
		fd.factura = '$ref_factura_asociada'

"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_asociada = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_asociada[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_asociada = false;
          $ds_factura_asociada_erro = $this->Db->ErrorMsg();
      } 
;
	$cufe_header = '';
	$factura_asociada = '';
	$fecha_generacion_CUFE = '';
	if(!empty($ds_factura_asociada )){
		$cufe_header = $ds_factura_asociada[0][0];
		$factura_asociada = $ds_factura_asociada[0][1];
		$fecha_generacion_CUFE = date("d/m/Y H:i:s", strtotime($ds_factura_asociada[0][2]));
	} 


	 
      $nm_select = "
	SELECT
		COALESCE(SUM(nd.vr_iva), 0) AS valor_iva,
		COALESCE(SUM(ti.porcentaje), 0) AS porcentaje_iva
	FROM 
		ndebito_detalle nd
		LEFT JOIN tabla_notas_deb_cre tndc ON tndc.id = nd.tipo_item
		LEFT JOIN tabla_iva ti ON ti.id = tndc.concepto_iva
	WHERE
		 ti.porcentaje = 5 AND nd.idmaestro = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_5 = array();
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
                        $ds_iva_5[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_5 = false;
          $ds_iva_5_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT
		COALESCE(SUM(nd.vr_iva), 0) AS valor_iva,
		COALESCE(SUM(ti.porcentaje), 0) AS porcentaje_iva
	FROM 
		ndebito_detalle nd
		LEFT JOIN tabla_notas_deb_cre tndc ON tndc.id = nd.tipo_item
		LEFT JOIN tabla_iva ti ON ti.id = tndc.concepto_iva
	WHERE
		 ti.porcentaje = 19 AND nd.idmaestro = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_19 = array();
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
                        $ds_iva_19[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_19 = false;
          $ds_iva_19_erro = $this->Db->ErrorMsg();
      } 
; 

	 
      $nm_select = "
		SELECT
		COALESCE(SUM(nd.vr_ret), 0) AS retefuente,
		COALESCE(SUM(tr.porcentaje), 0)
	FROM 
		ndebito_detalle nd
		LEFT JOIN tabla_notas_deb_cre tndc ON tndc.id = nd.tipo_item
		LEFT JOIN tipo_retenciones tr ON tr.id = tndc.concepto_ret
	WHERE
		nd.idmaestro = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retefuente = array();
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
                        $ds_retefuente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retefuente = false;
          $ds_retefuente_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT
		COALESCE(SUM(nd.vr_otro), 0) AS impoconsumo,
		COALESCE(SUM(toi.porcentaje), 0)
	FROM 
		ndebito_detalle nd
		LEFT JOIN tabla_notas_deb_cre tndc ON tndc.id = nd.tipo_item
		LEFT JOIN tabla_otros_impuestos toi ON toi.id = tndc.otros_imp
	WHERE
		nd.idmaestro = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_impoconsumo = array();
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
                        $ds_impoconsumo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_impoconsumo = false;
          $ds_impoconsumo_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT
		COALESCE(SUM(nd.vr_reteiva), 0) AS reteiva,
		COALESCE(SUM(tr.porcentaje), 0)
	FROM 
		ndebito_detalle nd
		LEFT JOIN tabla_notas_deb_cre tndc ON tndc.id = nd.tipo_item
		LEFT JOIN tipo_retenciones tr ON tr.id = tndc.reteiva
	WHERE
		nd.idmaestro = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_reteiva = array();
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
                        $ds_reteiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_reteiva = false;
          $ds_reteiva_erro = $this->Db->ErrorMsg();
      } 
;



	$pdf = new DocPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LETTER', true, 'UTF-8', false);

	$pdf->SetDisplayMode('real', 'default', '110');

	$pdf->SetCreator('TerApps'); 
	$pdf->SetAuthor('T-ONE ERP');
	$pdf->SetTitle('DOCUMENTO_'.$codigo_nd);
	$pdf->SetSubject('Factura');

	$pdf->setUrlLogo($file);
	$pdf->setwidthLeftHeader('45%');
	$pdf->setwidthRightHeader('55%');
	$pdf->setHeaderTitle($titulo_nota_debito);
	$pdf->setRepresentacionGrafica('Representación Gráfica');
	$pdf->setCodigo($codigo_nd);
	$pdf->setCUFE($cude);
	$pdf->setTituloCU('CUDE:');
	$pdf->setNit($empresa_nit);
	$pdf->setRazonSocial($empresa_razon_social);
	$pdf->setTipoOperacion('Estandar');

	$pdf->setFacturaAsociada($factura_asociada);
	$pdf->setFechaGeneracionCUFE($fecha_generacion_CUFE);
	$pdf->setCUFEHEADER($cufe_header);






	$apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

	$size = '500x500';  

	$chl = urlencode($qr_notadebito);  

	$url = "$apiUrl?size=$size&data=$chl";

	if(!empty($qr_notadebito)){
		$pdf->setTituloProveedorTec($titulo_proveedor_tech);
		$pdf->setQr($url);
	}

	$obligacion_empresa =  $regimen == 1 ? 'IVA' : 'NO APLICA';

	$obligacion_cliente =  $cliente_regimen == 1 ? 'IVA' : 'NO APLICA';

	switch ($clase_contribuyente) {
		case 0:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 1:
			$pdf->setContribuyente('Somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 2:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('Somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 3:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('Somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
	}


	$pdf->setMoneda('COP');

	$pdf->setTipoDocumento('NOTA_DEBITO');

	$pdf->setFechaGenera($fecha_genera_factura);
	$pdf->setFechaVence($fecha_vence_factura);

	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

	$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
	$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

	$pdf->SetMargins(6, 10, 6);

	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

	$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	$pdf->setFontSubsetting(true);

	if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
		require_once(dirname(__FILE__).'/lang/eng.php');
		$pdf->setLanguageArray($l);
	}

	$pdf->SetFont( 'dejavusans', '', 10 );

	$pdf->AddPage();

	$pdf->SetTopMargin(65);

	$html2 = '
	<style>
	h1 {
		text-align: center;
	}
	.right-border {
  		border-right: 1px solid black;
	}
	.top-border {
		border-top: 1px solid black;
	}
	</style>
	<table cellpadding="5">
		<tr>
			<th class="right-border"><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL EMISOR</h1></th>
			<th><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL CLIENTE</h1></th>
		</tr>
		<tr>
			<td class="right-border top-border">

				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 11px">Razón Social</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Nombre Comercial</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_nom_comercial.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">NIT</td>
						<td style="width: 70%; font-size: 11px">'. $empresa_nit.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Obligación</td>
						<td style="width: 70%; font-size: 11px">'. $obligacion_empresa . '</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Email</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_correo.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Teléfono</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_telefono.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">
							Dirección
						</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_direccion.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 11px">'. $empresa_ciudad_depa.'</td>
					</tr>
				</table>
			</td>
			<td class="top-border">
				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 11px">Razón Social</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Nombre Comercial</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_nombre_comercial.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">NIT</td>
						<td style="width: 70%; font-size: 11px">'.$cliente_identificacion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Obligación</td>
						<td style="width: 70%; font-size: 11px">'. $obligacion_cliente .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Email</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_email .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Teléfono</td>
						<td style="width: 70%; font-size: 11px">'.$cliente_telefono .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Dirección</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_direccion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 11px">'. $cliente_ciudad_dep .'</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
';

	$pdf->writeHTML($html2, true, false, false, false, '');

	$table_body = '';

	$cont = 0;
	if(!empty($ds_detalle )){
		foreach($ds_detalle  as $value){

			$cont++;

			$texto_inc =  $value[11] > 0 ? ', INC <span>'.floatval($value[11]).'</span>' : '';

			$table_body .= '<tr nobr="true">
			<td style="text-align: left;">'. ($cont) .'</td>
			<td style="text-align: left;"></td>
			<td style="text-align: left;">'. $value[0] .'</td>
			<td style="text-align: right;">'. floatval($value[1]) .'</td>
			<td style="text-align: center;"></td>
			<td style="text-align: right;">$'. number_format($value[2], 2, ",", ".") .'</td>
			<td style="text-align: center; font-size:8px">IVA <span>'. floatval($value[9]).'%</span> '. $texto_inc .'</td>
			<td style="text-align: right;">$'. number_format($value[2], 2, ",", ".") .'</td>
			<td style="text-align: right;">$'. number_format($value[7], 2, ",", ".") .'</td>
		</tr>';
		}
	}


	$html3 = '
	<style>
	th {
		border-top: 1px solid black;
		border-bottom: 1px solid black;
		font-size: 14px;
	}
	td {
		padding 50px;
		font-size: 9px;
		border-bottom: 1px solid black;
	}
	</style>
	<table cellpadding="4">
		<tr nobr="true">
			<th style="width: 3%; text-align: left; font-size: 9px;">No</th>
			<th style="width: 6%; text-align: left;">REF</th>
			<th style="width: 30%; text-align: left;">DESCRIPCION</th>
			<th style="width: 7%; text-align: right;">CANT</th>
			<th style="width: 6%; text-align: center;">U/M</th>
			<th style="width: 12%; text-align: right;">PRECIO</th>
			<th style="width: 10%; text-align: center;">IMP</th>
			<th style="width: 12%; text-align: right;">SUBTOTAL</th>
			<th style="width: 14%; text-align: right;">TOTAL ITEM</th>		
		</tr>
		'.$table_body.'
		<span style="font-size: 9px;">Total items: '.$cont.'</span>
	</table>
';


	$pdf->writeHTML($html3, true, false, true, false, '');

	$nota_debito_resumen = '';

	if($saldo > 0){
		$nota_debito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Saldo Factura</td>
			<td style="text-align: right;">$'. number_format($saldo, 2, ",", ".") .'</td>
		</tr>';
	}

	if($total_debito > 0){
		$nota_debito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Total Débito</td>
			<td style="text-align: right;">-$'. number_format($total_debito, 2, ",", ".") .'</td>
		</tr>';
	}

	if($total_credito > 0){
		$nota_debito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Total Crédito</td>
			<td style="text-align: right;">$'. number_format($total_credito, 2, ",", ".") .'</td>
		</tr>';
	}

	if($nota_pendiente > 0){
		$nota_debito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Notas Pendientes</td>
			<td style="text-align: right;">$'. number_format($nota_pendiente, 2, ",", ".") .'</td>
		</tr>';
	}



	if($ds_iva_5[0][0] > 0){
		$nota_debito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>'.floatval($ds_iva_5[0][1]).'%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_5[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if($ds_iva_19[0][0] > 0){
		$nota_debito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>'.floatval($ds_iva_19[0][1]).'%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_19[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if($ds_impoconsumo[0][0] > 0){
		$nota_debito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>INC <span>'.floatval($ds_impoconsumo[0][1]).'%</span></td>
			<td style="text-align: right;">$' . number_format($ds_impoconsumo[0][0], 2, ",", ".") . '</td>
		</tr>';
	} 


	if($ds_retefuente[0][0] > 0){
		$nota_debito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE FUENTE <span>'.floatval($ds_retefuente[0][1]).'%</span></td>
			<td style="text-align: right;">-$'. number_format($ds_retefuente[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if($ds_reteiva[0][0] > 0){
		$nota_debito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE IVA <span>'.floatval($ds_reteiva[0][1]).'%</span></td>
			<td style="text-align: right;">-$'. number_format($ds_reteiva[0][0], 2, ",", ".") .'</td>
		</tr>';
	}


	$td_medios_pago = '';
	

	$table_total_en_letras = "";
	

	$html4 = '
	<style>
	.bordes {
		border-top: 1px solid black
	}
	</style>
	<table>
			<tr>
				<td>
					<table cellpadding="4">
						'. $td_medios_pago .'
						'.$table_total_en_letras.'
					</table>
				</td>
				<td>
					<table cellpadding="4">

						'.$nota_debito_resumen.'
						<tr style="font-size: 18px;">
							<td class="bordes">Total Nota</td>
							<td class="bordes" style="text-align: right;">$' . number_format($total_nota, 2, ",", ".") . '</td>
						</tr>

					</table>
				</td>
			</tr>
	</table>

'; 


	$pdf->writeHTML($html4, true, false, false, false, '');

	$html5 = '';

	if(!empty($observacion)){
		$html5 = '
	<span style="font-size: 10px;">'. $observacion .'</span><br/>
	<span style="font-size: 10px;">'. $pie_factura_pdf .'</span><br/>
	';
	}else{
		$html5 = '
	<span style="font-size: 10px;">'. $pie_factura_pdf .'</span><br/>
';
	} 



	$pdf->writeHTML($html5, true, false, false, false, ''); 


	$html6 = '
	<table cellpadding="5">
		<tr>
			<td width="10%"></td>
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>			
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>
		</tr>
		<tr>
			<td></td>
			<td align="center">FIRMA EMISOR</td>			
			<td></td>			
			<td align="center">FIRMA CLIENTE</td>			
			<td></td>
		</tr>
	</table>';


	$pdf->writeHTML($html6, true, false, false, false, '');

	$link_nota_debito =  $_SERVER['DOCUMENT_ROOT'] . "_lib/tmp/DOCUMENTO_NOTA_DEBITO".$codigo_nd.".pdf";

	$pdf->Output($link_nota_debito, 'F');

	return $link_nota_debito;
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function generar_pdf_doc_soporte_server($causacion_id, $respuesta){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$link_doc_soporte = "";
	$this->init_tcpdf();

	$id_causacion = $causacion_id;
	$cuds = '';
	$qr_factura = '';
	$codigo_doc_soporte = '';
	$titulo_doc_soporte = '';
	$resolucion = '';
	$observacion = '';
	$fecha_genera_factura = '';
	$fecha_vence_factura = '';
	$fecha_validacion_factura = '';
	$titulo_proveedor_tech= '';
	$medio_pago = '';

	 
      $nm_select = "
	SELECT 
		e.razonsocial,
		(SELECT m.nomcomercial FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.nit FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		e.correo,
		e.telempresa,
		e.direccion,
		CONCAT((select nombremunicipio FROM municipio where idmunicipios=e.municipio),', ',(select nombre from departamento where iddepartamento=e.departamento),' (CO)'),
		(SELECT (SELECT r.descripcion FROM regimen r WHERE r.id = regimen) FROM empresa_matriz WHERE codigoempresa = e.id_matriz),
		e.pie_facturapdf,
		e.logo,
		(SELECT m.logo FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.regimen FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.clase_contribuyente FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz)
	FROM 
		empresa e
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa = false;
          $ds_empresa_erro = $this->Db->ErrorMsg();
      } 
;

	$empresa_razon_social =  !empty($ds_empresa[0][0]) ? $ds_empresa[0][0] : '';
	$empresa_nom_comercial =  !empty($ds_empresa[0][1]) ? $ds_empresa[0][1] : '';
	$empresa_nit =  !empty($ds_empresa[0][2]) ? $ds_empresa[0][2] : '';
	$empresa_correo =  !empty($ds_empresa[0][3]) ? $ds_empresa[0][3] : '';
	$empresa_telefono =  !empty($ds_empresa[0][4]) ? $ds_empresa[0][4] : '';
	$empresa_direccion =  !empty($ds_empresa[0][5]) ? $ds_empresa[0][5] : '';
	$empresa_ciudad_depa =  !empty($ds_empresa[0][6]) ? $ds_empresa[0][6] : '';
	$empresa_regimen =  !empty($ds_empresa[0][7]) ? $ds_empresa[0][7] : '';
	$pie_factura_pdf =  !empty($ds_empresa[0][8]) ? $ds_empresa[0][8] : '';
	$logo_empresa =  !empty($ds_empresa[0][9]) ? $ds_empresa[0][9] : '';
	$logo_matriz =  !empty($ds_empresa[0][10]) ? $ds_empresa[0][10] : '';
	$regimen =  !empty($ds_empresa[0][11]) ? $ds_empresa[0][11] : 0;
	$clase_contribuyente =  !empty($ds_empresa[0][12]) ? $ds_empresa[0][12] : 0;


	 
      $nm_select = "
	SELECT 
		t.id, 
		date(fechacausacion), 
		t.fecha_facturap,
		p.razon_social,
		CONCAT(p.identificacion, ' ', p.digito_verifica),
		t.observacion,
		p.telefono_empresa,
		p.correo_contacto,
		t.cant_items,
		t.reteiva,
		t.reteica,
		t.retefuente,
		t.total,
		t.descuento,
		t.iva,
		t.valorbruto,
		t.subtotal,
		(select razonsocial from centrocostos where codigoempresa =  t.ofsolicita),
		t.serial, 
		t.letras, 
		t.factura_proveedor, 
		t.dpp_porcentaje, 
		t.cond_pago, 
		t.flete,
		t.flete_contra,
		t.seguro,
		t.acarreos,
		t.observacion,
		(select tipo from tipo_cuenta where id_t = t.cuenta),
		t.usuariocausacion,
		t.resolucion_dian,
		t.doc_equivalente,
		t.imp_consumo,
		t.sobretasa,
		t.ofsolicita,
		p.regimen,
		p.direccion,
		CONCAT((select nombremunicipio FROM municipio where idmunicipios=p.municipio),', ',(select nombre from departamento where iddepartamento=p.departamento),' (CO)'),
		p.nom_comercial
	FROM
		_tmp_orden_compra t
		LEFT JOIN proveedores p ON p.idproveedores = t.proveedorid
	WHERE 
		t.id = '$id_causacion'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsoc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

	$proveedor_razon_social = !empty($dsoc[0][3]) ? $dsoc[0][3] : '';
	$proveedor_nom_comercial = !empty($dsoc[0][38]) ? $dsoc[0][38] : '';
	$fecha_vence_factura =  date("d/m/Y H:i:s", strtotime($dsoc[0][2]));
	$codigo_doc_soporte = !empty($dsoc[0][18]) ? $dsoc[0][18] : '';

	$aux_identificacion_prov = !empty($dsoc[0][4]) ? $dsoc[0][4] : '';
	$tmp_identificacion = explode(' ', $aux_identificacion_prov);
	$proveedor_identificacion = $tmp_identificacion[0];

	$proveedor_regimen  = !empty($dsoc[0][35]) ? $dsoc[0][35] : '';
	$obligacion_proveedor =  $proveedor_regimen == 1 ? 'IVA' : 'NO APLICA';

	$proveedor_email = !empty($dsoc[0][7]) ? $dsoc[0][7] : '';

	$aux_telefono_prov = !empty($dsoc[0][6]) ? $dsoc[0][6] : '';
	$tmp_telefono = explode(' ', $aux_telefono_prov);
	$proveedor_telefono = $tmp_telefono[0];

	$proveedor_direccion = !empty($dsoc[0][36]) ? $dsoc[0][36] : '';
	$proveedor_ciudad_dep = !empty($dsoc[0][37]) ? $dsoc[0][37] : '';

	$resolucion = !empty($dsoc[0][30]) ? $dsoc[0][30] : '';

	$observacion =  !empty($dsoc[0][5]) ? $dsoc[0][5] : '';
	$valor_total_letras =  !empty($dsoc[0][19]) ? "SON: " . $dsoc[0][19] : "";

	$descuento =  !empty($dsoc[0][13]) ? $dsoc[0][13] : '';
	$impoconsumo = !empty($dsoc[0][32]) ? $dsoc[0][32] : '';
	$sobretasa = !empty($dsoc[0][33]) ? $dsoc[0][33] : '';
	$re_iva = !empty($dsoc[0][9]) ? $dsoc[0][9] : '';
	$re_ica = !empty($dsoc[0][10]) ? $dsoc[0][10] : '';
	$retefuente =  !empty($dsoc[0][11]) ? $dsoc[0][11] : '';
	$subtotal_ds = !empty($dsoc[0][16]) ? $dsoc[0][16] : '';
	$valor_neto =  !empty($dsoc[0][12]) ? $dsoc[0][12] : '';


	if(empty($logo_empresa)) { 
		$logo_empresa = $logo_matriz;
	} 

	$carpeta = 'img'.$empresa_nit; 
	$path = "../_lib/file/".$carpeta;
	$file = $path."/".$logo_empresa;


	 
      $nm_select = "
	SELECT 
		(SELECT LPAD(referencia_anter,6,'0') FROM articulo WHERE idarticulo = articulo) AS ref,
		nombre_art,
		recibida,
		valor,
		dscto,
		iva,
		total,
		dpp_art,
		(SELECT m.nemonico FROM medidas m WHERE m.id = un_medida) AS medida,
		porcentaje_iva
	FROM 
    	_tmp_detalle_orden_compra
	WHERE idcausacion = '$id_causacion' 

"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsdetalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsdetalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsdetalle = false;
          $dsdetalle_erro = $this->Db->ErrorMsg();
      } 
;



	 
      $nm_select = "
	SELECT 
		fd.cufe_cude,
		fd.qr,
		fd.factura,
		fd.fecha,
		fd.datos 
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 5 AND 
		fd.fta = '$id_causacion'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_dian = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_dian[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_dian = false;
          $ds_factura_dian_erro = $this->Db->ErrorMsg();
      } 
;

	$codigo_factura = '';
	if(!empty($ds_factura_dian )){

		$cuds = !empty($ds_factura_dian[0][0]) ? $ds_factura_dian[0][0] : '';
		$qr_factura = !empty($ds_factura_dian[0][1]) ? $ds_factura_dian[0][1] : '';
		$codigo_factura = !empty($ds_factura_dian[0][2]) ? $ds_factura_dian[0][2] : '';
		$fecha_genera_factura  = date("d/m/Y H:i:s", strtotime($ds_factura_dian[0][3]));

		if(!empty($ds_factura_dian[0][4])){
			$datos_json = json_decode($ds_factura_dian[0][4], true); 

			if (isset($datos_json['dataico_account_id'])) {
				$titulo_proveedor_tech = 'Software DATAICO fabricado por Proveedor Tecnológico DATAICO SAS 901223648';
			} else {
				$titulo_proveedor_tech = 'Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP ';
			}
		}
	} else {

		$cuds = $respuesta["uuid"];
		$qr_factura = $respuesta["qr_data"];
		$codigo_factura = $respuesta["number"];
		$fecha_genera_factura = $respuesta["issue_date"];
		$titulo_proveedor_tech = 'Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP ';

	}

	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(tdoc.iva), 0)
	FROM 
		_tmp_detalle_orden_compra tdoc
	WHERE 
		tdoc.porcentaje_iva = 5 AND
		tdoc.idcausacion =  '$id_causacion'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_5 = array();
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
                        $ds_iva_5[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_5 = false;
          $ds_iva_5_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(tdoc.iva), 0)
	FROM 
		_tmp_detalle_orden_compra tdoc
	WHERE 
		tdoc.porcentaje_iva = 19 AND
		tdoc.idcausacion =  '$id_causacion'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_19 = array();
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
                        $ds_iva_19[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_19 = false;
          $ds_iva_19_erro = $this->Db->ErrorMsg();
      } 
;

	$pdf = new DocPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LETTER', true, 'UTF-8', false);


	$pdf->SetCreator('TerApps'); 
	$pdf->SetAuthor('T-ONE ERP');
	$pdf->SetTitle('Documento ' . $codigo_doc_soporte);
	$pdf->SetSubject('Documento Soporte - Factura');

	$pdf->setUrlLogo($file);
	$pdf->setwidthLeftHeader('45%');
	$pdf->setwidthRightHeader('55%');
	$titulo_doc_soporte = "Documento soporte en adquisiciones efectuadas a no obligados a facturar";
	$pdf->setHeaderTitle($titulo_doc_soporte);
	$pdf->setRepresentacionGrafica('Representación Gráfica');
	$pdf->setCodigo($codigo_doc_soporte);
	$pdf->setCUFE($cuds);
	$pdf->setTituloCU('CUDS:');
	$pdf->setNit($empresa_nit);
	$pdf->setRazonSocial($empresa_razon_social);
	$pdf->setFormaPago('CRÉDITO');
	$pdf->setTipoOperacion('Estandar');







	$apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

	$size = '500x500';  

	$chl = urlencode($qr_factura);  

	$url = "$apiUrl?size=$size&data=$chl";

	if(!empty($qr_factura)){
		$pdf->setTituloProveedorTec($titulo_proveedor_tech);
		$pdf->setQr($url);
	}

	$obligacion_empresa =  $regimen == 1 ? 'IVA' : 'NO APLICA';

	switch ($clase_contribuyente) {
		case 0:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 1:
			$pdf->setContribuyente('Somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 2:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('Somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 3:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('Somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
	}


	$pdf->setMoneda('COP');
	$pdf->setRegimen($empresa_regimen);

	$pdf->setTipoDocumento('DOC_SOPORTE');

	$pdf->setFechaGenera($fecha_genera_factura);
	$pdf->setFechaVence($fecha_vence_factura);
	$pdf->setResolucion($resolucion);

	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

	$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
	$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

	$pdf->SetMargins(6, 10, 6);

	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

	$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	$pdf->setFontSubsetting(true);

	if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
		require_once(dirname(__FILE__).'/lang/eng.php');
		$pdf->setLanguageArray($l);
	}

	$pdf->SetFont( 'dejavusans', '', 10 );

	$pdf->AddPage();

	$pdf->SetTopMargin(60);

	$html2 = '
	<style>
	h1 {
		text-align: center;
	}
	.right-border {
  		border-right: 1px solid black;
	}
	.top-border {
		border-top: 1px solid black;
	}
	</style>
	<table cellpadding="5">
		<tr>
			<th class="right-border"><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL EMISOR</h1></th>
			<th><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL PROVEEDOR</h1></th>
		</tr>
		<tr>
			<td class="right-border top-border">

				<table cellpadding="1">
					<tr>
						<td style="width: 35%; font-size: 11px">Razón Social</td>
						<td style="width: 65%; font-size: 11px">'.$empresa_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Nombre Comercial</td>
						<td style="width: 65%; font-size: 11px">'.$empresa_nom_comercial.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">NIT</td>
						<td style="width: 65%; font-size: 11px">'. $empresa_nit.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Obligación</td>
						<td style="width: 65%; font-size: 11px">'. $obligacion_empresa . '</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Email</td>
						<td style="width: 65%; font-size: 11px">'.$empresa_correo.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Teléfono</td>
						<td style="width: 65%; font-size: 11px">'.$empresa_telefono.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">
							Dirección
						</td>
						<td style="width: 65%; font-size: 11px">'.$empresa_direccion.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 65%; font-size: 11px">'. $empresa_ciudad_depa.'</td>
					</tr>
				</table>
			</td>
			<td class="top-border">
				<table cellpadding="1">
					<tr>
						<td style="width: 35%; font-size: 11px">Razón Social</td>
						<td style="width: 65%; font-size: 11px">'. $proveedor_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Nombre Comercial</td>
						<td style="width: 65%; font-size: 11px">'.$proveedor_nom_comercial.'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">NIT</td>
						<td style="width: 65%; font-size: 11px">'.$proveedor_identificacion .'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Obligación</td>
						<td style="width: 65%; font-size: 11px">'. $obligacion_proveedor .'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Email</td>
						<td style="width: 65%; font-size: 11px">'. $proveedor_email .'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Teléfono</td>
						<td style="width: 65%; font-size: 11px">'.$proveedor_telefono .'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Dirección</td>
						<td style="width: 65%; font-size: 11px">'. $proveedor_direccion .'</td>
					</tr>
					<tr>
						<td style="width: 35%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 65%; font-size: 11px">'. $proveedor_ciudad_dep .'</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
';

	$pdf->writeHTML($html2, true, false, false, false, '');

	$table_body = '';

	$cont = 0;

	foreach($dsdetalle  as $value){

		$cont++;


		$table_body .= '<tr nobr="true">
			<td style="text-align: left;">'. ($cont) .'</td>
			<td style="text-align: left;">'. $value[0] .'</td>
			<td style="text-align: left;">'. $value[1] .'</td>
			<td style="text-align: right;">'. floatval($value[2]) .'</td>
			<td style="text-align: center;">'. $value[8] .'</td>
			<td style="text-align: right;">$'. number_format($value[3], 2, ",", ".") .'</td>

			<td style="text-align: right;">$'. number_format($value[3], 2, ",", ".") .'</td>
			<td style="text-align: right;">$'. number_format($value[6], 2, ",", ".") .'</td>
		</tr>';
	}


	$html3 = '
	<style>
	th {
		border-top: 1px solid black;
		border-bottom: 1px solid black;
		font-size: 14px;
	}
	td {
		padding 50px;
		font-size: 9px;
		border-bottom: 1px solid black;
	}
	</style>
	<table cellpadding="4">
		<tr nobr="true">
			<th style="width: 3%; text-align: left; font-size: 9px;">No</th>
			<th style="width: 6%; text-align: left;">REF</th>
			<th style="width: 40%; text-align: left;">DESCRIPCION</th>
			<th style="width: 7%; text-align: right;">CANT</th>
			<th style="width: 6%; text-align: center;">U/M</th>
			<th style="width: 12%; text-align: right;">PRECIO</th>

			<th style="width: 12%; text-align: right;">SUBTOTAL</th>
			<th style="width: 14%; text-align: right;">TOTAL ITEM</th>		
		</tr>
		'.$table_body.'
		<span style="font-size: 9px;">Total items: '.$cont.'</span>
	</table>
';

	$pdf->writeHTML($html3, true, false, true, false, '');

	$doc_soporte_resumen = '';

	if($descuento > 0){

		$doc_soporte_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Descuento</td>
			<td style="text-align: right;">$'. number_format($descuento, 2, ",", ".") .'</td>
		</tr>';
	} 

	if($impoconsumo > 0){
		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>INC (+)</td>
			<td style="text-align: right;">-$'. number_format($impoconsumo, 2, ",", ".") .'</td>
		</tr>';
	} 

	if($sobretasa > 0){

		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>SOBRETASA (+)</td>
			<td style="text-align: right;">-$'. number_format($sobretasa, 2, ",", ".") .'</td>
		</tr>';
	}


	if($ds_iva_5[0][0] > 0){

		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>5%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_5[0][0], 2, ",", ".") .'</td>
		</tr>';
	}


	if($ds_iva_19[0][0] > 0){

		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>19%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_19[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if($re_iva > 0){

		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE IVA (-)</td>
			<td style="text-align: right;">-$'. number_format($re_iva, 2, ",", ".") .'</td>
		</tr>';
	} 

	if($re_ica > 0){

		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE ICA (-)</td>
			<td style="text-align: right;">-$'. number_format($re_ica, 2, ",", ".") .'</td>
		</tr>';
	} 


	if($retefuente > 0){

		$doc_soporte_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE FUENTE (-)</td>
			<td style="text-align: right;">-$'. number_format($retefuente, 2, ",", ".") .'</td>
		</tr>';
	} 


	$table_total_en_letras = '';
	if (!empty($valor_total_letras)) {
		$table_total_en_letras = 
			'<tr style="font-weight: normal; font-size: 10px;">
			<td width = "80%">'.$valor_total_letras.'</td>
			<td width = "20%"></td>
		</tr>';
	}

	$html4 = '
	<style>
	.bordes {
		border-top: 1px solid black
	}
	</style>
	<table>
			<tr>
				<td>
					<table cellpadding="4">

						'.$table_total_en_letras.'
					</table>
				</td>
				<td>
					<table cellpadding="4">
						<tr style="font-weight: normal; font-size: 14px;">
							<td>Subtotal</td>
							<td style="text-align: right;">$'. number_format($subtotal_ds, 2, ",", ".") .'</td>
						</tr>
						'.$doc_soporte_resumen.'
						<tr style="font-size: 18px;">
							<td class="bordes">Total a Pagar</td>
							<td class="bordes" style="text-align: right;">$' . number_format($valor_neto, 2, ",", ".") . '</td>
						</tr>

					</table>
				</td>
			</tr>
	</table>

';


	$pdf->writeHTML($html4, true, false, false, false, '');


	$html5 = '';

	if(!empty($observacion)){
		$html5 = '<span style="font-size: 10px;">'. $observacion .'</span><br/>';
	}



	$pdf->writeHTML($html5, true, false, false, false, ''); 


	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();

	$html6 = '
	<table cellpadding="5">
		<tr>
			<td width="10%"></td>
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>			
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>
		</tr>
		<tr>
			<td></td>
			<td align="center">FIRMA EMISOR</td>			
			<td></td>			
			<td align="center">FIRMA CLIENTE</td>			
			<td></td>
		</tr>
	</table>';


	$pdf->writeHTML($html6, true, false, false, false, '');

	$link_doc_soporte = $_SERVER['DOCUMENT_ROOT'] . "_lib/tmp/documento_soporte".$codigo_factura.".pdf";

	$pdf->Output($link_doc_soporte, 'F');

	return $link_doc_soporte;
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function generar_pdf_nota_doc_soporte_server($nota_doc_id, $respuesta){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$link_nota_doc_soporte = "";

	$this->init_tcpdf();

	$id_nd = $nota_doc_id;
	$cufe = '';
	$qr_factura = '';
	$codigo_nd = '';
	$fecha_genera_factura = '';
	$fecha_vence_factura = '';
	$titulo_tipo_nota_documento_soporte = "Nota de ajuste del documento soporte en adquisiciones efectuadas a sujetos no obligados a expedir factura o documento equivalente";
	$tiene_orden_compra = false;
	$orden_compra = '';
	$titulo_proveedor_tech = '';
	$medio_pago = '';

	 
      $nm_select = "
	SELECT 
		e.razonsocial,
		(SELECT m.nomcomercial FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.nit FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		e.correo,
		e.telempresa,
		e.direccion,
		CONCAT((select nombremunicipio FROM municipio where idmunicipios=e.municipio),', ',(select nombre from departamento where iddepartamento=e.departamento),' (CO)'),
		(SELECT (SELECT r.descripcion FROM regimen r WHERE r.id = regimen) FROM empresa_matriz WHERE codigoempresa = e.id_matriz),
		e.pie_facturapdf,
		e.logo,
		(SELECT m.logo FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.regimen FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz),
		(SELECT m.clase_contribuyente FROM empresa_matriz m WHERE m.codigoempresa = e.id_matriz)
	FROM 
		empresa e
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa = false;
          $ds_empresa_erro = $this->Db->ErrorMsg();
      } 
;

	$empresa_razon_social =  !empty($ds_empresa[0][0]) ? $ds_empresa[0][0] : '';
	$empresa_nom_comercial =  !empty($ds_empresa[0][1]) ? $ds_empresa[0][1] : '';
	$empresa_nit =  !empty($ds_empresa[0][2]) ? $ds_empresa[0][2] : '';
	$empresa_correo =  !empty($ds_empresa[0][3]) ? $ds_empresa[0][3] : '';
	$empresa_telefono =  !empty($ds_empresa[0][4]) ? $ds_empresa[0][4] : '';
	$empresa_direccion =  !empty($ds_empresa[0][5]) ? $ds_empresa[0][5] : '';
	$empresa_ciudad_depa =  !empty($ds_empresa[0][6]) ? $ds_empresa[0][6] : '';
	$empresa_regimen =  !empty($ds_empresa[0][7]) ? $ds_empresa[0][7] : '';
	$pie_factura_pdf =  !empty($ds_empresa[0][8]) ? $ds_empresa[0][8] : '';
	$logo_empresa =  !empty($ds_empresa[0][9]) ? $ds_empresa[0][9] : '';
	$logo_matriz =  !empty($ds_empresa[0][10]) ? $ds_empresa[0][10] : '';
	$regimen =  !empty($ds_empresa[0][11]) ? $ds_empresa[0][11] : 0;
	$clase_contribuyente =  !empty($ds_empresa[0][12]) ? $ds_empresa[0][12] : 0;

	 
      $nm_select = "
	SELECT 
		fecha,
		nota,
		factura, 
		concepto, 
		observacion, 
		proveedor, 
		valor_nota, 
		fechanotaprovee,
		reteica, 
		reteiva, 
		retefuente, 
		iva, 
		descuento,
		subtotal, 
		base_calculo, 
		serial, 
		(SELECT nombre FROM empresa_subcentrocosto WHERE id = subcentro),
		v_letras
	FROM 
		notacredito 
	WHERE 
		idt = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nd = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nd = false;
          $ds_nd_erro = $this->Db->ErrorMsg();
      } 
;

	

	$proveedor_id = $ds_nd[0][5];

	$codigo_nd = !empty($ds_nd[0][15]) ? $ds_nd[0][15] : '';

	$total_bruto = !empty($ds_nd[0][13]) ? $ds_nd[0][13] : '';
	$descuento = !empty($ds_nd[0][12]) ? $ds_nd[0][12] : '';
	$subtotal_nd = !empty($ds_nd[0][14]) ? $ds_nd[0][14] : '';
	$retefuente = !empty($ds_nd[0][10]) ? $ds_nd[0][10] : '';
	$rete_iva = !empty($ds_nd[0][9]) ? $ds_nd[0][9] : '';
	$rete_ica = !empty($ds_nd[0][8]) ? $ds_nd[0][8] : '';

	$valor_neto = !empty($ds_nd[0][6]) ? $ds_nd[0][6] : ''; 
	$valor_total_letras =  !empty($ds_nd[0][17]) ? "SON: " . $ds_nd[0][17] : '';
	$observacion = !empty($ds_nd[0][4]) ? $ds_nd[0][4] : '';



	if(empty($logo_empresa)) { 
		$logo_empresa = $logo_matriz;
	} 

	$carpeta = 'img'.$empresa_nit; 
	$path = "../_lib/file/".$carpeta;
	$file = $path."/".$logo_empresa;


	 
      $nm_select = "
	SELECT 
		p.razon_social,
		p.nom_comercial,
		p.identificacion,
		p.regimen,
		p.correo_contacto,
		p.telefono_empresa,
		p.direccion,
		CONCAT(
			(SELECT m.nombremunicipio FROM municipio m WHERE m.idmunicipios = p.municipio),
			',',
			(SELECT d.nombre FROM departamento d WHERE d.iddepartamento = p.departamento),
			' (CO)'
		)
	FROM 
		proveedores p 	
	WHERE 
		p.idproveedores = '$proveedor_id'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_proveedor = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_proveedor[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_proveedor = false;
          $ds_proveedor_erro = $this->Db->ErrorMsg();
      } 
;

	$proveedor_razon_social = !empty($ds_proveedor[0][0]) ? $ds_proveedor[0][0] : '';
	$proveedor_nombre_comercial = !empty($ds_proveedor[0][1]) ? $ds_proveedor[0][1] : '';
	$proveedor_identificacion = !empty($ds_proveedor[0][2]) ? $ds_proveedor[0][2] : '';
	$proveedor_regimen = !empty($ds_proveedor[0][3]) ? $ds_proveedor[0][3] : '';
	$proveedor_email = !empty($ds_proveedor[0][4]) ? $ds_proveedor[0][4] : '';
	$proveedor_telefono = !empty($ds_proveedor[0][5]) ? $ds_proveedor[0][5] : '';
	$proveedor_direccion = !empty($ds_proveedor[0][6]) ? $ds_proveedor[0][6] : '';
	$proveedor_ciudad_dep = !empty($ds_proveedor[0][7]) ? $ds_proveedor[0][7] : '';



	 
      $nm_select = "
		SELECT 
		(select referencia_anter from articulo where idarticulo=articulo), 
		(SELECT nombre FROM articulo WHERE idarticulo=articulo), 
		cant,
		(SELECT m.nemonico from medidas m WHERE m.id = un_medida),
		vruni,
		descuento, 
		iva,
		total,
		porcentaje_iva,
		impoconsumo_valor
	FROM 
		notacredito_detalle 
	WHERE  
		notacreditoid = '$id_nd'		
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $nd_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $nd_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $nd_detalle = false;
          $nd_detalle_erro = $this->Db->ErrorMsg();
      } 
;







	 
      $nm_select = "
	SELECT 
		fd.cufe_cude,
		fd.qr,
		fd.factura,
		fd.fecha,
		fd.datos,
		fd.pos
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 6 AND 
		fd.fta = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_dian = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_dian[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_dian = false;
          $ds_factura_dian_erro = $this->Db->ErrorMsg();
      } 
; 
	$ref_documento_asociado = !empty($ds_factura_dian[0][5]) ? $ds_factura_dian[0][5] : '';

	if(!empty($ds_factura_dian )){

		$cufe = !empty($ds_factura_dian[0][0]) ? $ds_factura_dian[0][0] : '';
		$qr_factura = !empty($ds_factura_dian[0][1]) ? $ds_factura_dian[0][1] : '';



		if(!empty($ds_factura_dian[0][4])){
			$datos_json = json_decode($ds_factura_dian[0][4], true); 

			$fecha_genera_factura = date("d/m/Y H:i:s", strtotime($datos_json['date']));
			$fecha_vence_factura = date("d/m/Y H:i:s", strtotime($datos_json['date']));

			if (isset($datos_json['dataico_account_id'])) {
				$titulo_proveedor_tech = '<i>Software DATAICO fabricado por Proveedor Tecnológico DATAICO SAS 901223648</i>';
			} else {
				$titulo_proveedor_tech = '<i>Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP </i>';
			}
		}
	} else {

		$cufe = $respuesta["uuid"];
		$qr_factura = $respuesta["qr_data"];
		$fecha_genera_factura = $respuesta["issue_date"];
		$fecha_vence_factura = $respuesta["issue_date"];
		$titulo_proveedor_tech = '<i>Modo de operación Software Propio: NIT ' . $empresa_nit . ' ' . $empresa_razon_social . ' Software fabricado por TERAPPS TECNOLOGIA INFORMATICA S.A.S NIT 900.740.206 -  Software :T-ONE ERP </i>';


	} 



	 
      $nm_select = "
	SELECT 
		fd.cufe_cude,
		fd.factura,
		fd.fecha
	FROM 
		factura_dian fd 
	WHERE 
		fd.tipo = 5 AND 
		fd.factura = '$ref_documento_asociado'

"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_doc_asociado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_doc_asociado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_doc_asociado = false;
          $ds_doc_asociado_erro = $this->Db->ErrorMsg();
      } 
;
	$cuds_header = '';
	$documento_asociado = '';
	$fecha_generacion_CUDS = '';
	if(!empty($ds_doc_asociado )){
		$cuds_header = $ds_doc_asociado[0][0];
		$documento_asociado = $ds_doc_asociado[0][1];
		$fecha_generacion_CUDS = date("d/m/Y H:i:s", strtotime($ds_doc_asociado[0][2]));
	} 


	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(nd.iva), 0)
	FROM 
		notacredito_detalle nd
	WHERE 
		nd.porcentaje_iva = 5 AND
		nd.notacreditoid = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_5 = array();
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
                        $ds_iva_5[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_5 = false;
          $ds_iva_5_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(nd.iva), 0)
	FROM 
		notacredito_detalle nd
	WHERE 
		nd.porcentaje_iva = 19 AND
		nd.notacreditoid = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_iva_19 = array();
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
                        $ds_iva_19[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_iva_19 = false;
          $ds_iva_19_erro = $this->Db->ErrorMsg();
      } 
;


	 
      $nm_select = "
	SELECT
		COALESCE(SUM(impoconsumo_valor), 0)
	FROM 
		notacredito_detalle nd
	WHERE nd.notacreditoid = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_impoconsumo = array();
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
                        $ds_impoconsumo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_impoconsumo = false;
          $ds_impoconsumo_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
	SELECT 
		COALESCE(SUM(sobretasa_valor), 0)
	FROM
		notacredito_detalle nd
	WHERE nd.notacreditoid = '$id_nd'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sobretasa = array();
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
                        $ds_sobretasa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sobretasa = false;
          $ds_sobretasa_erro = $this->Db->ErrorMsg();
      } 
;


	$pdf = new DocPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LETTER', true, 'UTF-8', false);

	$pdf->SetDisplayMode('real', 'default', '110');

	$pdf->SetCreator('TerApps'); 
	$pdf->SetAuthor('T-ONE ERP');
	$pdf->SetTitle('DOCUMENTO_'.$codigo_nd);
	$pdf->SetSubject('Factura');

	$pdf->setUrlLogo($file);
	$pdf->setwidthLeftHeader('45%');
	$pdf->setwidthRightHeader('55%');
	$pdf->setHeaderTitle($titulo_tipo_nota_documento_soporte);
	$pdf->setRepresentacionGrafica('Representación Gráfica');
	$pdf->setCodigo($codigo_nd);
	$pdf->setCUFE($cufe);
	$pdf->setTituloCU('CUDS:');
	$pdf->setNit($empresa_nit);
	$pdf->setRazonSocial($empresa_razon_social);
	$pdf->setTipoOperacion('Estandar');

	$pdf->setDocumentoAsociado($documento_asociado);
	$pdf->setFechaGeneracionCUDS($fecha_generacion_CUDS);
	$pdf->setCUDSHEADER($cuds_header);







	$apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

	$size = '500x500';  

	$chl = urlencode($qr_factura);  

	$url = "$apiUrl?size=$size&data=$chl";

	if(!empty($qr_factura)){
		$pdf->setTituloProveedorTec($titulo_proveedor_tech);
		$pdf->setQr($url);
	}

	$obligacion_empresa =  $regimen == 1 ? 'IVA' : 'NO APLICA';

	$obligacion_proveedor =  $proveedor_regimen == 1 ? 'IVA' : 'NO APLICA';

	switch ($clase_contribuyente) {
		case 0:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 1:
			$pdf->setContribuyente('Somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 2:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('Somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('No somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
		case 3:
			$pdf->setContribuyente('No somos Gran Contribuyente');
			$pdf->setRetenedor('No somos Agente Retenedor del Impuesto sobre las ventas - IVA');
			$pdf->setAutorretenedor('Somos Autorretenedor del Impuesto  sobre la Renta y Complementarios');
			break;
	}

	$pdf->setMoneda('COP');

	$pdf->setTipoDocumento('NOTA_DOC_SOPORTE');

	$pdf->setFechaGenera($fecha_genera_factura);
	$pdf->setFechaVence($fecha_vence_factura);

	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

	$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
	$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

	$pdf->SetMargins(6, 10, 6);

	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

	$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	$pdf->setFontSubsetting(true);

	if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
		require_once(dirname(__FILE__).'/lang/eng.php');
		$pdf->setLanguageArray($l);
	}

	$pdf->SetFont( 'dejavusans', '', 10 );

	$pdf->AddPage();

	$pdf->SetTopMargin(65);

	$html2 = '
	<style>
	h1 {
		text-align: center;
	}
	.right-border {
  		border-right: 1px solid black;
	}
	.top-border {
		border-top: 1px solid black;
	}
	</style>
	<table cellpadding="5">
		<tr>
			<th class="right-border"><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL EMISOR</h1></th>
			<th><h1 style="font-size: 18px; font-weight: normal;">DATOS DEL PROVEEDOR</h1></th>
		</tr>
		<tr>
			<td class="right-border top-border">

				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 11px">Razón Social</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Nombre Comercial</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_nom_comercial.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">NIT</td>
						<td style="width: 70%; font-size: 11px">'. $empresa_nit.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Obligación</td>
						<td style="width: 70%; font-size: 11px">'. $obligacion_empresa . '</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Email</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_correo.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Teléfono</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_telefono.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">
							Dirección
						</td>
						<td style="width: 70%; font-size: 11px">'.$empresa_direccion.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 11px">'. $empresa_ciudad_depa.'</td>
					</tr>
				</table>
			</td>
			<td class="top-border">
				<table cellpadding="1">
					<tr>
						<td style="width: 30%; font-size: 11px">Razón Social</td>
						<td style="width: 70%; font-size: 11px">'. $proveedor_razon_social.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Nombre Comercial</td>
						<td style="width: 70%; font-size: 11px">'. $proveedor_nombre_comercial.'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">NIT</td>
						<td style="width: 70%; font-size: 11px">'.$proveedor_identificacion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Obligación</td>
						<td style="width: 70%; font-size: 11px">'. $obligacion_proveedor .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Email</td>
						<td style="width: 70%; font-size: 11px">'. $proveedor_email .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Teléfono</td>
						<td style="width: 70%; font-size: 11px">'.$proveedor_telefono .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Dirección</td>
						<td style="width: 70%; font-size: 11px">'. $proveedor_direccion .'</td>
					</tr>
					<tr>
						<td style="width: 30%; font-size: 11px">Ciudad, Depart.</td>
						<td style="width: 70%; font-size: 11px">'. $proveedor_ciudad_dep .'</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
';

	$pdf->writeHTML($html2, true, false, false, false, '');

	$table_body = '';

	$cont = 0;

	foreach($nd_detalle  as $value){

		$cont++;

		$texto_inc =  $value[9] > 0 ? ', INC 8%' : '';

		$table_body .= '<tr nobr="true">
			<td style="text-align: left;">'. ($cont) .'</td>
			<td style="text-align: left;">'. $value[0] .'</td>
			<td style="text-align: left;">'. $value[1] .'</td>
			<td style="text-align: right;">'. number_format($value[2]) .'</td>
			<td style="text-align: center;">'.$value[3].'</td>
			<td style="text-align: right;">$'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: center; font-size:8px">IVA <span>'. floatval($value[8]) .'%</span>'.$texto_inc.'</td>
			<td style="text-align: right;">$'. number_format($value[4], 2, ",", ".") .'</td>
			<td style="text-align: right;">$'. number_format($value[7], 2, ",", ".") .'</td>
		</tr>';
	}


	$html3 = '
	<style>
	th {
		border-top: 1px solid black;
		border-bottom: 1px solid black;
		font-size: 14px;
	}
	td {
		padding 50px;
		font-size: 9px;
		border-bottom: 1px solid black;
	}
	</style>
	<table cellpadding="4">
		<tr nobr="true">
			<th style="width: 3%; text-align: left; font-size: 9px;">No</th>
			<th style="width: 6%; text-align: left;">REF</th>
			<th style="width: 30%; text-align: left;">DESCRIPCION</th>
			<th style="width: 7%; text-align: right;">CANT</th>
			<th style="width: 6%; text-align: center;">U/M</th>
			<th style="width: 12%; text-align: right;">PRECIO</th>
			<th style="width: 10%; text-align: center;">IMP</th>
			<th style="width: 12%; text-align: right;">SUBTOTAL</th>
			<th style="width: 14%; text-align: right;">TOTAL ITEM</th>		
		</tr>
		'.$table_body.'
		<span style="font-size: 9px;">Total items: '.$cont.'</span>
	</table>
';


	$pdf->writeHTML($html3, true, false, true, false, ''); 

	$nota_credito_resumen = '';

	if($total_bruto > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Total Bruto</td>
			<td style="text-align: right;">$'. number_format($total_bruto, 2, ",", ".") .'</td>
		</tr>';
	}

	if($descuento > 0){
		$nota_credito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Descuento</td>
			<td style="text-align: right;">-$'. number_format($descuento, 2, ",", ".") .'</td>
		</tr>';
	}

	if($subtotal_nd > 0){
		$nota_credito_resumen .=
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Subtotal</td>
			<td style="text-align: right;">$'. number_format($subtotal_nd, 2, ",", ".") .'</td>
		</tr>';
	}


	if($ds_iva_5[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>5%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_5[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if($ds_iva_19[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>IVA <span>19%</span></td>
			<td style="text-align: right;">$'. number_format($ds_iva_19[0][0], 2, ",", ".") .'</td>
		</tr>';
	}

	if($ds_impoconsumo[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>INC <span>8%</span></td>
			<td style="text-align: right;">$' . number_format($ds_impoconsumo[0][0], 2, ",", ".") . '</td>
		</tr>';
	} 

	if($ds_sobretasa[0][0] > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>Sobretasa</td>
			<td style="text-align: right;">$' . number_format($ds_sobretasa[0][0], 2, ",", ".") . '</td>
		</tr>';
	}

	if($retefuente > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE FUENTE</td>
			<td style="text-align: right;">-$'. number_format($retefuente, 2, ",", ".") .'</td>
		</tr>';
	}

	if($rete_iva > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE IVA</td>
			<td style="text-align: right;">-$'. number_format($rete_iva, 2, ",", ".") .'</td>
		</tr>';
	}

	if($rete_ica > 0){
		$nota_credito_resumen .= 
			'<tr style="font-weight: normal; font-size: 14px;">
			<td>RETE ICA</td>
			<td style="text-align: right;">-$'. number_format($rete_ica, 2, ",", ".") .'</td>
		</tr>';
	}



	$table_total_en_letras = "";
	if (! empty($valor_total_letras) ) {
		$table_total_en_letras = 
			'<tr style="font-weight: normal; font-size: 10px;">
			<td width = "80%" colspan="2">'.$valor_total_letras.'</td>
			<td width = "20%"></td>
		</tr>';
	}

	$html4 = '
	<style>
	.bordes {
		border-top: 1px solid black
	}
	</style>
	<table>
			<tr>
				<td>
					<table cellpadding="4">
						'.$table_total_en_letras.'
					</table>
				</td>
				<td>
					<table cellpadding="4">

						'.$nota_credito_resumen.'
						<tr style="font-size: 18px;">
							<td class="bordes">Total a Pagar</td>
							<td class="bordes" style="text-align: right;">$' . number_format($valor_neto, 2, ",", ".") . '</td>
						</tr>

					</table>
				</td>
			</tr>
	</table>

'; 


	$pdf->writeHTML($html4, true, false, false, false, '');

	$html5 = '';

	if(!empty($observacion)){
		$html5 = '<span style="font-size: 10px;">'. $observacion .'</span><br/>';
	}


	$pdf->writeHTML($html5, true, false, false, false, ''); 


	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();

	$html6 = '
	<table cellpadding="5">
		<tr>
			<td width="10%"></td>
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>			
			<td width="35%" style="border-bottom: 1px solid black;"></td>			
			<td width="10%"></td>
		</tr>
		<tr>
			<td></td>
			<td align="center">FIRMA EMISOR</td>			
			<td></td>			
			<td align="center">FIRMA CLIENTE</td>			
			<td></td>
		</tr>
	</table>';


	$pdf->writeHTML($html6, true, false, false, false, '');

	$link_nota_doc_soporte = $_SERVER['DOCUMENT_ROOT'] . "_lib/tmp/DOCUMENTO_NOTA_DOC_SOPORTE".$codigo_nd.".pdf";

	$pdf->Output($link_nota_doc_soporte, 'F');

	return $link_nota_doc_soporte;
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function convertir_factura_base64($ruta_pdf) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	if(file_exists($ruta_pdf)){
		$content_pdf = file_get_contents($ruta_pdf);
		if($content_pdf !== false){
			$base64_pdf = base64_encode($content_pdf);
			return $base64_pdf;
		}
	}


$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function validar_cierre_mensual_cont($fec_docu){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function control_inv_grupo($id_grupo_new){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calcular_inc_otro_imp_lib($grupo_articulo){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calc_impuestos_compras($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function buscar_matriz($sede_func){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function validar_cierre_contable($fec_doc){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function servicio_compra_af ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insertar_vehiculo_a_historial($vehiculo_1, $conductori_1, $estado_1, $kilometraje_1, $fecha_creacion_1, $observacion) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function actualizar_historial_ultimo_vehiculo($vehiculo_id, $fecha_actual) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden, $desc_mov, $obser_mov, $f_doc, $f_movi, $f_vence=NULL, $movi_inv, $mov_ban=0,$tar=0,$id_notasprov=0,$sald=0){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';


	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc1 , $fecha_grupo, $indice,
								 $bandera_gastos,$bandera_edit){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0,$pror, $bandera_gastos_iva,
							 $bandera_editar){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= (($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= (($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo, $centrox, $tipo_venta = 1, $promocion_id = 0){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function art_fidelizacion($prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  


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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna,$precioventa=0){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='',$fechaop=NULL,$valor_new_niff=0, $mmedida=0, $c_mmedida=0, $atributo_id = 0)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	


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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  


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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  	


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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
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
		$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';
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

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function base_articulo($grup,$iva_tipo){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_dev($grupart)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function base_articulox($art,$iva_tipo){
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_devx($art)
{
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function getCountry($value, $key = "code") {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$countries = [
		["id" => 1, "name" => "Afganistán", "code" => "AF"],
		["id" => 2, "name" => "Åland", "code" => "AX"],
		["id" => 3, "name" => "Albania", "code" => "AL"],
		["id" => 4, "name" => "Alemania", "code" => "DE"],
		["id" => 5, "name" => "Andorra", "code" => "AD"],
		["id" => 6, "name" => "Angola", "code" => "AO"],
		["id" => 7, "name" => "Anguila", "code" => "AI"],
		["id" => 8, "name" => "Antártida", "code" => "AQ"],
		["id" => 9, "name" => "Antigua y Barbuda", "code" => "AG"],
		["id" => 10, "name" => "Arabia Saudita", "code" => "SA"],
		["id" => 11, "name" => "Argelia", "code" => "DZ"],
		["id" => 12, "name" => "Argentina", "code" => "AR"],
		["id" => 13, "name" => "Armenia", "code" => "AM"],
		["id" => 14, "name" => "Aruba", "code" => "AW"],
		["id" => 15, "name" => "Australia", "code" => "AU"],
		["id" => 16, "name" => "Austria", "code" => "AT"],
		["id" => 17, "name" => "Azerbaiyán", "code" => "AZ"],
		["id" => 18, "name" => "Bahamas", "code" => "BS"],
		["id" => 19, "name" => "Bangladés", "code" => "BD"],
		["id" => 20, "name" => "Barbados", "code" => "BB"],
		["id" => 21, "name" => "Baréin", "code" => "BH"],
		["id" => 22, "name" => "Bélgica", "code" => "BE"],
		["id" => 23, "name" => "Belice", "code" => "BZ"],
		["id" => 24, "name" => "Benín", "code" => "BJ"],
		["id" => 25, "name" => "Bermudas", "code" => "BM"],
		["id" => 26, "name" => "Bielorrusia", "code" => "BY"],
		["id" => 27, "name" => "Bolivia", "code" => "BO"],
		["id" => 28, "name" => "Bonaire, San Eustaquio y Saba", "code" => "BQ"],
		["id" => 29, "name" => "Bosnia y Herzegovina", "code" => "BA"],
		["id" => 30, "name" => "Botsuana", "code" => "BW"],
		["id" => 31, "name" => "Brasil", "code" => "BR"],
		["id" => 32, "name" => "Brunéi", "code" => "BN"],
		["id" => 33, "name" => "Bulgaria", "code" => "BG"],
		["id" => 34, "name" => "Burkina Faso", "code" => "BF"],
		["id" => 35, "name" => "Burundi", "code" => "BI"],
		["id" => 36, "name" => "Bután", "code" => "BT"],
		["id" => 37, "name" => "Cabo Verde", "code" => "CV"],
		["id" => 38, "name" => "Camboya", "code" => "KH"],
		["id" => 39, "name" => "Camerún", "code" => "CM"],
		["id" => 40, "name" => "Canadá", "code" => "CA"],
		["id" => 41, "name" => "Catar", "code" => "QA"],
		["id" => 42, "name" => "Chad", "code" => "TD"],
		["id" => 43, "name" => "Chile", "code" => "CL"],
		["id" => 44, "name" => "China", "code" => "CN"],
		["id" => 45, "name" => "Chipre", "code" => "CY"],
		["id" => 46, "name" => "Colombia", "code" => "CO"],
		["id" => 47, "name" => "Comoras", "code" => "KM"],
		["id" => 48, "name" => "Corea del Norte", "code" => "KP"],
		["id" => 49, "name" => "Corea del Sur", "code" => "KR"],
		["id" => 50, "name" => "Costa de Marfil", "code" => "CI"],
		["id" => 51, "name" => "Costa Rica", "code" => "CR"],
		["id" => 52, "name" => "Croacia", "code" => "HR"],
		["id" => 53, "name" => "Cuba", "code" => "CU"],
		["id" => 54, "name" => "Curazao", "code" => "CW"],
		["id" => 55, "name" => "Dinamarca", "code" => "DK"],
		["id" => 56, "name" => "Dominica", "code" => "DM"],
		["id" => 57, "name" => "Ecuador", "code" => "EC"],
		["id" => 58, "name" => "Egipto", "code" => "EG"],
		["id" => 59, "name" => "El Salvador", "code" => "SV"],
		["id" => 60, "name" => "Emiratos Árabes Unidos", "code" => "AE"],
		["id" => 61, "name" => "Eritrea", "code" => "ER"],
		["id" => 62, "name" => "Eslovaquia", "code" => "SK"],
		["id" => 63, "name" => "Suecia", "code" => "SI"],
		["id" => 64, "name" => "España", "code" => "ES"],
		["id" => 65, "name" => "Estados Unidos", "code" => "US"],
		["id" => 66, "name" => "Estonia", "code" => "EE"],
		["id" => 67, "name" => "Etiopía", "code" => "ET"],
		["id" => 68, "name" => "Filipinas", "code" => "PH"],
		["id" => 69, "name" => "Finlandia", "code" => "FI"],
		["id" => 70, "name" => "Fiyi", "code" => "FJ"],
		["id" => 71, "name" => "Francia", "code" => "FR"],
		["id" => 72, "name" => "Gabón", "code" => "GA"],
		["id" => 73, "name" => "Gambia", "code" => "GM"],
		["id" => 74, "name" => "Georgia", "code" => "GE"],
		["id" => 75, "name" => "Ghana", "code" => "GH"],
		["id" => 76, "name" => "Gibraltar", "code" => "GI"],
		["id" => 77, "name" => "Granada", "code" => "GD"],
		["id" => 78, "name" => "Grecia", "code" => "GR"],
		["id" => 79, "name" => "Groenlandia", "code" => "GL"],
		["id" => 80, "name" => "Guadalupe", "code" => "GP"],
		["id" => 81, "name" => "Guam", "code" => "GU"],
		["id" => 82, "name" => "Guatemala", "code" => "GT"],
		["id" => 83, "name" => "Guayana Francesa", "code" => "GF"],
		["id" => 84, "name" => "Guernsey", "code" => "GG"],
		["id" => 85, "name" => "Guinea", "code" => "GN"],
		["id" => 86, "name" => "Guinea-Bisáu", "code" => "GW"],
		["id" => 87, "name" => "Guinea Ecuatorial", "code" => "GQ"],
		["id" => 88, "name" => "Guyana", "code" => "GY"],
		["id" => 89, "name" => "Haití", "code" => "HT"],
		["id" => 90, "name" => "Honduras", "code" => "HN"],
		["id" => 91, "name" => "Hong Kong", "code" => "HK"],
		["id" => 92, "name" => "Hungría", "code" => "HU"],
		["id" => 93, "name" => "India", "code" => "IN"],
		["id" => 94, "name" => "Indonesia", "code" => "ID"],
		["id" => 95, "name" => "Irak", "code" => "IQ"],
		["id" => 96, "name" => "Irán", "code" => "IR"],
		["id" => 97, "name" => "Irlanda", "code" => "IE"],
		["id" => 98, "name" => "Isla Bouvet", "code" => "BV"],
		["id" => 99, "name" => "Isla de Man", "code" => "IM"],
		["id" => 100, "name" => "Isla de Navidad", "code" => "CX"],
		["id" => 101, "name" => "Islandia", "code" => "IS"],
		["id" => 102, "name" => "Islas Caimán", "code" => "KY"],
		["id" => 103, "name" => "Islas Cocos", "code" => "CC"],
		["id" => 104, "name" => "Islas Cook", "code" => "CK"],
		["id" => 105, "name" => "Islas Feroe", "code" => "FO"],
		[
			"id" => 106,
			"name" => "Islas Georgias del Sur y Sandwich del Sur",
			"code" => "GS",
		],
		["id" => 107, "name" => "Islas Heard y McDonald", "code" => "HM"],
		["id" => 108, "name" => "Islas Malvinas", "code" => "FK"],
		["id" => 109, "name" => "Islas Marianas del Norte", "code" => "MP"],
		["id" => 110, "name" => "Islas Marshall", "code" => "MH"],
		["id" => 111, "name" => "Islas Pitcairn", "code" => "PN"],
		["id" => 112, "name" => "Islas Salomón", "code" => "SB"],
		["id" => 113, "name" => "Islas Turcas y Caicos", "code" => "TC"],
		[
			"id" => 114,
			"name" => "Islas ultramarinas de Estados Unidos",
			"code" => "UM",
		],
		["id" => 115, "name" => "Islas Vírgenes Británicas", "code" => "VG"],
		[
			"id" => 116,
			"name" => "Islas Vírgenes de los Estados Unidos",
			"code" => "VI",
		],
		["id" => 117, "name" => "Israel", "code" => "IL"],
		["id" => 118, "name" => "Italia", "code" => "IT"],
		["id" => 119, "name" => "Jamaica", "code" => "JM"],
		["id" => 120, "name" => "Japón", "code" => "JP"],
		["id" => 121, "name" => "Jersey", "code" => "JE"],
		["id" => 122, "name" => "Jordania", "code" => "JO"],
		["id" => 123, "name" => "Kazajistán", "code" => "KZ"],
		["id" => 124, "name" => "Kenia", "code" => "KE"],
		["id" => 125, "name" => "Kirguistán", "code" => "KG"],
		["id" => 126, "name" => "Kiribati", "code" => "KI"],
		["id" => 127, "name" => "Kuwait", "code" => "KW"],
		["id" => 128, "name" => "Laos", "code" => "LA"],
		["id" => 129, "name" => "Lesoto", "code" => "LS"],
		["id" => 130, "name" => "Letonia", "code" => "LV"],
		["id" => 131, "name" => "Líbano", "code" => "LB"],
		["id" => 132, "name" => "Liberia", "code" => "LR"],
		["id" => 133, "name" => "Libia", "code" => "LY"],
		["id" => 134, "name" => "Liechtenstein", "code" => "LI"],
		["id" => 135, "name" => "Lituania", "code" => "LT"],
		["id" => 136, "name" => "Luxemburgo", "code" => "LU"],
		["id" => 137, "name" => "Macao", "code" => "MO"],
		["id" => 138, "name" => "Macedonia", "code" => "MK"],
		["id" => 139, "name" => "Madagascar", "code" => "MG"],
		["id" => 140, "name" => "Malasia", "code" => "MY"],
		["id" => 141, "name" => "Malaui", "code" => "MW"],
		["id" => 142, "name" => "Maldivas", "code" => "MV"],
		["id" => 143, "name" => "Malí", "code" => "ML"],
		["id" => 144, "name" => "Malta", "code" => "MT"],
		["id" => 145, "name" => "Marruecos", "code" => "MA"],
		["id" => 146, "name" => "Martinica", "code" => "MQ"],
		["id" => 147, "name" => "Mauricio", "code" => "MU"],
		["id" => 148, "name" => "Mauritania", "code" => "MR"],
		["id" => 149, "name" => "Mayotte", "code" => "YT"],
		["id" => 150, "name" => "México", "code" => "MX"],
		["id" => 151, "name" => "Micronesia", "code" => "FM"],
		["id" => 152, "name" => "Moldavia", "code" => "MD"],
		["id" => 153, "name" => "Mónaco", "code" => "MC"],
		["id" => 154, "name" => "Mongolia", "code" => "MN"],
		["id" => 155, "name" => "Montenegro", "code" => "ME"],
		["id" => 156, "name" => "Montserrat", "code" => "MS"],
		["id" => 157, "name" => "Mozambique", "code" => "MZ"],
		["id" => 158, "name" => "Myanmar", "code" => "MM"],
		["id" => 159, "name" => "Namibia", "code" => "NA"],
		["id" => 160, "name" => "Nauru", "code" => "NR"],
		["id" => 161, "name" => "Nepal", "code" => "NP"],
		["id" => 162, "name" => "Nicaragua", "code" => "NI"],
		["id" => 163, "name" => "Níger", "code" => "NE"],
		["id" => 164, "name" => "Nigeria", "code" => "NG"],
		["id" => 165, "name" => "Niue", "code" => "UN"],
		["id" => 166, "name" => "Norfolk", "code" => "NF"],
		["id" => 167, "name" => "Noruega", "code" => "NO"],
		["id" => 168, "name" => "Nueva Caledonia", "code" => "NC"],
		["id" => 169, "name" => "Nueva Zelanda", "code" => "NZ"],
		["id" => 170, "name" => "Omán", "code" => "OM"],
		["id" => 171, "name" => "Países Bajos", "code" => "NL"],
		["id" => 172, "name" => "Pakistán", "code" => "PK"],
		["id" => 173, "name" => "Palaos", "code" => "PW"],
		["id" => 174, "name" => "Palestina", "code" => "PS"],
		["id" => 175, "name" => "Panamá", "code" => "PA"],
		["id" => 176, "name" => "Papúa Nueva Guinea", "code" => "PG"],
		["id" => 177, "name" => "Paraguay", "code" => "PY"],
		["id" => 178, "name" => "Perú", "code" => "PE"],
		["id" => 179, "name" => "Polinesia Francesa", "code" => "PF"],
		["id" => 180, "name" => "Polonia", "code" => "PL"],
		["id" => 181, "name" => "Portugal", "code" => "PT"],
		["id" => 182, "name" => "Puerto Rico", "code" => "PR"],
		["id" => 183, "name" => "Reino Unido", "code" => "GB"],
		[
			"id" => 184,
			"name" => "República Árabe Saharaui Democrática",
			"code" => "EH",
		],
		["id" => 185, "name" => "República Centroafricana", "code" => "CF"],
		["id" => 186, "name" => "República Checa", "code" => "CZ"],
		["id" => 187, "name" => "República del Congo", "code" => "CG"],
		[
			"id" => 188,
			"name" => "República Democrática del Congo",
			"code" => "CD",
		],
		["id" => 189, "name" => "República Dominicana", "code" => "DO"],
		["id" => 190, "name" => "Reunión", "code" => "RE"],
		["id" => 191, "name" => "Ruanda", "code" => "RW"],
		["id" => 192, "name" => "Rumania", "code" => "RO"],
		["id" => 193, "name" => "Rusia", "code" => "RU"],
		["id" => 194, "name" => "Samoa", "code" => "WS"],
		["id" => 195, "name" => "Samoa Americana", "code" => "AS"],
		["id" => 196, "name" => "San Bartolomé", "code" => "BL"],
		["id" => 197, "name" => "San Cristóbal y Nieves", "code" => "KN"],
		["id" => 198, "name" => "San Marino", "code" => "SM"],
		["id" => 199, "name" => "San Martín", "code" => "MF"],
		["id" => 200, "name" => "San Pedro y Miquelón", "code" => "PM"],
		["id" => 201, "name" => "San Vicente y las Granadinas", "code" => "VC"],
		[
			"id" => 202,
			"name" => "Santa Elena, Ascensión y Tristán de Acuña",
			"code" => "SH",
		],
		["id" => 203, "name" => "Santa Lucía", "code" => "LC"],
		["id" => 204, "name" => "Santo Tomé y Príncipe", "code" => "ST"],
		["id" => 205, "name" => "Senegal", "code" => "SN"],
		["id" => 206, "name" => "Serbia", "code" => "RS"],
		["id" => 207, "name" => "Seychelles", "code" => "SC"],
		["id" => 208, "name" => "Sierra Leona", "code" => "SL"],
		["id" => 209, "name" => "Singapur", "code" => "SG"],
		["id" => 210, "name" => "Sint Maarten", "code" => "SX"],
		["id" => 211, "name" => "Siria", "code" => "SY"],
		["id" => 212, "name" => "Somalia", "code" => "SO"],
		["id" => 213, "name" => "Sri Lanka", "code" => "LK"],
		["id" => 214, "name" => "Suazilandia", "code" => "SZ"],
		["id" => 215, "name" => "Sudáfrica", "code" => "ZA"],
		["id" => 216, "name" => "Sudán", "code" => "SD"],
		["id" => 217, "name" => "Sudán del Sur", "code" => "SS"],
		["id" => 219, "name" => "Suiza", "code" => "CH"],
		["id" => 220, "name" => "Surinam", "code" => "SR"],
		["id" => 221, "name" => "Svalbard y Jan Mayen", "code" => "SJ"],
		["id" => 222, "name" => "Tailandia", "code" => "TH"],
		["id" => 223, "name" => "Taiwán (República de China)", "code" => "TW"],
		["id" => 224, "name" => "Tanzania", "code" => "TZ"],
		["id" => 225, "name" => "Tayikistán", "code" => "TJ"],
		[
			"id" => 226,
			"name" => "Territorio Británico del Océano Índico",
			"code" => "IO",
		],
		[
			"id" => 227,
			"name" => "Tierras Australes y Antárticas Francesas",
			"code" => "TF",
		],
		["id" => 228, "name" => "Timor Oriental", "code" => "TL"],
		["id" => 229, "name" => "Togo", "code" => "TG"],
		["id" => 230, "name" => "Tokelau", "code" => "TK"],
		["id" => 231, "name" => "Tonga", "code" => "TO"],
		["id" => 232, "name" => "Trinidad y Tobago", "code" => "TT"],
		["id" => 233, "name" => "Túnez", "code" => "TN"],
		["id" => 234, "name" => "Turkmenistán", "code" => "TM"],
		["id" => 235, "name" => "Turquía", "code" => "TR"],
		["id" => 236, "name" => "Tuvalu", "code" => "TV"],
		["id" => 237, "name" => "Ucrania", "code" => "UA"],
		["id" => 238, "name" => "Uganda", "code" => "UG"],
		["id" => 239, "name" => "Uruguay", "code" => "UY"],
		["id" => 240, "name" => "Uzbekistán", "code" => "UZ"],
		["id" => 241, "name" => "Vanuatu", "code" => "VU"],
		["id" => 242, "name" => "Vaticano, Ciudad del", "code" => "VA"],
		["id" => 243, "name" => "Venezuela", "code" => "VE"],
		["id" => 244, "name" => "Vietnam", "code" => "VN"],
		["id" => 245, "name" => "Wallis y Futuna", "code" => "WF"],
		["id" => 246, "name" => "Yemen", "code" => "YE"],
		["id" => 247, "name" => "Yibuti", "code" => "DJ"],
		["id" => 248, "name" => "Zambia", "code" => "ZM"],
		["id" => 249, "name" => "Zimbabue", "code" => "ZW"],
	];

	return $this->getValueFromArray($countries, $key, $value);

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function getDepartment($value, $key = "code") {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$departments = [
		["id" => 1, "name" => "Amazonas", "code" => "91"],
		["id" => 2, "name" => "Antioquia", "code" => "05"],
		["id" => 3, "name" => "Arauca", "code" => "81"],
		["id" => 4, "name" => "Atlántico", "code" => "08"],
		["id" => 5, "name" => "Bogotá", "code" => "11"],
		["id" => 6, "name" => "Bolívar", "code" => "13"],
		["id" => 7, "name" => "Boyacá", "code" => "15"],
		["id" => 8, "name" => "Caldas", "code" => "17"],
		["id" => 9, "name" => "Caquetá", "code" => "18"],
		["id" => 10, "name" => "Casanare", "code" => "85"],
		["id" => 11, "name" => "Cauca", "code" => "19"],
		["id" => 12, "name" => "Cesar", "code" => "20"],
		["id" => 13, "name" => "Chocó", "code" => "27"],
		["id" => 14, "name" => "Córdoba", "code" => "23"],
		["id" => 15, "name" => "Cundinamarca", "code" => "25"],
		["id" => 16, "name" => "Guainía", "code" => "94"],
		["id" => 17, "name" => "Guaviare", "code" => "95"],
		["id" => 18, "name" => "Huila", "code" => "41"],
		["id" => 19, "name" => "La Guajira", "code" => "44"],
		["id" => 20, "name" => "Magdalena", "code" => "47"],
		["id" => 21, "name" => "Meta", "code" => "50"],
		["id" => 22, "name" => "Nariño", "code" => "52"],
		["id" => 23, "name" => "Norte de Santander", "code" => "54"],
		["id" => 24, "name" => "Putumayo", "code" => "86"],
		["id" => 25, "name" => "Quindío", "code" => "63"],
		["id" => 26, "name" => "Risaralda", "code" => "66"],
		["id" => 27, "name" => "San Andrés y Providencia", "code" => "88"],
		["id" => 28, "name" => "Santander", "code" => "68"],
		["id" => 29, "name" => "Sucre", "code" => "70"],
		["id" => 30, "name" => "Tolima", "code" => "73"],
		["id" => 31, "name" => "Valle del Cauca", "code" => "76"],
		["id" => 32, "name" => "Vaupés", "code" => "97"],
		["id" => 33, "name" => "Vichada", "code" => "99"],
	];

	return $this->getValueFromArray($departments, $key, $value);

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function getMunicipality($value, $key = "code") {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$municipalities = [
		["id" => 1, "name" => "Medellín", "code" => "05001"],
		["id" => 2, "name" => "Abejorral", "code" => "05002"],
		["id" => 3, "name" => "Abriaquí", "code" => "05004"],
		["id" => 4, "name" => "Alejandría", "code" => "05021"],
		["id" => 5, "name" => "Amagá", "code" => "05030"],
		["id" => 6, "name" => "Amalfi", "code" => "05031"],
		["id" => 7, "name" => "Andes", "code" => "05034"],
		["id" => 8, "name" => "Angelópolis", "code" => "05036"],
		["id" => 9, "name" => "Angostura", "code" => "05038"],
		["id" => 10, "name" => "Anorí", "code" => "05040"],
		["id" => 11, "name" => "Santa Fé De Antioquia", "code" => "05042"],
		["id" => 12, "name" => "Anzá", "code" => "05044"],
		["id" => 13, "name" => "Apartadó", "code" => "05045"],
		["id" => 14, "name" => "Arboletes", "code" => "05051"],
		["id" => 15, "name" => "Argelia", "code" => "05055"],
		["id" => 16, "name" => "Armenia", "code" => "05059"],
		["id" => 17, "name" => "Barbosa", "code" => "05079"],
		["id" => 18, "name" => "Belmira", "code" => "05086"],
		["id" => 19, "name" => "Bello", "code" => "05088"],
		["id" => 20, "name" => "Betania", "code" => "05091"],
		["id" => 21, "name" => "Betulia", "code" => "05093"],
		["id" => 22, "name" => "Ciudad Bolívar ", "code" => "05101"],
		["id" => 23, "name" => "Briceño", "code" => "05107"],
		["id" => 24, "name" => "Buriticá", "code" => "05113"],
		["id" => 25, "name" => "Cáceres", "code" => "05120"],
		["id" => 26, "name" => "Caicedo", "code" => "05125"],
		["id" => 27, "name" => "Caldas", "code" => "05129"],
		["id" => 28, "name" => "Campamento", "code" => "05134"],
		["id" => 29, "name" => "Cañasgordas", "code" => "05138"],
		["id" => 30, "name" => "Caracolí", "code" => "05142"],
		["id" => 31, "name" => "Caramanta", "code" => "05145"],
		["id" => 32, "name" => "Carepa", "code" => "05147"],
		["id" => 33, "name" => "El Carmen De Viboral", "code" => "05148"],
		["id" => 34, "name" => "Carolina", "code" => "05150"],
		["id" => 35, "name" => "Caucasia", "code" => "05154"],
		["id" => 36, "name" => "Chigorodó", "code" => "05172"],
		["id" => 37, "name" => "Cisneros", "code" => "05190"],
		["id" => 38, "name" => "Cocorná", "code" => "05197"],
		["id" => 39, "name" => "Concepción", "code" => "05206"],
		["id" => 40, "name" => "Concordia", "code" => "05209"],
		["id" => 41, "name" => "Copacabana", "code" => "05212"],
		["id" => 42, "name" => "Dabeiba", "code" => "05234"],
		["id" => 43, "name" => "Donmatías", "code" => "05237"],
		["id" => 44, "name" => "Ebéjico", "code" => "05240"],
		["id" => 45, "name" => "El Bagre ", "code" => "05250"],
		["id" => 46, "name" => "Entrerríos", "code" => "05264"],
		["id" => 47, "name" => "Envigado", "code" => "05266"],
		["id" => 48, "name" => "Fredonia", "code" => "05282"],
		["id" => 49, "name" => "Frontino", "code" => "05284"],
		["id" => 50, "name" => "Giraldo", "code" => "05306"],
		["id" => 51, "name" => "Girardota", "code" => "05308"],
		["id" => 52, "name" => "Gómez Plata ", "code" => "05310"],
		["id" => 53, "name" => "Granada", "code" => "05313"],
		["id" => 54, "name" => "Guadalupe", "code" => "05315"],
		["id" => 55, "name" => "Guarne", "code" => "05318"],
		["id" => 56, "name" => "Guatapé", "code" => "05321"],
		["id" => 57, "name" => "Heliconia", "code" => "05347"],
		["id" => 58, "name" => "Hispania", "code" => "05353"],
		["id" => 59, "name" => "Itagüí", "code" => "05360"],
		["id" => 60, "name" => "Ituango", "code" => "05361"],
		["id" => 61, "name" => "Jardín", "code" => "05364"],
		["id" => 62, "name" => "Jericó", "code" => "05368"],
		["id" => 63, "name" => "La Ceja ", "code" => "05376"],
		["id" => 64, "name" => "La Estrella ", "code" => "05380"],
		["id" => 65, "name" => "La Pintada ", "code" => "05390"],
		["id" => 66, "name" => "La Unión ", "code" => "05400"],
		["id" => 67, "name" => "Liborina", "code" => "05411"],
		["id" => 68, "name" => "Maceo", "code" => "05425"],
		["id" => 69, "name" => "Marinilla", "code" => "05440"],
		["id" => 70, "name" => "Montebello", "code" => "05467"],
		["id" => 71, "name" => "Murindó", "code" => "05475"],
		["id" => 72, "name" => "Mutatá", "code" => "05480"],
		["id" => 73, "name" => "Nariño", "code" => "05483"],
		["id" => 74, "name" => "Necoclí", "code" => "05490"],
		["id" => 75, "name" => "Nechí", "code" => "05495"],
		["id" => 76, "name" => "Olaya", "code" => "05501"],
		["id" => 77, "name" => "Peñol", "code" => "05541"],
		["id" => 78, "name" => "Peque", "code" => "05543"],
		["id" => 79, "name" => "Pueblorrico", "code" => "05576"],
		["id" => 80, "name" => "Puerto Berrío ", "code" => "05579"],
		["id" => 81, "name" => "Puerto Nare ", "code" => "05585"],
		["id" => 82, "name" => "Puerto Triunfo ", "code" => "05591"],
		["id" => 83, "name" => "Remedios", "code" => "05604"],
		["id" => 84, "name" => "Retiro", "code" => "05607"],
		["id" => 85, "name" => "Rionegro", "code" => "05615"],
		["id" => 86, "name" => "Sabanalarga", "code" => "05628"],
		["id" => 87, "name" => "Sabaneta", "code" => "05631"],
		["id" => 88, "name" => "Salgar", "code" => "05642"],
		["id" => 89, "name" => "San Andrés De Cuerquía", "code" => "05647"],
		["id" => 90, "name" => "San Carlos ", "code" => "05649"],
		["id" => 91, "name" => "San Francisco ", "code" => "05652"],
		["id" => 92, "name" => "San Jerónimo ", "code" => "05656"],
		["id" => 93, "name" => "San José De La Montaña ", "code" => "05658"],
		["id" => 94, "name" => "San Juan De Urabá", "code" => "05659"],
		["id" => 95, "name" => "San Luis ", "code" => "05660"],
		["id" => 96, "name" => "San Pedro De Los Milagros ", "code" => "05664"],
		["id" => 97, "name" => "San Pedro De Urabá", "code" => "05665"],
		["id" => 98, "name" => "San Rafael ", "code" => "05667"],
		["id" => 99, "name" => "San Roque ", "code" => "05670"],
		["id" => 100, "name" => "San Vicente Ferrer", "code" => "05674"],
		["id" => 101, "name" => "Santa Bárbara ", "code" => "05679"],
		["id" => 102, "name" => "Santa Rosa De Osos", "code" => "05686"],
		["id" => 103, "name" => "Santo Domingo ", "code" => "05690"],
		["id" => 104, "name" => "El Santuario ", "code" => "05697"],
		["id" => 105, "name" => "Segovia", "code" => "05736"],
		["id" => 106, "name" => "Sonsón", "code" => "05756"],
		["id" => 107, "name" => "Sopetrán", "code" => "05761"],
		["id" => 108, "name" => "Támesis", "code" => "05789"],
		["id" => 109, "name" => "Tarazá", "code" => "05790"],
		["id" => 110, "name" => "Tarso", "code" => "05792"],
		["id" => 111, "name" => "Titiribí", "code" => "05809"],
		["id" => 112, "name" => "Toledo", "code" => "05819"],
		["id" => 113, "name" => "Turbo", "code" => "05837"],
		["id" => 114, "name" => "Uramita", "code" => "05842"],
		["id" => 115, "name" => "Urrao", "code" => "05847"],
		["id" => 116, "name" => "Valdivia", "code" => "05854"],
		["id" => 117, "name" => "Valparaíso", "code" => "05856"],
		["id" => 118, "name" => "Vegachí", "code" => "05858"],
		["id" => 119, "name" => "Venecia", "code" => "05861"],
		["id" => 120, "name" => "Vigía Del Fuerte", "code" => "05873"],
		["id" => 121, "name" => "Yalí", "code" => "05885"],
		["id" => 122, "name" => "Yarumal", "code" => "05887"],
		["id" => 123, "name" => "Yolombó", "code" => "05890"],
		["id" => 124, "name" => "Yondó", "code" => "05893"],
		["id" => 125, "name" => "Zaragoza", "code" => "05895"],
		["id" => 126, "name" => "Barranquilla", "code" => "08001"],
		["id" => 127, "name" => "Baranoa", "code" => "08078"],
		["id" => 128, "name" => "Campo De La Cruz", "code" => "08137"],
		["id" => 129, "name" => "Candelaria", "code" => "08141"],
		["id" => 130, "name" => "Galapa", "code" => "08296"],
		["id" => 131, "name" => "Juan De Acosta", "code" => "08372"],
		["id" => 132, "name" => "Luruaco", "code" => "08421"],
		["id" => 133, "name" => "Malambo", "code" => "08433"],
		["id" => 134, "name" => "Manatí", "code" => "08436"],
		["id" => 135, "name" => "Palmar De Varela", "code" => "08520"],
		["id" => 136, "name" => "Piojó", "code" => "08549"],
		["id" => 137, "name" => "Polonuevo", "code" => "08558"],
		["id" => 138, "name" => "Ponedera", "code" => "08560"],
		["id" => 139, "name" => "Puerto Colombia ", "code" => "08573"],
		["id" => 140, "name" => "Repelón", "code" => "08606"],
		["id" => 141, "name" => "Sabanagrande", "code" => "08634"],
		["id" => 142, "name" => "Sabanalarga", "code" => "08638"],
		["id" => 143, "name" => "Santa Lucía ", "code" => "08675"],
		["id" => 144, "name" => "Santo Tomás ", "code" => "08685"],
		["id" => 145, "name" => "Soledad", "code" => "08758"],
		["id" => 146, "name" => "Suan", "code" => "08770"],
		["id" => 147, "name" => "Tubará", "code" => "08832"],
		["id" => 148, "name" => "Usiacurí", "code" => "08849"],
		["id" => 149, "name" => "Bogotá, D.C. ", "code" => "11001"],
		["id" => 150, "name" => "Cartagena De Indias", "code" => "13001"],
		["id" => 151, "name" => "Achí", "code" => "13006"],
		["id" => 152, "name" => "Altos Del Rosario", "code" => "13030"],
		["id" => 153, "name" => "Arenal", "code" => "13042"],
		["id" => 154, "name" => "Arjona", "code" => "13052"],
		["id" => 155, "name" => "Arroyohondo", "code" => "13062"],
		["id" => 156, "name" => "Barranco De Loba", "code" => "13074"],
		["id" => 157, "name" => "Calamar", "code" => "13140"],
		["id" => 158, "name" => "Cantagallo", "code" => "13160"],
		["id" => 159, "name" => "Cicuco", "code" => "13188"],
		["id" => 160, "name" => "Córdoba", "code" => "13212"],
		["id" => 161, "name" => "Clemencia", "code" => "13222"],
		["id" => 162, "name" => "El Carmen De Bolívar", "code" => "13244"],
		["id" => 163, "name" => "El Guamo ", "code" => "13248"],
		["id" => 164, "name" => "El Peñón ", "code" => "13268"],
		["id" => 165, "name" => "Hatillo De Loba", "code" => "13300"],
		["id" => 166, "name" => "Magangué", "code" => "13430"],
		["id" => 167, "name" => "Mahates", "code" => "13433"],
		["id" => 168, "name" => "Margarita", "code" => "13440"],
		["id" => 169, "name" => "María La Baja", "code" => "13442"],
		["id" => 170, "name" => "Montecristo", "code" => "13458"],
		["id" => 171, "name" => "Mompós", "code" => "13468"],
		["id" => 172, "name" => "Morales", "code" => "13473"],
		["id" => 173, "name" => "Norosí", "code" => "13490"],
		["id" => 174, "name" => "Pinillos", "code" => "13549"],
		["id" => 175, "name" => "Regidor", "code" => "13580"],
		["id" => 176, "name" => "Río Viejo ", "code" => "13600"],
		["id" => 177, "name" => "San Cristóbal ", "code" => "13620"],
		["id" => 178, "name" => "San Estanislao ", "code" => "13647"],
		["id" => 179, "name" => "San Fernando ", "code" => "13650"],
		["id" => 180, "name" => "San Jacinto ", "code" => "13654"],
		["id" => 181, "name" => "San Jacinto Del Cauca", "code" => "13655"],
		["id" => 182, "name" => "San Juan Nepomuceno", "code" => "13657"],
		["id" => 183, "name" => "San Martín De Loba", "code" => "13667"],
		["id" => 184, "name" => "San Pablo ", "code" => "13670"],
		["id" => 185, "name" => "Santa Catalina ", "code" => "13673"],
		["id" => 186, "name" => "Santa Rosa ", "code" => "13683"],
		["id" => 187, "name" => "Santa Rosa Del Sur", "code" => "13688"],
		["id" => 188, "name" => "Simití", "code" => "13744"],
		["id" => 189, "name" => "Soplaviento", "code" => "13760"],
		["id" => 190, "name" => "Talaigua Nuevo ", "code" => "13780"],
		["id" => 191, "name" => "Tiquisio", "code" => "13810"],
		["id" => 192, "name" => "Turbaco", "code" => "13836"],
		["id" => 193, "name" => "Turbaná", "code" => "13838"],
		["id" => 194, "name" => "Villanueva", "code" => "13873"],
		["id" => 195, "name" => "Zambrano", "code" => "13894"],
		["id" => 196, "name" => "Tunja", "code" => "15001"],
		["id" => 197, "name" => "Almeida", "code" => "15022"],
		["id" => 198, "name" => "Aquitania", "code" => "15047"],
		["id" => 199, "name" => "Arcabuco", "code" => "15051"],
		["id" => 200, "name" => "Belén", "code" => "15087"],
		["id" => 201, "name" => "Berbeo", "code" => "15090"],
		["id" => 202, "name" => "Betéitiva", "code" => "15092"],
		["id" => 203, "name" => "Boavita", "code" => "15097"],
		["id" => 204, "name" => "Boyacá", "code" => "15104"],
		["id" => 205, "name" => "Briceño", "code" => "15106"],
		["id" => 206, "name" => "Buenavista", "code" => "15109"],
		["id" => 207, "name" => "Busbanzá", "code" => "15114"],
		["id" => 208, "name" => "Caldas", "code" => "15131"],
		["id" => 209, "name" => "Campohermoso", "code" => "15135"],
		["id" => 210, "name" => "Cerinza", "code" => "15162"],
		["id" => 211, "name" => "Chinavita", "code" => "15172"],
		["id" => 212, "name" => "Chiquinquirá", "code" => "15176"],
		["id" => 213, "name" => "Chiscas", "code" => "15180"],
		["id" => 214, "name" => "Chita", "code" => "15183"],
		["id" => 215, "name" => "Chitaraque", "code" => "15185"],
		["id" => 216, "name" => "Chivatá", "code" => "15187"],
		["id" => 217, "name" => "Ciénega", "code" => "15189"],
		["id" => 218, "name" => "Cómbita", "code" => "15204"],
		["id" => 219, "name" => "Coper", "code" => "15212"],
		["id" => 220, "name" => "Corrales", "code" => "15215"],
		["id" => 221, "name" => "Covarachía", "code" => "15218"],
		["id" => 222, "name" => "Cubará", "code" => "15223"],
		["id" => 223, "name" => "Cucaita", "code" => "15224"],
		["id" => 224, "name" => "Cuítiva", "code" => "15226"],
		["id" => 225, "name" => "Chíquiza", "code" => "15232"],
		["id" => 226, "name" => "Chivor", "code" => "15236"],
		["id" => 227, "name" => "Duitama", "code" => "15238"],
		["id" => 228, "name" => "El Cocuy ", "code" => "15244"],
		["id" => 229, "name" => "El Espino ", "code" => "15248"],
		["id" => 230, "name" => "Firavitoba", "code" => "15272"],
		["id" => 231, "name" => "Floresta", "code" => "15276"],
		["id" => 232, "name" => "Gachantivá", "code" => "15293"],
		["id" => 233, "name" => "Gámeza", "code" => "15296"],
		["id" => 234, "name" => "Garagoa", "code" => "15299"],
		["id" => 235, "name" => "Guacamayas", "code" => "15317"],
		["id" => 236, "name" => "Guateque", "code" => "15322"],
		["id" => 237, "name" => "Guayatá", "code" => "15325"],
		["id" => 238, "name" => "Güicán De La Sierra", "code" => "15332"],
		["id" => 239, "name" => "Iza", "code" => "15362"],
		["id" => 240, "name" => "Jenesano", "code" => "15367"],
		["id" => 241, "name" => "Jericó", "code" => "15368"],
		["id" => 242, "name" => "Labranzagrande", "code" => "15377"],
		["id" => 243, "name" => "La Capilla ", "code" => "15380"],
		["id" => 244, "name" => "La Victoria ", "code" => "15401"],
		["id" => 245, "name" => "La Uvita ", "code" => "15403"],
		["id" => 246, "name" => "Villa De Leyva", "code" => "15407"],
		["id" => 247, "name" => "Macanal", "code" => "15425"],
		["id" => 248, "name" => "Maripí", "code" => "15442"],
		["id" => 249, "name" => "Miraflores", "code" => "15455"],
		["id" => 250, "name" => "Mongua", "code" => "15464"],
		["id" => 251, "name" => "Monguí", "code" => "15466"],
		["id" => 252, "name" => "Moniquirá", "code" => "15469"],
		["id" => 253, "name" => "Motavita", "code" => "15476"],
		["id" => 254, "name" => "Muzo", "code" => "15480"],
		["id" => 255, "name" => "Nobsa", "code" => "15491"],
		["id" => 256, "name" => "Nuevo Colón ", "code" => "15494"],
		["id" => 257, "name" => "Oicatá", "code" => "15500"],
		["id" => 258, "name" => "Otanche", "code" => "15507"],
		["id" => 259, "name" => "Pachavita", "code" => "15511"],
		["id" => 260, "name" => "Páez", "code" => "15514"],
		["id" => 261, "name" => "Paipa", "code" => "15516"],
		["id" => 262, "name" => "Pajarito", "code" => "15518"],
		["id" => 263, "name" => "Panqueba", "code" => "15522"],
		["id" => 264, "name" => "Pauna", "code" => "15531"],
		["id" => 265, "name" => "Paya", "code" => "15533"],
		["id" => 266, "name" => "Paz De Río", "code" => "15537"],
		["id" => 267, "name" => "Pesca", "code" => "15542"],
		["id" => 268, "name" => "Pisba", "code" => "15550"],
		["id" => 269, "name" => "Puerto Boyacá ", "code" => "15572"],
		["id" => 270, "name" => "Quípama", "code" => "15580"],
		["id" => 271, "name" => "Ramiriquí", "code" => "15599"],
		["id" => 272, "name" => "Ráquira", "code" => "15600"],
		["id" => 273, "name" => "Rondón", "code" => "15621"],
		["id" => 274, "name" => "Saboyá", "code" => "15632"],
		["id" => 275, "name" => "Sáchica", "code" => "15638"],
		["id" => 276, "name" => "Samacá", "code" => "15646"],
		["id" => 277, "name" => "San Eduardo ", "code" => "15660"],
		["id" => 278, "name" => "San José De Pare", "code" => "15664"],
		["id" => 279, "name" => "San Luis De Gaceno", "code" => "15667"],
		["id" => 280, "name" => "San Mateo ", "code" => "15673"],
		["id" => 281, "name" => "San Miguel De Sema", "code" => "15676"],
		["id" => 282, "name" => "San Pablo De Borbur", "code" => "15681"],
		["id" => 283, "name" => "Santana", "code" => "15686"],
		["id" => 284, "name" => "Santa María ", "code" => "15690"],
		["id" => 285, "name" => "Santa Rosa De Viterbo", "code" => "15693"],
		["id" => 286, "name" => "Santa Sofía ", "code" => "15696"],
		["id" => 287, "name" => "Sativanorte", "code" => "15720"],
		["id" => 288, "name" => "Sativasur", "code" => "15723"],
		["id" => 289, "name" => "Siachoque", "code" => "15740"],
		["id" => 290, "name" => "Soatá", "code" => "15753"],
		["id" => 291, "name" => "Socotá", "code" => "15755"],
		["id" => 292, "name" => "Socha", "code" => "15757"],
		["id" => 293, "name" => "Sogamoso", "code" => "15759"],
		["id" => 294, "name" => "Somondoco", "code" => "15761"],
		["id" => 295, "name" => "Sora", "code" => "15762"],
		["id" => 296, "name" => "Sotaquirá", "code" => "15763"],
		["id" => 297, "name" => "Soracá", "code" => "15764"],
		["id" => 298, "name" => "Susacón", "code" => "15774"],
		["id" => 299, "name" => "Sutamarchán", "code" => "15776"],
		["id" => 300, "name" => "Sutatenza", "code" => "15778"],
		["id" => 301, "name" => "Tasco", "code" => "15790"],
		["id" => 302, "name" => "Tenza", "code" => "15798"],
		["id" => 303, "name" => "Tibaná", "code" => "15804"],
		["id" => 304, "name" => "Tibasosa", "code" => "15806"],
		["id" => 305, "name" => "Tinjacá", "code" => "15808"],
		["id" => 306, "name" => "Tipacoque", "code" => "15810"],
		["id" => 307, "name" => "Toca", "code" => "15814"],
		["id" => 308, "name" => "Togüí", "code" => "15816"],
		["id" => 309, "name" => "Tópaga", "code" => "15820"],
		["id" => 310, "name" => "Tota", "code" => "15822"],
		["id" => 311, "name" => "Tununguá", "code" => "15832"],
		["id" => 312, "name" => "Turmequé", "code" => "15835"],
		["id" => 313, "name" => "Tuta", "code" => "15837"],
		["id" => 314, "name" => "Tutazá", "code" => "15839"],
		["id" => 315, "name" => "Úmbita", "code" => "15842"],
		["id" => 316, "name" => "Ventaquemada", "code" => "15861"],
		["id" => 317, "name" => "Viracachá", "code" => "15879"],
		["id" => 318, "name" => "Zetaquira", "code" => "15897"],
		["id" => 319, "name" => "Manizales", "code" => "17001"],
		["id" => 320, "name" => "Aguadas", "code" => "17013"],
		["id" => 321, "name" => "Anserma", "code" => "17042"],
		["id" => 322, "name" => "Aranzazu", "code" => "17050"],
		["id" => 323, "name" => "Belalcázar", "code" => "17088"],
		["id" => 324, "name" => "Chinchiná", "code" => "17174"],
		["id" => 325, "name" => "Filadelfia", "code" => "17272"],
		["id" => 326, "name" => "La Dorada ", "code" => "17380"],
		["id" => 327, "name" => "La Merced ", "code" => "17388"],
		["id" => 328, "name" => "Manzanares", "code" => "17433"],
		["id" => 329, "name" => "Marmato", "code" => "17442"],
		["id" => 330, "name" => "Marquetalia", "code" => "17444"],
		["id" => 331, "name" => "Marulanda", "code" => "17446"],
		["id" => 332, "name" => "Neira", "code" => "17486"],
		["id" => 333, "name" => "Norcasia", "code" => "17495"],
		["id" => 334, "name" => "Pácora", "code" => "17513"],
		["id" => 335, "name" => "Palestina", "code" => "17524"],
		["id" => 336, "name" => "Pensilvania", "code" => "17541"],
		["id" => 337, "name" => "Riosucio", "code" => "17614"],
		["id" => 338, "name" => "Risaralda", "code" => "17616"],
		["id" => 339, "name" => "Salamina", "code" => "17653"],
		["id" => 340, "name" => "Samaná", "code" => "17662"],
		["id" => 341, "name" => "San José ", "code" => "17665"],
		["id" => 342, "name" => "Supía", "code" => "17777"],
		["id" => 343, "name" => "Victoria", "code" => "17867"],
		["id" => 344, "name" => "Villamaría", "code" => "17873"],
		["id" => 345, "name" => "Viterbo", "code" => "17877"],
		["id" => 346, "name" => "Florencia", "code" => "18001"],
		["id" => 347, "name" => "Albania", "code" => "18029"],
		["id" => 348, "name" => "Belén De Los Andaquíes", "code" => "18094"],
		["id" => 349, "name" => "Cartagena Del Chairá", "code" => "18150"],
		["id" => 350, "name" => "Curillo", "code" => "18205"],
		["id" => 351, "name" => "El Doncello ", "code" => "18247"],
		["id" => 352, "name" => "El Paujíl ", "code" => "18256"],
		["id" => 353, "name" => "La Montañita ", "code" => "18410"],
		["id" => 354, "name" => "Milán", "code" => "18460"],
		["id" => 355, "name" => "Morelia", "code" => "18479"],
		["id" => 356, "name" => "Puerto Rico ", "code" => "18592"],
		["id" => 357, "name" => "San José Del Fragua", "code" => "18610"],
		["id" => 358, "name" => "San Vicente Del Caguán", "code" => "18753"],
		["id" => 359, "name" => "Solano", "code" => "18756"],
		["id" => 360, "name" => "Solita", "code" => "18785"],
		["id" => 361, "name" => "Valparaíso", "code" => "18860"],
		["id" => 362, "name" => "Popayán", "code" => "19001"],
		["id" => 363, "name" => "Almaguer", "code" => "19022"],
		["id" => 364, "name" => "Argelia", "code" => "19050"],
		["id" => 365, "name" => "Balboa", "code" => "19075"],
		["id" => 366, "name" => "Bolívar", "code" => "19100"],
		["id" => 367, "name" => "Buenos Aires ", "code" => "19110"],
		["id" => 368, "name" => "Cajibío", "code" => "19130"],
		["id" => 369, "name" => "Caldono", "code" => "19137"],
		["id" => 370, "name" => "Caloto", "code" => "19142"],
		["id" => 371, "name" => "Corinto", "code" => "19212"],
		["id" => 372, "name" => "El Tambo ", "code" => "19256"],
		["id" => 373, "name" => "Florencia", "code" => "19290"],
		["id" => 374, "name" => "Guachené", "code" => "19300"],
		["id" => 375, "name" => "Guapí", "code" => "19318"],
		["id" => 376, "name" => "Inzá", "code" => "19355"],
		["id" => 377, "name" => "Jambaló", "code" => "19364"],
		["id" => 378, "name" => "La Sierra ", "code" => "19392"],
		["id" => 379, "name" => "La Vega ", "code" => "19397"],
		["id" => 380, "name" => "López De Micay", "code" => "19418"],
		["id" => 381, "name" => "Mercaderes", "code" => "19450"],
		["id" => 382, "name" => "Miranda", "code" => "19455"],
		["id" => 383, "name" => "Morales", "code" => "19473"],
		["id" => 384, "name" => "Padilla", "code" => "19513"],
		["id" => 385, "name" => "Páez", "code" => "19517"],
		["id" => 386, "name" => "Patía", "code" => "19532"],
		["id" => 387, "name" => "Piamonte", "code" => "19533"],
		["id" => 388, "name" => "Piendamó - Tunía", "code" => "19548"],
		["id" => 389, "name" => "Puerto Tejada ", "code" => "19573"],
		["id" => 390, "name" => "Puracé", "code" => "19585"],
		["id" => 391, "name" => "Rosas", "code" => "19622"],
		["id" => 392, "name" => "San Sebastián ", "code" => "19693"],
		["id" => 393, "name" => "Santander De Quilichao", "code" => "19698"],
		["id" => 394, "name" => "Santa Rosa ", "code" => "19701"],
		["id" => 395, "name" => "Silvia", "code" => "19743"],
		["id" => 396, "name" => "Sotara", "code" => "19760"],
		["id" => 397, "name" => "Suárez", "code" => "19780"],
		["id" => 398, "name" => "Sucre", "code" => "19785"],
		["id" => 399, "name" => "Timbío", "code" => "19807"],
		["id" => 400, "name" => "Timbiquí", "code" => "19809"],
		["id" => 401, "name" => "Toribío", "code" => "19821"],
		["id" => 402, "name" => "Totoró", "code" => "19824"],
		["id" => 403, "name" => "Villa Rica ", "code" => "19845"],
		["id" => 404, "name" => "Valledupar", "code" => "20001"],
		["id" => 405, "name" => "Aguachica", "code" => "20011"],
		["id" => 406, "name" => "Agustín Codazzi ", "code" => "20013"],
		["id" => 407, "name" => "Astrea", "code" => "20032"],
		["id" => 408, "name" => "Becerril", "code" => "20045"],
		["id" => 409, "name" => "Bosconia", "code" => "20060"],
		["id" => 410, "name" => "Chimichagua", "code" => "20175"],
		["id" => 411, "name" => "Chiriguaná", "code" => "20178"],
		["id" => 412, "name" => "Curumaní", "code" => "20228"],
		["id" => 413, "name" => "El Copey ", "code" => "20238"],
		["id" => 414, "name" => "El Paso ", "code" => "20250"],
		["id" => 415, "name" => "Gamarra", "code" => "20295"],
		["id" => 416, "name" => "González", "code" => "20310"],
		["id" => 417, "name" => "La Gloria ", "code" => "20383"],
		["id" => 418, "name" => "La Jagua De Ibirico", "code" => "20400"],
		["id" => 419, "name" => "Manaure Balcón Del Cesar", "code" => "20443"],
		["id" => 420, "name" => "Pailitas", "code" => "20517"],
		["id" => 421, "name" => "Pelaya", "code" => "20550"],
		["id" => 422, "name" => "Pueblo Bello ", "code" => "20570"],
		["id" => 423, "name" => "Río De Oro", "code" => "20614"],
		["id" => 424, "name" => "La Paz ", "code" => "20621"],
		["id" => 425, "name" => "San Alberto ", "code" => "20710"],
		["id" => 426, "name" => "San Diego ", "code" => "20750"],
		["id" => 427, "name" => "San Martín ", "code" => "20770"],
		["id" => 428, "name" => "Tamalameque", "code" => "20787"],
		["id" => 429, "name" => "Montería", "code" => "23001"],
		["id" => 430, "name" => "Ayapel", "code" => "23068"],
		["id" => 431, "name" => "Buenavista", "code" => "23079"],
		["id" => 432, "name" => "Canalete", "code" => "23090"],
		["id" => 433, "name" => "Cereté", "code" => "23162"],
		["id" => 434, "name" => "Chimá", "code" => "23168"],
		["id" => 435, "name" => "Chinú", "code" => "23182"],
		["id" => 436, "name" => "Ciénaga De Oro", "code" => "23189"],
		["id" => 437, "name" => "Cotorra", "code" => "23300"],
		["id" => 438, "name" => "La Apartada ", "code" => "23350"],
		["id" => 439, "name" => "Lorica", "code" => "23417"],
		["id" => 440, "name" => "Los Córdobas ", "code" => "23419"],
		["id" => 441, "name" => "Momil", "code" => "23464"],
		["id" => 442, "name" => "Montelíbano", "code" => "23466"],
		["id" => 443, "name" => "Moñitos", "code" => "23500"],
		["id" => 444, "name" => "Planeta Rica ", "code" => "23555"],
		["id" => 445, "name" => "Pueblo Nuevo ", "code" => "23570"],
		["id" => 446, "name" => "Puerto Escondido ", "code" => "23574"],
		["id" => 447, "name" => "Puerto Libertador ", "code" => "23580"],
		["id" => 448, "name" => "Purísima De La Concepción", "code" => "23586"],
		["id" => 449, "name" => "Sahagún", "code" => "23660"],
		["id" => 450, "name" => "San Andrés De Sotavento", "code" => "23670"],
		["id" => 451, "name" => "San Antero ", "code" => "23672"],
		["id" => 452, "name" => "San Bernardo Del Viento", "code" => "23675"],
		["id" => 453, "name" => "San Carlos ", "code" => "23678"],
		["id" => 454, "name" => "San José De Uré", "code" => "23682"],
		["id" => 455, "name" => "San Pelayo ", "code" => "23686"],
		["id" => 456, "name" => "Tierralta", "code" => "23807"],
		["id" => 457, "name" => "Tuchín", "code" => "23815"],
		["id" => 458, "name" => "Valencia", "code" => "23855"],
		["id" => 459, "name" => "Agua De Dios", "code" => "25001"],
		["id" => 460, "name" => "Albán", "code" => "25019"],
		["id" => 461, "name" => "Anapoima", "code" => "25035"],
		["id" => 462, "name" => "Anolaima", "code" => "25040"],
		["id" => 463, "name" => "Arbeláez", "code" => "25053"],
		["id" => 464, "name" => "Beltrán", "code" => "25086"],
		["id" => 465, "name" => "Bituima", "code" => "25095"],
		["id" => 466, "name" => "Bojacá", "code" => "25099"],
		["id" => 467, "name" => "Cabrera", "code" => "25120"],
		["id" => 468, "name" => "Cachipay", "code" => "25123"],
		["id" => 469, "name" => "Cajicá", "code" => "25126"],
		["id" => 470, "name" => "Caparrapí", "code" => "25148"],
		["id" => 471, "name" => "Cáqueza", "code" => "25151"],
		["id" => 472, "name" => "Carmen De Carupa", "code" => "25154"],
		["id" => 473, "name" => "Chaguaní", "code" => "25168"],
		["id" => 474, "name" => "Chía", "code" => "25175"],
		["id" => 475, "name" => "Chipaque", "code" => "25178"],
		["id" => 476, "name" => "Choachí", "code" => "25181"],
		["id" => 477, "name" => "Chocontá", "code" => "25183"],
		["id" => 478, "name" => "Cogua", "code" => "25200"],
		["id" => 479, "name" => "Cota", "code" => "25214"],
		["id" => 480, "name" => "Cucunubá", "code" => "25224"],
		["id" => 481, "name" => "El Colegio ", "code" => "25245"],
		["id" => 482, "name" => "El Peñón ", "code" => "25258"],
		["id" => 483, "name" => "El Rosal ", "code" => "25260"],
		["id" => 484, "name" => "Facatativá", "code" => "25269"],
		["id" => 485, "name" => "Fómeque", "code" => "25279"],
		["id" => 486, "name" => "Fosca", "code" => "25281"],
		["id" => 487, "name" => "Funza", "code" => "25286"],
		["id" => 488, "name" => "Fúquene", "code" => "25288"],
		["id" => 489, "name" => "Fusagasugá", "code" => "25290"],
		["id" => 490, "name" => "Gachalá", "code" => "25293"],
		["id" => 491, "name" => "Gachancipá", "code" => "25295"],
		["id" => 492, "name" => "Gachetá", "code" => "25297"],
		["id" => 493, "name" => "Gama", "code" => "25299"],
		["id" => 494, "name" => "Girardot", "code" => "25307"],
		["id" => 495, "name" => "Granada", "code" => "25312"],
		["id" => 496, "name" => "Guachetá", "code" => "25317"],
		["id" => 497, "name" => "Guaduas", "code" => "25320"],
		["id" => 498, "name" => "Guasca", "code" => "25322"],
		["id" => 499, "name" => "Guataquí", "code" => "25324"],
		["id" => 500, "name" => "Guatavita", "code" => "25326"],
		["id" => 501, "name" => "Guayabal De Síquima", "code" => "25328"],
		["id" => 502, "name" => "Guayabetal", "code" => "25335"],
		["id" => 503, "name" => "Gutiérrez", "code" => "25339"],
		["id" => 504, "name" => "Jerusalén", "code" => "25368"],
		["id" => 505, "name" => "Junín", "code" => "25372"],
		["id" => 506, "name" => "La Calera ", "code" => "25377"],
		["id" => 507, "name" => "La Mesa ", "code" => "25386"],
		["id" => 508, "name" => "La Palma ", "code" => "25394"],
		["id" => 509, "name" => "La Peña ", "code" => "25398"],
		["id" => 510, "name" => "La Vega ", "code" => "25402"],
		["id" => 511, "name" => "Lenguazaque", "code" => "25407"],
		["id" => 512, "name" => "Machetá", "code" => "25426"],
		["id" => 513, "name" => "Madrid", "code" => "25430"],
		["id" => 514, "name" => "Manta", "code" => "25436"],
		["id" => 515, "name" => "Medina", "code" => "25438"],
		["id" => 516, "name" => "Mosquera", "code" => "25473"],
		["id" => 517, "name" => "Nariño", "code" => "25483"],
		["id" => 518, "name" => "Nemocón", "code" => "25486"],
		["id" => 519, "name" => "Nilo", "code" => "25488"],
		["id" => 520, "name" => "Nimaima", "code" => "25489"],
		["id" => 521, "name" => "Nocaima", "code" => "25491"],
		["id" => 522, "name" => "Venecia", "code" => "25506"],
		["id" => 523, "name" => "Pacho", "code" => "25513"],
		["id" => 524, "name" => "Paime", "code" => "25518"],
		["id" => 525, "name" => "Pandi", "code" => "25524"],
		["id" => 526, "name" => "Paratebueno", "code" => "25530"],
		["id" => 527, "name" => "Pasca", "code" => "25535"],
		["id" => 528, "name" => "Puerto Salgar ", "code" => "25572"],
		["id" => 529, "name" => "Pulí", "code" => "25580"],
		["id" => 530, "name" => "Quebradanegra", "code" => "25592"],
		["id" => 531, "name" => "Quetame", "code" => "25594"],
		["id" => 532, "name" => "Quipile", "code" => "25596"],
		["id" => 533, "name" => "Apulo", "code" => "25599"],
		["id" => 534, "name" => "Ricaurte", "code" => "25612"],
		[
			"id" => 535,
			"name" => "San Antonio Del Tequendama",
			"code" => "25645",
		],
		["id" => 536, "name" => "San Bernardo ", "code" => "25649"],
		["id" => 537, "name" => "San Cayetano ", "code" => "25653"],
		["id" => 538, "name" => "San Francisco ", "code" => "25658"],
		["id" => 539, "name" => "San Juan De Rioseco", "code" => "25662"],
		["id" => 540, "name" => "Sasaima", "code" => "25718"],
		["id" => 541, "name" => "Sesquilé", "code" => "25736"],
		["id" => 542, "name" => "Sibaté", "code" => "25740"],
		["id" => 543, "name" => "Silvania", "code" => "25743"],
		["id" => 544, "name" => "Simijaca", "code" => "25745"],
		["id" => 545, "name" => "Soacha", "code" => "25754"],
		["id" => 546, "name" => "Sopó", "code" => "25758"],
		["id" => 547, "name" => "Subachoque", "code" => "25769"],
		["id" => 548, "name" => "Suesca", "code" => "25772"],
		["id" => 549, "name" => "Supatá", "code" => "25777"],
		["id" => 550, "name" => "Susa", "code" => "25779"],
		["id" => 551, "name" => "Sutatausa", "code" => "25781"],
		["id" => 552, "name" => "Tabio", "code" => "25785"],
		["id" => 553, "name" => "Tausa", "code" => "25793"],
		["id" => 554, "name" => "Tena", "code" => "25797"],
		["id" => 555, "name" => "Tenjo", "code" => "25799"],
		["id" => 556, "name" => "Tibacuy", "code" => "25805"],
		["id" => 557, "name" => "Tibirita", "code" => "25807"],
		["id" => 558, "name" => "Tocaima", "code" => "25815"],
		["id" => 559, "name" => "Tocancipá", "code" => "25817"],
		["id" => 560, "name" => "Topaipí", "code" => "25823"],
		["id" => 561, "name" => "Ubalá", "code" => "25839"],
		["id" => 562, "name" => "Ubaque", "code" => "25841"],
		[
			"id" => 563,
			"name" => "Villa De San Diego De Ubaté",
			"code" => "25843",
		],
		["id" => 564, "name" => "Une", "code" => "25845"],
		["id" => 565, "name" => "Útica", "code" => "25851"],
		["id" => 566, "name" => "Vergara", "code" => "25862"],
		["id" => 567, "name" => "Vianí", "code" => "25867"],
		["id" => 568, "name" => "Villagómez", "code" => "25871"],
		["id" => 569, "name" => "Villapinzón", "code" => "25873"],
		["id" => 570, "name" => "Villeta", "code" => "25875"],
		["id" => 571, "name" => "Viotá", "code" => "25878"],
		["id" => 572, "name" => "Yacopí", "code" => "25885"],
		["id" => 573, "name" => "Zipacón", "code" => "25898"],
		["id" => 574, "name" => "Zipaquirá", "code" => "25899"],
		["id" => 575, "name" => "Quibdó", "code" => "27001"],
		["id" => 576, "name" => "Acandí", "code" => "27006"],
		["id" => 577, "name" => "Alto Baudó ", "code" => "27025"],
		["id" => 578, "name" => "Atrato", "code" => "27050"],
		["id" => 579, "name" => "Bagadó", "code" => "27073"],
		["id" => 580, "name" => "Bahía Solano ", "code" => "27075"],
		["id" => 581, "name" => "Bajo Baudó ", "code" => "27077"],
		["id" => 582, "name" => "Bojayá", "code" => "27099"],
		["id" => 583, "name" => "El Cantón Del San Pablo ", "code" => "27135"],
		["id" => 584, "name" => "Carmen Del Darién", "code" => "27150"],
		["id" => 585, "name" => "Cértegui", "code" => "27160"],
		["id" => 586, "name" => "Condoto", "code" => "27205"],
		["id" => 587, "name" => "El Carmen De Atrato", "code" => "27245"],
		["id" => 588, "name" => "El Litoral Del San Juan ", "code" => "27250"],
		["id" => 589, "name" => "Istmina", "code" => "27361"],
		["id" => 590, "name" => "Juradó", "code" => "27372"],
		["id" => 591, "name" => "Lloró", "code" => "27413"],
		["id" => 592, "name" => "Medio Atrato ", "code" => "27425"],
		["id" => 593, "name" => "Medio Baudó ", "code" => "27430"],
		["id" => 594, "name" => "Medio San Juan", "code" => "27450"],
		["id" => 595, "name" => "Nóvita", "code" => "27491"],
		["id" => 596, "name" => "Nuquí", "code" => "27495"],
		["id" => 597, "name" => "Río Iró ", "code" => "27580"],
		["id" => 598, "name" => "Río Quito ", "code" => "27600"],
		["id" => 599, "name" => "Riosucio", "code" => "27615"],
		["id" => 600, "name" => "San José Del Palmar", "code" => "27660"],
		["id" => 601, "name" => "Sipí", "code" => "27745"],
		["id" => 602, "name" => "Tadó", "code" => "27787"],
		["id" => 603, "name" => "Unguía", "code" => "27800"],
		["id" => 604, "name" => "Unión Panamericana ", "code" => "27810"],
		["id" => 605, "name" => "Neiva", "code" => "41001"],
		["id" => 606, "name" => "Acevedo", "code" => "41006"],
		["id" => 607, "name" => "Agrado", "code" => "41013"],
		["id" => 608, "name" => "Aipe", "code" => "41016"],
		["id" => 609, "name" => "Algeciras", "code" => "41020"],
		["id" => 610, "name" => "Altamira", "code" => "41026"],
		["id" => 611, "name" => "Baraya", "code" => "41078"],
		["id" => 612, "name" => "Campoalegre", "code" => "41132"],
		["id" => 613, "name" => "Colombia", "code" => "41206"],
		["id" => 614, "name" => "Elías", "code" => "41244"],
		["id" => 615, "name" => "Garzón", "code" => "41298"],
		["id" => 616, "name" => "Gigante", "code" => "41306"],
		["id" => 617, "name" => "Guadalupe", "code" => "41319"],
		["id" => 618, "name" => "Hobo", "code" => "41349"],
		["id" => 619, "name" => "Íquira", "code" => "41357"],
		["id" => 620, "name" => "Isnos", "code" => "41359"],
		["id" => 621, "name" => "La Argentina ", "code" => "41378"],
		["id" => 622, "name" => "La Plata ", "code" => "41396"],
		["id" => 623, "name" => "Nátaga", "code" => "41483"],
		["id" => 624, "name" => "Oporapa", "code" => "41503"],
		["id" => 625, "name" => "Paicol", "code" => "41518"],
		["id" => 626, "name" => "Palermo", "code" => "41524"],
		["id" => 627, "name" => "Palestina", "code" => "41530"],
		["id" => 628, "name" => "Pital", "code" => "41548"],
		["id" => 629, "name" => "Pitalito", "code" => "41551"],
		["id" => 630, "name" => "Rivera", "code" => "41615"],
		["id" => 631, "name" => "Saladoblanco", "code" => "41660"],
		["id" => 632, "name" => "San Agustín ", "code" => "41668"],
		["id" => 633, "name" => "Santa María ", "code" => "41676"],
		["id" => 634, "name" => "Suaza", "code" => "41770"],
		["id" => 635, "name" => "Tarqui", "code" => "41791"],
		["id" => 636, "name" => "Tesalia", "code" => "41797"],
		["id" => 637, "name" => "Tello", "code" => "41799"],
		["id" => 638, "name" => "Teruel", "code" => "41801"],
		["id" => 639, "name" => "Timaná", "code" => "41807"],
		["id" => 640, "name" => "Villavieja", "code" => "41872"],
		["id" => 641, "name" => "Yaguará", "code" => "41885"],
		["id" => 642, "name" => "Riohacha", "code" => "44001"],
		["id" => 643, "name" => "Albania", "code" => "44035"],
		["id" => 644, "name" => "Barrancas", "code" => "44078"],
		["id" => 645, "name" => "Dibulla", "code" => "44090"],
		["id" => 646, "name" => "Distracción", "code" => "44098"],
		["id" => 647, "name" => "El Molino ", "code" => "44110"],
		["id" => 648, "name" => "Fonseca", "code" => "44279"],
		["id" => 649, "name" => "Hatonuevo", "code" => "44378"],
		["id" => 650, "name" => "La Jagua Del Pilar", "code" => "44420"],
		["id" => 651, "name" => "Maicao", "code" => "44430"],
		["id" => 652, "name" => "Manaure", "code" => "44560"],
		["id" => 653, "name" => "San Juan Del Cesar", "code" => "44650"],
		["id" => 654, "name" => "Uribia", "code" => "44847"],
		["id" => 655, "name" => "Urumita", "code" => "44855"],
		["id" => 656, "name" => "Villanueva", "code" => "44874"],
		["id" => 657, "name" => "Santa Marta ", "code" => "47001"],
		["id" => 658, "name" => "Algarrobo", "code" => "47030"],
		["id" => 659, "name" => "Aracataca", "code" => "47053"],
		["id" => 660, "name" => "Ariguaní", "code" => "47058"],
		["id" => 661, "name" => "Cerro De San Antonio", "code" => "47161"],
		["id" => 662, "name" => "Chivolo", "code" => "47170"],
		["id" => 663, "name" => "Ciénaga", "code" => "47189"],
		["id" => 664, "name" => "Concordia", "code" => "47205"],
		["id" => 665, "name" => "El Banco ", "code" => "47245"],
		["id" => 666, "name" => "El Piñón ", "code" => "47258"],
		["id" => 667, "name" => "El Retén ", "code" => "47268"],
		["id" => 668, "name" => "Fundación", "code" => "47288"],
		["id" => 669, "name" => "Guamal", "code" => "47318"],
		["id" => 670, "name" => "Nueva Granada ", "code" => "47460"],
		["id" => 671, "name" => "Pedraza", "code" => "47541"],
		["id" => 672, "name" => "Pijiño Del Carmen", "code" => "47545"],
		["id" => 673, "name" => "Pivijay", "code" => "47551"],
		["id" => 674, "name" => "Plato", "code" => "47555"],
		["id" => 675, "name" => "Puebloviejo", "code" => "47570"],
		["id" => 676, "name" => "Remolino", "code" => "47605"],
		["id" => 677, "name" => "Sabanas De San Ángel", "code" => "47660"],
		["id" => 678, "name" => "Salamina", "code" => "47675"],
		[
			"id" => 679,
			"name" => "San Sebastián De Buenavista",
			"code" => "47692",
		],
		["id" => 680, "name" => "San Zenón ", "code" => "47703"],
		["id" => 681, "name" => "Santa Ana ", "code" => "47707"],
		["id" => 682, "name" => "Santa Bárbara De Pinto", "code" => "47720"],
		["id" => 683, "name" => "Sitionuevo", "code" => "47745"],
		["id" => 684, "name" => "Tenerife", "code" => "47798"],
		["id" => 685, "name" => "Zapayán", "code" => "47960"],
		["id" => 686, "name" => "Zona Bananera ", "code" => "47980"],
		["id" => 687, "name" => "Villavicencio", "code" => "50001"],
		["id" => 688, "name" => "Acacías", "code" => "50006"],
		["id" => 689, "name" => "Barranca De Upía", "code" => "50110"],
		["id" => 690, "name" => "Cabuyaro", "code" => "50124"],
		["id" => 691, "name" => "Castilla La Nueva", "code" => "50150"],
		["id" => 692, "name" => "Cubarral", "code" => "50223"],
		["id" => 693, "name" => "Cumaral", "code" => "50226"],
		["id" => 694, "name" => "El Calvario ", "code" => "50245"],
		["id" => 695, "name" => "El Castillo ", "code" => "50251"],
		["id" => 696, "name" => "El Dorado ", "code" => "50270"],
		["id" => 697, "name" => "Fuente De Oro", "code" => "50287"],
		["id" => 698, "name" => "Granada", "code" => "50313"],
		["id" => 699, "name" => "Guamal", "code" => "50318"],
		["id" => 700, "name" => "Mapiripán", "code" => "50325"],
		["id" => 701, "name" => "Mesetas", "code" => "50330"],
		["id" => 702, "name" => "La Macarena ", "code" => "50350"],
		["id" => 703, "name" => "Uribe", "code" => "50370"],
		["id" => 704, "name" => "Lejanías", "code" => "50400"],
		["id" => 705, "name" => "Puerto Concordia ", "code" => "50450"],
		["id" => 706, "name" => "Puerto Gaitán ", "code" => "50568"],
		["id" => 707, "name" => "Puerto López ", "code" => "50573"],
		["id" => 708, "name" => "Puerto Lleras ", "code" => "50577"],
		["id" => 709, "name" => "Puerto Rico ", "code" => "50590"],
		["id" => 710, "name" => "Restrepo", "code" => "50606"],
		["id" => 711, "name" => "San Carlos De Guaroa", "code" => "50680"],
		["id" => 712, "name" => "San Juan De Arama", "code" => "50683"],
		["id" => 713, "name" => "San Juanito ", "code" => "50686"],
		["id" => 714, "name" => "San Martín ", "code" => "50689"],
		["id" => 715, "name" => "Vistahermosa", "code" => "50711"],
		["id" => 716, "name" => "Pasto", "code" => "52001"],
		["id" => 717, "name" => "Albán", "code" => "52019"],
		["id" => 718, "name" => "Aldana", "code" => "52022"],
		["id" => 719, "name" => "Ancuyá", "code" => "52036"],
		["id" => 720, "name" => "Arboleda", "code" => "52051"],
		["id" => 721, "name" => "Barbacoas", "code" => "52079"],
		["id" => 722, "name" => "Belén", "code" => "52083"],
		["id" => 723, "name" => "Buesaco", "code" => "52110"],
		["id" => 724, "name" => "Colón", "code" => "52203"],
		["id" => 725, "name" => "Consacá", "code" => "52207"],
		["id" => 726, "name" => "Contadero", "code" => "52210"],
		["id" => 727, "name" => "Córdoba", "code" => "52215"],
		["id" => 728, "name" => "Cuaspúd", "code" => "52224"],
		["id" => 729, "name" => "Cumbal", "code" => "52227"],
		["id" => 730, "name" => "Cumbitara", "code" => "52233"],
		["id" => 731, "name" => "Chachagüí", "code" => "52240"],
		["id" => 732, "name" => "El Charco ", "code" => "52250"],
		["id" => 733, "name" => "El Peñol ", "code" => "52254"],
		["id" => 734, "name" => "El Rosario ", "code" => "52256"],
		["id" => 735, "name" => "El Tablón De Gómez", "code" => "52258"],
		["id" => 736, "name" => "El Tambo ", "code" => "52260"],
		["id" => 737, "name" => "Funes", "code" => "52287"],
		["id" => 738, "name" => "Guachucal", "code" => "52317"],
		["id" => 739, "name" => "Guaitarilla", "code" => "52320"],
		["id" => 740, "name" => "Gualmatán", "code" => "52323"],
		["id" => 741, "name" => "Iles", "code" => "52352"],
		["id" => 742, "name" => "Imués", "code" => "52354"],
		["id" => 743, "name" => "Ipiales", "code" => "52356"],
		["id" => 744, "name" => "La Cruz ", "code" => "52378"],
		["id" => 745, "name" => "La Florida ", "code" => "52381"],
		["id" => 746, "name" => "La Llanada ", "code" => "52385"],
		["id" => 747, "name" => "La Tola ", "code" => "52390"],
		["id" => 748, "name" => "La Unión ", "code" => "52399"],
		["id" => 749, "name" => "Leiva", "code" => "52405"],
		["id" => 750, "name" => "Linares", "code" => "52411"],
		["id" => 751, "name" => "Los Andes ", "code" => "52418"],
		["id" => 752, "name" => "Magüí", "code" => "52427"],
		["id" => 753, "name" => "Mallama", "code" => "52435"],
		["id" => 754, "name" => "Mosquera", "code" => "52473"],
		["id" => 755, "name" => "Nariño", "code" => "52480"],
		["id" => 756, "name" => "Olaya Herrera ", "code" => "52490"],
		["id" => 757, "name" => "Ospina", "code" => "52506"],
		["id" => 758, "name" => "Francisco Pizarro ", "code" => "52520"],
		["id" => 759, "name" => "Policarpa", "code" => "52540"],
		["id" => 760, "name" => "Potosí", "code" => "52560"],
		["id" => 761, "name" => "Providencia", "code" => "52565"],
		["id" => 762, "name" => "Puerres", "code" => "52573"],
		["id" => 763, "name" => "Pupiales", "code" => "52585"],
		["id" => 764, "name" => "Ricaurte", "code" => "52612"],
		["id" => 765, "name" => "Roberto Payán ", "code" => "52621"],
		["id" => 766, "name" => "Samaniego", "code" => "52678"],
		["id" => 767, "name" => "Sandoná", "code" => "52683"],
		["id" => 768, "name" => "San Bernardo ", "code" => "52685"],
		["id" => 769, "name" => "San Lorenzo ", "code" => "52687"],
		["id" => 770, "name" => "San Pablo ", "code" => "52693"],
		["id" => 771, "name" => "San Pedro De Cartago", "code" => "52694"],
		["id" => 772, "name" => "Santa Bárbara ", "code" => "52696"],
		["id" => 773, "name" => "Santacruz", "code" => "52699"],
		["id" => 774, "name" => "Sapuyes", "code" => "52720"],
		["id" => 775, "name" => "Taminango", "code" => "52786"],
		["id" => 776, "name" => "Tangua", "code" => "52788"],
		["id" => 777, "name" => "San Andrés De Tumaco", "code" => "52835"],
		["id" => 778, "name" => "Túquerres", "code" => "52838"],
		["id" => 779, "name" => "Yacuanquer", "code" => "52885"],
		["id" => 780, "name" => "San José De Cúcuta", "code" => "54001"],
		["id" => 781, "name" => "Ábrego", "code" => "54003"],
		["id" => 782, "name" => "Arboledas", "code" => "54051"],
		["id" => 783, "name" => "Bochalema", "code" => "54099"],
		["id" => 784, "name" => "Bucarasica", "code" => "54109"],
		["id" => 785, "name" => "Cácota", "code" => "54125"],
		["id" => 786, "name" => "Cáchira", "code" => "54128"],
		["id" => 787, "name" => "Chinácota", "code" => "54172"],
		["id" => 788, "name" => "Chitagá", "code" => "54174"],
		["id" => 789, "name" => "Convención", "code" => "54206"],
		["id" => 790, "name" => "Cucutilla", "code" => "54223"],
		["id" => 791, "name" => "Durania", "code" => "54239"],
		["id" => 792, "name" => "El Carmen ", "code" => "54245"],
		["id" => 793, "name" => "El Tarra ", "code" => "54250"],
		["id" => 794, "name" => "El Zulia ", "code" => "54261"],
		["id" => 795, "name" => "Gramalote", "code" => "54313"],
		["id" => 796, "name" => "Hacarí", "code" => "54344"],
		["id" => 797, "name" => "Herrán", "code" => "54347"],
		["id" => 798, "name" => "Labateca", "code" => "54377"],
		["id" => 799, "name" => "La Esperanza ", "code" => "54385"],
		["id" => 800, "name" => "La Playa ", "code" => "54398"],
		["id" => 801, "name" => "Los Patios ", "code" => "54405"],
		["id" => 802, "name" => "Lourdes", "code" => "54418"],
		["id" => 803, "name" => "Mutiscua", "code" => "54480"],
		["id" => 804, "name" => "Ocaña", "code" => "54498"],
		["id" => 805, "name" => "Pamplona", "code" => "54518"],
		["id" => 806, "name" => "Pamplonita", "code" => "54520"],
		["id" => 807, "name" => "Puerto Santander ", "code" => "54553"],
		["id" => 808, "name" => "Ragonvalia", "code" => "54599"],
		["id" => 809, "name" => "Salazar", "code" => "54660"],
		["id" => 810, "name" => "San Calixto ", "code" => "54670"],
		["id" => 811, "name" => "San Cayetano ", "code" => "54673"],
		["id" => 812, "name" => "Santiago", "code" => "54680"],
		["id" => 813, "name" => "Sardinata", "code" => "54720"],
		["id" => 814, "name" => "Silos", "code" => "54743"],
		["id" => 815, "name" => "Teorama", "code" => "54800"],
		["id" => 816, "name" => "Tibú", "code" => "54810"],
		["id" => 817, "name" => "Toledo", "code" => "54820"],
		["id" => 818, "name" => "Villa Caro ", "code" => "54871"],
		["id" => 819, "name" => "Villa Del Rosario", "code" => "54874"],
		["id" => 820, "name" => "Armenia", "code" => "63001"],
		["id" => 821, "name" => "Buenavista", "code" => "63111"],
		["id" => 822, "name" => "Calarcá", "code" => "63130"],
		["id" => 823, "name" => "Circasia", "code" => "63190"],
		["id" => 824, "name" => "Córdoba", "code" => "63212"],
		["id" => 825, "name" => "Filandia", "code" => "63272"],
		["id" => 826, "name" => "Génova", "code" => "63302"],
		["id" => 827, "name" => "La Tebaida ", "code" => "63401"],
		["id" => 828, "name" => "Montenegro", "code" => "63470"],
		["id" => 829, "name" => "Pijao", "code" => "63548"],
		["id" => 830, "name" => "Quimbaya", "code" => "63594"],
		["id" => 831, "name" => "Salento", "code" => "63690"],
		["id" => 832, "name" => "Pereira", "code" => "66001"],
		["id" => 833, "name" => "Apía", "code" => "66045"],
		["id" => 834, "name" => "Balboa", "code" => "66075"],
		["id" => 835, "name" => "Belén De Umbría", "code" => "66088"],
		["id" => 836, "name" => "Dosquebradas", "code" => "66170"],
		["id" => 837, "name" => "Guática", "code" => "66318"],
		["id" => 838, "name" => "La Celia ", "code" => "66383"],
		["id" => 839, "name" => "La Virginia ", "code" => "66400"],
		["id" => 840, "name" => "Marsella", "code" => "66440"],
		["id" => 841, "name" => "Mistrató", "code" => "66456"],
		["id" => 842, "name" => "Pueblo Rico ", "code" => "66572"],
		["id" => 843, "name" => "Quinchía", "code" => "66594"],
		["id" => 844, "name" => "Santa Rosa De Cabal", "code" => "66682"],
		["id" => 845, "name" => "Santuario", "code" => "66687"],
		["id" => 846, "name" => "Bucaramanga", "code" => "68001"],
		["id" => 847, "name" => "Aguada", "code" => "68013"],
		["id" => 848, "name" => "Albania", "code" => "68020"],
		["id" => 849, "name" => "Aratoca", "code" => "68051"],
		["id" => 850, "name" => "Barbosa", "code" => "68077"],
		["id" => 851, "name" => "Barichara", "code" => "68079"],
		["id" => 852, "name" => "Barrancabermeja", "code" => "68081"],
		["id" => 853, "name" => "Betulia", "code" => "68092"],
		["id" => 854, "name" => "Bolívar", "code" => "68101"],
		["id" => 855, "name" => "Cabrera", "code" => "68121"],
		["id" => 856, "name" => "California", "code" => "68132"],
		["id" => 857, "name" => "Capitanejo", "code" => "68147"],
		["id" => 858, "name" => "Carcasí", "code" => "68152"],
		["id" => 859, "name" => "Cepitá", "code" => "68160"],
		["id" => 860, "name" => "Cerrito", "code" => "68162"],
		["id" => 861, "name" => "Charalá", "code" => "68167"],
		["id" => 862, "name" => "Charta", "code" => "68169"],
		["id" => 863, "name" => "Chima", "code" => "68176"],
		["id" => 864, "name" => "Chipatá", "code" => "68179"],
		["id" => 865, "name" => "Cimitarra", "code" => "68190"],
		["id" => 866, "name" => "Concepción", "code" => "68207"],
		["id" => 867, "name" => "Confines", "code" => "68209"],
		["id" => 868, "name" => "Contratación", "code" => "68211"],
		["id" => 869, "name" => "Coromoro", "code" => "68217"],
		["id" => 870, "name" => "Curití", "code" => "68229"],
		["id" => 871, "name" => "El Carmen De Chucurí", "code" => "68235"],
		["id" => 872, "name" => "El Guacamayo ", "code" => "68245"],
		["id" => 873, "name" => "El Peñón ", "code" => "68250"],
		["id" => 874, "name" => "El Playón ", "code" => "68255"],
		["id" => 875, "name" => "Encino", "code" => "68264"],
		["id" => 876, "name" => "Enciso", "code" => "68266"],
		["id" => 877, "name" => "Florián", "code" => "68271"],
		["id" => 878, "name" => "Floridablanca", "code" => "68276"],
		["id" => 879, "name" => "Galán", "code" => "68296"],
		["id" => 880, "name" => "Gámbita", "code" => "68298"],
		["id" => 881, "name" => "Girón", "code" => "68307"],
		["id" => 882, "name" => "Guaca", "code" => "68318"],
		["id" => 883, "name" => "Guadalupe", "code" => "68320"],
		["id" => 884, "name" => "Guapotá", "code" => "68322"],
		["id" => 885, "name" => "Guavatá", "code" => "68324"],
		["id" => 886, "name" => "Güepsa", "code" => "68327"],
		["id" => 887, "name" => "Hato", "code" => "68344"],
		["id" => 888, "name" => "Jesús María ", "code" => "68368"],
		["id" => 889, "name" => "Jordán", "code" => "68370"],
		["id" => 890, "name" => "La Belleza ", "code" => "68377"],
		["id" => 891, "name" => "Landázuri", "code" => "68385"],
		["id" => 892, "name" => "La Paz ", "code" => "68397"],
		["id" => 893, "name" => "Lebrija", "code" => "68406"],
		["id" => 894, "name" => "Los Santos ", "code" => "68418"],
		["id" => 895, "name" => "Macaravita", "code" => "68425"],
		["id" => 896, "name" => "Málaga", "code" => "68432"],
		["id" => 897, "name" => "Matanza", "code" => "68444"],
		["id" => 898, "name" => "Mogotes", "code" => "68464"],
		["id" => 899, "name" => "Molagavita", "code" => "68468"],
		["id" => 900, "name" => "Ocamonte", "code" => "68498"],
		["id" => 901, "name" => "Oiba", "code" => "68500"],
		["id" => 902, "name" => "Onzaga", "code" => "68502"],
		["id" => 903, "name" => "Palmar", "code" => "68522"],
		["id" => 904, "name" => "Palmas Del Socorro", "code" => "68524"],
		["id" => 905, "name" => "Páramo", "code" => "68533"],
		["id" => 906, "name" => "Piedecuesta", "code" => "68547"],
		["id" => 907, "name" => "Pinchote", "code" => "68549"],
		["id" => 908, "name" => "Puente Nacional ", "code" => "68572"],
		["id" => 909, "name" => "Puerto Parra ", "code" => "68573"],
		["id" => 910, "name" => "Puerto Wilches ", "code" => "68575"],
		["id" => 911, "name" => "Rionegro", "code" => "68615"],
		["id" => 912, "name" => "Sabana De Torres", "code" => "68655"],
		["id" => 913, "name" => "San Andrés ", "code" => "68669"],
		["id" => 914, "name" => "San Benito ", "code" => "68673"],
		["id" => 915, "name" => "San Gil ", "code" => "68679"],
		["id" => 916, "name" => "San Joaquín ", "code" => "68682"],
		["id" => 917, "name" => "San José De Miranda", "code" => "68684"],
		["id" => 918, "name" => "San Miguel ", "code" => "68686"],
		["id" => 919, "name" => "San Vicente De Chucurí", "code" => "68689"],
		["id" => 920, "name" => "Santa Bárbara ", "code" => "68705"],
		["id" => 921, "name" => "Santa Helena Del Opón", "code" => "68720"],
		["id" => 922, "name" => "Simacota", "code" => "68745"],
		["id" => 923, "name" => "Socorro", "code" => "68755"],
		["id" => 924, "name" => "Suaita", "code" => "68770"],
		["id" => 925, "name" => "Sucre", "code" => "68773"],
		["id" => 926, "name" => "Suratá", "code" => "68780"],
		["id" => 927, "name" => "Tona", "code" => "68820"],
		["id" => 928, "name" => "Valle De San José", "code" => "68855"],
		["id" => 929, "name" => "Vélez", "code" => "68861"],
		["id" => 930, "name" => "Vetas", "code" => "68867"],
		["id" => 931, "name" => "Villanueva", "code" => "68872"],
		["id" => 932, "name" => "Zapatoca", "code" => "68895"],
		["id" => 933, "name" => "Sincelejo", "code" => "70001"],
		["id" => 934, "name" => "Buenavista", "code" => "70110"],
		["id" => 935, "name" => "Caimito", "code" => "70124"],
		["id" => 936, "name" => "Colosó", "code" => "70204"],
		["id" => 937, "name" => "Corozal", "code" => "70215"],
		["id" => 938, "name" => "Coveñas", "code" => "70221"],
		["id" => 939, "name" => "Chalán", "code" => "70230"],
		["id" => 940, "name" => "El Roble ", "code" => "70233"],
		["id" => 941, "name" => "Galeras", "code" => "70235"],
		["id" => 942, "name" => "Guaranda", "code" => "70265"],
		["id" => 943, "name" => "La Unión ", "code" => "70400"],
		["id" => 944, "name" => "Los Palmitos ", "code" => "70418"],
		["id" => 945, "name" => "Majagual", "code" => "70429"],
		["id" => 946, "name" => "Morroa", "code" => "70473"],
		["id" => 947, "name" => "Ovejas", "code" => "70508"],
		["id" => 948, "name" => "Palmito", "code" => "70523"],
		["id" => 949, "name" => "Sampués", "code" => "70670"],
		["id" => 950, "name" => "San Benito Abad", "code" => "70678"],
		["id" => 951, "name" => "San Juan De Betulia", "code" => "70702"],
		["id" => 952, "name" => "San Marcos ", "code" => "70708"],
		["id" => 953, "name" => "San Onofre ", "code" => "70713"],
		["id" => 954, "name" => "San Pedro ", "code" => "70717"],
		["id" => 955, "name" => "San Luis De Sincé", "code" => "70742"],
		["id" => 956, "name" => "Sucre", "code" => "70771"],
		["id" => 957, "name" => "Santiago De Tolú", "code" => "70820"],
		["id" => 958, "name" => "Tolú Viejo ", "code" => "70823"],
		["id" => 959, "name" => "Ibagué", "code" => "73001"],
		["id" => 960, "name" => "Alpujarra", "code" => "73024"],
		["id" => 961, "name" => "Alvarado", "code" => "73026"],
		["id" => 962, "name" => "Ambalema", "code" => "73030"],
		["id" => 963, "name" => "Anzoátegui", "code" => "73043"],
		["id" => 964, "name" => "Armero", "code" => "73055"],
		["id" => 965, "name" => "Ataco", "code" => "73067"],
		["id" => 966, "name" => "Cajamarca", "code" => "73124"],
		["id" => 967, "name" => "Carmen De Apicalá", "code" => "73148"],
		["id" => 968, "name" => "Casabianca", "code" => "73152"],
		["id" => 969, "name" => "Chaparral", "code" => "73168"],
		["id" => 970, "name" => "Coello", "code" => "73200"],
		["id" => 971, "name" => "Coyaima", "code" => "73217"],
		["id" => 972, "name" => "Cunday", "code" => "73226"],
		["id" => 973, "name" => "Dolores", "code" => "73236"],
		["id" => 974, "name" => "Espinal", "code" => "73268"],
		["id" => 975, "name" => "Falan", "code" => "73270"],
		["id" => 976, "name" => "Flandes", "code" => "73275"],
		["id" => 977, "name" => "Fresno", "code" => "73283"],
		["id" => 978, "name" => "Guamo", "code" => "73319"],
		["id" => 979, "name" => "Herveo", "code" => "73347"],
		["id" => 980, "name" => "Honda", "code" => "73349"],
		["id" => 981, "name" => "Icononzo", "code" => "73352"],
		["id" => 982, "name" => "Lérida", "code" => "73408"],
		["id" => 983, "name" => "Líbano", "code" => "73411"],
		[
			"id" => 984,
			"name" => "San Sebastián De Mariquita",
			"code" => "73443",
		],
		["id" => 985, "name" => "Melgar", "code" => "73449"],
		["id" => 986, "name" => "Murillo", "code" => "73461"],
		["id" => 987, "name" => "Natagaima", "code" => "73483"],
		["id" => 988, "name" => "Ortega", "code" => "73504"],
		["id" => 989, "name" => "Palocabildo", "code" => "73520"],
		["id" => 990, "name" => "Piedras", "code" => "73547"],
		["id" => 991, "name" => "Planadas", "code" => "73555"],
		["id" => 992, "name" => "Prado", "code" => "73563"],
		["id" => 993, "name" => "Purificación", "code" => "73585"],
		["id" => 994, "name" => "Rioblanco", "code" => "73616"],
		["id" => 995, "name" => "Roncesvalles", "code" => "73622"],
		["id" => 996, "name" => "Rovira", "code" => "73624"],
		["id" => 997, "name" => "Saldaña", "code" => "73671"],
		["id" => 998, "name" => "San Antonio ", "code" => "73675"],
		["id" => 999, "name" => "San Luis ", "code" => "73678"],
		["id" => 1000, "name" => "Santa Isabel ", "code" => "73686"],
		["id" => 1001, "name" => "Suárez", "code" => "73770"],
		["id" => 1002, "name" => "Valle De San Juan", "code" => "73854"],
		["id" => 1003, "name" => "Venadillo", "code" => "73861"],
		["id" => 1004, "name" => "Villahermosa", "code" => "73870"],
		["id" => 1005, "name" => "Villarrica", "code" => "73873"],
		["id" => 1006, "name" => "Cali", "code" => "76001"],
		["id" => 1007, "name" => "Alcalá", "code" => "76020"],
		["id" => 1008, "name" => "Andalucía", "code" => "76036"],
		["id" => 1009, "name" => "Ansermanuevo", "code" => "76041"],
		["id" => 1010, "name" => "Argelia", "code" => "76054"],
		["id" => 1011, "name" => "Bolívar", "code" => "76100"],
		["id" => 1012, "name" => "Buenaventura", "code" => "76109"],
		["id" => 1013, "name" => "Guadalajara De Buga", "code" => "76111"],
		["id" => 1014, "name" => "Bugalagrande", "code" => "76113"],
		["id" => 1015, "name" => "Caicedonia", "code" => "76122"],
		["id" => 1016, "name" => "Calima", "code" => "76126"],
		["id" => 1017, "name" => "Candelaria", "code" => "76130"],
		["id" => 1018, "name" => "Cartago", "code" => "76147"],
		["id" => 1019, "name" => "Dagua", "code" => "76233"],
		["id" => 1020, "name" => "El Águila ", "code" => "76243"],
		["id" => 1021, "name" => "El Cairo ", "code" => "76246"],
		["id" => 1022, "name" => "El Cerrito ", "code" => "76248"],
		["id" => 1023, "name" => "El Dovio ", "code" => "76250"],
		["id" => 1024, "name" => "Florida", "code" => "76275"],
		["id" => 1025, "name" => "Ginebra", "code" => "76306"],
		["id" => 1026, "name" => "Guacarí", "code" => "76318"],
		["id" => 1027, "name" => "Jamundí", "code" => "76364"],
		["id" => 1028, "name" => "La Cumbre ", "code" => "76377"],
		["id" => 1029, "name" => "La Unión ", "code" => "76400"],
		["id" => 1030, "name" => "La Victoria ", "code" => "76403"],
		["id" => 1031, "name" => "Obando", "code" => "76497"],
		["id" => 1032, "name" => "Palmira", "code" => "76520"],
		["id" => 1033, "name" => "Pradera", "code" => "76563"],
		["id" => 1034, "name" => "Restrepo", "code" => "76606"],
		["id" => 1035, "name" => "Riofrío", "code" => "76616"],
		["id" => 1036, "name" => "Roldanillo", "code" => "76622"],
		["id" => 1037, "name" => "San Pedro ", "code" => "76670"],
		["id" => 1038, "name" => "Sevilla", "code" => "76736"],
		["id" => 1039, "name" => "Toro", "code" => "76823"],
		["id" => 1040, "name" => "Trujillo", "code" => "76828"],
		["id" => 1041, "name" => "Tuluá", "code" => "76834"],
		["id" => 1042, "name" => "Ulloa", "code" => "76845"],
		["id" => 1043, "name" => "Versalles", "code" => "76863"],
		["id" => 1044, "name" => "Vijes", "code" => "76869"],
		["id" => 1045, "name" => "Yotoco", "code" => "76890"],
		["id" => 1046, "name" => "Yumbo", "code" => "76892"],
		["id" => 1047, "name" => "Zarzal", "code" => "76895"],
		["id" => 1048, "name" => "Arauca", "code" => "81001"],
		["id" => 1049, "name" => "Arauquita", "code" => "81065"],
		["id" => 1050, "name" => "Cravo Norte ", "code" => "81220"],
		["id" => 1051, "name" => "Fortul", "code" => "81300"],
		["id" => 1052, "name" => "Puerto Rondón ", "code" => "81591"],
		["id" => 1053, "name" => "Saravena", "code" => "81736"],
		["id" => 1054, "name" => "Tame", "code" => "81794"],
		["id" => 1055, "name" => "Yopal", "code" => "85001"],
		["id" => 1056, "name" => "Aguazul", "code" => "85010"],
		["id" => 1057, "name" => "Chámeza", "code" => "85015"],
		["id" => 1058, "name" => "Hato Corozal ", "code" => "85125"],
		["id" => 1059, "name" => "La Salina ", "code" => "85136"],
		["id" => 1060, "name" => "Maní", "code" => "85139"],
		["id" => 1061, "name" => "Monterrey", "code" => "85162"],
		["id" => 1062, "name" => "Nunchía", "code" => "85225"],
		["id" => 1063, "name" => "Orocué", "code" => "85230"],
		["id" => 1064, "name" => "Paz De Ariporo", "code" => "85250"],
		["id" => 1065, "name" => "Pore", "code" => "85263"],
		["id" => 1066, "name" => "Recetor", "code" => "85279"],
		["id" => 1067, "name" => "Sabanalarga", "code" => "85300"],
		["id" => 1068, "name" => "Sácama", "code" => "85315"],
		["id" => 1069, "name" => "San Luis De Palenque", "code" => "85325"],
		["id" => 1070, "name" => "Támara", "code" => "85400"],
		["id" => 1071, "name" => "Tauramena", "code" => "85410"],
		["id" => 1072, "name" => "Trinidad", "code" => "85430"],
		["id" => 1073, "name" => "Villanueva", "code" => "85440"],
		["id" => 1074, "name" => "Mocoa", "code" => "86001"],
		["id" => 1075, "name" => "Colón", "code" => "86219"],
		["id" => 1076, "name" => "Orito", "code" => "86320"],
		["id" => 1077, "name" => "Puerto Asís ", "code" => "86568"],
		["id" => 1078, "name" => "Puerto Caicedo ", "code" => "86569"],
		["id" => 1079, "name" => "Puerto Guzmán ", "code" => "86571"],
		["id" => 1080, "name" => "Puerto Leguízamo ", "code" => "86573"],
		["id" => 1081, "name" => "Sibundoy", "code" => "86749"],
		["id" => 1082, "name" => "San Francisco ", "code" => "86755"],
		["id" => 1083, "name" => "San Miguel ", "code" => "86757"],
		["id" => 1084, "name" => "Santiago", "code" => "86760"],
		["id" => 1085, "name" => "Valle Del Guamuez", "code" => "86865"],
		["id" => 1086, "name" => "Villagarzón", "code" => "86885"],
		["id" => 1087, "name" => "San Andrés ", "code" => "88001"],
		["id" => 1088, "name" => "Providencia", "code" => "88564"],
		["id" => 1089, "name" => "Leticia", "code" => "91001"],
		["id" => 1090, "name" => "El Encanto ", "code" => "91263"],
		["id" => 1091, "name" => "La Chorrera ", "code" => "91405"],
		["id" => 1092, "name" => "La Pedrera ", "code" => "91407"],
		["id" => 1093, "name" => "La Victoria ", "code" => "91430"],
		["id" => 1094, "name" => "Mirití - Paraná", "code" => "91460"],
		["id" => 1095, "name" => "Puerto Alegría ", "code" => "91530"],
		["id" => 1096, "name" => "Puerto Arica ", "code" => "91536"],
		["id" => 1097, "name" => "Puerto Nariño ", "code" => "91540"],
		["id" => 1098, "name" => "Puerto Santander ", "code" => "91669"],
		["id" => 1099, "name" => "Tarapacá", "code" => "91798"],
		["id" => 1100, "name" => "Inírida", "code" => "94001"],
		["id" => 1101, "name" => "Barranco Minas ", "code" => "94343"],
		["id" => 1102, "name" => "Mapiripana", "code" => "94663"],
		["id" => 1103, "name" => "San Felipe ", "code" => "94883"],
		["id" => 1104, "name" => "Puerto Colombia ", "code" => "94884"],
		["id" => 1105, "name" => "La Guadalupe ", "code" => "94885"],
		["id" => 1106, "name" => "Cacahual", "code" => "94886"],
		["id" => 1107, "name" => "Pana Pana ", "code" => "94887"],
		["id" => 1108, "name" => "Morichal", "code" => "94888"],
		["id" => 1109, "name" => "San José Del Guaviare", "code" => "95001"],
		["id" => 1110, "name" => "Calamar", "code" => "95015"],
		["id" => 1111, "name" => "El Retorno ", "code" => "95025"],
		["id" => 1112, "name" => "Miraflores", "code" => "95200"],
		["id" => 1113, "name" => "Mitú", "code" => "97001"],
		["id" => 1114, "name" => "Carurú", "code" => "97161"],
		["id" => 1115, "name" => "Pacoa", "code" => "97511"],
		["id" => 1116, "name" => "Taraira", "code" => "97666"],
		["id" => 1117, "name" => "Papunahua", "code" => "97777"],
		["id" => 1118, "name" => "Yavaraté", "code" => "97889"],
		["id" => 1119, "name" => "Puerto Carreño ", "code" => "99001"],
		["id" => 1120, "name" => "La Primavera ", "code" => "99524"],
		["id" => 1121, "name" => "Santa Rosalía ", "code" => "99624"],
		["id" => 1122, "name" => "Cumaribo", "code" => "99773"],
	];

	return $this->getValueFromArray($municipalities, $key, $value);

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function getTypeWorker($value, $key = "code") {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	$type_workers =  [
		[
			"id" => 1, 
			"name" => "Dependiente", 
			"code" => "01" 
		], 
		[
			"id" => 2, 
			"name" => "Servicio domestico", 
			"code" => "02" 
		], 
		[
			"id" => 3, 
			"name" => "Madre comunitaria", 
			"code" => "04" 
		], 
		[
			"id" => 4, 
			"name" => "Aprendices del Sena en etapa lectiva", 
			"code" => "12" 
		], 
		[
			"id" => 5, 
			"name" => "Funcionarios públicos sin tope máximo de ibc", 
			"code" => "18" 
		], 
		[
			"id" => 6, 
			"name" => "Aprendices del SENA en etapa productiva", 
			"code" => "19" 
		], 
		[
			"id" => 7, 
			"name" => "Estudiantes de postgrado en salud", 
			"code" => "21" 
		], 
		[
			"id" => 8, 
			"name" => "Profesor de establecimiento particular", 
			"code" => "22" 
		], 
		[
			"id" => 9, 
			"name" => "Estudiantes aportes solo riesgos laborales", 
			"code" => "23" 
		], 
		[
			"id" => 10, 
			"name" => "Dependiente entidades o universidades públicas con régimen especial en salud", 
			"code" => "30" 
		], 
		[
			"id" => 11, 
			"name" => "Cooperados o pre cooperativas de trabajo asociado", 
			"code" => "31" 
		], 
		[
			"id" => 12, 
			"name" => "Trabajador dependiente de entidad beneficiaria del sistema general de participaciones - aportes patronales", 
			"code" => "47" 
		], 
		[
			"id" => 13, 
			"name" => "Trabajador de tiempo parcial", 
			"code" => "51" 
		], 
		[
			"id" => 14, 
			"name" => "Pre pensionado de entidad en liquidación.", 
			"code" => "54" 
		], 
		[
			"id" => 15, 
			"name" => "Pre pensionado con aporte voluntario a salud", 
			"code" => "56" 
		], 
		[
			"id" => 16, 
			"name" => "Estudiantes de prácticas laborales en el sector público", 
			"code" => "58" 
		] 
	] ;

	return $this->getValueFromArray($type_workers, $key, $value);

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function getValueFromArray($data, $key, $value) {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
  
	foreach ($data as $item) {
		if ($item[$key] === $value) {
			return $item;
		}
	}
	return null;

$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
}
function getAPICloudConfiguracion() {
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
	 
      $nm_select = "
		SELECT 
			funcionalidades_extras 
		FROM 
			erp_principal.empresas 
		WHERE 
			NIT = '$this->sc_temp_nit_emp' AND 
			funcionalidades_extras IS NOT NULL
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_config = false;
          $ds_config_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (empty($ds_config )) return [];
	
	$decode_data = json_decode($ds_config[0][0], true);
	
	$data = [];	
	
	if (!empty($decode_data["nel_env"])) {
		$data["nomina"] = [
			"type_environment_id" => $decode_data["nel_env"]["nel_env_type_environment_id"],
		  	"id" => $decode_data["nel_env"]["nel_env_id"],
		  	"pin" => $decode_data["nel_env"]["nel_env_pin"],
		  	"test_set_id" => $decode_data["nel_env"]["nel_env_test_set_id"],
		];
	}
	
	if (!empty($decode_data["pos_env"])) {
		$data["pos"] = [
			"type_environment_id" => $decode_data["pos_env"]["pos_env_type_environment_id"],
		  	"id" => $decode_data["pos_env"]["pos_env_id"],
		  	"pin" => $decode_data["pos_env"]["pos_env_pin"],
		  	"test_set_id" => $decode_data["pos_env"]["pos_env_test_set_id"],
		];
	}
	
	return $data;
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_documentos_electronicos_no_enviados_service($nmgp_val);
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
            nm_limpa_str_blank_documentos_electronicos_no_enviados_service($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_documentos_electronicos_no_enviados_service") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_documentos_electronicos_no_enviados_service']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_POST["usr_centrocostos"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_centrocostos"]);
   }
   if (isset($_GET["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_GET["usr_centrocostos"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_centrocostos"]);
   }
   if (!isset($_SESSION["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = "";
   }
   if (isset($_POST["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_POST["usr_empresa"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_empresa"]);
   }
   if (isset($_GET["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_GET["usr_empresa"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_empresa"]);
   }
   if (!isset($_SESSION["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = "";
   }
   if (isset($_POST["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_POST["nit_emp"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["nit_emp"]);
   }
   if (isset($_GET["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_GET["nit_emp"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["nit_emp"]);
   }
   if (!isset($_SESSION["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = "";
   }
   if (isset($_POST["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_POST["usr_login"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_login"]);
   }
   if (isset($_GET["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_GET["usr_login"];
       nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_login"]);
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_documentos_electronicos_no_enviados_service";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_documentos_electronicos_no_enviados_service' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_documentos_electronicos_no_enviados_service' == $sReferer || 'blank_documentos_electronicos_no_enviados_service_' == substr($sReferer, 0, 50))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_documentos_electronicos_no_enviados_service')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_documentos_electronicos_no_enviados_service']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_documentos_electronicos_no_enviados_service_erro.php");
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
                nm_limpa_str_blank_documentos_electronicos_no_enviados_service($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($usr_centrocostos)) 
       {
           $_SESSION['usr_centrocostos'] = $usr_centrocostos;
           nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_centrocostos"]);
       }
       if (isset($usr_empresa)) 
       {
           $_SESSION['usr_empresa'] = $usr_empresa;
           nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_empresa"]);
       }
       if (isset($nit_emp)) 
       {
           $_SESSION['nit_emp'] = $nit_emp;
           nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["nit_emp"]);
       }
       if (isset($usr_login)) 
       {
           $_SESSION['usr_login'] = $usr_login;
           nm_limpa_str_blank_documentos_electronicos_no_enviados_service($_SESSION["usr_login"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_documentos_electronicos_no_enviados_service = new blank_documentos_electronicos_no_enviados_service_apl();
   $contr_blank_documentos_electronicos_no_enviados_service->controle();
//
   function nm_limpa_str_blank_documentos_electronicos_no_enviados_service(&$str)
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

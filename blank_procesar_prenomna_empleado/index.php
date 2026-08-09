<?php
   include_once('blank_procesar_prenomna_empleado_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_procesar_prenomna_empleado_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_procesar_prenomna_empleado"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "admin"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20260316"; 
      $this->nm_hr_criacao   = "101433"; 
      $this->nm_autor_alt    = "admin"; 
      $this->nm_dt_ult_alt   = "20260325"; 
      $this->nm_hr_ult_alt   = "114026"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_procesar_prenomna_empleado';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['actual_lang']) || $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['actual_lang'] = $this->str_lang;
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
          include_once("blank_procesar_prenomna_empleado_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_procesar_prenomna_empleado"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_procesar_prenomna_empleado"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_procesar_prenomna_empleado_erro.class.php"); 
      $this->Erro = new blank_procesar_prenomna_empleado_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_procesar_prenomna_empleado'); 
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
      if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQNwZ9rqZ1BYHuX7DMrwV9FeHEX/VEX7HQFYZkBiD1vsZMJeDMBYZSJ3DWX7HIrqD9JKZSFGHAN7HuX7HgvOVcFeDWXCDoJsDcBwH9B/Z1rYHQJwHgveVkJ3DWF/VoBiDcJUZSX7Z1BYHuFaDMzGDkB/DWF/DoXGHQXGH9B/HIBeHQraHgveZSJ3HEFaHMJwHQXOZSX7Z1zGVWJeDMvmVcFKV5BmVoBqD9BsZkFGHArKV5FaDErKHENiV5FaDorqD9NwH9X7Z1rwD5NUHuBOVIBODWFYHMBiD9BsVIraD1rwV5X7HgBeHEFKV5FaDorqD9XsDQJsHArYD5NUHuvmDkB/V5X7VorqD9XOZSB/Z1BeD5rqDMzGHEJGH5FYDoraD9NwH9FUZ1rwV5JeHuzGVIBODWFYDoJsD9BsH9B/Z1rYV5FUDMBYHEJqV5FaVoB/D9XsDQFGHAveD5rqHgrKVcBODWFaDoNUD9BsVIJwZ1NOD5BqDEBeHEBUDWF/HIJsD9XsZ9JeD1BeD5F7DMvmVcXKHEF/HIFUD9JmH9FaHAvmD5BOHgBOHErCV5B7ZuXGDcBwDQBqHAN7HQF7DMvmVcFKV5BmVoBqD9BsZkFGHArKHuBOHgBYVkJ3DWXCHIBiDcXGDuBqHANOHQB/DMrwV9FeH5XKVErqHQNwZ1X7DSNOD5JwHgvCHArCDWXCHIBODcXGDQFaDSN7HQFaDMrwVcB/DuX7HMX7HQBsH9BOD1rKHQBODMrYZSXeDuFYVoXGDcJeZ9rqD1BeHQXGDMvsVIB/HEFYHIrqDcFYZ1BiHIveHuFUHgvCHArsDuFaHIFGHQJKDQFUHIrKHQJsDMrwV9BUHEX/VErqDcFYZ1BOHAvsZMXGHgvCHArCDWFqHMBiHQFYDQB/HAveV5FaHgNKDkBODuFqDoFGDcBqVIJwD1rwHQF7HgBYVkJ3V5FqHIB/HQXODQFUHIrKHuJeDMrwV9FeV5F/HMFUHQBsH9BqHABYHuJsHgvCHEJqDWXCHMFaDcXGDQFaD1BeHQBODMrwVcB/DWJeHIBiDcFYZ1BOHAvsD5JeDMrYZSXeDuFYVoXGDcJeZ9rqD1BeHuFGDMvsVIBsHEX7HMJwDcNmZ1BODSNOHuJwHgvCHEJqDWr/HIraHQBiZSFUDSN7HuFUDMrwVcB/HEX/VErqHQNwH9BqD1rwHQBOHgvCHEJqHEXCHIJwHQXODQFaHANOHQFaHgNKDkBODuFqDoFGDcBqVIJwD1rwHQrqHgBYDkXKDuFaHMX7DcBiZ9XGHAvCV5BODMrwVcB/DWJeHINUHQXOH9BqHIveHuB/HgvCHArsDWrGZuBqHQXOZSBiD1BOVWJwDMrwV9FeV5F/HMX7HQNmVIJsD1vsZMFaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7VorqDcBqZ1FaD1rKV5XGDMNKZSJ3H5X/ZuJsHQXGZSFUHAveV5BOHuNODkBODuX7VoX7DcBqZ1B/Z1vOD5raHgBOVkXeHEFqVoX7DcBwDQFGD1BOV5JwDMBYVIBODWFYVENUHQBiZ1B/HABYV5JsDMzGHAFKV5FaZuBOHQJeDuBOZ1rwVWXGHuBYDkFCDuX7VoX7D9BsH9B/Z1BeZMB/HgvCZSJGH5FYDoF7D9NwH9X7DSBYV5JeHuBYVcFKH5FqVoB/D9XOH9B/D1zGD5FaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7DoX7D9BsH9FaD1rwZMB/DMNKZSJGH5F/VoB/D9NwH9X7HArYV5JeHuzGVcrsH5FqVoFGDcJUZ1FaHAN7ZMBqDMzGHEJGDWr/HIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWrmVorqHQNmVINUHAvmD5BqHgveDkB/DWrGZuB/HQJKDQJsZ1vCV5FGHuNOV9FeDWXCVoBqDcJUVINUHArYHuXGDMNKZSXeV5FaDorqHQXODQB/D1vOVWXGDMzGV9FeH5XCDoFUHQJmZ1F7Z1vmD5rqDEBOHArCDWF/HIJwD9XsDQJsHABYD5FaHgvsVcBOV5F/DoNUD9XOZSB/Z1BOD5raHgBOHEFiDWFqVoX7DcBwZSX7HArYD5JsHuNODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBYHAFKV5B3DoBO";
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['embutida_init']) 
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
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_procesar_prenomna_empleado']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_procesar_prenomna_empleado_apl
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

      $this->Ini = new blank_procesar_prenomna_empleado_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_procesar_prenomna_empleado']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_procesar_prenomna_empleado']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_procesar_prenomna_empleado']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_procesar_prenomna_empleado'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_procesar_prenomna_empleado']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_procesar_prenomna_empleado']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_procesar_prenomna_empleado') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_procesar_prenomna_empleado']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_procesar_prenomna_empleado")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_procesar_prenomna_empleado']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_procesar_prenomna_empleado']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_procesar_prenomna_empleado']['exit'];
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
      include_once($this->Ini->path_aplicacao . "blank_procesar_prenomna_empleado_erro.class.php"); 
      $this->Erro      = new blank_procesar_prenomna_empleado_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  


$id_maestro = $_GET['id_maestro'];

 
      $nm_select = "SELECT idpago FROM rh_prenomina_maestro WHERE id_t=$id_maestro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dspal = array();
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
                        $this->dspal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dspal = false;
          $this->dspal_erro = $this->Db->ErrorMsg();
      } 
;
$var_pago=$this->dspal[0][0];

$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT tiponom,pagar,str_replace (convert(char(10),finicial,102), '.', '-') + ' ' + convert(char(8),finicial,20),str_replace (convert(char(10),ffinal,102), '.', '-') + ' ' + convert(char(8),ffinal,20),empleados,empresa,str_replace (convert(char(10),fecha_pci,102), '.', '-') + ' ' + convert(char(8),fecha_pci,20),str_replace (convert(char(10),fecha_pcf,102), '.', '-') + ' ' + convert(char(8),fecha_pcf,20) FROM rh_pagos WHERE id_pago=$var_pago"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT tiponom,pagar,convert(char(23),finicial,121),convert(char(23),ffinal,121),empleados,empresa,convert(char(23),fecha_pci,121),convert(char(23),fecha_pcf,121) FROM rh_pagos WHERE id_pago=$var_pago"; 
      }
      else
      { 
          $nm_select = "SELECT tiponom,pagar,finicial,ffinal,empleados,empresa,fecha_pci,fecha_pcf FROM rh_pagos WHERE id_pago=$var_pago"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_uptade = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_uptade[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_uptade = false;
          $this->ds_uptade_erro = $this->Db->ErrorMsg();
      } 
;

$tiponomi = $this->ds_uptade[0][0];
$pagar1 = $this->ds_uptade[0][1];
$finicial_new = $this->ds_uptade[0][2];  
$ffinal_new   = $this->ds_uptade[0][3];  



$date = strtotime($finicial_new);
$ano=date("Y", $date);
$dia=date("d", $date);
$mes=date("m", $date);

$date_fin = strtotime($ffinal_new);
$ano_fin=date("Y", $date_fin);
$dia_fin=date("j", $date_fin);
$mes_fin=date("n", $date_fin);

$todos_empleados=$this->ds_uptade[0][4];
$empresa_new=$this->ds_uptade[0][5];

$fec_pci=$this->ds_uptade[0][6];
$fec_pcf=$this->ds_uptade[0][7];

$acc_cant=0;
$acc_ddinero=0;
$acc_ddinerov=0;
$dinervacpagados=0;
$vdiavaca=0;
$dias_nominal=0;
$vlrprosalud=0;
$vlrpropension=0;
$valor_fondo=0;
$vlrtotalaux=0;
$d_trabajados=0;
$sueldo_provision=0;
$sueldo1=0;
$licnoremuneradas=0;
$horas_total=0;
$acc_ddinero_inca=0;
$dias_totvacas[0]=0;
$valordia=0;
$total_licencia=0;
$dias_totvacas[0]=0;
$ddinero_p=0;
$dias_cesa=0;
$mes_fin_vaca=0;
$new_devengado_dia_pen=0;
$new_devengado_dia_salud=0;
$feccesa='0000-00-00';
$valorfijo_rete=0;
$valor_fondo1=0;
$acc_cant_liq=0;
$dias_incapa_liq=0;
$valor_globalnosal=0;
$resultado_bonno=0;
$provision_pen=0;
$bandera_ajuste=0;
$pension_vacas=0;
$salud_vacas=0;
$todo_dev=0;

 
      $nm_select = "select calc_cesantia,`prima_serv`, `cesantias`, horas_sub_tra, licencia_pension, int_cesantias, solidaridad_pensional1, solidaridad_pensional2 from rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscalc = array();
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
                        $this->dscalc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscalc = false;
          $this->dscalc_erro = $this->Db->ErrorMsg();
      } 
;
$metodo_calc=(!empty($this->dscalc )) ? $this->dscalc[0][0] : 0;
$prim_1=(!empty($this->dscalc )) ? $this->dscalc[0][1] : 0;
$cesa_1=(!empty($this->dscalc )) ? $this->dscalc[0][2] : 0;
$horas_afec_subsidio=(!empty($this->dscalc )) ? $this->dscalc[0][3] : 0; 
$desc_licencinorem_pension=(!empty($this->dscalc )) ? $this->dscalc[0][4] : 0; 

$interes_cesa_conf=(!empty($this->dscalc )) ? $this->dscalc[0][5] : 0;

$fondo_soli1_conf=(!empty($this->dscalc )) ? $this->dscalc[0][6] : 0;

$fondo_soli2_conf=(!empty($this->dscalc )) ? $this->dscalc[0][7] : 0;


 
      $nm_select = "
SELECT em.autoretenedor_cree
FROM empresa_matriz em
JOIN empresa e ON em.codigoempresa = e.id_matriz
WHERE e.codigoempresa = $empresa_new
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsempcree = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsempcree[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsempcree = false;
          $this->dsempcree_erro = $this->Db->ErrorMsg();
      } 
;
$autocree=$this->dsempcree[0][0]; 

 

 
      $nm_select = "select smlv, auxtra, sminimointegral, tope_aux_tra, tope_max_cotss, uvt, tope_renta_excenta, lim_rent_infretefuente , porc_renta_trab_exenta from rh_sminimo where YEAR(avigente)= $ano"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds6 = array();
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
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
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
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds6[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds6 = false;
          $this->ds6_erro = $this->Db->ErrorMsg();
      } 
;
$salaminimo=$this->ds6[0][0];$aux=$this->ds6[0][1];$integral=$this->ds6[0][2];$tope_aux=$this->ds6[0][3];$tope_cotss=$this->ds6[0][4];$vr_UVT=$this->ds6[0][5]; 
$tope_rentaexc=$this->ds6[0][6];$liminf_retefuente=$this->ds6[0][7];$porc_rentatrab=$this->ds6[0][8];


if($vr_UVT ==0){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Parametro UVT se encuentra en cero (0), 
	por favor diligenciarlo en incrementos vigentes del año actual";
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}

$salamin_dia = $salaminimo/30;





 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT p.empleado, p.contratotipo, p.sueldo_actual, p.ent_arl, str_replace (convert(char(10),p.fecha_ingreso,102), '.', '-') + ' ' + convert(char(8),p.fecha_ingreso,20), p.pagar_auxilio, e.quincena_auxilio, str_replace (convert(char(10),e.fechafin,102), '.', '-') + ' ' + convert(char(8),e.fechafin,20), p.ent_eps, p.ent_pen, p.ent_caja, e.tipo_salario, p.tiporiesgo, e.termino_contrato, p.tipo_minsalud, if(p.subcentro_empleado = 0, e.Ccost, p.subcentro_empleado) as sc_alias_0, p.pila_operador, p.cargo_empleado, p.id_t FROM rh_prenomina_maestro p LEFT JOIN empleados e      ON e.id_t = p.empleado WHERE p.id_t = $id_maestro"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT p.empleado, p.contratotipo, p.sueldo_actual, p.ent_arl, convert(char(23),p.fecha_ingreso,121), p.pagar_auxilio, e.quincena_auxilio, convert(char(23),e.fechafin,121), p.ent_eps, p.ent_pen, p.ent_caja, e.tipo_salario, p.tiporiesgo, e.termino_contrato, p.tipo_minsalud, if(p.subcentro_empleado = 0, e.Ccost, p.subcentro_empleado) as sc_alias_0, p.pila_operador, p.cargo_empleado, p.id_t FROM rh_prenomina_maestro p LEFT JOIN empleados e      ON e.id_t = p.empleado WHERE p.id_t = $id_maestro"; 
      }
      else
      { 
          $nm_select = "SELECT 
    p.empleado,
    p.contratotipo,
    p.sueldo_actual,
    p.ent_arl,
    p.fecha_ingreso,
    p.pagar_auxilio,
    e.quincena_auxilio,
	e.fechafin,
    p.ent_eps,
    p.ent_pen,
    p.ent_caja,
	e.tipo_salario,
    p.tiporiesgo,
    e.termino_contrato,
    p.tipo_minsalud,
    if(p.subcentro_empleado = 0, e.Ccost, p.subcentro_empleado),
    p.pila_operador,
    p.cargo_empleado,
	p.id_t
FROM rh_prenomina_maestro p
LEFT JOIN empleados e 
    ON e.id_t = p.empleado
WHERE p.id_t = $id_maestro"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsempleado = array();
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
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsempleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsempleado = false;
          $this->dsempleado_erro = $this->Db->ErrorMsg();
      } 
;


if(empty($this->dsempleado )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "NO EXISTEN EMPLEADOS CON ESE TIPO DE NOMINA";
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}else{

	$contar= count($this->dsempleado );

	for ($fila=0;$fila<$contar;$fila++)
	{ 					
		$bandera_ajuste=0;
		$bandera_sede=0;
		$idempleado=$this->dsempleado[$fila][0];
		$tipo_contrato=$this->dsempleado[$fila][1];
		$sueldo_nominal=$this->dsempleado[$fila][2];
		$clasearp=$this->dsempleado[$fila][3];	
		$fechaingreso=$this->dsempleado[$fila][4];
		$pay_auxilio=$this->dsempleado[$fila][5];
		$qui_auxilio=$this->dsempleado[$fila][6];
		$ideps=$this->dsempleado[$fila][8];
		$idpension=$this->dsempleado[$fila][9];
		$idcaja=$this->dsempleado[$fila][10];
		$tip_sal=$this->dsempleado[$fila][11];
		$tip_riesgo=$this->dsempleado[$fila][12];
		$tip_contrato_dian=$this->dsempleado[$fila][13];
		$tip_contrato_minsalud=$this->dsempleado[$fila][14];

		$sede_emp=$this->dsempleado[$fila][15];

		$pila_emp=$this->dsempleado[$fila][16];

		$cargo_emp=$this->dsempleado[$fila][17];
		
		$id_maestro=$this->dsempleado[$fila][18];

		
		$valordia=($sueldo_nominal/30);	
		$valordiaaux=($aux/30);
		$fecharetiro=$this->dsempleado[$fila][7];
		
		
     $nm_select = "DELETE FROM rh_prenomina_detalle WHERE idmaestro=$id_maestro"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;


		 
      $nm_select = "select multicentro from rh_novedadnom 
	where empleado = $idempleado and finicio between '$finicial_new' and '$ffinal_new' and novliquidada = 0 
	GROUP BY multicentro
	ORDER BY multicentro = $sede_emp , multicentro
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm = array();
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
                        $this->nvm[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm = false;
          $this->nvm_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->nvm )){

			 
      $nm_select = "select multicentro from rh_novedadnom 
		where empleado = $idempleado and finicio between '$finicial_new' and '$ffinal_new' and novliquidada = 0 
		and multicentro != $sede_emp and novedad=200"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm1 = array();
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
                        $this->nvm1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm1 = false;
          $this->nvm1_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->nvm1 )){
				$bandera_sede=1;
			}else{
				$bandera_sede=0;
			}
			if($bandera_sede==0){
				 
      $nm_select = "select multicentro from rh_novedadnom 
		where empleado = $idempleado and finicio between '$finicial_new' and '$ffinal_new' and novliquidada = 0 
		and multicentro = $sede_emp and novedad !=200"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm2 = array();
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
                        $this->nvm2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm2 = false;
          $this->nvm2_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->nvm2 )){
					$bandera_sede=0;
				}else{
					$bandera_sede=1;
				}
			}else{
				 
      $nm_select = "select multicentro from rh_novedadnom 
		where empleado = $idempleado and finicio between '$finicial_new' and '$ffinal_new' and novliquidada = 0 
		and multicentro = $sede_emp "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm2 = array();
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
                        $this->nvm2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm2 = false;
          $this->nvm2_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->nvm2 )){
					$bandera_ajuste=1;
				}else{
					$bandera_ajuste=0;
				}
			}



			$contar_sede=count($this->nvm ) + ($bandera_sede-$bandera_ajuste);
			$dias_multised=0;
			if($pagar1==2 or $pagar1==3 or $pagar1==5){
				$contar_sede=1;
			}

			for($multic=0;$multic<$contar_sede;$multic++){


				if($bandera_sede==1 and ($contar_sede-1)==$multic){
					$mulsede=$sede_emp;
				}else{
					$mulsede=$this->nvm[$multic][0];
				}

				

				$resu_param=$this->param_contrato($tipo_contrato);	



				

				switch($pagar1){
					case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):
						
							$date_ingreso = strtotime($fechaingreso);
							$dia_in=date("d", $date_ingreso);

						if(empty($fecharetiro) or $fecharetiro =='0000-00-00')
						{

							if ((strtotime($fechaingreso) >=$date) and (strtotime($fechaingreso) <=$date_fin))
							{

							
								switch($tiponomi){
									case 1://Quincenal
										if($dia_in<=15){
											
											$numdianom=$this->dia_nominal($dia_in,$finicial_new,$ffinal_new,$tiponomi);
											$dias_nominal = $numdianom - $dia_in + 1;  
										}else{
												
											$numdianom=$this->dia_nominal($dia_in,$finicial_new,$ffinal_new,$tiponomi);
											$dias_nominal = $numdianom - $dia_in + 1; 
										}
										break;

									case 2://Mensual
										$numdianom=$this->dia_nominal($dia_in,$finicial_new,$ffinal_new,$tiponomi);
										$dias_nominal = $numdianom - $dia_in + 1; 
										break;
								}
							}else{
								
								if($tiponomi==1){
										
									$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
								}else{	
										
									$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
								}
							}			
						}else{ 

							if (($fechaingreso >=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro <=$ffinal_new))
							{
								$dias_nominal = $this->dias_trabajados($fechaingreso,$fecharetiro,$tiponomi);
							}
							if (($fechaingreso >=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro >=$ffinal_new))
							{
								$dias_nominal = $this->dias_trabajados($fechaingreso,$ffinal_new,$tiponomi);
							}
							if (($fechaingreso <=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro <=$ffinal_new))
							{
								$dias_nominal = $this->dias_trabajados($finicial_new,$fecharetiro,$tiponomi);
							}
							if (($fechaingreso <=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro >$ffinal_new))
							{

								if($tiponomi==1){
									$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
								}else{	
									$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
								}
							}
						}


						break;
				}	



				switch($pagar1)	
				{
					case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):



						


						$dias_totnovremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$id_maestro,1,$valordia,$salamin_dia,0,$mulsede,$finicial_new,$ffinal_new);
						$dias_totnovincap=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,4,$id_maestro,1,$valordia,$salamin_dia,1,$mulsede,$finicial_new,$ffinal_new);

						$dias_totvacas=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,5,$id_maestro,1,$valordia,$salamin_dia,1,$mulsede,$finicial_new,$ffinal_new);



						$dias_totsueldodia = $this->novedades_x_tipo(2,0,$idempleado,$tiponomi,6,$id_maestro,1,$valordia,$salamin_dia,0,$mulsede,$finicial_new,$ffinal_new);	

						$dias_totsueldodia_multi = $this->novedades_x_tipo(2,1,$idempleado,$tiponomi,6,$id_maestro,1,$valordia,$salamin_dia,0,$mulsede,$finicial_new,$ffinal_new);	



						 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, 														valor_dia,id_novedadnom,novliquidada,novedad 
			FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=0 AND multicentro = $mulsede
			AND finicio BETWEEN '$finicial_new' AND '$ffinal_new' and  (novedad IN (SELECT  v.idnovedades 
			FROM rh_novedades AS v
			 WHERE v.con_dian=30 OR v.con_dian=29 ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_vacaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones = false;
          $this->ds_vacaciones_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty ($this->ds_vacaciones )){
							$contarvacnew=count($this->ds_vacaciones );
							$acc_cant=0; $cant_h=0; $cant_p=0;
							for($t=0;$t<$contarvacnew;$t++){
								$cant_p=$this->ds_vacaciones[$t][0];
								$ddinero_p=$this->ds_vacaciones[$t][1];
								$dinerov_p=$this->ds_vacaciones[$t][2];
								$hijanov=$this->ds_vacaciones[$t][3];
								$vdiavaca=$this->ds_vacaciones[$t][4];
								$nov_id_new=$this->ds_vacaciones[$t][7];
								if($dinerov_p > 0 and $nov_id_new == 43)
								{
									 
      $nm_select = "SELECT COALESCE(SUM(cantidad),0), COALESCE(SUM(diasdinerovaca),0) 
						FROM rh_novedadnom WHERE  multicentro = $mulsede AND
						id_hija = $hijanov and 	 novedad=43 and vcuota=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hijas = array();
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
                        $this->ds_hijas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hijas = false;
          $this->ds_hijas_erro = $this->Db->ErrorMsg();
      } 
; 
									$cant_h = $this->ds_hijas[0][0];
									$ddinero_h = $this->ds_hijas[0][1];
								}
								else
								{
									$cant_h = 0;
									$ddinero_h =0;
									$vdiavaca=0;
									$cant_p=0;
								}

								if($nov_id_new==43){
									$acc_cant = $acc_cant + $cant_h + $cant_p - $ddinero_p ;
									$dinervacpagados=$acc_cant*$vdiavaca;

								}

								$acc_ddinero = $acc_ddinero + $ddinero_h;
							}


						}else{
							 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, valor_dia,id_novedadnom,novliquidada 
				FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=1 AND multicentro = $mulsede
				AND finicio BETWEEN '$finicial_new' AND '$ffinal_new' and (novedad=43 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones_liq = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_vacaciones_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones_liq = false;
          $this->ds_vacaciones_liq_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty ($this->ds_vacaciones_liq )){
								$contarvacnew_liq=count($this->ds_vacaciones_liq );
								for($l=0;$l<$contarvacnew_liq;$l++){
									$cant_pl=$this->ds_vacaciones_liq[$l][0];
									$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
								}
								$acc_ddinero=0;
								$acc_ddinerov=0;
								$dinervacpagados=0;
								$vdiavaca=0;
							}else{
								$acc_cant=0;
								$acc_ddinero=0;
								$acc_ddinerov=0;
								$dinervacpagados=0;
								$vdiavaca=0;
								$acc_cant_liq=0;
							}
						}

						$dinerolicencia=$this->new_licencias($idempleado,$mulsede,$finicial_new,$ffinal_new);

						$dias_incapa_liq=$this->new_incapacidad_liq($idempleado,$mulsede,$finicial_new,$ffinal_new);



						if (!empty ($dias_totvacas[2])){
							$dias_f =(date("j", strtotime($dias_totvacas[2])));
							$ano_vaca_i =(date("Y", strtotime($dias_totvacas[2])));
							$mes_inicion =(date("m", strtotime($dias_totvacas[2])));

							$ult_dia_mes = cal_days_in_month(CAL_GREGORIAN, ($mes_inicion), ($ano_vaca_i));

							if($ult_dia_mes==31){

								$d_vacas = ($dias_f + $dias_totvacas[0]);
								if($d_vacas>30){
								}

								$add_days  = $dias_totvacas[0];  
								$add_months = 0;  
								$add_years = 0;   
								$fin_fechavaca = 
         $this->nm_data->CalculaData($dias_totvacas[2], 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

								$mes_fin_vaca =(date("m", strtotime($fin_fechavaca)));


							}




							if($mes_inicion=='02' and ($mes_fin_vaca > $mes_inicion)){
								if($tiponomi==1){
									if($dia_fin >15){
										$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
										$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);
									}
								}else{

									$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
									$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);

								}
							}


						}



						 
      $nm_select = "SELECT COALESCE(SUM(vtotal),0) FROM rh_novedadnom WHERE empleado=$idempleado 
					and novliquidada=0 AND multicentro = $mulsede
					AND finicio BETWEEN '$finicial_new' AND '$ffinal_new' and novedad=28"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_inca = array();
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
                        $this->ds_inca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_inca = false;
          $this->ds_inca_erro = $this->Db->ErrorMsg();
      } 
;

						if(!empty ($this->ds_inca )){
							$acc_ddinero_inca=$this->ds_inca[0][0];

						}else{
							$acc_ddinero_inca=0;
						}








						$dias_totnovnoremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$id_maestro,1,$valordia,$salamin_dia,1,$mulsede,$finicial_new,$ffinal_new);



						$horas_total = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,1,0,$id_maestro,1,$valordia,$mulsede, $pagar1, 													$finicial_new, $ffinal_new);
						

						
						$dinero_pago_salarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,1,0,$id_maestro,1,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);

						$dinero_pago_nosalarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,2,0,$id_maestro,1,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);



						$novedades_fijas = $this->nov_pago_dinero(3,1,$idempleado,$tiponomi,2,0,$id_maestro,1,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);



						$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$id_maestro,2,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);

						$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$id_maestro,2,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);


						$horas_desc_empleado = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,0,4,$id_maestro,2,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);


						$valor_globalnosal = $this->novedad_nosalarial(3,0,$idempleado,$tiponomi,2,0,$id_maestro,1,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);


						if($dias_totsueldodia[0] != 0)
						{
							$dias_nominal = $dias_totsueldodia[0];

						}

						$dias_nominal_new=0;

						if($dias_totsueldodia_multi[0] > 0 and $mulsede != $sede_emp ){
							$dias_multised = $dias_multised + $dias_totsueldodia_multi[0];
							$dias_nominal_new = $dias_totsueldodia_multi[0];
						}elseif($mulsede != $sede_emp){
							$sueldo=0;
							$dias_nominal=0;
							if($dias_multised==0)							
								$dias_multised=0;
						}else{
							if($dias_multised>0){
								$dias_nominal = $dias_nominal - $dias_multised;
							}
						}

						if($dias_nominal_new>0 and $mulsede != $sede_emp){
							$dias_nominal=$dias_nominal_new;
						}else{
							$dias_nominal_new=0;
						}

						$tot_dias_remunerados=$dias_nominal-$dias_totnovnoremu[0]; 

						$d_trabajados=$dias_nominal-$dias_totnovremu[0]-$dias_totnovincap[0]-$dias_totvacas[0]-
							$dias_totnovnoremu[0]-$acc_cant_liq-$dinerolicencia[1]-$dias_incapa_liq;

						$vlr_salariales_per=$this->novedades_periodicas(($d_trabajados+$dias_totvacas[0]+
						$dias_totnovremu[0]+$dias_totnovincap[0]), $idempleado, $id_maestro, $tiponomi, 
						$dia_fin, $dias_totnovnoremu[0],$dias_nominal,$bandera_sede,$d_trabajados,$finicial_new);





					



						





						if($dia_fin>15 and $mes_fin=='02'){
							$dias_mes_f_new = cal_days_in_month(CAL_GREGORIAN, $mes_fin, $ano_fin);
							$dias_nov_feb=$dias_totnovremu[0]+$dias_totnovincap[0]+$dias_totvacas[0]
								-$dias_totnovnoremu[0];

							if($tiponomi==1 and ($dias_mes_f_new-15==$dias_nov_feb)){
								$d_trabajados=15-$dias_nov_feb;
							}
							else if($tiponomi==2 and ($dias_mes_f_new-30==$dias_nov_feb)){
								$d_trabajados=0;
							}
						}

						



						




						if($d_trabajados<0)
							$d_trabajados=0;
						$sueldo=$d_trabajados*$valordia;  




						if($dias_totvacas[1]!=0)
							$dias_dinerovacas = $dias_totvacas[1] - $dias_totvacas[0];
						else
							$dias_dinerovacas = 0;
						$sueldo1=$sueldo+(($dias_totvacas[1]+$acc_ddinero)*$valordia)+$dinervacpagados+$acc_ddinero_inca + $dinerolicencia[0] + $horas_total+$dinero_pago_salarial + $vlr_salariales_per[0]; 









						$sueldo_provision =$sueldo+($dias_totvacas[0]+$dias_totvacas[1]+$acc_ddinero)*$dias_totvacas[4]+$acc_ddinero_inca + 			$horas_total+$dinero_pago_salarial+$dias_totnovremu[3]+$vlr_salariales_per[0];



						if($dia_fin >15 and $mulsede==$sede_emp)
						{


							 
      $nm_select = "SELECT (COALESCE(sum(ibc),0) + COALESCE(sum(pago_no_salarial-vacas_compensadas),0)),
						COALESCE(sum(pago_no_salarial-vacas_compensadas),0)
						FROM rh_prenomina_maestro WHERE idpago = $var_pago and empleado=$idempleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->bono_new = array();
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
                        $this->bono_new[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->bono_new = false;
          $this->bono_new_erro = $this->Db->ErrorMsg();
      } 
;	
							$todo_dev=$this->bono_new[0][0];
							$nosalarial_pre=$this->bono_new[0][1];

							



							$resultado_bonno=$this->resultado_bono(($sueldo_provision+$todo_dev),$idempleado,( 
								$valor_globalnosal[0]+ $vlr_salariales_per[1] ), 
															$vlr_salariales_per[1],
															$valor_globalnosal[1],
															$valor_globalnosal[0],$dinero_pago_nosalarial,$nosalarial_pre,$ffinal_new);

							$sueldo1=$sueldo1+$resultado_bonno;

							$sueldo_provision=$sueldo_provision+$resultado_bonno;

						}


						switch($horas_afec_subsidio){
							case 1:
								$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
									$acc_ddinero_inca + $horas_total + $dinero_pago_salarial; 
								break;		
							default:
								$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
									$acc_ddinero_inca  + $dinero_pago_salarial;



								break;
						}
						$dias_totales = $d_trabajados + 																								$dias_totnovremu[0]+$dias_totnovincap[0]-$dias_totnovnoremu[0]+$dias_totvacas[0]+$dias_dinerovacas;


						$salario_diario = $valordia;
						$licnoremuneradas=$dias_totnovnoremu[0]*$valordia;
						$licremuneradas=$dinerolicencia[0]-$licnoremuneradas;

						$total_licencia=$licremuneradas;

						 
      $nm_select = "SELECT a.idnovedades,const_salario FROM rh_novedades a WHERE a.periodicidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovfija = array();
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
                        $this->dsnovfija[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovfija = false;
          $this->dsnovfija_erro = $this->Db->ErrorMsg();
      } 
;

						$contar_fija=count($this->dsnovfija );

						for($fija=0;$fija<$contar_fija;$fija++)
						{
							$idnov_fija=$this->dsnovfija[$fija][0];
							$con_sal=$this->dsnovfija[$fija][1];

							switch($idnov_fija)	
							{
								case 1://SUELDO


									$this->ins_prenomina_det($id_maestro,1,($sueldo),1,$d_trabajados,0,0,0,0,$con_sal);
									break;

								case 2://AUX.TRNA

									if($pay_auxilio == 1) 
									{
										switch($tiponomi)
										{
											case 1: 
												switch($qui_auxilio)
												{
													case 1://Pago en la 2da quincena
														if($dia>15 AND $dia_fin>15)
														{
															$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin, 																$horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 												$valordiaaux);  
														}
														else
														{
															$vlrtotalaux=0;
														}

														break;

													case 2://Pago en las 2 quincenas


														
															if($sueldo_nominal <= ($tope_aux)){
																$d_auxilio = $d_trabajados;
																$vlrtotalaux=$d_auxilio*$valordiaaux;
															}else{
																$vlrtotalaux = 0;
															}


														break;
												}
												break;

											case 2: 

												$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin,
																			   $horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 
																			   $valordiaaux); 

												break;
										}

									}
									else 
									{
										$vlrtotalaux=0;
									}
									if($vlrtotalaux >0)	
									{
										$this->ins_prenomina_det($id_maestro,2,$vlrtotalaux,1,0,0,0,0,0,$con_sal);
									}
									break;

								case 3://DSCTO SLUD EMP
									
									$valorfijo_salud=$this->verificar_novedad_fija($idempleado,3,$mulsede,$finicial_new,$ffinal_new);
									
									if($tiponomi==1)
									{

										if(round($salario_diario) < round($salamin_dia)){

											if($resu_param[4]==0){	
												$new_devengado_dia_salud=($sueldo/$d_trabajados);


												if(round($new_devengado_dia_salud ) < round($salamin_dia)){
													$vlrtotsalud=(((($salamin_dia*($d_trabajados+ $dias_totvacas[0]))+ 																$acc_ddinero_inca) * $resu_param[0]) / 100);
												}else{
													$vlrtotsalud=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
																   $resu_param[0]) / 100);
												}
											}else{
												if($desc_licencinorem_pension==0){
													$vlrtotsalud=((($sueldo1)*$resu_param[0])/100);
												}else{
													$vlrtotsalud=((($sueldo1-$licnoremuneradas)*$resu_param[0])/100);
												}

											}

											if($vlrtotsalud >0){

												$this->ins_prenomina_det($id_maestro,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											}
											$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)* $resu_param[2])/100)* 												$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);

										}else{
											if($desc_licencinorem_pension==0){
												$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100)+ 															$valorfijo_salud;
											}else{
												$vlrtotsalud=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100)*$resu_param[0])/100)+ 															$valorfijo_salud;
											}


											if($vlrtotsalud >0)
											{
												$this->ins_prenomina_det($id_maestro,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											}
											$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)* $resu_param[2])/100)*$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);

										}
									}
									else
									{
										if(round($salario_diario) < round($salamin_dia))
										{


											if($sueldo_provision<=$salaminimo){

												$vlrtotsalud=((($salamin_dia*($d_trabajados+$dias_totvacas[0])+$acc_ddinero_inca)*$resu_param[0])/100); 
											}else{

												$vlrtotsalud=((($sueldo1-($dias_totnovremu[0]*$valordia))*$resu_param[0])/100);
											}


											if($vlrtotsalud >0)
											{
												$this->ins_prenomina_det($id_maestro,3,($vlrtotsalud+$valorfijo_salud),2,0,0,0,0,0,
																  $con_sal, $resu_param[0]);
												$vlrprosalud = round($vlrtotsalud);
											}
										}else{
											if($desc_licencinorem_pension==0){

												$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100) + 								   						$valorfijo_salud;
											}else{

												$vlrtotsalud=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100) * 																$resu_param[0])/100) + $valorfijo_salud;
											}




											if($vlrtotsalud >0){
												$this->ins_prenomina_det($id_maestro,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
												$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)*$resu_param[2])/100)*$resu_param[0])/100); 
												$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																						$resu_param[0]);
											}
										}	
									}
									break;

								case 4://DSCTO PENSION EMP
									
									$valorfijo_pension=$this->verificar_novedad_fija($idempleado,4,$mulsede,$finicial_new,$ffinal_new);
									if($tiponomi==1)
									{
										if(round($salario_diario) < round($salamin_dia))
										{
											if($resu_param[4]==0){


												$new_devengado_dia_pen=($sueldo/$d_trabajados);

												if(round($new_devengado_dia_pen ) < round($salamin_dia)){
													$vlrtotpension=(((($salamin_dia*($d_trabajados+$dias_totvacas[0]))+$acc_ddinero_inca) *
																	 $resu_param[1]) / 100);
												}else{
													$vlrtotpension=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
																	 $resu_param[1]) / 100);

												}
											}else{
												if($desc_licencinorem_pension==0){
													$vlrtotpension=((($sueldo1)*$resu_param[1])/100);
												}else{
													$vlrtotpension=((($sueldo1-$licnoremuneradas)*$resu_param[1])/100);
												}
											}
											if($vlrtotpension >0)
											{
												$this->ins_prenomina_det($id_maestro,4,($vlrtotpension+$valorfijo_pension), 2, 0, 0, 0, 0, 0, 												$con_sal, $resu_param[0]);

											}



											$vlrpropension=round((((($sueldo_provision)*$resu_param[2])/100) * $resu_param[1])/100); 
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);
										}else{

											if($desc_licencinorem_pension==0){
												$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + 														$valorfijo_pension;
											}else{
												$vlrtotpension=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100) * 																$resu_param[1])/100)+ $valorfijo_salud;
											}

											if($vlrtotpension >0){
												$this->ins_prenomina_det($id_maestro,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											}


											$provision_pen=$sueldo_provision+$licnoremuneradas;

											$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100);
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);
										}
									}
									else
									{

										if(round($salario_diario) < round($salamin_dia))
										{

											if($sueldo_provision<=$salaminimo){

												$vlrtotpension=((($salamin_dia*($d_trabajados+$dias_totvacas[0])+$acc_ddinero_inca)*$resu_param[1])/100);
											}else{

												$vlrtotpension=((($sueldo1)*$resu_param[1])/100);
											}
											if($vlrtotpension >0)
											{
												$this->ins_prenomina_det($id_maestro,4,($vlrtotpension+$valorfijo_pension),2,0,0,0,0,0,
																  $con_sal, $resu_param[0]);
												$vlrpropension = round($vlrtotpension);
											}
										}else{

											if($desc_licencinorem_pension==0){

												$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + 															$valorfijo_pension;
											}else{

												$vlrtotpension=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100) * 																$resu_param[1])/100) + 	$valorfijo_pension;
											}

											if($vlrtotpension >0)
											{

												$provision_pen=$sueldo_provision+$licnoremuneradas;

												$this->ins_prenomina_det($id_maestro,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);
												$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100); 
												$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																						 $resu_param[1]);

											}
										}
									}	
									
									break;

								case 5://RETEFUENTE
									if($tiponomi==1){
										if($dia_fin >15){

											$varias_pren=$this->prenominas_noliq($idempleado,$id_maestro,$var_pago,$ffinal_new);

											$sueldo_mensual=$this->mensual(($sueldo_provision-$resultado_bonno+$varias_pren[0]),$idempleado,
																	($valor_globalnosal[0]+ $vlr_salariales_per[1]),$ffinal_new);

											$valor_fondo=$this->calculo_fondo_soli($salaminimo,($sueldo_mensual[0]+$resultado_bonno),$tipo_contrato);



											$valor_rete=$this->calc_retefuente($sueldo_mensual[1], $idempleado, $tope_rentaexc,
																		$vr_UVT,$liminf_retefuente,$porc_rentatrab,$id_maestro,
																		$valor_fondo[0],0,$ffinal_new);


											$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5,$mulsede,$finicial_new,$ffinal_new);
											$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;

											if($valor_rete[0] >0){
												$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,
																  $porc_rentatrab);
											}
										}
									}else{

										$varias_pren=$this->prenominas_noliq($idempleado,$id_maestro,$var_pago,$ffinal_new);

										$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);
										$valor_rete=$this->calc_retefuente($sueldo_provision+$dinero_pago_nosalarial+$vlr_salariales_per[1] 														+$varias_pren[1]-$resultado_bonno, $idempleado, $tope_rentaexc, 
																	$vr_UVT, $liminf_retefuente, $porc_rentatrab, $id_maestro, 																					$valor_fondo[0],0,$ffinal_new);

										$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5,$mulsede,$finicial_new,$ffinal_new);

										$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;
										if($valor_rete[0] >0)
										{
											$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,$porc_rentatrab);
										}
									}
									break;

								case 6://FONDO SOLI

									if($tiponomi==1)
									{
										if($dia_fin >15)
										{
											$valor_fondo1=$this->proceso_fondo_soli($sueldo_provision,$idempleado,
																			 ($dinero_pago_nosalarial + $valor_globalnosal[0]+ 																				$vlr_salariales_per[1]),$salaminimo, $mulsede,$tipo_contrato,$finicial_new,$ffinal_new);

											if($valor_fondo1 >0){
												$this->ins_prenomina_det($id_maestro,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
											}


										}else{
											$valorfijo_new=$this->verificar_novedad_fija($idempleado,6,$mulsede,$finicial_new,$ffinal_new);

											$valor_fondo1=$valor_fondo1+$valorfijo_new;

											if($valor_fondo1 >0){
												$this->ins_prenomina_det($id_maestro,6,$valor_fondo1,2,0,0,0,0,0,$con_sal);
											}
										}
									}else{
										$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);
										$valorfijo_new=$this->verificar_novedad_fija($idempleado,6,$mulsede,$finicial_new,$ffinal_new);

										$valor_fondo1=$valor_fondo[0]+$valorfijo_new;
										if($valor_fondo1 >0)
										{
											$this->ins_prenomina_det($id_maestro,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
										}

									}	


									break;

								case 7://PRIMA DE SERVICIO
									if($fec_pci <> '0000-00-00' or $fec_pcf <> '0000-00-00'){



										 
      $nm_select = "select sum(vtotal) from 
					rh_novedadnom where empleado = $idempleado AND multicentro = $mulsede and finicio between '$fec_pci' 
					and '$fec_pcf' 
					and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                        $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



										if(!empty ($this->dsvp )){					
											$valorpm=$this->dsvp[0][0];
											$this->ins_prenomina_det($id_maestro,7,$valorpm,1,0,0,0,0,0,$con_sal);
										}
									}
									break;	
							}
						}

						if($pagar1 == 4){
							$this->calcular_prima($idempleado, $prim_1, $id_maestro, 7, $pagar1, $sueldo_provision ,$tip_sal, $resu_param[3], 
										   $fechaingreso, $tope_aux, $vlrtotalaux, $aux , $horas_total,$pay_auxilio,$salaminimo);


							 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$id_maestro and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                        $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
							$prim_rete=$this->dsr[0][0];


							$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
														$vr_UVT,$liminf_retefuente,$porc_rentatrab,$id_maestro,$valor_fondo1,1,$ffinal_new);





							if($valor_rete[0] >0)
							{
								$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
							}
						}
						if($pagar1 == 6){
							$feccesa=calcular_int_cesa($idempleado,$id_maestro,$interes_cesa_conf,$mulsede);
						}







						break;
					case 2:
						$this->calcular_prima($idempleado, $prim_1, $id_maestro, 7, $pagar1,$sueldo_provision ,$tip_sal, $resu_param[3], 
									   $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$pay_auxilio,$salaminimo);
						$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$id_maestro,2,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);

						$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$id_maestro,2,$valordia,$mulsede ,$pagar1, 													$finicial_new, $ffinal_new);

						 
      $nm_select = "select sum(vtotal) from 
			rh_novedadnom where empleado = $idempleado AND multicentro = $mulsede and finicio between '$finicial_new' and '$ffinal_new' 
			and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                        $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



						if(!empty ($this->dsvp )){					
							$valorpm=$this->dsvp[0][0];
							$this->ins_prenomina_det($id_maestro,7,$valorpm,1,0,0,0,0,0,2);
						}	


						 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$id_maestro and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                        $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
						$prim_rete=$this->dsr[0][0];



						$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
													$vr_UVT, $liminf_retefuente, $porc_rentatrab, $id_maestro, $valor_fondo1, 1, 														$ffinal_new);

						if($valor_rete[0] >0)
						{
							$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
						}


						break;

					case 3://CESANTIAS


						$dias_cesa=$this->calcular_cesantias($idempleado, $cesa_1, $id_maestro, 8, $pagar1,$sueldo_provision ,
													  $tip_sal, $resu_param[3], 
													  $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$salaminimo,
													  $pay_auxilio,$metodo_calc,$mulsede);


						break;	

					case 5:
						$feccesa=calcular_int_cesa($idempleado,$id_maestro,$interes_cesa_conf,$mulsede);

						break;	

				}
				
				

				$var_dias_totnovnoremu = !empty($dias_totnovnoremu[0]) ? $dias_totnovnoremu[0] : 0;
				$var_dias_totnovincap = !empty($dias_totnovincap[0]) ? $dias_totnovincap[0] : 0;
				$var_dias_totnovremu = !empty($dias_totnovremu[0]) ? $dias_totnovremu[0] : 0;
			

				
     $nm_select = "UPDATE `rh_prenomina_maestro` SET `total_pagado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad NOT IN (7,8,10)),`total_descontado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 2),ibc=($sueldo_provision-$resultado_bonno),sueldo1=($sueldo1), dias_laborados = $d_trabajados , auxilio_transporte=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 2), labor_suplementaria=$horas_total, fecha_final='$ffinal_new',ent_arl=$clasearp, ent_eps=$ideps, ent_pen=$idpension,ent_caja=$idcaja,inca=$acc_ddinero_inca,vacasperiodo=($dias_totvacas[0]*$valordia), provision_salud = $vlrprosalud, provision_pension = $vlrpropension,provision_fondo_soli=$valor_fondo1, provision_lic=$total_licencia,dias_vacaciones=$dias_totvacas[0],pago_prima=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 7),pago_cesantias=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 8), dias_licremunerada=$var_dias_totnovremu,dias_licnoremuneradas=$var_dias_totnovnoremu,dias_incapacidad=$var_dias_totnovincap, pago_no_salarial=(select COALESCE(sum(ns.valor),0) from rh_prenomina_detalle as ns where ns.idmaestro=$id_maestro  and ns.const_sal=2 and ns.bandera=1 and ns.id_novedad NOT IN (7,8,10)),pago_int_cesa=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 10),vacas_compensadas=($ddinero_p*$valordia),dias_cesantias=$dias_cesa, dia_sueldo_nominal=$valordia, fecha_cesantia='$feccesa',pagar_auxilio=$pay_auxilio,contratotipo=$tipo_contrato, tiporiesgo=$tip_riesgo, sueldo_actual=$sueldo_nominal, fecha_ingreso='$fechaingreso', contrato_dian=$tip_contrato_dian, tipo_minsalud=$tip_contrato_minsalud,multisede=$mulsede, pila_operador = $pila_emp, porcion_bono=$resultado_bonno, vacas_salud=$salud_vacas, vacas_pension=$pension_vacas, cargo_empleado=$cargo_emp, subcentro_empleado = subcentro_empleado where id_t=$id_maestro and empleado =$idempleado"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;	


				$this->verificar_prenomina_cero($id_maestro);


				$dias_nominal=0;
				$vlrprosalud=0;
				$vlrpropension=0;
				$var_dias_totnovnoremu=0;
				$var_dias_totnovincap=0;
				$var_dias_totnovremu=0;
				$ddinero_p=0;
				$sueldo1=0;
				$sueldo_provision=0;
				$acc_ddinero_inca=0;
				$dias_totvacas[0]=0;
				$dias_totvacas[1]=0;
				$var_dias_totnovincap=0;

				$sueldo=0;
				$dias_totnovremu[0]=0;
				$dias_totnovnoremu[0]=0;
				$acc_cant=0;
				$acc_ddinero=0;
				$horas_total=0;
				$dinero_pago_salarial=0;
				$dias_cesa=0;
				$new_devengado_dia_pen=0;
				$new_devengado_dia_salud=0;
				$valor_fondo1=0;
				$dias_incapa_liq=0;
				$acc_cant_liq=0;
				$dias_nominal_new=0;
				$dinervacpagados=0;
				$valorpm=0;	
				$pension_vacas=0;
				$salud_vacas=0;
				$resultado_bonno=0;

			}
		}else{

			$mulsede=0;
			

			$resu_param=$this->param_contrato($tipo_contrato);	



			

			switch($pagar1){
				case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):
					
					$date_ingreso = strtotime($fechaingreso);
								$dia_in=date("d", $date_ingreso);

					if(empty($fecharetiro) or $fecharetiro =='0000-00-00')
					{

						if ((strtotime($fechaingreso) >=$date) and (strtotime($fechaingreso) <=$date_fin))
							{

								
								switch($tiponomi){
									case 1://Quincenal
										if($dia_in<=15){
											$numdianom=$this->dia_nominal($dia_in,$finicial_new,$ffinal_new,$tiponomi);
											$dias_nominal = $numdianom - $dia_in + 1;  
										}else{
											$numdianom=$this->dia_nominal($dia_in,$finicial_new,$ffinal_new,$tiponomi);
											$dias_nominal = $numdianom - $dia_in + 1; 
										}
										break;

									case 2://Mensual
										$numdianom=$this->dia_nominal($dia_in,$finicial_new,$ffinal_new,$tiponomi);
										$dias_nominal = $numdianom - $dia_in + 1; 
										break;
								}
							}
						else
						{

							if($tiponomi==1){
								$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
							}else{	
								$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
							}
						}			
					}
					else
					{

						if (($fechaingreso >=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro <=$ffinal_new))
						{
							$dias_nominal = $this->dias_trabajados($fechaingreso,$fecharetiro,$tiponomi);
						}
						if (($fechaingreso >=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro >=$ffinal_new))
						{
							$dias_nominal = $this->dias_trabajados($fechaingreso,$ffinal_new,$tiponomi);
						}
						if (($fechaingreso <=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro <=$ffinal_new))
						{
							$dias_nominal = $this->dias_trabajados($finicial_new,$fecharetiro,$tiponomi);
						}
						if (($fechaingreso <=$finicial_new) and ($fechaingreso <=$ffinal_new) and  ($fecharetiro >=$finicial_new) and ($fecharetiro >$ffinal_new))
						{
							if($tiponomi==1){
								$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
							}else{	
								$dias_nominal = $this->dia_nominal(0,$finicial_new,$ffinal_new,$tiponomi);
							}
						}
					}


					break;
			}	
			switch($pagar1)	
			{
				case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):



					


					$dias_totnovremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$id_maestro,1,$valordia,$salamin_dia,0,0,$finicial_new,$ffinal_new);
					$dias_totnovincap=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,4,$id_maestro,1,$valordia,$salamin_dia,1,0,$finicial_new,$ffinal_new);

					$dias_totvacas=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,5,$id_maestro,1,$valordia,$salamin_dia,1,0,$finicial_new,$ffinal_new);


					$dias_totsueldodia = $this->novedades_x_tipo(2,0,$idempleado,$tiponomi,6,$id_maestro,1,$valordia,$salamin_dia,0,0,$finicial_new,$ffinal_new);	

					$dias_totsueldodia_multi = $this->novedades_x_tipo(2,1,$idempleado,$tiponomi,6,$id_maestro,1,$valordia,$salamin_dia,0,0,$finicial_new,$ffinal_new);	



					 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, valor_dia,id_novedadnom,novliquidada,novedad 
			FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=0
			AND finicio BETWEEN '$finicial_new' AND '$ffinal_new' and  (novedad IN (SELECT  v.idnovedades 
			FROM rh_novedades AS v
			 WHERE v.con_dian=30 OR v.con_dian=29 ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_vacaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones = false;
          $this->ds_vacaciones_erro = $this->Db->ErrorMsg();
      } 
;
					if(!empty ($this->ds_vacaciones )){

						$contarvacnew=count($this->ds_vacaciones );
						$acc_cant=0; $cant_h=0; $cant_p=0;
						for($t=0;$t<$contarvacnew;$t++){
							$cant_p=$this->ds_vacaciones[$t][0];
							$ddinero_p=$this->ds_vacaciones[$t][1];
							$dinerov_p=$this->ds_vacaciones[$t][2];
							$hijanov=$this->ds_vacaciones[$t][3];
							$vdiavaca=$this->ds_vacaciones[$t][4];
							$nov_id_new=$this->ds_vacaciones[$t][7];
							if($dinerov_p > 0 and $nov_id_new == 43)
							{
								 
      $nm_select = "SELECT COALESCE(SUM(cantidad),0), COALESCE(SUM(diasdinerovaca),0) 
						FROM rh_novedadnom WHERE 
						id_hija = $hijanov and 	 novedad=43 and vcuota=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hijas = array();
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
                        $this->ds_hijas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hijas = false;
          $this->ds_hijas_erro = $this->Db->ErrorMsg();
      } 
; 
								$cant_h = $this->ds_hijas[0][0];
								$ddinero_h = $this->ds_hijas[0][1];
							}
							else
							{
								$cant_h = 0;
								$ddinero_h =0;
								$vdiavaca=0;
								$cant_p=0;
							}

							if($nov_id_new==43){
								$acc_cant = $acc_cant + $cant_h + $cant_p - $ddinero_p ;
								$dinervacpagados=$acc_cant*$vdiavaca;
							}

							$acc_ddinero = $acc_ddinero + $ddinero_h;
						}


					}else{
						 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, valor_dia,id_novedadnom,novliquidada 
				FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=1
				AND finicio BETWEEN '$finicial_new' AND '$ffinal_new' and (novedad=43 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones_liq = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_vacaciones_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones_liq = false;
          $this->ds_vacaciones_liq_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty ($this->ds_vacaciones_liq )){
							$contarvacnew_liq=count($this->ds_vacaciones_liq );
							for($l=0;$l<$contarvacnew_liq;$l++){
								$cant_pl=$this->ds_vacaciones_liq[$l][0];
								$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
							}
							$acc_ddinero=0;
							$acc_ddinerov=0;
							$dinervacpagados=0;
							$vdiavaca=0;
						}else{
							$acc_cant=0;
							$acc_ddinero=0;
							$acc_ddinerov=0;
							$dinervacpagados=0;
							$vdiavaca=0;
							$acc_cant_liq=0;
						}
					}

					$dinerolicencia=$this->new_licencias($idempleado,0,$finicial_new,$ffinal_new);

					$dias_incapa_liq=$this->new_incapacidad_liq($idempleado,0,$finicial_new,$ffinal_new);



					if (!empty ($dias_totvacas[2])){
						$dias_f =(date("j", strtotime($dias_totvacas[2])));
						$ano_vaca_i =(date("Y", strtotime($dias_totvacas[2])));
						$mes_inicion =(date("m", strtotime($dias_totvacas[2])));

						$ult_dia_mes = cal_days_in_month(CAL_GREGORIAN, ($mes_inicion), ($ano_vaca_i));

						if($ult_dia_mes==31){

							$d_vacas = ($dias_f + $dias_totvacas[0]);
							if($d_vacas>30){
							}

							$add_days  = $dias_totvacas[0];  
							$add_months = 0;  
							$add_years = 0;   
							$fin_fechavaca = 
         $this->nm_data->CalculaData($dias_totvacas[2], 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

							$mes_fin_vaca =(date("m", strtotime($fin_fechavaca)));


						}




						if($mes_inicion=='02' and ($mes_fin_vaca > $mes_inicion)){
							if($tiponomi==1){
								if($dia_fin >15){
									$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
									$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);
								}
							}else{
								$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
								$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);
							}
						}


					}



					 
      $nm_select = "SELECT COALESCE(SUM(vtotal),0) FROM rh_novedadnom WHERE empleado=$idempleado and novliquidada=0 
			AND finicio BETWEEN '$finicial_new' AND '$ffinal_new' and novedad=28"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_inca = array();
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
                        $this->ds_inca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_inca = false;
          $this->ds_inca_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty ($this->ds_inca )){
						$acc_ddinero_inca=$this->ds_inca[0][0];

					}else{
						$acc_ddinero_inca=0;
					}








					$dias_totnovnoremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$id_maestro,1,$valordia,$salamin_dia,1,0,$finicial_new,$ffinal_new);



					$horas_total = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,1,0,$id_maestro,1,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);
					
					$dinero_pago_salarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,1,0,$id_maestro,1,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);

					$dinero_pago_nosalarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,2,0,$id_maestro,1,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);




					$novedades_fijas = $this->nov_pago_dinero(3,1,$idempleado,$tiponomi,2,0,$id_maestro,1,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);



					$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$id_maestro,2,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);

					$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$id_maestro,2,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);


					$horas_desc_empleado = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,0,4,$id_maestro,2,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);


					$valor_globalnosal = $this->novedad_nosalarial(3,0,$idempleado,$tiponomi,2,0,$id_maestro,1,$valordia,0 ,$pagar1, 													$finicial_new, $ffinal_new);


					if($dias_totsueldodia[0] != 0)
					{
						$dias_nominal = $dias_totsueldodia[0];
					}




					$tot_dias_remunerados=$dias_nominal-$dias_totnovnoremu[0]; 

					$d_trabajados=$dias_nominal-$dias_totnovremu[0]-$dias_totnovincap[0]-$dias_totvacas[0]-
						$dias_totnovnoremu[0]-$acc_cant_liq-$dinerolicencia[1]-$dias_incapa_liq;




					$vlr_salariales_per=$this->novedades_periodicas(($d_trabajados+$dias_totvacas[0]+
										$dias_totnovremu[0]+$dias_totnovincap[0]), $idempleado, $id_maestro, $tiponomi, 
										$dia_fin, $dias_totnovnoremu[0],$dias_nominal,0,$d_trabajados,$finicial_new);





					





					if($dia_fin>15 and $mes_fin=='02'){
						$dias_mes_f_new = cal_days_in_month(CAL_GREGORIAN, $mes_fin, $ano_fin);
						$dias_nov_feb=$dias_totnovremu[0]+$dias_totnovincap[0]+$dias_totvacas[0]
							-$dias_totnovnoremu[0];

						if($tiponomi==1 and ($dias_mes_f_new-15==$dias_nov_feb)){
							$d_trabajados=0;
						}
						else if($tiponomi==2 and ($dias_mes_f_new-30==$dias_nov_feb)){
							$d_trabajados=0;
						}
					}

					



					





					if($d_trabajados<0)
						$d_trabajados=0;
					$sueldo=$d_trabajados*$valordia;  




					if($dias_totvacas[1]!=0)
						$dias_dinerovacas = $dias_totvacas[1] - $dias_totvacas[0];
					else
						$dias_dinerovacas = 0;
					$sueldo1=$sueldo+(($dias_totvacas[1]+$acc_ddinero)*$valordia)+$dinervacpagados+$acc_ddinero_inca + $dinerolicencia[0] + $horas_total+$dinero_pago_salarial+$vlr_salariales_per[0]; 







					$sueldo_provision =$sueldo+($dias_totvacas[0]+$dias_totvacas[1]+$acc_ddinero)*$dias_totvacas[4]+$acc_ddinero_inca + 			$horas_total+$dinero_pago_salarial+$dias_totnovremu[3]+$vlr_salariales_per[0];



					if($dia_fin >15){
						$resultado_bonno=$this->resultado_bono($sueldo_provision,$idempleado,( 
							$valor_globalnosal[0]+ $vlr_salariales_per[1]),$vlr_salariales_per[1],$valor_globalnosal[1],
														$valor_globalnosal[0],$dinero_pago_nosalarial,0,$ffinal_new);

						$sueldo1=$sueldo1+$resultado_bonno;
						$sueldo_provision=$sueldo_provision+$resultado_bonno;
					}


					switch($horas_afec_subsidio){
						case 1:
							$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
								$acc_ddinero_inca + $horas_total + $dinero_pago_salarial; 
							break;		
						default:
							$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
								$acc_ddinero_inca  + $dinero_pago_salarial;



							break;
					}
					$dias_totales = $d_trabajados + 																								$dias_totnovremu[0]+$dias_totnovincap[0]-$dias_totnovnoremu[0]+$dias_totvacas[0]+$dias_dinerovacas;


					$salario_diario = $valordia;
					$licnoremuneradas=$dias_totnovnoremu[0]*$valordia;
					$licremuneradas=$dinerolicencia[0]-$licnoremuneradas;

					$total_licencia=$licremuneradas;

					 
      $nm_select = "SELECT a.idnovedades,const_salario FROM rh_novedades a WHERE a.periodicidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovfija = array();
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
                        $this->dsnovfija[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovfija = false;
          $this->dsnovfija_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_fija=count($this->dsnovfija );

					for($fija=0;$fija<$contar_fija;$fija++)
					{
						$idnov_fija=$this->dsnovfija[$fija][0];
						$con_sal=$this->dsnovfija[$fija][1];

						switch($idnov_fija)	
						{
							case 1://SUELDO


								$this->ins_prenomina_det($id_maestro,1,($sueldo),1,$d_trabajados,0,0,0,0,$con_sal);
								break;

							case 2://AUX.TRNA

								if($pay_auxilio == 1) 
								{
									switch($tiponomi)
									{
										case 1: 
											switch($qui_auxilio)
											{
												case 1://Pago en la 2da quincena
													if($dia>15 AND $dia_fin>15)
													{
														$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin, 																$horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 												$valordiaaux);  
													}
													else
													{
														$vlrtotalaux=0;
													}

													break;

												case 2://Pago en las 2 quincenas


													
														if($sueldo_nominal <= ($tope_aux)){
															$d_auxilio = $d_trabajados;
															$vlrtotalaux=$d_auxilio*$valordiaaux;
														}else{
															$vlrtotalaux = 0;
														}


													break;
											}
											break;

										case 2: 

											$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin,
																		   $horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 
																		   $valordiaaux); 

											break;
									}

								}
								else 
								{
									$vlrtotalaux=0;
								}
								if($vlrtotalaux >0)	
								{
									$this->ins_prenomina_det($id_maestro,2,$vlrtotalaux,1,0,0,0,0,0,$con_sal);
								}
								break;

							case 3://DSCTO SLUD EMP



								$valorfijo_salud=$this->verificar_novedad_fija($idempleado,3,0,$finicial_new,$ffinal_new);


								if($tiponomi==1)
								{
									$bandera_salud_sm=0;
									if(round($salario_diario) < round($salamin_dia))
									{

										if($resu_param[4]==0){	
											$new_devengado_dia_salud=($sueldo/$d_trabajados);
											$bandera_salud_sm=1;

											if(round($new_devengado_dia_salud ) < round($salamin_dia)){
												$vlrtotsalud=(((($salamin_dia*($d_trabajados+$dias_totvacas[0]))+$acc_ddinero_inca) *
															   $resu_param[0]) / 100);

											}else{

												$vlrtotsalud=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
															   $resu_param[0]) / 100);

											}
										}else{

											$vlrtotsalud=((($sueldo1)*$resu_param[0])/100);
										}

										if($vlrtotsalud >0)
										{

											$this->ins_prenomina_det($id_maestro,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
										}

										if($bandera_salud_sm==0){
											$vlrprosalud=round((((($sueldo_provision)* $resu_param[2])/100)*$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);
										}else{
											$vlrprosalud=round($vlrtotsalud);
											$bandera_salud_sm=0;
										}


									}else{

										$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100)+ 											$valorfijo_salud;
										if($vlrtotsalud >0)
										{
											$this->ins_prenomina_det($id_maestro,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
										}
										$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)* $resu_param[2])/100)*$resu_param[0])/100);
										$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																				$resu_param[0]);
									}
								}
								else
								{
									if(round($salario_diario) < round($salamin_dia))
									{


										if($sueldo_provision<=$salaminimo){
											$vlrtotsalud=((($salamin_dia*($d_trabajados+$dias_totvacas[0]))*$resu_param[0])/100); 
										}else{
											$vlrtotsalud=((($sueldo1-($dias_totnovremu[0]*$valordia))*$resu_param[0])/100);
										}


										if($vlrtotsalud >0)
										{
											$this->ins_prenomina_det($id_maestro,3,($vlrtotsalud+$valorfijo_salud),2,0,0,0,0,0,
															  $con_sal, $resu_param[0]);
											$vlrprosalud = round($vlrtotsalud);
										}
									}
									else{
										$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100) + 								   						$valorfijo_salud;
										if($vlrtotsalud >0)
										{
											$this->ins_prenomina_det($id_maestro,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)*$resu_param[2])/100)*$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);
										}
									}	
								}
								break;

							case 4://DSCTO PENSION EMP


								$valorfijo_pension=$this->verificar_novedad_fija($idempleado,4,0,$finicial_new,$ffinal_new);
								if($tiponomi==1)
								{
									$bandera_pension_sm=0;
									if(round($salario_diario) < round($salamin_dia))
									{
										if($resu_param[4]==0){

											$bandera_pension_sm=1;
											$new_devengado_dia_pen=($sueldo/$d_trabajados);

											if(round($new_devengado_dia_pen ) < round($salamin_dia)){
												$vlrtotpension=(((($salamin_dia*($d_trabajados+$dias_totvacas[0]))+$acc_ddinero_inca) *
																 $resu_param[1]) / 100);
											}else{
												$vlrtotpension=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
																 $resu_param[1]) / 100);

											}
										}else{

											$vlrtotpension=((($sueldo1)*$resu_param[1])/100);

										}

										if($vlrtotpension >0)
										{
											$this->ins_prenomina_det($id_maestro,4,($vlrtotpension+$valorfijo_pension),2,0,0,0,0,0,$con_sal,
															  $resu_param[0]);

										}

										if($bandera_pension_sm==0){
											$vlrpropension=round((((($sueldo_provision)*$resu_param[2])/100) * $resu_param[1])/100); 
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);

										}else{
											$vlrpropension=round($vlrtotpension);
											$bandera_pension_sm=0;
										}
									}
									else
									{

										$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + 														$valorfijo_pension;



										if($vlrtotpension >0)
										{
											$this->ins_prenomina_det($id_maestro,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);

										}



										$provision_pen=$sueldo_provision+$licnoremuneradas;

										$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100); 
										$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																				 $resu_param[1]);

									}
								}
								else
								{

									if(round($salario_diario) < round($salamin_dia))
									{

										if($sueldo_provision<=$salaminimo){

											$vlrtotpension=((($salamin_dia*($d_trabajados+$dias_totvacas[0]))*$resu_param[1])/100);
										}else{


											$vlrtotpension=((($sueldo1)*$resu_param[1])/100);
										}


										if($vlrtotpension >0)
										{
											$this->ins_prenomina_det($id_maestro,4,($vlrtotpension+$valorfijo_pension),2,0,0,0,0,0,
															  $con_sal, $resu_param[0]);
											$vlrpropension = round($vlrtotpension);
										}
									}else{

										if($desc_licencinorem_pension==0){

											$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + $valorfijo_pension;
										}else{

											$vlrtotpension=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100)*$resu_param[1])/100) 
												+ $valorfijo_pension;
										}
										if($vlrtotpension >0){
											if($desc_licencinorem_pension==0){
												$provision_pen=$sueldo_provision+$licnoremuneradas;
											}else{
												$provision_pen=$sueldo_provision;
											}
											$this->ins_prenomina_det($id_maestro,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100); 
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);


										}
									}
								}	
								break;

							case 5://RETEFUENTE

								if($tiponomi==1)
								{
									if($dia_fin >15){

										$varias_pren=$this->prenominas_noliq($idempleado,$id_maestro,$var_pago,$ffinal_new);

										$sueldo_mensual=$this->mensual(($sueldo_provision-$resultado_bonno+$varias_pren[0]),$idempleado,
																($valor_globalnosal[0]+ $vlr_salariales_per[1]),$ffinal_new);
										$valor_fondo=$this->calculo_fondo_soli($salaminimo,($sueldo_mensual[0]+$resultado_bonno),$tipo_contrato);
										$valor_rete=$this->calc_retefuente($sueldo_mensual[1],$idempleado,$tope_rentaexc,
																	$vr_UVT,$liminf_retefuente,$porc_rentatrab,$id_maestro,
																	$valor_fondo[0],0,$ffinal_new);
										$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5,0,$finicial_new,$ffinal_new);

										$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;

										if($valor_rete[0] >0){
											$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,
															  $porc_rentatrab);
										}
									}
								}else{
									$varias_pren=$this->prenominas_noliq($idempleado,$id_maestro,$var_pago,$ffinal_new);

									$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);

									$valor_rete=$this->calc_retefuente($sueldo_provision+$dinero_pago_nosalarial+$vlr_salariales_per[1]+$varias_pren[1]-$resultado_bonno,$idempleado,$tope_rentaexc,
																$vr_UVT,$liminf_retefuente,$porc_rentatrab,$id_maestro,$valor_fondo[0],0,$ffinal_new);
									$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5,0,$finicial_new,$ffinal_new);

									$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;
									if($valor_rete[0] >0)
									{
										$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,$porc_rentatrab);
									}
								}
								break;

							case 6://FONDO SOLI

								if($tiponomi==1){
									if($dia_fin >15){
										$valor_fondo1=$this->proceso_fondo_soli($sueldo_provision,$idempleado,
																		 ($dinero_pago_nosalarial + $valor_globalnosal[0]+ 																				$vlr_salariales_per[1]),$salaminimo, $mulsede,$tipo_contrato,$finicial_new,$ffinal_new);

										if($valor_fondo1 >0){
											$this->ins_prenomina_det($id_maestro,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
										}
									}else{
										$valorfijo_new=$this->verificar_novedad_fija($idempleado,6,0,$finicial_new,$ffinal_new);

										$valor_fondo1=$valor_fondo1+$valorfijo_new;

										if($valor_fondo1 >0){
											$this->ins_prenomina_det($id_maestro,6,$valor_fondo1,2,0,0,0,0,0,$con_sal);
										}
									}
								}else{
									$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);
									$valorfijo_new=$this->verificar_novedad_fija($idempleado,6,0,$finicial_new,$ffinal_new);

									$valor_fondo1=$valor_fondo[0]+$valorfijo_new;
									if($valor_fondo1 >0)
									{
										$this->ins_prenomina_det($id_maestro,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
									}

								}	


								break;

							case 7://PRIMA DE SERVICIO

								if( $fec_pci <> '0000-00-00' or $fec_pcf <> '0000-00-00'){

									 
      $nm_select = "select sum(vtotal) from 
					rh_novedadnom where empleado = $idempleado and finicio between '$fec_pci' and '$fec_pcf' 
					and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                        $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



									if(!empty ($this->dsvp )){					
										$valorpm=$this->dsvp[0][0];
										$this->ins_prenomina_det($id_maestro,7,$valorpm,1,0,0,0,0,0,$con_sal);
									}
								}
								break;	
						}
					}

					

					if($pagar1 == 4){
						$this->calcular_prima($idempleado, $prim_1, $id_maestro, 7, $pagar1, $sueldo_provision ,$tip_sal, $resu_param[3], 
									   $fechaingreso, $tope_aux, $vlrtotalaux, $aux , $horas_total,$pay_auxilio,$salaminimo);


						 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$id_maestro and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                        $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
						$prim_rete=$this->dsr[0][0];


						$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
													$vr_UVT,$liminf_retefuente,$porc_rentatrab,$id_maestro,$valor_fondo1,1,$ffinal_new);

						if($valor_rete[0] >0){
							$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
						}
					}
					if($pagar1 == 6){
						$feccesa=calcular_int_cesa($idempleado,$id_maestro,$interes_cesa_conf,$mulsede);
					}







					break;
				case 2:
					$this->calcular_prima($idempleado, $prim_1, $id_maestro, 7, $pagar1,$sueldo_provision ,$tip_sal, $resu_param[3], 
								   $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$pay_auxilio,$salaminimo);
					$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$id_maestro,2,$valordia);

					$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$id_maestro,2,$valordia);

					 
      $nm_select = "select sum(vtotal) from 
			rh_novedadnom where empleado = $idempleado and finicio between '$finicial_new' and '$ffinal_new' 
			and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                        $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



					if(!empty ($this->dsvp )){					
						$valorpm=$this->dsvp[0][0];
						$this->ins_prenomina_det($id_maestro,7,$valorpm,1,0,0,0,0,0,2);
					}	


					 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$id_maestro and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                        $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
					$prim_rete=$this->dsr[0][0];



					$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
												$vr_UVT,$liminf_retefuente,$porc_rentatrab,$id_maestro,$valor_fondo1,1,$ffinal_new);

					if($valor_rete[0] >0)
					{
						$this->ins_prenomina_det($id_maestro,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
					}


					break;

				case 3://CESANTIAS


					$dias_cesa=$this->calcular_cesantias($idempleado, $cesa_1, $id_maestro, 8, $pagar1,$sueldo_provision ,
												  $tip_sal, $resu_param[3], 
												  $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$salaminimo,
												  $pay_auxilio,$metodo_calc,$sede_emp);


					break;	

				case 5:
					$feccesa=calcular_int_cesa($idempleado,$id_maestro,$interes_cesa_conf,$mulsede);

					break;	

			}

			$var_dias_totnovnoremu = !empty($dias_totnovnoremu[0]) ? $dias_totnovnoremu[0] : 0;
			$var_dias_totnovincap = !empty($dias_totnovincap[0]) ? $dias_totnovincap[0] : 0;
			$var_dias_totnovremu = !empty($dias_totnovremu[0]) ? $dias_totnovremu[0] : 0;



			
     $nm_select = "UPDATE `rh_prenomina_maestro` SET `total_pagado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad NOT IN (7,8,10)),`total_descontado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 2),ibc=($sueldo_provision-$resultado_bonno),sueldo1=($sueldo1), dias_laborados = $d_trabajados , auxilio_transporte=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 2), labor_suplementaria=$horas_total, fecha_final='$ffinal_new',ent_arl=$clasearp, ent_eps=$ideps, ent_pen=$idpension,ent_caja=$idcaja,inca=$acc_ddinero_inca,vacasperiodo=($dias_totvacas[0]*$valordia), provision_salud = $vlrprosalud, provision_pension = $vlrpropension,provision_fondo_soli=$valor_fondo1, provision_lic=$total_licencia,dias_vacaciones=$dias_totvacas[0],pago_prima=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 7),pago_cesantias=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 8), dias_licremunerada=$var_dias_totnovremu,dias_licnoremuneradas=$var_dias_totnovnoremu,dias_incapacidad=$var_dias_totnovincap, pago_no_salarial=(select COALESCE(sum(ns.valor),0) from rh_prenomina_detalle as ns where ns.idmaestro=$id_maestro  and ns.const_sal=2 and ns.bandera=1 and ns.id_novedad NOT IN (7,8,10)),pago_int_cesa=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_maestro and bandera = 1 and id_novedad = 10),vacas_compensadas=($ddinero_p*$valordia),dias_cesantias=$dias_cesa, dia_sueldo_nominal=$valordia, fecha_cesantia='$feccesa',pagar_auxilio=$pay_auxilio,contratotipo=$tipo_contrato, tiporiesgo=$tip_riesgo, sueldo_actual=$sueldo_nominal, fecha_ingreso='$fechaingreso', contrato_dian=$tip_contrato_dian, tipo_minsalud=$tip_contrato_minsalud, multisede=$sede_emp, pila_operador = $pila_emp , porcion_bono=$resultado_bonno, vacas_salud=$salud_vacas, vacas_pension=$pension_vacas, cargo_empleado=$cargo_emp, subcentro_empleado = subcentro_empleado where id_t=$id_maestro and empleado =$idempleado"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;	
			$this->verificar_prenomina_cero($id_maestro);

			$dias_nominal=0;
			$vlrprosalud=0;
			$vlrpropension=0;
			$var_dias_totnovnoremu=0;
			$var_dias_totnovincap=0;
			$var_dias_totnovremu=0;
			$ddinero_p=0;
			$sueldo1=0;
			$sueldo_provision=0;
			$acc_ddinero_inca=0;
			$dias_totvacas[0]=0;
			$dias_totvacas[1]=0;
			$var_dias_totnovincap=0;

			$sueldo=0;
			$dias_totnovremu[0]=0;
			$dias_totnovnoremu[0]=0;
			$acc_cant=0;
			$acc_ddinero=0;
			$valordia=0;
			$horas_total=0;
			$dinero_pago_salarial=0;
			$dias_cesa=0;
			$new_devengado_dia_pen=0;
			$new_devengado_dia_salud=0;
			$valor_fondo1=0;
			$dias_incapa_liq=0;
			$acc_cant_liq=0;
			$dias_nominal_new=0;
			$dinervacpagados=0;	
			$valorpm=0;	
			$pension_vacas=0;
			$salud_vacas=0;
			$todo_dev=0;
			$resultado_bonno=0;
		}
	}
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}
	
	 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('prenomina_columnas_sabana') . "/", $this->nm_location, $var_pago=pre_master1,"_self", 440, 630, "ret_self");
 };
	
}
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off'; 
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
function calc_deducciones($id_empleado, $sueldo1, $fecha_ini, $UVT)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT valor_mensual, tope FROM rh_deducciones WHERE empleado = $id_empleado AND YEAR(deduccion_year) = YEAR('$fecha_ini')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_deduccion = array();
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
                        $ds_deduccion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_deduccion = false;
          $ds_deduccion_erro = $this->Db->ErrorMsg();
      } 
;



$cont = count($ds_deduccion );

if(!empty ($ds_deduccion )){
	for($t=0;$t<$cont;$t++){
		$valor_mes = $ds_deduccion[$t][0];
		$tope  = $ds_deduccion[$t][1];

		if($tope==6){
			$valor_mes=$sueldo1;
		}
		$valor_UVT = $valor_mes/$UVT;

		 
      $nm_select = "SELECT a.uvt, a.porc_ingreso_tope FROM rh_materia_trib a WHERE a.id = $tope"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_topes = array();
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
                        $ds_topes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_topes = false;
          $ds_topes_erro = $this->Db->ErrorMsg();
      } 
;
		$tope_UVT = $ds_topes[0][0];
		$tope_por = $ds_topes[0][1];
		$tope_salario = ($sueldo1*$tope_por)/100;
		
		
		if($tope_UVT != 0){
			if($valor_UVT > $tope_UVT)
				$deduccion_UVT = $tope_UVT;
			else
				$deduccion_UVT = $valor_UVT;
		}else{
			$deduccion_UVT = $valor_UVT;
		}

		if($tope_salario != 0){
			if($valor_mes > $tope_salario)
				$deduccion_p_UVT = $tope_salario/$UVT;
			else
				$deduccion_p_UVT = $valor_mes/$UVT;
		}else{
			$deduccion_p_UVT = $valor_mes/$UVT;
		}

		if($deduccion_UVT <= $deduccion_p_UVT)
			$max_deduccion[$t] = $deduccion_UVT*$UVT;
		else
			$max_deduccion[$t] = $deduccion_p_UVT*$UVT;

	}

	$sum_deducciones = array_sum($max_deduccion);
}else{
	$sum_deducciones=0;
}

return $sum_deducciones;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calc_int_cesa($idt_empleado, $id_maestro, $porcent, $empl_sede)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$valorfijo_intcesa=0;
if($prenominas_ante  != null){

	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT COALESCE(sum(c.pago_cesantias) as sc_alias_0, 0) as sc_alias_1, COALESCE(sum(c.dias_cesantias) as sc_alias_2, 0) as sc_alias_3, str_replace (convert(char(10),fecha_final,102), '.', '-') + ' ' + convert(char(8),fecha_final,20) FROM  	rh_prenomina_maestro as c WHERE 	c.empleado=$idt_empleado and  	c.idpago IN ($prenominas_ante )"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT COALESCE(sum(c.pago_cesantias) as sc_alias_0, 0) as sc_alias_1, COALESCE(sum(c.dias_cesantias) as sc_alias_2, 0) as sc_alias_3, convert(char(23),fecha_final,121) FROM  	rh_prenomina_maestro as c WHERE 	c.empleado=$idt_empleado and  	c.idpago IN ($prenominas_ante )"; 
      }
      else
      { 
          $nm_select = "SELECT COALESCE(sum(c.pago_cesantias),0),COALESCE(sum(c.dias_cesantias),0),fecha_final
FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado
and 
	c.idpago IN ($prenominas_ante )
	"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsp = array();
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
                        $dsp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsp = false;
          $dsp_erro = $this->Db->ErrorMsg();
      } 
;

	$valorfijo_intcesa=$this->verificar_novedad_fija($idt_empleado,10,$empl_sede);	
	$intcesa  = round(($dsp[0][0]*($porcent/100)*$dsp[0][1])/ 360);

	$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,porcentaje)
			values(1,$id_maestro,10,($intcesa+$valorfijo_intcesa),2,$porcent)";
	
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

	return ($dsp[0][2]);

}else{
	 
      $nm_select = "SELECT COALESCE(sum(c.pago_cesantias),0),COALESCE(sum(c.dias_cesantias),0),fecha_final
FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado AND YEAR(c.fecha_final)='$ffinal' AND c.pago_cesantias > 0
and 
	c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE' and pagar < 7 order by id_pago DESC)
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsp = false;
          $dsp_erro = $this->Db->ErrorMsg();
      } 
;
	
	$valorfijo_intcesa=$this->verificar_novedad_fija($idt_empleado,10,$empl_sede);	
	$intcesa  = round(($dsp[0][0]*($porcent/100)*$dsp[0][1])/ 360);



	$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,porcentaje)
			values(1,$id_maestro,10,($intcesa+$valorfijo_intcesa),2,$porcent)";
	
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

	return ($ffinal );
}
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calc_materia_trib($dsliq, $ent_renta, $UVT, $tope_uvt_renta, $salario_ing)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro']='off';
 
      $nm_select = "select porc_ingreso_tope from rh_materia_trib where fijo=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_trib = array();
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
                        $ds_trib[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_trib = false;
          $ds_trib_erro = $this->Db->ErrorMsg();
      } 
;
$tope_ingreso_mes=$ds_trib[0][0];

$valor_tope_excenta=$UVT*$tope_uvt_renta;

$tope_parametros_fijo=($salario_ing*$tope_ingreso_mes)/100;
	 
      $nm_select = "SELECT
					  t.`tope_rentaexcenta`,
					  (select uvt from rh_materia_trib where id=t.tope_rentaexcenta) uvt_nov ,
					  (select COALESCE(SUM(VALOR),0) from rh_prenomina_detalle where bandera=2 and 
					  Upper(idmaestro) in ($dsliq)  and id_novedad=t.idnovedades) vlr,
					  (select fijo from rh_materia_trib where id=t.tope_rentaexcenta) uvt_fija 
					  FROM
					  (select idnovedades,`tope_rentaexcenta` from rh_novedades where renta_excenta=$ent_renta 
					  and tipo_descuento=3 ) t
					  having vlr >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nov = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nov = false;
          $ds_nov_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty ($ds_nov )){
			$contar_r=count($ds_nov );
			for($r=0;$r<$contar_r;$r++){
				$vlr_tope_uvt_novedad=$ds_nov[$r][1]*$UVT;
				$vr_nov=$ds_nov[$r][2];
				
				 
				$parametro_fijo=$ds_nov[$r][3]; 
				$tope_param=$ds_nov[$r][0];
				if($tope_param!=0){
					if($parametro_fijo==0 ){
						if($vr_nov > $vlr_tope_uvt_novedad)
							$vr_nov=$vlr_tope_uvt_novedad;
					}else{
						$vlr_param_fijo=$vlr_param_fijo+$vr_nov;
						if($vlr_param_fijo > $tope_parametros_fijo)
							$vr_nov= $tope_parametros_fijo;
					}
				}
				$vrl_total_novexc=$vrl_total_novexc+$vr_nov;
				
				
					
			}
			
		
	if($tope_param!=0){	
		if($vrl_total_novexc >$valor_tope_excenta)
			$TotalRentaExt=$valor_tope_excenta;
		else	
			$TotalRentaExt=$vrl_total_novexc;
		}
	else{
			$TotalRentaExt=$vrl_total_novexc;
		}
}
else{
		$TotalRentaExt=0;
	}

return $TotalRentaExt;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calc_retefuente($sueldo_ent, $empleado, $tope_excenta, $UVT, $limiteInf_UVT, $porcrentatrab, $iden_master, $fdo_soli, $no_salario, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$date_f = strtotime($ffin);
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);



$salario_UVT = $sueldo_ent/$UVT;


$valor_tope_excenta=$tope_excenta*$UVT;

$TotalRentaExt=0;
$TotalDedEmpleado=0;
$TotalNoconsRenta=0;



if($salario_UVT < $limiteInf_UVT){

	$retefinalsalario=0;
	$BaseGravable=0;

}else{


	 
      $nm_select = "select id_t from rh_prenomina_maestro where empleado = $empleado and  idpago  IN (select id_pago from         rh_pagos Where liquidado='TRUE' and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f ) "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_liq = false;
          $ds_liq_erro = $this->Db->ErrorMsg();
      } 
; 

	if(!empty ($ds_liq )){

		$contarlos=count($ds_liq );

		for($l=0;$l<$contarlos;$l++){

			$vectorliq[$l]=$ds_liq[$l][0];

		}


		array_push($vectorliq, $iden_master);


		$id_ent = implode(",", $vectorliq);


		if($no_salario==0){

			$TotalRentaExt=$this->calc_materia_trib("$id_ent",1,$UVT,$tope_excenta,$sueldo_ent);




			$TotalDedEmpleado=$this->calc_deducciones($empleado,$sueldo_ent,$ffin,$UVT);




			$TotalNoconsRenta=$this->calc_materia_trib("$id_ent",3,$UVT,0,$sueldo_ent)+$fdo_soli;

		}
	}else{
		if($no_salario==0){

			$TotalRentaExt=$this->calc_materia_trib("$iden_master",1,$UVT,$tope_excenta,$sueldo_ent);




			$TotalDedEmpleado=$this->calc_deducciones($empleado,$sueldo_ent,$ffin,$UVT);




			$TotalNoconsRenta=$this->calc_materia_trib("$iden_master",3,$UVT,0,$sueldo_ent)+$fdo_soli;

		}

	}




	$Base=$sueldo_ent-$TotalNoconsRenta-$TotalRentaExt-$TotalDedEmpleado;


	$RentaEx = ($Base * $porcrentatrab)/100;

	if(($RentaEx-$valor_tope_excenta) > 0 ){
		$RentaEx = $valor_tope_excenta;
	}

	$BaseGravable = $Base - $RentaEx;

	$BaseGravableUVT = ($BaseGravable/$UVT);

	



	


	 
      $nm_select = "select * from rh_art383 where rangoini <= $BaseGravableUVT and rangofin >=$BaseGravableUVT"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds21 = array();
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
                        $ds21[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds21 = false;
          $ds21_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($ds21 )){
		$tarifa=$ds21[0][3]; 
		$fact_base =$ds21[0][1]; 
		$fact_tarifa =$ds21[0][4]; 
	}else{
		$tarifa=0;
		$fact_base=0;
		$fact_tarifa=0;
	}

	$reteart=((($BaseGravableUVT-$fact_base)*$tarifa+$fact_tarifa)*$UVT);




	

	$retefinalsalario=ceil($reteart/1000)*1000;



}

return array ($retefinalsalario,$BaseGravable);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calcular_cesantias($idt_empleado, $prim, $idmaestro, $idnov, $pagar_1, $suel1, $tiposalario, $contrato, $fingreso, $tope_aux, $pago_auxilio, $sub_transp, $labor_sup, $smlv_vig, $pay_auxt, $met_cal, $sede_emp)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  


$dias_acum_vac=0;
$dias_acum_inca=0;
$vlr_aux_prima=0;
$vlr_salario_mes=0;
$dias_acum_mes=0;
$horas_suplementarias=0;
$subsidio_transporte=0;
$dias_acum_licno=0;
$vlrmult=$prim/100;
$m=0;
$valor_incapacidad=0;
$base_con_aux=0;
$fin_cesa=0;


$p_mes1=0;
$p_mes=0;
$promedio_sin_aux=0;
$p_dias=0;
$p_dias1=0;
$p_mes1p=0;
$p_diasp=0;
$p_mes_sup=0;
$promedio_sal=0;
$promedio_labor=0;
$p_horas=0;
$p_diashoras=0;
$p_varia_final=0;
$p_varia_tres=0;
$bandera_var=0;
$p_varia_horas=0;
$p_varia_mesfinal=0;
$p_varia_tres_sal=0;
$p_varia_tres_horas=0;
$num_mult=0;
$p_dias_new=0;
$p_mes_sup1=0;
$valorfijo_cesa=0;

 
      $nm_select = "select prima_minimo from empleados where id_t=$idt_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnew = array();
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
                        $dsnew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnew = false;
          $dsnew_erro = $this->Db->ErrorMsg();
      } 
;
$psm=$dsnew[0][0];

if($prenominas_ante   != ''){
	$cadena= " or idpago IN ($prenominas_ante )";
}else{
	$cadena=' ';
}

switch($pagar_1){
	case 3: 

		$date1 = strtotime($finicial );
		$date_fin1 = strtotime($ffinal );	
		if ((strtotime($fingreso) >=$date1) and (strtotime($fingreso) <=$date_fin1)){
			$fini_operacion=$fingreso;
			$ffin_operacion=$ffinal ;

		}else{
			$fini_operacion=$finicial ;
			$ffin_operacion=$ffinal ;

		}

		break;


}

if($pagar_1 > 1 and $contrato!=1){


	 
      $nm_select = "SELECT id_t, pago_cesantias
				FROM 
					rh_prenomina_maestro as c
				WHERE
					c.empleado=$idt_empleado
					and c.ibc = 0 AND c.pago_cesantias >0 AND 
					(c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  
					and `ffinal`>='$fini_operacion' 
					and `ffinal`<='$ffin_operacion'))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscesn = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dscesn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dscesn = false;
          $dscesn_erro = $this->Db->ErrorMsg();
      } 
;

	if(empty($dscesn )){

		 
      $nm_select = "SELECT 
	COALESCE(GROUP_CONCAT(DISTINCT pre_reemplazada),0)
	FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado AND pre_reemplazada >1

AND
	c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and 						`ffinal`<='$ffin_operacion')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsr = false;
          $dsr_erro = $this->Db->ErrorMsg();
      } 
;
		if($dsr[0][0] != 0){

			$cadena_remplazo=$dsr[0][0];

			$remp= "AND c.id_t NOT IN ($cadena_remplazo)";	
		}else{
			$remp=' ';
		}





		 
      $nm_select = "SELECT (sum(c.ibc)-sum(c.labor_suplementaria)-sum(inca) + (sum(dias_incapacidad*dia_sueldo_nominal))),
sum(c.auxilio_transporte),
sum(c.labor_suplementaria),
SUM(c.dias_laborados)/30, 
(sum(c.sueldo1)/(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad-c.dias_licnoremuneradas))),((sum(c.sueldo1)+sum(c.auxilio_transporte))/(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad-c.dias_licnoremuneradas)/30)),
(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad+c.dias_licnoremuneradas)) as d1,
c.id_t,
COALESCE(SUM(pago_prima),0),
fecha_final,
(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad)) as d4,
COALESCE(sum(c.dias_licnoremuneradas),0) as vlr_licno,
((COALESCE(sum(c.ibc),0) - COALESCE(sum(c.labor_suplementaria),0) )  / 
(COALESCE(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+
c.dias_incapacidad+c.dias_licnoremuneradas),0)))
as dia_lab,
COALESCE(sum(c.vacas_compensadas),0) as vlr_vacas_comp
FROM 
rh_prenomina_maestro as c
WHERE
c.empleado=$idt_empleado
$remp
and c.ibc > 0 and 
(c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and `ffinal`<='$ffin_operacion') $cadena )
group by YEAR(c.fecha_final),MONTH(c.fecha_final)  order by c.id_t DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_summes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_summes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_summes = false;
          $ds_summes_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds_summes )){


			$p=count($ds_summes );

			for($d=0;$d<$p;$d++){
				$p_dias1=$p_dias1+$ds_summes[$d][6];
				$p_dias_new=$p_dias_new+$ds_summes[$d][10];
			}

			if($tiposalario==1){

				$p_varia_mesfinal=round((($ds_summes[0][0])/
										 $ds_summes[0][10])*30);



				$p_dias=$ds_summes[0][6];
				$p_varia_final=$p_varia_mesfinal+$p_varia_horas;



				

				$contar_periodo=count($ds_summes );

				if($contar_periodo < 3)
					$c_per=$contar_periodo;
				else
					$c_per=3;

				for($v=0;$v<$c_per;$v++){
					$p_varia_tres_sal=round((($ds_summes[$v][0])/
											 $ds_summes[$v][10])*30);



					$p_varia_tres=$p_varia_tres_sal+$p_varia_tres_horas;


					if($p_varia_final != $p_varia_tres){
						$bandera_var=1;
					}
				}
				if($bandera_var==1 or $met_cal==1){


					$p_dias=0;
					$p_dias_new=0;
					for($t=0;$t<$p;$t++){
						$p_mes1=$p_mes1+($ds_summes[$t][0]);
						$p_mes_sup=$p_mes_sup+$ds_summes[$t][2];
						$p_dias=$p_dias+$ds_summes[$t][6];
						$p_dias_new=$p_dias_new+$ds_summes[$t][10];

					}

					$promedio_sal=round(($p_mes1/$p_dias_new)*30);
					$promedio_labor=round(($p_mes_sup/$p_dias_new)*30);

					$promedio_sin_aux=$promedio_sal+$promedio_labor;
					

				}else{
					$promedio_sal=round($p_varia_mesfinal);
					for($t=0;$t<$p;$t++){
						$p_mes_sup1=$p_mes_sup1+$ds_summes[$t][2];
					}
					$promedio_labor=round(($p_mes_sup1/$p_dias_new)*30);

					$promedio_sin_aux=$promedio_sal+$promedio_labor;


				}


			}else{ 
				$p_dias=0;
				$p_dias_new=0;

				for($t=0;$t<$p;$t++){
					$p_mes1=$p_mes1+($ds_summes[$t][0]-($ds_summes[$t][11]*$ds_summes[$t][12]));
					$p_mes_sup=$p_mes_sup+$ds_summes[$t][2];
					$p_dias=$p_dias+$ds_summes[$t][6];
					$p_dias_new=$p_dias_new+$ds_summes[$t][10];
				}


				$promedio_sal=round(($p_mes1/$p_dias_new)*30);
				$promedio_labor=round(($p_mes_sup/$p_dias_new)*30);


				$promedio_sin_aux=$promedio_sal+$promedio_labor;



			}


			if($psm==1){
				$promedio_sin_aux=$smlv_vig;
			}

			if($pay_auxt==0){
				$sub_transp=0;
			}

			if($promedio_sin_aux <= $tope_aux){
				$base_con_aux=round($promedio_sin_aux+$sub_transp);

			}else{
				$base_con_aux=round($promedio_sin_aux);
			}

			$cesa  = round(($base_con_aux * $p_dias_new)/ 360) ;
			
		}else{
			$cesa=0;
		}

		$valorfijo_cesa=$this->verificar_novedad_fija($idt_empleado,8,$sede_emp);

		$fin_cesa=$cesa+$valorfijo_cesa;

		if($fin_cesa >0){

			$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,cant_dias,porcentaje)
			values(1,$idmaestro,$idnov,($cesa+$valorfijo_cesa),2,$p_dias_new,$prim)";
			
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


	}


}
return $p_dias_new;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calcular_prima($idt_empleado, $prim, $idmaestro, $idnov, $pagar_1, $suel1, $tiposalario, $contrato, $fingreso, $tope_aux, $pago_auxilio, $sub_transp, $labor_sup, $pay_auxt, $smlv_vig)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$dias_acum_vac=0;
$dias_acum_inca=0;
$vlr_aux_prima=0;
$vlr_salario_mes=0;
$dias_acum_mes=0;
$horas_suplementarias=0;
$subsidio_transporte=0;
$dias_acum_licno=0;
$dias_acum_lic=0;
$vlrmult=$prim/100;
$m=0;
$valor_incapacidad=0;
$dias_acum_mes1=0;
$dias_acum_licno1=0;
$dias_inca_sub1=0;
$dias_tot_nov=0;

$dias_lab_sub=0;
$dias_vac_sub=0;
$dias_inca_sub=0;
$dias_licno_sub=0;
$dias_licrem_sub=0;

 
      $nm_select = "select prima_minimo, salario from empleados where id_t=$idt_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnew = array();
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
                        $dsnew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnew = false;
          $dsnew_erro = $this->Db->ErrorMsg();
      } 
;
$psm=$dsnew[0][0];
$sal_empleado=$dsnew[0][1];

if($prenominas_ante   != ''){
	$cadena= " or idpago IN ($prenominas_ante )";
}else{
	$cadena=' ';
}

switch($pagar_1){
	case 2: 

		$date1 = strtotime($finicial );
		$date_fin1 = strtotime($ffinal );	
		if ((strtotime($fingreso) >=$date1) and (strtotime($fingreso) <=$date_fin1)){
			$fini_operacion=$fingreso;
			$ffin_operacion=$ffinal ;

		}else{
			$fini_operacion=$finicial ;
			$ffin_operacion=$ffinal ;

		}

		break;

	case 4:
		$date2 = strtotime($fecha_pci );
		$date_fin2 = strtotime($fecha_pcf );	
		if ((strtotime($fingreso) >=$date2) and (strtotime($fingreso) <=$date_fin2)){
			$fini_operacion=$fingreso;
			$ffin_operacion=$fecha_pcf ;

		}else{
			$fini_operacion=$fecha_pci ;
			$ffin_operacion=$fecha_pcf ;
		}


		break;	
}

if($pagar_1 > 1 and $contrato!=1){

	 
      $nm_select = "SELECT 
	COALESCE(GROUP_CONCAT(DISTINCT pre_reemplazada),0)
	FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado AND pre_reemplazada >1

AND
	c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and 						`ffinal`<='$ffin_operacion')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsr = false;
          $dsr_erro = $this->Db->ErrorMsg();
      } 
;
	if($dsr[0][0] != 0){

		$cadena_remplazo=$dsr[0][0];

		$remp= "AND c.id_t NOT IN ($cadena_remplazo)";	
	}else{
		$remp=' ';
	}


	 
      $nm_select = "SELECT 
COALESCE(((sum(c.ibc)-sum(c.labor_suplementaria)-sum(c.inca))+(sum(c.dias_incapacidad)*dia_sueldo_nominal)),0) as ibc, 
COALESCE(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad+c.dias_licnoremuneradas-c.dias_incapacidad),0) as d1,
COALESCE(sum(c.labor_suplementaria),0) as ls,
COALESCE(sum(c.auxilio_transporte),0) as aux,
COALESCE(sum(c.dias_vacaciones),0) as vac,
COALESCE(sum(c.dias_incapacidad),0) as din,
COALESCE(sum(c.inca),0) as vlr_inca,
COALESCE(sum(c.dias_licnoremuneradas),0) as vlr_licno,
COALESCE(sum(c.vacas_compensadas),0) as vlr_vacas_comp,
COALESCE(sum(c.dias_licremunerada),0) as licremun,
c.id_t
FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado
	$remp
and
	(c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and 						`ffinal`<='$ffin_operacion') $cadena )
	group by MONTH(c.fecha_final)  order by c.id_t DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsp = false;
          $dsp_erro = $this->Db->ErrorMsg();
      } 
;

	


	if(!empty ($dsp )){
		$contar_prima=count($dsp );
		for($d=0;$d<$contar_prima;$d++){
			$dias_acum_mes=$dias_acum_mes+$dsp[$d][1];
			$dias_acum_vac=$dias_acum_vac+$dsp[$d][4];
			$dias_acum_inca=$dias_acum_inca+$dsp[$d][5];
			$dias_acum_licno=$dias_acum_licno+$dsp[$d][7];
			$dias_acum_lic=$dias_acum_lic+$dsp[$d][9];
		}


		if($tiposalario==1){
			for($p=0;$p<$contar_prima;$p++){
				$vlr_salario_mes=$vlr_salario_mes+($dsp[$p][0]);
				$dias_acum_mes1=$dias_acum_mes1+$dsp[$p][1];
				$dias_acum_licno1=$dias_acum_licno1+$dsp[$p][7];
				$dias_inca_sub1=$dias_inca_sub1+$dsp[$p][5];
				$horas_suplementarias=$horas_suplementarias+$dsp[$p][2];
				if($dsp[$p][3]>0){
					$subsidio_transporte=$subsidio_transporte+$dsp[$p][3];
					$dias_lab_sub=$dias_lab_sub+$dsp[$p][1];
					$dias_vac_sub=$dias_vac_sub+$dsp[$p][4];
					$dias_inca_sub=$dias_inca_sub+$dsp[$p][5];
					$dias_licno_sub=$dias_licno_sub+$dsp[$p][7];
					$dias_licrem_sub=$dias_licrem_sub+$dsp[$p][9];

				}
				$valor_incapacidad=$valor_incapacidad+$dsp[$p][6];
			}
		}else{

			if($contar_prima>=6)
				$m=6;
			else
				$m=$contar_prima;


			for($p=0;$p<$m;$p++){
				$vlr_salario_mes=$vlr_salario_mes+($dsp[$p][0]);
				$dias_acum_mes1=$dias_acum_mes1+$dsp[$p][1];
				$dias_acum_licno1=$dias_acum_licno1+$dsp[$p][7];
				$dias_inca_sub1=$dias_inca_sub1+$dsp[$p][5];
				$horas_suplementarias=$horas_suplementarias+$dsp[$p][2];
				if($dsp[$p][3]>0){
					$subsidio_transporte=$subsidio_transporte+$dsp[$p][3];
					$dias_lab_sub=$dias_lab_sub+$dsp[$p][1];
					$dias_vac_sub=$dias_vac_sub+$dsp[$p][4];
					$dias_inca_sub=$dias_inca_sub+$dsp[$p][5];
					$dias_licno_sub=$dias_licno_sub+$dsp[$p][7];
					$dias_licrem_sub=$dias_licrem_sub+$dsp[$p][9];
				}
				$valor_incapacidad=$valor_incapacidad+$dsp[$p][6];
			}

		}

		if($pay_auxt==1){
			$vlr_aux_prima=$sub_transp;
		}else{

			
			$vlr_aux_prima=0;

		}



		$promedio_salario=((($vlr_salario_mes)/($dias_acum_mes1+$dias_inca_sub1-$dias_acum_licno1)) * 30) ; 




		$promedio_horas=(($horas_suplementarias / ($dias_acum_mes+$dias_acum_inca-$dias_acum_licno1) ) * 30);


		if($psm==1){
			$promedio_salario=$smlv_vig;
		}


		$promedio_salario=$promedio_salario+$vlr_aux_prima+$promedio_horas;



		$valor_prima_final=ceil($promedio_salario / 30 * ($dias_acum_mes+$dias_inca_sub1) * $vlrmult);


		$dias_tot_nov=$dias_acum_mes+$dias_inca_sub1;
		if($dias_tot_nov > 180){
			$dias_tot_nov=180;
		}


		$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,cant_dias)
			values(1,$idmaestro,$idnov,$valor_prima_final,2,$dias_tot_nov)";
		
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


}
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calculo_fondo_soli($slminimo, $sldo_mensual, $cont)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$fondo_por=$this->porcentaje_fondo_soli($slminimo,$sldo_mensual,$cont);
if($fondo_por>0)
{				
	$vlr_fdo=($sldo_mensual*$fondo_por)/100;
}else{
	$vlr_fdo=0;
}
return array($vlr_fdo,$fondo_por);



$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function calculo_promedio($emple, $fecha_ini, $fecha_fin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      $nm_select = "select AVG(sueldo1),SUM(dias_laborados) from rh_prenomina_maestro where empleado =$emple and  idpago in (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE' and  `finicial`>='$fecha_ini' and `ffinal`<='$fecha_fin')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_promedio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_promedio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_promedio = false;
          $ds_promedio_erro = $this->Db->ErrorMsg();
      } 
;

$sueldo_base = $ds_promedio[0][0];
$dias_laborados = $ds_promedio[0][1];
$valor_prima = $sueldo_base*$dias_laborados/360;
	
return $valor_prima;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function dia_nominal($diaingreso, $fini, $ffin, $tiponomi)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$date = strtotime($ffin);
$anof=date("Y", $date);
$diaf=date("d", $date);
$mesf=date("m", $date);



$datei = strtotime($fini);
$anoi=date("Y", $datei);
$diai=date("d", $datei);
$mesi=date("m", $datei);

if($tiponomi==1){
		
	if($diaf <= 15){
		$daynom=15;

	}else{
		if($diaf>=30){
			if($diaingreso >0){
				$daynom=30;
			}else{
				$daynom=15;
			}
		}else{
			if($mesf=='02'){
				$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mesf, $anof);
				if($diaf<$dias_mes_f){
					if($diaingreso >0){
						$daynom=30;
					}else{
						$daynom=15;}
				}else{
					if($diaingreso >0){
						$daynom=30;
					}else{				 
						$daynom=15;
					}
				}
			}else{		  
				$daynom=abs(($diaf-$diai)+1);
				if($daynom > 15){
					$daynom=15;
				}
			}
		}

	}
}else{
		
	$daynom=30;
}

return $daynom;



$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function dias_trabajados($fecha_inicial, $fecha_final, $tipo_pago, $cant_nov=1)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$dias_ret=0;
$num_meses=0;

$str_finicial = $fecha_inicial;

$time_finicial = strtotime($str_finicial);
$dia_inicial = date("j", $time_finicial);
$mes_inicial = date("n", $time_finicial);
$ano_inicial = date("Y", $time_finicial);

$str_ffinal = $fecha_final;

$time_ffinal = strtotime($str_ffinal);
$dia_final = date("j", $time_ffinal);
$mes_final = date("n", $time_ffinal);
$ano_final = date("Y", $time_ffinal);
$dias_mesinicial = cal_days_in_month(CAL_GREGORIAN, $mes_inicial, $ano_inicial);
$dias_mesfinal = cal_days_in_month(CAL_GREGORIAN, $mes_final, $ano_final);


if(($ano_final - $ano_inicial) == 0){
	if(($mes_final - $mes_inicial) == 0)
	{

		if($tipo_pago == 2) 
		{
			$numero_dias[$ano_final][$mes_final][0]  = ($dia_final - $dia_inicial)+1;
		}
		if($tipo_pago == 1) 
		{
			$dias_mes = cal_days_in_month(CAL_GREGORIAN, $mes_final, $ano_final);
			if(($dia_inicial <= 15) AND ($dia_final <=15))
			{
				$numero_dias[$ano_final][$mes_final][1]  = ($dia_final - $dia_inicial)+1;
			}
			if(($dia_inicial > 15) AND ($dia_final >15))
			{
				$numero_dias[$ano_final][$mes_final][2]  = ($dia_final - $dia_inicial)+1;

			}
			if(($dia_inicial <= 15) AND ($dia_final >15))
			{
				$numero_dias[$ano_final][$mes_final][1]  = (15 - $dia_inicial)+1;
				$numero_dias[$ano_final][$mes_final][2]  = ($dia_final - 15);
			}
		}
	}
	else
	{
		if($tipo_pago == 2) 
		{
			if(($dias_mesinicial==31 or $dias_mesinicial==28 or $dias_mesinicial==29) and $dia_inicial<31)
				{
					$dias_mesinicial=30;

				}
			
			$numero_dias[$ano_inicial][$mes_inicial][0]  = ($dias_mesinicial - $dia_inicial)+1;
			
			$numero_dias[$ano_final][$mes_final][0]  = $dia_final;
			
						 
			for($t=$mes_inicial;$t<$mes_final;$t++)
			{
				if($dias_mesinicial==$numero_dias[$ano_inicial][$mes_inicial][0]){
					$numero_dias[$ano_final][$t][0]=30;
				}else{
					$numero_dias[$ano_final][$t][0]  = $numero_dias[$ano_inicial][$mes_inicial][0];
					
				}
			}
		}
		if($tipo_pago == 1) 
		{
			if($dia_inicial <= 15)
			{
				$numero_dias[$ano_inicial][$mes_inicial][1]  = (15 - $dia_inicial)+1;
				$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - 15);
			}
			else
			{
				if(($dias_mesinicial==31 or $dias_mesinicial==28 or $dias_mesinicial==29) and $dia_inicial<31)
				{
					$dias_mesinicial=30;

				}

				$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - $dia_inicial)+1;

			}
			
		}
	}
}
else{
	if($tipo_pago == 2) 
	{
		$numero_dias[$ano_inicial][$mes_inicial][0]  = ($dias_mesinicial - $dia_inicial);
		$numero_dias[$ano_final][$mes_final][0]  = $dia_final;

		for($t=$mes_inicial;$t<=12;$t++)
		{
			$numero_dias[$ano_inicial][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $ano_inicial);
		}
		for($t=1;$t<$mes_final;$t++)
		{
			$numero_dias[$ano_final][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $ano_final);
		}
		for($a>$ano_inicial;$a<$ano_final;$a++)
		{
			for($t=1;$t<=12;$t++)
			{
				$numero_dias[$a][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $a);
			}
		}
	}
	if($tipo_pago == 1) 
	{

		if($dia_inicial <= 15)
		{
			$numero_dias[$ano_inicial][$mes_inicial][1]  = (15 - $dia_inicial)+1;
			$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - 15);
		}
		else
		{
			$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - $dia_inicial);
		}
		if($dia_final <= 15)
		{
			$numero_dias[$ano_final][$mes_final][1]  = $dia_final;
		}
		else
		{
			$numero_dias[$ano_final][$mes_final][1]  = 15;
			$numero_dias[$ano_final][$mes_final][2]  = ($dia_final - 15);
		}
		if($mes_final > $mes_inicial)
		{
			$num_meses = 12 + $mes_final;
		}
		for($t=$mes_inicial+1;$t<$num_meses;$t++)
		{
			if($t>12)
			{
				$t = $t - 12;
			}
			$numero_dias[$ano_final][$t][1]  = 15;
			$numero_dias[$ano_final][$t][2]  = (cal_days_in_month(CAL_GREGORIAN, $t, $ano_final) - 15);
		}
		for($a=$ano_inicial+1;$a<$ano_final;$a++)
		{
			for($t=1;$t<=12;$t++)
			{
				$numero_dias[$a][$t][1]  = 15;
				$numero_dias[$a][$t][2]  = cal_days_in_month(CAL_GREGORIAN, $t, $a) - 15;
			}
		}

	}

}

$date = strtotime($fecha_final);
$ano_liq=date('Y', $date);
$dia_liq=date('j', $date);
$mes_liq=date('n', $date);

if($tipo_pago ==1) 
{
	if($dia_liq <= 15)
		$quincena=1;
	else			 
		$quincena=2;
}
else 
	$quincena=0;


$dias_ret = ($numero_dias[$ano_liq][$mes_liq][$quincena]);
if($cant_nov==0){
	$dias_ret=0;
}

return $dias_ret;


$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function fondo_descontado($id_empleado, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$date_f = strtotime($ffin);
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);


 
      $nm_select = "select COALESCE(SUM(provision_fondo_soli),0) from rh_prenomina_maestro where 
idpago IN (select id_pago from rh_pagos Where liquidado='TRUE' and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f 
) and empleado= $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_liq = false;
          $ds_liq_erro = $this->Db->ErrorMsg();
      } 
;
	
$fondo_descontado = $ds_liq[0][0];

return $fondo_descontado;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function ins_prenomina_det($maestro, $nov, $vlr, $tipo_bandera, $num_dias, $num_horas, $dia_pendiente, $idnov_nom, $bases, $constitu_sal, $por_novedad=0)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro']='off';

$vlr=round($vlr);


     $nm_select = "INSERT INTO `rh_prenomina_detalle`(`idmaestro`, `id_novedad`, `valor`,`bandera`,`cant_dias`,`cant_horas`,`cant_dias_pend`,`id_novnom`,base_gravable,const_sal,porcentaje) VALUES ($maestro,$nov,$vlr,$tipo_bandera,$num_dias,$num_horas,$dia_pendiente,$idnov_nom,$bases,$constitu_sal, $por_novedad)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function mensual($sueldo_2q, $id_empleado, $nosalarial_2q, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$date_f = strtotime($ffin);
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);


 
      $nm_select = "select COALESCE(sum(ibc),0),(COALESCE(sum(ibc),0) + COALESCE(sum(pago_no_salarial-vacas_compensadas),0)) , COALESCE(sum(pago_no_salarial-vacas_compensadas))
from rh_prenomina_maestro where 
idpago IN (select id_pago from rh_pagos Where liquidado='TRUE' and pagar < 7 and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f 
) and empleado= $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_liq = false;
          $ds_liq_erro = $this->Db->ErrorMsg();
      } 
;


$sueldo_1q = $ds_liq[0][0];

$sueldo_1qnosal = $ds_liq[0][1];
$solo_nosalarial = $ds_liq[0][2];
$sueldo_mes = $sueldo_1q + $sueldo_2q;

$sueldopagonosal=$sueldo_1qnosal + $sueldo_2q + $nosalarial_2q;

return array ($sueldo_mes,$sueldopagonosal,$solo_nosalarial,$sueldo_1qnosal);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function new_incapacidad_liq($idemple, $multisede, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$acc_cant_liq=0;

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select cantidad,str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 1 and novedad=28"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select cantidad,convert(char(23),finicio,121),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 1 and novedad=28"; 
      }
      else
      { 
          $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom 
		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 1 and novedad=28"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsc = array();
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
if(!empty ($dsc )){
	$contarvacnew=count($dsc );
	for($t=0;$t<$contarvacnew;$t++){
		$cant_pl=$dsc[$t][0];
		$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
	}
}

return $acc_cant_liq;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function new_licencias($idempleado, $multisede, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$acc_cant=0;
$acc_ddinero=0;
$acc_ddinerov=0;
$dinervacpagados=0;
$vdiavaca=0;
$acc_cant_liq=0;


 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_novedadnom, valor_dia 
			FROM rh_novedadnom WHERE empleado=$idempleado and novliquidada=0 AND multicentro = $multisede
			AND finicio BETWEEN '$fini' AND '$ffin' and novedad IN ( select idnovedades from rh_novedades 
			where tipo_pago=3 and const_salario=1 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_vacaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_vacaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_vacaciones = false;
          $ds_vacaciones_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty ($ds_vacaciones )){
	$vdiavaca=$ds_vacaciones[0][4];
	$contarvacnew=count($ds_vacaciones );
	for($t=0;$t<$contarvacnew;$t++){
		$cant_p=$ds_vacaciones[$t][0];
		$ddinero_p=$ds_vacaciones[$t][1];
		$dinerov_p=$ds_vacaciones[$t][2];
		$hijanov=$ds_vacaciones[$t][3];
		if($dinerov_p > 0)
		{
			 
      $nm_select = "SELECT SUM(cantidad), SUM(diasdinerovaca) FROM rh_novedadnom WHERE 
						id_novedadnom = $hijanov and novliquidada=0 AND multicentro = $multisede"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_hijas = array();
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
                        $ds_hijas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_hijas = false;
          $ds_hijas_erro = $this->Db->ErrorMsg();
      } 
;
			$cant_h = $ds_hijas[0][0];
			$ddinero_h = $ds_hijas[0][1];
		}
		else
		{
			$cant_h = 0;
			$ddinero_h =0;
		}
		$acc_cant = $acc_cant + $cant_h;
		$acc_ddinero = $acc_ddinero + $ddinero_h;
	}
	$dinervacpagados=$acc_cant*$vdiavaca;
}else{

	 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_novedadnom, valor_dia 
			FROM rh_novedadnom WHERE empleado=$idempleado and novliquidada=1 AND multicentro = $multisede
			AND finicio BETWEEN '$fini' AND '$ffin' and novedad IN ( select idnovedades from rh_novedades 
			where tipo_pago=3 and const_salario=1 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_licencias = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_licencias[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_licencias = false;
          $ds_licencias_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty ($ds_licencias )){
		$contarvacnew_liq=count($ds_licencias );
		for($l=0;$l<$contarvacnew_liq;$l++){
			$cant_pl=$ds_licencias[$l][0];
			$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
		}

		$acc_ddinero=0;
		$acc_ddinerov=0;
		$dinervacpagados=0;
		$vdiavaca=0;
	}else{

		$acc_cant=0;
		$acc_ddinero=0;
		$acc_ddinerov=0;
		$dinervacpagados=0;
		$vdiavaca=0;
		$acc_cant_liq=0;
	}

}


return array ($dinervacpagados,$acc_cant_liq);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function nov_pago_dinero($concepto, $periodo, $idemple, $tipo_nomina, $pago_tipo, $descuento_tipo, $masterid, $tipo_pag_desc, $valordia, $sedemulti, $pagar_new, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$contador=0;
$counter=0;
$cant_total_nov=0;
$vlr_total = 0;
$vlr_totresul = 0;
$pagar_2=$pagar_new;



switch($pagar_2){
	case 2 :
		$cadena=" and pagar_nom=1";
		break;

	default :
		$cadena=' and pagar_nom=0';
		break;	
}



if($tipo_pag_desc == 1) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.const_salario =$pago_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnovdinero = array();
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
                        $dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnovdinero = false;
          $dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}
if($tipo_pag_desc == 2) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.tipo_descuento =$descuento_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnovdinero = array();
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
                        $dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnovdinero = false;
          $dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}

if(!empty($dsnovdinero ))
{
	$vlr_totresul = 0;
	$contar_novdinero=count($dsnovdinero );
	for($filanov=0;$filanov<$contar_novdinero;$filanov++)
	{

		$iden_nov=$dsnovdinero[$filanov][0];
		$contsal=$dsnovdinero[$filanov][1];
		$concepto_dian=$dsnovdinero[$filanov][2];

		 
      $nm_select = "select vcuota, vtotal, tipo,id_novedadnom, cantidad from rh_novedadnom where empleado = $idemple and 	finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$iden_nov and multicentro=$sedemulti $cadena"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds25 = array();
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
                        $ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds25 = false;
          $ds25_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds25 ))
		{
			$vlr_total = 0;

			$contar_fila1=count($ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
			{
				
				$vlr_total=$ds25[$fila1][1];

				if($vlr_total>0){
					$idennovedad=$ds25[$fila1][3];
					if($concepto==1){
						 
      $nm_select = "	SELECT p.factor
										FROM rh_novedades AS n
										JOIN rh_parafiscales AS p 
											 ON p.id_para = n.factor__multiplicador
										WHERE n.idnovedades = $iden_nov;
									"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $fc = array();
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
                        $fc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $fc = false;
          $fc_erro = $this->Db->ErrorMsg();
      } 
; 

						$poc_fac=$fc[0][0];
						$canthoras=$ds25[$fila1][4];

					}else{

						$poc_fac=0;
						$canthoras=0;
					}

					if($iden_nov==10){
						 
      $nm_select = "select calc_cesantia,`prima_serv`, `cesantias`, horas_sub_tra, 
						licencia_pension, int_cesantias from rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscalc = array();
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
                        $dscalc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dscalc = false;
          $dscalc_erro = $this->Db->ErrorMsg();
      } 
;
						$poc_fac=(!empty($dscalc )) ? $dscalc[0][5] : 0;
					}

					$this->ins_prenomina_det($masterid,$iden_nov,$vlr_total,$tipo_pag_desc,0,$canthoras,0,$idennovedad,0,$contsal,
									  $poc_fac);
				}
				$vlr_totresul=$vlr_totresul+$vlr_total;
			}
		}

	}
}

return $vlr_totresul;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function nov_pago_salariales($idemple, $masterid, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro']='off';
$vlr_totresul=0;

 
      $nm_select = "SELECT a.idnovedades FROM rh_novedades a WHERE a.nconcepto != 2 and a.periodicidad !=1 and tipo_novedad=1 and tipo_pago=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnovdia = array();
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
                        $dsnovdia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnovdia = false;
          $dsnovdia_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($dsnovdia ));
	{
	$contar_novdias=count($dsnovdia );
	for($filanov=0;$filanov<$contar_novdias;$filanov++)
		{
		$iden_nov=$dsnovdia[$filanov][0];
		 
      $nm_select = "select vtotal,id_novedadnom from rh_novedadnom where empleado = $idemple and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$iden_nov "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds25 = array();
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
                        $ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds25 = false;
          $ds25_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($ds25 ))
			{
			$contar_fila1=count($ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
				{
				$vlr_total=$ds25[$fila1][0];
				if($vlr_total>0){
					$iden_novedadnom=$ds25[$fila1][1];
					$this->ins_prenomina_det($masterid,$iden_nov,$vlr_total,1,0,0,0,$iden_novedadnom);
					}
				$vlr_totresul=$vlr_totalresul+$vlr_total;
				}
			}
		}
	}

return $vlr_totresul;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function novedad_fija_sueldo($idemple, $idnove, $multisede, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select cantidad,str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$idnove"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select cantidad,convert(char(23),finicio,121),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$idnove"; 
      }
      else
      { 
          $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom 
		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$idnove"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds25 = array();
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
                        $ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds25 = false;
          $ds25_erro = $this->Db->ErrorMsg();
      } 
;
$vfin=0;
if(!empty ($ds25 )){
	$contarn=count($ds25 );
	for($i=0;$i<$contarn;$i++){
		$vfin=$vfin+$ds25[$i][5];
		$cantfin=$cantfin+$ds25[$i][0];

	}

}

return array ($vfin,$cantfin);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function novedad_nosalarial($concepto, $periodo, $idemple, $tipo_nomina, $pago_tipo, $descuento_tipo, $masterid, $tipo_pag_desc, $valordia, $sedemulti, $pagar_new, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$contador=0;
$counter=0;
$cant_total_nov=0;
$vlr_total = 0;
$vlr_totresul = 0;
$pagar_2=$pagar_new;
$vlr_bononosalarial=0;
$vlr_bononosalarial1=0;

$date_f = strtotime($ffin);
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);

	if($dia_f >15)
	{

switch($pagar_2){
	case 2 :
		$cadena=" and pagar_nom=1";
		break;

	default :
		$cadena=' and pagar_nom=0';
		break;	
}



if($tipo_pag_desc == 1) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.const_salario =$pago_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnovdinero = array();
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
                        $dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnovdinero = false;
          $dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}
if($tipo_pag_desc == 2) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.tipo_descuento =$descuento_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnovdinero = array();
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
                        $dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnovdinero = false;
          $dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}

if(!empty($dsnovdinero ))
{
	$vlr_totresul = 0;
	$contar_novdinero=count($dsnovdinero );
	for($filanov=0;$filanov<$contar_novdinero;$filanov++)
	{

		$iden_nov=$dsnovdinero[$filanov][0];
		$contsal=$dsnovdinero[$filanov][1];
		$concepto_dian=$dsnovdinero[$filanov][2];

		 
      $nm_select = "select vcuota, vtotal, tipo,id_novedadnom, cantidad from rh_novedadnom where empleado = $idemple and 	finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$iden_nov and multicentro=$sedemulti $cadena"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds25 = array();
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
                        $ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds25 = false;
          $ds25_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds25 ))
		{
			$vlr_total = 0;

			$contar_fila1=count($ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
			{

				$vlr_total=$ds25[$fila1][1];

				if($vlr_total>0){
					$idennovedad=$ds25[$fila1][3];
					if($concepto==1){
						 
      $nm_select = "SELECT  
									(SELECT  p.factor FROM rh_parafiscales AS p  WHERE p.id_para= n.factor__multiplicador) 
									FROM rh_novedades AS n WHERE n.idnovedades=$iden_nov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $fc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $fc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $fc = false;
          $fc_erro = $this->Db->ErrorMsg();
      } 
; 

						$poc_fac=$fc[0][0];
						$canthoras=$ds25[$fila1][4];

					}else{

						$poc_fac=0;
						$canthoras=0;
					}

					if($pago_tipo==2 and ($concepto_dian==3 or $concepto_dian==5 or $concepto_dian==6)){
						$vlr_bononosalarial=$vlr_bononosalarial+$vlr_total;
					}

				}
				$vlr_totresul=$vlr_totresul+$vlr_total;
			}
		}

	}
}



		 
      $nm_select = "select id_t from rh_prenomina_maestro where 
idpago IN (select id_pago from rh_pagos Where liquidado='TRUE' and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f 
) and empleado= $idemple"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_liq = false;
          $ds_liq_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds_liq )){
			$contar_liq=count($ds_liq );
			for($l=0;$l<$contar_liq;$l++){
				$idtt=$ds_liq[$l][0];
				 
      $nm_select = "SELECT COALESCE(sum(valor),0) FROM rh_prenomina_detalle WHERE idmaestro=$idtt 
				and const_sal= 2 and id_novedad in 
				(SELECT idnovedades FROM rh_novedades WHERE con_dian in (3,5,6))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pre = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pre[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pre = false;
          $ds_pre_erro = $this->Db->ErrorMsg();
      } 
;
				

				$det_t=$ds_pre[0][0];
				
				$vlr_bononosalarial1=$vlr_bononosalarial1+$det_t;
				

			}
		}
	}
return array ($vlr_bononosalarial,$vlr_bononosalarial1);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function novedades_periodicas($d_traba, $idt_emp, $masterid, $tiponomina, $diafinalnom, $proceso_nom, $nominal_day, $novdiaslaborados, $dias_trabajados_netos, $fini)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT novedad, valor_dia, tipo_valor, aplicar, str_replace (convert(char(10),fecha_final_rec,102), '.', '-') + ' ' + convert(char(8),fecha_final_rec,20),aplica_dias_trabajados  FROM rh_novedades_periodicas  WHERE idt_empleado = $idt_emp   AND estado = 1    AND (fecha_final_rec >= '$fini'         OR CAST(fecha_final_rec AS CHAR) = '0000-00-00'         OR fecha_final_rec IS NULL)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT novedad, valor_dia, tipo_valor, aplicar, convert(char(23),fecha_final_rec,121),aplica_dias_trabajados  FROM rh_novedades_periodicas  WHERE idt_empleado = $idt_emp   AND estado = 1    AND (fecha_final_rec >= '$fini'         OR CAST(fecha_final_rec AS CHAR) = '0000-00-00'         OR fecha_final_rec IS NULL)"; 
      }
      else
      { 
          $nm_select = "SELECT novedad, valor_dia, tipo_valor, aplicar, fecha_final_rec,aplica_dias_trabajados 
FROM rh_novedades_periodicas 
WHERE idt_empleado = $idt_emp
  AND estado = 1 
  AND (fecha_final_rec >= '$fini' 
       OR CAST(fecha_final_rec AS CHAR) = '0000-00-00' 
       OR fecha_final_rec IS NULL)"; 
      }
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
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

$valor_salarial=0;
$valor_nosalarial=0;
$vlr_total=0;
if(!empty($dsf )){
	$contar_p=count($dsf );
	for($i=0;$i<$contar_p;$i++){
		$iden_nov=$dsf[$i][0];
		$monto_dia=$dsf[$i][1];
		$tip_vlr=$dsf[$i][2]; 
		$aplicar_new=$dsf[$i][3];
		$sol_traba=$dsf[$i][5];
		if($sol_traba == 1) {
			$dias_labor=$dias_trabajados_netos;
		}else{
			$dias_labor=$d_traba;
		}

		   switch ($aplicar_new){
			   case 1:
			   $vlr_total=$this->valor_nov_periodicas($tip_vlr,$monto_dia,$dias_labor,$proceso_nom,$nominal_day ,$novdiaslaborados);
			   break;
			   case 2:
			   if($diafinalnom <= 15){
				   $vlr_total=$this->valor_nov_periodicas($tip_vlr,$monto_dia,$dias_labor,$proceso_nom,$nominal_day ,$novdiaslaborados);
			   }
			   break;
			   case 3:
			   if($diafinalnom > 15){
				   $vlr_total=$this->valor_nov_periodicas($tip_vlr,$monto_dia,$dias_labor,$proceso_nom,$nominal_day ,$novdiaslaborados);
			   }
			   break;
		   }


		    
      $nm_select = "SELECT tipo_novedad,const_salario FROM rh_novedades WHERE idnovedades=$iden_nov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsn = array();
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
                        $dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsn = false;
          $dsn_erro = $this->Db->ErrorMsg();
      } 
;
		   $tipo_pag_desc=$dsn[0][0];
		   $contsal=$dsn[0][1];
		   if($contsal==1){
			   $valor_salarial=$valor_salarial+$vlr_total;
		   }elseif($tipo_pag_desc==1){
			   $valor_nosalarial=$valor_nosalarial+$vlr_total;
		   }
		   if($d_traba > 0){
			   $this->ins_prenomina_det($masterid, $iden_nov, $vlr_total, $tipo_pag_desc,0, 0, 0, 0, 0,  $contsal);
		   }
		   }
		   }

		   return array ($valor_salarial,$valor_nosalarial);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function novedades_x_tipo($concepto, $periodo, $idemple, $tipo_nomina, $pago_tipo, $masterid, $tipo_pag_desc, $valordia, $salamin_d, $permanentenov, $sedemulti, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$contador=0;
$counter=0;
$cant_total_nov=0;
$hija = 0;
$fecha_inicio_nov='';
$nohay_canti=1;
$vlr_total=0;
$dia_valor_vac=0;

$dias_periodo = 0; 

if($pago_tipo==5){
	$permanentenov='1,0';
}

 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.tipo_pago=$pago_tipo and a.tipo_novedad=$tipo_pag_desc and novpermanente in ($permanentenov)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnovdia = array();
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
                        $dsnovdia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnovdia = false;
          $dsnovdia_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($dsnovdia ))
{
	$contar_novdias=count($dsnovdia );

	for($filanov=0;$filanov<$contar_novdias;$filanov++){
		$iden_nov=$dsnovdia[$filanov][0];
		$contsal=$dsnovdia[$filanov][1];
		$codigo_dian=$dsnovdia[$filanov][2];
		 
      $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom, valor_dia, vcuota
		from rh_novedadnom 
		where empleado = $idemple and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$iden_nov
		and multicentro=$sedemulti"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds25 = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds25 = false;
          $ds25_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds25 ))
		{
			$contar_fila1=count($ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
			{
				$cant[$fila1]=$ds25[$fila1][0];
				$factor=$ds25[$fila1][2];
				$hija = $ds25[$fila1][4];
				$valor_t = $ds25[$fila1][5];
				$dia_valor_vac = $ds25[$fila1][7];	
				$valor_cuota_new = $ds25[$fila1][8];	
				$cant_ent = $cant[$fila1] -1;
				if($cant_ent<0){
					$cant_ent=0;
					$nohay_canti=0;
				}
				$cant_total_nov=$cant_total_nov+$cant[$fila1];
				$fecha_inicio_nov=$ds25[$fila1][1];
				$fecha_final_nov = date('Y-m-d', strtotime($fecha_inicio_nov . " + $cant_ent days"));

				$dias_novedad[$contador] = $this->dias_trabajados($fecha_inicio_nov,$fecha_final_nov,$tipo_nomina,$nohay_canti);
				$valor_tot[$contador]=$dias_novedad[$contador]*$valordia;
				$vlr_total=$valor_tot[$contador];
				$cant_total=$dias_novedad[$contador];

				$cant_pend=$cant_total_nov-$cant_total;	
				if($pago_tipo==5 and $codigo_dian==30){

					$dias_novedad[$contador]=0;
					$cant_total=$cant[$fila1];
					$cant[$fila1]=0;
				}




				if($pago_tipo == 4 or $pago_tipo == 5 or $pago_tipo == 3){
					$vlr_total = $valor_t;
				}	

				$ano_vaca_i =(date("Y", strtotime($fecha_inicio_nov)));
				$mes_inicion =(date("m", strtotime($fecha_inicio_nov)));	


				$ult_dia_mes = cal_days_in_month(CAL_GREGORIAN, ($mes_inicion), ($ano_vaca_i));

				if($ult_dia_mes==31){		
					if($pago_tipo == 5)
					{
						$dias_f =(date("j", strtotime($fecha_inicio_nov)));
						$d_vacas = ($dias_f + array_sum($dias_novedad));
					}
				}
				$iden_novnom=$ds25[$fila1][6];		
				if($vlr_total>0 and $pago_tipo != 6 and $codigo_dian!=27){
					$this->ins_prenomina_det($masterid, $iden_nov, $vlr_total, $tipo_pag_desc, $cant_total, 0, $cant_pend, $iden_novnom, 0, 				 $contsal);
				}elseif($vlr_total==0 and $pago_tipo != 6 and $codigo_dian!=27 and $iden_nov==43 ){
					$this->ins_prenomina_det($masterid, $iden_nov, $vlr_total, $tipo_pag_desc, $cant_total, 0, $cant_pend, $iden_novnom, 0, 				 $contsal);
				}

				if($codigo_dian == 27){
					 
      $nm_select = "select lic_noremuneradapdf from rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrem = array();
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
                        $dsrem[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsrem = false;
          $dsrem_erro = $this->Db->ErrorMsg();
      } 
;
					$licnor=$dsrem[0][0];
					if($licnor ==1 ){
						$this->ins_prenomina_det($masterid, $iden_nov, 0, $tipo_pag_desc, $cant_total, 0, $cant_pend, 
										  $iden_novnom, 0, 	$contsal);
					}

				}



				$contador++;
			}
			$counter++;
			$cant_total_nov=0;
		}
	}

	if(!empty($dias_novedad))
	{
		$dias_periodo=array_sum($dias_novedad);
		$dias_totales=array_sum($cant);
	}
	else
	{
		$dias_periodo=0;
		$dias_totales=0;
	}
}
else
{
	$dias_periodo=0;
	$dias_totales=0;
}

if($hija != 0){
	$dias_totales = 0;
}

return array($dias_periodo,$dias_totales,$fecha_inicio_nov,$vlr_total,$dia_valor_vac);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function param_contrato($contrato_tipo)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      $nm_select = "select eps_trabajador,afp_trabajador,porcentaje_ibc,cont_apren,base_minimo,salud_asumida,pension_asumida from rh_tipo_contrato where id=$contrato_tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscontrat = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dscontrat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dscontrat = false;
          $dscontrat_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($dscontrat )){
	$eps_emp=$dscontrat[0][0];
	$afp_emp=$dscontrat[0][1];
	$ibc_emp=$dscontrat[0][2];
	$contract=$dscontrat[0][3];
	$base_min=$dscontrat[0][4];
	$saludasume=$dscontrat[0][5];
	$pensionasume=$dscontrat[0][6];
}
if($saludasume==1 ){
	$eps_emp=0;
}
if($pensionasume==1 ){
	$afp_emp=0;
}

return array($eps_emp,$afp_emp,$ibc_emp,$contract,$base_min);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function porcentaje_fondo_soli($minimo, $vlr_sueldo, $contract)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro']='off';


 
      $nm_select = "SELECT cont_pensionado FROM rh_tipo_contrato WHERE id=$contract"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsc = array();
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
$pens=$dsc[0][0];

if($pens==0){


	$resultado=$vlr_sueldo/$minimo;



	 
      $nm_select = "SELECT MIN(`id`),MAX(`id`) FROM `rh_fondosoli` WHERE 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsprimer = array();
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
                        $dsprimer[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsprimer = false;
          $dsprimer_erro = $this->Db->ErrorMsg();
      } 
;
	$r_min=$dsprimer[0][0];
	$r_max=$dsprimer[0][1];

	 
      $nm_select = "select rango_inicial from `rh_fondosoli` where id=$r_min"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsvalormin = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsvalormin[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsvalormin = false;
          $dsvalormin_erro = $this->Db->ErrorMsg();
      } 
;
	$rango_minimo=$dsvalormin[0][0];
	 
      $nm_select = "select rango_inicial from `rh_fondosoli` where id=$r_max"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsvalormax = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsvalormax[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsvalormax = false;
          $dsvalormax_erro = $this->Db->ErrorMsg();
      } 
;
	$rango_maximo=$dsvalormax[0][0];


	if($resultado<$rango_minimo){
		$porcent=0;
	}

	if($resultado>$rango_maximo){
		$resultado=$rango_maximo;
		 
      $nm_select = "SELECT `porcentaje` FROM `rh_fondosoli` WHERE `rango_inicial` <= $resultado and `rango_final` > 				$resultado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsporcentaje = array();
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
                        $dsporcentaje[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsporcentaje = false;
          $dsporcentaje_erro = $this->Db->ErrorMsg();
      } 
;
		$porcent=$dsporcentaje[0][0];
	}


	if($resultado >= $rango_minimo and  $resultado <=$rango_maximo)
	{
		 
      $nm_select = "SELECT `porcentaje` FROM `rh_fondosoli` WHERE `rango_inicial` <= $resultado and `rango_final` > 				$resultado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsporcentaje = array();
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
                        $dsporcentaje[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsporcentaje = false;
          $dsporcentaje_erro = $this->Db->ErrorMsg();
      } 
;
		$porcent=$dsporcentaje[0][0];
	}

	return $porcent;
}
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function prenominas_noliq($id_empleado, $idt_prenomina, $id_pagop, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$date_f = strtotime($ffin);
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);


 
      $nm_select = "select COALESCE(sum(ibc),0),(COALESCE(sum(ibc),0) + COALESCE(sum(pago_no_salarial-vacas_compensadas),0)) , COALESCE(sum(pago_no_salarial-vacas_compensadas),0)
from rh_prenomina_maestro where 
idpago = $id_pagop AND empleado= $id_empleado AND id_t != $idt_prenomina"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_liq = array();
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
                        $ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_liq = false;
          $ds_liq_erro = $this->Db->ErrorMsg();
      } 
;



$sueldo_1q = $ds_liq[0][0];

$sueldo_1qnosal = $ds_liq[0][1];
$solo_nosalarial = $ds_liq[0][2];


$sueldopagonosal=$sueldo_1qnosal;

return array ($sueldopagonosal,$solo_nosalarial,$sueldo_1qnosal);
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function proceso_bononosalarial_prestac($valor_bonon, $valor_totdevengado)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$valores_ss=0;

$resultado_por=$valor_totdevengado*0.40;
if($resultado_por < $valor_bonon){
	$valores_ss=$valor_bonon-$resultado_por;
}

return $valores_ss;




$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function proceso_fondo_soli($sueldo_entrada, $emp, $no_salarial, $s_minimo, $multi_sede, $contrato, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$sueldo_mensualf=$this->mensual($sueldo_entrada,$emp,$no_salarial,$ffin);




$valor_fondo=$this->calculo_fondo_soli($s_minimo,$sueldo_mensualf[0],$contrato);
$valorfijo_new=$this->verificar_novedad_fija($emp,6,$multi_sede,$fini,$ffin);

$fondo_descontado_new=$this->fondo_descontado($emp,$ffin);

return  ($valor_fondo[0]+$valorfijo_new-$fondo_descontado_new);




$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function resultado_bono($sueldo_entrada, $empleadoid, $valor_nosal2q, $valor_nosalper_2q, $valor_nosal_1q, $vlr_bononosal_2q, $dinero_pago_nosalarial2q, $solonosalarial, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  

$sueldo_mensual=$this->mensual($sueldo_entrada,$empleadoid,$valor_nosal2q,$ffin);





$resultado_bonno_new=$this->proceso_bononosalarial_prestac(($vlr_bononosal_2q+$valor_nosal_1q
 + $valor_nosalper_2q + ($solonosalarial+$sueldo_mensual[2]-$valor_nosal_1q)),$sueldo_mensual[1]);

return $resultado_bonno_new;





$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function salario_devengado($idemp1, $mes1, $ano1, $horas_afec_new, $sueldo_new, $horas_total_new, $tope_aux_new, $dias_trabajados_new, $valordiaaux_new, $pagotipo)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT COALESCE(sum(c.ibc),0),COALESCE(sum(c.dias_laborados),0),COALESCE(SUM(c.labor_suplementaria),0), 
COALESCE(sum(c.auxilio_transporte),0)
FROM rh_prenomina_maestro as c 
 WHERE c.empleado=$idemp1
 and c.ibc > 0 and c.pagar_auxilio=1 and
c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  
and MONTH(ffinal) = $mes1 and YEAR(ffinal)='$ano1')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sueldo1q1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_sueldo1q1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sueldo1q1 = false;
          $ds_sueldo1q1_erro = $this->Db->ErrorMsg();
      } 
;

$sueldo1q1=$ds_sueldo1q1[0][0];
$dias_q1=$ds_sueldo1q1[0][1];
$labor_q1=$ds_sueldo1q1[0][2];
$aux_q1=$ds_sueldo1q1[0][3];

if($pagotipo==2){
	$dias_q1=0;
	$aux_q1=0;
}

if($horas_afec_new==1)
	$sueldom = $sueldo1q1 + $sueldo_new;
else
	$sueldom = ($sueldo1q1-$labor_q1) + ($sueldo_new-$horas_total_new);

if($sueldom <= $tope_aux_new){
	$d_auxilio = $dias_trabajados_new + $dias_q1;
	$vlrtotalaux=($d_auxilio*$valordiaaux_new)-$aux_q1;
}else{
	$vlrtotalaux=0;
}

return $vlrtotalaux;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function salud_vacaciones_periodo($valor_vacaciones, $parametro1, $parametro2)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
$sal_vacas=(((($valor_vacaciones*$parametro1)/100)* $parametro2)/100);

return $sal_vacas;



$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function validar_empleados()
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
if($empleados ==0){
	 
      $nm_select = "select id_t,tipocont,termino_contrato, pais, departamento, municipio,riesgo,tipo_tra_minsalud, direccion,mail,
concat(primer_nombre, ' ', primer_apellido)
from empleados where activo = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsn = array();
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
                        $dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsn = false;
          $dsn_erro = $this->Db->ErrorMsg();
      } 
;
}else{
	 
      $nm_select = "select id_t,tipocont,termino_contrato, pais, departamento, municipio,riesgo,tipo_tra_minsalud, direccion,mail,
concat(primer_nombre, ' ', primer_apellido)
from empleados where activo = 1 AND id_t in ($empleados )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsn = array();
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
                        $dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsn = false;
          $dsn_erro = $this->Db->ErrorMsg();
      } 
;
}

if(!empty($dsn )){
	$contar_emp=count($dsn );
	for($i=0;$i<$contar_emp;$i++){
		$modalidad_cont=$dsn[$i][1];
		$tipo_cont=$dsn[$i][2];
		$country=$dsn[$i][3];
		$dpto=$dsn[$i][4];
		$muni=$dsn[$i][5];
		$riesgo_arl=$dsn[$i][6];
		$min_salud=$dsn[$i][7];
		$dir=$dsn[$i][8];
		$correo=$dsn[$i][9];
		$nom_empleado=$dsn[$i][10];



		if($modalidad_cont==0 or $tipo_cont==0 or $country==0 or $dpto == 0 or $muni == 0 or $riesgo_arl==0 or $min_salud== 0){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "EL EMPLEADO $nom_empleado TIENE UNO O VARIOS CAMPOS OBLIGATORIOS ESTAN VACIOS, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}

		if($dir ==''){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "EL EMPLEADO $nom_empleado TIENE EL CAMPO DIRECCION VACIO, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}


		if($correo ==''){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "EL EMPLEADO $nom_empleado TIENE EL CAMPO CORREO ELECTRONICO VACIO, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    exit;
}
}
	}

}
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function valor_arl($arl_empleado)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      $nm_select = "select vinicial from rh_clasearp where id_clasearp = $arl_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds11 = array();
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
                        $ds11[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds11 = false;
          $ds11_erro = $this->Db->ErrorMsg();
      } 
;
$clase=$ds11[0][0];

return $clase;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function valor_nov_periodicas($tip_vlr, $monto, $dtrabajados, $proceso_nomv, $dianominal, $banderad)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
switch ($tip_vlr){
	case 1:
		$vlr_total=$monto*$dtrabajados;
		break;
	case 2:
		if($banderad==1){
			$montofinal=$monto/15;
		}else{
			$montofinal=$monto/$dianominal;
		}
		$vlr_total=$montofinal*($dtrabajados+$proceso_nomv);
		break;	
	case 3:
		if($banderad==1){
			$montofinal=$monto/30;
		}else{
			$montofinal=$monto/$dianominal;
		}
		$vlr_total=$montofinal*($dtrabajados+$proceso_nomv);
		break;		
}


return $vlr_total;




$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function verificar_novedad_fija($idemple, $idnove, $multisede, $fini, $ffin)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select cantidad,str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$idnove"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select cantidad,convert(char(23),finicio,121),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$idnove"; 
      }
      else
      { 
          $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom 
		where empleado = $idemple AND multicentro = $multisede and finicio between '$fini' and '$ffin' and novliquidada = 0 and novedad=$idnove"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds25 = array();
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
                        $ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds25 = false;
          $ds25_erro = $this->Db->ErrorMsg();
      } 
;
$vfin=0;
if(!empty ($ds25 )){
	$contarn=count($ds25 );
	for($i=0;$i<$contarn;$i++){
		$vfin=$vfin+$ds25[$i][5];

	}

}

return $vfin;
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
}
function verificar_prenomina_cero($idpren)
{
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT COUNT(d.id) FROM rh_prenomina_detalle AS d  WHERE d.idmaestro=$idpren AND d.valor>0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsreg = array();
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
                        $dsreg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsreg = false;
          $dsreg_erro = $this->Db->ErrorMsg();
      } 
;
$reg=$dsreg[0][0];

if($reg == 0){
	 
      $nm_select = "SELECT COUNT(d.id) FROM rh_prenomina_detalle AS d  WHERE d.idmaestro=$idpren AND d.id_novedad = 43"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsvac = array();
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
                        $dsvac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsvac = false;
          $dsvac_erro = $this->Db->ErrorMsg();
      } 
;
		$nov_vac=$dsvac[0][0];	
	if($nov_vac == 0){
		
     $nm_select = "DELETE FROM rh_prenomina_detalle where idmaestro=$idpren"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
		
     $nm_select = "DELETE FROM rh_prenomina_maestro where id_t=$idpren"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
$_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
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
                  $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['blank_procesar_prenomna_empleado'][substr($val, 1, -1)];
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_procesar_prenomna_empleado']['iframe_print']) && $_SESSION['sc_session'][$this->Ini->sc_page]['blank_procesar_prenomna_empleado']['iframe_print'] )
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
   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_procesar_prenomna_empleado($nmgp_val);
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
            nm_limpa_str_blank_procesar_prenomna_empleado($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_procesar_prenomna_empleado") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_procesar_prenomna_empleado']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_procesar_prenomna_empleado";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_procesar_prenomna_empleado' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_procesar_prenomna_empleado' == $sReferer || 'blank_procesar_prenomna_empleado_' == substr($sReferer, 0, 33))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_procesar_prenomna_empleado')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_procesar_prenomna_empleado']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_procesar_prenomna_empleado_erro.php");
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
                nm_limpa_str_blank_procesar_prenomna_empleado($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_procesar_prenomna_empleado = new blank_procesar_prenomna_empleado_apl();
   $contr_blank_procesar_prenomna_empleado->controle();
//
   function nm_limpa_str_blank_procesar_prenomna_empleado(&$str)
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

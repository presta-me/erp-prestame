<?php
   include_once('blank_rh_nominas_mensual_dian_service_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_rh_nominas_mensual_dian_service_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_rh_nominas_mensual_dian_service"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "deiverjulio"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20210917"; 
      $this->nm_hr_criacao   = "183156"; 
      $this->nm_autor_alt    = "admin"; 
      $this->nm_dt_ult_alt   = "20240618"; 
      $this->nm_hr_ult_alt   = "173126"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_rh_nominas_mensual_dian_service';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['actual_lang']) || $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['actual_lang'] = $this->str_lang;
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
          include_once("blank_rh_nominas_mensual_dian_service_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_rh_nominas_mensual_dian_service"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_rh_nominas_mensual_dian_service"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_rh_nominas_mensual_dian_service_erro.class.php"); 
      $this->Erro = new blank_rh_nominas_mensual_dian_service_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_rh_nominas_mensual_dian_service'); 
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
      if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcXGDQFGD1BeHQJeDMvsVcXKH5FqVoBiHQBiZSB/HIBOV5X7HgBOHEJqDWFqHMFaHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoF7HQBiZkBiDSNOHQraHgBOHENiH5FGDoJeHQFYDuBOZ1BYHuraDMrYZSNiH5XCVoBiDcNmVIraZ1rYHQraDMvCVkJqH5F/HMFaHQFYDQBOZ1BYHuXGHgvOVcFeDuX7HIJsDcFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNmDuBqDSN7HuBqDMBYVcXKH5B3VEX7DcFYZ1FUZ1vOZMBOHgBeZSJ3DWX7HIJeHQNwZ9JeZ1zGVWBqDMrYVIB/DWFYHIBiHQBqZ1FUZ1rYHQBiDMvCHENiDWF/HMJsDcBiZ9JeD1BeD5rqHuvmVcBOH5B7VoBqHQXOZ1BiDSNOHuBODMvCHArsDWFqHIJeDcXGZ9JeZ1BYHQBODMvmV9FeDuX7HMFUHQXGZkFUZ1rYHQBqHgrKVkJqH5F/HIFGHQNmZ9JeZ1BYHQrqDMBOVcXKDWFYHIBiHQNmVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNwDuBqDSN7HQJwDMNOVcB/HEFYVoBiHQXGZ1FUZ1rYHuFGHgBODkB/H5FYDoJsHQXsZ9rqZ1BYHuBqDMrYZSNiDuX7HMXGDcFYVIJwZ1rYD5JwHgBeHArsH5F/HIX7HQFYDQBOD1BeD5rqHuvmVcBOH5B7VoBqHQXOZkBiDSvmZMBOHgNOVkJqHEB3ZuBOHQBiZ9JeZ1BYHQrqDMzGVIBsHEX7HMBOHQXOVIraZ1vOD5XGHgNKDkB/DuFaHIFGHQXODuBOZ1BYHQBOHgvOVcBUH5B7VENUHQNwZkFUD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuzGVcFKDWFaVENUD9JmZ1X7Z1BeHQX7HgBYDkFeV5FaHMJsD9NwH9X7Z1rwD5XGHuzGVIBODWFaDoXGDcBwZ1FGHANOV5JeDEBOHEFiDWFqDoXGHQXGZSBiZ1N7D5JwHuBYVcFeV5FYVoB/D9JmH9B/D1zGD5FaDEvsDkXKHEB7DoB/D9NmZSFGHIrwVWXGHuzGVIBOV5X7VoraD9BiZ1FUZ1BeD5JeDMBYZSJGDWr/VoXGD9NwDQJwD1veV5FGHgvsVcFCH5FqDoraHQFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuvmVcFKV5X7VoFGD9BiZ1X7Z1BeZMB/DMzGHEJGDWr/DoraD9NwDQJwHAveV5BqHuzGDkBODWFYVoX7D9BiZSB/HArYD5XGHgBeHEFiV5B3DoF7D9XsDuFaHAveHuXGHgrwDkB/H5FqDorqD9JmH9FaHIBeZMJeDMvCZSJ3DuFaDoBqD9NwH9FGD1BOV5BODMBYDkB/H5XCHMBiD9BsVIraD1rwV5X7HgBeHEFKV5FaDorqD9XsDQJsHArYD5NUHuvmDkB/V5X7VoX7D9JmZ1X7Z1BeV5FUDEBOZSXeV5FqVoXGD9XsH9X7HArYV5BqHgrYDkBOV5FYDoraD9BsZSFaD1rwZMFaDMBYHEXeDuFYDoFUDcBwDQJsDSBYV5FUHuNOVIB/V5X7VoFGDcJUZ1FaHAN7ZMBqDEBeHEXeH5FYVoB/HQXGH9FGHAveD5BOHuzGVcFeDWXCDoJsDcBwH9B/Z1rYHQJwHgBeHEFiV5B3DoF7D9XsDuFaHAveV5BqHgvsVcB/DWB3VorqHQBiH9BqHIveD5JwDEvsZSXeHEXKZuBODcXGZSBiHAveD5NUHgNKDkBOV5FYHMBiDcJUZ1FaHArKD5BiDMBYVkJGDWr/DoB/D9XsH9FGDSN7D5JwDMvmVcFKV5BmVoBqD9BsZkFGHAvsD5XGHgveHErsDWrGZuFaHQBiDQBqHINaV5BODMvODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBOHEXeDWX7HIJeD9NmDQFaHAN7HuXGHgvOVcB/H5FqHIFGD9BiVINUHIveHQJwDEBODkFeH5FYVoFGHQJKDQFaHArYD5rqHgrKVcBOHEF/VoB/D9BsZSB/D1rKD5XGDEBODkBsDWF/HIBiDcBwDQX7HIBeD5XGHgvsVcBOH5XCVoraHQJmZ1F7Z1vmD5rqDEBOHArCDWBmZuXGHQXGZ9XGHANKVWFU";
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['embutida_init']) 
      {
          if (!isset($_SESSION['nit_emp'])) 
          {
              $this->nm_falta_var .= "nit_emp; ";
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
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_rh_nominas_mensual_dian_service']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_rh_nominas_mensual_dian_service_apl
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

      $this->Ini = new blank_rh_nominas_mensual_dian_service_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_rh_nominas_mensual_dian_service']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_rh_nominas_mensual_dian_service'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_rh_nominas_mensual_dian_service']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_rh_nominas_mensual_dian_service']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_rh_nominas_mensual_dian_service') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_rh_nominas_mensual_dian_service']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_rh_nominas_mensual_dian_service")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_rh_nominas_mensual_dian_service']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_rh_nominas_mensual_dian_service']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_rh_nominas_mensual_dian_service']['exit'];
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
      include_once($this->Ini->path_aplicacao . "blank_rh_nominas_mensual_dian_service_erro.class.php"); 
      $this->Erro      = new blank_rh_nominas_mensual_dian_service_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  $dataRequest = json_decode(file_get_contents("php://input"), true);

switch ($dataRequest["tipo"]) {
	case 'GET_NOMINAS_MENSUALES':
		echo $this->get_nominas_mensuales($dataRequest);
	break;
		
	case 'GET_DETALLE_NOMINAS_MENSUALES':
		echo $this->get_detalle_nominas_mensuales($dataRequest);
	break;
		
	case 'FILTRAR_NOMINAS_ESTADOS':
		echo $this->filtrar_nominas_estados($dataRequest);
	break;
	
	case 'GET_DETALLE_NOMINAS_PAGO':
		echo $this->get_detalle_nominas_pagos($dataRequest);
	break;
		
	case 'SEND_NOMINAS':
		echo $this->send_nominas($dataRequest);
	break;
		
	case 'GET_NOMINAS_ACEPTADAS':
		echo $this->get_notas_nomina($dataRequest);
	break;
		
	case 'GET_NOVEDADES':
		echo $this->get_novedades();
	break;
	case 'GET_DOC_NOMINA':
		echo $this->get_doc_nomina();
	break;
		
	case 'COPIAR_TABLAS_TEMP':
		echo $this->copiar_tablas_temp($dataRequest);
	break;
		
	case 'ELIMINAR_TABLAS_TEMP':
		echo $this->eliminar_tablas_temp($dataRequest);
	break;
		
	case 'ACTUALIZAR_DETALLE_TEMP':
		echo $this->actualizar_detalle_temp($dataRequest);
	break;
		
	case 'GET_CONCEPTO_NOVEDAD':
		echo $this->get_concepto_novedad($dataRequest);
	break;
		
	case 'ELIMINAR_NOTA_REEMPLAZO_NO_ENVIADA':
		echo $this->eliminar_nota_reemplazo_no_enviada($dataRequest);
	break;
		
	case 'Download':
		$docx = $dataRequest["Doc"];
		echo $this->get_doc_nomina(
				[
					"tipo_doc" 	=> 1,
					"doc" 		=> $docx,
					"metodo"	=> 'DescargarPDF'
				]
			);				
	break;
		
	case 'Estado_doc':
		echo $this->get_doc_nomina($dataRequest);				
	break;
}
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off'; 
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
function actualizar_detalle_temp($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$id_t_new = isset($data["nomina_id"]) ? $data["nomina_id"] : 0;

$id_t_old = isset($data["nomina_id_old"]) ? $data["nomina_id_old"] : 0;

$data_deducciones = isset($data["data_deducciones"]) ? $data["data_deducciones"] : [];

$data_devengados = isset($data["data_devengados"]) ? $data["data_devengados"] : [];




     $nm_select = "DELETE FROM rh_prenomina_detalle WHERE idmaestro = $id_t_new"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;


$porcentaje = 0;

foreach($data_devengados as $value){

	 
      $nm_select = "SELECT const_salario FROM rh_novedades WHERE idnovedades= ".$value['novedad_id']." "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_const_salario = array();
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
                        $ds_const_salario[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_const_salario = false;
          $ds_const_salario_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
			SELECT 
				afp_trabajador AS pension  
			FROM 
				rh_tipo_contrato 
			WHERE 
				id = (SELECT tipocont FROM empleados WHERE id_t=(SELECT empleado FROM rh_prenomina_maestro WHERE id_t= $id_t_new ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pension = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pension[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pension = false;
          $ds_pension_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
			SELECT 
				eps_trabajador AS eps  
			FROM 
				rh_tipo_contrato 
			WHERE 
				id = (SELECT tipocont FROM empleados WHERE id_t = (SELECT empleado FROM rh_prenomina_maestro  WHERE id_t= $id_t_new ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_eps = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_eps[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_eps = false;
          $ds_eps_erro = $this->Db->ErrorMsg();
      } 
;

	if($value['novedad_id'] == 3 or $value['novedad_id'] == 4){
		if($value['novedad_id'] == 3){
			$porcentaje= $ds_eps[0][0];
		}else if($value['novedad_id'] == 4){
			$porcentaje= $ds_pension[0][0];
		}else {
			$porcentaje=0;
		}
	}
	
     $nm_select = " 		INSERT INTO rh_prenomina_detalle ( 			idmaestro,  			id_novedad, 								   						 			valor, 			bandera, 			cant_dias, 			cant_horas, 			cant_dias_pend, 			id_novnom, 			base_gravable, 			const_sal, 			porcentaje 		) VALUES ( 			".$id_t_new.", 			".$value['novedad_id'].", 			".$value['devengado'].", 			".$value['bandera'].", 			".$value['dias'].", 			".$value['horas'].", 			0, 			0, 			0, 			".$ds_const_salario[0][0] .", 			$porcentaje 		)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

foreach($data_deducciones as $value){

	 
      $nm_select = "SELECT const_salario FROM rh_novedades  WHERE idnovedades= ".$value['novedad_id']." "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_const_salario = array();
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
                        $ds_const_salario[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_const_salario = false;
          $ds_const_salario_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
			SELECT 
				afp_trabajador AS pension  
			FROM 
				rh_tipo_contrato 
			WHERE 
				id = (SELECT tipocont FROM empleados WHERE id_t=(SELECT empleado FROM rh_prenomina_maestro  WHERE id_t= $id_t_new ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pension = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pension[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pension = false;
          $ds_pension_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "
			SELECT 
				eps_trabajador AS eps  
			FROM 
				rh_tipo_contrato 
			WHERE 
				id = (SELECT tipocont FROM empleados WHERE id_t=(SELECT empleado FROM rh_prenomina_maestro  WHERE id_t= $id_t_new ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_eps = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_eps[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_eps = false;
          $ds_eps_erro = $this->Db->ErrorMsg();
      } 
;

	if($value['novedad_id'] == 3 or $value['novedad_id'] == 4){
		if($value['novedad_id'] == 3){
			$porcentaje= $ds_eps[0][0];
		}else if($value['novedad_id'] == 4){
			$porcentaje= $ds_pension[0][0];
		}else {
			$porcentaje=0;
		}
	}
	
     $nm_select = " 		INSERT INTO rh_prenomina_detalle( 				idmaestro,  				id_novedad, 						 				valor, 				bandera, 				cant_dias, 				cant_horas, 				cant_dias_pend, 				id_novnom, 				base_gravable, 				const_sal, 				porcentaje 				)  		VALUES ( 			$id_t_new , 			".$value['novedad_id'].", 			".$value['deducciones'].", 			".$value['bandera'].", 			".$value['dias'].", 			".$value['horas'].", 			0, 			0, 			0, 			".$ds_const_salario[0][0] .", 			$porcentaje 	)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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



     $nm_select = "        UPDATE rh_prenomina_maestro SET  		total_pagado = (SELECT ROUND(COALESCE(SUM(`valor`),0),2) FROM rh_prenomina_detalle WHERE idmaestro = $id_t_new AND bandera = 1 AND id_novedad NOT IN (7,8,10)), `total_descontado`=(SELECT ROUND(COALESCE(SUM(`valor`),0),2) FROM rh_prenomina_detalle WHERE idmaestro = $id_t_new AND bandera = 2), ibc=(SELECT ROUND(COALESCE(SUM(`valor`),0),2) FROM rh_prenomina_detalle WHERE idmaestro = $id_t_new AND const_sal= 1), sueldo1 = (select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro`= $id_t_new and const_sal= 1),  dias_laborados = (select ROUND(COALESCE(SUM(`cant_dias`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad = 1), auxilio_transporte=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and bandera = 1 and id_novedad = 2), labor_suplementaria=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and cant_horas >0),  inca=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad = 28), dias_vacaciones=(select ROUND(COALESCE(SUM(`cant_dias`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad = 43), pago_prima=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and bandera = 1 and id_novedad = 7), pago_cesantias=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and bandera = 1 and id_novedad = 8), dias_licremunerada=(select ROUND(COALESCE(SUM(`cant_dias`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad IN (SELECT idnovedades FROM rh_novedades WHERE con_dian in (25,26) )), dias_licnoremuneradas=(select ROUND(COALESCE(SUM(`cant_dias`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad IN (SELECT idnovedades FROM rh_novedades WHERE con_dian in (27) )), dias_incapacidad=(select ROUND(COALESCE(SUM(`cant_dias`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad = 28), pago_no_salarial=(select COALESCE(sum(valor),0) from rh_prenomina_detalle  where idmaestro=$id_t_new  and const_sal=2 and bandera=1 and id_novedad NOT IN (7,8,10)), pago_int_cesa=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle  where `idmaestro` = $id_t_new and bandera = 1 and id_novedad = 10), dias_cesantias=(select ROUND(COALESCE(SUM(`cant_dias`),0),2) from rh_prenomina_detalle where `idmaestro` = $id_t_new and id_novedad = 8), estado_nel = 4, pre_reemplazada = $id_t_old WHERE  	id_t = $id_t_new"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;



return json_encode("ok");
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function copiar_tablas_temp($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$id_t = isset($data["id_t"]) ? $data["id_t"] : 0;




$query1 = "
	SELECT  
		`idpago`,  
		`total_pagado`,  
		`total_descontado`,  
		`ibc`,  
		`sueldo1`,  
		`dias_laborados`,  
		`pagada`,  
		`auxilio_transporte`,  
		`labor_suplementaria`,  
		`fecha_final`,  
		`ent_arl`,  
		`ent_eps`,  
		`ent_pen`,  
		`ent_caja`, 
		`inca`,  
		`vacasperiodo`,  
		`provision_salud`, 
		`provision_pension`,  
		`provision_fondo_soli`,  
		`provision_lic`,  
		`dias_vacaciones`,  
		`pago_prima`,  
		`pago_cesantias`,  
		`dias_licremunerada`,  
		`dias_licnoremuneradas`,  
		`dias_incapacidad`,  
		`pago_no_salarial`,  
		`pago_int_cesa`,  
		`vacas_compensadas`,  
		`dias_cesantias`,  
		`dia_sueldo_nominal`,  
		`idcausa`,  
		`fecha_cesantia`,  
		`pagar_auxilio`,  
		`metodo_pago`,  
		`idpagonomina`,  
		`contratotipo`,  
		`tiporiesgo`,  
		`sueldo_actual`,  
		`estado_nel`,  
		`pre_reemplazada`, 
		`fecha_ingreso`,  
		`contrato_dian`,  
		`tipo_minsalud`,  
		`multisede`,  
		`pila_operador`,  
		`porcion_bono`,
		empleado,
		cargo_empleado
	FROM 
		rh_prenomina_maestro 
	WHERE 
		id_t = $id_t ";

 
      $nm_select = $query1; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maestro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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


foreach($ds_maestro  as $value){
	
	$sql_insert1 = "
	INSERT INTO rh_prenomina_maestro 
	(
		`idpago`,  
		`total_pagado`,  
		`total_descontado`,  
		`ibc`,  
		`sueldo1`,  
		`dias_laborados`,  
		`pagada`,  
		`auxilio_transporte`,  
		`labor_suplementaria`,  
		`fecha_final`,  
		`ent_arl`,  
		`ent_eps`,  
		`ent_pen`,  
		`ent_caja`, 
		`inca`,  
		`vacasperiodo`,  
		`provision_salud`, 
		`provision_pension`,  
		`provision_fondo_soli`,  
		`provision_lic`,  
		`dias_vacaciones`,  
		`pago_prima`,  
		`pago_cesantias`,  
		`dias_licremunerada`,  
		`dias_licnoremuneradas`,  
		`dias_incapacidad`,  
		`pago_no_salarial`,  
		`pago_int_cesa`,  
		`vacas_compensadas`,  
		`dias_cesantias`,  
		`dia_sueldo_nominal`,  
		`idcausa`,  
		`fecha_cesantia`,  
		`pagar_auxilio`,  
		`metodo_pago`,  
		`idpagonomina`,  
		`contratotipo`,  
		`tiporiesgo`,  
		`sueldo_actual`,  
		`estado_nel`,  
		`pre_reemplazada`, 
		`fecha_ingreso`,  
		`contrato_dian`,  
		`tipo_minsalud`,  
		`multisede`,  
		`pila_operador`,  
		`porcion_bono`,
		empleado,
		cargo_empleado
	) 
	VALUES (
		'".$value[0]."',
		'".$value[1]."',
		'".$value[2]."',
		'".$value[3]."',
		'".$value[4]."',
		'".$value[5]."',
		'".$value[6]."',
		'".$value[7]."',
		'".$value[8]."',
		'".$value[9]."',
		'".$value[10]."',
		'".$value[11]."',
		'".$value[12]."',
		'".$value[13]."',
		'".$value[14]."',
		'".$value[15]."',
		'".$value[16]."',
		'".$value[17]."',
		'".$value[18]."',
		'".$value[19]."',
		'".$value[20]."',
		'".$value[21]."',
		'".$value[22]."',
		'".$value[23]."',
		'".$value[24]."',
		'".$value[25]."',
		'".$value[26]."',
		'".$value[27]."',
		'".$value[28]."',
		'".$value[29]."',
		'".$value[30]."',
		'".$value[31]."',
		'".$value[32]."',
		'".$value[33]."',
		'".$value[34]."',
		'".$value[35]."',
		'".$value[36]."',
		'".$value[37]."',
		'".$value[38]."',
		0,
		'".$value[40]."',
		'".$value[41]."',
		'".$value[42]."',
		'".$value[43]."',
		'".$value[44]."',
		'".$value[45]."',
		'".$value[46]."',
		'".$value[47]."',
		'".$value[48]."'
	)";
	
	
     $nm_select = $sql_insert1; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ultimo_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ultimo_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ultimo_id = false;
          $ds_ultimo_id_erro = $this->Db->ErrorMsg();
      } 
;

$id_maestro = $ds_ultimo_id[0][0];

$query = "
	SELECT 
		id_novedad,
		valor,
		bandera,
		cant_dias,
		cant_horas,
		cant_dias_pend,
		id_novnom,
		base_gravable,
		const_sal,
		porcentaje 
	FROM 
		rh_prenomina_detalle 
	WHERE 
		idmaestro = $id_t";

 
      $nm_select = $query; 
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


foreach($ds_detalle  as $value){
	
	$sql_insert = "
	INSERT INTO rh_prenomina_detalle 
	(
		idmaestro,
		id_novedad,
		valor,
		bandera,
		cant_dias,
		cant_horas,
		cant_dias_pend,
		id_novnom,
		base_gravable,
		const_sal,
		porcentaje
	) 
	VALUES (
		'".$id_maestro."',
		'".$value[0]."',
		'".$value[1]."',
		'".$value[2]."',
		'".$value[3]."',
		'".$value[4]."',
		'".$value[5]."',
		'".$value[6]."',
		'".$value[7]."',
		'".$value[8]."',
		'".$value[9]."'
	)";
	
	
     $nm_select = $sql_insert; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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




return json_encode(["data" => $id_maestro], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function deduccion($iden_prenomina, $idemp, $tipo_api)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT 
	sum(v.valor) AS amount,     
	(SELECT nombre FROM rh_novedades WHERE idnovedades = v.id_novedad) AS description,
	(v.porcentaje) AS percentage,
	(0) AS private_sanction,
	(0) AS public_sanction,
	(SELECT if($tipo_api = 2,descripcion,nov_factory) from rh_novedades_dian where id =(SELECT con_dian FROM rh_novedades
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

 
      $nm_select = "SELECT v.eps_trabajador, v.afp_trabajador FROM rh_tipo_contrato AS v  
WHERE v.id = (SELECT tipocont FROM empleados WHERE id_t=$idemp)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dxemp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dxemp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dxemp = false;
          $dxemp_erro = $this->Db->ErrorMsg();
      } 
;

$prx_salud 	= (!empty($dxemp )) ? $dxemp[0][0] : 0.00;
$prx_pension= (!empty($dxemp )) ? $dxemp[0][1] : 0.00;

$v_salud = 0;
$v_pension = 0;

$deductions = [];
if(!empty($dsem )){
	
	$otrasded = [];
	$otrd = [];
	$otrlib = [];
	$otrsan = [];
	$otrpgt = [];
	$otrant = [];
	$otrpen = [];	
	$otrsal = [];	
	$otrsin = [];	
	
	foreach($dsem  as $vlr){
		
		if($tipo_api == 2){
		
			if($vlr[6] >= 34 and $vlr[6]<=38){
				if($vlr[6] == 34){$v_salud = 1;}
				if($vlr[6] == 35){$v_pension = 1;}
				$deduction = [
					"amount"            => round($vlr[0],2),
					"percentage"        => round($vlr[2],2),
					"code"              => $vlr[5]
				];
			}

			if($vlr[6] >= 39 and $vlr[6]<=49){
				$deduction = [
					"amount"      => round($vlr[0],2),
					"code"        => $vlr[5]
				];
			}

			if($vlr[6] == 50){
				$deduction = [
					"code"              => $vlr[5]
				];

				if($vlr[3] > 0){
					$accrual["private-sanction"] = round($vlr[3],2);
				}else{
					$accrual["public-sanction"] = round($vlr[4],2);
				}
			}

			if($vlr[6] >= 51 and $vlr[6]<=52){
				$deduction = [
					"amount"            => round($vlr[0],2),
					"description"       => $vlr[1],
					"code"              => $vlr[5]
				];
			}
			array_push($deductions, $deduction); 
		}
		if($tipo_api == 1){
		
			$deduc = ['afc','cooperativa','deuda','educacion','embargoFiscal','pensionVoluntaria','planComplementarios',
					  'reintegro','retencionFuente'];

			if(in_array($vlr[5],$deduc)){
				$deductions[$vlr[5]] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'anticipos'){
				array_push($otrant,['montoanticipo' => number_format($vlr[0],2,'.','')]);
			}

			if($vlr[5] == 'fondosPensiones'){	
				if($vlr[5] == 'fondosPensiones'){$v_pension = 1;}
				array_push($otrpen,[ 
					'deduccion' => number_format($vlr[0],2,'.',''),
					'porcentaje' => number_format($vlr[2],2,'.','')
				]);
			}
			
			if($vlr[5] == 'salud'){	
				if($vlr[5] == 'salud'){$v_salud = 1;}
				array_push($otrsal,[ 
					'deduccion' => number_format($vlr[0],2,'.',''),
					'porcentaje' => number_format($vlr[2],2,'.','')
				]);
			}
			
			if($vlr[5] == 'sindicatos'){	
				array_push($otrsin,[ 
					'deduccion' => number_format($vlr[0],2,'.',''),
					'porcentaje' => number_format($vlr[2],2,'.','')
				]);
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
				array_push($otrpgt,[ 
					'montopagotercero' => number_format($vlr[0],2,'.','')
				]);
			}

			if($vlr[5] == 'libranzas'){
				array_push($otrlib,[ 
					'descripcion' => strval($vlr[1]),
					'deduccion' => number_format($vlr[0],2,'.','')
				]);
			}
			
			if($vlr[5] == 'sancion'){
				array_push($otrsan,[ 
					'sancionPublic' => number_format($vlr[4],2,'.',''),
					'sancionPriv' => number_format($vlr[3],2,'.','')			
				]);
			}
		} 
		if($tipo_api == 3){

			if($vlr[5] == 'pensionVoluntaria'){
				$deductions["voluntary_pension"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'afc'){
				$deductions["afc"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'retencionFuente'){
				$deductions["withholding_source"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'cooperativa'){
				$deductions["cooperative"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'embargoFiscal'){
				$deductions["tax_lien"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'planComplementarios'){
				$deductions["complementary_plans"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'educacion'){
				$deductions["education"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'deuda'){
				$deductions["debt"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'reintegro'){
				$deductions["refund"] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'anticipos'){
				array_push($otrant,[
					'payment' => number_format($vlr[0],2,'.','')
				]);
			}

			if($vlr[5] == 'fondosPensiones'){
				if($vlr[5] == 'fondosPensiones'){$v_pension = 1;}

				$deductions["pension_fund"] = [
					"percentage" => number_format($vlr[2],2,'.',''),
					"payment" => number_format($vlr[0],2,'.','')
				];
			}
			
			if($vlr[5] == 'salud'){	
				if($vlr[5] == 'salud'){$v_salud = 1;}

				$deductions["health"] = [
					"percentage" => number_format($vlr[2],2,'.',''),
					"payment" => number_format($vlr[0],2,'.','')
				];
			}

			if($vlr[5] == 'pagosTerceros'){
				array_push($otrpgt,[ 
					"payment" => number_format($vlr[0],2,'.','')
				]);
			}

			if($vlr[5] == 'otrasDeducciones'){
				array_push($otrasded, [
					'payment' => number_format($vlr[0],2,'.','')
				]);
			}

			if($vlr[5] == 'libranzas'){
				array_push($otrlib,[ 
					'description' => strval($vlr[1]),
					'payment' => number_format($vlr[0],2,'.','')
				]);
			}

			if($vlr[5] == 'sancion'){

				array_push($otrsan,[ 
					'payment_public' => number_format($vlr[4],2,'.',''),
					'payment_private' => number_format($vlr[3],2,'.','')			
				]);
			}

			if($vlr[5] == 'sindicatos'){
				array_push($otrsin,[ 
					'payment' => number_format($vlr[0],2,'.',''),
					'percentage' => number_format($vlr[2],2,'.','')
				]);
			}

			if($vlr[5] == 'fondosSP' or $vlr[5] == 'fondosSP-SUB'){
				if($vlr[5] == 'fondosSP-SUB'){
					$otrd = [
						'payment_subsistence' => number_format($vlr[0],2,'.',''),
						'percentage_subsistence' => number_format($vlr[2],2,'.','')
					];
				}else{
					$otrd = [
						'payment' => number_format($vlr[0],2,'.',''),		  
						'percentage' => number_format($vlr[2],2,'.','')
					];
				}
			}
		} 
	}
	
	if($tipo_api == 1){
		if(count($otrasded) > 0){						   
			$deductions['otrasDeducciones'] = $otrasded;
		}

		if(count($otrd) > 0){						   
			$deductions['fondosSP'] = $otrd;
		}

		if(count($otrlib) > 0){						   
			$deductions['libranzas'] = $otrlib;
		}

		if(count($otrsan) > 0){						   
			$deductions['sancion'] = $otrsan;
		}

		if(count($otrpgt) > 0){						   
			$deductions['pagosTerceros'] = $otrpgt;
		}

		if(count($otrant) > 0){						   
			$deductions['anticiposNom'] = $otrant;
		}

		if(count($otrpen) > 0){						   
			$deductions['fondosPensiones'] = $otrpen;
		}

		if(count($otrsal) > 0){						   
			$deductions['salud'] = $otrsal;
		}

		if(count($otrsin) > 0){						   
			$deductions['sindicatos'] = $otrsin;
		}
		if($v_salud == 0){
			$deductions['salud'] = [[ 
				'deduccion' => number_format(0,2,'.',''),
				'porcentaje' => number_format($prx_salud,2,'.','')
			]];
		}

		if($v_pension == 0){
			$deductions['fondosPensiones'] = [[ 
				'deduccion' => number_format(0,2,'.',''),
				'porcentaje' => number_format($prx_pension,2,'.','')
			]];
		}
	}
	
	if($tipo_api == 3){

		if(count($otrasded) > 0){						   
			$deductions['other_deductions'] = $otrasded;
		}
			
		if(count($otrd) > 0){						   
			$deductions['pension_security_fund'] = $otrd;
		}
		
		if(count($otrlib) > 0){						   
			$deductions['libranzas'] = $otrlib;
		}
		
		if(count($otrsan) > 0){						   
			$deductions['sanctions'] = $otrsan;
		}
		
		if(count($otrpgt) > 0){						   
			$deductions['third_party_payments'] = $otrpgt;
		}
		
		if(count($otrant) > 0){						   
			$deductions['advances'] = $otrant;
		}
		
		if(count($otrsin) > 0){						   
			$deductions['trade_unions'] = $otrsin;
		}

		if($v_salud == 0){

			$deductions["health"] = [
				"percentage" => number_format($prx_salud,2,'.',''),
				"payment" => number_format(0,2,'.','')
			];
		}

		if($v_pension == 0){
			$deductions['pension_fund'] = [ 
				'payment' => number_format(0,2,'.',''),
				'percentage' => number_format($prx_pension,2,'.','')
			];
		}
	}
}



return $deductions;
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function devengado($iden_prenomina, $tipo_api)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

 
      $nm_select = "
	SELECT 
		v.porcentaje AS percentage,
		(SELECT n.inca_tipo FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS medical_leave_type,
		(SELECT n.fecha_fin FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS final_date,
		(SELECT n.fecha_inicio FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS initial_date,
		sum(v.cant_horas) AS hours,
		(SELECT n.hora_fin FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS final_time,
		(SELECT n.hora_inicio FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS initial_time,
		0 AS estraordinaty_compensation,
		0 AS ordinary_compensation,
		sum(v.cant_dias) AS days,
		if(v.const_sal=1,SUM(v.valor),0) AS amount,
		if(v.const_sal=2,SUM(v.valor),0) AS amount_ns,
		(SELECT if($tipo_api = 2,descripcion,nov_factory) from rh_novedades_dian where id =(SELECT con_dian FROM rh_novedades
		WHERE idnovedades = v.id_novedad)) AS coded,
		sum(0) AS cesantias_interest,
		(SELECT nombre FROM rh_novedades WHERE idnovedades = v.id_novedad) AS description,
		(SELECT con_dian FROM rh_novedades WHERE idnovedades = v.id_novedad) as idnovdian,
		(SELECT rf.factor FROM rh_novedades rn join rh_parafiscales rf on (rn.factor__multiplicador=rf.id_para) 
		WHERE idnovedades = v.id_novedad) as prx,
		v.id_novedad
	FROM 
		rh_prenomina_detalle AS v
	WHERE 
		v.idmaestro in ($iden_prenomina) AND 
		v.bandera = 1  
	GROUP BY v.id_novedad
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
	
	$otrant = [];
	$otrpgt = [];
	$otraux = [];
	$otrprm = [];
	$otrbnf = [];
	$otrcms = [];
	$otrcpt = [];
	$otrinc = [];
	
	$cestia = 0;
	$inttia = 0;
	$prctia = 0;
	
	$prmsl = 0;
	$prmns = 0;
	$prmct = 0;

	foreach($dsem  as $vlr){
		
		if($tipo_api == 2){
			if($vlr[15] == 2 OR ($vlr[15] >=7 AND $vlr[15]<=15)){
				$accrual = [
					"code"   => $vlr[12],
				];
				
				if($vlr[10] > 0){
					$accrual["amount"] = round(($vlr[10]),2);
				}else{
					$accrual["amount-ns"] = round(($vlr[11]),2);
				}
			}
			
			if($vlr[15] == 14){
				$accrual = [
					"code"   => $vlr[12],
					"amount" => round(($vlr[11]),2)
				];
			}
			
			if($vlr[15] == 1 OR ($vlr[15] >=3 AND $vlr[15]<=6 )){
				$accrual = [
					"code"   => $vlr[12]	
				];
				if($vlr[10] > 0){
					$accrual["amount"] = round(($vlr[10]),2);
				}else{
					$accrual["amount-ns"] = round(($vlr[11]),2);
				}		                 
			}
			if($vlr[15] >=18 AND $vlr[15]<=24){
				$accrual = [
					"code"   => $vlr[12],
					"amount" => round(($vlr[10]),2),
					"hours"  => $vlr[4]
				];
			}
			if($vlr[15] ==25 || $vlr[15]==26 || $vlr[15] ==29 || $vlr[15]==30){
				$accrual = [
					"code"   => $vlr[12],
					"amount" => ($vlr[10] > 0) ?  round(($vlr[10]),2) : round(($vlr[11]),2) ,
					"days"   => (int)$vlr[9]
				];
			}
			
			if($vlr[15] ==27 || $vlr[15]==28){
				$accrual = [
					"code" => $vlr[12],
					"days" => (int)$vlr[9]
				];
			}
			if($vlr[15] ==53){
				$accrual = [
					"code"   => $vlr[12],
					"amount" => round(($vlr[10]),2),
					"days"   => (int)$vlr[9]
				];

			}
			
			if($vlr[15] ==17){
				$accrual = [
					"code" => $vlr[12],
					"days" => (int)$vlr[9]
				];
				if($vlr[10] > 0){
					$accrual["amount"] = round(($vlr[10]),2);
				}else{
					$accrual["amount-ns"] = round(($vlr[11]),2);
				}
			}

			if($vlr[15] == 31){
				$cestia += ($vlr[17] == 8)  ? $vlr[11] : 0;
				$inttia += ($vlr[17] == 10) ? $vlr[11] : 0;
				$prctia += ($vlr[17] == 10) ? $vlr[0] : 0;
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
					"code"               => $vlr[12],
					"amount"             => round(($vlr[10]),2),
					"days"               => (int)$vlr[9],
					"medical-leave-type" => $tipo_incapacidad
				];
			}

			if($vlr[15] ==16 ){
				$accrual = [
					"code"        => $vlr[12],
					"amount"      => ($vlr[10] > 0) ? round(($vlr[10]),2) : '',
					"amount-ns"   => round(($vlr[11]),2),
					"description" => $vlr[14]  
				];
			}
			
			if($vlr[15] != 31){
				array_push($accruals, $accrual); 
			}
		}
		
		if($tipo_api == 1){
		
			$deven = ['apoyoSost','bonifRetiro','dotacion','indemnizacion','reintegro','teletrabajo'];

			if(in_array($vlr[12],$deven)){
				$accruals[$vlr[12]] = number_format($vlr[10],2,'.','');
			}
			
			if($vlr[12] == 'basico'){
				$accruals[$vlr[12]] = [[ 
					'diasTrabajados' 	=> strval((int)$vlr[9]),
					'sueldoTrabajado' 	=> number_format($vlr[10],2,'.','')
				]];	
			}
			
			if($vlr[12] == 'cesantias'){
				$cestia += ($vlr[17] == 8)  ? $vlr[11] : 0;
				$inttia += ($vlr[17] == 10) ? $vlr[11] : 0;
				$prctia += ($vlr[17] == 10) ? $vlr[0] : 0;
			}
			
			if($vlr[15] == 2){
				$accruals['transporte'] = [[ 
					'auxilioTransporte' => number_format($vlr[10],2,'.','')
				]];
			}
			
			if($vlr[12] == 'huelgasLegales'){
				$accruals[$vlr[12]] = [[ 
					'cantidad' 	=> strval((int)$vlr[9])
				]];	
			}
			
			if($vlr[12] == 'compensaciones'){
				$accruals[$vlr[12]] = [[ 
					'compensacionE'  => strval(round($vlr[7],2)),
					'compensacionO'  => strval(round($vlr[8],2))
				]];
			}
			
			if($vlr[12] == 'anticipos'){
				array_push($otrant,[ 
					'montoanticipo' => number_format($vlr[10],2,'.','')
				]);
			}
			
			if($vlr[12] == 'pagosTerceros'){
				array_push($otrpgt,[ 
					'montopagotercero' => number_format($vlr[10],2,'.','')
				]);
			}
			
			if($vlr[12] == 'auxilios'){
				
				if($vlr[10] > 0){
					array_push($otraux,[ 
						'auxilioS'   => number_format($vlr[10],2,'.','')
					]);
				}else{
					array_push($otraux,[ 
						'auxilioNS'  => number_format($vlr[11],2,'.','')
					]);
				}
			}	
			
			if($vlr[12] == 'primas'){
				
				$prmct += $vlr[9];
				
				if($vlr[10] > 0){
					$prmsl += $vlr[10];
				}else{
					$prmns += $vlr[11];
				}
			}
			
			if($vlr[12] == 'bonificaciones'){
				
				if($vlr[10] > 0){
					array_push($otrbnf,[ 
						'bonificacionS'   => number_format($vlr[10],2,'.','')
					]);
				}else{
					array_push($otrbnf,[ 	
						'bonificacionNS'  => number_format($vlr[11],2,'.','')
					]);
				}
			}
			
			if($vlr[12] == 'comisiones'){
				array_push($otrcms,[ 
					'montocomision' => number_format($vlr[10],2,'.','')
				]);	
			}
			
			if($vlr[12] == 'otrosConceptos'){
				
				if($vlr[10] > 0){
					array_push($otrcpt,[ 
						'conceptoS'   			=> number_format($vlr[10],2,'.',''),
						'descripcionConcepto'  	=> strval($vlr[14]) 
					]);	
				}else{
					array_push($otrcpt,[ 
						'conceptoNS'  			=> number_format($vlr[11],2,'.',''),
						'descripcionConcepto'  	=> strval($vlr[14]) 
					]);	
				}
			}
			
			if($vlr[12] == 'bonoEPCTVs'){
				if($vlr[15] == 5){
					if($vlr[10] > 0){
						array_push($otrd,[ 
							'pagoS'   => number_format($vlr[10],2,'.','')
						]);	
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
			
			if($vlr[15] >=18 and $vlr[15]<=24){
				$asb = strval(intval(str_replace("horasExtras-","",$vlr[12])) - 1);
				array_push($otrh,[
					'cantidad' => strval($vlr[4]),
				  	'pago' => number_format($vlr[10],2,'.',''),
				  	'tipoHorasExtra' => strval($asb), 
				  	'porcentaje' => strval($vlr[16])
				 ]);	
			}
			
			if($vlr[15] >=25 and $vlr[15]<=27){
				$otrl[$vlr[12]] = [[ 
					'cantidad'  => strval($vlr[9]),
					'pago'  	=> number_format($vlr[10],2,'.','')
				]];
			}
			
			if($vlr[15] >=29 and $vlr[15]<=30){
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
				array_push($otrinc,[ 
					'cantidad'	=> strval($vlr[9]),
					'pago'  	=> number_format($vlr[10],2,'.',''),
					'tipo' 		=> strval($vlr[1])
				]);
			}
		}
		
		if($tipo_api == 3){
			if($vlr[15] == 2){
				$accruals['transports'] = [
					[
						'transportation_assistance' => number_format($vlr[10],2,'.','')
					]
				];
			}

			if($vlr[15] == 1){
				if($vlr[10] > 0){
					$accruals['transports'] = [
						[
							'viatic' => number_format($vlr[10],2,'.','')
						]
					];
				}else{
					$accruals['transports'] = [
						[
							'non_salary_viatic' => number_format($vlr[11],2,'.','')
						]
					];
				}
			}
			
			if($vlr[12] == 'reintegro'){
				$accruals["refund"] = number_format($vlr[10],2,'.','');
			}

			if($vlr[12] == 'apoyoSost'){
				$accruals["sustainment_support"] = number_format($vlr[10],2,'.','');
			}

			if($vlr[12] == 'bonifRetiro'){
				$accruals["company_withdrawal_bonus"] = number_format($vlr[10],2,'.','');
			}

			if($vlr[12] == 'dotacion'){
				$accruals["endowment"] = number_format($vlr[10],2,'.','');
			}

			if($vlr[12] == 'indemnizacion'){
				$accruals["compensation"] = number_format($vlr[10],2,'.','');
			}

			if($vlr[12] == 'teletrabajo'){
				$accruals["telecommuting"] = number_format($vlr[10],2,'.','');
			}
			
			if($vlr[12] == 'basico'){
				$accruals["basic"] = [ 
					'worked_days' 	=> strval((int)$vlr[9]),
					'worker_salary' => number_format($vlr[10],2,'.','')
				];	
			}
			
			if($vlr[12] == 'huelgasLegales'){
				$accruals["legal_strikes"] = [[ 
					'quantity' 	=> strval((int)$vlr[9])
				]];	
			}
			
			if($vlr[12] == 'compensaciones'){
				$accruals["compensations"] = [[ 
					'extraordinary' => strval(round($vlr[7],2)),
					'ordinary'  	=> strval(round($vlr[8],2))
				]];
			}
			
			if($vlr[12] == 'anticipos'){
				array_push($otrant,[ 
					'payment' => number_format($vlr[10],2,'.','')
				]);
			}
			
			if($vlr[12] == 'pagosTerceros'){
				array_push($otrpgt,[ 
					'payment' => number_format($vlr[10],2,'.','')
				]);
			}
			
			if($vlr[12] == 'auxilios'){
				
				if($vlr[10] > 0){
					array_push($otraux,[ 
						'payment'   => number_format($vlr[10],2,'.','')
					]);
				}else{
					array_push($otraux,[ 
						'non_salary_payment'  => number_format($vlr[11],2,'.','')
					]);
				}
			}
			
			if($vlr[12] == 'comisiones'){
				array_push($otrcms,[ 
					'payment' => number_format($vlr[10],2,'.','')
				]);	
			}
			
			if($vlr[12] == 'incapacidades'){
				switch($vlr[1]){
					case 1:
						$tipo_incapacidad=1; 
						break;
					case 2:
						$tipo_incapacidad=3; 
						break;
					case 3:
						$tipo_incapacidad=2; 
						break;
				}
				array_push($otrinc,[ 
					'quantity'	=> strval($vlr[9]),
					'payment'  	=> number_format($vlr[10],2,'.',''),
					'type_incapacity_id' => strval($tipo_incapacidad)
				]);
			}
			
			if($vlr[12] == 'otrosConceptos'){
				
				if($vlr[10] > 0){
					array_push($otrcpt,[ 
						'payment'   	=> number_format($vlr[10],2,'.',''),
						'description'  	=> strval($vlr[14]) 
					]);	
				}else{
					array_push($otrcpt,[ 
						'non_salary_payment' => number_format($vlr[11],2,'.',''),
						'description'  	=> strval($vlr[14]) 
					]);	
				}
			}
			
			if($vlr[12] == 'bonificaciones'){
				
				if($vlr[10] > 0){
					array_push($otrbnf,[ 
						'payment'   => number_format($vlr[10],2,'.','')
					]);
				}else{
					array_push($otrbnf,[ 	
						'non_salary_payment'  => number_format($vlr[11],2,'.','')
					]);
				}
			}
			
			if($vlr[12] == 'bonoEPCTVs'){
				if($vlr[15] == 5){
					if($vlr[10] > 0){
						array_push($otrd,[ 
							'payment'   => number_format($vlr[10],2,'.','')
						]);	
					}else{
						array_push($otrd,[
							'non_salary_payment'  => number_format($vlr[11],2,'.','')
						]);
					}
				}else{
					if($vlr[10] > 0){
						array_push($otrd,[
							'salary_food_Payment'   => number_format($vlr[10],2,'.','')
						]);	
					}else{
						array_push($otrd,[ 
							'non_salary_food_payment'  => number_format($vlr[11],2,'.','')
						]);	
					}
				}
			}

			if($vlr[15] >=18 and $vlr[15]<=24){
				if($vlr[15] == 18){
					$accruals['daily_overtime'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}
				if($vlr[15] == 19){
					$accruals['overtime_night_hours'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}
				if($vlr[15] == 20){
					$accruals['hours_night_surcharge'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}
				if($vlr[15] == 21){
					$accruals['sunday_and_holiday_daily_overtime'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}
				if($vlr[15] == 22){
					$accruals['daily_surcharge_hours_on_sundays_and_holidays'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}
				if($vlr[15] == 23){
					$accruals['sunday_night_overtime_and_holidays'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}
				if($vlr[15] == 24){
					$accruals['sunday_and_holidays_night_surcharge_hours'] = [[
						'quantity' => strval($vlr[4]),
					  	'payment' => number_format($vlr[10],2,'.','')
					]];	
				}	
			}
			
			if($vlr[12] == 'primas'){
				
				$prmct += $vlr[9];
				if($vlr[10] > 0){
					$prmsl += $vlr[10];
				}else{
					$prmns += $vlr[11];
				}
			}
			
			if($vlr[12] == 'cesantias'){
				$cestia += ($vlr[17] == 8)  ? $vlr[11] : 0;
				$inttia += ($vlr[17] == 10) ? $vlr[11] : 0;
				$prctia += ($vlr[17] == 10) ? $vlr[0] : 0;
			}
			
			if($vlr[15] >=25 and $vlr[15]<=27){
				if($vlr[12] == 'licenciaMP'){
					$otrl["maternity_or_paternity_leaves"] = [[ 
						'quantity'  => strval($vlr[9]),
						'payment'  	=> number_format($vlr[10],2,'.','')
					]];
				}

				if($vlr[12] == 'licenciaR'){
					$otrl["permit_or_paid_licenses"] = [[ 
						'quantity'  => strval($vlr[9]),
						'payment'  	=> number_format($vlr[10],2,'.','')
					]];
				}

				if($vlr[12] == 'licenciaNR'){
					$otrl["suspension_or_unpaid_leaves"] = [[ 
						'quantity'  => strval($vlr[9]),
						'payment'  	=> number_format($vlr[10],2,'.','')
					]];
				}
			}
			
			if($vlr[15] >=29 AND $vlr[15]<=30){
				if($vlr[12] == 'vacacionesComunes'){
					$otrv["common"] = [[ 
						'quantity'  => strval($vlr[9]),
						'payment'  	=> number_format($vlr[10],2,'.','')
					]];
				}

				if($vlr[12] == 'vacacionesCompensadas'){
					$otrv["compensated"] = [[ 
						'quantity'  => strval($vlr[9]),
						'payment'  	=> number_format($vlr[11],2,'.','')
					]];
				}
			}
		}
	}
	
	if($tipo_api == 1){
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

		if(count($otrant) > 0 ){
			$accruals['anticiposNom'] = $otrant;
		}
		
		if(count($otrpgt) > 0 ){
			$accruals['pagosTerceros'] = $otrpgt;
		}
		
		if(count($otraux) > 0 ){
			$accruals['auxilios'] = $otraux;
		}

		if(count($otrbnf) > 0 ){
			$accruals['bonificaciones'] = $otrbnf;
		}
		
		if(count($otrcms) > 0 ){
			$accruals['comisiones'] = $otrcms;
		}
		
		if(count($otrcpt) > 0 ){
			$accruals['otrosConceptos'] = $otrcpt;
		}
		
		if(count($otrinc) > 0 ){
			$accruals['incapacidades'] = $otrinc;
		}
		
		if(($cestia > 0 or $inttia>0)){
			$accruals['cesantias'] = [[ 
				'pago'  		=> number_format($cestia,2,'.',''),
				'pagoIntereses' => number_format($inttia,2,'.',''),
				'porcentaje'  	=> strval((int)$prctia)
			]];
		}
		
		if(($prmsl + $prmns) > 0 ){
			array_push($otrprm,[ 
					'cantidad' 	=> strval((int)$prmct),
					'pago' 		=> number_format($prmsl,2,'.',''),
					'pagoNS' 	=> number_format($prmns,2,'.','')
			]);
			$accruals['primas'] = $otrprm;
		}
	}
	
	if($tipo_api == 3){
		
		if(count($otrant) > 0){
			$accruals['advances'] = $otrant;
		}
		
		if(count($otrpgt) > 0){
			$accruals['third_party_payments'] = $otrpgt;
		}
		
		if(count($otraux) > 0){
			$accruals['assistances'] = $otraux;
		}
		
		if(count($otrcms) > 0){
			$accruals['commissions'] = $otrcms;
		}
		
		if(count($otrinc) > 0){
			$accruals['incapacities'] = $otrinc;
		}
		
		if(count($otrcpt) > 0){
			$accruals['other_concepts'] = $otrcpt;
		}
		
		if(count($otrbnf) > 0){
			$accruals['bonuses'] = $otrbnf;
		}
		
		if(count($otrd) > 0){						   
			$accruals['vouchers'] = $otrd;
		}
		
		if(($prmsl + $prmns) > 0){
			$accruals['primas'] = [ 
				'quantity' 			=> strval((int)$prmct),
				'payment' 			=> number_format($prmsl,2,'.',''),
				'non_salary_payment'=> number_format($prmns,2,'.','')
			];
		}
		
		if(($cestia > 0 or $inttia>0)){
			$accruals['layoffs'] = [ 
				'payment'  			=> number_format($cestia,2,'.',''),
				'interest_payment' 	=> number_format($inttia,2,'.',''),
				'percentage'  		=> strval((int)$prctia)
			];
		}
		
		if(count($otrl) > 0){						   
			$accruals['licensings'] = $otrl;
		}
		
		if(count($otrv) > 0){						   
			$accruals['vacation'] = $otrv;
		}
	}
	
	if($tipo_api == 2 and ($cestia > 0 or $inttia>0)){
		$accrual = [
			"code"   => 'CESANTIAS',
			"amount" =>  round($cestia,2),
			"cesantias-interest" => round($inttia,2),
			"percentage" => round($prctia,2)
		];
		array_push($accruals, $accrual); 
	}
	
}

return $accruals;
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function eliminar_nota_reemplazo_no_enviada($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$id_t_new = isset($data["nominas"]) ? $data["nominas"] : 0;





$sql_eliminar_maestro="DELETE FROM `rh_prenomina_maestro` WHERE id_t=$id_t_new";

     $nm_select = $sql_eliminar_maestro; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

$sql_eliminar_detalle="DELETE FROM `rh_prenomina_detalle` WHERE idmaestro=$id_t_new";

     $nm_select = $sql_eliminar_detalle; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;


return json_encode("ok");
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function eliminar_tablas_temp($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$id_t = isset($data["id_t"]) ? $data["id_t"] : 0;

$query = "
	DELETE FROM rh_prenomina_maestro WHERE id_t = $id_t
";

$query1 = "
	DELETE FROM rh_prenomina_detalle  WHERE idmaestro = $id_t
";



     $nm_select = $query; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;


     $nm_select = $query1; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

return json_encode("ok");
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function employee($iden_empleado, $metodo_pago, $tip_api, $tip_contrato, $tip_minsalud, $fecini)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
# validar proveedor tecnoologico
 
      $nm_select = "
	SELECT 
		v.segundo_nombre,
		v.segundo_apellido,   
		v.primer_nombre,
		v.primer_apellido,
		TRIM(v.mail),
		(SELECT c.nombre FROM rh_tipo_trabajador as c WHERE c.idtipo = v.tipo_tra_minsalud),
		v.direccion,
		(SELECT SUBSTR(cod_dane_mun, 3, 3) FROM municipio WHERE idmunicipios=v.municipio) as MUN, 
		(SELECT codigo_dane FROM departamento WHERE iddepartamento=v.departamento) as DEP,
		v.tipocont,
		v.id_empleado,
		(SELECT if($tip_api=2,t.cod3,t.cod) FROM tipo_identifica t WHERE t.idtipo_identifica=v.identificatipo), 
		(SELECT actividad FROM rh_act_decreto_2090_2003 WHERE id = v.act_decreto_2090),
		(SELECT descripcion FROM rh_subtipo_min_salud WHERE id=	v.subtipo_minsalud),
		v.Fecha_ing,
		(SELECT descripcion FROM rh_termino_contrato WHERE	id_term = v.termino_contrato),
		v.termino_contrato,
		(SELECT c.cod_dian FROM rh_tipo_trabajador as c WHERE c.idtipo = v.tipo_tra_minsalud),
		v.salario,
		coalesce(v.fechafin,'0000-00-00'),
		(select m.nombre from rh_metodo_pago_emp m where m.id=v.metodo_pago)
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

if(!empty($dsem )){
	
	foreach($dsem  as $vlr){
		$diraux = ["line" => $vlr[6], "city" => $vlr[7], "department" => $vlr[8]];
		
		if($tip_api == 2){
			$employee = [
				"other-names"		=> !empty($vlr[0]) ? $vlr[0] : ".", 
				"second-last-name"  => !empty($vlr[1]) ? $vlr[1] : ".", 
				"first-name"        => $vlr[2], 
				"last-name"         => $vlr[3], 
				"worker-type"       => str_replace(" ","_",$tip_minsalud), 
				"address"           => $diraux,
				"integral-salary"   => ($vlr[9] == 2) ? true : false, 
				"identification"    => $vlr[10], 
				"identification-type" => $vlr[11],
				"payment-means"     => $vlr[20],
				"high-risk"         => ($vlr[12] != "NO_APLICA") ? true : false,
				"sub-code"          => $vlr[13],
				"start-date"        => date("d/m/Y", strtotime($fecini)), 
				"contract-type"     => $tip_contrato,
			]; 
			
			if($vlr[4] != ""){$employee["email"] 		= $vlr[4];}
			if($vlr[19] != '0000-00-00'){$employee["fire-date"] = date("d/m/Y", strtotime($vlr[19]));}	
			
		}
		if($tip_api == 1){
		
			$employee = [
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
			  "tipoContrato" => $tip_contrato,
			  "tipoIdentificacion" => $vlr[11],
			  "tipoTrabajador" => $tip_minsalud
			];
		}		
		
		if($tip_api == 3){
			
			$code_dane_municipio = $vlr[8] . "" . $vlr[7];
			
			$employee = [
				"type_worker_id" => $this->getTypeWorker($tip_minsalud)["id"] ?? 1,
				"subtype_worker_id" => $vlr[13] == "NO_APLICA" ? 1 : 2,
				"high_risk_pension" => $vlr[12] != "NO_APLICA" ? true : false,
				"type_document_identification_id" => $this->type_identifity($vlr[11]),
				"identification_number" => $vlr[10],
				"first_name" => $vlr[2],
				"other_names" => $vlr[0],
				"surname" => $vlr[3],
				"second_surname" => $vlr[1],
				"municipality_id" => $this->getMunicipality($code_dane_municipio)["id"] ?? 429,
				"address" => $vlr[6],
				"integral_salary" => $vlr[9] == 2 ? true : false,
				"type_contract_id" => $tip_contrato,
				"salary" => $vlr[18],
			];
		}
	}
}



return $employee;
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function filtrar_nominas_estados($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$nomina_id = isset($data["nomina_id"]) ? $data["nomina_id"] : 0;

$query_detalle_nomina = "
	SELECT 
      pm.id_t,
	  pm.estado_nel
	FROM 
		rh_prenomina_maestro pm
	WHERE  
		id_t IN ($nomina_id) AND (pm.estado_nel != 2)
	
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
			'estado_nel'        => $value[1],
		];

	}
}

return json_encode(['data' => $nomina_detalle], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_concepto_novedad($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$novedad_id = isset($data["novedad_id"]) ? $data["novedad_id"] : 0;


$query= "
	SELECT nconcepto FROM rh_novedades WHERE idnovedades=$novedad_id
";

 
      $nm_select = $query; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_novedad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_novedad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_novedad = false;
          $ds_novedad_erro = $this->Db->ErrorMsg();
      } 
;

$data = [];

if (!empty($ds_novedad )) {
		$data= [
			'concepto_novedad' => $ds_novedad[0][0],
		];
}

echo json_encode($data,JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_detalle_nominas_mensuales($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$nomina_id = isset($data["nomina_id"]) ? $data["nomina_id"] : 0;

$query_detalle_nomina = "
	SELECT 
      id_t,
		(SELECT 
			CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) 
			FROM empleados e 
			WHERE e.id_t = pm.empleado) as empleado,
			COALESCE(pm.sueldo_actual,0) as salario,
			ROUND(((pm.total_pagado)), 2) AS devengado,
			(pm.total_descontado)*-1 AS deducciones,
			pm.fecha_final AS fecha,
			pm.empleado,
			(SELECT concat(finicial,'-', ffinal) FROM rh_pagos WHERE id_pago=pm.idpago) AS periodo,
			estado_nel,
			dias_laborados as dias,
			CASE
    			WHEN estado_nel =1  THEN 'RECHAZADA'
    			WHEN estado_nel = 2 THEN 'ACEPTADA'
    			WHEN estado_nel = 3 THEN 'N.ELIMINACION'
     			ELSE 'EN PROCESO'
			END,
			pre_reemplazada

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
			'estado_nel'        => $value[8],
			'dias_laborados'    => $value[9],
			'estado'            => $value[10],
			'pre_reemplazada'   => $value[11],
		];

	}
}

return json_encode(['detalle_nomina' => $nomina_detalle], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_detalle_nominas_pagos($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$id_t = isset($data["id_t"]) ? $data["id_t"] : 0;

$empleado_id = isset($data["empleado_id"]) ? $data["empleado_id"] : 0;

$query_detalle_nomina_pago = "

	SELECT 
		n.nombre, 
		if(bandera=1,valor,0) AS devengado, 
		if(bandera=2,valor,0) AS deducciones, 
		idmaestro, 
		(SELECT CONCAT(primer_nombre,'', primer_apellido) 
		FROM 
		empleados WHERE id_t = $empleado_id) as empleado,
		n.idnovedades,
		n.tipo_novedad,
		r.id,
		n.nconcepto,
		r.cant_dias,
		r.cant_horas,
		r.bandera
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
			'devengado' 		=> $value[1], 
			'deducciones' 		=> $value[2], 
			'idmaestro' 		=> $value[3],
			'empleado' 		    => $value[4],
			'id_novedad'        => $value[5],
			'tipo_novedad'      => $value[6],
			'id'                => $value[7],
			'concepto'          => $value[8],
			'dias'         		=> $value[9],
			'horas'         	=> $value[10],
			'bandera'         	=> $value[11],
		];
		
		if ($value[2] > 0) {
			$total_deducciones += $value[2];
		}
		
		if ($value[1] > 0) {
			$total_pagos += $value[1];
		}
	}
	
}

$JSON = [
	
	'detalle_nomina_pago' => $nomina_detalle_pago,
	'total_deducciones'   => number_format($total_deducciones*-1, 2, '.', ','),
	'total_pagos'         => number_format($total_pagos, 2, '.', ','),
	
];

return json_encode($JSON, JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_doc_nomina($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$doc_nom 	=  (isset($data["doc"])) ? $data["doc"] : ""; 
$tipo_doc 	=  (isset($data["tipo_doc"])) ? $data["tipo_doc"] : "";
$idno       =  (isset($data["idnom"])) ? $data["idnom"] : ""; 
$idprexx	=  (isset($data["idpre"])) ? $data["idpre"] : ""; 
$metodo		=  (isset($data["metodo"])) ? $data["metodo"] : ""; 
$eje		=  (isset($data["eje"])) ? $data["eje"] : 0; 

 
      $nm_select = "Select tokenEmp,tokenPass,nomina,emproser from config_facturacion where 1 order by id 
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

$tipo_api = $empser;

$retur = 0;

if($tipo_api == 2){
	
	if($metodo == 'GetDoc'){
	
		$url_ext = 'payroll-entries';
		$url_ext = ($tipo_doc == 2) ? 'payroll-replacements' : $url_ext;
		$url_ext = ($tipo_doc == 3) ? 'payroll-deletions' 	 : $url_ext;

		$PFJ = preg_replace('/[^aA-zZ]+/', '',$doc_nom);
		$NM	 = intval(preg_replace('/[^0-9]+/', '',$doc_nom), 10);

		$url3 = "https://api.dataico.com/direct/payroll-api/$url_ext/$PFJ/$NM";
		$ch   = curl_init($url3);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type:application/json","auth-token:".$tokkpa));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$resultx = curl_exec($ch);
		$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		
		if($eje){return $resultx;}
		$resultx = json_decode($resultx,true);

		if(!empty($resultx) and ($codcurl == 200 or $codcurl == 201)){

			$resultx["response_xml"] = '';
			$resultx["request_xml"]  = '';

			$codx 	= $resultx["number"];
			$cune 	= $resultx["cune"]; 
			$qr 	= $resultx["qrcode"];
			$state  = $resultx["dian_status"] == "DIAN_ACEPTADO" ? 2 : 1;

			$msgx='';
			if(is_array($resultx["dian_messages"])){
			  foreach($resultx["dian_messages"] as $value){ 
				  $msgx .= str_replace("'","",$value).PHP_EOL;
			  }
			}else{
			  $msgx = (!empty($resultx["dian_messages"])) ? str_replace("'","",$resultx["dian_messages"]) : "";
			}

			$resultx = str_replace("'","",json_encode($resultx,JSON_UNESCAPED_UNICODE));

			
     $nm_select = "UPDATE rh_nomina_dian SET cune='$cune',respuesta_json='$resultx',respuesta_dian='$msgx',estado=$state, 			qr='$qr' WHERE id = $idno "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			$state = ($tipo_doc == 3 and $state == 2) ? 3 : $state;
			$state = ($tipo_doc == 3 and $state == 1) ? 2 : $state;
			
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=$state WHERE id_t IN ($idprexx)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			$retur = $state;
		}else{
			$retur = 1;
		}
	}else{
		
		$url_ext = 'payroll-entries';
		$url_ext = ($tipo_doc == 2) ? 'payroll-replacements' : $url_ext;
		$url_ext = ($tipo_doc == 3) ? 'payroll-deletions' 	 : $url_ext;

		$PFJ = preg_replace('/[^aA-zZ]+/', '',$doc_nom);
		$NM	 = intval(preg_replace('/[^0-9]+/', '',$doc_nom), 10);

		$url3 = "https://api.dataico.com/direct/payroll-api/$url_ext/$PFJ/$NM"."?include-pdf=true";
		$ch   = curl_init($url3);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type:application/json","auth-token:".$tokkpa));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$resultx = curl_exec($ch);
		$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		
		if(!empty($resultx) and ($codcurl == 200 or $codcurl == 201)){
			
			return $resultx;
		}
	}

}
if($tipo_api == 1){
	
	if($metodo == 'EnviarCorreo'){
		$Edatos = [
			"tokenEnterprise"  		 => $tokk,
			"tokenPassword"			 => $tokkpa,
			"consecutivoDocumentoNom"=> $doc_nom,
			"email" 				 => $email
		];
	}
	
	if($metodo == 'ConsultarDocumento'){
		$Edatos = [
			"tokenEnterprise"  		 => $tokk,
			"tokenPassword"			 => $tokkpa,
			"consecutivoDocumentoNom"=> $doc_nom
		];
	}
	
	if($metodo == 'DescargarPDF'){
		$Edatos = [
			"tokenEnterprise"  		 => $tokk,
			"tokenPassword"			 => $tokkpa,
			"consecutivoDocumentoNom"=> $doc_nom
		];
	}
	
	$url2 		= $ambiente.$metodo;
	$ch   		= curl_init($url2);
	$payload 	= json_encode($Edatos);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
	curl_setopt($ch, CURLOPT_HTTPHEADER,array("Content-Type:application/json"));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$resultx 	= curl_exec($ch);
	$codcurl 	= curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch); 
	
	if($metodo == 'ConsultarDocumento' and $tipo_doc > 0){
		$resultx = json_decode($resultx,true);
		if(!empty($resultx) and $codcurl == 200){
			
			$coddian = $resultx["codigo"];
			if($coddian == 200 or $coddian == 201 or $coddian == 202){

				$codx 	= $resultx["consecutivo"];
				$cune 	= $resultx["cune"]; 
				$qr 	= $resultx["cadenaCodigoQR"];
				$state  = $resultx["esValidoDIAN"] == true ? 2 : 1;

				$msgx='';
				if(is_array($resultx["reglasValidacionDIAN"])){
				  foreach($resultx["reglasValidacionDIAN"] as $value){ 
					  $msgx .= str_replace("'","",$value).PHP_EOL;
				  }
				}else{
				  $msgx = (!empty($resultx["mensajeDocumento"])) ? str_replace("'","",$resultx["mensajeDocumento"]) : "";
				}

				$resultx =str_replace("'","",json_encode($resultx,JSON_UNESCAPED_UNICODE));
				
				
     $nm_select = "UPDATE rh_nomina_dian SET cune='$cune',respuesta_json='$resultx',respuesta_dian='$msgx', 				estado=$state, qr='$qr' WHERE id = $idno "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

				$state = ($tipo_doc == 3 and $state == 2) ? 3 : $state;
				$state = ($tipo_doc == 3 and $state == 1) ? 2 : $state;
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=$state WHERE id_t IN ($idprexx)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
				
				$retur = $state;
			}else{
				$retur = 1;
			}
		}else{
			$retur = 1;
		}

	}else{
		$retur = $resultx;
	}
}

if($tipo_api == 3){
	if($metodo == 'ConsultarDocumento'){
		$resultx = $this->estado_documento($doc_nom,1);
		
		if (!empty($resultx['is_valid'])) {
			
			$codx 	= $resultx["number"];
			$cune 	= $resultx["uuid"]; 
			$qr 	= $resultx["qr_code"];
			$state  = 2;
			$msgx   = $resultx["status_message"];
			
			$resultx["signature"] = '';
			$resultx["xml_base64_bytes"] = '';
			$resultx["pdf_base64_bytes"] = '';
			$resultx["zip_base64_bytes"] = '';
			$resultx["attached_document_base64_bytes"] = '';
			$resultx["application_response_base64_bytes"] = '';
				
			$resultx = str_replace("'", "", json_encode($resultx, JSON_UNESCAPED_UNICODE));

			
     $nm_select = "UPDATE rh_nomina_dian SET cune='$cune',respuesta_json='$resultx',respuesta_dian='$msgx', 			estado=$state, qr='$qr' WHERE id = $idno "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
			
			
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=$state WHERE id_t IN ($idprexx)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			$retur = $state;
		}else{
			$retur = 1;
		}
		
	}else{
		$retur= $this->documento_download($doc_nom, 'pdf');
	}
}

return $retur;
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_estado_nel($estado)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
switch ($estado) {
	case '0':
		return 'NO ENVIADA';
	case '1':
		return 'RECHAZADA';
	case '2':
		return 'ACEPTADA';
	default:
		return 'ELIMINADA';
}

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_nominas_aceptadas($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$year = isset($data["year"]) ? $data["year"] : 0;
$month = isset($data["month"]) ? $data["month"] : 0;
$vector_ids = []; 
$vector_estado = []; 


$query_prueba_x = "
	SELECT
       (SELECT id FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)),
		 GROUP_CONCAT(pm.id_t ORDER BY pm.id_t ASC),
		  (SELECT consecutivo FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)),
		 (SELECT 
			CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) 
			FROM empleados e 
			WHERE e.id_t = pm.empleado) as empleado,
		COALESCE(pm.sueldo_actual,0) as salario,
		ROUND((SUM(pm.total_pagado + pm.pago_prima + pm.pago_cesantias) ), 2) AS devengado,
		SUM(pm.total_descontado)*-1  AS descuento,
		pm.fecha_final AS fecha,
		COALESCE((SELECT IF(d.estado = 2,'ACEPTADA','RECHAZADA') FROM rh_nomina_dian d WHERE d.tipo in (2,3) AND d.doc_nota =  (SELECT id FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)) LIMIT 1),'NO ENVIADA') stdo,
		(SELECT estado FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)),
		COALESCE((SELECT d.tipo FROM rh_nomina_dian d WHERE d.estado = 2 AND d.doc_nota = (SELECT id FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)) LIMIT 1),'0') tip,
		COALESCE(
			(SELECT CASE WHEN d.tipo = 2 THEN 'N.AJUSTE' ELSE 'N.ELIMINACION' END FROM rh_nomina_dian d WHERE d.tipo IN (2,3) AND d.estado = 2 AND d.doc_nota = (SELECT id FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)) LIMIT 1),'') tipf,
		COALESCE((SELECT d.consecutivo FROM rh_nomina_dian d WHERE d.tipo in (2,3) AND d.estado = 2 AND d.doc_nota = (SELECT id FROM rh_nomina_dian WHERE idprenomina IN (pm.id_t)) LIMIT 1),'') ntd
	FROM
		rh_prenomina_maestro pm
	WHERE
		pm.idpago IN (SELECT p.id_pago FROM rh_pagos p WHERE YEAR(p.ffinal) = '$year' AND MONTH(p.ffinal) = '$month' AND p.liquidado = 'TRUE')
	GROUP BY 
		pm.empleado";



 
      $nm_select = $query_prueba_x; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nomina_aceptadas_x = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nomina_aceptadas_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nomina_aceptadas_x = false;
          $ds_nomina_aceptadas_x_erro = $this->Db->ErrorMsg();
      } 
;

$contar_sql=count($ds_nomina_aceptadas_x );

for($i = 0; $i < $contar_sql; $i++){
	
	$ids_prenominas=$ds_nomina_aceptadas_x[$i][1];
	
	 
      $nm_select = "
		SELECT 
			COALESCE(GROUP_CONCAT(id_t),0),
			GROUP_CONCAT(estado_nel)
		FROM 
			rh_prenomina_maestro  
		WHERE 
			pre_reemplazada IN ($ids_prenominas)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_r = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_r[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_r = false;
          $ds_r_erro = $this->Db->ErrorMsg();
      } 
;
	
	
	$vector_ids[$i]=$ds_r[0][0];
	
	$vector_estado[$i]=$ds_r[0][1];
}


$data = [];
$totalDevengado = 0;
$totalDeducciones = 0;
$total_total = 0;
$aceptadas = 0;
$eliminadas = 0;
$reemplazadas = 0;


$contar_vector = 0;

if (!empty($ds_nomina_aceptadas_x )) {
	
	foreach($ds_nomina_aceptadas_x  as $value_x) {
		
		$data[] = [
			'id'                => $value_x[0],
			'nomina_id' 		=> $value_x[1].','.$vector_ids[$contar_vector],
			'consecutivo'       => $value_x[2],
			'empleado' 			=> $value_x[3],
			'salario' 			=> "$".number_format($value_x[4], 2, '.', ',') ,
			'devengado' 		=> "$".number_format($value_x[5], 2, '.', ',') ,
			'deducciones' 		=> "$".number_format($value_x[6], 2, '.', ',') ,
			'fecha' 			=> 	$value_x[7],
			'total'         	=> 	"$".number_format(($value_x[5] - ($value_x[6]*-1)), 2, '.', ','),
			'estado_nel'        =>  $value_x[8],
			'estado'            =>  $value_x[9],
			'tipo'              =>  $value_x[10],
			'tipo_nel'          =>  $value_x[11],
			'doc_nota'          =>  $value_x[12],
			'estado_pre'        =>  $vector_estado[$contar_vector],
			
		];
		
		
		$totalDevengado += $value_x[5];
		$totalDeducciones += $value_x[6];
		$total_total += ($value_x[5] - ($value_x[6]*-1));
		
		
	$aceptadas = $aceptadas + 1;
		
		
		if($value_x[10] == 3) {
			$eliminadas = $eliminadas + 1;
		}
		
		if($value_x[10] == 2) {
			$reemplazadas = $reemplazadas + 1;
		}
		
		$contar_vector++;
	}
	
}

$JSON = [
	"data"            	=> $data,
	'totalDevengado'   	=> number_format($totalDevengado, 2, '.', ','),
	'totalDeducciones'  => number_format($totalDeducciones, 2, '.', ','),
	'total'   	        => number_format($total_total, 2, '.', ','),
	'aceptadas'         => $aceptadas,
	'eliminadas'        => $eliminadas,
	'reemplazadas'      => $reemplazadas,
	'sql'               => $query_prueba_x,
];


return json_encode($JSON, JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_nominas_mensuales($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$year = isset($data["year"]) ? $data["year"] : 0;
$month = isset($data["month"]) ? $data["month"] : 0;



$query = "
	SELECT
         GROUP_CONCAT(id_t ORDER BY id_t ASC),
         GROUP_CONCAT(idpago),
       	(SELECT
			CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido)
			FROM empleados e
			WHERE e.id_t = pm.empleado) AS empleado,
		COALESCE(pm.sueldo_actual,0) AS salario,
		ROUND((SUM(pm.total_pagado ) ), 2) AS devengado,
		SUM(pm.total_descontado)*-1  AS descuento,
		pm.fecha_final AS fecha,
		pm.estado_nel,
		GROUP_CONCAT(pm.estado_nel ORDER BY id_t ASC)
	FROM
		rh_prenomina_maestro pm
	WHERE
		pm.idpago IN (SELECT p.id_pago FROM rh_pagos p WHERE YEAR(p.ffinal) = '$year' AND MONTH(p.ffinal) = '$month' AND p.liquidado = 'TRUE')
	GROUP BY 
		pm.empleado
";

 
      $nm_select = $query; 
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


$data = [];
$totalDevengado = 0;
$totalDeducciones = 0;
$total_total = 0;
$aceptadas = 0;
$no_enviadas = 0;
$rechazadas = 0;
$eliminadas = 0;
$consec='';
$cadena_prenomina = '';


if (!empty($ds_nomina )) {
	
	foreach($ds_nomina  as $value) {
		 
      $nm_select = "SELECT GROUP_CONCAT(v.consecutivo)  FROM rh_nomina_dian AS v  WHERE v.idprenomina IN ($value[0])"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dcc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dcc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dcc = false;
          $dcc_erro = $this->Db->ErrorMsg();
      } 
;
		
		$consec = !empty($dcc ) ? $dcc[0][0] : "";
		
		$total = $value[4] - ($value[5] * -1);
		
		
		$array = explode(",", $value[8]);
		
		$estado_dian = '';
		
		if(in_array(3, $array)){
			
			$estado_dian = "ELIMINADA";
			
		}else if (in_array(1, $array)){
			
			$estado_dian = "RECHAZADA";
			
		}else if(in_array(2, $array)){
			
			$estado_dian = "ACEPTADA";
			
		}else{
			
			$estado_dian = "EN PROCESO";
		}
		
		
		$data[] = [
			'nomina_id' 		=> $value[0],
			'pago_id'           => $value[1],
			'empleado' 			=> $value[2],
			'salario' 			=> "$".number_format($value[3], 2, '.', ',') ,
			'devengado' 		=> "$".number_format($value[4], 2, '.', ',') ,
			'deducciones' 		=> "$".number_format($value[5], 2, '.', ',') ,
			'fecha' 			=> 	$value[6],
			'total'         	=> 	"$".number_format($total, 2, '.', ','),
			'estado_nel'        =>  explode(",", $value[8]),
			'conse'				=>  $consec,
			'dian_estado'       =>  $estado_dian    
		];
		
		$totalDevengado += $value[4];
		
		$totalDeducciones += $value[5];
		
		$total_total += $total;
		
		$cadena_prenomina .= $value[8] . ',';
		
	}
}


$arreglo_estados = explode(",", $cadena_prenomina);

array_pop($arreglo_estados);

foreach($arreglo_estados as $value){
	
	if($value == 0) $no_enviadas++;
	if($value == 1) $rechazadas++;		
	if($value == 2) $aceptadas++;
	if($value == 3) $eliminadas++;
	
}


$JSON = [
	"data"            	=> $data,
	'totalDevengado'   	=> number_format($totalDevengado, 2, '.', ','),
	'totalDeducciones'  => number_format($totalDeducciones, 2, '.', ','),
	'total'   	        => number_format($total_total, 2, '.', ','),
	'aceptadas'         => $aceptadas,
	'rechazadas'        => $rechazadas,
	'no_enviadas'       => $no_enviadas,
	'eliminadas'        => $eliminadas,
	
];


echo json_encode($JSON, JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_notas_nomina($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$year = isset($data["year"]) ? $data["year"] : 0;
$month = isset($data["month"]) ? $data["month"] : 0;
$vector_ids = []; 
$vector_estado = []; 



$query_prueba_x = "
SELECT
	MAX(r.id) AS rh_id,
	GROUP_CONCAT(pm.id_t ORDER BY pm.id_t ASC) AS pren_id,
	GROUP_CONCAT(r.consecutivo) AS consec,
	CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) AS empleado,
	COALESCE(pm.sueldo_actual,0) AS salario,
	ROUND((SUM(pm.total_pagado + pm.pago_prima + pm.pago_cesantias)), 2) AS devengado,
	SUM(pm.total_descontado) * -1 AS descuento,
	pm.fecha_final AS fecha,
	COALESCE((SELECT IF(d.estado = 2, 'ACEPTADA', 'RECHAZADA') FROM rh_nomina_dian d WHERE d.tipo in (2,3)  LIMIT 1), 'NO ENVIADA') AS stdo,
	r.estado,
	COALESCE((SELECT d.tipo FROM rh_nomina_dian d WHERE d.estado = 2 AND d.doc_nota IN (r.id) LIMIT 1), '0') AS tip,
COALESCE((SELECT CASE WHEN d.tipo = 2 THEN 'N.AJUSTE' ELSE 'N.ELIMINACION' END FROM rh_nomina_dian d WHERE d.tipo IN (2,3) AND d.estado = 2 AND d.doc_nota IN (r.id) LIMIT 1), '') AS tipf,
COALESCE((SELECT d.consecutivo FROM rh_nomina_dian d WHERE d.tipo in (2,3) AND d.estado = 2 AND d.doc_nota IN (r.id) LIMIT 1), '') AS ntd,
	REPLACE((GROUP_CONCAT(distinct if(pm.pre_reemplazada > 0,pm.pre_reemplazada,'-') ORDER BY pm.pre_reemplazada ASC)),'-,','') AS pren_id2,
	r.tipo,
	r.doc_nota,
	GROUP_CONCAT(pm.idpagonomina)
FROM
rh_prenomina_maestro pm
JOIN empleados e ON e.id_t = pm.empleado
LEFT JOIN rh_nomina_dian r ON (r.idprenomina IN (pm.id_t) and r.estado=2)
WHERE pm.idpago IN (SELECT p.id_pago FROM rh_pagos p WHERE YEAR(p.ffinal) = '$year' AND MONTH(p.ffinal) = '$month' AND p.liquidado = 'TRUE')
GROUP BY
pm.empleado";


 
      $nm_select = $query_prueba_x; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nomina_aceptadas_x = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nomina_aceptadas_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nomina_aceptadas_x = false;
          $ds_nomina_aceptadas_x_erro = $this->Db->ErrorMsg();
      } 
;

$contar_sql=count($ds_nomina_aceptadas_x );

for($i = 0; $i < $contar_sql; $i++){
	
	$ids_prenominas= !empty($ds_nomina_aceptadas_x[$i][1]) ? $ds_nomina_aceptadas_x[$i][1] : 0;
	
	 
      $nm_select = "
		SELECT 
			id_t,
			estado_nel,
			pre_reemplazada
		FROM 
			rh_prenomina_maestro  
		WHERE 
			pre_reemplazada IN ($ids_prenominas)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_r = array();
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
                        $ds_r[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_r = false;
          $ds_r_erro = $this->Db->ErrorMsg();
      } 
;
	
	
	$vector_ids[$i] = !empty($ds_r[0][0]) ? $ds_r[0][0] : 0;
	
	$vector_estado[$i] =  !empty($ds_r[0][1]) ? $ds_r[0][1] : 0;
	

}


$data = [];
$totalDevengado = 0;
$totalDeducciones = 0;
$total_total = 0;
$aceptadas = 0;
$eliminadas = 0;
$reemplazadas = 0;


$contar_vector = 0;

if (!empty($ds_nomina_aceptadas_x )) {
	
	foreach($ds_nomina_aceptadas_x  as $value_x) {
		
		
		$estado = "";
		
		$tipo = "";
		
		if(!empty($value_x[9])){
			if($value_x[9] == 0){
				$estado = "NO ENVIADA";
			}
			else if($value_x[9] == 1){
				$estado = "RECHAZADA";
			}else if ($value_x[9] == 2){
				$estado = "ACEPTADA";
			}else if ($value_x[9] == 3){
				$estado = "ELIMINADA";
			}
		}
		
		if(!empty($value_x[14])){
		
			if($value_x[14] == 1){
				$tipo = "NOMINA";
			}else if ($value_x[14] == 2){
				$tipo = "NOTA DE AJUSTE";
			}else if ($value_x[14] == 3){
				$tipo = "NOTA DE ELIMINACION";
			}
		}
		
		$existePago = false;
		
		$arreglo_pago = explode(",", $value_x[16]);

		
		foreach ($arreglo_pago as $numero) {
			
			if ($numero > 0) {
				$existePago = true;
				break;
			}
		}

		
		
		 
      $nm_select = "
		SELECT 
			pm.id 
		FROM 
			rh_provision_maestro pm INNER JOIN rh_provision_empleado pe ON pm.id = pe.idprovi 
		WHERE 
			pm.estado = 1 AND pe.id_prenominas IN ($value_x[1])"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_provision = array();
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
                        $ds_provision[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_provision = false;
          $ds_provision_erro = $this->Db->ErrorMsg();
      } 
;
		
		$existeProvision = !empty($ds_provision[0][0]) ? true : false;
		
		
		$data[] = [
			'id'                => $value_x[0],
			'nomina_id' 		=> $value_x[1].','.$vector_ids[$contar_vector],
			'consecutivo'       => $value_x[2],
			'empleado' 			=> $value_x[3],
			'salario' 			=> "$".number_format($value_x[4], 2, '.', ',') ,
			'devengado' 		=> "$".number_format($value_x[5], 2, '.', ',') ,
			'deducciones' 		=> "$".number_format($value_x[6], 2, '.', ',') ,
			'fecha' 			=> 	$value_x[7],
			'total'         	=> 	"$".number_format(($value_x[5] - ($value_x[6]*-1)), 2, '.', ','),
			'estado_nel'        =>  $estado, 
			'estado'            =>  $value_x[9],
			'tipo'              =>  $value_x[10],
			'tipo_nel'          =>  $tipo, 
			'doc_nota'          =>  $value_x[15], 
			'estado_pre'        =>  $vector_estado[$contar_vector],
			"id_reemplazo"      =>  $value_x[13],
			"idpagado"          =>  $existePago,
			"existeProvision"   =>  $existeProvision
		];
		
		
		$totalDevengado += $value_x[5];
		$totalDeducciones += $value_x[6];
		$total_total += ($value_x[5] - ($value_x[6]*-1));
		
		
		$aceptadas = $aceptadas + 1;
		
		
		if($value_x[10] == 3) {
			$eliminadas = $eliminadas + 1;
		}
		
		if($value_x[10] == 2) {
			$reemplazadas = $reemplazadas + 1;
		}
		
		$contar_vector++;
	}
	
}

$JSON = [
	"data"            	=> $data,
	'totalDevengado'   	=> number_format($totalDevengado, 2, '.', ','),
	'totalDeducciones'  => number_format($totalDeducciones, 2, '.', ','),
	'total'   	        => number_format($total_total, 2, '.', ','),
	'aceptadas'         => $aceptadas,
	'eliminadas'        => $eliminadas,
	'reemplazadas'      => $reemplazadas,
];


return json_encode($JSON, JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_novedades()
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$query_novedades = "
	SELECT 
		v.idnovedades, 
		v.nombre, 
		v.tipo_novedad,
		v.nconcepto
	FROM 
		rh_novedades AS v
";

 
      $nm_select = $query_novedades; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_novedades = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_novedades[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_novedades = false;
          $ds_novedades_erro = $this->Db->ErrorMsg();
      } 
;

$novedades = [];

if (!empty($ds_novedades )) {
	foreach($ds_novedades  as $value) {
		$novedades[] = [
			'id' 			=> $value[0],
			'novedad' 		=> $value[1],
			'tipo' 			=> $value[2],
			'nconcepto' 	=> $value[3],
		];

	}
}

return json_encode(['novedades' => $novedades], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function send_nominas($data)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
$ids_prenominas = $data["nominas"];
$ids_prenominas_re = !empty($data["nominas_reemplazadas"]) ? $data["nominas_reemplazadas"] : 0;


$tipo_doc = $data["tipo_doc"];
$idprexx = $tipo_doc != 1 ? $data["id_nomina"] : 0;

if($tipo_doc != 1){
	
	 
      $nm_select = "
		SELECT 
			GROUP_CONCAT(id_t)
		FROM 
			rh_prenomina_maestro 
		WHERE 
			id_t IN ($ids_prenominas) AND 
			id_t NOT IN ($ids_prenominas_re)
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ver_nominas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ver_nominas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ver_nominas = false;
          $ver_nominas_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($ver_nominas )) {
		$ids_prenominas = $ver_nominas[0][0];
	}
}


 
      $nm_select = "
	SELECT 
		(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
		(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
		direccion,
		razonsocial
	FROM 
		empresa_matriz
	WHERE 1
	LIMIT 1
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

$code_dane_departamento = !empty($dirxml ) ? $dirxml[0][0] : 0;
$code_dane_municipio = !empty($dirxml ) ? $dirxml[0][1] : 0;
$emp_direccion = !empty($dirxml ) ? $dirxml[0][2] : '';
$emp_razon_social = !empty($dirxml ) ? $dirxml[0][3] : '';


 
      $nm_select = "
	SELECT 
		tokenEmp,
		tokenPass,
		nomina,
		emproser 
	FROM 
		config_facturacion 
	WHERE 1 
	ORDER BY id DESC LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datfel_x = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datfel_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datfel_x = false;
          $datfel_x_erro = $this->Db->ErrorMsg();
      } 
;

$tokenEmp = !empty($datfel_x ) ? $datfel_x[0][0] : '';
$tokenPass = !empty($datfel_x ) ? $datfel_x[0][1] : '';
$ambiente = !empty($datfel_x ) ? $datfel_x[0][2] : '';
$tipo_api = !empty($datfel_x ) ? $datfel_x[0][3] : 2; 


$dian_config = [];
if ($tipo_api == 3) {
			
	$dian_config = $this->getAPICloudConfiguracion();

	if (empty($dian_config["nomina"])) {
		return json_encode(["msg" => "No existe configuración de ambiente para API CLOUD", "error" => 1], JSON_UNESCAPED_UNICODE); 
	}
}


$fecha_act = date("d-m-Y");
$url_ext = 'payroll-entries';
$nitt = strval($this->sc_temp_nit_emp);

 
      $nm_select = "
	SELECT 
		COALESCE(GROUP_CONCAT(r.emp SEPARATOR ' </br>'),'') INF 
	FROM (
		SELECT 
			CONCAT(
				(SELECT CONCAT(e.primer_nombre, ' ', e.primer_apellido) FROM empleados AS e WHERE e.id_t = c.empleado), 
				' - NOVEDADES: ', 
				TRIM(GROUP_CONCAT(DISTINCT CONCAT(' ', (SELECT nombre FROM rh_novedades WHERE idnovedades = v.id_novedad))))
			) emp 
		FROM 
			rh_prenomina_maestro AS c 
			LEFT JOIN rh_prenomina_detalle AS v ON v.idmaestro = c.id_t
		WHERE 
			v.idmaestro IN ($ids_prenominas) AND 
			v.const_sal NOT IN (1,2) 
		GROUP BY c.empleado
	) r
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsemX = array();
      $dsemx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsemX[$SCy] [$SCx] = $SCrx->fields[$SCx];
                        $dsemx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsemX = false;
          $dsemX_erro = $this->Db->ErrorMsg();
          $dsemx = false;
          $dsemx_erro = $this->Db->ErrorMsg();
      } 
;

$msg = !empty($dsemx ) && !empty($dsemx[0][0]) ? $dsemx[0][0] : '';
			  
 
      $nm_select = "
	SELECT 
		GROUP_CONCAT(c.idpago),
		c.total_pagado AS pagado,
		c.total_descontado AS descontado,
		((c.total_pagado + c.pago_prima + c.pago_cesantias) - c.total_descontado) neto,
		c.empleado,
		GROUP_CONCAT(c.id_t ORDER BY c.id_t ASC),
		(SELECT p.nombre FROM rh_metodo_pago p WHERE p.id = c.metodo_pago),
		(SELECT v.salario FROM empleados as v WHERE v.id_t = empleado),
		(SUM(IF(c.total_pagado > 0, c.total_pagado, c.pago_prima + c.pago_cesantias)) - SUM(c.total_descontado)),
		SUM(c.total_descontado),
		SUM(IF(c.total_pagado > 0, c.total_pagado, c.pago_prima + c.pago_cesantias)),
		(SELECT e.Fecha_ing FROM empleados e WHERE e.id_t = c.empleado),
		(SELECT COALESCE(e.fechafin, '0000-00-00') FROM empleados e WHERE e.id_t = c.empleado),
		(SELECT (SELECT m.cod_factory FROM rh_metodo_pago_emp m WHERE m.id = e.metodo_pago) FROM empleados e WHERE e.id_t = c.empleado),
		(SELECT Ccost FROM empleados e WHERE e.id_t = c.empleado),
		c.sueldo_actual,
		c.fecha_ingreso,
		(SELECT IF($tipo_api = 2, descripcion, id_term) FROM rh_termino_contrato WHERE id_term = c.contrato_dian),
		(SELECT IF($tipo_api = 2, t.nombre, t.cod_dian) FROM rh_tipo_trabajador as t WHERE t.idtipo = c.tipo_minsalud)
	FROM 
		rh_prenomina_maestro AS c
	WHERE
		c.id_t IN ($ids_prenominas)
	GROUP BY c.empleado, c.fecha_ingreso
	ORDER BY c.empleado, MONTH(c.fecha_final), DAY(c.fecha_final) 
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
			  
$err = '';
$empl_aux_sueldo = 0;
$clientx = 0;
$cunex = '';
$cons_aux = '';
$estadx = 1;
$statema = 0;

if (!empty($dev ) && empty($msg)) {

	foreach ($dev  as $vlr) {

		$dnt = '';

		$statema = 0;
		$empl_centro_costo = (int) $vlr[14];
		$empl_sueldo = (int) $vlr[15];

		 
      $nm_select = "
			SELECT 
				consecutivo, 
				prefijo,
				n_resolucion,
				CONCAT(prefijo,'-',valor_inicial),
				id_factp
			FROM 
				rh_consecutivo_nomina 
			WHERE 
				idcentrocosto IN (0, $empl_centro_costo) and movimiento = $tipo_doc
			ORDER BY 
				idcentrocosto desc 
			LIMIT 1
		"; 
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

		$cosns 	= $dxt[0][0];
		$prefix = $dxt[0][1];
		$testid = $dxt[0][2];
		$numini = $dxt[0][3];
		$idnum	= $dxt[0][4];
		
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),SUBDATE(ffinal, DAYOFMONTH(ffinal) - 1),102), '.', '-') + ' ' + convert(char(8),SUBDATE(ffinal, DAYOFMONTH(ffinal) - 1),20) as sc_alias_0, str_replace (convert(char(10),MAX(ffinal),102), '.', '-') + ' ' + convert(char(8),MAX(ffinal),20) as sc_alias_1 FROM  				rh_pagos  			WHERE  				id_pago IN ($vlr[0])"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),SUBDATE(ffinal, DAYOFMONTH(ffinal) - 1),121) as sc_alias_0, convert(char(23),MAX(ffinal),121) as sc_alias_1 FROM  				rh_pagos  			WHERE  				id_pago IN ($vlr[0])"; 
      }
      else
      { 
          $nm_select = "
			SELECT 
				SUBDATE(ffinal, DAYOFMONTH(ffinal) - 1), 
				MAX(ffinal) 
			FROM 
				rh_pagos 
			WHERE 
				id_pago IN ($vlr[0]) 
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
		$f_fin = $dse[0][1];
		$idprex = $vlr[5];
		$idpax = $vlr[0];

		 
      $nm_select = "
			SELECT 
				id, 
				consecutivo,
				idprenomina,
				estado,
				fecha,
				cune
			FROM 
				rh_nomina_dian
			WHERE 
				idprenomina = '$idprex' AND 
				tipo = $tipo_doc 
			ORDER BY id desc 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dtxia = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dtxia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dtxia = false;
          $dtxia_erro = $this->Db->ErrorMsg();
      } 
;

		if (!empty($dtxia ) && $dtxia[0][3] == 2) continue;

		if ($tipo_api == 2) {
			if(!empty($dtxia )){
				$rpsnom = $this->get_doc_nomina([
					"tipo_doc" 	=> $tipo_doc,
					"idnom" 	=> $dtxia[0][0],
					"doc" 		=> $dtxia[0][1],
					"idpre" 	=> $dtxia[0][2],
					"metodo"	=>	'GetDoc'
				]);

				$prefixa = preg_replace('/[^aA-zZ]+/', '',$dtxia[0][1]);
				$cosnsa = intval(preg_replace('/[^0-9]+/', '',$dtxia[0][1]), 10);
				$statema = ($cosns == $cosnsa and $prefix == $prefixa) ? 0 : 1;

				if ($rpsnom == 1) {
					$prefix = ($cosns == $cosnsa && $prefix == $prefixa) ? $prefix : $prefixa;
					$cosns 	= ($cosns == $cosnsa && $prefix == $prefixa) ? $cosns  : $cosnsa;
				}

				if ($rpsnom == 2) {
					if ($statema == 0) {
						
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo = ($cosns + 1) WHERE id_factp = $idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

					continue;
				}

				
     $nm_select = "DELETE FROM rh_nomina_dian WHERE id = ".$dtxia[0][0] ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

			if ($tipo_doc != 3) {
				$ENomina = [
					"env"                     => $ambiente,
					"prefix"                  => strval($prefix),
					"number"                  => (int)$cosns,
					"send_email"			  => true,
					"send_dian"				  => true,
					"periodicity"			  => "MENSUAL",
					"initial-settlement-date" => date("d/m/Y", strtotime($f_inicio)),
					"final-settlement-date"   => date("d/m/Y", strtotime($f_fin)),
					"payment-date"			  => date("d/m/Y", strtotime($f_fin)),
					"salary"				  => $vlr[7],
					"issue-date"              => empty($dtxia ) ? date("d/m/Y", strtotime($fecha_act)) : date("d/m/Y", strtotime($dtxia[0][4])),
					"notes"					  => [["text" => "Nomina"]]
				];
			} else {
				$ENomina = [
					"env"       => $ambiente,
					"prefix"    => strval($prefix),
					"number"    => (int)$cosns,
					"send_email"=> true,
					"send_dian"	=> true,
					"issue-date"=> date("d/m/Y", strtotime($fecha_act)),
					"notes"		=> [["text" => "Nomina"]]
				];
			}

			$ENomina["software"] = [
				"pin" 			=> "4123412", 
				"dian-id" 		=>  "d0e88268-a4ab-447d-918c-19c1c248b5c3",
				"test-set-id" 	=>  $testid
			];

			if (
				$empl_sueldo != $empl_aux_sueldo && 
				$clientx == $vlr[5] && 
				$tipo_doc == 1
			) {

				if ($estadx != 2) continue;

				$pfix 	= preg_replace('/[^aA-zZ]+/', '',$cons_aux);
				$consex = intval(preg_replace('/[^0-9]+/', '',$cons_aux), 10);
				$ENomina["novelty"] = [
					"cune" 			=> $cunex, 
					"prefix" 		=> $pfix,
					"number" 		=> $consex,
				];
			}

			if ($tipo_doc == 2 || $tipo_doc == 3) {
				 
      $nm_select = "
					SELECT 
						cune, 
						consecutivo, 
						DATE(fecha) 
					FROM 
						rh_nomina_dian 
					WHERE 
						id = '$idprexx' AND 
						tipo = 1 AND 
						estado = 2 
					ORDER BY id DESC 
					LIMIT 1
				"; 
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
				
				if (!empty($dtx )) {
					$dnt = $dtx[0][1];
					$pfix 	= preg_replace('/[^aA-zZ]+/', '',$dtx[0][1]);
					$consex = intval(preg_replace('/[^0-9]+/', '',$dtx[0][1]), 10);
					$notax 	= ($tipo_doc == 2) ? "replacement-for" : "entry";
					$ENomina[$notax] = [
						"cune" 			=> $dtx[0][0], 
						"prefix" 		=> $pfix,
						"number" 		=> $consex,
						"issue-date" 	=> date("d/m/Y", strtotime($dtx[0][2]))
					];
					$url_ext = $tipo_doc == 2 ? 'payroll-replacements' : 'payroll-deletions';
				}
			}

			if($tipo_doc != 3){
				$ENomina["employee"] 	= $this->employee($vlr[4],$vlr[6],$tipo_api,$vlr[17],$vlr[18],$vlr[16]);
				$ENomina["deductions"] 	= $this->deduccion($vlr[5],$vlr[4],$tipo_api);
				$ENomina["accruals"] 	= $this->devengado($vlr[5],$tipo_api);	
			}

			$url2 		= "https://api.dataico.com/direct/payroll-api/v2/$url_ext";
			$ch   		= curl_init($url2);
			$payload 	= json_encode($ENomina);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER,array("Content-Type:application/json","auth-token:".$tokenPass));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$result 	= curl_exec($ch);
			$codcurl 	= curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);

		}
		
		if ($tipo_api == 1) {
			if(!empty($dtxia )){
				$rpsnom = $this->get_doc_nomina([
					"tipo_doc" 	=> $tipo_doc,
					"idnom" 	=> $dtxia[0][0],
					"doc" 		=> $dtxia[0][1],
					"idpre" 	=> $dtxia[0][2],
					"metodo"	=> 'ConsultarDocumento'
				]);

				$prefixa 	= preg_replace('/[^aA-zZ]+/', '',$dtxia[0][1]);
				$cosnsa 	= intval(preg_replace('/[^0-9]+/', '',$dtxia[0][1]), 10);
				$statema	= $cosns == $cosnsa && $prefix == $prefixa ? 0 : 1;

				if ($rpsnom == 1) {
					$prefix = $cosns == $cosnsa && $prefix == $prefixa ? $prefix : $prefixa;
					$cosns 	= $cosns == $cosnsa && $prefix == $prefixa ? $cosns  : $cosnsa;
				}

				if ($rpsnom == 2) {
					if ($statema == 0) {
						
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo = ($cosns + 1) WHERE id_factp = $idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
					continue;
				}

				
     $nm_select = "DELETE FROM rh_nomina_dian WHERE id = ".$dtxia[0][0] ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

			$ENomina = [
				"tokenEnterprise"	=> $tokenEmp,
				"tokenPassword"		=> $tokenPass,
				"idSoftware" 		=> "21991",
				"nitEmpleador" 		=> $nitt,
				"objNomina" => [
					"consecutivoDocumentoNom" => $prefix.$cosns,
					"deducciones"	=> $tipo_doc != 3 ? $this->deduccion($vlr[5], $vlr[4], $tipo_api) : null,
					"devengados" 	=> $tipo_doc != 3 ? $this->devengado($vlr[5], $tipo_api) : null,
					"trabajador" 	=> $tipo_doc != 3 ? $this->employee($vlr[4], $vlr[6], $tipo_api, $vlr[17], $vlr[18], $vlr[16]) : null,
					"fechaEmisionNom" => empty($dtxia ) ? date("Y-m-d H:i:s", strtotime($fecha_act)) : date("Y-m-d H:i:s", strtotime($dtxia[0][4])) ,
					"lugarGeneracionXML" => [
						"departamentoEstado"=> $code_dane_departamento,
						"idioma" 			=> "es",
						"municipioCiudad"	=> $code_dane_municipio,
						"pais" 				=> "CO"
					],
					"pagos" => [[
						"fechasPagos" => [[
							"fechapagonomina"	=> date("Y-m-d", strtotime($f_fin))
						]],
						"metodoDePago"	=> "1",
						"medioPago"	=> strval($vlr[13])
						/*"nombreBanco": "Nombre del Banco", "tipoCuenta": "Ahorro", "numeroCuenta": "123456789"*/
					]],
					"periodoNomina" => "5",
					"periodos" => ($tipo_doc != 3) ? [[
						"fechaIngreso" 			 => date("Y-m-d", strtotime($vlr[16])),
						"fechaLiquidacionInicio" => date("Y-m-d", strtotime($f_inicio)),
						"fechaLiquidacionFin" 	 => date("Y-m-d", strtotime($f_fin)),
						"tiempoLaborado" 		 => strval($this->numero_de_dias_entre_fechas(date("Y-m-d", strtotime($vlr[16])),date("Y-m-d", strtotime($f_fin))))
					]] : null,
					"rangoNumeracionNom" 	=> $numini,
					"redondeo" 				=> "0.00",
					"tipoDocumentoNom" 		=> "102",
					"tipoMonedaNom" 		=> "COP",
					"totalComprobante" 		=> ($tipo_doc != 3) ? number_format($vlr[8],2,'.','') : "0.00",
					"totalDeducciones" 		=> ($tipo_doc != 3) ? number_format($vlr[9],2,'.','') : "0.00",
					"totalDevengados" 		=> ($tipo_doc != 3) ? number_format($vlr[10],2,'.','') : "0.00"
				]
			];

			if ($vlr[12] != '0000-00-00') {
				$ENomina["objNomina"]["periodos"] = [[
					"fechaIngreso" 			=> date("Y-m-d", strtotime($vlr[16])),
					"fechaLiquidacionInicio"=> date("Y-m-d", strtotime($f_inicio)),
					"fechaLiquidacionFin" 	=> date("Y-m-d", strtotime($f_fin)),
					"fechaRetiro" 			=> date("Y-m-d", strtotime($vlr[12])),
					"tiempoLaborado" 		=> strval($this->numero_de_dias_entre_fechas(date("Y-m-d", strtotime($vlr[16])),date("Y-m-d", strtotime($f_fin))))
				]];		
			}

			if (
				$empl_sueldo != $empl_aux_sueldo && 
				$clientx == $vlr[5] && 
				$tipo_doc == 1
			) {

				if ($estadx != 2) continue;
				
				$ENomina["objNomina"]["novedad"] = "1";
				$ENomina["objNomina"]["novedadCUNE"] = $cunex;
			}


			if ($tipo_doc == 2 || $tipo_doc == 3) {
				 
      $nm_select = "
					SELECT 
						cune, 
						consecutivo, 
						DATE(fecha) 
					FROM 
						rh_nomina_dian 
					WHERE 
						id = '$idprexx' AND 
						tipo = 1 AND 
						estado=2 
					ORDER BY id DESC 
					LIMIT 1
				"; 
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
				
				if (!empty($dtx )) {
					$dnt = $dtx[0][1];
					$pfix = $dtx[0][1];
					$ENomina["objNomina"]["documentosReferenciadosNom"] = [[
						"cunePred" 		=> $dtx[0][0], 
						"numeroPred" 	=> $pfix,		
						"fechaGenPred" 	=> date("Y-m-d", strtotime($dtx[0][2]))
					]];
					$ENomina["objNomina"]["tipoDocumentoNom"] = "103";
					$ENomina["objNomina"]["tipoNota"] = $tipo_doc == 2 ? "1" : "2";
				}
			}

			$url2 		= $ambiente."Enviar";
			$ch   		= curl_init($url2);
			$payload 	= json_encode($ENomina);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER,array("Content-Type:application/json"));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$result = curl_exec($ch);
			$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);

		}
		
		if ($tipo_api == 3) {
			if(!empty($dtxia )){
				$rpsnom = $this->get_doc_nomina([
					"tipo_doc" 	=> $tipo_doc,
					"idnom" 	=> $dtxia[0][0],
					"doc" 		=> $dtxia[0][5],
					"idpre" 	=> $dtxia[0][2],
					"metodo"	=> 'ConsultarDocumento'
				]);

				$prefixa 	= preg_replace('/[^aA-zZ]+/', '',$dtxia[0][1]);
				$cosnsa 	= intval(preg_replace('/[^0-9]+/', '',$dtxia[0][1]), 10);
				$statema	= $cosns == $cosnsa && $prefix == $prefixa ? 0 : 1;

				if ($rpsnom == 1 || empty($dtxia[0][5])) {
					$prefix = $cosns == $cosnsa && $prefix == $prefixa ? $prefix : $prefixa;
					$cosns 	= $cosns == $cosnsa && $prefix == $prefixa ? $cosns  : $cosnsa;
				}

				if ($rpsnom == 2 && !empty($dtxia[0][5])) {
					if ($statema == 0) {
						
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo = ($cosns + 1) WHERE id_factp = $idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
					continue;
				}

				
     $nm_select = "DELETE FROM rh_nomina_dian WHERE id = ".$dtxia[0][0] ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
			
			 
      $nm_select = "
				SELECT 
					CASE
						WHEN e.metodo_pago = 1 THEN '31'
						WHEN e.metodo_pago = 3 THEN '76'
						WHEN e.metodo_pago = 4 THEN '48'
						WHEN e.metodo_pago = 5 THEN '23'
						WHEN e.metodo_pago = 6 THEN '49'
						WHEN e.metodo_pago = 7 THEN '42'
						WHEN e.metodo_pago = 8 THEN '49'
						ELSE '10'
					END 
				FROM 
					empleados e 
				WHERE 
					e.id_t = ".$vlr[4]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $pago_emp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $pago_emp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $pago_emp = false;
          $pago_emp_erro = $this->Db->ErrorMsg();
      } 
;
			
			$pago_emp = $pago_emp[0][0];

			$ENomina = [
				"sync" 		=> true,
				"deduction"	=> $tipo_doc != 3 ? $this->deduccion($vlr[5], $vlr[4], $tipo_api) : null,
				"earn" 		=> $tipo_doc != 3 ? $this->devengado($vlr[5], $tipo_api) : null,
				"employee" 	=> $tipo_doc != 3 ? $this->employee($vlr[4], $vlr[6], $tipo_api, $vlr[17], $vlr[18], $vlr[16]) : null,
				"employer" => [
					"identification_number"	=> $nitt,
					"municipality_id" 		=> $this->getMunicipality($code_dane_municipio)["id"] ?? 429,
					"address"				=> $emp_direccion,
					"name"					=> $emp_razon_social,
				],
				"xml_sequence_number" => [
					"number"		=> $cosns,
					"prefix" 		=> $prefix,
				], 
				"payment" => [
					"payment_form_id"	=> "1",
					"payment_method_id"	=> strval($pago_emp)
				],
				"payment_dates" => [[
					"date"	=> date("Y-m-d", strtotime($f_fin))
				]],
				"general_information" => [
					"payroll_period_id" => "5"
				],
				"environment" => [
					"type_environment_id" => $ambiente,
					"id" => $dian_config["nomina"]["id"],
					"pin" => $dian_config["nomina"]["pin"],
				],
				"period" => ($tipo_doc != 3) ? [
					"admission_date" 		=> date("Y-m-d", strtotime($vlr[16])),
					"settlement_start_date" => date("Y-m-d", strtotime($f_inicio)),
					"settlement_end_date" 	=> date("Y-m-d", strtotime($f_fin)),
					"amount_time" 		 	=> strval($this->numero_de_dias_entre_fechas(date("Y-m-d", strtotime($vlr[16])),date("Y-m-d", strtotime($f_fin)))),
					"date_issue"			=> empty($dtxia ) ? date("Y-m-d", strtotime($fecha_act)) : date("Y-m-d", strtotime($dtxia[0][4]))
				] : null,
				"total" 			=> ($tipo_doc != 3) ? number_format($vlr[8],2,'.','') : "0.00",
				"deductions_total" 	=> ($tipo_doc != 3) ? number_format($vlr[9],2,'.','') : "0.00",
				"accrued_total" 	=> ($tipo_doc != 3) ? number_format($vlr[10],2,'.','') : "0.00"
			];

			if ($vlr[12] != '0000-00-00') {
				$ENomina["period"] = [
					"admission_date" 		=> date("Y-m-d", strtotime($vlr[16])),
					"settlement_start_date"	=> date("Y-m-d", strtotime($f_inicio)),
					"settlement_end_date" 	=> date("Y-m-d", strtotime($f_fin)),
					"withdrawal_date" 		=> date("Y-m-d", strtotime($vlr[12])),
					"amount_time" 			=> strval($this->numero_de_dias_entre_fechas(date("Y-m-d", strtotime($vlr[16])),date("Y-m-d", strtotime($f_fin)))),
					"date_issue"			=> empty($dtxia ) ? date("Y-m-d", strtotime($fecha_act)) : date("Y-m-d", strtotime($dtxia[0][4]))
				];		
			}

			if (
				$empl_sueldo != $empl_aux_sueldo && 
				$clientx == $vlr[5] && 
				$tipo_doc == 1
			) {

				if ($estadx != 2) continue;
				$ENomina["novelty"]["uuid"] = $cunex;
			}

			$tipo_doc_url = "/payroll/102";
			
			if ($tipo_doc == 2 || $tipo_doc == 3) {
				 
      $nm_select = "
					SELECT 
						cune, 
						consecutivo, 
						DATE(fecha) 
					FROM 
						rh_nomina_dian 
					WHERE 
						id = '$idprexx' AND 
						tipo = 1 AND 
						estado=2 
					ORDER BY id DESC 
					LIMIT 1
				"; 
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
				
				if (!empty($dtx )) {
					$dnt = $dtx[0][1];
					$pfix = $dtx[0][1];
					$ENomina["payroll_reference"] = [
						"uuid" 		=> $dtx[0][0], 
						"number" 	=> $pfix,		
						"issue_date"=> date("Y-m-d", strtotime($dtx[0][2]))
					];
					$ENomina["type_payroll_note_id"] = $tipo_doc == 2 ? "1" : "2";
					$tipo_doc_url = "/payroll/103";
				}
				
				if ($tipo_doc == 3) {
					unset(
						$ENomina["deduction"],
						$ENomina["earn"],
						$ENomina["employee"],
						$ENomina["payment"],
						$ENomina["payment_dates"],
						$ENomina["period"],
						$ENomina["deductions_total"],
						$ENomina["accrued_total"],
						$ENomina["total"]
					);
				}
			}
			
			/*
			* En ambiente prueba hay que enviar el test-set-id
			*/
			if ($ambiente == 2) {
				$tipo_doc_url .= "/".$dian_config["nomina"]["test_set_id"];
			}
			
			$payload 	= json_encode($ENomina, JSON_UNESCAPED_UNICODE);
			$curl_x = curl_init();

			curl_setopt_array($curl_x, array(
			  CURLOPT_URL => $tokenEmp.''.$tipo_doc_url,
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS => $payload,
			  CURLOPT_HTTPHEADER => array(
				'Accept: application/json',
				'Content-Type: application/json',
				'X-CSRF-TOKEN: ',
				'Authorization: Bearer '.$tokenPass
			  ),
			));

			$result = curl_exec($curl_x);
			$codcurl = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
			curl_close($curl_x);

		}
		
		$datax = json_encode($ENomina, JSON_UNESCAPED_UNICODE);
		$result = json_decode($result, true);

		if ($tipo_api == 2) {

			if (!empty($result) || in_array($codcurl, [200, 201])) {

				$result["pdf"] 			= '';
				$result["response_xml"] = '';
				$result["request_xml"] 	= '';

				$codx 	= $result["number"];
				$cune 	= $result["cune"]; 
				$qr 	= $result["qrcode"];
				$state  = $result["dian_status"] == "DIAN_ACEPTADO" ? 2 : 1;

				$cunex 		= $cune;
				$cons_aux 	= $prefix.$cosns;
				$estadx 	= $state;

				$msgx = '';
				if (is_array($result["dian_messages"])) {
					foreach ($result["dian_messages"] as $value) { 
						$msgx .= str_replace("'", "", $value).PHP_EOL;
					}
				} else {
					$msgx = !empty($result["dian_messages"]) ? str_replace("'", "", $result["dian_messages"]) : "";
				}

				$msg .= ($tipo_doc != 1) ? $msgx : '';

				$result = str_replace("'", "", json_encode($result, JSON_UNESCAPED_UNICODE));
				
				$insert_table  = 'rh_nomina_dian';
				$insert_fields = [
					 'idprenomina' 		=> "'".$idprex."'",
					 'idpago' 			=> "'".$idpax."'",
					 'datos_json' 		=> "'".$datax."'",
					 'cune' 			=> "'".$cune."'",
					 'tipo' 			=> "'".$tipo_doc."'",
					 'respuesta_json' 	=> "'".$result."'",
					 'respuesta_dian' 	=> "'".$msgx."'",
					 'estado' 			=> "'".$state."'",
					 'consecutivo' 		=> "'".$codx."'",
					 'qr' 				=> "'".$qr."'",
					 'doc_nota' 		=> "'".$dnt."'",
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

				if ($statema == 0) {
					
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo=$cosns + 1 WHERE id_factp=$idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

				$state = $tipo_doc == 3 && $state == 2 ? 3 : $state;
				$state = $tipo_doc == 3 && $state == 1 ? 2 : $state;
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel = $state WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			} elseif (!empty($result)) {

				$cunex 		= '';
				$cons_aux 	= '';
				$estadx 	= 1;

				$msgx='';
				
				if (isset($result['message'])) {
					$msgx = str_replace("'","",$result['message']);
				} else {
					if (is_array($result['errors'])) {
						foreach ( $result['errors'] as $value) { 
							$msgx .= str_replace("'","",$value["error"]).PHP_EOL;
						}
					} else {
						$msgx = (isset($result['errors'])) ? str_replace("'","",$result['errors']) : "";
					}
				}

				$msg .= $msgx;
				$err .= ($tipo_doc != 1) ? 'Error de procesamiento, comuniquese con administrador del sistema' : '';

				if ($statema == 0) {
					
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo=$cosns + 1 WHERE id_factp=$idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=1 WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

				$result = str_replace("'", "", json_encode($result, JSON_UNESCAPED_UNICODE));
				$ctd = $prefix.$cosns;
				
				$insert_table  = 'rh_nomina_dian';
				$insert_fields = array(
					 'idprenomina' 		=> "'".$idprex."'",
					 'idpago' 			=> "'".$idpax."'",
					 'datos_json' 		=> "'".$datax."'",
					 'tipo' 			=> "'".$tipo_doc."'",
					 'respuesta_json' 	=> "'".$result."'",
					 'respuesta_dian' 	=> "'".$msgx."'",
					 'estado' 			=> "'1'",
					 'consecutivo' 		=> "'".$ctd."'",
					 'doc_nota' 		=> "'".$dnt."'",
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

			} else {

				$cunex 		= '';
				$cons_aux 	= '';
				$estadx 	= 1;

				if ($statema == 0) {
					
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo=$cosns + 1 WHERE id_factp=$idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
				
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=1 WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

				$err .= 'Error de procesamiento, comuniquese con administrador del sistema';
				$ctd = $prefix.$cosns;

				$insert_table  = 'rh_nomina_dian';
				$insert_fields = array(
					 'idprenomina' 		=> "'".$idprex."'",
					 'idpago' 			=> "'".$idpax."'",
					 'datos_json' 		=> "'".$datax."'",
					 'tipo' 			=> "'".$tipo_doc."'",
					 'estado' 			=> "'1'",
					 'consecutivo' 		=> "'".$ctd."'",
					 'doc_nota' 		=> "'".$dnt."'",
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
		
		if ($tipo_api == 1) {

			if (!empty($result) && $codcurl == 200) {
				$coddian = $result["codigo"];
				$result["xml"] = "";
				
				if (in_array($coddian, [200, 201, 202])) {
					$codx 	= $result["consecutivoDocumento"];
					$cune 	= $result["cune"]; 
					$qr 	= $result["qr"];
					$state  = $result["esvalidoDIAN"] == true ? 2 : 1;

					$cunex 		= $cune;
					$cons_aux 	= $prefix.$cosns;
					$estadx 	= $state;

					$msgx='';
					if(is_array($result["reglasRechazoDIAN"])){
						foreach($result["reglasRechazoDIAN"] as $value){ 
							$msgx .= str_replace("'","",$value).PHP_EOL;
						}
					}else{
						$msgx = (!empty($result["mensaje"])) ? str_replace("'","",$result["mensaje"]) : "";
					}

					$msg .= ($tipo_doc != 1) ? str_replace("'","",$msgx) : '';

					$result =str_replace("'","",json_encode($result,JSON_UNESCAPED_UNICODE));
					
					$insert_table  = 'rh_nomina_dian';
					$insert_fields = [
						 'idprenomina' 		=> "'".$idprex."'",
						 'idpago' 			=> "'".$idpax."'",
						 'datos_json' 		=> "'".$datax."'",
						 'cune' 			=> "'".$cune."'",
						 'tipo' 			=> "'".$tipo_doc."'",
						 'respuesta_json' 	=> "'".$result."'",
						 'respuesta_dian' 	=> "'".$msgx."'",
						 'estado' 			=> "'".$state."'",
						 'consecutivo' 		=> "'".$codx."'",
						 'qr' 				=> "'".$qr."'",
						 'doc_nota' 		=> "'".$dnt."'",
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

					$state = ($tipo_doc == 3 and $state == 2) ? 3 : $state;
					$state = ($tipo_doc == 3 and $state == 1) ? 2 : $state;
					
					
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=$state WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

				} elseif (!empty($result)) {

					$cunex 		= '';
					$cons_aux 	= '';
					$estadx 	= 1;

					
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=1 WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

					$err .= ($tipo_doc != 1) ? 'Error de procesamiento, comuniquese con administrador del sistema' : '';
					$result =str_replace("'","",json_encode($result,JSON_UNESCAPED_UNICODE));
					$ctd = $prefix.$cosns;
					
					$insert_table  = 'rh_nomina_dian';
					$insert_fields = array(
						 'idprenomina' 		=> "'".$idprex."'",
						 'idpago' 			=> "'".$idpax."'",
						 'datos_json' 		=> "'".$datax."'",
						 'tipo' 			=> "'".$tipo_doc."'",
						 'respuesta_json' 	=> "'".$result."'",
						 'estado' 			=> "'1'",
						 'consecutivo' 		=> "'".$ctd."'",
						 'doc_nota' 		=> "'".$dnt."'",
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

				} else {

					$cunex 		= '';
					$cons_aux 	= '';
					$estadx 	= 1;

					$err .= 'Error de procesamiento, comuniquese con administrador del sistema';
					$ctd = $prefix.$cosns;

					
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=1 WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
					
					$insert_table  = 'rh_nomina_dian';
					$insert_fields = array(
						 'idprenomina' 		=> "'".$idprex."'",
						 'idpago' 			=> "'".$idpax."'",
						 'datos_json' 		=> "'".$datax."'",
						 'tipo' 			=> "'".$tipo_doc."'",
						 'estado' 			=> "'1'",
						 'consecutivo' 		=> "'".$ctd."'",
						 'doc_nota' 		=> "'".$dnt."'",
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
				
				if($statema == 0){
					
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo=$cosns + 1 WHERE id_factp=$idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
		
		if ($tipo_api == 3) {
			
			$result["signature"] = '';
			$result["xml_base64_bytes"] = '';
			$result["pdf_base64_bytes"] = '';
			$result["zip_base64_bytes"] = '';
			$result["attached_document_base64_bytes"] = '';
			$result["application_response_base64_bytes"] = '';
			
			if ($codcurl == 200 && $result["is_valid"] == true) {

				$codx 	= $result["number"];
				$cune 	= $result["uuid"]; 
				$qr 	= $result["qr_code"];
				$state  = $result["status_code"] == "00" ? 2 : 1;

				$cunex 		= $cune;
				$cons_aux 	= $prefix.$cosns;
				$estadx 	= $state;
				
				$msgx = $result["status_message"];
				$msg .= $msgx . "<br>";
				
				$result = str_replace("'", "", json_encode($result, JSON_UNESCAPED_UNICODE));

				$insert_table  = 'rh_nomina_dian';
				$insert_fields = [
					 'idprenomina' 		=> "'".$idprex."'",
					 'idpago' 			=> "'".$idpax."'",
					 'datos_json' 		=> "'".$datax."'",
					 'cune' 			=> "'".$cune."'",
					 'tipo' 			=> "'".$tipo_doc."'",
					 'respuesta_json' 	=> "'".$result."'",
					 'respuesta_dian' 	=> "'".$msgx."'",
					 'estado' 			=> "'".$state."'",
					 'consecutivo' 		=> "'".$codx."'",
					 'qr' 				=> "'".$qr."'",
					 'doc_nota' 		=> "'".$dnt."'",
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

				if ($statema == 0) {
					
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo=$cosns + 1 WHERE id_factp=$idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

				$state = $tipo_doc == 3 && $state == 2 ? 3 : $state;
				$state = $tipo_doc == 3 && $state == 1 ? 2 : $state;
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel = $state WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;	
			} else {
				
				$cunex 		= '';
				$cons_aux 	= '';
				$estadx 	= 1;

				if (!empty($result["status_message"])) {
					$msgx = $result["status_message"];
					$err .= $result["status_message"] . "<br>";
				}
				
				if ($statema == 0) {
					
     $nm_select = "UPDATE rh_consecutivo_nomina SET consecutivo=$cosns + 1 WHERE id_factp=$idnum"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=1 WHERE id_t IN ($idprex)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

				$result = str_replace("'", "", json_encode($result, JSON_UNESCAPED_UNICODE));
				$ctd = $prefix.$cosns;
				
				$insert_table  = 'rh_nomina_dian';
				$insert_fields = array(
					 'idprenomina' 		=> "'".$idprex."'",
					 'idpago' 			=> "'".$idpax."'",
					 'datos_json' 		=> "'".$datax."'",
					 'tipo' 			=> "'".$tipo_doc."'",
					 'respuesta_json' 	=> "'".$result."'",
					 'respuesta_dian' 	=> "'".$msgx."'",
					 'estado' 			=> "'1'",
					 'consecutivo' 		=> "'".$ctd."'",
					 'doc_nota' 		=> "'".$dnt."'",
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
		
		$clientx= $vlr[5];
		$empl_aux_sueldo = $empl_sueldo;
		$cosns++;
	}
}

return json_encode(["msg" => $msg, "error" => $err], JSON_UNESCAPED_UNICODE);
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function time_laborado($fechainicial, $fechafinal)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
$date_1	= strtotime($fechainicial);
$aux_1	= date("d", $date_1);
$auxm_1	= date("m", $date_1);
$auxy_1	= date("y", $date_1);

$date_2	= strtotime($fechafinal);
$aux_2	= date("d", $date_2);
$auxm_2	= date("m", $date_2);
$auxy_2	= date("y", $date_2);

                     
$difAno = ($auxy_2 - $auxy_1)*360;
$difMes = ($auxm_2- $auxm_1)*30;
$difDia = ($aux_2 - $aux_1) + 1;   
if($difDia > 30){
  $difDia  = 30;
}
return $difAno +  $difMes +  $difDia ;
                          



$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_datos_api() {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function obtener_observaciones($string_observaciones) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function factura_electonica ($id_factura_new,$id_resulucion, $doc_aux = '', $pie_de_pagina = '') {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
				"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
				"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function obtener_tributos($tributo) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function nota_credito_electonica ($id_dev_new, $tipo_operacion_x = 13, $es_pos_electox = 0) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function nota_debito_electonica ($id_deb_new){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function nota_credito_directa_electonica ($id_cre_new){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function documento_soporte_x($idcausa, $provee, $id_resulucion){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function nota_doc_soporte_x($id_nota, $prov_nota, $idresulucion){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function replaceNewlinesWithSpaces($text)
{
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
    $text = str_replace("\t", "", $text);
    $text = str_replace("\n", "", $text);
    $text = str_replace("\r\n", "", $text);
    $text = str_replace("\r", "", $text);

    return $text;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function enviar_documento($datax, $factura_x, $new_id, $cliente_idx, $tipox, $doc_aux = ''){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function reenviar_documento($id_doc){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
						"email"                 => $datacli[1],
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function crear_resolucion($tipo_doc_x, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function update_resolucion($id_api, $tipo_docx, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function sincronizar_resolucion(){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function sincronizar_resolucion_dian(){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function estado_documento($cufe, $tipo_aux){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function estado_documento_x($cufex){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function documento_download($cufe, $tipo_aux){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function obtener_factura_adjuntos($factura_id) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function comprimir_adjuntos($factura_documento_id) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function usar_pdf_proveedor($documento_id, $documento_tipo) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function generar_pdf_base64($documento_id, $documento_tipo, $respuesta) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function envio_correo($cufe, $correo, $documento_tipo = 0, $documento_id = 0, $respuesta=[]) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  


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


$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function type_identifity($num){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function type_operations($text){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function impuesto_otro_articulox($productoart){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function otros_impuestos_compras_x($art){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  	

	 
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function digito_verificacionx($nit){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_resolucion_x($id){
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function verificar_documento($factura_dian_id) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function concat_by_comma($text) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	return "'" . implode("','", explode(",", $text)) . "'";

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function groupArrayBy($data, $field) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
  $groupedBy = [];
  
  foreach($data as $key => $value) {
    $groupedBy[$value[$field]][$key] = $value;
  }
  
  return $groupedBy;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getDateRange($startDate = '', $endDate = '') {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	$startDateFormated = date('d/m/Y', strtotime($startDate));
	$endDateFormated = date('d/m/Y', strtotime($endDate));

	return $startDate == $endDate ?  $startDateFormated : "$startDateFormated - $endDateFormated";

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function generateBarCode($number, $longitud = 12) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	$code = str_pad($number, $longitud, '0', STR_PAD_LEFT);
	$weightflag = true;
	$sum = 0;
	
	for ($i = strlen($code) - 1; $i >= 0; $i--) {
		$sum += (int) $code[$i] * ($weightflag ? 3 : 1);

		$weightflag = !$weightflag;
	}
	
	$code .= (10 - ($sum % 10)) % 10;
  
  	return $code;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function numero_de_dias_entre_fechas($fecha_1, $fecha_2) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	
	
	$d1 = strtotime($fecha_1 . "00:00:00");
    $d2 = strtotime($fecha_2 . "23:59:59");
 
    $diff = abs($d2 - $d1);
    $days = ceil($diff / (60 * 60 * 24));
 
    return $days == 0 ? 1 : $days;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function reemplazar_variables_en_documento($datos) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	$contenido = '';

	$contenido = str_replace('EMPLEADO_NOMBRES', $datos['empleado']['nombre_apellido'], $datos['contenido']);
	$contenido = str_replace('EMPLEADO_IDENTIFICACION', $datos['empleado']['identificacion'], $contenido);
	$contenido = str_replace('EMPLEADO_CARGO', $datos['empleado']['cargo'], $contenido);
	$contenido = str_replace('EMPLEADO_CIUDAD', $datos['empleado']['ciudad_nacimiento'], $contenido);
	$contenido = str_replace('FECHA_ACTUAL', date("d/m/Y"), $contenido);

	return $contenido;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function get_usuario_email() {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	 
      $nm_select = "SELECT email FROM sec_users WHERE login = '".$this->sc_temp_usr_login."'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_usuario_email = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_usuario_email[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_usuario_email = false;
          $ds_usuario_email_erro = $this->Db->ErrorMsg();
      } 
;

	return !empty($ds_usuario_email ) ? $ds_usuario_email[0][0] : '';
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function tiene_modulo($codigo = 0) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
if (!isset($_SESSION['module'])) {$_SESSION['module'] = "";}
if (!isset($this->sc_temp_module)) {$this->sc_temp_module = (isset($_SESSION['module'])) ? $_SESSION['module'] : "";}
  
	
	$arr_modulos = explode(";", $this->sc_temp_module);
	
	return in_array($codigo, $arr_modulos);

if (isset($this->sc_temp_module)) {$_SESSION['module'] = $this->sc_temp_module;}
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function tiene_atributos_en_articulos() {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT tiene_articulo_atributo FROM empresa_matriz LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tiene_atributo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tiene_atributo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tiene_atributo = false;
          $ds_tiene_atributo_erro = $this->Db->ErrorMsg();
      } 
;
	
	return !empty($ds_tiene_atributo ) ? $ds_tiene_atributo[0][0] : 0;
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function tiene_ptv_permiso_para($str_permisos = "", $permiso) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
  $permisos_disponibles = explode(";", $str_permisos);
  
  return in_array($permiso, $permisos_disponibles);

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function help_formatear_numero($valor) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
    $decimales = ($valor - floor($valor)) * 100;

    if ($decimales > 0) {
        $valor_formateado = number_format($valor, 2, ',', '.');
    } else {
        $valor_formateado = number_format($valor, 0, ',', '.');
    }

    return $valor_formateado;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getCountry($value, $key = "code") {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getDepartment($value, $key = "code") {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getMunicipality($value, $key = "code") {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getTypeWorker($value, $key = "code") {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getValueFromArray($data, $key, $value) {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
  
	foreach ($data as $item) {
		if ($item[$key] === $value) {
			return $item;
		}
	}
	return null;

$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
}
function getAPICloudConfiguracion() {
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_rh_nominas_mensual_dian_service($nmgp_val);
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
            nm_limpa_str_blank_rh_nominas_mensual_dian_service($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_rh_nominas_mensual_dian_service") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_rh_nominas_mensual_dian_service']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
       nm_limpa_str_blank_rh_nominas_mensual_dian_service($_SESSION["nit_emp"]);
   }
   if (isset($_GET["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_GET["nit_emp"];
       nm_limpa_str_blank_rh_nominas_mensual_dian_service($_SESSION["nit_emp"]);
   }
   if (!isset($_SESSION["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_rh_nominas_mensual_dian_service";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_rh_nominas_mensual_dian_service' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_rh_nominas_mensual_dian_service' == $sReferer || 'blank_rh_nominas_mensual_dian_service_' == substr($sReferer, 0, 38))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_rh_nominas_mensual_dian_service')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_rh_nominas_mensual_dian_service']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_rh_nominas_mensual_dian_service_erro.php");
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
                nm_limpa_str_blank_rh_nominas_mensual_dian_service($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($nit_emp)) 
       {
           $_SESSION['nit_emp'] = $nit_emp;
           nm_limpa_str_blank_rh_nominas_mensual_dian_service($_SESSION["nit_emp"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_rh_nominas_mensual_dian_service = new blank_rh_nominas_mensual_dian_service_apl();
   $contr_blank_rh_nominas_mensual_dian_service->controle();
//
   function nm_limpa_str_blank_rh_nominas_mensual_dian_service(&$str)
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

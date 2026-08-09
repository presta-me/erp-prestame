<?php
   include_once('blank_hotel_gestion_habitaciones_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_hotel_gestion_habitaciones_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_hotel_gestion_habitaciones"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "deiverjulio"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20201222"; 
      $this->nm_hr_criacao   = "164602"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20221212"; 
      $this->nm_hr_ult_alt   = "183743"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_hotel_gestion_habitaciones';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['actual_lang']) || $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['actual_lang'] = $this->str_lang;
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
          include_once("blank_hotel_gestion_habitaciones_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_hotel_gestion_habitaciones"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_hotel_gestion_habitaciones"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_hotel_gestion_habitaciones_erro.class.php"); 
      $this->Erro = new blank_hotel_gestion_habitaciones_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_hotel_gestion_habitaciones'); 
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
      if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcXGZ9XGHAvCV5BqHgrKDkBOHEF/HMB/DcFYZ1F7Z1rYHQFaHgrKZSJ3V5FaVoXGHQNwZ9XGHIrKHQBqHuNOVcFeDWXCDoJsDcBwH9B/Z1rYHQJwHgveHArCV5B7ZuJsHQXsH9BiD1veHuJwDMvOVIB/DWXKDoXGHQBsZkBiHAvmZMB/DMveVkJqHEB3VoFGHQXsH9FUHAN7HQNUDMzGVIB/DWB3DoXGDcFYH9BOHIveHQNUDMvCHENiDuXKDoF7D9XsDQJsDSBYV5FGHgNKDkBsV5X/VEBiDcNmZkFGHIrwHuFUHgBYHENiH5BmVoFGHQXOZSBiD1BeHuB/HgvOVcFeHEBmDoXGHQBqZkBiHANOHQFaHgNOHErsDurmVoFGHQXsDQFUD1veHQFaDMBOVcXKHEBmVoBqD9BsZ1F7DSrYD5rqDMrYZSJ3DurmZuJsHQNmDQFUD1vOVWJwHgvOVcXKDWBmDoXGHQBiZSBqHABYHQNUHgBeHEJqDWFGVoFGDcXGH9BiDSN7HQNUDMvmDkBsV5BmDoXGHQXGZSBOHArKHQFaHgNOHErsH5X/DoF7D9XsDQJsDSBYV5FGHgNKDkBsHEX/VEBiHQXOH9BqHArYHQJeDMveVkJqDWBmVoFGHQFYH9BiHINaV5BqHgvOVIBsDuFGDoXGDcNmZkBiHAvmZMBOHgBeZSJqDuXKVoFGDcBiH9BiHAvOVWJsDMvmVIB/DWB3VoBqD9BsZ1F7DSrYD5rqDMrYZSJ3HEB7ZuJsHQXOZSFUHANOV5FaDMrYZSNiDWrmDoXGHQXGZSBqDSNOHuFaHgrKHErCHEB3VoFGHQBiZ9XGHINaVWXGDMvmZSJqH5XKDoXGHQBiZSBOHINKD5JeHgNKHErsH5FGDoF7D9XsDQJsDSBYV5FGHgNKDkFCH5FqVoBqDcNwH9FaHArKD5NUDEvsHEFiDuJeDoFUHQJKZ9F7DSvCV5JwDMBOVcrsDWJeVoraDcJUH9FaHAN7D5NUDEBOHAFKDWF/HINUD9JKDQX7HIBeD5JwHuzGZSJ3V5X7HIX7DcJUZ1FaD1rKHuBODMBYHEXeHEFaVoB/HQXGZSFGHAvCVWBqDMrwDkFCDuX7VEF7D9BiH9FaHAN7D5FaDEBOZSJGH5BmDoB/D9NwZSX7D1BeV5BOHuvmVcFCDWXCVENUDcBqH9B/HABYD5JeDMzGHAFKV5XKDoF7D9XsDQJsDSBYV5FGHgNKDkFCH5FqVoBqDcNwH9B/HIveD5FaDErKZSJGH5F/DoFUD9NmDQJsHABYV5BOHgvsVcFCDWXCVorqD9XOH9FaD1rwV5FaDErKVkJGDWXCVoB/D9NwH9BiHAveD5NUHgNKDkBOV5FYHMBiD9JmZkBiHANOHQBOHgNKHEXeH5FGZuXGD9NwZ9rqZ1BYHQBODMrYDkBOV5F/HMBqHQBsZkFGD1rwHQBiHgvCHArCDWF/VoBiDcJUZSX7Z1BYHuFaDMrwDkBODWJeDoJeDcBqZ1B/Z1NOV5JsDMNKZSXeDuJeDoB/D9NmDQJsHABYD5rqHgrYDkBODuX7DoraD9XOH9FaD1rKV5JeDEBOZSXeV5XCDoFUD9JKDQJsHArYV5X7HuvmVcFCH5XCVoB/DcBqH9B/DSrYD5FaDEBOVkXeDWFqDoXGHQXGH9FGHAveD5BOHuzGVcFeDWXCDoJsDcBwH9B/Z1rYHQJwHgBeHEFiV5B3DoF7D9XsDuFaHAveVWBqDMvsVcB/V5X7HMJwHQFYZ1FaHIBeZMFaHgBYHEBUH5FYVoX7D9NwDQX7Z1rwHuBOHgvOVIFCDWFaHMBiD9BsVIraD1rwV5X7HgBeHEFiDWFqDoBODcXOZSX7HANOV5BOHuNODkBOV5F/VEBiDcJUZkFGHArKV5FUDMrYZSXeV5FqHIJsHQBiZ9XGHANKV5BODMvOZSNiDWXKVoX7HQNmZkBiHAN7HQJwDEBODkFeH5FYVoFGHQJKDQBqHAN7D5rqDMzGVIBsDuX7HINUD9BiZkFGHABYD5BqDErKHErsDWXCHIrqD9NmZ9XGHAveD5rqDMvmVcFKV5BmVoBqD9BsZkFGHArKHQJsDEBOHEFiDWFqVoJsDcJeDQX7Z1N7D5JsHuzGVIBOV5FGVoFaHQBsZ1F7HArYV5FGDMzGZSXeDWX7VoFaD9XsZSBiHAveD5NUHgNKDkBOV5FYHMBiHQBqZkFUZ1vmD5Bq";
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['embutida_init']) 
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
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_hotel_gestion_habitaciones']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_hotel_gestion_habitaciones_apl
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

      $this->Ini = new blank_hotel_gestion_habitaciones_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_hotel_gestion_habitaciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_hotel_gestion_habitaciones']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_hotel_gestion_habitaciones']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_hotel_gestion_habitaciones'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_hotel_gestion_habitaciones']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_hotel_gestion_habitaciones']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_hotel_gestion_habitaciones') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_hotel_gestion_habitaciones']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_hotel_gestion_habitaciones")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_hotel_gestion_habitaciones']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_hotel_gestion_habitaciones']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_hotel_gestion_habitaciones']['exit'];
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
      include_once($this->Ini->path_aplicacao . "blank_hotel_gestion_habitaciones_erro.class.php"); 
      $this->Erro      = new blank_hotel_gestion_habitaciones_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
  $this->ifUserNotLoggedRedirToAppLogin();
?>
<!doctype html>
<html lang="es">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Play FONTS -->
		<link href="https://fonts.googleapis.com/css?family=Play&display=swap" rel="stylesheet">
		<!-- Bootstrap CSS -->

		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
		
		<!-- FontAwesome KIT -->
		<!--<link rel="stylesheet" href="/_lib/prod/third/font-awesome/css/all.min.css"> /scriptcase/prod -->
		<link rel="stylesheet" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css">
		
		<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.5.0/css/bootstrap4-toggle.min.css" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
		
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.11/dist/css/select2.min.css">
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-theme@0.1.0-beta.10/dist/select2-bootstrap.min.css">
		<!-- TODO: SUBIR LIBRERIA EXTERNA select2-bootstrap4 -->
		<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'select2-bootstrap4', 'select2-bootstrap4.min.css'); ?>" />

		<title>Panel de habitaciones</title>
		<style>
			html {
				font-size: 1rem;
			}

			@include media-breakpoint-up(sm) {
				html {
					font-size: 1.2rem;
				}
			}

			@include media-breakpoint-up(md) {
				html {
					font-size: 1.4rem;
				}
			}

			@include media-breakpoint-up(lg) {
				html {
					font-size: 1.6rem;
				}
			}
			body{
				
				background: #f8f9fd; 
				font-family: Play, Nunito, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
			}
			.order-card {
				color: #fff;
			}

			.bg-c-blue {
				background: linear-gradient(45deg,#4099ff,#73b4ff);
			}

			.bg-c-green {
				
				background: linear-gradient(45deg,#2edc56,#5ae079);
			}

			.bg-c-yellow {
				background: linear-gradient(45deg,#FFB64D,#ffcb80);
			}

			.bg-c-pink {
				background: linear-gradient(45deg,#FF5370,#ff869a);
			}
			.card {
				
				-webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
				box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
				border: none;
				margin-bottom: 30px;
				-webkit-transition: all 0.3s ease-in-out;
				transition: all 0.3s ease-in-out;
			}

			.card .card-block {
				padding: 10px 25px;
			}

			.order-card i {
				font-size: 26px;
			}

			.f-left {
				float: left;
			}

			.f-right {
				float: right;
			}

			hr {
				margin-top: 1rem;
				margin-bottom: 1rem;
				border: 0;
				border-top: 1px solid rgba(0, 0, 0, 0.1);
			}
			
			html {
				position: relative;
				min-height: 100%;
			}
			body {
				
				margin-bottom: 60px;
			}
			.footer {
				position: absolute;
				bottom: 0;
				width: 100%;*/
				
				height: 60px;
				line-height: 60px; 
				background-color: #f5f5f5;
			}
			.footer a {
				color: #6c757d!important;
				text-decoration: none !important;
			}
			.footer a:hover {
				color: #001c53 !important;
			}

			.card-room {
				box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23) !important;
			}
			.card-room:hover {
				box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23) !important;
			}
			.toggle.btn.btn-dark {
				border-top-left-radius: 0 !important;
				border-bottom-left-radius: 0 !important;
			}
			.date-text {
				font-size: 18px;
				margin-right: 15px;
			}
			#cardOptions {
				cursor: pointer;
			}
			.btn-sq-sm {
				
				height: 50px !important;
				font-size: 10px;
			}
			.select-box {
				-webkit-tap-highlight-color: rgba(0,0,0,0);
				font-family: "Helvetica Neue",Helvetica,Arial,sans-serif;
				font-size: 14px;
				box-sizing: border-box;
				float: right!important;
				cursor: pointer;
				border: 1px solid #ddd;
				background: #fff;
				color: #1d3b4a;
				padding: 8px;
				line-height: 18px;
				border-radius: 4px;
				border-width: 0 1px 4px;
			}
			
			.bg-dark-green {
				background-color: #1b5e20 !important;
			}
			
			.dropdown-menu .dropdown-item:focus, .dropdown-menu .dropdown-item:hover {
				color: rgb(255, 255, 255);
				background-color: rgb(0, 123, 255);;
				text-decoration: none;
			}
			
			.dropdown-menu {
				border: 1px solid #CCC !important;
				border-color: rgba(0,0,0,.2) !important;
				box-shadow: 0 2px 10px rgba(0,0,0,.2) !important;
			}
			
			.checkin-activos {
				max-height: 320px;
				overflow-y: auto;
				overflow-x: hidden;
				height: auto !important;
			}
			
			::-webkit-scrollbar-thumb {
				background-clip: padding-box;
				background-color: rgba(0,0,0,.3);
				border: 5px solid transparent;
				border-radius: 10px;
				min-height: 20px;
				min-width: 20px;
				height: 5px;
				width: 5px;
			}
			::-webkit-scrollbar {
				height: 15px;
				width: 15px;
				background: white;
			}
			::-webkit-scrollbar-button {
				height: 0;
				width: 0;
			}
			.table-input-cant {
				
				text-align: center;
				display: block;
				top:0;
				left:0;
				margin: 0;
				height: 100%;
				width: 100%;
				border: none;
				padding: 5px;
				box-sizing: border-box;
			}
			.btn-mixed {
				border-color: #ffffff;
				background: -webkit-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: -moz-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: -o-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
			}
			.text-mixed {
				background: #FEC107;
				background: -webkit-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: -moz-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
			}
			.badge-mixed {
				color: #ffffff;
				background: -webkit-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: -moz-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: -o-linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
				background: linear-gradient(to bottom right, #FEC107 45%, #007AFF 55%);
			}
		</style>
	</head>
	<body>
		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content">
				<nav class="navbar navbar-expand navbar-light bg-white topbar mb-2 static-top shadow">
					<div id="reportrange" class="select-box">
						<i class="fa fa-calendar"></i>&nbsp;
						<span></span> <i class="fa fa-caret-down"></i>
					</div>
					
					<div class="dropdown ml-2" id="counterCheckin">
						<button class="btn btn-primary dropdown-toggle" type="button" id="dropdownActiveCheckin" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >
							Sin facturar <span class="badge badge-pill badge-light" id="counter">0</span>
						</button>
						<div class="dropdown-menu ml-auto" aria-labelledby="dropdownActiveCheckin" id="myDropdown">
							<h6 class="dropdown-header border-bottom text-center text-body font-weight-bold">CHECK-IN PENDIENTES A FACTURAR</h6>
							<!--<div class="form-group p-2">
								<input type="text" class="form-control hide" id="checkinSearch" placeholder="Buscar..." autocomplete="off" disabled>
							</div>-->
							<div class="checkin-activos" id="checkinActivos"></div>
						</div>
					</div>
					
					<!--<a href="#" class="text-decoration-none text-muted mx-2" onclick="< ?php $this->abreTab(1, 'Calendario', 'calendar_hotel_calendario');?>">
						<i class="far fa-calendar-alt fa-2x align-middle mr-1" title="Calendario"></i>
					</a>-->

					<!-- Topbar Navbar -->
					<div class="navbar-nav ml-auto">
						<div class="input-group">
							<input type="text" id="search" class="form-control" placeholder="" disabled>
							<div class="input-group-append">
								<button id="reloadPanel" onclick="reloadPanel(); return false;" class="btn btn-secondary" type="button" title="Refrescar datos">
									<i class="fa fa-sync-alt"></i>
								</button>
							</div>
							<!--<div>
								<input id="toggle-event" type="checkbox" checked data-toggle="toggle" data-width="130"  data-onstyle="dark" data-on="Habitaciones" data-off="Ambientes">
								<div id="console-event"></div>
							</div>-->
						</div>
					</div>

				</nav>
			</div>
		</div>
		
		<div class="container-fluid">
			
			<div class="row">

				<!-- HABITACIONES -->
				<div class="col-xl-8 col-lg-7">
					<div class="card shadow mb-4">
						<!-- Card Header - Dropdown -->
						<div class="card-header d-flex flex-row align-items-center justify-content-between">
							<h6 class="m-0 font-weight-bold text-primary">LISTADO HABITACIONES / AMBIENTES</h6>
							<div id="panel_filter">
								<div class="input-group input-group-sm">
									<div class="input-group-prepend">
										<label class="input-group-text" for="filtro_id">FILTRAR POR:</label>
									</div>
									<select class="custom-select" id="filtro_id">
										<option value="0" selected>Ninguno</option>
										<option value="1">Habitaciones</option>
										<option value="2">Ambientes</option>
										<option value="3">Opcionales</option>
									</select>
								</div>
							</div>
						</div>
						<div id="cant_estados" class="p-2 border-bottom text-center"></div>
						<!-- Card Body -->
						<div class="card-body overflow-auto" id="panel_habitaciones" style="height: 500px;"></div>
					</div>
				</div>

				<!-- DETALLES -->
				<div class="col-xl-4 col-lg-5">
					<div class="card shadow mb-4">
						<!-- Card Header - Dropdown -->
						<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
							<h6 class="m-0 font-weight-bold text-primary">DETALLES</h6>
							<div id="btns-resumen">
							</div>
						</div>
						<div id="btn_habitacion" class="p-2 border-bottom text-center"></div>
						<!-- Card Body -->
						<div id="dt_habitacion" class="card-body overflow-auto text-center" style="height: 500px;"></div>
					</div>
				</div>

			</div>
			
		</div> 
		
		<!-- MODAL RESERVA -->
		<div class="modal fade" id="reservaModal" tabindex="-1" role="dialog" aria-labelledby="reservaModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="reservaModalLabel">Crear reserva</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form id="reservaForm" name="reserv" role="form">
						<div class="modal-body">
							<label for="cliente" class="col-form-label">Cliente <span class="text-danger">*</span></label>
							<div class="form-row">
								<div class="input-group input-group-sm form-group col-md-12">
									<select id="cliente" class="form-control form-control-sm" name="cliente"></select>
									<div class="input-group-append">
										<button class="btn btn-xs btn-outline-secondary" type="button" id="new-cliente" 
												onclick="<?php $this->abreTab(11, 'Cliente', 'form_clientes', 'new_cliente=1&type_conf=1');?>">
											Nuevo cliente
										</button>
									</div>
								</div>
							</div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="datetimes" class="col-form-label">Checkin - Checkout <span class="text-danger">*</span></label>
									<input type="text" class="form-control form-control-sm" id="datetimes" name="datetimes" autocomplete="off">
								</div>
								<div class="form-group col-md-6">
									<label for="tarifa_id" class="col-form-label">Tarifa <span class="text-danger">*</span></label>
									<select class="form-control form-control-sm" id="tarifa_id" name="tarifa_id"></select>
								</div>
								<div class="form-group col-md-12">
									<label for="habitacion" class="col-form-label">Habitación <span class="text-danger">*</span></label>
									<select class="form-control form-control-sm" id="res_habi" disabled></select>
								</div>
							</div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="cant_adultos" class="col-form-label">Cantidad de adultos</label>
									<input type="number" class="form-control form-control-sm" id="cant_adultos" name="cant_adultos" value="1">
								</div>
								<div class="form-group col-md-6">
									<label for="cant_ninos" class="col-form-label">Cantidad de niños</label>
									<input type="number" class="form-control form-control-sm" id="cant_ninos" name="cant_ninos" value="0">
								</div>
							</div>
							<div class="form-row">
								<div class="form-group col-md-12">
									<label for="res_observacion">Observación</label>
    								<textarea class="form-control form-control-sm" id="res_observacion" name="res_observacion" rows="3"></textarea>
								</div>
							</div>
							<div class="form-row">
								<input type="hidden" class="form-control" id="habitacion" name="habitacion">
								<input id="type" name="type" type="hidden" value="2">
								<small class="form-text text-danger">
								  * Campos obligatorios.
								</small>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Volver</button>
							<button type="submit" id="submitReserva" class="btn btn-primary">Enviar</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- FOOTER -->
		<footer class="footer">
			<div class="container text-center">
				<span class="text-muted"><a href="http://www.terapps.net" target="_blank">TERAPPS TECNOLOGÍA INFORMÁTICA S.A.S</a> &copy; <?php echo date("Y"); ?></span>
			</div>
		</footer>

		<!-- Optional JavaScript -->
		<!-- jQuery first, then Popper.js, then Bootstrap JS -->
		<script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
		
		<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.5.0/js/bootstrap4-toggle.min.js"></script>
		<script src="https://cdn.jsdelivr.net/combine/npm/moment@2,npm/moment@2/locale/es.min.js"></script>
		<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
		
		<script src="https://cdn.jsdelivr.net/combine/npm/select2@4,npm/select2@4/dist/js/i18n/es.min.js"></script>
		
		<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.1/dist/jquery.validate.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
		<script>
			
			function color_estado(room, opcion = 0) {
				if (room.estado == 1 && room.es_opcional == 0 && room.bloqueada == 0) {
					
					return opcion ? 'text-success' : 'btn-success';
					
				} else if (room.estado == 2 &&  room.bloqueada == 0) {
					
					return opcion ? 'text-warning' : 'btn-warning'; 
					
				} else if (room.estado == 3  && room.bloqueada == 0) {
					
					return opcion ? 'text-primary' : 'btn-primary';
					
				} else if (room.estado == 4  && room.bloqueada == 0) {
					
					return opcion ? 'text-primary' : 'btn-primary btn-mixed';
					
				} else if (room.es_opcional == 1 && room.bloqueada == 0) {
					
					return opcion ? 'text-secondary' : 'btn-secondary';
					
				} else if (room.bloqueada > 0) {
					
					return opcion ? 'text-danger' : 'btn-danger';
					
				}
			}
			
			function titulo_estado(room) {
				if (room.estado == 1 && room.bloqueada == 0) {
					return 'Disponible';
				} else if (room.estado == 2 && room.bloqueada == 0) {
					return 'Reservada';
				} else if (room.estado == 3 && room.bloqueada == 0) {
					return 'Ocupada';
				} else if (room.estado == 4 && room.bloqueada == 0) {
					return 'Ocupada';
				} else if (room.bloqueada > 0) {
					if (room.bloqueada == 2) {
						return 'Bloqueada';
					} else {
						return 'En aseo';
					}
				}
			}
			
			function icono_estado(room, size = '') {
				if (room.estado == 1 && room.bloqueada == 0 && room.es_ambiente == 0) {
					return '<i class="fas fa-door-open '+ size +'"></i>';
				} else if (room.estado == 2 && room.bloqueada == 0 && room.es_ambiente == 0) {
					return '<i class="fas fa-door-open '+ size +'"></i>';
				} else if (room.estado == 3 && room.bloqueada == 0 && room.es_ambiente == 0) {
					return '<i class="fas fa-door-closed '+ size +'"></i>';
				} else if (room.estado == 4 && room.bloqueada == 0 && room.es_ambiente == 0) {
					return '<i class="fas fa-door-closed '+ size +'"></i>';
				} else if (room.bloqueada > 0) {
					if (room.bloqueada == 2) {
						return '<i class="fas fa-lock '+ size +'"></i>';
					} else {
						return '<i class="fas fa-broom '+ size +'"></i>';
					}
				} else if (room.es_ambiente == 1) {
					return '<i class="fas fa-swimming-pool '+ size +'"></i>';
				}
			}
			
			function get_botones(room) {
				var botones = '';
				var btns = { 
					"bloquear": '<button id="btn_hab_bloquear" class="mr-1 btn btn-sm btn-danger">Bloquear</button>',
					"desbloquear": '<button id="btn_hab_desbloquear" class="mr-1 btn btn-sm btn-success">Desbloquear</button>',
					"reservar": '<button class="mr-1 btn btn-sm btn-info" data-toggle="modal" data-target="#reservaModal">Reservar</button>',
					"ver_reserva": 
					'<div id="btn_reserv" class="btn-group">'+
						'<button class="mr-1 btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownReserva" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'+
							'Reserva'+
						'</button>'+
						'<div class="dropdown-menu dropdown-menu-right text-center bg-light" aria-labelledby="dropdownReserva">'+
							'<a id="btn_reserv_show" class="dropdown-item text-left" href="#"><i class="fas fa-eye mr-1 text-info"></i>Ver reserva</a>'+
							'<a id="btn_reserv_doc" class="dropdown-item text-left" href="#"><i class="fas fa-file-pdf mr-1 text-danger"></i>Documento</a>'+
						'</div>'+
					'</div>',
					"anular_reserva": '<button id="btn_anular_reserv" class="mr-1 btn btn-sm btn-warning">Anular</button>',
					"registar": '<button id="btn_registro" class="mr-1 btn btn-sm btn-primary">Registrar</button>',
					"ver_registro": 
					'<div id="btn_checkin" class="btn-group">'+
						'<button class="mr-1 btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownCheckin" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'+
							'Check-in'+
						'</button>'+
						'<div class="dropdown-menu dropdown-menu-right text-center bg-light" aria-labelledby="dropdownCheckin">'+
							'<a id="btn_checkin_show" class="dropdown-item" href="#"><i class="fas fa-eye mr-1 text-info"></i>Ver check-in</a>'+
							'<a id="btn_checkin_doc" class="dropdown-item" href="#"><i class="fas fa-file-pdf mr-1 text-danger"></i>Documento</a>'+
						'</div>'+
					'</div>',
					"alargue_registro": '<button id="btn_checkin_hospedaje" class="mr-1 btn btn-sm btn-success" title="Modificar hospedaje">Hospedaje</button>'
					/*"alargue_registro": '<button id="btn_checkin_alargue" class="mr-1 btn btn-sm btn-success" title="Modificar hospedaje"><i class="fas fa-plus-square"></i></button>',//8
					"disminuir_registro": '<button id="btn_checkin_disminuir" class="mr-1 btn btn-sm btn-warning" title="Disminuir estadía"><i class="fas fa-minus-square text-white"></i></button>'//9*/
				};
				
				switch (room.estado) {
					case 1:
						if (room.es_opcional == 1) {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear;
							}
						} else {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear + btns.reservar + btns.registar;
							}
						}
						break;
					case 2:
						if (room.es_opcional == 1) {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear + btns.ver_reserva;
							}
						} else {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear + btns.ver_reserva;
							} else {
								botones = btns.bloquear + btns.anular_reserva + btns.registar + btns.ver_reserva;
							}
						}
						break;
					case 3:
						if (room.es_opcional == 1) {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear + btns.alargue_registro + btns.ver_registro;
							}
						} else {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear + btns.ver_registro;
							} else {
								botones = btns.bloquear + btns.alargue_registro + btns.ver_registro;
							}
						}
						break;
					case 4:
						if (room.es_opcional == 1) {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear + btns.alargue_registro + btns.ver_registro;
							}
						} else {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear + btns.ver_registro;
							} else {
								botones = btns.bloquear + btns.alargue_registro + btns.ver_registro;
							}
						}
						break;
					default:
						if (room.es_opcional == 1) {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear;
							}
						} else {
							if (room.bloqueada > 0) {
								botones = btns.desbloquear;
							} else {
								botones = btns.bloquear;
							}
						}
						break;
				}
				return botones;
			}
			
			function show_habitaciones(fecha_ingreso, fecha_salida) {
				$.ajax({
					type: "POST",
					url: "../blank_gestion_service/index.php",
					cache: false,
					data: {
						type: 5,
						fecha_ingreso,
						fecha_salida
					},
					success: function(response) {
						var habitaciones = JSON.parse(response);
						var panel = $("#panel_habitaciones");
						var contador = $("#cant_estados");
						var filtro = $("#panel_filter");
						var checkin_counter = $("#counter");
						var checkin_activos = $("#checkinActivos");
						
						
						contador.empty();
						panel.empty();
						filtro.empty();
						checkin_counter.empty();
						checkin_activos.empty();
						$("#dt_habitacion").empty();
						$("#btn_habitacion").empty();
						
						if (habitaciones.success) {
							
							var itemsActivos = '';
							
							checkin_counter.append(habitaciones.checkins_activos.cantidad);
							
							if (habitaciones.checkins_activos.datos.length) {
								$.each(habitaciones.checkins_activos.datos, function (index, item) {
									
									var estado_class = item.estado == -1 ? 'bg-dark-green' : '';
									var estado = item.estado == -1 ? 'RE-ACTIVADO' : 'ACTIVO';
									
									itemsActivos += 
										'<a class="dropdown-item" href="#" onclick="verCheckin('+item.id+');return false;" title="Ver CHECKIN">'+
											'<div class="d-flex justify-content-between align-items-center"><span><span class="font-weight-bold">'+item.serial+'</span> - '+item.cliente+'</span> <span class="badge badge-success ml-1 '+estado_class+'">'+estado+'</span></div>'+
										'</a>';
								});	
							} else {
								itemsActivos = '<p class="mt-3 text-center">No hay pendientes!</p>'
							}
							
							checkin_activos.append(itemsActivos);
							
							filtro.append(
								 '<div class="input-group input-group-sm">'
								+	'<div class="input-group-prepend">'
								+		'<label class="input-group-text" for="filtro_id">FILTRAR POR:</label>'
								+	'</div>'
								+	'<select class="custom-select" id="filtro_id">'
								+		'<option value="0" selected>Ninguno</option>'
								+		'<option value="1">Habitaciones</option>'
								+		'<option value="2">Ambientes</option>'
								+		'<option value="3">Opcionales</option>'
								+	'</select>'
								+'</div>'
							);
							
							contador.append(
								'<span class="mr-3" data-toggle="tooltip" data-placement="top" title="Disponibles">'
								+	'<i class="fas fa-door-open text-success fa-2x"></i>' 
								+	'<span class="badge badge-pill badge-success">'
								+ 		habitaciones.cantidad.disponibles 
								+	'</span>'
								+'</span>'
								+'<span class="mr-3" data-toggle="tooltip" data-placement="top"  title="Reservadas">'
								+	'<i class="fas fa-door-open text-warning fa-2x"></i>' 
								+	'<span class="badge badge-pill badge-warning">'
								+ 		habitaciones.cantidad.reservadas 
								+	'</span>'
								+'</span>'
								+'<span class="mr-3" data-toggle="tooltip" data-placement="top"  title="Ocupadas">'
								+	'<i class="fas fa-door-closed text-primary fa-2x"></i>' 
								+	'<span class="badge badge-pill badge-primary">'
								+ 		habitaciones.cantidad.ocupadas 
								+	'</span>'
								+'</span>'
								+'<span class="mr-3" data-toggle="tooltip" data-placement="top"  title="Ocupadas / Reservadas">'
								+	'<i class="fas fa-door-closed text-mixed fa-2x"></i>' 
								+	'<span class="badge badge-pill badge-mixed">'
								+ 		habitaciones.cantidad.ocupado_reservado 
								+	'</span>'
								+'</span>'
								+'<span class="mr-3" data-toggle="tooltip" data-placement="top"  title="Opcionales">'
								+	'<i class="fas fa-door-closed text-secondary fa-2x"></i>' 
								+	'<span class="badge badge-pill badge-secondary">'
								+		habitaciones.cantidad.opcionales 
								+	'</span>'
								+'</span>'
								+'<span data-toggle="tooltip" data-placement="top"  title="Bloqueadas / Aseo">'
								+	'<i class="fas fa-lock text-danger fa-2x"></i> <i class="fas fa-broom text-danger fa-2x"></i>' 
								+	'<span class="badge badge-pill badge-danger">'
								+		habitaciones.cantidad.bloqueadas 
								+	'</span>'
								+'</span>'
							);

							$.each(habitaciones.data, function(index, habitacion) {	
								var cod_grupo = habitacion.cod_principal_grp ? '<small title="Grupo"><i class="fas fa-users"></i> '+habitacion.cod_principal_grp+'</small>' : '';
								var prefix = 'H.';
								var tipo = "rooms";
								
								if (habitacion.es_opcional == 1 && habitacion.es_ambiente == 0) {
									prefix = 'OP.';
									tipo = "optionals";
								} else if (habitacion.es_ambiente == 1) {
									prefix = 'A.';
									tipo = "places";
								}
								
								var btn_habitacion = $(
									'<button type="button" class="'+tipo+' hbt btn btn-md '+color_estado(habitacion)+' font-weight-bold m-1" title="'+titulo_estado(habitacion)+'">'
									+	cod_grupo
									+	'<br>'
									+	icono_estado(habitacion, 'fa-2x')+'<br>'
									+	prefix + habitacion.codigo
									+'</button>'
								);

								btn_habitacion.data('room', habitacion.id);

								panel.append(btn_habitacion);
							});
							
						} else {
							
							Swal.fire({
							  icon: 'error',
							  title: 'Oops...',
							  text: 'Algo salio mal, aún no tiene habitaciones configuradas!'
							});
							
						}
						
					},
					error: function(){
						alert("Error");
					}
				});
			}
			
			function formatNumber(i) {
			  return i.toFixed(2).replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
			}
			
			$(function() {
				
				
				$('input[name="datetimes"]').daterangepicker({
					startDate: moment(), 
					endDate: moment().add(1, 'days'), 
					locale: {
						format: 'YYYY-MM-DD', 
						"separator": " - ",
						"applyLabel": "Aplicar",
						"cancelLabel": "Cancelar",
						"fromLabel": "DE",
						"toLabel": "HASTA",
						"customRangeLabel": "Personalizado",
						"daysOfWeek": [
							"Dom",
							"Lun",
							"Mar",
							"Mie",
							"Jue",
							"Vie",
							"Sáb"
						],
						"monthNames": [
							"Enero",
							"Febrero",
							"Marzo",
							"Abril",
							"Mayo",
							"Junio",
							"Julio",
							"Agosto",
							"Septiembre",
							"Octubre",
							"Noviembre",
							"Diciembre"
						],
						"firstDay": 1
					}
				});
			});
			
			$(function() {
				
				var start = moment(); 
				var end = moment().add(1, 'days'); 

				function cb(start, end) {
					$('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
					
					show_habitaciones(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
					
					
					sessionStorage.setItem("date_start", start.format('YYYY-MM-DD'));
					sessionStorage.setItem("date_end", end.format('YYYY-MM-DD'));
				}

				$('#reportrange').daterangepicker({
					startDate: start,
					endDate: end,
					alwaysShowCalendars: true,
					ranges: {
						'Hoy': [moment(), moment().add(1, 'days')],
						'Ayer': [moment().subtract(2, 'days'), moment().subtract(1, 'days')],
						'Últimos 7 Días': [moment().subtract(7, 'days'), moment()],
						'Últimos 30 Días': [moment().subtract(30, 'days'), moment()],
						'Este Mes': [moment().startOf('month'), moment().endOf('month')],
						'Mes Pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
					},
					locale: {
						format: 'YYYY-MM-DD', 
						"separator": " - ",
						"applyLabel": "Aplicar",
						"cancelLabel": "Cancelar",
						"fromLabel": "DE",
						"toLabel": "HASTA",
						"customRangeLabel": "Personalizado",
						"daysOfWeek": [
							"Dom",
							"Lun",
							"Mar",
							"Mie",
							"Jue",
							"Vie",
							"Sáb"
						],
						"monthNames": [
							"Enero",
							"Febrero",
							"Marzo",
							"Abril",
							"Mayo",
							"Junio",
							"Julio",
							"Agosto",
							"Septiembre",
							"Octubre",
							"Noviembre",
							"Diciembre"
						],
						"firstDay": 1
					}
				}, cb);

				cb(start, end);

			});
			
			$('#cliente').select2({
				placeholder: 'Elija un cliente',
				theme: 'bootstrap4',
				language: "es",
				ajax: {
					url: '../blank_gestion_service/index.php',
					type: "POST",
					dataType: 'json',
					data: function (params) {
						var query = {
							search: params.term,
							type: 1,
							subType: 1
						}
						return query;
					},
					processResults: function (data) {
						return {
							results: data
						};
					},
					cache: true
				}
			});
			
			jQuery.validator.setDefaults({
				errorElement: 'span',
				errorPlacement: function (error, element) {
					error.addClass('invalid-feedback');
					element.closest('.form-group').append(error);
				},
				highlight: function (element, errorClass, validClass) {
					$(element).addClass('is-invalid');
				},
				unhighlight: function (element, errorClass, validClass) {
					$(element).removeClass('is-invalid');
				}
			});
			
			$(function() {
				$("#reservaForm").validate({
					rules: {
						cliente: {
							required: true
						},
						datetimes: {
							required: true
						},
						habitacion: {
							required: true
						},
						tarifa_id: {
							required: true
						},
						action: "required"
					},
					messages: {
						cliente: {
							required: "El cliente es requerido"
						},
						datetimes: {
							required: "Las fechas y horas con requieridas"
						},
						habitacion: {
							required: "La habitación es requerida"
						},
						tarifa_id: {
							required: "La habitación es requerida"
						},
						action: "Completar los campos requeridos"
					},
					submitHandler: function(form) {
                        const valuess = {};
                        $.each($('form#reservaForm').serializeArray(), function (i, field) {
                            valuess[field.name] = field.value;
                        });
                        const reserva = valuess.datetimes;
                        const fechaIngresoStr = reserva.split(" - ")[0];
                        const [year, month, day] = fechaIngresoStr.split('-');
                        const fechaIngreso = new Date(year, month - 1, day);
                        const formatedFechaIngreso = day + "/" + month + "/" + year;
                        const fechaActual = new Date();
                        fechaActual.setHours(0, 0, 0, 0);
                        
                        if (fechaIngreso.getTime() < fechaActual.getTime()) {
                            Swal.fire({
                              icon: 'error',
                              title: 'No se puede crear la reserva',
                              text: 'La fecha de ingreso ' + formatedFechaIngreso + ' no puede ser menor a la fecha actual',
                            });
                            return;
                        }
                        
						$.ajax({
							type: "POST",
							url: "../blank_gestion_service/index.php",
							cache: false,
							beforeSend: function () {
								$('#submitReserva').attr("disabled","disabled");
								$('.modal-body').css('opacity', '.5');
							},
							data: $('form#reservaForm').serialize(),
							success: function(response){
								var data = JSON.parse(response);

								if (data.success) {

									Swal.fire(
										'Habitacion reservada exitosamente',
										'Click en OK para continuar',
										'success'
									).then((result) => {
										if (result.value) {
											$("#reservaModal").modal('hide');
											setTimeout(reloadPanel(), 2000);
										}
									});
								} else {
									Swal.fire({
									  icon: 'error',
									  title: 'No se puede crear la reserva',
									  text: data.message,
									});
									$('#submitReserva').attr("disabled", false);
									$('.modal-body').css("opacity", "1");
								}
							},
							error: function(){
								alert("Error");
							}
						});
					}
				});
			});
			
			$(function() {
				$('#toggle-event').change(function() {
					if ($(this).prop('checked')) {
						$('#habitaciones').show();
						$('#ambientes').hide();
					} else {
						$('#habitaciones').hide();
						$('#ambientes').show(); 
					}
				})
			});
			
			function reloadPanel () {
				parent.document.getElementById(window.frameElement.id).contentWindow.location.reload(true);
			}
			
			function verCheckin(id) {
				javascript:window.parent.createIframe("chhCS_"+id, "CHECK-IN No. "+id, "CHECK-IN No. "+id, "", "","../form_hotel_checkin/form_hotel_checkin.php?id="+id, "");
			}
			
			function disminuirCant(id, cantidadActual, isFacturado) {				
				var inputId = "input_"+id;
				var x = document.getElementById(inputId).value;
				var cantidad = parseInt(x);
				
				var newCant = cantidadActual + cantidad;
				
				if (newCant < 2 || isFacturado == 1) {
					Swal.showValidationMessage("No es posible disminuir la cantidad de noches.");
					return;
				}
				
				document.getElementById(inputId).value = x - 1;
				
				
			}

			function aumentarCant(id) {
				var inputId = "input_"+id;
				var x = document.getElementById(inputId).value;
				var cantidad = parseInt(x);
				
				document.getElementById(inputId).value = cantidad + 1;
			}
			
			$(document).ready(function(){
				moment.locale('es');
				
				$("#reloadPanel").on("click", function () {
					reloadPanel();
				});
				
				$('#reservaModal').on('show.bs.modal', function (event) {
					var button = $(event.relatedTarget);
					var title_modal = $('#reservaModalLabel');
					
					var room_id = button.data('habitacion_id');
					var room_title = button.data('habitacion_titulo');
					
					title_modal.empty();
					title_modal.html('Reservar ' + room_title);
					
					$.ajax({
						type: "POST",
						url: '../blank_gestion_service/index.php',
						data: {
							type: 1,
							subType: 4
						},
						success: function (response) {
							
							var jsonData = JSON.parse(response);
							var tarifas = $("#tarifa_id");
							tarifas.empty();
							
							if(!$.isEmptyObject(jsonData)) {
								$.each(jsonData, function (key, tarifa) {
									tarifas.append('<option value="' + tarifa.id + '">' + tarifa.text + '</option>');
								});
							} else {
								tarifas.empty();
								tarifas.append('<option value="">No hay tarifas configuradas.</option>');
							}
						}
					});
					
					$("#res_habi").empty();
					$("#res_habi").append('<option selected="selected">' + room_title + '</option>');
					
					$('#datetimes').empty();
					$('#datetimes').val(sessionStorage.getItem('date_start') + ' - ' + sessionStorage.getItem('date_end'));
					
					var modal = $(this);
					modal.find('#habitacion').val(room_id);
					
				});
				
				$('#reservaModal').on('hidden.bs.modal', function(e) {
					$(this).find('#reservaForm')[0].reset();
					$("#cliente").select2('val', 'All');
				});
				
				$('#ambientes').hide();
				
				/*$("#checkinSearch").on("keyup", function() {
					var value = $(this).val().toLowerCase();
					
					$("#checkinActivos a").filter(function() {
						$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
					});
				});
				
				$('.dropdown').on('show.bs.dropdown', function () {
					console.log('show');
				});
				
				$('.dropdown').on('hide.bs.dropdown', function () {
					$('#checkinSearch').val('');
				});*/
				
				$("#search").on("keyup", function() {
					var value = $(this).val().toLowerCase();
					var tipo = $('#toggle-event').prop('checked') ? '#habitaciones' : '#ambientes';
					$(tipo + " .card-habitaciones").filter(function() {
						$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
					});
				});
				
				$("#panel_habitaciones").on("click", "button.hbt", function(){
					var habitacion = $(this).data('room');
					
					var fecha_ingreso = sessionStorage.getItem('date_start');
					var fecha_salida = sessionStorage.getItem('date_end');
					
					$.ajax({
						type: "POST",
						url: '../blank_gestion_service/index.php',
						data: {
							type: 6,							
							habitacion,
							fecha_ingreso,
							fecha_salida
						},
						success: function (response) {
							var habitacion = JSON.parse(response);
							
							var detalle = $("#dt_habitacion");
							var btn_habi = $("#btn_habitacion");
							var estado_info = '';
							var fechas = '';
							var cliente_info = '';
							var checkin_id = 0;
							var btn_bloquear;
							var txt_opcional = (habitacion.es_opcional == 1) ? '<span class="badge badge-secondary">Opcional</span>' : '';
							var cod_grupo = '';
							var botones = '';
							var render_btns = '';
							var descripciones = '';
							var prefix = 'H.';
								
							if (habitacion.es_opcional == 1 && habitacion.es_ambiente == 0) {
								prefix = 'OP.';
							} else if (habitacion.es_ambiente == 1) {
								prefix = 'A.';
							}
							
							var titulo = prefix + habitacion.codigo + ' - ' + habitacion.descripcion;
							
							detalle.empty();
							btn_habi.empty();
							
							if (habitacion.cod_principal_grp > 0) {
								cod_grupo = 
									'<span class="badge badge-dark" title="En grupo con H. '+habitacion.cod_principal_grp+'">'
									+	'<i class="fas fa-users"></i> ' +habitacion.cod_principal_grp
									+'</span>';
							}
							
							if (habitacion.estado !== 4 && !$.isEmptyObject(habitacion.info_estado)) {
								fechas = moment(habitacion.info_estado.fecha_i).format('MMM D, YYYY') + ' - ' + moment(habitacion.info_estado.fecha_f).format('MMM D, YYYY');
								estado_info = '<span title="'+habitacion.info_estado.titulo+'"><strong>'+habitacion.info_estado.codigo + '</strong> ' + fechas +'</span>';
								cliente_info = '<div class="text-muted text-center" title="CLIENTE"><p>'+ habitacion.info_estado.cliente +'</p></div>';
								
								checkin_id = habitacion.info_estado.id;
							} else {
								estado_info = '';
							}

							/*START ESTADO 4 CHECK-IN_RESERVA*/
							if (habitacion.estado === 4) {
								$("#btns-resumen").empty();
								var render_btns_resumen = $(
									'<button class="mr-1 btn btn-sm btn-primary" type="button" id="btn_change_to_checkin">'
										+'CHECK-IN'
									+'</button>'
									+'<button class="mr-1 btn btn-sm btn-warning" type="button" id="btn_change_to_reserva">'
										+'Reserva'
									+'</button>');
								render_btns_resumen.data('room_data', habitacion);

								$("#btns-resumen").append(render_btns_resumen);

								fechas = moment(habitacion.info_estado[0].fecha_i).format('MMM D, YYYY') + ' - ' + moment(habitacion.info_estado[0].fecha_f).format('MMM D, YYYY');
								estado_info = '<span title="'+habitacion.info_estado[0].titulo+'"><strong>'+habitacion.info_estado[0].codigo + '</strong> ' + fechas +'</span>';
								cliente_info = '<div class="text-muted text-center" title="CLIENTE"><p>'+ habitacion.info_estado[0].cliente +'</p></div>';
								
								checkin_id = habitacion.info_estado[0].id;
							} else {
								$("#btns-resumen").empty();
							}
							/*END ESTADO 4 CHECK-IN_RESERVA*/
							
							botones = get_botones(habitacion);
							
							render_btns = $(botones);
							render_btns.data('habitacion_id', habitacion.id);
							
							if (habitacion.estado == 1) {
								render_btns.data('codigo', habitacion.codigo);
								render_btns.data('habitacion_titulo', titulo);
							} else if (habitacion.estado == 2) {
								render_btns.data('reserva_id', habitacion.info_estado.id);
								render_btns.data('codigo', habitacion.codigo);
							} else if (habitacion.estado == 3) {
								render_btns.data('id_checkin', checkin_id);
								render_btns.data('cod_checkin', habitacion.info_estado.codigo);
								render_btns.data('tiene_grupo', habitacion.cod_principal_grp);
							} else if (habitacion.estado == 4) {
								render_btns.data('id_checkin', checkin_id);
								render_btns.data('cod_checkin', habitacion.info_estado[0].codigo);
								render_btns.data('tiene_grupo', habitacion.cod_principal_grp);
							}
  
							btn_habi.append(render_btns);

							if (habitacion.es_ambiente == 1) {
								descripciones = '<div class="d-flex justify-content-between">'
										+	'<span>Localización: ' + habitacion.localizacion + '</span>'
										+	'<span>Capacidad: ' + habitacion.capacidad + '</span>'
										+'</div>';
							} else {
								descripciones = '<div class="d-flex justify-content-between">'
										+	'<span>Tipo: ' + habitacion.tipo + '</span>'
										+	'<span>Camas: ' + habitacion.camas + '</span>'
										+'</div>';
							}

							const ck_resumen = habitacion.estado === 4 ? habitacion.resumen[0] : habitacion.resumen;
							
							let tabla_resumen = 
								'<table class="table">'+
								  '<thead>'+
									'<tr>'+
									  '<th scope="col" colspan="3" class="text-center">RESUMEN</th>'+
									'</tr>'+
									'<tr>'+
									  '<th scope="col"></th>'+
									  '<th scope="col">VALOR</th>'+
									  '<th scope="col">SALDO</th>'+
									 '</tr>'+
								  '</thead>'+
								  '<tbody>'+
									'<tr>'+
									  '<th scope="row">VALOR</th>'+
									  '<td>$'+formatNumber(ck_resumen?.deuda)+'</td>'+
									  '<td>$'+formatNumber(ck_resumen?.saldo_deuda)+'</td>'+
									'</tr>'+
									'<tr>'+
									  '<th scope="row">ANTICIPOS</th>'+
									  '<td>$'+formatNumber(ck_resumen?.anticipos)+'</td>'+
									  '<td>$'+formatNumber(ck_resumen?.saldo_anticipos)+'</td>'+
									'</tr>'+
									'<tr>'+
									  '<th scope="row">FACTURADO</th>'+
									  '<td>$'+formatNumber(ck_resumen?.facturado)+'</td>'+
									  '<td></td>'+
									'</tr>'+
								    '<tr>'+
									  '<th scope="row"></th>'+
									  '<td></td>'+
									  '<th>$'+formatNumber(ck_resumen?.deuda_actual)+'</th>'+
									'</tr>'+
								  '</tbody>'+
								'</table>';
							
							/*let tabla_resumen = 
									'<table class="table table-bordered">'+
									  '<thead class="thead-light">'+
										'<tr>'+
										  '<th colspan="2" class="text-center">RESUMEN</th>'+
										'</tr>'+
									  '</thead>'+
									  '<tbody>'+
										'<tr>'+
										  '<th scope="row">Valor a pagar</th>'+
										  '<td class="text-right">$ '+formatNumber(ck_resumen?.deuda)+'</td>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Anticipos</th>'+
										  '<td class="text-right">($ '+formatNumber(ck_resumen?.anticipos)+')</td>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Facturado</th>'+
										  '<th class="text-right">$ '+formatNumber(ck_resumen?.facturado)+'</th>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Deuda actual</th>'+
										  '<th class="text-right">$ '+formatNumber(ck_resumen?.deuda_actual)+'</th>'+
										'</tr>'+
									  '</tbody>'+
									'</table>';*/

							/*if (habitacion.estado === 4) {
								tabla_resumen = 
									'<table class="table table-bordered">'+
									  '<thead class="thead-light">'+
										'<tr>'+
										  '<th colspan="2" class="text-center">RESUMEN</th>'+
										'</tr>'+
									  '</thead>'+
									  '<tbody>'+
										'<tr>'+
										  '<th scope="row">Valor a pagar</th>'+
										  '<td class="text-right">$ '+formatNumber(habitacion.resumen[0].deuda)+'</td>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Anticipos</th>'+
										  '<td class="text-right">($ '+formatNumber(habitacion.resumen[0].anticipos)+')</td>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Facturado</th>'+
										  '<th class="text-right">$ '+formatNumber(habitacion.resumen[0].facturado)+'</th>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Deuda actual</th>'+
										  '<th class="text-right">$ '+formatNumber(habitacion.resumen[0].deuda_actual)+'</th>'+
										'</tr>'+
									  '</tbody>'+
									'</table>';
							} else {
								tabla_resumen = 
									'<table class="table table-bordered">'+
									  '<thead class="thead-light">'+
										'<tr>'+
										  '<th colspan="2" class="text-center">RESUMEN</th>'+
										'</tr>'+
									  '</thead>'+
									  '<tbody>'+
										'<tr>'+
										  '<th scope="row">Valor a pagar</th>'+
										  '<td class="text-right">$ '+formatNumber(habitacion.resumen.deuda)+'</td>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Anticipos</th>'+
										  '<td class="text-right">($ '+formatNumber(habitacion.resumen.anticipos)+')</td>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Facturado</th>'+
										  '<th class="text-right">$ '+formatNumber(habitacion.resumen.facturado)+'</th>'+
										'</tr>'+
										'<tr>'+
										  '<th scope="row">Deuda actual</th>'+
										  '<th class="text-right">$ '+formatNumber(habitacion.resumen.deuda_actual)+'</th>'+
										'</tr>'+
									  '</tbody>'+
									'</table>';
							}*/
							
							
							detalle.append(
								'<span class="font-weight-bold"> '+titulo+' '+txt_opcional+' '+cod_grupo+'</span><br>'
								+cliente_info
								+'<div class="d-flex justify-content-between">'
								+	'<span class="font-weight-bold '+color_estado(habitacion, 1)+'">'
								+		icono_estado(habitacion)+' '+titulo_estado(habitacion)+'</span>'
								+	estado_info
								+'</div><hr>'
								+ descripciones
								+'<hr>'
								+ tabla_resumen
							);

						},
						error: function () {
							console.log("No se ha podido obtener la información");
						}
					});
				});
				
				$("#btn_habitacion").on("click", "#btn_registro", function () {
					
					var id = $(this).data('habitacion_id');
					var reserva = $(this).data('reserva_id'); 
					var parametros = 'new=1&habitacion_id='+id; 
					
					
					if (reserva) {
						javascript:window.parent.createIframe(
							"chhCk_"+id, 
							"CHECK-IN", 
							"CHECK-IN", 
							"", 
							"",
							"../form_hotel_checkin/form_hotel_checkin.php?"+parametros+"&reserv_id="+reserva, 
							""
						);
						
					} else {
						javascript:window.parent.createIframe(
							"chhCk_"+id, 
							"CHECK-IN", 
							"CHECK-IN", 
							"", 
							"",
						"../form_hotel_checkin/form_hotel_checkin.php?"+parametros+"&fecha_1="+sessionStorage.getItem('date_start')+"&fecha_2="+sessionStorage.getItem('date_end'), 
							""
						);
					}
					
				});
				
				$("#btn_habitacion").on("click", "#btn_reserv_show", function () {
					
					var id = $('#btn_reserv').data('reserva_id');
					var url = "../form_hotel_reservas/form_hotel_reservas.php?id="+id;
					
					javascript:window.parent.createIframe("rshCS_"+id, "Reserva No."+id, "Reserva No."+id, "", "", url, "");
				});
				
				$("#btn_habitacion").on("click", "#btn_reserv_doc", function () {
					
					var id = $('#btn_reserv').data('reserva_id');
					var url = "../hotel_reserva_pdf/hotel_reserva_pdf.php?in_dest=1&resev_id="+id;
					
					javascript:window.parent.createIframe("rshCD_"+id, "Documento reserva No."+id, "Documento reserva No."+id, "", "",url, "");
				});
				
				$("#btn_habitacion").on("click", "#btn_anular_reserv", function () {

					var id = $(this).data('reserva_id');

					Swal.fire({
						title: '¿Desea anular la reserva No. '+id+'?',
						text: "¡Usted no será capaz de revertir esto!",
						icon: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: '¡Si, Anular!'
					}).then((result) => {
						if (result.value) {

							$.ajax({
								type: "POST",
								url: '../blank_gestion_service/index.php',
								data: {
									type: 7,							
									reserva_id: id
								},
								success: function (response) {
									var anulacion = JSON.parse(response);

									if (anulacion.success) {

										Swal.fire(
											'Anulada!',
											'La reserva No.'+id+ ' ha sido anulada',
											'success'
										).then((result) => {
											if (result.value) {
												setTimeout(reloadPanel(), 3000);
											}
										});
									}
								},
								error: function () {
									console.log("No se ha podido obtener la información");
								}
							});
						}
					});

				});
				
				$("#btn_habitacion").on("click", "#btn_checkin_show", function () {
					var id = $("#btn_checkin").data('id_checkin');
					
					javascript:window.parent.createIframe("chhCS_"+id, "CHECK-IN No. "+id, "CHECK-IN No. "+id, "", "","../form_hotel_checkin/form_hotel_checkin.php?id="+id, "");
				});
				
				$("#btn_habitacion").on("click", "#btn_checkin_doc", function () {
					var id = $("#btn_checkin").data('id_checkin');
					var url = "../hotel_checkin_pdf/hotel_checkin_pdf.php?in_dest=1&checkin_id="+id;
					
					javascript:window.parent.createIframe("chhCD_"+id, "Documento CHECK-IN No. "+id, "Documento CHECK-IN No. "+id, "", "", url, "");
				});
				
				$("#btn_habitacion").on("click", "#btn_hab_bloquear", function () {
					
					var habitacion_id = $(this).data('habitacion_id');
					var codigo = $(this).data('codigo');
					
					Swal.fire({
						title: '¿Desea bloquear la habitación '+codigo+'?',
						text: "¡Usted no será capaz de revertir esto!",
						icon: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: '¡Si, Bloquear!'
					}).then((result) => {
						if (result.value) {

							$.ajax({
								type: "POST",
								url: '../blank_gestion_service/index.php',
								data: {
									type: 8,
									subtype: 1,
									habitacion_id
								},
								success: function (response) {
									var anulacion = JSON.parse(response);

									if (anulacion.success) {

										Swal.fire(
											'Bloqueada!',
											'La habitación'+codigo+ ' ha sido bloqueada',
											'success'
										).then((result) => {
											if (result.value) {
												setTimeout(reloadPanel(), 3000);
											}
										});
									}
								},
								error: function () {
									console.log("No se ha podido obtener la información");
								}
							});
						}
					});
					
				});
				
				$("#btn_habitacion").on("click", "#btn_hab_desbloquear", function () {
					var habitacion_id = $(this).data('habitacion_id');
					var codigo = $(this).data('codigo');
					
					Swal.fire({
						title: '¿Desea desbloquear la habitación '+codigo+'?',
						text: "¡Usted no será capaz de revertir esto!",
						icon: 'info',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: '¡Si, Desbloquear!'
					}).then((result) => {
						if (result.value) {

							$.ajax({
								type: "POST",
								url: '../blank_gestion_service/index.php',
								data: {
									type: 8,
									subtype: 0,
									habitacion_id
								},
								success: function (response) {
									var anulacion = JSON.parse(response);

									if (anulacion.success) {

										Swal.fire(
											'Desloqueada!',
											'La habitación '+codigo+ ' ha sido desbloqueada',
											'success'
										).then((result) => {
											if (result.value) {
												setTimeout(reloadPanel(), 3000);
											}
										});
									}
								},
								error: function () {
									console.log("No se ha podido obtener la información");
								}
							});
						}
					});
				});
				
				$("#btn_habitacion").on("click", "#btn_checkin_hospedaje", function () { 
					var checkin_id = $(this).data("id_checkin");
					var checkin_cod = $(this).data('cod_checkin');
					var checkin_serial = checkin_cod.split(".")[1];
					
					var filas = '';
					var roomsData = [];
					
					$.ajax({
						type: "POST",
						url: '../blank_gestion_service/index.php',
						async: false,
						data: {
							type: 11,
							checkin_id
						},
						success: function (response) {
							roomsData = JSON.parse(response);
							
							
							$.each(roomsData.datos, function(key, i) {
								filas += 
								'<tr>'+
								  '<td class="text-left">'+i.habitacion+'</td>'+
								  '<td>'+i.cantidad_sin_division+'</td>'+
								  '<td>'+i.cantidad_facturada+'</td>'+
								  /*'<td>'+i.cantidad_no_facturada+'</td>'+*/
								  '<td>'+
									'<input id="input_'+i.ch_habitacion_id+'" type="number" min="1" value="0" class="table-input-cant" disabled>'+
								  '</td>'+
								  '<td>'+
									'<button class="btn btn-sm btn-danger mr-1" onclick="disminuirCant('+i.ch_habitacion_id+', '+i.cantidad_con_division+', '+i.is_facturado+')" title="DISMINUIR NOCHES">'+
										'<i class="fas fa-minus-square"></i>'+ 
									'</button>'+
								  '</td>'+
								  '<td>'+
									'<button class="btn btn-sm btn-success" onclick="aumentarCant('+i.ch_habitacion_id+')" title="AUMENTAR NOCHES">'+
										'<i class="fas fa-plus-square"></i>'+
									'</button>'+
								  '</td>'+
								'</tr>';
							});
						}
					});
					
					var tabla =
						'<p>Disminuir <i class="fas fa-minus-square text-danger"></i> o Aumentar <i class="fas fa-plus-square text-success"></i> la cantidad de noches.</p>'+
						'<div style="height:400px;overflow:auto;">'+
							'<table class="table table-bordered" id="tb_hospedaje">'+
							  '<thead>'+
								'<tr>'+
								  '<th scope="col" class="text-left">Habitación</th>'+
								  '<th scope="col">Noches actuales</th>'+
								  '<th scope="col">Facturadas</th>'+
						          /*'<th scope="col">No facturadas</th>'+*/
								  '<th scope="col">Cantidad</th>'+
								  '<th scope="col">Disminuir</th>'+
								  '<th scope="col">Aumentar</th>'+
								'</tr>'+
							  '</thead>'+
							  '<tbody>'+filas+'</tbody>'+
							'</table>'+
						'</div>';
					
					Swal.fire({
						title: 'Hospedaje check-in ' + checkin_serial,
						html: tabla,
						width: '70%',
						showCancelButton: true,
						preConfirm: () => {
							
							roomsData.datos.forEach((i) => {
							  	i.cantidadAlargar = parseInt(Swal.getPopup().querySelector('#input_'+i.ch_habitacion_id).value);
							  	i.newcantidad = parseInt(Swal.getPopup().querySelector('#input_'+i.ch_habitacion_id).value) + parseInt(i.cantidad_con_division);
								
								
								i.new_cantidad_sin_division = i.cantidad_sin_division + i.cantidadAlargar;
								
								/*if (i.cantidadAlargar < 0) {
									i.new_cantidad_global = cant > i.cantidad_global ? cant : i.cantidad_global + i.cantidadAlargar;
								} else {
									i.new_cantidad_global = cant > i.cantidad_global ? cant : i.cantidad_global;
								}*/
								
								
							});
							
							var newRoomsData = roomsData.datos.filter(el => el.cantidadAlargar != el.cantidad_inicial);
							
							if (!newRoomsData.length) {
								Swal.showValidationMessage('Debe actualizar la cantidad de noches para poder continuar.');
								return;
							}
							
							var oldCant = Math.max.apply(Math, roomsData.datos.map(i =>  i.cantidad_global));
							var newCant = Math.max.apply(Math, roomsData.datos.map(i =>  i.new_cantidad_sin_division));
							
							return {
								datos: newRoomsData, 
								oldCant,
								newCant,
							};
						}
					}).then((result) => {
						if (result.value) {
							$.ajax({
								type: "POST",
								url: '../blank_gestion_service/index.php',
								async: false,
								data: {
									type: 12,
									checkin_id: checkin_id,
									datos: JSON.stringify(result.value.datos),
									old_cant: result.value.oldCant,
									new_cant: result.value.newCant,
								},
								success: function (response) {
									var estadia = JSON.parse(response);
									
									if (estadia.success) {
										var body = '¡CHECK-IN actualizado con exito!';
										var icono = 'success';

										Swal.fire({
										  title: '<strong>Actualización CHECK-IN ' + checkin_serial + '</strong>',
										  icon: icono,
										  html: body,
										}).then((result) => {
											if (result.value) {
												setTimeout(reloadPanel(), 3000);
											}
										});
									} else {
										var alerta = '<p>Habitaciones con reservas en la fecha de alargue</p>';

										$.each(estadia.reservas, function(index, re) {	
											alerta += '<div class="alert alert-danger" role="alert">'+
														'<strong>'+re.habitacion+'</strong> en reserva N. '+ re.id +' desde <strong>'+ 
												moment(re.fecha_ingreso).format('MMM D, YYYY') +'</strong> hasta <strong>' + moment(re.fecha_salida).format('MMM D, YYYY') +
													'</strong></div>';

										});									

										Swal.fire({
										  title: '<strong>Actualización CHECK-IN ' + checkin_serial + ' fallido</strong>',
										  width: 900,
										  icon: 'error',
										  html: alerta
										});

									}
								}
							});
						}
					});
				});
				
				$("#btn_habitacion").on("click", "#btn_checkin_alargue", function () {
					var habitacion_id = $(this).data("habitacion_id");
					var checkin_id = $(this).data("id_checkin");
					var tiene_grupo = $(this).data("tiene_grupo") != 0 ? 1 : 0;
					
					var imputs = 
						'<div class="form-group form-check" '+ (!tiene_grupo ? 'style="display: none;"' : '') +'>'+
							'<input type="checkbox" class="form-check-input" id="todos">'+
							'<label class="form-check-label" for="todos">¿Aplicar a todas las habitaciones del grupo?</label>'+
						'</div>'+
						'<div class="form-group">'+
							'<input type="number" class="form-control" id="cant_noches" placeholder="Ingrese cantidad de noches" autocomplete="off" min="0" required>'+
				  		'</div>';
					
					
					Swal.fire({
						title: 'Alargue de hospedaje', 
						html: imputs,
						preConfirm: () => {
							let todos = Swal.getPopup().querySelector('#todos').checked
							let cant_noches = Swal.getPopup().querySelector('#cant_noches').value
							
							if (cant_noches === '') {
								Swal.showValidationMessage(`Ingrese la cantidad de noches`)
							}
							return {todos: todos, cant_noches: cant_noches}
						}
					}).then((result) => {
						
						$.ajax({
							type: "POST",
							url: '../blank_gestion_service/index.php',
							data: {
								type: 9,
								habitacion_id,
								checkin_id,
								todos: result.value.todos,
								cant_noches: result.value.cant_noches
							},
							success: function (response) {
								var estadia = JSON.parse(response);

								if (estadia.success) {
									var body = '¡La estadía ha sido alargada con exito!';
									var icono = 'success';
									
									if (estadia.error) {
										icono = 'warning';
										body = '<div class="alert alert-warning" role="alert">'+
  												'Error'+estadia.error+
												'</div>';
									}
									
									Swal.fire({
									  title: '<strong>Alargue de estadía!</strong>',
									  icon: icono,
									  html: body,
									}).then((result) => {
										if (result.value) {
											setTimeout(reloadPanel(), 3000);
										}
									});
								} else {
									var alerta = '<p>Habitaciones con reservas en la fecha de alargue</p>';
									
									$.each(estadia.reservas, function(index, re) {	
										alerta += '<div class="alert alert-danger" role="alert">'+
													'<strong>'+re.habitacion+'</strong> en reserva N. '+ re.id +' desde <strong>'+ 
											moment(re.fecha_ingreso).format('MMM D, YYYY') +'</strong> hasta <strong>' + moment(re.fecha_salida).format('MMM D, YYYY') +
												'</strong></div>';
										
									});									
									
									Swal.fire({
									  title: '<strong>Alargue de estadía fallido!</strong>',
									  width: 900,
									  icon: 'error',
									  html: alerta
									});
									
								}
							},
							error: function () {
								console.log("No se ha podido obtener la información");
							}
						});
					})
				});
				
				$("#panel_filter").on("change", "#filtro_id", function () {
					var tipo = $(this).val();
					
					if (tipo == 1) {
						
						$('.places').hide("fast");
						$('.optionals').hide("fast");
						$('.rooms').show("fast");
						
					} else if (tipo == 2) {
						
						$('.rooms').hide("fast");
						$('.optionals').hide("fast");
						$('.places').show("fast");
						
					} else if (tipo == 3) {
						
						$('.places').hide("fast");
						$('.rooms').hide("fast");
						$('.optionals').show("fast");
						
					} else {
						
						$('.places').show("fast");
						$('.rooms').show("fast");
						$('.optionals').show("fast");
					}
					
				});

				$("#btns-resumen").on("click", "#btn_change_to_checkin", function () {
					var habitacion = $(this).data("room_data");

					var detalle = $("#dt_habitacion");
					var btn_habi = $("#btn_habitacion");
					var estado_info = '';
					var fechas = '';
					var cliente_info = '';
					var checkin_id = 0;
					var btn_bloquear;
					var txt_opcional = (habitacion.es_opcional == 1) ? '<span class="badge badge-secondary">Opcional</span>' : '';
					var cod_grupo = '';
					var botones = '';
					var render_btns = '';
					var descripciones = '';
					var prefix = 'H.';
						
					if (habitacion.es_opcional == 1 && habitacion.es_ambiente == 0) {
						prefix = 'OP.';
					} else if (habitacion.es_ambiente == 1) {
						prefix = 'A.';
					}
					
					var titulo = prefix + habitacion.codigo + ' - ' + habitacion.descripcion;
					
					detalle.empty();
					btn_habi.empty();
					
					if (habitacion.cod_principal_grp > 0) {
						cod_grupo = 
							'<span class="badge badge-dark" title="En grupo con H. '+habitacion.cod_principal_grp+'">'
							+	'<i class="fas fa-users"></i> ' +habitacion.cod_principal_grp
							+'</span>';
					}

					if (!$.isEmptyObject(habitacion.info_estado)) {
						fechas = moment(habitacion.info_estado[0].fecha_i).format('MMM D, YYYY') + ' - ' + moment(habitacion.info_estado[0].fecha_f).format('MMM D, YYYY');
						estado_info = '<span title="'+habitacion.info_estado[0].titulo+'"><strong>'+habitacion.info_estado[0].codigo + '</strong> ' + fechas +'</span>';
						cliente_info = '<div class="text-muted text-center" title="CLIENTE"><p>'+ habitacion.info_estado[0].cliente +'</p></div>';
						
						checkin_id = habitacion.info_estado[0].id;
					} else {
						estado_info = '';
					}

					habitacion.estado = 3;
					
					botones = get_botones(habitacion);
							
					render_btns = $(botones);
					render_btns.data('habitacion_id', habitacion.id);
					
					render_btns.data('id_checkin', habitacion.info_estado[0].id);
					render_btns.data('codigo', habitacion.codigo);
							   
					btn_habi.append(render_btns);

					if (habitacion.es_ambiente == 1) {
						descripciones = '<div class="d-flex justify-content-between">'
								+	'<span>Localización: ' + habitacion.localizacion + '</span>'
								+	'<span>Capacidad: ' + habitacion.capacidad + '</span>'
								+'</div>';
					} else {
						descripciones = '<div class="d-flex justify-content-between">'
								+	'<span>Tipo: ' + habitacion.tipo + '</span>'
								+	'<span>Camas: ' + habitacion.camas + '</span>'
								+'</div>';
					}
					
							
					let tabla_resumen = 
						'<table class="table">'+
						  '<thead>'+
							'<tr>'+
							  '<th scope="col" colspan="3" class="text-center">RESUMEN</th>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="col"></th>'+
							  '<th scope="col">VALOR</th>'+
							  '<th scope="col">SALDO</th>'+
							 '</tr>'+
						  '</thead>'+
						  '<tbody>'+
							'<tr>'+
							  '<th scope="row">VALOR</th>'+
							  '<td>$'+formatNumber(habitacion?.resumen[0]?.deuda)+'</td>'+
							  '<td>$'+formatNumber(habitacion?.resumen[0]?.saldo_deuda)+'</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">ANTICIPOS</th>'+
							  '<td>$'+formatNumber(habitacion?.resumen[0]?.anticipos)+'</td>'+
							  '<td>$'+formatNumber(habitacion?.resumen[0]?.saldo_anticipos)+'</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">FACTURADO</th>'+
							  '<td>$'+formatNumber(habitacion?.resumen[0]?.facturado)+'</td>'+
							  '<td></td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row"></th>'+
							  '<td></td>'+
							  '<th>$'+formatNumber(habitacion?.resumen[0]?.deuda_actual)+'</th>'+
							'</tr>'+
						  '</tbody>'+
						'</table>';

					/*var tabla_resumen = 
						'<table class="table table-bordered">'+
						  '<thead class="thead-light">'+
							'<tr>'+
							  '<th colspan="2" class="text-center">RESUMEN</th>'+
							'</tr>'+
						  '</thead>'+
						  '<tbody>'+
							'<tr>'+
							  '<th scope="row">Valor a pagar</th>'+
							  '<td class="text-right">$ '+formatNumber(habitacion.resumen[0].deuda)+'</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">Anticipos</th>'+
							  '<td class="text-right">($ '+formatNumber(habitacion.resumen[0].anticipos)+')</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">Facturado</th>'+
							  '<th class="text-right">$ '+formatNumber(habitacion.resumen[0].facturado)+'</th>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">Deuda actual</th>'+
							  '<th class="text-right">$ '+formatNumber(habitacion.resumen[0].deuda_actual)+'</th>'+
							'</tr>'+
						  '</tbody>'+
						'</table>';*/

					detalle.append(
						'<span class="font-weight-bold"> '+titulo+' '+txt_opcional+' '+cod_grupo+'</span><br>'
						+cliente_info
						+'<div class="d-flex justify-content-between">'
						+	'<span class="font-weight-bold '+color_estado(habitacion, 1)+'">'
						+		icono_estado(habitacion)+' '+titulo_estado(habitacion)+'</span>'
						+	estado_info
						+'</div><hr>'
						+ descripciones
						+'<hr>'
						+ tabla_resumen
					);
				});

				$("#btns-resumen").on("click", "#btn_change_to_reserva", function () {
					var habitacion = $(this).data("room_data");

					var detalle = $("#dt_habitacion");
					var btn_habi = $("#btn_habitacion");
					var estado_info = '';
					var fechas = '';
					var cliente_info = '';
					var checkin_id = 0;
					var btn_bloquear;
					var txt_opcional = (habitacion.es_opcional == 1) ? '<span class="badge badge-secondary">Opcional</span>' : '';
					var cod_grupo = '';
					var botones = '';
					var render_btns = '';
					var descripciones = '';
					var prefix = 'H.';
						
					if (habitacion.es_opcional == 1 && habitacion.es_ambiente == 0) {
						prefix = 'OP.';
					} else if (habitacion.es_ambiente == 1) {
						prefix = 'A.';
					}
					
					var titulo = prefix + habitacion.codigo + ' - ' + habitacion.descripcion;
					
					detalle.empty();
					btn_habi.empty();
					
					if (habitacion.cod_principal_grp > 0) {
						cod_grupo = 
							'<span class="badge badge-dark" title="En grupo con H. '+habitacion.cod_principal_grp+'">'
							+	'<i class="fas fa-users"></i> ' +habitacion.cod_principal_grp
							+'</span>';
					}

					if (!$.isEmptyObject(habitacion.info_estado)) {
						fechas = moment(habitacion.info_estado[1].fecha_i).format('MMM D, YYYY') + ' - ' + moment(habitacion.info_estado[1].fecha_f).format('MMM D, YYYY');
						estado_info = '<span title="'+habitacion.info_estado[1].titulo+'"><strong>'+habitacion.info_estado[1].codigo + '</strong> ' + fechas +'</span>';
						cliente_info = '<div class="text-muted text-center" title="CLIENTE"><p>'+ habitacion.info_estado[1].cliente +'</p></div>';
						
						checkin_id = habitacion.info_estado[1].id;
					} else {
						estado_info = '';
					}

					habitacion.estado = 2;

					botones = get_botones(habitacion);
							
					render_btns = $(botones);
					render_btns.data('habitacion_id', habitacion.id);
					
					render_btns.data('reserva_id', habitacion.info_estado[1].id);
					render_btns.data('codigo', habitacion.codigo);
							   
					btn_habi.append(render_btns);

					if (habitacion.es_ambiente == 1) {
						descripciones = '<div class="d-flex justify-content-between">'
								+	'<span>Localización: ' + habitacion.localizacion + '</span>'
								+	'<span>Capacidad: ' + habitacion.capacidad + '</span>'
								+'</div>';
					} else {
						descripciones = '<div class="d-flex justify-content-between">'
								+	'<span>Tipo: ' + habitacion.tipo + '</span>'
								+	'<span>Camas: ' + habitacion.camas + '</span>'
								+'</div>';
					}
					
					let tabla_resumen = 
						'<table class="table">'+
						  '<thead>'+
							'<tr>'+
							  '<th scope="col" colspan="3" class="text-center">RESUMEN</th>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="col"></th>'+
							  '<th scope="col">VALOR</th>'+
							  '<th scope="col">SALDO</th>'+
							 '</tr>'+
						  '</thead>'+
						  '<tbody>'+
							'<tr>'+
							  '<th scope="row">VALOR</th>'+
							  '<td>$'+formatNumber(habitacion?.resumen[1]?.deuda)+'</td>'+
							  '<td>$'+formatNumber(habitacion?.resumen[1]?.saldo_deuda)+'</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">ANTICIPOS</th>'+
							  '<td>$'+formatNumber(habitacion?.resumen[1]?.anticipos)+'</td>'+
							  '<td>$'+formatNumber(habitacion?.resumen[1]?.saldo_anticipos)+'</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">FACTURADO</th>'+
							  '<td>$'+formatNumber(habitacion?.resumen[1]?.facturado)+'</td>'+
							  '<td></td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row"></th>'+
							  '<td></td>'+
							  '<th>$'+formatNumber(habitacion?.resumen[1]?.deuda_actual)+'</th>'+
							'</tr>'+
						  '</tbody>'+
						'</table>';

					/*var tabla_resumen = 
						'<table class="table table-bordered">'+
						  '<thead class="thead-light">'+
							'<tr>'+
							  '<th colspan="2" class="text-center">RESUMEN</th>'+
							'</tr>'+
						  '</thead>'+
						  '<tbody>'+
							'<tr>'+
							  '<th scope="row">Valor a pagar</th>'+
							  '<td class="text-right">$ '+formatNumber(habitacion.resumen[1].deuda)+'</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">Anticipos</th>'+
							  '<td class="text-right">($ '+formatNumber(habitacion.resumen[1].anticipos)+')</td>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">Facturado</th>'+
							  '<th class="text-right">$ '+formatNumber(habitacion.resumen[1].facturado)+'</th>'+
							'</tr>'+
							'<tr>'+
							  '<th scope="row">Deuda actual</th>'+
							  '<th class="text-right">$ '+formatNumber(habitacion.resumen[1].deuda_actual)+'</th>'+
							'</tr>'+
						  '</tbody>'+
						'</table>';*/

					detalle.append(
						'<span class="font-weight-bold"> '+titulo+' '+txt_opcional+' '+cod_grupo+'</span><br>'
						+cliente_info
						+'<div class="d-flex justify-content-between">'
						+	'<span class="font-weight-bold '+color_estado(habitacion, 1)+'">'
						+		icono_estado(habitacion)+' '+titulo_estado(habitacion)+'</span>'
						+	estado_info
						+'</div><hr>'
						+ descripciones
						+'<hr>'
						+ tabla_resumen
					);

				});
				
			});

		</script>
	</body>
</html>
<?php

$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off'; 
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
function abreTab($id, $descripcion, $link, $parameters=null)
{
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
  
$param = "";

if ($parameters) {
	$param = "?".str_replace(";", "&", $parameters);
}

echo "javascript:window.parent.createIframe('cldr_".$id."','".$descripcion."','".$descripcion."','','','../".$link."/".$link.".php".$param."',''); return false;";

$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
}
function verify_sec_apps($app_name, $app_description) 
{
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
  	
	 
      $nm_select = "SELECT description, modulo_id, submodulo_id FROM sec_apps WHERE app_name = '".$app_name."'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_app_name = array();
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
                        $ds_app_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_app_name = false;
          $ds_app_name_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (!empty($ds_app_name )) {
		
		$app_detalles = $this->get_app_details($app_description);
		
		if (!isset($ds_app_name[0][0]) && $app_detalles) {
    
			$this->update_sec_apps($app_name, $app_detalles[0], $app_detalles[1], $app_detalles[2]);

		} else {

			if ($app_detalles) {

				if ($app_detalles[0] != $ds_app_name[0][0] || $app_detalles[1] != $ds_app_name[0][1] || $app_detalles[2] != $ds_app_name[0][2]) {

					$this->update_sec_apps($app_name, $app_detalles[0], $app_detalles[1], $app_detalles[2]);

				}

			}

		}
		
	}
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
}
function get_app_details($raw_description)
{
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
  	
	if ($raw_description != '') {
		return explode("_", $raw_description);
	}
	
	return [];

$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
}
function update_sec_apps($app_name, $description, $module, $submodule) 
{
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
  
	
     $nm_select = " 		UPDATE sec_apps SET  			description = '".trim($description)."',  			modulo_id = '".trim($module)."', 			submodulo_id = '".trim($submodule)."' 		WHERE  			app_name = '".$app_name."' 	"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
}
function isUserNotLogged()
{
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
  
     
      $nm_select = "
		SELECT 
			count(*) 
		FROM 
			sec_logged 
		WHERE 
			login = '". $this->sc_temp_logged_user . "' AND 
			date_login = '". $this->sc_temp_logged_date_login ."' AND 
			sc_session <> '_SC_FAIL_SC_'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $rs_logged = array();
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
                        $rs_logged[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $rs_logged = false;
          $rs_logged_erro = $this->Db->ErrorMsg();
      } 
;
	
    if ($rs_logged[0][0] != 1) {
        return true;
    }
	
	return false;
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
}
function ifUserNotLoggedRedirToAppLogin () 
{
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'on';
  
	if ($this->isUserNotLogged()) {
		 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('app_Login') . "/", $this->nm_location, "","_parent", 440, 630);
 };
	}
$_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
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
                  $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['blank_hotel_gestion_habitaciones'][substr($val, 1, -1)];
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_hotel_gestion_habitaciones']['iframe_print']) && $_SESSION['sc_session'][$this->Ini->sc_page]['blank_hotel_gestion_habitaciones']['iframe_print'] )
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
   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_hotel_gestion_habitaciones($nmgp_val);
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
            nm_limpa_str_blank_hotel_gestion_habitaciones($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_hotel_gestion_habitaciones") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_hotel_gestion_habitaciones']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_hotel_gestion_habitaciones";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_hotel_gestion_habitaciones' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_hotel_gestion_habitaciones' == $sReferer || 'blank_hotel_gestion_habitaciones_' == substr($sReferer, 0, 33))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_hotel_gestion_habitaciones')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_hotel_gestion_habitaciones']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_hotel_gestion_habitaciones_erro.php");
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
                nm_limpa_str_blank_hotel_gestion_habitaciones($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_hotel_gestion_habitaciones = new blank_hotel_gestion_habitaciones_apl();
   $contr_blank_hotel_gestion_habitaciones->controle();
//
   function nm_limpa_str_blank_hotel_gestion_habitaciones(&$str)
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

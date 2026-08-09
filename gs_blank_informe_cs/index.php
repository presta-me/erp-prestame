<?php
   include_once('gs_blank_informe_cs_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class gs_blank_informe_cs_ini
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "gs_blank_informe_cs"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "alejodelgado"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20210730"; 
      $this->nm_hr_criacao   = "183132"; 
      $this->nm_autor_alt    = "alejodelgado"; 
      $this->nm_dt_ult_alt   = "20250429"; 
      $this->nm_hr_ult_alt   = "193350"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['gs_blank_informe_cs']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['gs_blank_informe_cs']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['gs_blank_informe_cs']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/gs_blank_informe_cs';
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['gs_blank_informe_cs']['actual_lang']) || $_SESSION['scriptcase']['gs_blank_informe_cs']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['gs_blank_informe_cs']['actual_lang'] = $this->str_lang;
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
          include_once("gs_blank_informe_cs_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_blank_informe_cs"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_blank_informe_cs"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "gs_blank_informe_cs_erro.class.php"); 
      $this->Erro = new gs_blank_informe_cs_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('gs_blank_informe_cs'); 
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
      if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQBiZ9F7D1veV5FGDMBOVcrsDuX7VoraDcFYZ1F7HINKD5BODMBYZSJGH5F/HIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWFaHIF7HQBqZSBqHANOHQFUDMvCHArsDWr/HMJwHQXGDuFaD1vOVWJeDMrYVcXKHEF/VoBiHQFYZkFGHANOHQBqDMvCHErCHEXCHMJsHQXGDQFUHIrwHuBODMNODkB/H5XCHMF7DcBwH9B/HIrwV5JeDMBYDkBsH5FYHMBqHQJeH9FUDSBYHQJeHgrwVcBUDur/HIJsHQFYZkBiHIBeHQX7HgBeHEJqDuJeHMFaHQXGDuBqDSzGVWJeHgrwVcB/DWB3VEX7HQFYZkFGHArYHuFUHgNOHENiDWF/DoJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBOHQBqZSBqZ1rYHQFaHgNKHEJqDuJeHIBOHQXGDuFaZ1N7HuB/DMNODkBsDWFaHIFUHQFYZ1BOHANOHuB/DMvCHErCH5FYHMJeHQXGDQFUHANOHQFaHgrwVcB/DWB3VoFGDcBwH9B/HIrwV5JeDMBYDkBsH5FYHIF7HQJeH9BiDSrwHuraHgvOVcB/HEF/HIBiHQFYZ1BOHAN7HQNUHgveZSJqHEXCHIraHQXGDQFUDSzGVWJeDMrYDkBsH5FqHMF7HQFYZ1BODSNOHQJsHgNKHErCDWr/HMJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBqHQBqVINUHIBeHuFGDMveDkXKDWB3DoJeHQXGDQFUHANOHQJsDMzGDkBsDur/HINUHQFYZkBiHAvCZMBOHgNKZSJ3H5X/ZuB/HQXGDuFaZ1N7HuBODMvOZSJqH5B3VEraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwV5JeHgvsVcFCH5XCDoX7DcNwH9BqD1NaZMJwHgvCZSJqDWF/DoJeD9XsZSX7HIrwV5BOHgvsVcBOV5X/VoFaHQBsZSB/DSrYV5FGDMzGHEJGH5X/DoB/HQNmH9X7HABYVWJsDMBYVcBODWFaDoFUDcJUZkFUZ1BeZMBqHgBYHAFKV5FaZuBqD9NmZSFGHIrwV5BOHuNODkBOV5X7VENUHQFYH9FaD1rwD5rqDErKVkXeHEFqDoBOD9NmDQJsD1BeV5FUHuzGDkBOH5XKVoraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwD5BOHuNODkFCH5FqVENUDcNwH9FaD1rKV5FaDErKVkXeDWX7DoBOD9NwDQJwD1BeV5BqHgrKVcFCDWJeVErqDcJUZ1FaHAN7HQJwDEBODkFeH5FYVoFGHQJKDQB/HIrwHQrqHuzGDkBOHEX/VEFGHQBiZ1FGDSBeD5JwDEvsHErCHEFqHINUDcBiDQB/HIrwHQJwHuzGVIBsDWXCDoJsDcBwH9B/Z1rYHQJwHgvCZSXeDuFaDoXGDcXOZSX7HANOD5rqHgvsVcBOV5F/DoFUDcNwH9B/DSrYV5FUDMzGVkXeV5FaDoJeD9XsDQX7HABYV5raHgvsDkFCH5B7DoJsD9XOZ1F7HIveD5BqHgBeHEFiV5B3DoF7D9XsDuFaHAveHuFaHuNOZSrCH5FqDoXGHQJmZ1X7HANOHQXGHgNKVkXeHEXCZuFaD9JKDQFaDSN7HuBqDMBYVIB/DWJeVoB/D9XOZSBqHANOHQFaHgBeHEFiV5B3DoF7D9XsDuFaHAveD5JwHuzGVcXKV5X7VoBOD9XOZSB/Z1BeV5FUDENOVkXeDWFqHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWrmVorqHQNmVINUD1zGD5BqHgNKHErsDWrGZuXGHQJKDQJsZ1vCV5FGHuNOV9FeDWXCVENUD9JmZkBiHIveHQFaHgBeVkJGDuJeZuXGHQJeDQX7DSrwHQB/HgrwVcFeV5FYDoXGHQBsH9BqHArKV5FUDMrYZSXeV5FqHIJsHQJKDQX7HIBeD5JwHuvmVIBODWFaDoJsDcJUZ1rqHAN7D5FaDMrYHErCH5F/VoB/D9XsDQJsHIrwV5FUHgrKVcFKV5X7HMBiD9BsVIraD1rwV5X7HgBeHErsHEB7VoBiHQBiDQNUZ1rKVWFU";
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao']) && $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil']) && $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['embutida_init']) 
      {
          if (!isset($_SESSION['var_cliente'])) 
          {
              $this->nm_falta_var .= "var_cliente; ";
          }
          if (!isset($_SESSION['fecha_inicial'])) 
          {
              $this->nm_falta_var .= "fecha_inicial; ";
          }
          if (!isset($_SESSION['fecha_final'])) 
          {
              $this->nm_falta_var .= "fecha_final; ";
          }
          if (!isset($_SESSION['var_empresa'])) 
          {
              $this->nm_falta_var .= "var_empresa; ";
          }
          if (!isset($_SESSION['sede'])) 
          {
              $this->nm_falta_var .= "sede; ";
          }
          if (!isset($_SESSION['remi'])) 
          {
              $this->nm_falta_var .= "remi; ";
          }
          if (!isset($_SESSION['tipo'])) 
          {
              $this->nm_falta_var .= "tipo; ";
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
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['embutida'])
      {
          if (substr($_POST['nmgp_opcao'], 0, 5) == "ajax_")
          {
              ob_start();
          } 
      } 
      $this->Db->debug = true;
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
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_informe_cs']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class gs_blank_informe_cs_apl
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

      $this->Ini = new gs_blank_informe_cs_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_informe_cs']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_informe_cs']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_blank_informe_cs']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_blank_informe_cs'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_informe_cs']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_informe_cs']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_informe_cs') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_informe_cs']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_blank_informe_cs")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_blank_informe_cs']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_blank_informe_cs']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_blank_informe_cs']['exit'];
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
      include_once($this->Ini->path_aplicacao . "gs_blank_informe_cs_erro.class.php"); 
      $this->Erro      = new gs_blank_informe_cs_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
if (!isset($_SESSION['tipo'])) {$_SESSION['tipo'] = "";}
if (!isset($this->sc_temp_tipo)) {$this->sc_temp_tipo = (isset($_SESSION['tipo'])) ? $_SESSION['tipo'] : "";}
if (!isset($_SESSION['remi'])) {$_SESSION['remi'] = "";}
if (!isset($this->sc_temp_remi)) {$this->sc_temp_remi = (isset($_SESSION['remi'])) ? $_SESSION['remi'] : "";}
if (!isset($_SESSION['sede'])) {$_SESSION['sede'] = "";}
if (!isset($this->sc_temp_sede)) {$this->sc_temp_sede = (isset($_SESSION['sede'])) ? $_SESSION['sede'] : "";}
if (!isset($_SESSION['fecha_final'])) {$_SESSION['fecha_final'] = "";}
if (!isset($this->sc_temp_fecha_final)) {$this->sc_temp_fecha_final = (isset($_SESSION['fecha_final'])) ? $_SESSION['fecha_final'] : "";}
if (!isset($_SESSION['fecha_inicial'])) {$_SESSION['fecha_inicial'] = "";}
if (!isset($this->sc_temp_fecha_inicial)) {$this->sc_temp_fecha_inicial = (isset($_SESSION['fecha_inicial'])) ? $_SESSION['fecha_inicial'] : "";}
if (!isset($_SESSION['var_empresa'])) {$_SESSION['var_empresa'] = "";}
if (!isset($this->sc_temp_var_empresa)) {$this->sc_temp_var_empresa = (isset($_SESSION['var_empresa'])) ? $_SESSION['var_empresa'] : "";}
if (!isset($_SESSION['var_cliente'])) {$_SESSION['var_cliente'] = "";}
if (!isset($this->sc_temp_var_cliente)) {$this->sc_temp_var_cliente = (isset($_SESSION['var_cliente'])) ? $_SESSION['var_cliente'] : "";}
  $this->CSS_ESTILO();

$id_convenio = $this->sc_temp_var_cliente;
$id_empresa = $this->sc_temp_var_empresa;
$fecha_inicial = $this->sc_temp_fecha_inicial;
$fecha_final = $this->sc_temp_fecha_final;
$sede = $this->sc_temp_sede;
$remi = $this->sc_temp_remi;
$proposito = $this->sc_temp_tipo;

 
      $nm_select = "SELECT Nombre FROM gs_lab_empresa WHERE id_empresa = $id_empresa"; 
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
 
      $nm_select = "SELECT razon_social FROM clientes WHERE id_cliente = $id_convenio"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_convenio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_convenio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_convenio = false;
          $this->ds_convenio_erro = $this->Db->ErrorMsg();
      } 
;
$convenio = $this->ds_convenio[0][0];

if(!empty($this->ds_empresa ))
	{
	$empresa = $this->ds_empresa[0][0];
	$nombre_cliente = $convenio." - ".$empresa;
	$condicion = "AND lab_empresa = $id_empresa";
	$condicion_c = "AND lab_empresa = $id_empresa";
	}
else
	{
	$nombre_cliente = $convenio;
	$condicion = "";
	$condicion_c = "";
	}

if(!empty($sede))
	{
	$condicion_sede = "municipio = $sede";
	$condicion_sede_p = "municipio = $sede";
	}
else
	{
	$condicion_sede = "1";
	$condicion_sede_p = "1";
	}

if(!empty($remi))
	{
	$remision = "remision = $remi";
	$remision_c = "remision  = $remi";
	}
  else
   {
	$remision = "1";
	$remision_c = "1";
	  }
$title_introduccion = "<h1>1. INTRODUCCION</h1>";
$introduccion = "<p>El Diagnóstico de Salud constituye una de las tareas claves dentro del análisis de información de Salud y Seguridad en el Trabajo. Está fundamentado en la información recolectada durante la realización de las actividades de Medicina del trabajo y hoy en día constituye una herramienta básica para el equipo de Salud y Seguridad en el Trabajo en la toma de decisiones. Se realiza con base en la información recolectada a partir de los exámenes médicos y paraclínicos, su importancia radica en los hallazgos, las asociaciones exposición-efecto y análisis del comportamiento de las diferentes variables a través del tiempo. Su realización comprende varias etapas sucesivas donde se determinan las fuentes de información, se establecen los formatos de recolección de información, se identifican y priorizan las variables a estudiar, posteriormente se realiza un análisis cruzando las variables más relevantes para el área de Salud y Seguridad en el Trabajo.</p> 
<p>Las variables a evaluar se pueden clasificar en grandes grupos, las asociadas al individuo, las asociadas al puesto de trabajo y los hallazgos clínicos, buscando siempre la correlación de los factores de riesgo del puesto de trabajo y la condición clínica de cada persona. Finalmente se establecen una serie de recomendaciones generales para ser ejecutadas por parte de todos los actores del Sistema de Gestión de Salud y Seguridad en el Trabajo. Las personas asignadas a la administración del sistema de gestión se encargarán de la vigilancia y control del cumplimiento de dichas recomendaciones.</p>";

$title_objetivos = "<h1>2. OBJETIVOS</h1>";
$objetivos = "<p>Caracterizar la población de la empresa $nombre_cliente mediante el análisis de información contenida en la Historia Clínica Ocupacional, evaluando variables sociodemográficas, laborales, antecedentes médicos, hábitos de vida, morbilidad sentida, resultados y análisis de pruebas complementarias y diagnósticos realizados.</p>
<p>Establecer las patologías de origen común y profesional de mayor incidencia y prevalencia con el fin de diseñar actividades de prevención de la enfermedad tendientes a disminuir su aparición y evitando el deterioro y/o las complicaciones de las que ya estuvieren presentes.</p> 
<p>Establecer la asociación entre los factores de riesgo del puesto de trabajo con la morbilidad sentida y los hallazgos clínicos realizados por los profesionales de salud, para determinar las estrategias de control en la fuente, el medio y el trabajador.</p>
<p>Recomendar actividades de Promoción de la salud y Prevención de la enfermedad, de aplicación colectiva, a seguir en los próximos meses de acuerdo con la situación diagnosticada.</p>";
$mes = array("enero", "febrero", "marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre", "diciembre");
$mes_ini = $mes[date('n',strtotime($this->sc_temp_fecha_inicial))-1];
$anno_ini = date('Y',strtotime($this->sc_temp_fecha_inicial));
$mes_fin = $mes[date('n',strtotime($this->sc_temp_fecha_final))-1];
$anno_fin = date('Y',strtotime($this->sc_temp_fecha_final));
$title_metodos = "<h1>3. MATERIALES Y METODOS</h1>";
$metodos = "<p>Fuentes de Información Las fuentes de información utilizadas para realizar el diagnóstico de salud fueron las siguientes:</p> 
<ul>
<li>Historias clínicas de exámenes médicos ocupacionales, realizadas entre $mes_ini de $anno_ini y $mes_fin de $anno_fin. </li>
<li>Perfiles médicos y psicológicos de cargo. </li>
<li>Profesiogramas realizados entre $mes_ini de $anno_ini y $mes_fin de $anno_fin. </li>
<li>Planta de personal de la empresa. </li>
<li>Informes de Accidentalidad consolidados entre $mes_ini de $anno_ini y $mes_fin de $anno_fin. </li>
<li>Informe de Enfermedades profesionales entre $mes_ini de $anno_ini y $mes_fin de $anno_fin. </li>
</ul>
<p>Procesamiento de Datos:  T-ONE Gestión Salud.</p>";
$title_resultados = "<h1>4. RESULTADOS CONSOLIDADOS</h1>";
$resultados = "<p>Los hallazgos de la Evaluación Médica Ocupacional de la población trabajadora de, se presentan a continuación en tablas y gráficas que reflejan la situación general de salud de la Empresa.</p>";

 
      $nm_select = "SELECT id_cliente FROM clientes WHERE (id_cliente IN (SELECT id_paciente FROM gs_agenda WHERE id IN (SELECT cita FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito)))) AND $condicion_sede GROUP BY id_cliente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pacientes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_pacientes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pacientes = false;
          $this->ds_pacientes_erro = $this->Db->ErrorMsg();
      } 
;
				 
 
      $nm_select = "SELECT lab_tipo_consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito)  AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_proposito = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_proposito[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_proposito = false;
          $this->ds_proposito_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "SELECT id_proposito, proposito FROM gs_list_lab_propositoconsulta WHERE 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipocons = array();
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
                        $this->ds_tipocons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipocons = false;
          $this->ds_tipocons_erro = $this->Db->ErrorMsg();
      } 
;
$num_tipos = count($this->ds_tipocons );
$num_pacientes = count($this->ds_pacientes );
$num_consultas = count($this->ds_proposito );

$t=0;
$u = 0;
foreach($this->ds_tipocons  as $key)
	{
	$numero = $this->CONTAR($this->ds_proposito ,$this->ds_tipocons[$t][0],0);
	if($numero != 0)
		{
	$arr_tipocons[$u][0] = $this->ds_tipocons[$t][1];
	$arr_tipocons[$u][1] = $this->CONTAR($this->ds_proposito ,$this->ds_tipocons[$t][0],0);
	$u = $u +1;
		}
		$t=$t+1;
	}

if(empty($arr_tipocons))
	$table_tipocons = "";
else
{
	$titulo = "";
	$encabezado = array("TIPO DE EXAMEN","FRECUENCIA");
	$ancho = array(60,40);
	$table_tipocons = $this->TABLA($titulo,$encabezado,$arr_tipocons,$ancho);
}

$num_ingreso = $this->CONTAR($this->ds_proposito ,1,0);
$num_periodico = $this->CONTAR($this->ds_proposito ,7,0);
$num_retiro = $this->CONTAR($this->ds_proposito ,8,0);
$title_socio = "<h2>4.1	CARACTERÍSTICAS SOCIODEMOGRÁFICAS DE LA POBLACIÓN</h2>";
$title_poblacion = "<h3>4.1.1	Población Evaluada</h3>";
$poblacion = "<p>Se evaluó a los trabajadores de $nombre_cliente teniendo como base una población objeto de $num_pacientes funcionarios, practicando $num_consultas consultas de medicina laboral entre $mes_ini de $anno_ini y $mes_fin de $anno_fin. La distribución por tipo de consulta se muestra en la siguiente tabla: </p>";


 
      $nm_select = "SELECT (SELECT sexo FROM clientes where id_cliente = id_paciente) FROM gs_agenda WHERE id IN(SELECT cita FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sexo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_sexo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sexo = false;
          $this->ds_sexo_erro = $this->Db->ErrorMsg();
      } 
;

$p = 0;
$num_masculino = 0;
$num_femenino = 0;
foreach($this->ds_sexo  as $PP)
	{
	 if($this->ds_sexo[$p][0] == 1)
		$num_masculino = $num_masculino + 1;
	 if($this->ds_sexo[$p][0] == 2)
		$num_femenino = $num_femenino + 1;
	
	$p = $p + 1;
	}

if($num_masculino >= $num_femenino)
	{
		$mas_genero = "masculino";
		$num_genero = $num_masculino;
	}
else
	{
		$mas_genero = "femenino";
		$num_genero = $num_femenino;
	}

$total = $num_masculino + $num_femenino;

$per_genero = round(($num_genero / $total), 2)* 100;

$title_distribucion = "<h3>4.1.2	Distribución por Sexo </h3>";
$distribucion = "<p>Se encontró que en el $per_genero % de la consultas realizadas, los pacientes reportaron pertenecer al género $mas_genero.</p>";



 
      $nm_select = "SELECT (SELECT fecha_nacimiento FROM clientes WHERE id_cliente = id_paciente) as fecha_n, start_date FROM gs_agenda WHERE id IN(SELECT cita FROM gs_consulta WHERE (convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 $condicion) AND  lab_tipo_consulta != '' AND lab_tipo_consulta IN($proposito) AND $remision) AND $condicion_sede"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_etario = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_etario[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_etario = false;
          $this->ds_etario_erro = $this->Db->ErrorMsg();
      } 
;

$c = count($this->ds_etario );
$e =0;
$rango1 = 0;
$rango2 = 0;
$rango3 = 0;
$rango4 = 0;
$rango5 = 0;

for($t=0;$t<$num_consultas;$t++)
	{
	if(!empty($this->ds_etario[$t][0]) and !empty($this->ds_etario[$t][1]))
	$edad_p = $this->EDAD($this->ds_etario[$t][0],$this->ds_etario[$t][1]);
	if($edad_p >= 18 AND $edad_p < 30) $rango1 = $rango1 + 1;
	if($edad_p >= 30 AND $edad_p < 40) $rango2 = $rango2 + 1;
	if($edad_p >= 40 AND $edad_p < 50) $rango3 = $rango3 + 1;
	if($edad_p >= 50 AND $edad_p < 60) $rango4 = $rango4 + 1;
	if($edad_p >= 60)  $rango5 = $rango5 + 1;
	}
	

$edades = array($rango1,$rango2,$rango3,$rango4,$rango5);
$maxVal = max($edades);
$maxKey = array_search($maxVal, $edades);

$rango[0] = "Entre 18 y 29";
$rango[1] = "Entre 30 y 39";
$rango[2] = "Entre 40 y 49";
$rango[3] = "Entre 50 y 59";
$rango[4] = "60 o más";

for($t=0;$t<5;$t++)
	{
	$per_rango = round(($edades[$t]/$num_consultas), 2)*100;
	$arr_etario[$t][0] = $rango[$t];
	$arr_etario[$t][1] = $edades[$t];
	$arr_etario[$t][2] = $per_rango;
	}
if(empty($arr_etario))
	$table_etario = "";
else
{
	$titulo = "";
	$encabezado = array("RANGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$table_etario = $this->TABLA($titulo,$encabezado,$arr_etario,$ancho);
}


$mas_etario = round(($maxVal/$num_consultas), 2)*100;
$title_etario = "<h3>4.1.3	Distribución de la población según Grupo Etário</h3>";
$etario = "<p>El $mas_etario % de lo pacientes evaluados en las consultas realizadas pertenece a rangos de edad entre $rango[$maxKey] años.</p>";

$title_escolar = "<h3>4.1.4	Distribución de la población según nivel de escolaridad</h3>";


 
      $nm_select = "SELECT (SELECT nivel_estudio_gs FROM clientes WHERE id_cliente = id_paciente) FROM gs_agenda WHERE id IN(SELECT cita FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 $condicion_c AND lab_tipo_consulta != '' AND lab_tipo_consulta IN($proposito) AND $remision_c AND $condicion_sede_p)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_escolaridad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_escolaridad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_escolaridad = false;
          $this->ds_escolaridad_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "SELECT nivel FROM gs_list_educacion WHERE 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nivelesed = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nivelesed[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nivelesed = false;
          $this->ds_nivelesed_erro = $this->Db->ErrorMsg();
      } 
;

$t = 0;
$u = 0;
foreach($this->ds_nivelesed  as $n)
	{
	$num_nivel = $this->CONTAR($this->ds_escolaridad ,$t,0);
	if($num_nivel != 0)
		{
		$per_escolaridad = round(($num_nivel/$num_consultas), 2)*100;
		$arr_escolar[$u][0] = $this->ds_nivelesed[$t][0];
		$arr_escolar[$u][1] = $num_nivel;
		$arr_escolar[$u][2] = $per_escolaridad;
		$u = $u + 1;
		}
	$t=$t+1;
	}

if(empty($arr_escolar))
	$table_escolar = "";
else
{
	$titulo = "";
	$encabezado = array("NIVEL DE ESCOLARIDAD","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$table_escolar = $this->TABLA($titulo,$encabezado,$arr_escolar,$ancho);
}


$title_caracteristicas = "<h2>4.2	CARACTERÍSTICAS LABORALES</h2>";
$title_cargos = "<h3>4.2.1	Distribución de la población según cargos </h3>";

 
      $nm_select = "SELECT lab_cargo, COUNT(lab_cargo), ROUND((100*COUNT(lab_cargo)/$num_consultas),2) FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' AND lab_tipo_consulta IN($proposito)  $condicion AND $remision AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede))GROUP BY lab_cargo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cargos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cargos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cargos = false;
          $this->ds_cargos_erro = $this->Db->ErrorMsg();
      } 
;

if(empty($this->ds_cargos ))
	$table_cargos = "";
else
{
	$titulo = "";
	$encabezado = array("CARGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$table_cargos = $this->TABLA($titulo,$encabezado,$this->ds_cargos ,$ancho);
}

$cargos = "<p>Los cargos se derivan de la información suministrada por los trabajadores y corresponden a la actividad económica de la organización.</p>";


$title_peligros = "<h3>4.2.2	Peligros percibidos</h3>";
$peligros = "<p>Los resultados aquí mostrados se basan en el auto-reporte de los trabajadores donde se evalúa la percepción que tienen con respecto a los peligros en el ambiente de trabajo. Es importante cruzar esta información con la matriz de peligros de la Empresa. 
Los peligros reportados son:</p>";

 
      $nm_select = "SELECT `id_riesgos`, `consulta`, `control`, `fisicos`, `biologicos`, `biomecanicos`, `quimicos`, `psicosociales`, `epp` FROM `gs_consulta_laboral` WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' AND lab_tipo_consulta IN($proposito) $condicion AND $remision AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_riesgos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_riesgos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_riesgos = false;
          $this->ds_riesgos_erro = $this->Db->ErrorMsg();
      } 
;

$arr_fisicos = $this->ARR_RIESGOS($this->ds_riesgos ,3,1,$num_consultas);
var_dump($arr_fisicos);
$arr_biologicos = $this->ARR_RIESGOS($this->ds_riesgos ,4,2,$num_consultas);
var_dump($arr_biologicos);
$arr_biomecanicos = $this->ARR_RIESGOS($this->ds_riesgos ,5,3,$num_consultas);
var_dump($arr_biomecanicos);
$arr_quimicos = $this->ARR_RIESGOS($this->ds_riesgos ,6,4,$num_consultas);
var_dump($arr_quimicos);
$arr_psicosociales = $this->ARR_RIESGOS($this->ds_riesgos ,7,5,$num_consultas);
var_dump($arr_psicosociales);

if(empty($arr_fisicos))
	$r_fisicos = "";
else
{
	$titulo = "Riesgos Físicos";
	$encabezado = array("RIESGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$r_fisicos = $this->TABLA($titulo,$encabezado,$arr_fisicos,$ancho);
}

if(empty($arr_biologicos))
	$r_biologicos = "";
else
{
	$titulo = "Riesgos Biológicos";
	$encabezado = array("RIESGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$r_biologicos = $this->TABLA($titulo,$encabezado,$arr_biologicos,$ancho);
}

if(empty($arr_biomecanicos))
	$r_biomecanicos = "";
else
{
	$titulo = "Riesgos Biomecánicos";
	$encabezado = array("RIESGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$r_biomecanicos = $this->TABLA($titulo,$encabezado,$arr_biomecanicos,$ancho);
}
if(empty($arr_quimicos))
	$r_quimicos = "";
else
{
	$titulo = "Riesgos Químicos";
	$encabezado = array("RIESGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$r_quimicos = $this->TABLA($titulo,$encabezado,$arr_quimicos,$ancho);
}
if(empty($arr_psicosociales))
	$r_psicosociales = "";
else
{
	$titulo = "Riesgos Psicosociales";
	$encabezado = array("RIESGO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$r_psicosociales = $this->TABLA($titulo,$encabezado,$arr_psicosociales,$ancho);
}

$tablas_riesgos = $r_fisicos.$r_biologicos.$r_biomecanicos.$r_quimicos.$r_psicosociales;

 
      $nm_select = "SELECT antecedentes_osteo FROM gs_osteomuscular WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' AND lab_tipo_consulta IN($proposito) $condicion AND $remision AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_antecedentes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_antecedentes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_antecedentes = false;
          $this->ds_antecedentes_erro = $this->Db->ErrorMsg();
      } 
;

$str_antecedentes = "";
if(!empty($this->ds_antecedentes ))
	{
	$num = count($this->ds_antecedentes );
	for($t=0;$t<$num;$t++)
		{
		$str_ante = $this->ds_antecedentes[$t][0];
		$str_antecedentes = $str_antecedentes.";".$str_ante;
		}
	$arr_antecedentes = array_filter(explode(";",$str_antecedentes));
	$arr_ante_unico = array_unique($arr_antecedentes);
	$arr_count_ante = array_count_values($arr_antecedentes);
	$c = count($arr_ante_unico);
	$t=0;
	foreach($arr_ante_unico as $ante_index)
		{
		 
      $nm_select = "SELECT antecedente FROM gs_list_antecedentes WHERE id_antecedentes = $ante_index"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_list_antecedentes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_list_antecedentes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_list_antecedentes = false;
          $this->ds_list_antecedentes_erro = $this->Db->ErrorMsg();
      } 
;
		$arr_ant_texto = $this->ds_list_antecedentes[0][0];
		$arr_ant_frec = $arr_count_ante[$ante_index];
		$arr_ant_per = round(($arr_ant_frec/$num_consultas), 2)*100;
		$arr_ante_osteo[$t][0] = $arr_ant_texto;
		$arr_ante_osteo[$t][1] = $arr_ant_frec;
		$arr_ante_osteo[$t][2] = $arr_ant_per;
		$t=$t + 1;
		}
	}
else
	echo "no hay antecedentes";

$titulo = "Antecedentes Osteomusculares";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_ante_osteo = $this->TABLA($titulo,$encabezado,$arr_ante_osteo,$ancho);
$title_habitos = "<h2>4.3	HÁBITOS EXTRALABORALES</h2>";

 
      $nm_select = "SELECT `consulta`, `control`, `habito`, SUM(habito), `cantidad`, `frecuencia`, `Observaciones` FROM `gs_laboral_habitos` WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede))) AND habito = 2 GROUP BY habito"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fumador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_fumador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fumador = false;
          $this->ds_fumador_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_fumador[0][2]))
	$fuman = $this->ds_fumador[0][3];
else
	$fuman = 0;

$per_fuman = round(($fuman/$num_consultas), 2)*100 ;
$per_nofuman = 100 - $per_fuman ;
$title_tabaquismo = "<h3>4.3.1	Tabaquismo </h3>";
$tabaquismo = "<p>El $per_fuman % de las personas evaluadas refirió fumar  y un  $per_nofuman % refirió no ser fumador.</p>";

 
      $nm_select = "SELECT `id_actividadfis`, `consulta`, `control`, COUNT(habito), `cantidad`, `frecuencia`, `Observaciones` FROM `gs_laboral_actividad` WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_paciente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_actividad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_actividad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_actividad = false;
          $this->ds_actividad_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->ds_actividad[0][3]))
	$activo = $this->ds_actividad[0][3];
else
	$activo = 0;

$per_activo = round(($activo/$num_consultas), 2)*100;

$title_actividad = "<h3>4.3.2	Actividad Física</h3>";
$actividad = "<p>Un $per_activo % de la población evaluada refirió realizar algún tipo de actividad física, en forma periódica.</p>"; 

 
      $nm_select = "SELECT `consulta`, `control`, `habito`, SUM(habito), `cantidad`, `frecuencia`, `Observaciones` FROM `gs_laboral_habitos` WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede))) AND habito = 1 GROUP BY habito"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_licor = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_licor[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_licor = false;
          $this->ds_licor_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_licor[0][2]))
	$beben = $this->ds_licor[0][3];
else
	$beben = 0;
$per_toman = round(($beben/$num_consultas), 2)*100;
$title_licor = "<h3>4.3.3	Licor </h3>";
$licor = "<p>Un $per_toman % de las personas refirió ingerir licor en forma ocasional.</p>";


 
      $nm_select = "SELECT consulta, `typ_imc` FROM `gs_examen_fisico` WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_imc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_imc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_imc = false;
          $this->ds_imc_erro = $this->Db->ErrorMsg();
      } 
;
$c = count($this->ds_imc );
$imc_normal = 0;
$imc_sobre = 0;
$imc_1 = 0;
$imc_2 = 0;
$imc_3 = 0;
for($t=0;$t<$c;$t++)
	{
	if ($this->ds_imc[$t][1] >= 18.5 and $this->ds_imc[$t][1] < 25) $imc_normal = $imc_normal + 1;
	if ($this->ds_imc[$t][1] >= 25 and $this->ds_imc[$t][1] < 30) $imc_sobre = $imc_sobre + 1;
	if ($this->ds_imc[$t][1] >= 30 and $this->ds_imc[$t][1] < 35) $imc_1 = $imc_1 + 1;
	if ($this->ds_imc[$t][1] >= 35 and $this->ds_imc[$t][1] < 40) $imc_2 = $imc_2 + 1;
	if ($this->ds_imc[$t][1] >= 40)  $imc_3 = $imc_3 + 1;
	}
$per_normal = round(($imc_normal/$num_consultas) ,2)*100;
$per_sobre = round(($imc_sobre/$num_consultas) ,2)*100;
$per_1 = round(($imc_1/$num_consultas) ,2)*100;
$per_2 = round(($imc_2/$num_consultas) ,2)*100;
$per_3 = round(($imc_3/$num_consultas) ,2)*100;

$arr_imc[0][0] = "NORMAL";
$arr_imc[0][1] = "18.5 - 24.9";
$arr_imc[0][2] = $imc_normal;
$arr_imc[0][3] = $per_normal;

$arr_imc[1][0] = "SOBREPESO";
$arr_imc[1][1] = "25 - 29.9";
$arr_imc[1][2] = $imc_sobre;
$arr_imc[1][3] = $per_sobre;

$arr_imc[2][0] = "OBESIDAD GRADO I";
$arr_imc[2][1] = "30 - 34.9";
$arr_imc[2][2] = $imc_1;
$arr_imc[2][3] = $per_1;

$arr_imc[3][0] = "OBESIDAD GRADO II";
$arr_imc[3][1] = "35 - 39.9";
$arr_imc[3][2] = $imc_2;
$arr_imc[3][3] = $per_2;

$arr_imc[4][0] = "OBESIDAD GRADO III";
$arr_imc[4][1] = "40 o más";
$arr_imc[4][2] = $imc_3;
$arr_imc[4][3] = $per_3;

if(empty($arr_imc))
	$tabla_imc = "";
else
{
	$titulo = "";
	$encabezado = array("RESULTADO","RANGO IMC","FRECUENCIA","PORCENTAJE");
	$ancho = array(30,30,20,20);
	$tabla_imc = $this->TABLA($titulo,$encabezado,$arr_imc,$ancho);
}

$title_imc = "<h3>4.3.4	Índice de Masa Corporal </h3>";
$imc = "<p>En la siguiente tabla se muestra la distribución del personal evaluado en los diferentes rangos de acuerdo a la OMS.</p>";

 
      $nm_select = "SELECT (SELECT `desc4` FROM `gs_list_cie10` WHERE `id_cie10` = id_codcie10), COUNT(id_codcie10) as frecuencia, ROUND((100*COUNT(id_codcie10)/$num_consultas),2) as porcentaje FROM `gs_diagnostico` WHERE `consulta` IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede))) GROUP BY id_codcie10 ORDER BY frecuencia DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diagnosticos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_diagnosticos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_diagnosticos = false;
          $this->ds_diagnosticos_erro = $this->Db->ErrorMsg();
      } 
;

if(empty($this->ds_diagnosticos ))
	$tabla_diagnosticos = "";
else
{
	$titulo = "";
	$encabezado = array("DIAGNOSTICO","FRECUENCIA","PORCENTAJE");
	$ancho = array(60,20,20);
	$tabla_diagnosticos = $this->TABLA($titulo,$encabezado,$this->ds_diagnosticos ,$ancho);
}

$title_patologia = "<h2>4.4	PATOLOGÍA OCUPACIONAL REPORTADA </h2>";
$patologia = "<p>La patología ocupacional se refiere a los antecedentes de accidentalidad laboral y enfermedad de origen laboral que hayan referido los trabajadores en el periodo analizado dentro de la Empresa. Se reportan 0 accidentes laborales en el último periodo no hay estudio de enfermedades laborales.</p>"; 

$title_diagnosticos = "<h3>4.4.1	Principales Diagnósticos</h3>";
$diagnosticos = "<p>Se describen las patologías encontradas en la población trabajadora.</p>";

$title_paraclini = "<h3>4.4.2	Resultados generales de pruebas clínicas y paraclínicas</h3>";
$paraclini = "<p>Se muestra la estadística de los resultados de las pruebas clínicas y paraclinicas realizadas a la población trabajadora.</p>";

 
      $nm_select = "SELECT oido_derecho, oido_izquierdo FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_audio_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_audio_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_audio_total = false;
          $this->ds_audio_total_erro = $this->Db->ErrorMsg();
      } 
;

$audio_total = count($this->ds_audio_total );

 
      $nm_select = "SELECT oido_derecho, oido_izquierdo FROM gs_lab_paraclinicos WHERE oido_derecho = 1 AND oido_izquierdo = 1 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_audio_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_audio_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_audio_normal = false;
          $this->ds_audio_normal_erro = $this->Db->ErrorMsg();
      } 
;
$audio_normal = count($this->ds_audio_normal );
$per_audio_normal = round(($audio_normal/$audio_total),2)*100;

 
      $nm_select = "SELECT oido_derecho, oido_izquierdo FROM gs_lab_paraclinicos WHERE (oido_derecho = 2 OR oido_izquierdo = 2) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_audio_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_audio_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_audio_anormal = false;
          $this->ds_audio_anormal_erro = $this->Db->ErrorMsg();
      } 
;

$audio_anormal = count($this->ds_audio_anormal );
$per_audio_anormal = round(($audio_anormal/$audio_total),2)*100;

$audio_noregistra = $audio_total - $audio_normal - $audio_anormal;
$per_audio_noregistra = round(($audio_noregistra/$audio_total),2)*100;

$arr_audiometria[0][0] = "Normal";
$arr_audiometria[0][1] = $audio_normal;
$arr_audiometria[0][2] = $per_audio_normal;

$arr_audiometria[1][0] = "Anormal";
$arr_audiometria[1][1] = $audio_anormal;
$arr_audiometria[1][2] = $per_audio_anormal;

$arr_audiometria[2][0] = "No realizado";
$arr_audiometria[2][1] = $audio_noregistra;
$arr_audiometria[2][2] = $per_audio_noregistra;

$titulo = "AUDIOMETRIA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_audiometria = $this->TABLA($titulo,$encabezado,$arr_audiometria,$ancho);

 
      $nm_select = "SELECT ojo_derecho, ojo_izquierdo FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_visio_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_visio_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_visio_total = false;
          $this->ds_visio_total_erro = $this->Db->ErrorMsg();
      } 
;

$visio_total = count($this->ds_visio_total );

 
      $nm_select = "SELECT ojo_derecho, ojo_izquierdo FROM gs_lab_paraclinicos WHERE (ojo_derecho = 1 AND ojo_izquierdo = 1) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_visio_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_visio_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_visio_normal = false;
          $this->ds_visio_normal_erro = $this->Db->ErrorMsg();
      } 
;

$visio_normal = count($this->ds_visio_normal );
$per_visio_normal = round(($visio_normal/$visio_total),2)*100;

 
      $nm_select = "SELECT ojo_derecho, ojo_izquierdo FROM gs_lab_paraclinicos WHERE (ojo_derecho = 2 OR ojo_izquierdo = 2) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_visio_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_visio_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_visio_anormal = false;
          $this->ds_visio_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$visio_anormal = count($this->ds_visio_anormal );
$per_visio_anormal = round(($visio_anormal/$visio_total),2)*100;

$visio_noregistra = $visio_total - $visio_normal - $visio_anormal;
$per_visio_noregistra = round(($visio_noregistra/$visio_total),2)*100;

$arr_visiometria[0][0] = "Normal";
$arr_visiometria[0][1] = $visio_normal;
$arr_visiometria[0][2] = $per_visio_normal;

$arr_visiometria[1][0] = "Anormal";
$arr_visiometria[1][1] = $visio_anormal;
$arr_visiometria[1][2] = $per_visio_anormal;

$arr_visiometria[2][0] = "No realizado";
$arr_visiometria[2][1] = $visio_noregistra;
$arr_visiometria[2][2] = $per_visio_noregistra;

$titulo = "VISIOMETRIA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_visiometria = $this->TABLA($titulo,$encabezado,$arr_visiometria,$ancho);
 
      $nm_select = "SELECT opto_derecho, opto_izquierdo FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_opto_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_opto_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_opto_total = false;
          $this->ds_opto_total_erro = $this->Db->ErrorMsg();
      } 
;

$opto_total = count($this->ds_opto_total );

 
      $nm_select = "SELECT opto_derecho, opto_izquierdo FROM gs_lab_paraclinicos WHERE (opto_derecho = 1 AND opto_izquierdo = 1) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_opto_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_opto_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_opto_normal = false;
          $this->ds_opto_normal_erro = $this->Db->ErrorMsg();
      } 
;

$opto_normal = count($this->ds_opto_normal );
$per_opto_normal = round(($opto_normal/$opto_total),2)*100;

 
      $nm_select = "SELECT opto_derecho, opto_izquierdo FROM gs_lab_paraclinicos WHERE (opto_derecho = 2 OR opto_izquierdo = 2) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_opto_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_opto_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_opto_anormal = false;
          $this->ds_opto_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$opto_anormal = count($this->ds_opto_anormal );
$per_opto_anormal = round(($opto_anormal/$opto_total),2)*100;

$opto_noregistra = $opto_total - $opto_normal - $opto_anormal;
$per_opto_noregistra = round(($opto_noregistra/$opto_total),2)*100;

$arr_optometria[0][0] = "Normal";
$arr_optometria[0][1] = $opto_normal;
$arr_optometria[0][2] = $per_opto_normal;

$arr_optometria[1][0] = "Anormal";
$arr_optometria[1][1] = $opto_anormal;
$arr_optometria[1][2] = $per_opto_anormal;

$arr_optometria[2][0] = "No realizado";
$arr_optometria[2][1] = $opto_noregistra;
$arr_optometria[2][2] = $per_opto_noregistra;

$titulo = "OPTOMETRIA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_optometria = $this->TABLA($titulo,$encabezado,$arr_optometria,$ancho);
 
      $nm_select = "SELECT espirometria FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_espiro_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_espiro_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_espiro_total = false;
          $this->ds_espiro_total_erro = $this->Db->ErrorMsg();
      } 
;

$espiro_total = count($this->ds_espiro_total );

 
      $nm_select = "SELECT espirometria FROM gs_lab_paraclinicos WHERE (espirometria = 1) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_espiro_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_espiro_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_espiro_normal = false;
          $this->ds_espiro_normal_erro = $this->Db->ErrorMsg();
      } 
;

$espiro_normal = count($this->ds_espiro_normal );
$per_espiro_normal = round(($espiro_normal/$espiro_total),2)*100;

 
      $nm_select = "SELECT espirometria FROM gs_lab_paraclinicos WHERE (espirometria = 2) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_espiro_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_espiro_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_espiro_anormal = false;
          $this->ds_espiro_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$espiro_anormal = count($this->ds_espiro_anormal );
$per_espiro_anormal = round(($espiro_anormal/$espiro_total),2)*100;

$espiro_noregistra = $espiro_total - $espiro_normal - $espiro_anormal;
$per_espiro_noregistra = round(($espiro_noregistra/$espiro_total),2)*100;

$arr_espirometria[0][0] = "Normal";
$arr_espirometria[0][1] = $espiro_normal;
$arr_espirometria[0][2] = $per_espiro_normal;

$arr_espirometria[1][0] = "Anormal";
$arr_espirometria[1][1] = $espiro_anormal;
$arr_espirometria[1][2] = $per_espiro_anormal;

$arr_espirometria[2][0] = "No realizado";
$arr_espirometria[2][1] = $espiro_noregistra;
$arr_espirometria[2][2] = $per_espiro_noregistra;


$titulo = "ESPIROMETRIA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_espirometria = $this->TABLA($titulo,$encabezado,$arr_espirometria,$ancho);
 
      $nm_select = "SELECT psicosensometrico FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_psico_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_psico_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_psico_total = false;
          $this->ds_psico_total_erro = $this->Db->ErrorMsg();
      } 
;

$psico_total = count($this->ds_psico_total );

 
      $nm_select = "SELECT psicosensometrico FROM gs_lab_paraclinicos WHERE (psicosensometrico = 1) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_psico_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_psico_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_psico_normal = false;
          $this->ds_psico_normal_erro = $this->Db->ErrorMsg();
      } 
;

$psico_normal = count($this->ds_psico_normal );
$per_psico_normal = round(($psico_normal/$psico_total),2)*100;

 
      $nm_select = "SELECT psicosensometrico FROM gs_lab_paraclinicos WHERE (psicosensometrico = 2) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_psico_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_psico_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_psico_anormal = false;
          $this->ds_psico_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$psico_anormal = count($this->ds_psico_anormal );
$per_psico_anormal = round(($psico_anormal/$psico_total),2)*100;

$psico_noregistra = $psico_total - $psico_normal - $psico_anormal;
$per_psico_noregistra = round(($psico_noregistra/$psico_total),2)*100;

$arr_psicosensometrico[0][0] = "Normal";
$arr_psicosensometrico[0][1] = $psico_normal;
$arr_psicosensometrico[0][2] = $per_psico_normal;

$arr_psicosensometrico[1][0] = "Anormal";
$arr_psicosensometrico[1][1] = $psico_anormal;
$arr_psicosensometrico[1][2] = $per_psico_anormal;

$arr_psicosensometrico[2][0] = "No realizado";
$arr_psicosensometrico[2][1] = $psico_noregistra;
$arr_psicosensometrico[2][2] = $per_psico_noregistra;


$titulo = "PSICOSENSOMETRICO";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_psicosensometrico = $this->TABLA($titulo,$encabezado,$arr_psicosensometrico,$ancho);
 
      $nm_select = "SELECT toxicologica FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_toxico_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_toxico_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_toxico_total = false;
          $this->ds_toxico_total_erro = $this->Db->ErrorMsg();
      } 
;

$toxico_total = count($this->ds_toxico_total );

 
      $nm_select = "SELECT toxicologica FROM gs_lab_paraclinicos WHERE (toxicologica = 1) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_toxico_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_toxico_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_toxico_normal = false;
          $this->ds_toxico_normal_erro = $this->Db->ErrorMsg();
      } 
;

$toxico_normal = count($this->ds_toxico_normal );
$per_toxico_normal = round(($toxico_normal/$toxico_total),2)*100;

 
      $nm_select = "SELECT toxicologica FROM gs_lab_paraclinicos WHERE (toxicologica = 2) AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_toxico_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_toxico_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_toxico_anormal = false;
          $this->ds_toxico_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$toxico_anormal = count($this->ds_toxico_anormal );
$per_toxico_anormal = round(($toxico_anormal/$toxico_total),2)*100;

$toxico_noregistra = $toxico_total - $toxico_normal - $toxico_anormal;
$per_toxico_noregistra = round(($toxico_noregistra/$toxico_total),2)*100;

$arr_toxicologica[0][0] = "Normal";
$arr_toxicologica[0][1] = $toxico_normal;
$arr_toxicologica[0][2] = $per_toxico_normal;

$arr_toxicologica[1][0] = "Anormal";
$arr_toxicologica[1][1] = $toxico_anormal;
$arr_toxicologica[1][2] = $per_toxico_anormal;

$arr_toxicologica[2][0] = "No realizado";
$arr_toxicologica[2][1] = $toxico_noregistra;
$arr_toxicologica[2][2] = $per_toxico_noregistra;


$titulo = "TOXICOLOGICA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_toxicologica = $this->TABLA($titulo,$encabezado,$arr_toxicologica,$ancho);


 
      $nm_select = "SELECT hemoglobina FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemo_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemo_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemo_total = false;
          $this->ds_hemo_total_erro = $this->Db->ErrorMsg();
      } 
;

$hemo_total = count($this->ds_hemo_total );

 
      $nm_select = "SELECT hemoglobina FROM gs_lab_paraclinicos WHERE hemoglobina = 1 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemo_baja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemo_baja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemo_baja = false;
          $this->ds_hemo_baja_erro = $this->Db->ErrorMsg();
      } 
;

$hemo_baja = count($this->ds_hemo_baja );
$per_hemo_baja = round(($hemo_baja/$hemo_total),2)*100;

 
      $nm_select = "SELECT hemoglobina FROM gs_lab_paraclinicos WHERE hemoglobina = 2 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemo_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemo_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemo_normal = false;
          $this->ds_hemo_normal_erro = $this->Db->ErrorMsg();
      } 
;

$hemo_normal = count($this->ds_hemo_normal );
$per_hemo_normal = round(($hemo_normal/$hemo_total),2)*100;

 
      $nm_select = "SELECT hemoglobina FROM gs_lab_paraclinicos WHERE hemoglobina = 3 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemo_alta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemo_alta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemo_alta = false;
          $this->ds_hemo_alta_erro = $this->Db->ErrorMsg();
      } 
;
$hemo_alta = count($this->ds_hemo_alta );
$per_hemo_alta = round(($hemo_alta/$hemo_total),2)*100;


$hemo_noregistra = $hemo_total - $hemo_normal - $hemo_baja - $hemo_alta;
$per_hemo_noregistra = round(($hemo_noregistra/$hemo_total),2)*100;

$arr_hemoglobina[0][0] = "Baja";
$arr_hemoglobina[0][1] = $hemo_baja;
$arr_hemoglobina[0][2] = $per_hemo_baja;

$arr_hemoglobina[1][0] = "Normal";
$arr_hemoglobina[1][1] = $hemo_normal;
$arr_hemoglobina[1][2] = $per_hemo_normal;

$arr_hemoglobina[2][0] = "Alta";
$arr_hemoglobina[2][1] = $hemo_alta;
$arr_hemoglobina[2][2] = $per_hemo_alta;

$arr_hemoglobina[3][0] = "No realizado";
$arr_hemoglobina[3][1] = $hemo_noregistra;
$arr_hemoglobina[3][2] = $per_hemo_noregistra;

$titulo = "HEMOGLOBINA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_hemoglobina = $this->TABLA($titulo,$encabezado,$arr_hemoglobina,$ancho);

 
      $nm_select = "SELECT hematocrito FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemato_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemato_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemato_total = false;
          $this->ds_hemato_total_erro = $this->Db->ErrorMsg();
      } 
;

$hemato_total = count($this->ds_hemato_total );

 
      $nm_select = "SELECT hematocrito FROM gs_lab_paraclinicos WHERE hematocrito = 1 AND  consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemato_baja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemato_baja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemato_baja = false;
          $this->ds_hemato_baja_erro = $this->Db->ErrorMsg();
      } 
;
$hemato_baja = count($this->ds_hemato_baja );
$per_hemato_baja = round(($hemato_baja/$hemato_total),2)*100;

 
      $nm_select = "SELECT hematocrito FROM gs_lab_paraclinicos WHERE hematocrito = 2 AND  consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemato_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemato_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemato_normal = false;
          $this->ds_hemato_normal_erro = $this->Db->ErrorMsg();
      } 
;
$hemato_normal = count($this->ds_hemato_normal );
$per_hemato_normal = round(($hemato_normal/$hemato_total),2)*100;

 
      $nm_select = "SELECT hematocrito FROM gs_lab_paraclinicos WHERE hematocrito = 3 AND  consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hemato_alta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hemato_alta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hemato_alta = false;
          $this->ds_hemato_alta_erro = $this->Db->ErrorMsg();
      } 
;
$hemato_alta = count($this->ds_hemato_alta );
$per_hemato_alta = round(($hemato_alta/$hemato_total),2)*100;


$hemato_noregistra = $hemato_total - $hemato_normal - $hemato_baja - $hemato_alta;
$per_hemato_noregistra = round(($hemato_noregistra/$hemato_total),2)*100;

$arr_hematocrito[0][0] = "Baja";
$arr_hematocrito[0][1] = $hemato_baja;
$arr_hematocrito[0][2] = $per_hemato_baja;

$arr_hematocrito[1][0] = "Normal";
$arr_hematocrito[1][1] = $hemato_normal;
$arr_hematocrito[1][2] = $per_hemato_normal;

$arr_hematocrito[2][0] = "Alta";
$arr_hematocrito[2][1] = $hemato_alta;
$arr_hematocrito[2][2] = $per_hemato_alta;

$arr_hematocrito[3][0] = "No realizado";
$arr_hematocrito[3][1] = $hemato_noregistra;
$arr_hematocrito[3][2] = $per_hemato_noregistra;

$titulo = "HEMATOCRITOS";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_hematocrito = $this->TABLA($titulo,$encabezado,$arr_hematocrito,$ancho);

 
      $nm_select = "SELECT colesterol FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cole_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cole_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cole_total = false;
          $this->ds_cole_total_erro = $this->Db->ErrorMsg();
      } 
;
$cole_total = count($this->ds_cole_total );

 
      $nm_select = "SELECT colesterol FROM gs_lab_paraclinicos WHERE colesterol = 1 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND   lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cole_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cole_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cole_normal = false;
          $this->ds_cole_normal_erro = $this->Db->ErrorMsg();
      } 
;
$cole_normal = count($this->ds_cole_normal );
$per_cole_normal = round(($cole_normal/$cole_total),2)*100;

 
      $nm_select = "SELECT colesterol FROM gs_lab_paraclinicos WHERE colesterol = 2 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND   lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cole_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cole_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cole_anormal = false;
          $this->ds_cole_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$cole_anormal = count($this->ds_cole_anormal );
$per_cole_anormal = round(($cole_anormal/$cole_total),2)*100;

$cole_noregistra = $cole_total - $cole_normal - $cole_anormal;
$per_cole_noregistra = round(($cole_noregistra/$cole_total),2)*100;

$arr_colesterol[0][0] = "Normal";
$arr_colesterol[0][1] = $cole_normal;
$arr_colesterol[0][2] = $per_cole_normal;

$arr_colesterol[1][0] = "Anormal";
$arr_colesterol[1][1] = $cole_anormal;
$arr_colesterol[1][2] = $per_cole_anormal;

$arr_colesterol[2][0] = "No realizado";
$arr_colesterol[2][1] = $cole_noregistra;
$arr_colesterol[2][2] = $per_cole_noregistra;

$titulo = "COLESTEROL";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_colesterol = $this->TABLA($titulo,$encabezado,$arr_colesterol,$ancho);

 
      $nm_select = "SELECT trigliceridos FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_trigli_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_trigli_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_trigli_total = false;
          $this->ds_trigli_total_erro = $this->Db->ErrorMsg();
      } 
;
$trigli_total = count($this->ds_trigli_total );

 
      $nm_select = "SELECT trigliceridos FROM gs_lab_paraclinicos WHERE trigliceridos = 1 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND  cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_trigli_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_trigli_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_trigli_normal = false;
          $this->ds_trigli_normal_erro = $this->Db->ErrorMsg();
      } 
;
$trigli_normal = count($this->ds_trigli_normal );
$per_trigli_normal = round(($trigli_normal/$trigli_total),2)*100;

 
      $nm_select = "SELECT trigliceridos FROM gs_lab_paraclinicos WHERE trigliceridos = 2 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_trigli_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_trigli_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_trigli_anormal = false;
          $this->ds_trigli_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$trigli_anormal = count($this->ds_trigli_anormal );
$per_trigli_anormal = round(($trigli_anormal/$trigli_total),2)*100;

$trigli_noregistra = $trigli_total - $trigli_normal - $trigli_anormal;
$per_trigli_noregistra = round(($trigli_noregistra/$trigli_total),2)*100;

$arr_trigliceridos[0][0] = "Normal";
$arr_trigliceridos[0][1] = $trigli_normal;
$arr_trigliceridos[0][2] = $per_trigli_normal;

$arr_trigliceridos[1][0] = "Anormal";
$arr_trigliceridos[1][1] = $trigli_anormal;
$arr_trigliceridos[1][2] = $per_trigli_anormal;

$arr_trigliceridos[2][0] = "No realizado";
$arr_trigliceridos[2][1] = $trigli_noregistra;
$arr_trigliceridos[2][2] = $per_trigli_noregistra;

$titulo = "TRIGLICERIDOS";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_trigliceridos = $this->TABLA($titulo,$encabezado,$arr_trigliceridos,$ancho);

 
      $nm_select = "SELECT hdl FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hdl_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hdl_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hdl_total = false;
          $this->ds_hdl_total_erro = $this->Db->ErrorMsg();
      } 
;
$hdl_total = count($this->ds_hdl_total );

 
      $nm_select = "SELECT hdl FROM gs_lab_paraclinicos WHERE hdl = 1 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision   AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hdl_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hdl_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hdl_normal = false;
          $this->ds_hdl_normal_erro = $this->Db->ErrorMsg();
      } 
;
$hdl_normal = count($this->ds_hdl_normal );
$per_hdl_normal = round(($hdl_normal/$hdl_total),2)*100;

 
      $nm_select = "SELECT hdl FROM gs_lab_paraclinicos WHERE hdl = 2 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hdl_anormal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_hdl_anormal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hdl_anormal = false;
          $this->ds_hdl_anormal_erro = $this->Db->ErrorMsg();
      } 
;
$hdl_anormal = count($this->ds_hdl_anormal );
$per_hdl_anormal = round(($hdl_anormal/$hdl_total),2)*100;

$hdl_noregistra = $hdl_total - $hdl_normal - $hdl_anormal;
$per_hdl_noregistra = round(($hdl_noregistra/$hdl_total),2)*100;

$arr_hdl[0][0] = "Normal";
$arr_hdl[0][1] = $hdl_normal;
$arr_hdl[0][2] = $per_hdl_normal;

$arr_hdl[1][0] = "Anormal";
$arr_hdl[1][1] = $hdl_anormal;
$arr_hdl[1][2] = $per_hdl_anormal;

$arr_hdl[2][0] = "No realizado";
$arr_hdl[2][1] = $hdl_noregistra;
$arr_hdl[2][2] = $per_hdl_noregistra;

$titulo = "HDL";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_hdl = $this->TABLA($titulo,$encabezado,$arr_hdl,$ancho);

 
      $nm_select = "SELECT glicemia FROM gs_lab_paraclinicos WHERE consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_glice_total = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_glice_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_glice_total = false;
          $this->ds_glice_total_erro = $this->Db->ErrorMsg();
      } 
;
$glice_total = count($this->ds_glice_total );

 
      $nm_select = "SELECT glicemia FROM gs_lab_paraclinicos WHERE glicemia = 1 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_glice_baja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_glice_baja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_glice_baja = false;
          $this->ds_glice_baja_erro = $this->Db->ErrorMsg();
      } 
;
$glice_baja = count($this->ds_glice_baja );
$per_glice_baja = round(($glice_baja/$glice_total),2)*100;

 
      $nm_select = "SELECT glicemia FROM gs_lab_paraclinicos WHERE glicemia = 2 AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_glice_normal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_glice_normal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_glice_normal = false;
          $this->ds_glice_normal_erro = $this->Db->ErrorMsg();
      } 
;
$glice_normal = count($this->ds_glice_normal );
$per_glice_normal = round(($glice_normal/$glice_total),2)*100;

 
      $nm_select = "SELECT glicemia FROM gs_lab_paraclinicos WHERE glicemia = 3  AND consulta IN (SELECT consulta FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede)))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_glice_alta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_glice_alta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_glice_alta = false;
          $this->ds_glice_alta_erro = $this->Db->ErrorMsg();
      } 
;
$glice_alta = count($this->ds_glice_alta );
$per_glice_alta = round(($glice_alta/$glice_total),2)*100;

$glice_noregistra = $glice_total - $glice_normal - $glice_baja - $glice_alta;
$per_glice_noregistra = round(($glice_noregistra/$glice_total),2)*100;

$arr_glicemia[0][0] = "Baja";
$arr_glicemia[0][1] = $glice_baja;
$arr_glicemia[0][2] = $per_glice_baja;

$arr_glicemia[1][0] = "Normal";
$arr_glicemia[1][1] = $glice_normal;
$arr_glicemia[1][2] = $per_glice_normal;

$arr_glicemia[2][0] = "Alta";
$arr_glicemia[2][1] = $glice_alta;
$arr_glicemia[2][2] = $per_glice_alta;

$arr_glicemia[3][0] = "No realizado";
$arr_glicemia[3][1] = $glice_noregistra;
$arr_glicemia[3][2] = $per_glice_noregistra;

$titulo = "GLICEMIA";
$encabezado = array("RESULTADO","FRECUENCIA","PORCENTAJE");
$ancho = array(60,20,20);
$tabla_glicemia = $this->TABLA($titulo,$encabezado,$arr_glicemia,$ancho);
	
$texto_paraclinicos = $title_paraclini.$paraclini.$tabla_audiometria.$tabla_visiometria.$tabla_optometria.$tabla_espirometria.$tabla_psicosensometrico.$tabla_toxicologica.$tabla_hemoglobina.$tabla_hematocrito.$tabla_colesterol.$tabla_trigliceridos.$tabla_hdl.$tabla_glicemia;

$title_recomendaciones = "<h1>5	RECOMENDACIONES</h1>";
$title_rec_generales = "<h2>5.1	RECOMENDACIONES GENERALES</h2>";
$rec_generales = "<p>El área o las personas asignadas a la gestión de salud y seguridad en el trabajo deben promover y facilitar la generación de entornos de trabajo saludables, mediante estrategias dirigidas a las condiciones específicas de la empresa, según su distribución por sexo, grupos etarios, escolaridad, área de residencia y demás indicadores sociodemográficos. La promoción del autocuidado de la salud es costo-efectiva. </p>
<p>La población trabajadora debe tener una creciente conciencia sobre la necesidad de proteger su salud , modificar los hábitos de vida no saludables como el consumo de alcohol y el sedentarismo y participar activamente en el control de riesgos ocupacionales, con mecanismos como el auto reporte de condiciones inseguras en áreas de trabajo, el uso permanente de elementos de protección personal durante la exposición, las prácticas seguras y la formalización de procedimientos seguros en el trabajo diario. </p>";
$title_rec_especificas = "<h2>5.2	RECOMENDACIONES ESPECÍFICAS</h2>";
$rec_especificas = "<p>De acuerdo con los resultados del presente análisis se sugiere proponerlas siguientes actividades:</p>";
 
$title_promocion = "<h3>5.2.1	Promoción y Prevención en Salud</h3>";
$promocion = "<p>Realizar campañas de capacitación en cuidado visual en conjunto con el departamento de Bienestar Social dirigidas a concientizar a los Trabajadores en la Higiene visual y la importancia del control y evaluación anual en la EPS tratante. 
Implementar campañas de sensibilización por medios escritos o impresos que indiquen la Importancia de la actividad física regular dentro de la población. </p>
<p>Implementar un programa de acondicionamiento físico dentro de la Empresa que fomente la práctica regular de ejercicio.</p> 
<p>Realizar periódicamente campañas de control de peso y toma de Tensión arterial como mecanismo primario de tamizaje y control del riesgo cardiovascular. </p>
<p>Capacitar a los trabajadores en la prevención de los factores de riesgo cardiovascular, promover pautas de autocuidado y estilos de vida saludables, control del estrés. </p>
<p>Realización de campañas de capacitación en Higiene Postural dirigidas a concientizar a los Trabajadores en la adopción de posturas adecuadas durante la jornada laboral. </p>
<p>Propender por el uso de calzado antideslizante y realizar programa de prevención de caídas.</p> 
<p>Prevención de coronavirus- COVID 19, uso de tapabocas, lavado de manos, distanciamiento social,  seguir protocolos de bioseguridad de la empresa</p>";

$title_divulgacion = "<h3>5.2.2	Divulgación de la Actividad y Resultados </h3>";
$divulgacion= "<p>Es importante que los trabajadores conozcan los resultados de la actividad de tal manera que se refleje en las políticas para Salud y Seguridad en el Trabajo. Para lograr un impacto en la población es importante retroalimentar dicha información individualmente garantizando así el cumplimiento de las recomendaciones realizadas. </p>";

$title_medidas = "<h3>5.2.3	Medidas de Control </h3>";
$medidas= "<p>Para los trabajadores que resultaron con anormalidad en los exámenes deben cumplir con los tratamientos y recomendaciones. Las actividades de control no solamente deben incluir al trabajador si no a todos los factores de riesgo a que se encuentra expuesto durante sus jornadas de trabajo.</p>";
	

$title_seguimiento = "<h3>5.2.4	Seguimiento </h3>";
$seguimiento = "<p>Para todos los trabajadores a los que se les implementó una medida de control se debe controlar en un tiempo prudencial no mayor a seis meses. Es importante realizar un seguimiento, no solo médico sino del puesto de trabajo y de los factores de riesgo a los que se encuentra expuesto. </p>";


$title_vigilancia = "<h3>5.2.5	Sistemas de Vigilancia Epidemiológico y Recomendaciones de Cada Caso</h3>";

 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE convenio = $id_convenio AND fecha >= '$fecha_inicial' AND fecha <= '$fecha_final' AND estado = 1 AND lab_tipo_consulta != '' $condicion AND $remision  AND lab_tipo_consulta IN($proposito) AND cita IN(SELECT id FROM gs_agenda WHERE id_paciente IN(SELECT id_cliente FROM clientes WHERE $condicion_sede))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consultas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_consultas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consultas = false;
          $this->ds_consultas_erro = $this->Db->ErrorMsg();
      } 
;


if(!empty($this->ds_consultas ))
{
	
	foreach($this->ds_consultas  as $fila => $registro) 
	{
		$in_consulta = $registro[0];
		$in_control = $registro[1];
		$arr_reco = $this->RECOMENDACIONES($in_consulta,$in_control);
			for($t=0;$t<5;$t++)
				{
				$reco[$fila][$t] = $arr_reco[$t];
	 			}
	}
}
if(empty($reco))
	$tabla_reco = "";
else
{
	$titulo = "";
	$encabezado = array("NOMBRE","HABITOS Y ESTILOS DE VIDA SALUDABLES","RECOMENDACIONES MÉDICAS","RECOMENDACIONES OCUPACIONALES","RECOMENDACIONES ADICIONALES");
	$ancho = array(20,20,20,20,20);
	$tabla_reco = $this->TABLA($titulo,$encabezado,$reco,$ancho);
}

echo $title_introduccion.$introduccion.$title_objetivos.$objetivos.$title_metodos.$metodos.$title_resultados.$resultados.$title_socio.$title_poblacion.$poblacion.$table_tipocons;


$glo_contenido = $title_distribucion.$distribucion.$title_etario.$etario.$table_etario.$title_escolar.$table_escolar.$title_caracteristicas.$title_cargos.$cargos.$table_cargos.$title_peligros.$peligros.$tablas_riesgos.$tabla_ante_osteo.$title_habitos.$title_tabaquismo.$tabaquismo.$title_actividad.$actividad.$title_licor.$licor.$title_imc.$imc.$tabla_imc.$title_patologia.$patologia.$title_diagnosticos.$diagnosticos.$tabla_diagnosticos.$texto_paraclinicos.$title_recomendaciones.$title_rec_generales.$rec_generales.$title_rec_especificas.$rec_especificas.$title_promocion.$promocion.$title_divulgacion.$divulgacion.$title_medidas.$medidas.$title_seguimiento.$seguimiento.$title_vigilancia.$tabla_reco;

echo $glo_contenido;
if (isset($this->sc_temp_var_cliente)) {$_SESSION['var_cliente'] = $this->sc_temp_var_cliente;}
if (isset($this->sc_temp_var_empresa)) {$_SESSION['var_empresa'] = $this->sc_temp_var_empresa;}
if (isset($this->sc_temp_fecha_inicial)) {$_SESSION['fecha_inicial'] = $this->sc_temp_fecha_inicial;}
if (isset($this->sc_temp_fecha_final)) {$_SESSION['fecha_final'] = $this->sc_temp_fecha_final;}
if (isset($this->sc_temp_sede)) {$_SESSION['sede'] = $this->sc_temp_sede;}
if (isset($this->sc_temp_remi)) {$_SESSION['remi'] = $this->sc_temp_remi;}
if (isset($this->sc_temp_tipo)) {$_SESSION['tipo'] = $this->sc_temp_tipo;}
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off'; 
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
function ARR_RIESGOS($ds_riesgo, $col, $group, $num_pac)
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT MIN(id_lista_riesgos) FROM gs_list_riesgos WHERE grupo = $group"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_min = array();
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
                        $ds_min[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_min = false;
          $ds_min_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT MAX(id_lista_riesgos) FROM gs_list_riesgos WHERE grupo = $group"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_max = array();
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
                        $ds_max[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_max = false;
          $ds_max_erro = $this->Db->ErrorMsg();
      } 
;
$min = $ds_min[0][0];
$max = $ds_max[0][0];
$s=0;
$arr_riesgos = array();
for($r=$min;$r<=$max;$r++)
	{
	if($this->CONTAR($ds_riesgo,$r,$col) != 0)
	{
	 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = $r"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nombre = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nombre[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nombre = false;
          $ds_nombre_erro = $this->Db->ErrorMsg();
      } 
;
	$arr_riesgos[$s][0] = $ds_nombre[0][0]; 
	$arr_riesgos[$s][1] = $this->CONTAR($ds_riesgo,$r,$col);
	$arr_riesgos[$s][2] = (round(($this->CONTAR($ds_riesgo,$r,$col) / $num_pac), 2)*100)."%";
	$s=$s+1;
	}
	}

return $arr_riesgos;
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
}
function CONTAR($ds, $valor, $columna)
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  
$t = 0;
$union = "";
$u = count($ds);

for($v=0;$v<$u;$v++)
	{
	if(!empty($ds[$v][$columna]))
		{
		if($union != "")
			$union = $union.";".$ds[$v][$columna];
		else
			$union = $ds[$v][$columna];
		}
	}

$array_union = explode(";",$union);

 $count = 0; 
    
    foreach ($array_union as $key => $value) 
    { 
        if ($value == $valor) 
        { 
            $count++; 
        } 
    } 

return $count;

$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
}
function CSS_ESTILO()
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  
?>
<html>
<head>
<style>
h1 {
  font-family: calibri;
  font-size: 12px;
}
h2 {
  font-family: calibri;
  font-size: 12px;
}
h3 {
  font-family: calibri;
  font-size: 12px;
}
p {
  font-family: calibri;
  font-size: 12px;
  text-align: justify;
  text-justify: inter-word;
}
ul {
  font-family: calibri;
  font-size: 12px;
}
table, th, td {
  border: 1px solid;
  font-family: calibri;
  font-size: 12px;
}
</style>
</head>
<html>
<?php

return;

$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
}
function EDAD($fecha_naci, $fecha_consulta)
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  
if(!empty($fecha_naci))
{
	$arr_edad = $this->nm_data->Dif_Datas_2($fecha_consulta, "yyyy-mm-dd", $fecha_naci, "yyyy-mm-dd", 1);
	$dias_edad = $arr_edad[0];
	$meses_edad = $arr_edad[1];
	$anos_edad = $arr_edad[2];
}
else
	{
	$anos_edad = 0;
	}

return $anos_edad;


$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
}
function GRAFICA()
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  


sc_include_library("prj","jpgraph","jpgraph.php","include_once","require");
sc_include_library("prj","jpgraph","jpgraph_pie.php","include_once","require");

$this->Ini->path_prod;
if($this->Ini->path_prod == "/scriptcase/prod"){
	$path = "../../../file/img/";
}else{
	$path = "../_lib/file/img/";
}

$data = array(20,20,20,20,20);
 
$graph = new PieGraph(800,500);
$graph->SetShadow();
 
$graph->title->Set("Multiple - Pie plot");
$graph->title->SetFont(FF_VERDANA,FS_BOLD);
 
$size=0.3;
$p1 = new PiePlot($data);
$p1->SetLegends(array("Jan","Feb","Mar","Apr","May"));
$p1->SetSize($size);
$p1->value->SetFont(FF_VERDANA);
$p1->title->Set("2001");
 
$p2 = new PiePlot($data);
$p2->SetSize($size);
$p2->SetCenter(0.65,0.32);
$p2->value->SetFont(FF_FONT0);
$p2->title->Set("2002");
 
$p3 = new PiePlot($data);
$p3->SetSize($size);
$p3->SetCenter(0.25,0.75);
$p3->value->SetFont(FF_FONT0);
$p3->title->Set("2003");
 
$p4 = new PiePlot($data);
$p4->SetSize($size);
$p4->SetCenter(0.65,0.75);
$p4->value->SetFont(FF_FONT0);
$p4->title->Set("2004");
 
$graph->Add($p1);

 
$sArchivo = $path.'grafico.jpg';

$graph->Stroke();

echo $graph;


$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
}
function RECOMENDACIONES($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';

 
      $nm_select = "SELECT cita FROM gs_consulta WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cita = array();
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
                        $ds_cita[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cita = false;
          $ds_cita_erro = $this->Db->ErrorMsg();
      } 
;
$ci = $ds_cita[0][0];

 
      $nm_select = "SELECT (SELECT razon_social FROM clientes WHERE id_cliente = id_paciente) FROM gs_agenda WHERE id = $ci"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pac = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pac = false;
          $ds_pac_erro = $this->Db->ErrorMsg();
      } 
;
$paciente = $ds_pac[0][0];

$re=1;$rmx=1;$ro=1;
$rf=1;$rh=1;$rm=1;$rp=1;$ra=1;$rd=1;$rf=1;$rdi=1;
 
      $nm_select = "SELECT  dejar_fumar, obs_dejarfumar, habitos_saludables, obs_habitos, fortaleci_muscular, obs_fortaleci, control_peso, obs_controlpeso, acti_fisica, obs_acti, hacer_deporte, obs_deporte, dejar_alcohol, obs_alcohol,dieta, obs_dieta FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rec_habitos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rec_habitos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rec_habitos = false;
          $ds_rec_habitos_erro = $this->Db->ErrorMsg();
      } 
;
if($ds_rec_habitos[0][0] == 1)
	{
	$rec_fumar = '<ul>'.'  Dejar de fumar. '.$ds_rec_habitos[0][1].'</ul>';
	$rf=0;
	}
else{
	$rec_fumar = "";
	}
if($ds_rec_habitos[0][2] == 1)
	{
	$rec_habitos = '<ul>'.'  Habitos saludables. '.$ds_rec_habitos[0][3].'</ul>';
	$rh=0;
	}
else{
	$rec_habitos = "";
	}
if($ds_rec_habitos[0][4] == 1)
	{
	$rec_muscular = '<ul>'.'  Fortelecimiento muscular. '.$ds_rec_habitos[0][5].'</ul>';
	$rm=0;
	}
else{
	$rec_muscular = "";
	}
if($ds_rec_habitos[0][6] == 1)
	{
	$rec_peso = '<ul>'.'  Control de peso. '.$ds_rec_habitos[0][7].'</ul>';
	$rp=0;
	}
else{
	$rec_peso = "";
	}
if($ds_rec_habitos[0][8] == 1)
	{
	$rec_actividad = '<ul>'.'  Actividad física aeróbica. '.$ds_rec_habitos[0][9].'</ul>';
	$ra=0;
	}
else{
	$rec_actividad = "";
	}
if($ds_rec_habitos[0][10] == 1)
	{
	$rec_deporte = '<ul>'.'  Hacer deporte. '.$ds_rec_habitos[0][11].'</ul>';
	$rd=0;
	}
else
	$rec_deporte = "";
if($ds_rec_habitos[0][12] == 1)
	{
	$rec_alcohol = '<ul>'.'  Dejar o reducir bebidas alcoholicas. '.$ds_rec_habitos[0][13].'</ul>';
	$ral=0;
	}
else{
	$rec_alcohol = "";
	}
if($ds_rec_habitos[0][14] == 1)
	{
	$rec_dieta = '<ul>'.'  Dieta balanceada. '.$ds_rec_habitos[0][15].'</ul>';
	$rdi=0;
	}
else
	{
	$rec_dieta = "";
	}
$imprime_subt = $rf*$rh*$rm*$rp*$ra*$rd*$rf*$rdi;

if($imprime_subt == 0)
	{
	$re=0;
	$rec_estilo = $rec_fumar.$rec_habitos.$rec_muscular.$rec_peso.$rec_actividad.$rec_deporte.$rec_acohol.$rec_dieta;
	$te = 0;
	}
else
	{
	$rec_estilo = "";
	}

$rm1=1;$rm2=1;$rm3=1;$rm4=1;$rm5=1;$rm6=1;$rm7=1;$rm8=1;$rm9=1;$rm10=1;
 
      $nm_select = "SELECT manejo_medico, obs_manejo, seguimiento_arp, obs_seguimiento, remision_eps, obs_remision, medias_antivarices, obs_medias, gafas_formuladas, obs_gafas, correccion_visual, obs_visual, visual_control, obs_visualcontrol, audio_control, obs_audiocontrol, espriometria_control, obs_espirometria, especialista, obs_especialista FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rec_medicas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rec_medicas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rec_medicas = false;
          $ds_rec_medicas_erro = $this->Db->ErrorMsg();
      } 
;
if($ds_rec_medicas[0][0] == 1)
	{
	$rec_manejo = '<ul>'.'  Continuar manejo médico. '.$ds_rec_medicas[0][1].'</ul>';
	$rm1=0;
	}
else
	$rec_manejo = "";
if($ds_rec_medicas[0][2] == 1)
	{
	$rec_arp = '<ul>'.'  Seguimiento caso por ARL. '.$ds_rec_medicas[0][3].'</ul>';
	$rm2=0;
	}
else
	$rec_arp = "";
if($ds_rec_medicas[0][4] == 1)
	{
	$rec_eps = '<ul>'.'  Remisión a EPS. '.$ds_rec_medicas[0][5].'</ul>';
	$rm3=0;
	}
else
	$rec_eps = "";
if($ds_rec_medicas[0][6] == 1)
	{
	$rec_medias = '<ul>'.'  Usar medias antivárices. '.$ds_rec_medicas[0][7].'</ul>';
	$rm4=0;
	}
else
	$rec_medias = "";
if($ds_rec_medicas[0][8] == 1)
	{
	$rec_gafas = '<ul>'.'  Gafas de seguridad formuladas. '.$ds_rec_medicas[0][9].'</ul>';
	$rm5=0;
	}
else
	$rec_gafas = "";
if($ds_rec_medicas[0][10] == 1)
	{
	$rec_visual = '<ul>'.'  Usar corrección visual. '.$ds_rec_medicas[0][11].'</ul>';
	$rm6=0;
	}
else
	$rec_visual = "";
if($ds_rec_medicas[0][12] == 1)
	{
	$rec_vcontrol = '<ul>'.'  Examen visual de control en un año. '.$ds_rec_medicas[0][13].'</ul>';
	$rm7=0;
	}
else
	$rec_vcontrol = "";
if($ds_rec_medicas[0][14] == 1)
	{
	$rec_audio = '<ul>'.'  Audiometría de control en un año. '.$ds_rec_medicas[0][15].'</ul>';
	$rm8=0;
	}
else
	{
	$rec_audio = "";
	}
if($ds_rec_medicas[0][16] == 1)
	{
	$rec_espiro = '<ul>'.'  Espriometría de control en un año. '.$ds_rec_medicas[0][17].'</ul>';
	$rm9=0;
	}
else
	{
	$rec_espiro = "";
	}
if($ds_rec_medicas[0][18] == 1)
	{
	$rec_especialista = '<ul>'.'  Remisión a Especialista. '.$ds_rec_medicas[0][19].'</ul>';
	$rm10=0;
	}
else
	{
	$rec_especialista = "";
	}
$imprime_rm = $rm1*$rm2*$rm3*$rm4*$rm5*$rm6*$rm7*$rm8*$rm9*$rm10;
if($imprime_rm == 0)
	{
	$rmx=0;
$rec_medicas=$rec_manejo.$rec_arp.$rec_eps.$rec_medias.$rec_gafas.$rec_visual.$rec_vcontrol.$rec_audio.$rec_espiro.$rec_especialista;
	$tm = 0;
	}
else
	{
	$rec_medicas = "";
	}

$ro1=1;$ro2=1;$ro3=1;$ro4=1;$ro5=1;$ro6=1;$ro7=1;$ro8=1;$ro9=1;$ro10=1;$ro11=1;$ro12=1;
 
      $nm_select = "SELECT  uso_epp, obs_epp, sve_visual, obs_svevisual, sve_cardio, obs_cardio, pausa_activa, obs_pausa, sve_osteo, obs_sveosteo, doble_auditiva, obs_dobleauditiva, peso_mayor, obs_pesomayor, capacitacion, obs_capacitacion, revision_puesto, obs_puesto, reubicacion, obs_reubicacion, sve_auditivo, obs_sveauditivo, otros, obs_otros FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rec_ocupacionales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[22] = str_replace(',', '.', $SCrx->fields[22]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[22] = (strpos(strtolower($SCrx->fields[22]), "e")) ? (float)$SCrx->fields[22] : $SCrx->fields[22];
                 $SCrx->fields[22] = (string)$SCrx->fields[22];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rec_ocupacionales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rec_ocupacionales = false;
          $ds_rec_ocupacionales_erro = $this->Db->ErrorMsg();
      } 
;
if($ds_rec_ocupacionales[0][0] == 1)
	{
	$rec_epp = '<ul>'.'  Uso de EPP. '.$ds_rec_ocupacionales[0][1].'</ul>';
	$ro1=0;
	}
else
	$rec_epp = "";
if($ds_rec_ocupacionales[0][2] == 1)
	{
	$rec_svevisual = '<ul>'.'  SVE visual. '.$ds_rec_ocupacionales[0][3].'</ul>';
	$ro2=0;
	}
else
	$rec_svevisual = "";
if($ds_rec_ocupacionales[0][4] == 1)
	{
	$rec_svecardio = '<ul>'.'  SVE Cardiovascular. '.$ds_rec_ocupacionales[0][5].'</ul>';
	$ro3=0;
	}
else
	$rec_svecardio = "";
if($ds_rec_ocupacionales[0][6] == 1)
	{
	$rec_pausa = '<ul>'.'  Pausas activas e higiene postural. '.$ds_rec_ocupacionales[0][7].'</ul>';
	$ro4=0;
	}
else
	$rec_pausa = "";
if($ds_rec_ocupacionales[0][8] == 1)
	{
	$rec_sveosteo = '<ul>'.'  SVE Osteomuscular. '.$ds_rec_ocupacionales[0][9].'</ul>';
	$ro5=0;
	}
else
	$rec_sveosteo = "";
if($ds_rec_ocupacionales[0][10] == 1)
	{
	$rec_dobleaudio = '<ul>'.'  Doble protección auditiva. '.$ds_rec_ocupacionales[0][11].'</ul>';
	$ro6=0;
	}
else
	$rec_dobleaudio = "";
if($ds_rec_ocupacionales[0][12] == 1)
	{
	$rec_pesomayor = '<ul>'.'  No levantar peso mayor de. '.$ds_rec_ocupacionales[0][13].'</ul>';
	$ro7=0;
	}
else
	$rec_pesomayor = "";
if($ds_rec_ocupacionales[0][14] == 1)
	{
	$rec_capacitacion = '<ul>'.'  Capacitación. '.$ds_rec_ocupacionales[0][15].'</ul>';
	$ro8=0;
	}
else
	{
	$rec_capacitacion = "";
	}
if($ds_rec_ocupacionales[0][16] == 1)
	{
	$rec_puesto = '<ul>'.'  Revisión puesto de trabajo. '.$ds_rec_ocupacionales[0][17].'</ul>';
	$ro9=0;
	}
else
	{
	$rec_puesto = "";
	}
if($ds_rec_ocupacionales[0][18] == 1)
	{
	$rec_reubicacion = '<ul>'.'  Reubicación. '.$ds_rec_ocupacionales[0][19].'</ul>';
	$ro10=0;
	}
else
	{
	$rec_reubicacion = "";
	}
if($ds_rec_ocupacionales[0][20] == 1)
	{
	$rec_sveaudio = '<ul>'.'  SVE Auditivo. '.$ds_rec_ocupacionales[0][21].'</ul>';
	$ro11=0;
	}
else
	{
	$rec_sveaudio = "";
	}
if($ds_rec_ocupacionales[0][22] == 1)
	{
	$rec_otros = '<ul>'.'  Otras. '.$ds_rec_ocupacionales[0][23].'</ul>';
	$ro12=0;
	}
else
	{
	$rec_otros = "";
	}
$imprime_ro = $ro1*$ro2*$ro3*$ro4*$ro5*$ro6*$ro7*$ro8*$ro9*$ro10*$ro11*$ro12;
if($imprime_ro == 0)
	{
	$ro=0;
$rec_ocupacionales=$rec_subt_ro.$rec_epp.$rec_svevisual.$rec_svecardio.$rec_pausa.$rec_sveosteo.$rec_dobleaudio.$rec_pesomayor.$rec_capacitacion.$rec_puesto.$rec_reubicacion.$rec_sveaudio.$rec_otros;
	$to = 0;
	}
else
	{
	$rec_ocupacionales = "";
	}
 
      $nm_select = "SELECT recomendaciones FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_observaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_observaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_observaciones = false;
          $ds_observaciones_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_observaciones[0][0]))
	{
	$rec_observaciones  = $titu_observa.'<ul>'.$ds_observaciones[0][0].'</ul>';
	}
else
	{
	$rec_observaciones = "";
	}
$recomendaciones[0] = $paciente;
$recomendaciones[1] = $rec_estilo;
$recomendaciones[2] = $rec_medicas;
$recomendaciones[3] = $rec_ocupacionales;
$recomendaciones[4] = $rec_observaciones;

return $recomendaciones;
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
}
function TABLA($titulo, $header, $datos, $ancho)
{
$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'on';
  
$cols = count($header);
$table_title = '<h2 class = "titulo2">'.$titulo.'</h2>';
$row = "";
$t = 0;

foreach($header as $encabezado)
	{
		$row = $row.'<td class = "tablas_encabezado" width = "'.$ancho[$t].'%">'.$encabezado.'</td>';
	$t=$t+1;
	}

$table_header = '<tr>'.$row.'</tr>';

$table_data ="";
foreach($datos as $fila => $registro) 
	{
	$renglon = "";
	for($t=0;$t<$cols;$t++)
		{
		$renglon = $renglon.'<td class = "tablas_datos" width = "'.$ancho[$t].'%">'.strip_tags($registro[$t], '<br>').'</td>';
		}
	 $table_data =$table_data.'<tr>'.$renglon.'</tr>';
	}
$tabla =  $table_title.'<table class = "tablas_tabla">'.$table_header.$table_data.'</table>';
return $tabla;



$_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['gs_blank_informe_cs']['contr_erro'] = 'off';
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
            nm_limpa_str_gs_blank_informe_cs($nmgp_val);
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
            nm_limpa_str_gs_blank_informe_cs($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['gs_blank_informe_cs']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "gs_blank_informe_cs") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['gs_blank_informe_cs']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["var_cliente"])) 
   {
       $_SESSION["var_cliente"] = $_POST["var_cliente"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["var_cliente"]);
   }
   if (isset($_GET["var_cliente"])) 
   {
       $_SESSION["var_cliente"] = $_GET["var_cliente"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["var_cliente"]);
   }
   if (!isset($_SESSION["var_cliente"])) 
   {
       $_SESSION["var_cliente"] = "";
   }
   if (isset($_POST["fecha_inicial"])) 
   {
       $_SESSION["fecha_inicial"] = $_POST["fecha_inicial"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["fecha_inicial"]);
   }
   if (isset($_GET["fecha_inicial"])) 
   {
       $_SESSION["fecha_inicial"] = $_GET["fecha_inicial"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["fecha_inicial"]);
   }
   if (!isset($_SESSION["fecha_inicial"])) 
   {
       $_SESSION["fecha_inicial"] = "";
   }
   if (isset($_POST["fecha_final"])) 
   {
       $_SESSION["fecha_final"] = $_POST["fecha_final"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["fecha_final"]);
   }
   if (isset($_GET["fecha_final"])) 
   {
       $_SESSION["fecha_final"] = $_GET["fecha_final"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["fecha_final"]);
   }
   if (!isset($_SESSION["fecha_final"])) 
   {
       $_SESSION["fecha_final"] = "";
   }
   if (isset($_POST["var_empresa"])) 
   {
       $_SESSION["var_empresa"] = $_POST["var_empresa"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["var_empresa"]);
   }
   if (isset($_GET["var_empresa"])) 
   {
       $_SESSION["var_empresa"] = $_GET["var_empresa"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["var_empresa"]);
   }
   if (!isset($_SESSION["var_empresa"])) 
   {
       $_SESSION["var_empresa"] = "";
   }
   if (isset($_POST["sede"])) 
   {
       $_SESSION["sede"] = $_POST["sede"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["sede"]);
   }
   if (isset($_GET["sede"])) 
   {
       $_SESSION["sede"] = $_GET["sede"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["sede"]);
   }
   if (!isset($_SESSION["sede"])) 
   {
       $_SESSION["sede"] = "";
   }
   if (isset($_POST["remi"])) 
   {
       $_SESSION["remi"] = $_POST["remi"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["remi"]);
   }
   if (isset($_GET["remi"])) 
   {
       $_SESSION["remi"] = $_GET["remi"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["remi"]);
   }
   if (!isset($_SESSION["remi"])) 
   {
       $_SESSION["remi"] = "";
   }
   if (isset($_POST["tipo"])) 
   {
       $_SESSION["tipo"] = $_POST["tipo"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["tipo"]);
   }
   if (isset($_GET["tipo"])) 
   {
       $_SESSION["tipo"] = $_GET["tipo"];
       nm_limpa_str_gs_blank_informe_cs($_SESSION["tipo"]);
   }
   if (!isset($_SESSION["tipo"])) 
   {
       $_SESSION["tipo"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "gs_blank_informe_cs";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'gs_blank_informe_cs' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('gs_blank_informe_cs' == $sReferer || 'gs_blank_informe_cs_' == substr($sReferer, 0, 20))
       {
           $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'gs_blank_informe_cs')
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['gs_blank_informe_cs']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/gs_blank_informe_cs_erro.php");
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
                nm_limpa_str_gs_blank_informe_cs($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($var_cliente)) 
       {
           $_SESSION['var_cliente'] = $var_cliente;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["var_cliente"]);
       }
       if (isset($fecha_inicial)) 
       {
           $_SESSION['fecha_inicial'] = $fecha_inicial;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["fecha_inicial"]);
       }
       if (isset($fecha_final)) 
       {
           $_SESSION['fecha_final'] = $fecha_final;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["fecha_final"]);
       }
       if (isset($var_empresa)) 
       {
           $_SESSION['var_empresa'] = $var_empresa;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["var_empresa"]);
       }
       if (isset($sede)) 
       {
           $_SESSION['sede'] = $sede;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["sede"]);
       }
       if (isset($remi)) 
       {
           $_SESSION['remi'] = $remi;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["remi"]);
       }
       if (isset($tipo)) 
       {
           $_SESSION['tipo'] = $tipo;
           nm_limpa_str_gs_blank_informe_cs($_SESSION["tipo"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_gs_blank_informe_cs = new gs_blank_informe_cs_apl();
   $contr_gs_blank_informe_cs->controle();
//
   function nm_limpa_str_gs_blank_informe_cs(&$str)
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

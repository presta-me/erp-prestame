<?php
   include_once('grid_resoluciones_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class grid_resoluciones_ini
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
   var $str_schema_filter;
   var $Str_btn_filter;
   var $path_cep;
   var $path_secure;
   var $path_js;
   var $path_help;
   var $path_adodb;
   var $path_grafico;
   var $path_atual;
   var $Gd_missing;
   var $sc_site_ssl;
   var $link_form_resoluciones;
   var $nm_cont_lin;
   var $nm_limite_lin;
   var $nm_limite_lin_prt;
   var $nm_limite_lin_res;
   var $nm_limite_lin_res_prt;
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
   var $nm_col_dinamica   = array();
   var $nm_order_dinamico = array();
   var $nm_hidden_blocos  = array();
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
      $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "grid_resoluciones"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "admin"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20170925"; 
      $this->nm_hr_criacao   = "140447"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20240531"; 
      $this->nm_hr_ult_alt   = "111443"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['grid_resoluciones']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['grid_resoluciones']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['grid_resoluciones']['save_session']['data'] = '';
      } 
      $this->str_schema_all    = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
      $this->str_schema_filter = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/grid_resoluciones';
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
      $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['grid_resoluciones']['actual_lang']) || $_SESSION['scriptcase']['grid_resoluciones']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['grid_resoluciones']['actual_lang'] = $this->str_lang;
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
          include_once("grid_resoluciones_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      $Tmp_apl_lig = "form_resoluciones";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_resoluciones_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_resoluciones_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_resoluciones_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_resoluciones_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_resoluciones"] = 'S';
          }
      }
      $this->sc_lig_target["A_@scinf_"] = '';
      $this->sc_lig_target["A_@scinf__@scinf_form_resoluciones"] = '';
      if ($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["grid_resoluciones"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["grid_resoluciones"] as $sTmpTargetLink => $sTmpTargetWidget)
              {
                  if (isset($this->sc_lig_target[$sTmpTargetLink]))
                  {
                      $this->sc_lig_target[$sTmpTargetLink] = $sTmpTargetWidget;
                  }
              }
          }
      }
      $this->link_form_resoluciones =  $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_resoluciones') . "/" ; 
      if ($Tp_init == "Path_sub")
      {
          return;
      }
      $str_path = substr($this->path_prod, 0, strrpos($this->path_prod, '/') + 1);
      if (!is_file($this->root . $str_path . 'devel/class/xmlparser/nmXmlparserIniSys.class.php'))
      {
          unset($_SESSION['scriptcase']['nm_sc_retorno']);
          unset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'])) 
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
      $this->Control_Css    = "coo";
      $this->path_atual     = getcwd();
      $opsys = strtolower(php_uname());

      $this->nm_cont_lin           = 0;
      $this->nm_limite_lin         = 0;
      $this->nm_limite_lin_prt     = 0;
      $this->nm_limite_lin_res     = 0;
      $this->nm_limite_lin_res_prt = 0;
// 
      include_once($this->path_aplicacao . "grid_resoluciones_erro.class.php"); 
      $this->Erro = new grid_resoluciones_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('grid_resoluciones'); 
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
      $this->Tree_img_type   = "kie";
      $str_button = (isset($_SESSION['scriptcase']['str_button_all'])) ? $_SESSION['scriptcase']['str_button_all'] : "scriptcase9_SweetBlue";
      $_SESSION['scriptcase']['str_button_all'] = $str_button;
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
      $this->arr_buttons_usr = array();

      $this->arr_buttons_usr['sync_dian']['hint']             = "";
      $this->arr_buttons_usr['sync_dian']['type']             = "button";
      $this->arr_buttons_usr['sync_dian']['value']            = "Sincronizar Dian";
      $this->arr_buttons_usr['sync_dian']['display']          = "text_fontawesomeicon";
      $this->arr_buttons_usr['sync_dian']['display_position'] = "text_right";
      $this->arr_buttons_usr['sync_dian']['style']            = "default";
      $this->arr_buttons_usr['sync_dian']['image']            = "";
      $this->arr_buttons_usr['sync_dian']['has_fa']            = "true";
      $this->arr_buttons_usr['sync_dian']['fontawesomeicon']            = "";
      $this->str_google_fonts= isset($str_google_fonts)?$str_google_fonts:'';
      $this->regionalDefault();
      $this->Str_btn_grid    = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
      $this->Str_btn_css     = trim($str_button) . "/" . trim($str_button) . ".css";
      include($this->path_btn . $this->Str_btn_grid);
      $_SESSION['scriptcase']['erro']['str_schema_dir'] = $this->str_schema_all . "_error" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
      $this->sc_tem_trans_banco = false;
      if (isset($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXsDQFaHIBOVWBOHgvOV9BUDWF/DoBiHQXGH9BOHIveHuB/HgBOZSJ3HEFqHIrqHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoF7HQBiZkBiDSNOHQraHgBOHENiH5FGDoJeHQFYDuBOZ1BYHuraDMrYZSNiH5XCVoBiDcNmVIraZ1rYHQraDMvCVkJqH5F/HMFaHQFYDQBOZ1BYHuXGHgvOVcFeDuX7HIJsDcFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNmDuBqDSN7HuBqDMBYVcXKH5B3VEX7DcFYZ1FUZ1vOZMBOHgBeZSJ3DWX7HIJeHQNwZ9JeZ1zGVWBqDMrYVIB/DWFYHIBiHQBqZ1FUZ1rYHQBiDMvCHENiDWF/HMJsDcBiZ9JeD1BeD5rqHuvmVcBOH5B7VoBqHQXOZ1BiDSNOHuBODMvCHArsDWFqHIJeDcXGZ9JeZ1BYHQBODMvmV9FeDuX7HMFUHQXGZkFUZ1rYHQBqHgrKVkJqH5F/HIFGHQNmZ9JeZ1BYHQrqDMBOVcXKDWFYHIBiHQNmVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNwDuBqDSN7HQJwDMNOVcB/HEFYVoBiHQXGZ1FUZ1rYHuFGHgBODkB/H5FYDoJsHQXsZ9rqZ1BYHuBqDMrYZSNiDuX7HMXGDcFYVIJwZ1rYD5JwHgBeHArsH5F/HIX7HQFYDQBOD1BeD5rqHuvmVcBOH5B7VoBqHQXOZkBiDSvmZMBOHgNOVkJqHEB3ZuBOHQBiZ9JeZ1BYHQrqDMzGVIBsHEX7HMBOHQXOVIraZ1vOD5XGHgNKDkB/DuFaHIFGHQXODuBOZ1BYHQBOHgvOVcBUH5B7VENUHQNwZkFUD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuzGVcFKDWFaVENUD9JmZ1X7Z1BeHQX7HgBYDkFeV5FaHMJsD9NwH9X7Z1rwD5XGHuzGVIBODWFaDoXGDcBwZ1FGHANOV5JeDEBOHEFiDWFqDoXGHQXGZSBiZ1N7D5JwHuBYVcFeV5FYVoB/D9JmH9B/D1zGD5FaDEvsDkXKHEB7DoB/D9NmZSFGHIrwVWXGHuzGVIBOV5X7VoraD9BiZ1FUZ1BeD5JeDMBYZSJGDWr/VoXGD9NwDQJwD1veV5FGHgvsVcFCH5FqDoraHQFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuvmVcFKV5X7VoFGD9BiZ1X7Z1BeZMB/DMzGHEJGDWr/DoraD9NwDQJwHAveV5BqHuzGDkBODWFYVoX7D9BiZSB/HArYD5XGHgBeHEFiV5B3DoF7D9XsDuFaHAveV5X7HuBOVcBOH5XKVoF7D9BiZSBqD1rKHuJsHgBOZSJGDuJeVoBqHQNmH9FUD1BeD5BOHuNOVcXKHEX/VEFGHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoB/DcBwZSFGHANOD5BqHgrKVcXKV5X7VoX7DcJUZ1FaD1rwD5FaDEBOHEBUDWFqDoF7D9JKDQX7Z1rwD5NUHgrKVcFCH5B7DoJsD9XOZ1F7HIveD5BqHgBeHEFiV5B3DoF7D9XsDuFaHAveHuFaHuNOZSrCH5FqDoXGHQJmZ1BiHANOD5NUDMzGHEJGH5F/ZuJeD9NmDuFaHANOD5BOHuzGVcFCDur/DorqHQJmZ1F7Z1vmD5rqDEBOHArCDWF/VoB/D9NwDQB/Z1rwV5X7HuzGVIBOV5X7DoJsD9XGZSB/HArYHQJwDEBODkFeH5FYVoFGHQJKDQBqHAvmV5JeDMvOZSNiH5B3VorqHQNwVINUHAvsZMFaHgBeHEFiV5B3DoF7D9XsDuFaHAveVWJwDMNOVcrsDWJeHIraHQNwH9BOZ1BOD5XGDMzGZSJGH5FYHIJeHQNmZSFUHABYV5XGHgvsDkFCDurGVoFGHQJmZ1F7Z1vmD5rqDEBOHArCDWF/HIJwD9XsDQJsHABYD5FaHgvsVcBOV5F/DoNUD9XOZSB/Z1BOD5raHgBOHEFiDWFqVoX7DcBwZSX7HArYD5JsHuNODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBYHAFKV5B3DoBO";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['Gera_log_access'] = true;
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['initialize']      = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'])) 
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
          $this->nm_tabela = "factura_parametros"; 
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
              if (isset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao']) && $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil']) && $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['grid_resoluciones']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['grid_resoluciones']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['embutida_init']) 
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
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['embutida'])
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
       eval ('set'.$this->Control_Css.$this->Tree_img_type.'("'.$this->nm_script_type.'SESSID_",base64_encode("'.$this->nm_script_by.'?".substr(md5(mt_rand()),8,16)),time()+86400);');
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date1'];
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
       if (isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'grid_resoluciones', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'grid_resoluciones', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'grid_resoluciones', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['grid_resoluciones']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class grid_resoluciones_sub_css
{
   function __construct()
   {
      global $script_case_init;
      $str_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
      if ($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['SC_herda_css'] == "N")
      {
          $_SESSION['sc_session'][$script_case_init]['SC_sub_css']['grid_resoluciones']    = $str_schema_all . "_grid.css";
          $_SESSION['sc_session'][$script_case_init]['SC_sub_css_bw']['grid_resoluciones'] = $str_schema_all . "_grid_bw.css";
      }
   }
}
//
class grid_resoluciones_apl
{
   var $Ini;
   var $Erro;
   var $Db;
   var $Lookup;
   var $nm_location;
   var $NM_ajax_flag  = false;
   var $NM_ajax_opcao = '';
   var $grid;
   var $Res;
   var $Graf;
   var $pesq;
   var $pdf;
   var $xls;
   var $xml;
   var $json;
   var $csv;
   var $rtf;
//
//----- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini = $this->Ini;
      $this->$modulo->Db = $this->Db;
      $this->$modulo->Erro = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
      $this->$modulo->arr_buttons = $this->arr_buttons;
   }
//
//----- 
   function controle($linhas = 0)
   {
      global $nm_saida, $nm_url_saida, $script_case_init, $nmgp_parms_pdf, $nmgp_graf_pdf, $nm_apl_dependente, $nmgp_navegator_print, $nmgp_tipo_print, $nmgp_cor_print, $nmgp_cor_word, $Det_use_pass_pdf, $Det_pdf_zip, $NMSC_conf_apl, $NM_contr_var_session, $NM_run_iframe, $SC_module_export, $nmgp_password,
             $glo_senha_protect, $nmgp_opcao, $nm_call_php, $rec, $nmgp_quant_linhas, $nmgp_fast_search, $nmgp_cond_fast_search, $nmgp_arg_fast_search, $nmgp_ordem;

      $Parms_form_pdf = false;
      if (isset($_SESSION['sc_session']['scriptcase']['embutida_form_pdf']['grid_resoluciones']))
      { 
          $GLOBALS['nmgp_parms'] = $_SESSION['sc_session']['scriptcase']['embutida_form_pdf']['grid_resoluciones'];
          $Parms_form_pdf = true;
      } 
      if ($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'] || $Parms_form_pdf)
      { 
          if (!empty($GLOBALS['nmgp_parms'])) 
          { 
              $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
              $todo  = explode("?@?", $todox);
              foreach ($todo as $param)
              {
                   $cadapar = explode("?#?", $param);
                   if (1 < sizeof($cadapar))
                   {
                       if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                       {
                           $cadapar[0] = substr($cadapar[0], 11);
                           $cadapar[1] = $_SESSION[$cadapar[1]];
                       }
                       if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                       {
                           $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                       }
                       elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                       {
                           $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                       }
                       nm_limpa_str_grid_resoluciones($cadapar[1]);
                       nm_protect_num_grid_resoluciones($cadapar[0], $cadapar[1]);
                       if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                       $Tmp_par   = $cadapar[0];
                       $$Tmp_par = $cadapar[1];
                       if ($Tmp_par == "nmgp_opcao")
                       {
                           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = $cadapar[1];
                       }
                   }
              }
          } 
      } 
      if ($Parms_form_pdf)
      { 
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_pdf'] = true;
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form'] = true;
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_full'] = false;
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_pai'] = "";
      } 
      $_SESSION['scriptcase']['sc_ctl_ajax'] = 'part';
      if (!$this->Ini || isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_ibase'])) 
      { 
          $this->Ini = new grid_resoluciones_ini(); 
          $this->Ini->init();
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_ibase'] = true;
      }
      $this->Ini->Proc_print      = false;
      $this->Ini->Export_det_zip  = false;
      $this->Ini->Export_html_zip = false;
      $this->Ini->Export_img_zip  = false;
      $this->Ini->Img_export_zip  = array();
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['emb_lig_aba'] = array();
      $this->Change_Menu = false;
      if ($nmgp_opcao != "ajax_navigate" && $nmgp_opcao != "ajax_detalhe" && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_outra_jan'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_modal']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['grid_resoluciones']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['grid_resoluciones'];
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
          if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['grid_resoluciones']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['grid_resoluciones']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('grid_resoluciones') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['grid_resoluciones']['label'] = "Resoluciones de facturación";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "grid_resoluciones")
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
          $this->Change_Menu = false;
      }
      $this->Db = $this->Ini->Db; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['nm_tpbanco'] = $this->Ini->nm_tpbanco;
      $this->nm_data = new nm_data("es");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      { 
          include_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_erro.class.php"); 
      } 
      else 
      { 
          include_once($this->Ini->path_aplicacao . "grid_resoluciones_erro.class.php"); 
      } 
      $this->Erro      = new grid_resoluciones_erro();
      $this->Erro->Ini = $this->Ini;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      { 
          require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_lookup.class.php"); 
      } 
      else 
      { 
          require_once($this->Ini->path_aplicacao . "grid_resoluciones_lookup.class.php"); 
      } 
      $this->Lookup       = new grid_resoluciones_lookup();
      $this->Lookup->Db   = $this->Db;
      $this->Lookup->Ini  = $this->Ini;
      $this->Lookup->Erro = $this->Erro;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
          $this->Ini->sc_Include($this->Ini->path_libs . "/nm_trata_saida.php", "C", "nm_trata_saida") ; 
          $nm_saida = new nm_trata_saida();
          $ajax_opc_print = false;
          if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_export")
          {
              $this->Ini->sc_export_ajax = true;
              $this->Ini->Arr_result     = array();
              $nmgp_opcao                = $_POST['export_opc'];
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = $nmgp_opcao;
              if ($nmgp_opcao == "print" || $nmgp_opcao == "res_print" || $nmgp_opcao == "det_print")
              {
                  $ajax_opc_print   = true;
                  $nm_arquivo_print = "/sc_grid_resoluciones_" . session_id();
                  $nm_saida->seta_arquivo($this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_print . ".html");
                  $this->Ini->sc_export_ajax_img = true;
              }
              ob_start();
          }
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
          $_SESSION['scriptcase']['saida_var'] = false;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'] = false;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['scroll_navigate'] = false;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['scroll_navigate_reload'] = false;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['scroll_navigate_app'] = false;
          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['scroll_navigate_header_row']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['scroll_navigate_header_row'] = 1;
          }
          if (isset($_POST['nmgp_opcao']) && ($_POST['nmgp_opcao'] == "ajax_navigate" || $_POST['nmgp_opcao'] == "ajax_detalhe"))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'] = true;
              $_SESSION['scriptcase']['saida_var']  = true;
              $_SESSION['scriptcase']['saida_html'] = "";
              $this->Ini->Arr_result = array();
              $nmgp_opcao = $_POST['opc'];
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = $nmgp_opcao;
              if (isset($_POST['parm']) && $_POST['parm'] == "save_grid")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['save_grid'] = true;
              }
              if ($nmgp_opcao == "edit" && isset($_POST['parm']) && $_POST['parm'] == "fim")
              {
                  $rec = $_POST['parm'];
              }
              if ($nmgp_opcao == "rec" || $nmgp_opcao == "muda_rec_linhas")
              {
                  $rec = $_POST['parm'];
              }
              if ($nmgp_opcao == "muda_qt_linhas")
              {
                  $nmgp_quant_linhas  = strtolower($_POST['parm']);
              }
              if (($_POST['opc'] == "igual" || $_POST['opc'] == "resumo") && isset($_POST['parm']) && ($_POST['parm'] == "reload" || $_POST['parm'] == "breload"))
              {
                  $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['contr_total_geral'] = "NAO";
                  $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['contr_array_resumo'] = "NAO";
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['tot_geral']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['arr_total']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_group_by']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_x_axys']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_y_axys']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_fill']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_order']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_order_col']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_order_level']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_order_sort']);
                  unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['pivot_tabular']);
              }
              if ($nmgp_opcao == "fast_search")
              {
                  $_POST['parm'] = str_replace("__NM_PLUS__", "+", $_POST['parm']);
                  $_POST['parm'] = str_replace("__NM_AMP__", "&", $_POST['parm']);
                  $_POST['parm'] = str_replace("__NM_PRC__", "%", $_POST['parm']);
                  $temp = explode("_SCQS_", $_POST['parm']);
                  $nmgp_fast_search      = (isset($temp[0])) ? $temp[0] : "";
                  $nmgp_cond_fast_search = (isset($temp[1])) ? $temp[1] : "";
                  $nmgp_arg_fast_search  = (isset($temp[2])) ? $temp[2] : "";
              }
              if ($nmgp_opcao == "ordem")
              {
                  $nmgp_ordem = $_POST['parm'];
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Gb_date_format'])) 
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Gb_date_format'] = array();
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_All_Groupby'] = array('sc_free_total' => 'grid');
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Groupby_hide'])) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Groupby_hide'] = array();
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'])) 
      { 
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_All_Groupby'] as $Ind => $Tp)
          {
              if (!in_array($Ind, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Groupby_hide'])) 
              { 
                  break;
              }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] = $Ind;
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Labels_GB'] = array();
      if  ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total")
      {
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb'] = array();
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['all']['SC_Ind_Groupby'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['all']['SC_Gb_Free_cmp'] = array();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['all']['SC_Ind_Groupby'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Gb_Free_cmp']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['all']['SC_Gb_Free_cmp'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Gb_Free_cmp'];
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['summarizing_fields_display'] = array();
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['summarizing_fields_order']   = array();
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['summarizing_fields_control'] = array();
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['pivot_x_axys']               = array();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['summarizing_fields_display']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['summarizing_fields_display'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['summarizing_fields_display'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['summarizing_fields_order']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['summarizing_fields_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['summarizing_fields_order'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['summarizing_fields_control']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['summarizing_fields_control'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['summarizing_fields_control'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pivot_x_axys']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dados_orig_gb']['res']['pivot_x_axys'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pivot_x_axys'];
          }
      }
      $this->Ini->Apl_resumo  = "grid_resoluciones_resumo_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] . ".class.php"; 
      $this->Ini->Apl_grafico = "grid_resoluciones_grafico_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] . ".class.php"; 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Gera_log_access'])
      {
          $this->Ini->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Gera_log_access'] = false;
      }
      $_SESSION['sc_session']['path_third'] = $this->Ini->path_prod . "/third";
      $_SESSION['sc_session']['real_path_third'] = $this->Ini->path_third;
      $_SESSION['sc_session']['path_prod']  = $this->Ini->path_prod . "/third";
      $_SESSION['sc_session']['path_img']   = $this->Ini->path_img_global;
      $_SESSION['sc_session']['path_libs']  = $this->Ini->path_libs;
      if (is_dir($this->Ini->path_aplicacao . 'img'))
      {
          $Res_dir_img = @opendir($this->Ini->path_aplicacao . 'img');
          if ($Res_dir_img)
          {
              while (FALSE !== ($Str_arquivo = @readdir($Res_dir_img))) 
              {
                 if (@is_file($this->Ini->path_aplicacao . 'img/' . $Str_arquivo) && '.' != $Str_arquivo && '..' != $this->Ini->path_aplicacao . 'img/' . $Str_arquivo)
                 {
                     @unlink($this->Ini->path_aplicacao . 'img/' . $Str_arquivo);
                 }
              }
          }
          @closedir($Res_dir_img);
          rmdir($this->Ini->path_aplicacao . 'img');
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['xls_return']  = ($nmgp_opcao == "xls")  ? "volta_grid" : "resumo"; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['csv_return']  = ($nmgp_opcao == "csv")  ? "volta_grid" : "resumo"; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['xml_return']  = ($nmgp_opcao == "xml")  ? "volta_grid" : "resumo"; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['json_return'] = ($nmgp_opcao == "json") ? "volta_grid" : "resumo"; 
      $this->Ini->SC_module_export = (isset($SC_module_export) && !empty($SC_module_export)) ? $SC_module_export : "grid"; 
      if (empty($this->Ini->SC_module_export) && $nmgp_opcao == 'pdf')
      { 
          $this->Ini->SC_module_export = "grid";
      }
      elseif (empty($this->Ini->SC_module_export) && $nmgp_opcao == 'print')
      { 
          $this->Ini->SC_module_export = "grid";
      }
      elseif (empty($this->Ini->SC_module_export) && $nmgp_opcao == 'pdf_res')
      { 
          $this->Ini->SC_module_export = "";
      }
      elseif (empty($this->Ini->SC_module_export) && $nmgp_opcao == 'res_print')
      { 
          $this->Ini->SC_module_export = "";
      }
      if (empty($this->Ini->SC_module_export) && $nmgp_opcao == 'xls')
      { 
          $this->Ini->SC_module_export = "grid";
      }
      elseif (empty($this->Ini->SC_module_export) && $nmgp_opcao == 'xls_res')
      { 
          $this->Ini->SC_module_export = "";
      }
      if ($nmgp_opcao == 'print' || $nmgp_opcao == 'res_print') {
          $this->Ini->Proc_print = true;
          if (!empty($nmgp_password)) {
              $this->Ini->Export_html_zip = true;
          }
          $_SESSION['scriptcase']['proc_mobile'] = false;
          if ($nmgp_opcao == 'print') {
              $this->ret_print = "volta_grid";
          }
          else {
              $this->ret_print = "resumo";
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_return'] = $this->ret_print;
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
          if ($this->Ini->Export_html_zip)
          {
              $this->Ini->Export_img_zip = true;
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['html_name']))
              {
                  $nm_arquivo_html = "/" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['html_name'];
              }
              elseif ($nmgp_opcao == 'print' && strpos(" " . $this->Ini->SC_module_export, "grid") !== false)
              {
                  $nm_arquivo_html = "/sc_grid_resoluciones_" . session_id() . ".html";
              }
              else
              {
                  $nm_arquivo_html = "/sc_grid_resoluciones_res_" . session_id() . ".html";
              }
              $nm_saida->seta_arquivo($this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html);
          }
      }
      if ($nmgp_opcao == "doc_word") {  
          $this->ret_word = "volta_grid";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_return'] = $this->ret_word;
          $_SESSION['scriptcase']['proc_mobile'] = false;
      }
      if ($nmgp_opcao == "doc_word_res") {  
          $this->ret_word = "resumo";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_return'] = $this->ret_word;
          $_SESSION['scriptcase']['proc_mobile'] = false;
      }
      if ($nmgp_opcao == "doc_word_res" && strpos(" " . $this->Ini->SC_module_export, "grid") !== false)  
      { 
          $nmgp_opcao = "doc_word"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "doc_word"; 
      }
      elseif ($nmgp_opcao == "doc_word" && strpos(" " . $this->Ini->SC_module_export, "grid") === false)  
      { 
          $nmgp_opcao = "doc_word_res"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "doc_word_res"; 
      }
      if ($nmgp_opcao == "xls_res" && strpos(" " . $this->Ini->SC_module_export, "grid") !== false)  
      { 
          $nmgp_opcao = "xls"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "xls"; 
      }
      elseif ($nmgp_opcao == "xls" && strpos(" " . $this->Ini->SC_module_export, "grid") === false)  
      { 
          $nmgp_opcao = "xls_res"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "xls_res"; 
      }
      if ($nmgp_opcao == "csv_res" && strpos(" " . $this->Ini->SC_module_export, "grid") !== false)  
      { 
          $nmgp_opcao = "csv"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "csv"; 
      }
      elseif ($nmgp_opcao == "csv" && strpos(" " . $this->Ini->SC_module_export, "grid") === false)  
      { 
          $nmgp_opcao = "csv_res"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "csv_res"; 
      }
      if ($nmgp_opcao == "xml_res" && strpos(" " . $this->Ini->SC_module_export, "grid") !== false)  
      { 
          $nmgp_opcao = "xml"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "xml"; 
      }
      elseif ($nmgp_opcao == "xml" && strpos(" " . $this->Ini->SC_module_export, "grid") === false)  
      { 
          $nmgp_opcao = "xml_res"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "xml_res"; 
      }
      if ($nmgp_opcao == "json_res" && strpos(" " . $this->Ini->SC_module_export, "grid") !== false)  
      { 
          $nmgp_opcao = "json"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "json"; 
      }
      elseif ($nmgp_opcao == "json" && strpos(" " . $this->Ini->SC_module_export, "grid") === false)  
      { 
          $nmgp_opcao = "json_res"; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "json_res"; 
      }
      $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['skip_charts'] = (strpos(" " . $this->Ini->SC_module_export, "chart") !== false) ? false : true;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_det'] = false;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['conf_chart_level'] = "N";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida']      = false;
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'] = false;
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_init']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_init'] = false;
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_label']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_label'] = false;
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cab_embutida']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cab_embutida'] = "";
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'] = "";
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_treeview']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_treeview'] = false;
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] = (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf_res")) ? true : false;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf']) {
          $_SESSION['scriptcase']['proc_mobile'] = false;
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert'] = false;
      include("../_lib/css/" . $this->Ini->str_schema_all . "_grid.php");
      $this->Ini->Tree_img_col    = trim($str_tree_col);
      $this->Ini->Tree_img_exp    = trim($str_tree_exp);
      $str_button = (isset($_SESSION['scriptcase']['str_button_all'])) ? $_SESSION['scriptcase']['str_button_all'] : "scriptcase9_SweetBlue";
      $_SESSION['scriptcase']['str_button_all'] = $str_button;
      $this->Ini->str_chart_theme = (isset($str_chart_theme)?$str_chart_theme:'');
      $this->Ini->Str_btn_grid    = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
      $this->Ini->Str_btn_css     = trim($str_button) . "/" . trim($str_button) . ".css";
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      $this->arr_buttons['group_group_1']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_expt'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_expt'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'fontawesomeicon'  => "",
          'has_fa'           => true,
          'content_icons'    => false,
          'style'            => "default",
      );

      $this->arr_buttons['group_group_1']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_expt'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_expt'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'fontawesomeicon'  => "",
          'has_fa'           => true,
          'content_icons'    => false,
          'style'            => "default",
      );

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      { 
      $this->Ini->Color_bg_ajax            = (!isset($str_ajax_bg)       || "" == trim($str_ajax_bg))         ? "#000" : $str_ajax_bg;
      $this->Ini->Border_c_ajax            = (!isset($str_ajax_border_c) || "" == trim($str_ajax_border_c))   ? ""     : $str_ajax_border_c;
      $this->Ini->Border_s_ajax            = (!isset($str_ajax_border_s) || "" == trim($str_ajax_border_s))   ? ""     : $str_ajax_border_s;
      $this->Ini->Border_w_ajax            = (!isset($str_ajax_border_w) || "" == trim($str_ajax_border_w))   ? ""     : $str_ajax_border_w;
      $this->Ini->Img_sep_grid             = "/" . trim($str_toolbar_separator);
      $this->Ini->grid_table_width         = (!isset($str_grid_table_width) || "" == trim($str_grid_table_width)) ? "" : $str_grid_table_width;
      $this->Ini->Label_sort_pos           = trim($str_label_sort_pos);
      $this->Ini->Label_sort               = trim($str_label_sort);
      $this->Ini->Label_sort_asc           = trim($str_label_sort_asc);
      $this->Ini->Label_sort_desc          = trim($str_label_sort_desc);
      $this->Ini->Label_summary_sort_pos   = trim($str_resume_label_sort_pos);
      $this->Ini->Label_summary_sort       = trim($str_resume_label_sort);
      $this->Ini->Label_summary_sort_asc   = trim($str_resume_label_sort_asc);
      $this->Ini->Label_summary_sort_desc  = trim($str_resume_label_sort_desc);
      $this->Ini->Sum_ico_line             = trim($sum_ico_line);
      $this->Ini->Sum_ico_column           = trim($sum_ico_column);
      $this->Ini->ajax_div_icon            = trim($ajax_div_icon);
      $this->Ini->Str_toolbarnav_separator = '/' . trim($str_toolbarnav_separator);
      $this->Ini->Img_qs_search            = '' != trim($img_qs_search)        ? trim($img_qs_search)        : 'scriptcase__NM__qs_lupa.png';
      $this->Ini->Img_qs_clean             = '' != trim($img_qs_clean)         ? trim($img_qs_clean)         : 'scriptcase__NM__qs_close.png';
      $this->Ini->Str_qs_image_padding     = '' != trim($str_qs_image_padding) ? trim($str_qs_image_padding) : '0';
      $this->Ini->App_div_tree_img_col     = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp     = trim($app_div_str_tree_exp);
      $this->Ini->refinedsearch_hide           = trim($refinedsearch_hide);
      $this->Ini->refinedsearch_show          = trim($refinedsearch_show);
      $this->Ini->refinedsearch_close          = trim($refinedsearch_close);
      $this->Ini->refinedsearch_values_separator          = trim($refinedsearch_values_separator);
      $this->Ini->refinedsearch_campo_close_icon          = trim($refinedsearch_campo_close_icon);
          $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_config_btn.php", "F", "nmButtonOutput") ; 
          $_SESSION['scriptcase']['css_popup']                 = $this->Ini->str_schema_all . "_grid.css";
          $_SESSION['scriptcase']['css_popup_dir']             = $this->Ini->str_schema_all . "_grid" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
          $_SESSION['scriptcase']['css_btn_popup']             = $this->Ini->Str_btn_css;
          $_SESSION['scriptcase']['str_google_fonts']          = $this->Ini->str_google_fonts;
          $_SESSION['scriptcase']['css_popup_tab']             = $this->Ini->str_schema_all . "_tab.css";
          $_SESSION['scriptcase']['css_popup_tab_dir']         = $this->Ini->str_schema_all . "_tab" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
          $_SESSION['scriptcase']['css_popup_div']             = $this->Ini->str_schema_all . "_appdiv.css";
          $_SESSION['scriptcase']['css_popup_div_dir']         = $this->Ini->str_schema_all . "_appdiv" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
          $_SESSION['scriptcase']['bg_btn_popup']['bok']       = nmButtonOutput($this->arr_buttons, "bok_appdiv", "processa();", "processa();", "bok", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
          $_SESSION['scriptcase']['bg_btn_popup']['bsair']     = nmButtonOutput($this->arr_buttons, "bsair_appdiv", "window.close()", "window.close()", "bsair", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
          $_SESSION['scriptcase']['bg_btn_popup']['btbremove'] = nmButtonOutput($this->arr_buttons, "bsair_appdiv", "self.parent.tb_remove()", "self.parent.tb_remove()", "bsair", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "idcentrocosto";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "resolucion";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "prefijo";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "consecutivo";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "movimiento";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "res_electronica";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "es_pos_electronico";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "state";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'][] = "id_factp";
          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel']))
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel'] = array();
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel']['id_factp'] = "off";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel_orig'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
      { 
          $_SESSION['scriptcase']['sc_page_process'] = $this->Ini->sc_page;
      } 
      $_SESSION['scriptcase']['sc_idioma_pivot']['es'] = array(
          'smry_ppup_titl'      => $this->Ini->Nm_lang['lang_othr_smry_ppup_titl'],
          'smry_ppup_fild'      => $this->Ini->Nm_lang['lang_othr_smry_ppup_fild'],
          'smry_ppup_posi'      => $this->Ini->Nm_lang['lang_othr_smry_ppup_posi'],
          'smry_ppup_sort'      => $this->Ini->Nm_lang['lang_othr_smry_ppup_sort'],
          'smry_ppup_posi_labl' => $this->Ini->Nm_lang['lang_othr_smry_ppup_posi_labl'],
          'smry_ppup_posi_data' => $this->Ini->Nm_lang['lang_othr_smry_ppup_posi_data'],
          'smry_ppup_sort_labl' => $this->Ini->Nm_lang['lang_othr_smry_ppup_sort_labl'],
          'smry_ppup_sort_vlue' => $this->Ini->Nm_lang['lang_othr_smry_ppup_sort_vlue'],
          'smry_ppup_chek_tabu' => $this->Ini->Nm_lang['lang_othr_smry_ppup_chek_tabu'],
      );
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
      if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
      { 
          $this->pdf_zip = (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opc_pdf']['pdf_zip'])) ? $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opc_pdf']['pdf_zip'] : "N";
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['use_pass_pdf'] = "";
          $_SESSION['scriptcase']['sc_tp_pdf'] = "wkhtmltopdf";
          $_SESSION['scriptcase']['sc_idioma_pdf'] = array();
          $_SESSION['scriptcase']['sc_idioma_pdf']['es'] = array('titulo' => $this->Ini->Nm_lang['lang_pdff_titl'], 'titulo_colunas' => $this->Ini->Nm_lang['lang_btns_clmn_hint'], 'modules' => $this->Ini->Nm_lang['lang_export_modules'], 'mod_grid' => $this->Ini->Nm_lang['lang_export_mod_grid'], 'mod_resume' => $this->Ini->Nm_lang['lang_export_mod_summary'], 'mod_chart' => $this->Ini->Nm_lang['lang_export_mod_chart'], 'tp_imp' => $this->Ini->Nm_lang['lang_pdff_type'], 'color' => $this->Ini->Nm_lang['lang_pdff_colr'], 'econm' => $this->Ini->Nm_lang['lang_pdff_bndw'], 'tp_pap' => $this->Ini->Nm_lang['lang_pdff_pper'], 'carta' => $this->Ini->Nm_lang['lang_pdff_letr'], 'oficio' => $this->Ini->Nm_lang['lang_pdff_legl'], 'customiz' => $this->Ini->Nm_lang['lang_pdff_cstm'], 'alt_papel' => $this->Ini->Nm_lang['lang_pdff_pper_hgth'], 'larg_papel' => $this->Ini->Nm_lang['lang_pdff_pper_wdth'], 'orient' => $this->Ini->Nm_lang['lang_pdff_pper_orie'], 'retrato' => $this->Ini->Nm_lang['lang_pdff_prtr'], 'paisag' => $this->Ini->Nm_lang['lang_pdff_lnds'], 'book' => $this->Ini->Nm_lang['lang_pdff_bkmk'], 'grafico' => $this->Ini->Nm_lang['lang_pdff_chrt'], 'largura' => $this->Ini->Nm_lang['lang_pdff_wdth'], 'fonte' => $this->Ini->Nm_lang['lang_pdff_font'], 'create' => $this->Ini->Nm_lang['lang_pdff_create'], 'sim' => $this->Ini->Nm_lang['lang_pdff_chrt_yess'], 'nao' => $this->Ini->Nm_lang['lang_pdff_chrt_nooo'], 'chart_level' => $this->Ini->Nm_lang['lang_chart_level_groupby'], 'chart_level' => $this->Ini->Nm_lang['lang_chart_level_groupby'], 'group_general' => $this->Ini->Nm_lang['lang_pdff_group_general'], 'group_chart' => $this->Ini->Nm_lang['lang_pdff_group_chart'], 'pdf_res' => $this->Ini->Nm_lang['lang_app_xls_summry'], 'pdf_cons' => $this->Ini->Nm_lang['lang_app_xls_grid'], 'password' => $this->Ini->Nm_lang['lang_app_xls_pswd'], 'page_break' => $this->Ini->Nm_lang['lang_groupby_break_page_pdf'], 'other_options' => $this->Ini->Nm_lang['lang_app_other_options'], 'label_group' => $this->Ini->Nm_lang['lang_pdf_below_groupby'], 'page_label' => $this->Ini->Nm_lang['lang_pdf_all_pages_title'], 'page_header' => $this->Ini->Nm_lang['lang_pdf_all_pages_header'], 'format_zip' => $this->Ini->Nm_lang['lang_export_pdf_zip'], 'cancela' => $this->Ini->Nm_lang['lang_pdff_cncl']);
      } 
      $_SESSION['scriptcase']['sc_idioma_graf_flash'] = array();
      $_SESSION['scriptcase']['sc_idioma_graf_flash']['es'] = array(
          'titulo' => $this->Ini->Nm_lang['lang_chrt_titl'],
          'titulo_colunas' => $this->Ini->Nm_lang['lang_btns_clmn_hint'],
          'tipo_g' => $this->Ini->Nm_lang['lang_chrt_type'],
          'tp_barra' => $this->Ini->Nm_lang['lang_flsh_chrt_bars'],
          'tp_pizza' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie'],
          'tp_linha' => $this->Ini->Nm_lang['lang_flsh_chrt_line'],
          'tp_area' => $this->Ini->Nm_lang['lang_flsh_chrt_area'],
          'tp_marcador' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks'],
          'tp_gauge' => $this->Ini->Nm_lang['lang_flsh_chrt_gaug'],
          'tp_radar' => $this->Ini->Nm_lang['lang_flsh_chrt_radr'],
          'tp_polar' => $this->Ini->Nm_lang['lang_flsh_chrt_polr'],
          'tp_funil' => $this->Ini->Nm_lang['lang_flsh_chrt_funl'],
          'tp_pyramid' => $this->Ini->Nm_lang['lang_flsh_chrt_pyrm'],
          'largura' => $this->Ini->Nm_lang['lang_chrt_wdth'],
          'altura' => $this->Ini->Nm_lang['lang_chrt_hgth'],
          'modo_gera' => $this->Ini->Nm_lang['lang_chrt_gtmd'],
          'sintetico' => $this->Ini->Nm_lang['lang_chrt_smzd'],
          'analitico' => $this->Ini->Nm_lang['lang_chrt_anlt'],
          'order' => $this->Ini->Nm_lang['lang_chrt_ordr'],
          'order_none' => $this->Ini->Nm_lang['lang_chrt_ordr_none'],
          'order_asc' => $this->Ini->Nm_lang['lang_chrt_ordr_asc'],
          'order_desc' => $this->Ini->Nm_lang['lang_chrt_ordr_desc'],
          'barra_orien' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_layo'],
          'barra_orien_horiz' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_horz'],
          'barra_orien_verti' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_vrtc'],
          'barra_forma' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_shpe'],
          'barra_forma_barra' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_bars'],
          'barra_forma_cilin' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_cyld'],
          'barra_forma_cone' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_cone'],
          'barra_forma_piram' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_pyrm'],
          'barra_dimen' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_dmns'],
          'barra_dimen_2d' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_2ddm'],
          'barra_dimen_3d' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_3ddm'],
          'barra_sobre' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_3ovr'],
          'barra_sobre_nao' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_3ont'],
          'barra_sobre_sim' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_3oys'],
          'barra_empil' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_stck'],
          'barra_empil_desat' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_stan'],
          'barra_empil_ativa' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_stay'],
          'barra_empil_perce' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_stap'],
          'barra_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_invr'],
          'barra_inver_norma' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_invn'],
          'barra_inver_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_invi'],
          'barra_agrup' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_srgr'],
          'barra_agrup_conju' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_srst'],
          'barra_agrup_serie' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_srbs'],
          'barra_funil' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_funl'],
          'barra_funil_nao' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_3ont'],
          'barra_funil_sim' => $this->Ini->Nm_lang['lang_flsh_chrt_bars_3oys'],
          'pizza_forma' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_shpe'],
          'pizza_forma_pizza' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_fpie'],
          'pizza_forma_donut' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_dnts'],
          'pizza_dimen' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_dmns'],
          'pizza_dimen_2d' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_2ddm'],
          'pizza_dimen_3d' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_3ddm'],
          'pizza_orden' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_srtn'],
          'pizza_orden_desat' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_nsrt'],
          'pizza_orden_ascen' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_asrt'],
          'pizza_orden_desce' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_dsrt'],
          'pizza_explo' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_expl'],
          'pizza_explo_desat' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_dxpl'],
          'pizza_explo_ativa' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_axpl'],
          'pizza_explo_click' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_cxpl'],
          'pizza_valor' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_fval'],
          'pizza_valor_valor' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_fvlv'],
          'pizza_valor_perce' => $this->Ini->Nm_lang['lang_flsh_chrt_fpie_fvlp'],
          'linha_forma' => $this->Ini->Nm_lang['lang_flsh_chrt_line_shpe'],
          'linha_forma_linha' => $this->Ini->Nm_lang['lang_flsh_chrt_line_line'],
          'linha_forma_splin' => $this->Ini->Nm_lang['lang_flsh_chrt_line_spln'],
          'linha_forma_degra' => $this->Ini->Nm_lang['lang_flsh_chrt_line_step'],
          'linha_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_line_invr'],
          'linha_inver_norma' => $this->Ini->Nm_lang['lang_flsh_chrt_line_invn'],
          'linha_inver_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_line_invi'],
          'linha_agrup' => $this->Ini->Nm_lang['lang_flsh_chrt_line_srgr'],
          'linha_agrup_conju' => $this->Ini->Nm_lang['lang_flsh_chrt_line_srst'],
          'linha_agrup_serie' => $this->Ini->Nm_lang['lang_flsh_chrt_line_srbs'],
          'area_forma' => $this->Ini->Nm_lang['lang_flsh_chrt_area_shpe'],
          'area_forma_area' => $this->Ini->Nm_lang['lang_flsh_chrt_area_area'],
          'area_forma_splin' => $this->Ini->Nm_lang['lang_flsh_chrt_area_spln'],
          'area_empil' => $this->Ini->Nm_lang['lang_flsh_chrt_area_stak'],
          'area_empil_desat' => $this->Ini->Nm_lang['lang_flsh_chrt_area_stan'],
          'area_empil_ativa' => $this->Ini->Nm_lang['lang_flsh_chrt_area_stay'],
          'area_empil_perce' => $this->Ini->Nm_lang['lang_flsh_chrt_area_stap'],
          'area_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_area_invr'],
          'area_inver_norma' => $this->Ini->Nm_lang['lang_flsh_chrt_area_invn'],
          'area_inver_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_area_invi'],
          'area_agrup' => $this->Ini->Nm_lang['lang_flsh_chrt_area_srgr'],
          'area_agrup_conju' => $this->Ini->Nm_lang['lang_flsh_chrt_area_srst'],
          'area_agrup_serie' => $this->Ini->Nm_lang['lang_flsh_chrt_area_srbs'],
          'marca_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks_invr'],
          'marca_inver_norma' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks_invn'],
          'marca_inver_inver' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks_invi'],
          'marca_agrup' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks_srgr'],
          'marca_agrup_conju' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks_srst'],
          'marca_agrup_serie' => $this->Ini->Nm_lang['lang_flsh_chrt_mrks_srbs'],
          'gauge_forma' => $this->Ini->Nm_lang['lang_flsh_chrt_gaug_shpe'],
          'gauge_forma_circular' => $this->Ini->Nm_lang['lang_flsh_chrt_gaug_circ'],
          'gauge_forma_semi' => $this->Ini->Nm_lang['lang_flsh_chrt_gaug_semi'],
          'pyram_slice' => $this->Ini->Nm_lang['lang_flsh_chrt_pyrm_slic'],
          'pyram_slice_s' => $this->Ini->Nm_lang['lang_flsh_chrt_pyrm_opcs'],
          'pyram_slice_n' => $this->Ini->Nm_lang['lang_flsh_chrt_pyrm_opcn'],
      );
      if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
      { 
          $_SESSION['scriptcase']['sc_idioma_prt'] = array();
          $_SESSION['scriptcase']['sc_idioma_prt']['es'] = array('titulo' => $this->Ini->Nm_lang['lang_btns_prtn_titl_hint'], 'modules' => $this->Ini->Nm_lang['lang_export_modules'], 'mod_grid' => $this->Ini->Nm_lang['lang_export_mod_grid'], 'mod_resume' => $this->Ini->Nm_lang['lang_export_mod_summary'], 'mod_chart' => $this->Ini->Nm_lang['lang_export_mod_chart'], 'group_general' => $this->Ini->Nm_lang['lang_pdff_group_general'], 'titulo_colunas' => $this->Ini->Nm_lang['lang_btns_clmn_hint'], 'modoimp' => $this->Ini->Nm_lang['lang_btns_mode_prnt_hint'], 'curr' => $this->Ini->Nm_lang['lang_othr_curr_page'], 'total' => $this->Ini->Nm_lang['lang_othr_full'], 'cor' => $this->Ini->Nm_lang['lang_othr_prtc'], 'pb' => $this->Ini->Nm_lang['lang_othr_bndw'], 'color' => $this->Ini->Nm_lang['lang_othr_colr'], 'pdf_res' => $this->Ini->Nm_lang['lang_app_xls_summry'], 'pdf_cons' => $this->Ini->Nm_lang['lang_app_xls_grid'], 'cancela' => $this->Ini->Nm_lang['lang_btns_cncl_prnt_hint'], 'password' => $this->Ini->Nm_lang['lang_app_xls_pswd']);
      } 
      if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
      { 
          $_SESSION['scriptcase']['sc_idioma_word'] = array();
          $_SESSION['scriptcase']['sc_idioma_word']['es'] = array('titulo' => $this->Ini->Nm_lang['lang_export_title'], 'modules' => $this->Ini->Nm_lang['lang_export_modules'], 'mod_grid' => $this->Ini->Nm_lang['lang_export_mod_grid'], 'mod_resume' => $this->Ini->Nm_lang['lang_export_mod_summary'], 'mod_chart' => $this->Ini->Nm_lang['lang_export_mod_chart'], 'group_general' => $this->Ini->Nm_lang['lang_pdff_group_general'], 'titulo_colunas' => $this->Ini->Nm_lang['lang_btns_clmn_hint'], 'cor' => $this->Ini->Nm_lang['lang_othr_prtc'], 'pb' => $this->Ini->Nm_lang['lang_othr_bndw'], 'color' => $this->Ini->Nm_lang['lang_othr_colr'], 'cancela' => $this->Ini->Nm_lang['lang_btns_cncl_prnt_hint'], 'password' => $this->Ini->Nm_lang['lang_app_xls_pswd']);
      } 
      if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
      { 
          $_SESSION['scriptcase']['sc_idioma_xls'] = array();
          $_SESSION['scriptcase']['sc_idioma_xls']['es'] = array('titulo' => $this->Ini->Nm_lang['lang_app_xls_title'], 'modules' => $this->Ini->Nm_lang['lang_export_modules'], 'mod_grid' => $this->Ini->Nm_lang['lang_export_mod_grid'], 'mod_resume' => $this->Ini->Nm_lang['lang_export_mod_summary'], 'mod_chart' => $this->Ini->Nm_lang['lang_export_mod_chart'], 'group_general' => $this->Ini->Nm_lang['lang_pdff_group_general'], 'titulo_colunas' => $this->Ini->Nm_lang['lang_btns_clmn_hint'], 'tp_xls' => $this->Ini->Nm_lang['lang_app_xls_ext'], 'tot_xls' => $this->Ini->Nm_lang['lang_othr_export_excel_total'], 'xls_res' => $this->Ini->Nm_lang['lang_app_xls_summry'], 'xls_cons' => $this->Ini->Nm_lang['lang_app_xls_grid'], 'password' => $this->Ini->Nm_lang['lang_app_xls_pswd']);
      } 
      $this->Ini->Gd_missing  = true;
      if (function_exists("getProdVersion"))
      {
          $_SESSION['scriptcase']['sc_prod_Version'] = str_replace(".", "", getProdVersion($this->Ini->path_libs));
      }
      if (function_exists("gd_info"))
      {
          $this->Ini->Gd_missing = false;
      }
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_trata_img.php", "C", "nm_trata_img") ; 
      if ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'])))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "inicio";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start'] == 'filter')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "inicio" || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "grid")  
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "busca";
          }   
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "detalhe" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig']) || !empty($nmgp_parms) || !empty($GLOBALS["nmgp_parms"])))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga'] = array();  
          if (isset($NMSC_conf_apl) && !empty($NMSC_conf_apl))
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga'] = $NMSC_conf_apl;  
          }   
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['inicial']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['inicial'];
          }
      }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['paginacao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['paginacao']))
          { 
              $this->Ini->Apl_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['paginacao'];
          } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "busca")
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "grid" ;  
      }   
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print']))  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] = "inicio" ;  
      }   
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'] = false;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "print")  
      { 
          if (strpos(" " . $this->Ini->SC_module_export, "grid") === false)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "res_print";
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "res_print")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']     = "resumo";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'] = true;
          if (strpos(" " . $this->Ini->SC_module_export, "grid") !== false)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "print";
              $nmgp_tipo_print = "RC";
          }
      } 
      if (substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'], 0, 7) == "grafico")  
      { 
          $_SESSION['scriptcase']['sc_ctl_ajax'] = 'part';
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf")
      { 
          $this->Ini->path_img_modelo = $this->Ini->path_img_modelo;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "fast_search")  
      { 
          $this->SC_fast_search($GLOBALS["nmgp_fast_search"], $GLOBALS["nmgp_cond_fast_search"], $GLOBALS["nmgp_arg_fast_search"]);
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'] == $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'])
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = 'igual';
          } 
          else 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_array_resumo'] = "NAO";
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_total_geral']  = "NAO";
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral']);
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = 'pesq';
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['orig_pesq'] = 'grid';
          } 
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == 'pesq' && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['orig_pesq']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['orig_pesq']))  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['orig_pesq'] == "res")  
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = 'resumo';
          } 
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['orig_pesq'] == "grid") 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = 'inicio';
          } 
      } 
//
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['prim_cons'] = false;  
      if (substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'], 0, 7) != "grafico" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "detalhe" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig']) || !empty($nmgp_parms) || !empty($GLOBALS["nmgp_parms"])))  
      { 
         unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf']);
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['prim_cons'] = true;  
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'] = "";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq']       = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];  
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant']   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];  
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] = ""; 
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] = "";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_fast'] = "";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_total_geral'] = "NAO";
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral']);
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'];  
      if ($nmgp_opcao == "formphp")
      { 
          if ($nm_call_php == "sync_dian")
          { 
              $this->sync_dian();
          } 
          $this->Db->Close(); 
          exit;
      } 
      $nm_flag_pdf   = true;
      $nm_vendo_pdf  = ("pdf" == $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['graf_pdf'] = "S";
      if (isset($nmgp_graf_pdf) && !empty($nmgp_graf_pdf))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['graf_pdf'] = $nmgp_graf_pdf;
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
         if ($nm_flag_pdf && $nm_vendo_pdf)
         {
            $nm_arquivo_htm_temp = $this->Ini->root . $this->Ini->path_imag_temp . "/sc_grid_resoluciones_html_" . session_id() . "_2.html";
            $nm_arquivo_pdf_base = "/sc_pdf_" . md5(date("Ymd") . "_" . session_id()) . "_grid_resoluciones.pdf";
            $nm_arquivo_pdf_url  = $this->Ini->path_imag_temp . $nm_arquivo_pdf_base;
            $nm_arquivo_pdf_serv = $this->Ini->root . $nm_arquivo_pdf_url;
            $nm_arquivo_de_saida = $this->Ini->root . $this->Ini->path_imag_temp . "/sc_grid_resoluciones_html_" . session_id() . ".html";
            $nm_url_de_saida = $this->Ini->server_pdf . $this->Ini->path_imag_temp . "/sc_grid_resoluciones_html_" . session_id() . ".html";
            if (in_array(trim($this->Ini->str_lang), $this->Ini->nm_font_ttf) && strtolower($_SESSION['scriptcase']['charset']) != "utf-8")
            { 
                $nm_saida->seta_arquivo($nm_arquivo_de_saida, $_SESSION['scriptcase']['charset']);
            }
            else
            { 
                $nm_saida->seta_arquivo($nm_arquivo_de_saida);
            }
         }
      }
//----------------------------------->
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "doc_word_res")
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_navigator'] = "Microsoft Internet Explorer";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'] = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word']  = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']     = "resumo";
          $_SESSION['scriptcase']['saida_word'] = true;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name']))
          {
              $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name'], ".");
              if ($Pos === false) {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name'] .= ".doc";
              }
              $nm_arquivo_doc_word = "/" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name'];
          }
          else
          {
              $nm_arquivo_doc_word = "/sc_grid_resoluciones_res_" . session_id() . ".doc";
          }
          $nm_saida->seta_arquivo($this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_doc_word);
          $this->Ini->nm_limite_lin_res_prt = 0;
          $GLOBALS['nmgp_cor_print']        = $nmgp_cor_word;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "xls")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_xls.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_xls.class.php"); 
          } 
          $this->xls  = new grid_resoluciones_xls();
          $this->prep_modulos("xls");
          $this->xls->monta_xls();
      }
      else
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "xml")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_xml.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_xml.class.php"); 
          } 
          $this->xml  = new grid_resoluciones_xml();
          $this->prep_modulos("xml");
          $this->xml->monta_xml();
      }
      else
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "json")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_json.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_json.class.php"); 
          } 
          $this->json  = new grid_resoluciones_json();
          $this->prep_modulos("json");
          $this->json->monta_json();
      }
      else
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "csv")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_csv.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_csv.class.php"); 
          } 
          $this->csv  = new grid_resoluciones_csv();
          $this->prep_modulos("csv");
          $this->csv->monta_csv();
      }
      else   
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "rtf")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_rtf.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_rtf.class.php"); 
          } 
          $this->rtf  = new grid_resoluciones_rtf();
          $this->prep_modulos("rtf");
          $this->rtf->monta_rtf();
      }
      else
      if (substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'], 0, 7) == "grafico")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . " . grid_resoluciones . /" . $this->Ini->Apl_grafico); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . $this->Ini->Apl_grafico); 
          } 
          $this->Graf  = new grid_resoluciones_grafico();
          $this->prep_modulos("Graf");
          if (substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'], 7, 1) == "_")  
          { 
              $this->Graf->grafico_col(substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'], 8));
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "grid";
          }
          else
          { 
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_refresh_after_chart'])) {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_refresh_after_chart'];
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_refresh_after_chart']);
              }
              else {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "grid";
              }
              $this->Graf->monta_grafico();
          }
      }
      else 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "busca")  
      { 
          if (!$_SESSION['scriptcase']['proc_mobile']) 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_pesq.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_mobile_pesq.class.php"); 
          } 
          $this->pesq  = new grid_resoluciones_pesq();
          $this->prep_modulos("pesq");
          $this->pesq->NM_ajax_flag    = $this->NM_ajax_flag;
          $this->pesq->NM_ajax_opcao   = $this->NM_ajax_opcao;
          $this->pesq->monta_busca();
      }
      else 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "resumo")  
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/" . $this->Ini->Apl_resumo); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . $this->Ini->Apl_resumo); 
          } 
          $this->Res = new grid_resoluciones_resumo("out");
          $this->prep_modulos("Res");
          $this->Res->monta_resumo();
      }
      else 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "print" && $nmgp_tipo_print == "RC")
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_navigator'] = $nmgp_navegator_print;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'] = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']     = "pdf";
              $GLOBALS['nmgp_tipo_pdf'] = strtolower($nmgp_cor_print);
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "doc_word")
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_navigator'] = "Microsoft Internet Explorer";
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'] = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word']  = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']     = "pdf";
              $_SESSION['scriptcase']['saida_word'] = true;
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name']))
              {
                  $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name'], ".");
                  if ($Pos === false) {
                      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name'] .= ".doc";
                  }
                  $nm_arquivo_doc_word =  "/" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_name'];
              }
              else
              {
                  $nm_arquivo_doc_word = "/sc_grid_resoluciones_" . session_id() . ".doc";
              }
              $nm_saida->seta_arquivo($this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_doc_word);
              $this->Ini->nm_limite_lin_prt = 0;
              $GLOBALS['nmgp_tipo_pdf'] = $nmgp_cor_word;
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
          { 
              require_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_grid.class.php"); 
          } 
          else 
          { 
              require_once($this->Ini->path_aplicacao . "grid_resoluciones_grid.class.php"); 
          } 
          $this->grid  = new grid_resoluciones_grid();
          $this->prep_modulos("grid");
          $this->grid->monta_grid($linhas);
      }   
//--- 
      if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
      {
           $this->Db->Close(); 
      }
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
      {
         $nm_saida->finaliza();
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
         {
             $Temp = ob_get_clean();
             if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "ajax_detalhe")  
             {
                 $this->Ini->Arr_result['setVar'][] = array('var' => 'scQtReg', 'value' => $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid']);
             }
             $_SESSION['scriptcase']['saida_var'] = false;
             $oJson = new Services_JSON();
             echo $oJson->encode($this->Ini->Arr_result);
             exit;
         }
            if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['export_sel_columns']['field_order']))
            {
                $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['export_sel_columns']['field_order'];
                unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['export_sel_columns']['field_order']);
            }
            if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['export_sel_columns']['usr_cmp_sel']))
            {
                $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['export_sel_columns']['usr_cmp_sel'];
                unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['export_sel_columns']['usr_cmp_sel']);
            }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'])
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'] = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_doc_word;
             $this->html_doc_word($nm_arquivo_doc_word, $nmgp_password);
         }
         if ($this->Ini->Export_html_zip)
         {
             $this->html_export_print($nm_arquivo_html, $nmgp_password);
         }
         if ($ajax_opc_print)
         {
             $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_print . ".html");
             $this->Arr_result['title_export'] = NM_charset_to_utf8($nm_arquivo_print);
             $Temp = ob_get_clean();
             $oJson = new Services_JSON();
             echo $oJson->encode($this->Arr_result);
             exit;
        }
         if ($nm_flag_pdf && $nm_vendo_pdf)
         {
            if (isset($nmgp_parms_pdf) && !empty($nmgp_parms_pdf))
            {
                $str_pd4ml    = $nmgp_parms_pdf;
            }
            else
            {
                $str_pd4ml    = " --page-size Letter --orientation Portrait";
            }
            if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_res'])
            { 
                $str_pd4ml .= " --outline-depth 0";
            }
            if (!$this->Ini->sc_export_ajax && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_det'])
            {
                if (-1 < $this->grid->progress_grid && $this->grid->progress_fp)
                {
                    $lang_protect = $this->Ini->Nm_lang['lang_pdff_gnrt'];
                    if (!NM_is_utf8($lang_protect))
                    {
                        $lang_protect = sc_convert_encoding($lang_protect, "UTF-8", $_SESSION['scriptcase']['charset']);
                    }
                    grid_resoluciones_pdf_progress_call($this->grid->progress_tot . "_#NM#_" . $this->grid->progress_tot . "_#NM#_" . $lang_protect . "...\n", $this->Ini->Nm_lang);
                    fwrite($this->grid->progress_fp, ($this->grid->progress_tot) . "_#NM#_" . $lang_protect . "...\n");
                    fclose($this->grid->progress_fp);
                }
            }
            if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name']))
            {
                $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'], ".");
                if ($Pos === false) {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'] .= ".pdf";
                }
                if ('/' == substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'], 0, 1)) {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'] = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'], 1);
                }
                $nm_arquivo_pdf_serv = $this->Ini->root .  $this->Ini->path_imag_temp . "/" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'];
                $nm_arquivo_pdf_url  = $this->Ini->path_imag_temp . "/" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'];
                $nm_arquivo_pdf_base = "/" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name'];
                unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_name']);
            }
            $arq_pdf_out  = (FALSE !== strpos($nm_arquivo_pdf_serv, ' ')) ? " \"" . $nm_arquivo_pdf_serv . "\"" :  $nm_arquivo_pdf_serv;
            $arq_pdf_in   = (FALSE !== strpos($nm_url_de_saida, ' '))     ? " \"" . $nm_url_de_saida . "\""     :  $nm_url_de_saida;
            if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
            {
                $dir_qpdf = "/qpdf/win/bin";
            }
            elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
            {
                if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                {
                    $dir_qpdf = "/qpdf/linux-i386";
                }
                else
                {
                    $dir_qpdf = "/qpdf/linux-amd64";
                }
            }
            elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
            {
                $dir_qpdf = "/qpdf/osx";
            }
            if ($this->pdf_zip == "S")
            {
                $arq_pdf_final = str_replace(".pdf", ".zip", $arq_pdf_out);
            }
            elseif (is_dir($this->Ini->path_third . $dir_qpdf) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf']))
            {
                $arq_pdf_final = $arq_pdf_out;
                $arq_pdf_out   = str_replace(".pdf", "_wk.pdf", $arq_pdf_out);
            }
            $Win_autentication = "";
            if (isset($_SESSION['sc_pdf_usr']) && !empty($_SESSION['sc_pdf_usr']))
            {
                $_SESSION['sc_iis_usr'] = $_SESSION['sc_pdf_usr'];
            }
            if (isset($_SESSION['sc_iis_usr']) && !empty($_SESSION['sc_iis_usr']))
            {
                $Win_autentication .= " --username " . $_SESSION['sc_iis_usr'];
            }
            if (isset($_SESSION['sc_pdf_pw']) && !empty($_SESSION['sc_pdf_pw']))
            {
                $_SESSION['sc_iis_pw'] = $_SESSION['sc_pdf_pw'];
            }
            if (isset($_SESSION['sc_iis_pw']) && !empty($_SESSION['sc_iis_pw']))
            {
                $Win_autentication .= " --password " . $_SESSION['sc_iis_pw'];
            }
            if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
            {
                chdir($this->Ini->path_third . "/wkhtmltopdf/win");
                $str_execcmd2 = 'wkhtmltopdf ' . $str_pd4ml . $Win_autentication . ' --header-right "[page]"';
            }
            elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
            {
                if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                {
                    if (FALSE !== strpos(php_uname(), 'Debian 4.19')) 
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/buster");
                    }
                    elseif (FALSE !== strpos(php_uname(), 'Debian 4.9')) 
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/stretch");
                    }
                    else
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/linux-i386");
                    }
                    $str_execcmd2 = './wkhtmltopdf-i386 ' . $str_pd4ml . $Win_autentication . ' --header-right "[page]"';
                }
                else
                {
                    if (FALSE !== strpos(php_uname(), 'Debian 4.19')) 
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/buster");
                    }
                    elseif (FALSE !== strpos(php_uname(), 'Debian 4.9')) 
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/stretch");
                    }
                    elseif (FALSE !== strpos(php_uname(), '.el8.')) 
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/centos8");
                    }
                    else
                    {
                        chdir($this->Ini->path_third . "/wkhtmltopdf/linux-amd64");
                    }
                    $str_execcmd2 = './wkhtmltopdf-amd64 ' . $str_pd4ml . $Win_autentication . ' --header-right "[page]"';
                }
            }
            elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
            {
                chdir($this->Ini->path_third . "/wkhtmltopdf/osx/Contents/MacOS");
                $str_execcmd2 = './wkhtmltopdf ' . $str_pd4ml . $Win_autentication . ' --header-right "[page]"';
            }

            if (!isset($_SESSION['scriptcase']['phantomjs_charts']) || !$_SESSION['scriptcase']['phantomjs_charts'])
            {
                $str_execcmd2 .= ' --javascript-delay ' . 2000;
            }

            $str_execcmd2 .= ' ' . $arq_pdf_in . ' ' . $arq_pdf_out;

            $arr_execcmd = array();
            $str_execcmd = $str_execcmd2;
            exec($str_execcmd2);
            $str_cmd_qpdf = "";
            $str_zip      = "";
            if ($this->pdf_zip == "S")
            {
                $pdf_pass = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf'] : "";
                $opt_pass = (!empty($pdf_pass)) ? " -p" : "";
                if (is_file($arq_pdf_final)) {
                    unlink($arq_pdf_final);
                }
                if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                {
                    chdir($this->Ini->path_third . "/zip/windows");
                    $str_zip = "zip.exe" . strtoupper($opt_pass) . " -j " . $pdf_pass . " " . $arq_pdf_final . " " . $arq_pdf_out;
                }
                elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                {
                      if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                      {
                          chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                      }
                      else
                      {
                          chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                      }
                      $str_zip = "./7za" . $opt_pass . $pdf_pass . " a " . $arq_pdf_final . " " . $arq_pdf_out;
                }
                elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                {
                    chdir($this->Ini->path_third . "/zip/mac/bin");
                    $str_zip = "./7za" . $opt_pass . $pdf_pass . " a " . $arq_pdf_final . " " . $arq_pdf_out;
                }
                if (!empty($str_zip)) {
                    exec($str_zip);
                }
                if (is_file($arq_pdf_final)) 
                {
                    unlink($arq_pdf_out);
                }
            }
            elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf']))
            {
                if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                {
                    $dir_qpdf = "/qpdf/win/bin";
                    $str_cmd_qpdf = "qpdf.exe ";
                }
                elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                {
                    if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                    {
                        $dir_qpdf = "/qpdf/linux-i386";
                        $str_cmd_qpdf = "./qpdf-linux-x86 ";
                    }
                    else
                    {
                        $dir_qpdf = "/qpdf/linux-amd64";
                        $str_cmd_qpdf = "./qpdf-linux-amd64 ";
                    }
                }
                elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                {
                    $dir_qpdf = "/qpdf/osx";
                    $str_cmd_qpdf = "./qpdf-darwin-x86 ";
                }
                if (is_dir($this->Ini->path_third . $dir_qpdf)) 
                {
                    chdir($this->Ini->path_third . $dir_qpdf);
                    $pdf_pass  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['use_pass_pdf'];
                    $str_cmd_qpdf .= "--encrypt " . $pdf_pass . " " . $pdf_pass . " 256 -- " . $arq_pdf_out . " " . $arq_pdf_final;
                    exec($str_cmd_qpdf);
                    if (is_file($arq_pdf_final)) 
                    {
                        unlink($arq_pdf_out);
                    }
                }
            }
            $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_array_resumo'] = '';
            $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_total_geral']  = '';
            // ----- PDF log
            $fp = @fopen($this->Ini->root . $this->Ini->path_imag_temp . str_replace(array(".pdf",".zip"), array("",""), $nm_arquivo_pdf_base) . '.log', 'w');
            if ($fp)
            {
                @fwrite($fp, $str_execcmd . "\r\n\r\n");
                @fwrite($fp, implode("\r\n", $arr_execcmd));
                @fwrite($fp, $str_cmd_qpdf . "\r\n\r\n");
                @fwrite($fp, $str_zip . "\r\n\r\n");
                @fclose($fp);
            }
            if ($this->Ini->sc_export_ajax)
            {
                $this->Arr_result['file_export']  = NM_charset_to_utf8($nm_arquivo_pdf_serv);
                $this->Arr_result['title_export'] = NM_charset_to_utf8(substr($nm_arquivo_pdf_base, 1));
                $Temp = ob_get_clean();
                $oJson = new Services_JSON();
                echo $oJson->encode($this->Arr_result);
                exit;
            }
            if (in_array(trim($this->Ini->str_lang), $this->Ini->nm_font_ttf) && strtolower($_SESSION['scriptcase']['charset']) != "utf-8")
            { 
               $_SESSION['scriptcase']['charset_html'] = (isset($this->Ini->sc_charset[$_SESSION['scriptcase']['charset']])) ? $this->Ini->sc_charset[$_SESSION['scriptcase']['charset']] : $_SESSION['scriptcase']['charset'];
            }
            if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_det'])
            {
                if (-1 < $this->grid->progress_grid && $this->grid->progress_fp)
                {
                    $this->grid->progress_fp = fopen($this->Ini->root . $this->Ini->path_imag_temp . '/sc_pb_' . session_id() . '.tmp', 'a');
                    if ($this->grid->progress_fp)
                    {
                         $lang_protect = $this->Ini->Nm_lang['lang_pdff_fnsh'];
                         if (!NM_is_utf8($lang_protect))
                         {
                             $lang_protect = sc_convert_encoding($lang_protect, "UTF-8", $_SESSION['scriptcase']['charset']);
                          }
                        grid_resoluciones_pdf_progress_call($this->grid->progress_tot . "_#NM#_" . ($this->grid->progress_now + 1 + $this->grid->progress_pdf) . "_#NM#_" . $lang_protect . "...\n", $this->Ini->Nm_lang);
                        grid_resoluciones_pdf_progress_call("off\n", $this->Ini->Nm_lang);
                        fwrite($this->grid->progress_fp, ($this->grid->progress_now + 1 + $this->grid->progress_pdf) . "_#NM#_" . $lang_protect . "...\n");
                        fwrite($this->grid->progress_fp, "off\n");
                        fclose($this->grid->progress_fp);
                    }
                }
            }
unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_file']);
if (is_file($nm_arquivo_pdf_serv))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_file'] = $nm_arquivo_pdf_serv;
}
$NM_volta  = "volta_grid";
$NM_target = "_parent";
$downloadFileName = "grid_resoluciones.pdf";
if ($this->pdf_zip == 'S') {
    $nm_arquivo_pdf_serv = str_replace('.pdf', '.zip', $nm_arquivo_pdf_serv);
    $nm_arquivo_pdf_url = str_replace('.pdf', '.zip', $nm_arquivo_pdf_url);
    $downloadFileName = str_replace('.pdf', '.zip', $downloadFileName);
}
if (!is_file($nm_arquivo_pdf_serv))
{
?>
  <br><b><?php echo $this->Ini->Nm_lang['lang_pdff_errg']; ?></b></td></tr></table>
<script type="text/javascript">
if (window.parent && typeof window.parent.displayErrorPdf === "function") {
    window.parent.displayErrorPdf("<?php echo $this->Ini->Nm_lang['lang_pdff_errg']; ?>");
}
</script>
<?php
}
else
{
?>
<?php echo $this->Ini->Nm_lang['lang_pdff_file_loct']; ?>
<BR>
<A href="<?php echo $nm_arquivo_pdf_url; ?>" target="_blank" class="scGridPageLink"><B><?php echo $nm_arquivo_pdf_url; ?></B></A>.
<BR>
<?php echo $this->Ini->Nm_lang['lang_pdff_clck_mesg']; ?>
</td></tr></table>
<script type="text/javascript">
if (window.parent && typeof window.parent.updateGeneratedPdfFile === "function") {
    window.parent.updateGeneratedPdfFile("<?php echo $nm_arquivo_pdf_url; ?>");
}
</script>
<?php
    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][md5("newpdf_" . $downloadFileName)][0] = $nm_arquivo_pdf_url;
    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][md5("newpdf_" . $downloadFileName)][1] = $downloadFileName;
}
   echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "sc_b_sai", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<FORM name="F0" method=post action="./" target="<?php echo $NM_target; ?>"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($NM_volta); ?>"> 
</FORM>
</td></tr></table>
</BODY>
</HTML>
<?php
         }
      }
   } 
   function sync_dian() 
   {
      global 
      $nm_apl_dependente;
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'];
      $nm_f_saida = "./";
?>
     <!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
      <html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
      <head>
       <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
?>
        <script type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></script>
        <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></script>
        <script type="text/javascript">
          var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
          var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_close'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
          var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_esc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
        </script>
        <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></script>
        <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
        <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
        <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_grid.css" /> 
        <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_grid<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
      </head>
      <body class="scGridPage">
      <table class="scGridTabela" align="center"><tr><td>
<?php
      $_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  $this->sincronizar_resolucion_dian();
$this->sincronizar_resolucion();


$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off'; 
?>
      </td></tr><tr><td align="center">
      <form name="F4" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value="volta_grid"/>
      <input type=hidden name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page);?>"/>
      <input type=submit name="nmgp_bok" value="<?php echo $this->Ini->Nm_lang['lang_btns_cfrm'] ?>"/>
      </form>
      </td></tr></table>
      </body>
      </html>
<?php
       if (isset($this->redir_modal) && !empty($this->redir_modal))
       {
           echo "<script type=\"text/javascript\">" . $this->redir_modal . "</script>";
           $this->redir_modal = "";
       }
   }
function get_datos_api() {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	 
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
      $this->dat_fel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dat_fel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dat_fel = false;
          $this->dat_fel_erro = $this->Db->ErrorMsg();
      } 
;

	return [
		"path" => $this->dat_fel[0][0], 
		"token" => $this->dat_fel[0][1], 
		"con_prefijo" => $this->dat_fel[0][2],
		"ambiente" => $this->dat_fel[0][3], 
		"amb_nomina" => $this->dat_fel[0][4],
	];
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_observaciones($string_observaciones) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function factura_electonica ($id_factura_new,$id_resulucion, $doc_aux = '', $pie_de_pagina = '') {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
	$this->es_pos_electronico = $obj_resolucion_x["es_pos_electronico"];
	
	if ($this->es_pos_electronico) {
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
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->datos )){
		$data = $this->datos[0];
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
		
		if ($this->es_pos_electronico) {
			 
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
      $this->ds_cajdatos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cajdatos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cajdatos = false;
          $this->ds_cajdatos_erro = $this->Db->ErrorMsg();
      } 
;
			
			$EF["point_sale"] = [
				"box_plate" 	=> !empty($this->ds_cajdatos ) ? $this->ds_cajdatos[0][0] : "N/A",
				"location_box" 	=> !empty($this->ds_cajdatos ) ? $this->ds_cajdatos[0][1] : "N/A",
				"cashier" 		=> !empty($this->ds_cajdatos ) ? $this->ds_cajdatos[0][2] : "N/A",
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
      $this->ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_items = false;
          $this->ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_items )){

		$orderDetails = $this->ds_items ;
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
      $this->ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retencion = false;
          $this->ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;


				foreach($this->ds_retencion  as $retes){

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

				$tot_base =(int)($retefue_x/(($this->dsret[0][0]/100))); 
				$prx_rete = $this->dsret[0][0];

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


			$tot_base =(int)($reteiva_x/(($this->dsret1[0][0]/100))); 
			$prx_rete = $this->dsret1[0][0];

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
      $this->ds_surica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_surica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_surica = false;
          $this->ds_surica_erro = $this->Db->ErrorMsg();
      } 
;

			$id_reteica=$this->ds_surica[0][0];

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where sw_reteica = 1 and municipio=$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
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
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->ds_retica )){
				$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
				$prx_rete = $this->ds_retica[0][0];
			}else{
				 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
				tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
				$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
				$prx_rete = $this->ds_retica[0][0]*10;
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
      $this->ds_monetary_totals = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_monetary_totals[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_monetary_totals = false;
          $this->ds_monetary_totals_erro = $this->Db->ErrorMsg();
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

		if (!empty($this->ds_monetary_totals )) {
			$total_iva = $this->ds_monetary_totals[0][0];
			$total_inc = $this->ds_monetary_totals[0][2];
			$total_otros_impuestos = $this->ds_monetary_totals[0][3];
			$total_regalo = $this->ds_monetary_totals[0][4];

			$line_extension_amount = $this->ds_monetary_totals[0][1];	
			$tax_exclusive_amount = $this->ds_monetary_totals[0][5]; 		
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
		
		if ($this->es_pos_electronico) {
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
      $this->clival = array();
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

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		if($tipo_venta_x == 2){
			$EF["due_date"] = $fecha_ven_x;
			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 2,
				"payment_method_id" => 30,
				"payment_due_date" 	=> $fecha_ven_x, 
				"duration_measure" 	=> $this->clival[0][9] 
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
      $this->ds_pago = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_pago[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pago = false;
          $this->ds_pago_erro = $this->Db->ErrorMsg();
      } 
;

			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 1,
				"payment_method_id" => $this->ds_pago[0][0]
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
			
			if ($this->es_pos_electronico) {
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_tributos($tributo) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_credito_electonica ($id_dev_new, $tipo_operacion_x = 13, $es_pos_electox = 0) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->datos )){
		$data = $this->datos[0];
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
      $this->v_saldo = array();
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
                        $this->v_saldo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->v_saldo = false;
          $this->v_saldo_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->v_saldo )){
			if($vlr_neto_fta < $this->v_saldo[0][0]){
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
      $this->ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aux = false;
          $this->ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $this->ds_aux[0][0];
		$this->consecutivo = str_replace($prefijox,'',$factura_doc_x);
		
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
      $this->ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_items = false;
          $this->ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_items )){

		$orderDetails = $this->ds_items ;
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

		$EF["number"] = $this->consecutivo;
		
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
      $this->clival = array();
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

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_debito_electonica ($id_deb_new){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
	$this->consecutivo = '';

	 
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
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->datos )){
		$data = $this->datos[0];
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
      $this->ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aux = false;
          $this->ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $this->ds_aux[0][0];
		$this->consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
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
	if(!empty($this->clival )){

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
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
      $this->detalles = array();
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
                        $this->detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detalles = false;
          $this->detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->detalles )){

		$orderDetails = $this->detalles ;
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
      $this->dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dats = false;
          $this->dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $this->dats[0][1];
			$prx_iva		= ($this->dats[0][3]);
			$prx_otro 		= ($this->dats[0][4]);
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
				"code" 						=> strval($this->dats[0][0]),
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

		$EF["number"] = $this->consecutivo;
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_credito_directa_electonica ($id_cre_new){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
	$this->consecutivo = '';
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
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->datos )){
		$data = $this->datos[0];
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
      $this->ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aux = false;
          $this->ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $this->ds_aux[0][0];
		$this->consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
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
	if(!empty($this->clival )){

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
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
      $this->detalles = array();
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
                        $this->detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detalles = false;
          $this->detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->detalles )){

		$orderDetails = $this->detalles ;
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
      $this->dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dats = false;
          $this->dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $this->dats[0][1];
			$prx_iva		= ($this->dats[0][3]);
			$prx_otro 		= ($this->dats[0][4]);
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
				"code" 						=> strval($this->dats[0][0]),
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function documento_soporte_x($idcausa, $provee, $id_resulucion){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
      $this->ds_maest = array();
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
                        $this->ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_maest = false;
          $this->ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_maest )){
		$mae_causa  = $this->ds_maest[0];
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
      $this->ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_items = false;
          $this->ds_items_erro = $this->Db->ErrorMsg();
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

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cta = array();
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
                        $this->ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cta = false;
          $this->ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($this->ds_cta )) ? $this->ds_cta[0][0] : 1;
		$termino_pago = 0;

		if(!empty($this->ds_cliente )){

			$datacli= $this->ds_cliente[0];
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

		$orderDetails = $this->ds_items ;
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
      $this->ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retencion = false;
          $this->ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($this->ds_retencion  as $retes){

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

				$tot_base =(int)($retefue_x/(($this->dsret[0][0]/100))); 
				$prx_rete = $this->dsret[0][0];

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

			$tot_base =(int)($reteiva_x/(($this->dsret1[0][0]/100))); 
			$prx_rete = $this->dsret1[0][0];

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
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
			$prx_rete = $this->ds_retica[0][0]*10;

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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_doc_soporte_x($id_nota, $prov_nota, $idresulucion){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
      $this->ds_maest = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_maest = false;
          $this->ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_maest )){
		$mae_causa  = $this->ds_maest[0];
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
      $this->ds_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_detalle = false;
          $this->ds_detalle_erro = $this->Db->ErrorMsg();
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
      $this->ds_provee = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_provee[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_provee = false;
          $this->ds_provee_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cta = array();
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
                        $this->ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cta = false;
          $this->ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($this->ds_cta )) ? $this->ds_cta[0][0] : 1;

		if(!empty($this->ds_provee )){

			$datacli= $this->ds_provee[0];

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

		$detalle = $this->ds_detalle ;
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
      $this->ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retencion = false;
          $this->ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($this->ds_retencion  as $retes){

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

				$tot_base =(int)($retefue_x/(($this->dsret[0][0]/100))); 
				$prx_rete = $this->dsret[0][0];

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

			$tot_base =(int)($reteiva_x/(($this->dsret1[0][0]/100))); 
			$prx_rete = $this->dsret1[0][0];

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
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
			$prx_rete = $this->ds_retica[0][0]*10;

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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function enviar_documento($datax, $factura_x, $new_id, $cliente_idx, $tipox, $doc_aux = ''){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

	$curl_x = curl_init();

	curl_setopt_array($curl_x, array(
		CURLOPT_URL => $path_url.'/ubl2.1/' . $tipo_doc,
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function reenviar_documento($id_doc){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];
	$tipo_doc = '';

	 
      $nm_select = "SELECT tipo, cufe_cude, datos, client FROM factura_dian WHERE id=$id_doc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datosx = array();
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
                        $this->datosx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datosx = false;
          $this->datosx_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->datosx )){
		$datax = $this->datosx[0];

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

					if ($datax[0] < 4 && isset($response["payload"]["customer"])) {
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function crear_resolucion($tipo_doc_x, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function update_resolucion($id_api, $tipo_docx, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function sincronizar_resolucion(){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function sincronizar_resolucion_dian(){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

			$this->consecutivo = $desde - 1;

			$text_rsl = "RESOLUCION DIAN #".$num_resoln." DEL $fec_ini RANGO DEL $prefijo_x $desde AL $prefijo_x $hasta";
			if($fec_ini != '0001-01-01'){
				switch($value['type_document_id']){
					case 1:
						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (5,6,99)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '99', '$this->consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx',TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '8', '$this->consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx', TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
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
      $this->data_rsl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->data_rsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->data_rsl = false;
          $this->data_rsl_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($this->data_rsl )) {
		foreach($this->data_rsl  as $aux_vlr) {
			$this->crear_resolucion($aux_vlr[0], $aux_vlr[1], $aux_vlr[2], $aux_vlr[3], '', $aux_vlr[4], $aux_vlr[5]);
		}
	} else {
		$this->sincronizar_resolucion();
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function estado_documento($cufe, $tipo_aux){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function estado_documento_x($cufex){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function documento_download($cufe, $tipo_aux){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_factura_adjuntos($factura_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	 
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
      $this->ds_factura_caja_adicionales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_factura_caja_adicionales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_factura_caja_adicionales = false;
          $this->ds_factura_caja_adicionales_erro = $this->Db->ErrorMsg();
      } 
;

	if (empty($this->ds_factura_caja_adicionales ) && empty($this->ds_factura_caja_adicionales[0][0])) return [];

	$adicionales = json_decode($this->ds_factura_caja_adicionales[0][0], true);

	return !empty($adicionales['archivos']) ? $adicionales['archivos'] : [];
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function comprimir_adjuntos($factura_documento_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function usar_pdf_proveedor($documento_id, $documento_tipo) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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
      $this->ds_fta_factura_caja = array();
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
                        $this->ds_fta_factura_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fta_factura_caja = false;
          $this->ds_fta_factura_caja_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($this->ds_fta_factura_caja ) ? $this->ds_fta_factura_caja[0][0] : 0;

		case 2:

			$nota_directa = 0;

			 
      $nm_select = "SELECT fd.nota_directa FROM factura_dian fd WHERE fd.tipo = '$documento_tipo' AND 
					fd.fta = '$documento_id';
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nota_credito_directa = array();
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
                        $this->ds_nota_credito_directa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nota_credito_directa = false;
          $this->ds_nota_credito_directa_erro = $this->Db->ErrorMsg();
      } 
;

			if(!empty($this->ds_nota_credito_directa )){
				$nota_directa = $this->ds_nota_credito_directa[0][0];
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
      $this->ds_devol = array();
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
                        $this->ds_devol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_devol = false;
          $this->ds_devol_erro = $this->Db->ErrorMsg();
      } 
;
				return !empty($this->ds_devol ) ? $this->ds_devol[0][0] : 0;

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
      $this->ds_not_credito_dir = array();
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
                        $this->ds_not_credito_dir[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_not_credito_dir = false;
          $this->ds_not_credito_dir_erro = $this->Db->ErrorMsg();
      } 
;

				return !empty($this->ds_not_credito_dir ) ? $this->ds_not_credito_dir[0][0] : 0;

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
      $this->ds_ndebito_client = array();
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
                        $this->ds_ndebito_client[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ndebito_client = false;
          $this->ds_ndebito_client_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($this->ds_ndebito_client ) ? $this->ds_ndebito_client[0][0] : 0;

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
      $this->ds_docsoporte = array();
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
                        $this->ds_docsoporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_docsoporte = false;
          $this->ds_docsoporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($this->ds_docsoporte ) ? $this->ds_docsoporte[0][0] : 0;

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
      $this->ds_nota_doc_soporte = array();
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
                        $this->ds_nota_doc_soporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nota_doc_soporte = false;
          $this->ds_nota_doc_soporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($this->ds_nota_doc_soporte ) ? $this->ds_nota_doc_soporte[0][0] : 0;
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function generar_pdf_base64($documento_id, $documento_tipo, $respuesta) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function envio_correo($cufe, $correo, $documento_tipo = 0, $documento_id = 0, $respuesta=[]) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  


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


$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function type_identifity($num){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function type_operations($text){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function impuesto_otro_articulox($productoart){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  	
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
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
                        $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	$resultt = [];
	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc"] = ($this->ds_ivart[0][0]/100);
		$resultt["diner"] = $this->ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $this->ds_ivart[0][2];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function otros_impuestos_compras_x($art){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  	

	 
      $nm_select = "SELECT a.inc_porcentaje, a.inc_valor, 0 as p, a.sobretasa, 
	if(FIND_IN_SET('3',replace(g.impuestos_compra,';',',')) > 0, 1 , 0),
	if(FIND_IN_SET('4',replace(g.impuestos_compra,';',',')) > 0, 1 , 0) 
	FROM articulo a join grupo g ON (g.idgrupo=a.grupo)
	WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->imp_x = array();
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
                        $this->imp_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->imp_x = false;
          $this->imp_x_erro = $this->Db->ErrorMsg();
      } 
;

	$ret_imp = $this->imp_x[0][4];
	$ret_sob = $this->imp_x[0][5];

	$datoxx = [];
	if(!empty ($this->imp_x )){
		$datoxx["porcc"] 	= ($this->imp_x[0][0]/100)*$ret_imp;
		$datoxx["diner"] 	= $this->imp_x[0][1]*$ret_imp;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= $this->imp_x[0][3]*$ret_sob;
	}else{
		$datoxx["porcc"] 	= 0;
		$datoxx["diner"] 	= 0;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= 0;
	}

	return $datoxx;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function digito_verificacionx($nit){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function get_resolucion_x($id){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_resolid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_resolid = false;
          $this->ds_resolid_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_resolid )){

		$conse_actual = $this->ds_resolid[0][5];
		$conse_fin = $this->ds_resolid[0][7];
		$fecha_act = date("Y-m-d");
		$fecha_ven_xce = $this->ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_ven_xce) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual >= $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["fecha_exp"] = $this->ds_resolid[0][16];
		$result_res["fecha_ven"] = $fecha_ven_xce;
		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $this->ds_resolid[0][6];
		$result_res["conse_final"] = $this->ds_resolid[0][7];
		$result_res["prefijo"] = $this->ds_resolid[0][2];
		$result_res["centro_costo"] = $this->ds_resolid[0][1];
		$result_res["observacion"] = $this->ds_resolid[0][9];
		$result_res["resolucion"] = $this->ds_resolid[0][3]." de ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][6]." a ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][7];
		$result_res["electronica"] = $this->ds_resolid[0][12];
		$result_res["numero"] = $this->ds_resolid[0][13];
		$result_res["id_cloud"] = $this->ds_resolid[0][19];
		$result_res["es_pos_electronico"] = $this->ds_resolid[0][20];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function verificar_documento($factura_dian_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$status = false;

	 
      $nm_select = "SELECT factura FROM factura_dian WHERE id=$factura_dian_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verificar = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_verificar[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verificar = false;
          $this->ds_verificar_erro = $this->Db->ErrorMsg();
      } 
;

	$value_fact = !empty($this->ds_verificar ) ? $this->ds_verificar[0][0] : '';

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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getCountry($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getDepartment($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getMunicipality($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getTypeWorker($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getValueFromArray($data, $key, $value) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	foreach ($data as $item) {
		if ($item[$key] === $value) {
			return $item;
		}
	}
	return null;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getAPICloudConfiguracion() {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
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
      $this->ds_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_config = false;
          $this->ds_config_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (empty($this->ds_config )) return [];
	
	$decode_data = json_decode($this->ds_config[0][0], true);
	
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
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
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
  function close_emb()
  {
      if ($this->Db)
      {
          $this->Db->Close(); 
      }
  }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode("_VLS_", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          $tmp_cmd = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_fast'] = "";
          if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'])) 
          {
              $tmp_cmd = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig']; 
          }
          if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'])) 
          {
              if (!empty($tmp_cmd)) 
              {
                  $tmp_cmd .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] . ")"; 
              }
              else
              {
                  $tmp_cmd = " where (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] . ")"; 
              }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] = $tmp_cmd;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search']);
          return;
      }
      $comando = "";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($data_search))
      {
          $data_search = NM_conv_charset($data_search, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
      $sv_data = $data_search;
      foreach ($fields as $field) {
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "id_factp", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_idcentrocosto($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "idcentrocosto", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "prefijo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "resolucion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_movimiento($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "movimiento", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "consecutivo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_inicial", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_final", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "observacion", $arg_search, $data_search);
          }
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_fast'] = $comando;
      $tmp_cmd = "";
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'])) 
      {
          $tmp_cmd = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig']; 
      }
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'])) 
      {
          if (!empty($tmp_cmd)) 
          {
              $tmp_cmd .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] . ")"; 
          }
          else
          {
              $tmp_cmd = " where (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] . ")"; 
          }
      }
      if (!empty($tmp_cmd)) 
      {
          $comando = $tmp_cmd . " and (" . $comando . ")"; 
      }
      else
      {
          $comando = " where (" . $comando . ")"; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][0] = $in_fields;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][2] = $sv_data;
   }
   function SC_monta_condicao(&$comando, $nome, $condicao, $campo, $tp_campo="")
   {
      $nm_aspas   = "'";
      $nm_aspas1  = "'";
      $nm_numeric = array();
      $Nm_datas   = array();
      $nm_esp_postgres = array();
      $campo_join = strtolower(str_replace(".", "_", $nome));
      $nm_ini_lower = "";
      $nm_fim_lower = "";
      $nm_numeric[] = "id_factp";$nm_numeric[] = "idcentrocosto";$nm_numeric[] = "res_electronica";$nm_numeric[] = "es_pos_electronico";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['decimal_db'] == ".")
         {
             $nm_aspas  = "";
             $nm_aspas1 = "";
         }
         if (is_array($campo))
         {
             foreach ($campo as $Ind => $Cmp)
             {
                if (!is_numeric($Cmp))
                {
                    return;
                }
                if ($Cmp == "")
                {
                    $campo[$Ind] = 0;
                }
             }
         }
         else
         {
             if (!is_numeric($campo))
             {
                 return;
             }
             if ($campo == "")
             {
                $campo = 0;
             }
         }
      }
      if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
      {
          $nome      = "CAST ($nome AS TEXT)";
          $nm_aspas  = "'";
          $nm_aspas1 = "'";
      }
      if (in_array($campo_join, $nm_esp_postgres) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      {
          $nome      = "CAST ($nome AS TEXT)";
          $nm_aspas  = "'";
          $nm_aspas1 = "'";
      }
      if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
      {
          $nome      = "CAST ($nome AS VARCHAR)";
          $nm_aspas  = "'";
          $nm_aspas1 = "'";
      }
      if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
      {
          $nome      = "CAST ($nome AS VARCHAR(255))";
          $nm_aspas  = "'";
          $nm_aspas1 = "'";
      }
      $Nm_datas['fecha_vence'] = "date";
      if (isset($Nm_datas[$nome]))
      {
          for ($x = 0; $x < strlen($campo); $x++)
          {
              $tst = substr($campo, $x, 1);
              if (!is_numeric($tst) && ($tst != "-" && $tst != ":" && $tst != " "))
              {
                  return;
              }
          }
      }
      if (isset($Nm_datas[$campo_join]) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      {
         $nm_aspas  = "#";
         $nm_aspas1 = "#";
      }
      if (isset($Nm_datas[$campo_join]) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date']))
      {
          $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date'];
          $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date1'];
      }
      if (isset($Nm_datas[$campo_join]) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP" || strtoupper($condicao) == "DF"))
      {
          if (strtoupper($condicao) == "DF")
          {
              $condicao = "NP";
          }
          if (($Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $nome = "to_char (" . $nome . ", 'YYYY-MM-DD hh24:mi:ss')";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $nome = "to_char (" . $nome . ", 'YYYY-MM-DD')";
          }
          elseif ($Nm_datas[$campo_join] == "time" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $nome = "to_char (" . $nome . ", 'hh24:mi:ss')";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $nome = "convert(char(10)," . $nome . ",121)";
          }
          elseif (($Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $nome = "convert(char(19)," . $nome . ",121)";
          }
          elseif (($Nm_datas[$campo_join] == "times" || $Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $nome  = "TO_DATE(TO_CHAR(" . $nome . ", 'yyyy-mm-dd hh24:mi:ss'), 'yyyy-mm-dd hh24:mi:ss')";
          }
          elseif ($Nm_datas[$campo_join] == "datetime" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $nome = "EXTEND(" . $nome . ", YEAR TO FRACTION)";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $nome = "EXTEND(" . $nome . ", YEAR TO DAY)";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
          {
              $nome = "to_char (" . $nome . ", 'YYYY-MM-DD')";
          }
          elseif (($Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
          {
              $nome = "to_char (" . $nome . ", 'YYYY-MM-DD hh24:mi:ss')";
          }
      }
         $comando .= (!empty($comando) ? " or " : "");
         if (is_array($campo))
         {
             $prep = "";
             foreach ($campo as $Ind => $Cmp)
             {
                 $prep .= (!empty($prep)) ? "," : "";
                 $Cmp   = substr($this->Db->qstr($Cmp), 1, -1);
                 $prep .= $nm_ini_lower . $nm_aspas . $Cmp . $nm_aspas1 . $nm_fim_lower;
             }
             $prep .= (empty($prep)) ? $nm_aspas . $nm_aspas1 : "";
             $comando .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $prep . ")";
             return;
         }
         $campo  = substr($this->Db->qstr($campo), 1, -1);
         $cond_tst = strtoupper($condicao);
         if ($cond_tst == "II" || $cond_tst == "QP" || $cond_tst == "NP")
         {
             if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && $this->NM_case_insensitive)
             {
                 $op_like      = " ilike ";
                 $nm_ini_lower = "";
                 $nm_fim_lower = "";
             }
             else
             {
                 $op_like = " like ";
             }
         }
         switch ($cond_tst)
         {
            case "EQ":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " = " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "II":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_like . $nm_ini_lower . "'" . $campo . "%'" . $nm_fim_lower;
            break;
            case "QP":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_like . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
            break;
            case "NP":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower ." not" . $op_like . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
            break;
            case "DF":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "GT":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " > " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "GE":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " >= " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "LT":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " < " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "LE":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <= " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
         }
   }
   function SC_lookup_idcentrocosto($condicao, $campo)
   {
       $result     = array();
       $campo_orig = $campo;
       $campo      = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT razonsocial, codigoempresa FROM centrocostos WHERE (razonsocial LIKE '%$campo%')" ; 
       if ($condicao == "ii")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "LIKE '$campo%'", $nm_comando);
       }
       if ($condicao == "df" || $condicao == "np")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "NOT LIKE '%$campo%'", $nm_comando);
       }
       if ($condicao == "gt")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "> '$campo'", $nm_comando);
       }
       if ($condicao == "ge")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", ">= '$campo'", $nm_comando);
       }
       if ($condicao == "lt")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "< '$campo'", $nm_comando);
       }
       if ($condicao == "le")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "<= '$campo'", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           while (!$rx->EOF) 
           { 
               $chave = (isset($rx->fields[1])) ? $rx->fields[1] : $rx->fields[0];
               $label = $rx->fields[0];
               if ($condicao == "eq" && $campo == $label)
               {
                   $result[] = $chave;
               }
               if ($condicao == "ii" && $campo == substr($label, 0, strlen($campo)))
               {
                   $result[] = $chave;
               }
               if ($condicao == "qp" && strstr($label, $campo))
               {
                   $result[] = $chave;
               }
               if ($condicao == "np" && !strstr($label, $campo))
               {
                   $result[] = $chave;
               }
               if ($condicao == "df" && $campo != $label)
               {
                   $result[] = $chave;
               }
               if ($condicao == "gt" && $label > $campo )
               {
                   $result[] = $chave;
               }
               if ($condicao == "ge" && $label >= $campo)
               {
                   $result[] = $chave;
               }
               if ($condicao == "lt" && $label < $campo)
               {
                   $result[] = $chave;
               }
               if ($condicao == "le" && $label <= $campo)
               {
                   $result[] = $chave;
               }
               $rx->MoveNext() ;
           }  
           return $result;
       }  
       elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
       { 
           $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
           exit; 
       } 
   }
   function SC_lookup_movimiento($condicao, $campo)
   {
       $data_look = array();
       $data_look['5'] = "VENTA CONTADO";
       $data_look['6'] = "VENTA CREDITO";
       $data_look['99'] = "AMBAS VENTAS";
       $data_look['3'] = "NOTA CREDITO";
       $data_look['4'] = "NOTA DEDITO";
       $data_look['7'] = "CONTINGENCIA";
       $data_look['8'] = "DOC. EQUIVALENTE COMPRA";
       $data_look['9'] = "EVENTOS RECEPCION";
       $data_look['10'] = "NOTA AJUSTE DOC. SOPORTE ";
       $result = array();
       foreach ($data_look as $chave => $label) 
       {
           if ($condicao == "eq" && $campo == $label)
           {
               $result[] = $chave;
           }
           if ($condicao == "ii" && $campo == substr($label, 0, strlen($campo)))
           {
               $result[] = $chave;
           }
           if ($condicao == "qp" && strstr($label, $campo))
           {
               $result[] = $chave;
           }
           if ($condicao == "np" && !strstr($label, $campo))
           {
               $result[] = $chave;
           }
           if ($condicao == "df" && $campo != $label)
           {
               $result[] = $chave;
           }
           if ($condicao == "gt" && $label > $campo )
           {
               $result[] = $chave;
           }
           if ($condicao == "ge" && $label >= $campo)
            {
               $result[] = $chave;
           }
           if ($condicao == "lt" && $label < $campo)
           {
               $result[] = $chave;
           }
           if ($condicao == "le" && $label <= $campo)
           {
               $result[] = $chave;
           }
          
       }
       return $result;
   }
  function html_doc_word($nm_arquivo_doc_word, $nmgp_password)
  {
      global $nm_url_saida;
      $Word_password = "";
      if ($this->Ini->Export_zip || $Word_password != "")
      { 
          $Parm_pass  = ($Word_password != "") ? " -p" : "";
          $Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'], ".");
          if ($Pos !== false) {
              $Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'], 0, $Pos);
          }
          $Arq_zip .= ".zip";
          $Arq_doc = $nm_arquivo_doc_word;
          $Pos = strrpos($nm_arquivo_doc_word, ".");
          if ($Pos !== false) {
              $Arq_doc = substr($nm_arquivo_doc_word, 0, $Pos);
          }
          $Arq_doc  .= ".zip";
          $Zip_f     = (FALSE !== strpos($Arq_zip, ' ')) ? " \"" . $Arq_zip . "\"" :  $Arq_zip;
          $Arq_input = (FALSE !== strpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'], ' ')) ? " \"" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'] . "\"" :  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'];
           if (is_file($Arq_zip)) {
               unlink($Arq_zip);
           }
           $str_zip = "";
           if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
           {
               chdir($this->Ini->path_third . "/zip/windows");
               $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $Word_password . " " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
           {
                if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                {
                    chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                }
                else
                {
                    chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                }
               $str_zip = "./7za " . $Parm_pass . $Word_password . " a " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
           {
               chdir($this->Ini->path_third . "/zip/mac/bin");
               $str_zip = "./7za " . $Parm_pass . $Word_password . " a " . $Zip_f . " " . $Arq_input;
           }
           if (!empty($str_zip)) {
               exec($str_zip);
           }
           // ----- ZIP log
           $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'w');
           if ($fp)
           {
               @fwrite($fp, $str_zip . "\r\n\r\n");
               @fclose($fp);
           }
           foreach ($this->Ini->Img_export_zip as $cada_img_zip)
           {
              $str_zip      = "";
              $cada_img_zip = '"' . $cada_img_zip . '"';
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $Word_password . " " . $Zip_f . " " . $cada_img_zip;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
              {
                  $str_zip = "./7za " . $Parm_pass . $Word_password . " a " . $Zip_f . " " . $cada_img_zip;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  $str_zip = "./7za " . $Parm_pass . $Word_password . " a " . $Zip_f . " " . $cada_img_zip;
              }
              if (!empty($str_zip)) {
                  exec($str_zip);
              }
              // ----- ZIP log
               $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
              if ($fp)
              {
                  @fwrite($fp, $str_zip . "\r\n\r\n");
                  @fclose($fp);
              }
           }
           if (is_file($Arq_zip)) {
               unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file']);
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file'] = $Arq_zip;
               $nm_arquivo_doc_word = $Arq_doc;
          } 
      } 
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_file']);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($nm_arquivo_doc_word);
          $Temp = ob_get_clean();
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      if (strpos(" " . $this->Ini->SC_module_export, "grid") !== false || strpos(" " . $this->Ini->SC_module_export, "resume") !== false)
      {
          $path_doc_md5 = md5($this->Ini->path_imag_temp . $nm_arquivo_doc_word);
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][$path_doc_md5][0] = $this->Ini->path_imag_temp . $nm_arquivo_doc_word;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][$path_doc_md5][1] = substr($nm_arquivo_doc_word, 1);
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
              $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
          }
          $this->pb->setProgressbarMessage($Mens_bar);
          $this->pb->setDownloadLink($this->Ini->path_imag_temp . $nm_arquivo_doc_word);
          $this->pb->setDownloadMd5($path_doc_md5);
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($this->ret_word);
          $this->pb->completed();
          return;
      }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Resoluciones de facturación :: Doc</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
$path_doc_md5 = md5($this->Ini->path_imag_temp . $nm_arquivo_doc_word);
$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][$path_doc_md5][0] = $this->Ini->path_imag_temp . $nm_arquivo_doc_word;
$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][$path_doc_md5][1] = substr($nm_arquivo_doc_word, 1);
?>
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/font-awesome/css/all.min.css" type="text/css" media="screen" />
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">WORD</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . $nm_arquivo_doc_word ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_resoluciones_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_resoluciones"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($this->ret_word) ?>"> 
</FORM> 
</BODY>
</HTML>
<?php
  }
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      global $nm_url_saida;
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Arq_zip   = $Arq_base;
          $Pos = strrpos($Arq_base, ".");
          if ($Pos !== false) {
              $Arq_zip = substr($Arq_base, 0, $Pos);
          }
          $Arq_zip .= ".zip";
          $Arq_htm  = $nm_arquivo_html;
          $Pos = strrpos($nm_arquivo_html, ".");
          if ($Pos !== false) {
              $Arq_htm = substr($nm_arquivo_html, 0, $Pos);
          }
          $Arq_htm  .= ".zip";
          $Zip_f     = (FALSE !== strpos($Arq_zip, ' ')) ? " \"" . $Arq_zip . "\"" :  $Arq_zip;
          $Arq_input = (FALSE !== strpos($Arq_base, ' ')) ? " \"" . $Arq_base . "\"" :  $Arq_base;
           if (is_file($Arq_zip)) {
               unlink($Arq_zip);
           }
           $str_zip = "";
           if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
           {
               chdir($this->Ini->path_third . "/zip/windows");
               $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $Html_password . " " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
           {
                if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                {
                    chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                }
                else
                {
                    chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                }
               $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
           {
               chdir($this->Ini->path_third . "/zip/mac/bin");
               $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $Arq_input;
           }
           if (!empty($str_zip)) {
               exec($str_zip);
           }
           // ----- ZIP log
           $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'w');
           if ($fp)
           {
               @fwrite($fp, $str_zip . "\r\n\r\n");
               @fclose($fp);
           }
           $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/" . $this->Ini->Label_sort;
           $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/" . $this->Ini->Label_sort_desc;
           $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/" . $this->Ini->Label_sort_asc;
           $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/" . $this->Ini->Label_summary_sort_desc;
           $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/" . $this->Ini->Label_summary_sort_asc;
           foreach ($this->Ini->Img_export_zip as $cada_img_zip)
           {
               $str_zip      = "";
              $cada_img_zip = '"' . $cada_img_zip . '"';
               if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
               {
                   $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $Html_password . " " . $Zip_f . " " . $cada_img_zip;
               }
               elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
               {
                   $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $cada_img_zip;
               }
               elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
               {
                   $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $cada_img_zip;
               }
               if (!empty($str_zip)) {
                   exec($str_zip);
               }
               // ----- ZIP log
               $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
               if ($fp)
               {
                   @fwrite($fp, $str_zip . "\r\n\r\n");
                   @fclose($fp);
               }
           }
           if (is_file($Arq_zip)) {
               unlink($Arq_base);
               $nm_arquivo_html = $Arq_htm;
           } 
          $path_doc_md5 = md5($this->Ini->path_imag_temp . $nm_arquivo_html);
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][$path_doc_md5][0] = $this->Ini->path_imag_temp . $nm_arquivo_html;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones'][$path_doc_md5][1] = substr($nm_arquivo_html, 1);
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
              $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
          }
          $this->pb->setProgressbarMessage($Mens_bar);
          $this->pb->setDownloadLink($this->Ini->path_imag_temp . $nm_arquivo_html);
          $this->pb->setDownloadMd5($path_doc_md5);
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($this->ret_print);
          $this->pb->completed();
          return;
  }
} 
// 
//======= =========================
   if (isset($_SESSION['scriptcase']['grid_resoluciones']['sc_process_barr'])) {
       return;
   }
   if (!function_exists("NM_is_utf8"))
   {
       include_once("../_lib/lib/php/nm_utf8.php");
   }
   if (!function_exists("SC_dir_app_ini"))
   {
       include_once("../_lib/lib/php/nm_ctrl_app_name.php");
   }
   SC_dir_app_ini('gestion_erp');
   $_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
   $sc_conv_var = array();
   $Sc_lig_md5 = false;
   $Sem_Session = (!isset($_SESSION['sc_session'])) ? true : false;
   $_SESSION['scriptcase']['sem_session'] = false;
   if (!empty($_POST))
   {
       if (isset($_POST['parm']))
       {
           $_POST['parm'] = str_replace("__NM_PLUS__", "+", $_POST['parm']);
           $_POST['parm'] = str_replace("__NM_AMP__", "&", $_POST['parm']);
           $_POST['parm'] = str_replace("__NM_PRC__", "%", $_POST['parm']);
       }
       foreach ($_POST as $nmgp_var => $nmgp_val)
       {
            $nmgp_val = str_replace("__NM_PLUS__", "+", $nmgp_val);
            $nmgp_val = str_replace("__NM_AMP__", "&", $nmgp_val);
            $nmgp_val = str_replace("__NM_PRC__", "%", $nmgp_val);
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
             if ($nmgp_var == "nmgp_parms_where" && substr($nmgp_val, 0, 8) == "@SC_par@")
             {
                 $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
                 if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['LigR_Md5'][$SC_Ind_Val[3]]))
                 {
                     $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['LigR_Md5'][$SC_Ind_Val[3]];
                 }
                 else
                 {
                     $_SESSION['sc_session']['SC_parm_violation'] = true;
                 }
             }
            if (isset($sc_conv_var[$nmgp_var]))
            {
                $nmgp_var = $sc_conv_var[$nmgp_var];
            }
            elseif (isset($sc_conv_var[strtolower($nmgp_var)]))
            {
                $nmgp_var = $sc_conv_var[strtolower($nmgp_var)];
            }
            nm_limpa_str_grid_resoluciones($nmgp_val);
            $nmgp_val = NM_decode_input($nmgp_val);
            nm_protect_num_grid_resoluciones($nmgp_var, $nmgp_val);
            $$nmgp_var = $nmgp_val;
       }
   }
   if (!empty($_GET))
   {
       if (isset($_GET['parm']))
       {
           $_GET['parm'] = str_replace("__NM_PLUS__", "+", $_GET['parm']);
           $_GET['parm'] = str_replace("__NM_AMP__", "&", $_GET['parm']);
           $_GET['parm'] = str_replace("__NM_PRC__", "%", $_GET['parm']);
       }
       foreach ($_GET as $nmgp_var => $nmgp_val)
       {
            $nmgp_val = str_replace("__NM_PLUS__", "+", $nmgp_val);
            $nmgp_val = str_replace("__NM_AMP__", "&", $nmgp_val);
            $nmgp_val = str_replace("__NM_PRC__", "%", $nmgp_val);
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
             if ($nmgp_var == "nmgp_parms_where" && substr($nmgp_val, 0, 8) == "@SC_par@")
             {
                 $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
                 if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['LigR_Md5'][$SC_Ind_Val[3]]))
                 {
                     $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['LigR_Md5'][$SC_Ind_Val[3]];
                 }
                 else
                 {
                     $_SESSION['sc_session']['SC_parm_violation'] = true;
                 }
             }
            if (isset($sc_conv_var[$nmgp_var]))
            {
                $nmgp_var = $sc_conv_var[$nmgp_var];
            }
            elseif (isset($sc_conv_var[strtolower($nmgp_var)]))
            {
                $nmgp_var = $sc_conv_var[strtolower($nmgp_var)];
            }
            nm_limpa_str_grid_resoluciones($nmgp_val);
            $nmgp_val = NM_decode_input($nmgp_val);
            nm_protect_num_grid_resoluciones($nmgp_var, $nmgp_val);
            $$nmgp_var = $nmgp_val;
       }
   }
   if (!isset($_SERVER['HTTP_REFERER']) && !isset($nmgp_parms) && !isset($script_case_init) && !isset($nmgp_start))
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
       elseif (is_file($root . $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "grid_resoluciones") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($nmgp_parms) && $nmgp_parms == "SC_null")
   {
       $nmgp_parms = "";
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
   if (isset($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_pai']))
   {
       $apl_pai = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_pai'];
       if (isset($_SESSION['sc_session'][$script_case_init][$apl_pai]['embutida_filho']))
       {
           foreach ($_SESSION['sc_session'][$script_case_init][$apl_pai]['embutida_filho'] as $init_filho)
           {
               if (isset($_SESSION['sc_session'][$init_filho]['grid_resoluciones']['master_pai']) && $_SESSION['sc_session'][$init_filho]['grid_resoluciones']['master_pai'] == $script_case_init)
               {
                   $script_case_init = $init_filho;
                   break;
               }
           }
       }
   }
   if (isset($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form'] && !isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['master_pai']))
   {
       $SC_init_ant = $script_case_init;
       $script_case_init = rand(2, 10000);
       if (isset($_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_pai']))
       {
           $_SESSION['sc_session'][$SC_init_ant][$_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_pai']]['embutida_filho'][] = $script_case_init;
       }
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['master_pai'] = $SC_init_ant;
   }
   if (isset($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['master_pai']))
   {
       $SC_init_ant = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['master_pai'];
       if (!isset($_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form_parms']))
       {
           $_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form_parms'] = "";
       }
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_parms'] = $_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form_parms'];
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form'] = true;
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_full'] = (isset($_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form_full'])) ? $_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form_full'] : false;
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['reg_start'] = "";
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = "inicio";
       unset($_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form']);
       unset($_SESSION['sc_session'][$SC_init_ant]['grid_resoluciones']['embutida_form_parms']);
   }
   if (isset($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_parms'])) 
   {
       if (!empty($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_parms'])) 
       {
           $nmgp_parms = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_parms'];
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_parms'] = "";
       }
   }
   elseif (isset($script_case_init))
   {
       unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form']);
       unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_full']);
       unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_parms']);
   }
   if (!isset($nmgp_opcao) || !isset($script_case_init) || ((!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']) || !$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']) && $nmgp_opcao != "formphp"))
   { 
       if (!empty($nmgp_parms)) 
       { 
           $nmgp_parms = NM_decode_input($nmgp_parms);
           $nmgp_parms = str_replace("@aspass@", "'", $nmgp_parms);
           $nmgp_parms = str_replace("*scout", "?@?", $nmgp_parms);
           $nmgp_parms = str_replace("*scin", "?#?", $nmgp_parms);
           $todox = str_replace("?#?@?@?", "?#?@ ?@?", $nmgp_parms);
           $todo  = explode("?@?", $todox);
           foreach ($todo as $param)
           {
                $cadapar = explode("?#?", $param);
                if (1 < sizeof($cadapar))
                {
                    if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                    {
                        $cadapar[0] = substr($cadapar[0], 11);
                        $cadapar[1] = $_SESSION[$cadapar[1]];
                    }
                    if (isset($sc_conv_var[$cadapar[0]]))
                    {
                        $cadapar[0] = $sc_conv_var[$cadapar[0]];
                    }
                    elseif (isset($sc_conv_var[strtolower($cadapar[0])]))
                    {
                        $cadapar[0] = $sc_conv_var[strtolower($cadapar[0])];
                    }
                    nm_limpa_str_grid_resoluciones($cadapar[1]);
                    nm_protect_num_grid_resoluciones($cadapar[0], $cadapar[1]);
                    if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                    $Tmp_par   = $cadapar[0];
                    $$Tmp_par = $cadapar[1];
                }
           }
           $NMSC_conf_apl = array();
           if (isset($NMSC_inicial))
           {
               $NMSC_conf_apl['inicial'] = $NMSC_inicial;
           }
           if (isset($NMSC_rows))
           {
               $NMSC_conf_apl['rows'] = $NMSC_rows;
           }
           if (isset($NMSC_cols))
           {
               $NMSC_conf_apl['cols'] = $NMSC_cols;
           }
           if (isset($NMSC_paginacao))
           {
               $NMSC_conf_apl['paginacao'] = $NMSC_paginacao;
           }
           if (isset($NMSC_cab))
           {
               $NMSC_conf_apl['cab'] = $NMSC_cab;
           }
           if (isset($NMSC_nav))
           {
               $NMSC_conf_apl['nav'] = $NMSC_nav;
           }
           if (isset($NM_run_iframe) && $NM_run_iframe == 1) 
           { 
               unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']);
               $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['b_sair'] = false;
           }   
       } 
   } 
   $ini_embutida = "";
   if (isset($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'])
   {
       $nmgp_outra_jan = "";
   }
   if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
   {
       $script_case_init = "";
   }
   if (isset($GLOBALS["script_case_init"]) && !empty($GLOBALS["script_case_init"]))
   {
       $ini_embutida = $GLOBALS["script_case_init"];
        if (!isset($_SESSION['sc_session'][$ini_embutida]['grid_resoluciones']['embutida']))
        { 
           $_SESSION['sc_session'][$ini_embutida]['grid_resoluciones']['embutida'] = false;
        }
        if (!$_SESSION['sc_session'][$ini_embutida]['grid_resoluciones']['embutida'])
        { 
           $script_case_init = $ini_embutida;
        }
   }
   if (isset($_SESSION['scriptcase']['grid_resoluciones']['protect_modal']) && !empty($_SESSION['scriptcase']['grid_resoluciones']['protect_modal']))
   {
       $script_case_init = $_SESSION['scriptcase']['grid_resoluciones']['protect_modal'];
   }
   if (!isset($script_case_init) || empty($script_case_init))
   {
       $script_case_init = rand(2, 10000);
   }
   $salva_emb    = false;
   $salva_iframe = false;
   $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['doc_word'] = false;
   $_SESSION['scriptcase']['saida_word'] = false;
   if (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['skip_charts']))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['skip_charts'] = false;
   }
   if (isset($_REQUEST['sc_create_charts']))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['skip_charts'] = 'N' == $_REQUEST['sc_create_charts'];
   }
   if (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu']);
   }
   if (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']))
   {
       $salva_emb = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'];
       unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']);
   }
   if (isset($nm_run_menu) && $nm_run_menu == 1 && !$salva_emb)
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "grid_resoluciones";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'grid_resoluciones' || $achou)
                {
                    unset($_SESSION['sc_session'][$script_case_init][$nome_apl]);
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
        $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu'] = $salva_iframe;
   }
   $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'] = $salva_emb;

   if (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '/grid_resoluciones/'))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['initialize'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['initialize'] = false;
   }
   if ($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['initialize'])
   {
       unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['tot_geral']);
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['contr_total_geral'] = "NAO";
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($nmgp_opcao) && $nmgp_opcao == "busca" && isset($nmgp_orig_pesq))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['orig_pesq'] = $nmgp_orig_pesq;
   }
   if (!isset($nmgp_opcao) || empty($nmgp_opcao) || $nmgp_opcao == "grid" && (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['b_sair'])))
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['b_sair'] = true;
   }
   $STR_lang    = (isset($_SESSION['scriptcase']['str_lang']) && !empty($_SESSION['scriptcase']['str_lang'])) ? $_SESSION['scriptcase']['str_lang'] : "es";
   if (isset($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['lang'])) {
       $STR_lang = $_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['lang'];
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
   $_SESSION['scriptcase']['charset'] = (isset($Nm_lang['Nm_charset']) && !empty($Nm_lang['Nm_charset'])) ? $Nm_lang['Nm_charset'] : "UTF-8";
   ini_set('default_charset', $_SESSION['scriptcase']['charset']);
   foreach ($Nm_lang as $ind => $dados)
   {
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
      {
          $Nm_lang[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
   }
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'grid_resoluciones')
   {
       $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/grid_resoluciones_erro.php");
   }
   $salva_tp_saida  = (isset($_SESSION['scriptcase']['sc_tp_saida']))  ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
   $salva_url_saida  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
   if (isset($_SESSION['sc_session']['scriptcase']['embutida_form_pdf']['grid_resoluciones']))
   { 
       return;
   } 
   if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'] && $nmgp_opcao != "formphp")
   { 
       if ($nmgp_opcao == "change_lang" || $nmgp_opcao == "change_lang_res" || $nmgp_opcao == "change_lang_fil" || $nmgp_opcao == "force_lang")  
       { 
           if ($nmgp_opcao == "change_lang_fil")  
           { 
               $nmgp_opcao  = "busca";  
           } 
           elseif ($nmgp_opcao == "change_lang_res")  
           { 
               $nmgp_opcao  = "resumo";  
           } 
           else 
           { 
               $nmgp_opcao  = "igual";  
           } 
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_change_lang'] = true;
           unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['tot_geral']);
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['contr_total_geral'] = "NAO";
           $Temp_lang = explode(";" , $nmgp_idioma);  
           if (isset($Temp_lang[0]) && !empty($Temp_lang[0]))  
           { 
               $_SESSION['scriptcase']['str_lang'] = $Temp_lang[0];
           } 
           if (isset($Temp_lang[1]) && !empty($Temp_lang[1])) 
           { 
               $_SESSION['scriptcase']['str_conf_reg'] = $Temp_lang[1];
           } 
       } 
       if ($nmgp_opcao == "change_schema" || $nmgp_opcao == "change_schema_fil" || $nmgp_opcao == "change_schema_res")  
       { 
           if ($nmgp_opcao == "change_schema_fil")  
           { 
               $nmgp_opcao  = "busca";  
           } 
           elseif ($nmgp_opcao == "change_schema_res")  
           { 
               $nmgp_opcao  = "resumo";  
           } 
           else 
           { 
               $nmgp_opcao  = "igual";  
           } 
           $nmgp_schema = $nmgp_schema . "/" . $nmgp_schema;  
           $_SESSION['scriptcase']['str_schema_all'] = $nmgp_schema;
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['num_css'] = rand(0, 1000);
       } 
       if ($nmgp_opcao == "volta_grid")  
       { 
           $nmgp_opcao = "igual";  
       }   
       if (!empty($nmgp_opcao))  
       { 
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = $nmgp_opcao ;  
       }   
       if (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['mostra_edit'])) 
       {
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['mostra_edit'] = "S";
       }
       if (isset($nmgp_lig_edit_lapis)) 
       {
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['mostra_edit'] = $nmgp_lig_edit_lapis;
           unset($GLOBALS["nmgp_lig_edit_lapis"]) ;  
           if (isset($_SESSION['nmgp_lig_edit_lapis'])) 
           {
               unset($_SESSION['nmgp_lig_edit_lapis']);
           }
       }
       if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
       {
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'] = true;
       }
       $nm_saida = "";
       if (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['volta_redirect_apl']) && !empty($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['volta_redirect_apl']))
       {
           $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['volta_redirect_apl']; 
           $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['volta_redirect_tp']; 
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['volta_redirect_apl'] = "";
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['volta_redirect_tp'] = "";
           $nm_url_saida = "grid_resoluciones_fim.php"; 
       
       }
       elseif (substr($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'], 0, 7) != "grafico" && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] != "pdf" ) 
       {
           if (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'])
           {
               if ($nmgp_url_saida == "modal")
               {
                   $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_modal'] = true;
               }
               $nm_url_saida = "grid_resoluciones_fim.php"; 
           }
           else
           {
               $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
               $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida);
               if (!empty($nmgp_url_saida)) 
               { 
                   $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['retorno_cons'] = $nmgp_url_saida ; 
               } 
               if (!empty($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['retorno_cons'])) 
               { 
                   $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['retorno_cons']  . "?script_case_init=" . NM_encode_input($script_case_init);  
                   $nm_apl_dependente = 1 ; 
               } 
               if (!empty($nm_url_saida)) 
               { 
                   $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida ; 
               } 
               $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
               $nm_url_saida = "grid_resoluciones_fim.php"; 
               $_SESSION['scriptcase']['sc_tp_saida'] = "P"; 
               if ($nm_apl_dependente == 1) 
               { 
                   $_SESSION['scriptcase']['sc_tp_saida'] = "D"; 
               } 
           } 
       }
// 
       if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && substr($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'], 0, 7) != "grafico" && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] != "pdf" ) 
       { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['scriptcase']['nm_sc_retorno']; 
            $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['menu_desenv'] = true;   
       } 
       if (isset($nmgp_parms_ret)) 
       {
           $todo = explode(",", $nmgp_parms_ret);
           if (isset($sc_conv_var[$todo[2]]))
           {
               $todo[2] = $sc_conv_var[$todo[2]];
           }
           elseif (isset($sc_conv_var[strtolower($todo[2])]))
           {
               $todo[2] = $sc_conv_var[strtolower($todo[2])];
           }
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['form_psq_ret']  = $todo[0];
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['campo_psq_ret'] = $todo[1];
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['dado_psq_ret']  = $todo[2];
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['js_apos_busca'] = $nm_evt_ret_busca;
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opc_psq'] = true;   
           if (isset($nmgp_iframe_ret)) 
           {
               $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_ret_cap'] = $nmgp_iframe_ret;
           }
       } 
       elseif (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opc_psq']))
       {
           $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opc_psq'] = false ;   
       } 
       if (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form'])
       {
           if (!isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_full']) || !$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form_full'])
           {
               $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['mostra_edit'] = "N";   
           } 
           $_SESSION['scriptcase']['sc_tp_saida']  = $salva_tp_saida;
           $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $salva_url_saida;
       } 
       $GLOBALS["NM_ERRO_IBASE"] = 0;  
       if (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N") 
       { 
           $_SESSION['scriptcase']['sc_apl_seg']['grid_resoluciones'] = "on";
       } 
       if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
       { 
           $_SESSION['scriptcase']['sc_apl_seg']['grid_resoluciones'] = "on";
       } 
       if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opc_psq'] && !isset($_SESSION['scriptcase']['grid_resoluciones']['session_timeout']['redir'])) 
       { 
          if (!isset($_SESSION['scriptcase']['sc_apl_seg']['grid_resoluciones']) || $_SESSION['scriptcase']['sc_apl_seg']['grid_resoluciones'] != "on")
          { 
              $NM_Mens_Erro = $Nm_lang['lang_errm_unth_user'];
              $nm_botao_ok = ($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_menu']) ? false : true;
              if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
              {
                  foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
                  {
                      if (in_array("grid_resoluciones", $apls_aba))
                      {
                          $nm_botao_ok = false;
                           break;
                      }
                  }
              }
              if ((isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida']) || (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida_form']))
              {
                   $nm_botao_ok = false;
              }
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
                <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $STR_schema_all ?>_grid.css" /> 
                <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $STR_schema_all ?>_grid<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
               </HEAD>
               <body class="scGridPage">
                <table align="center"><tr><td style="padding: 0"><div class="scGridBorder">
                <table class="scGridTabela" width='100%' cellspacing=0 cellpadding=0><tr class="scGridFieldOdd"><td class="scGridFieldOddFont" style="padding: 15px 30px; text-align: center">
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
                </div></td></tr></table>
<?php
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']))
              {
?>
<br /><br /><br />
<table align="center" style="width: 450px"><tr><td style="padding: 0"><div class="scGridBorder">
 <table style="width: 100%" class="scGridTabela">
  <tr class="scGridFieldOdd">
   <td class="scGridFieldOddFont" style="padding: 15px 30px">
    <?php echo $Nm_lang['lang_errm_unth_hwto']; ?>
   </td>
  </tr>
 </table>
</div></td></tr></table>
<?php
              }
?>
               </body>
              </HTML>
<?php
              exit;
          } 
       } 
       if (isset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['sc_outra_jan'])
       {
           $nm_apl_dependente = 0;
       }
       $contr_grid_resoluciones = new grid_resoluciones_apl();

      if ('ajax_autocomp' == $nmgp_opcao)
      {
          $nmgp_opcao = 'busca';
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = "busca";
          $contr_grid_resoluciones->NM_ajax_flag = true;
          $contr_grid_resoluciones->NM_ajax_opcao = $NM_ajax_opcao;
      }
      if ('ajax_filter_save' == $nmgp_opcao)
      {
          $nmgp_opcao = 'busca';
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = "busca";
          $contr_grid_resoluciones->NM_ajax_flag = true;
          $contr_grid_resoluciones->NM_ajax_opcao = "ajax_filter_save";
      }
      if ('ajax_filter_delete' == $nmgp_opcao)
      {
          $nmgp_opcao = 'busca';
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = "busca";
          $contr_grid_resoluciones->NM_ajax_flag = true;
          $contr_grid_resoluciones->NM_ajax_opcao = "ajax_filter_delete";
      }
      if ('ajax_filter_select' == $nmgp_opcao)
      {
          $nmgp_opcao = 'busca';
          $_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['opcao'] = "busca";
          $contr_grid_resoluciones->NM_ajax_flag = true;
          $contr_grid_resoluciones->NM_ajax_opcao = "ajax_filter_select";
      }
       $contr_grid_resoluciones->controle();
   } 
   if (!$_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['embutida'] && $nmgp_opcao == "formphp")
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 0;  
       $contr_grid_resoluciones = new grid_resoluciones_apl();
       $contr_grid_resoluciones->controle();
   } 
//
   function nm_limpa_str_grid_resoluciones(&$str)
   {
       if (get_magic_quotes_gpc())
       {
           if (is_array($str))
           {
               foreach ($str as $x => $cada_str)
               {
                   $str[$x] = str_replace("@aspasd@", '"', $str[$x]);
                   $str[$x] = stripslashes($str[$x]);
               }
           }
           else
           {
               $str = str_replace("@aspasd@", '"', $str);
               $str = stripslashes($str);
           }
       }
   }
   function nm_protect_num_grid_resoluciones($name, &$val)
   {
       if (empty($val))
       {
          return;
       }
       $Nm_numeric = array();
       $Nm_numeric[] = "id_factp";
       $Nm_numeric[] = "idcentrocosto";
       $Nm_numeric[] = "res_electronica";
       $Nm_numeric[] = "es_pos_electronico";
       if (in_array($name, $Nm_numeric))
       {
           if (is_array($val))
           {
               foreach ($val as $cada_val)
               {
                  $tmp_pos = strpos($cada_val, "##@@");
                  if ($tmp_pos !== false)
                   {
                      $cada_val = substr($cada_val, 0, $tmp_pos);
                  }
                  for ($x = 0; $x < strlen($cada_val); $x++)
                  {
                      if (($cada_val[$x] < 0 || $cada_val[$x] > 9) && $cada_val[$x] != "."  && $cada_val[$x] != "," && $cada_val[$x] != "-")
                      {
                          $val = array();
                          return;
                      }
                   }
               }
               return;
           }
           $cada_val = $val;
           $tmp_pos = strpos($cada_val, "##@@");
           if ($tmp_pos !== false)
            {
               $cada_val = substr($cada_val, 0, $tmp_pos);
           }
           for ($x = 0; $x < strlen($cada_val); $x++)
           {
               if (($cada_val[$x] < 0 || $cada_val[$x] > 9) && $cada_val[$x] != "."  && $cada_val[$x] != "," && $cada_val[$x] != "-")
               {
                   $val = 0;
                   return;
               }
           }
       }
   }
   function grid_resoluciones_pack_protect_string($sString)
   {
      $sString = (string) $sString;
      if (!empty($sString))
      {
         if (function_exists('NM_is_utf8') && NM_is_utf8($sString))
         {
             return $sString;
         }
         else
         {
             return sc_htmlentities($sString);
         }
      }
      elseif ('0' === $sString || 0 === $sString)
      {
         return '0';
      }
      else
      {
         return '';
      }
   }

    function grid_resoluciones_pdf_progress_call($message, $Nm_lang, $flushBuffer = false) {
        $message = trim($message);
        if ('off' == $message)
        {
            $bol_end = TRUE;
        }
        elseif (false !== strpos($message, 'HDOC_#NM#_'))
        {
            $bol_end    = FALSE;
            $arr_partes = explode('_#NM#_', $message);
            if (4 == sizeof($arr_partes))
            {
                $int_size = $arr_partes[0];
                $str_msg  = ('F' == $arr_partes[2]) ? $Nm_lang['lang_pdff_frmt_page']  : $Nm_lang['lang_pdff_wrtg'];
                $str_msg .= $arr_partes[2];
                $int_step = ('F' == $arr_partes[2]) ? floor($int_size * 0.9) : floor($int_size * 0.95);
            }
            else
            {
                $bol_load = FALSE;
            }
        }
        else
        {
            $bol_end    = FALSE;
            $arr_partes = explode('_#NM#_', $message);
            if (3 == sizeof($arr_partes))
            {
                $int_size = $arr_partes[0];
                $int_step = $arr_partes[1];
                $str_msg  = $arr_partes[2];
            }
            else
            {
                $bol_load = FALSE;
            }
        }
        $return_message = $int_size . '!#!' . $int_step . '!#!' . ($bol_end ? '1' : '0') . '!#!' . ($bol_end ? $Nm_lang['lang_pdff_fnsh'] : $str_msg);
?>
<script type="text/javascript">
if (window.parent && typeof window.parent.updateProgressBar === "function") {
    window.parent.updateProgressBar("<?php echo trim($return_message); ?>");
}
</script>
<?php
        if ($flushBuffer) {
            $bufferSize = @ini_get('output_buffering');
            if ('' != $bufferSize) {
                echo str_repeat('&nbsp;', $bufferSize * 5);
            }
        }
        flush();
    }

?>

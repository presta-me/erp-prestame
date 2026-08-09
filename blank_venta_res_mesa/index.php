<?php
   include_once('blank_venta_res_mesa_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_venta_res_mesa_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_venta_res_mesa"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "camilocorrea"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20170426"; 
      $this->nm_hr_criacao   = "085721"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20240923"; 
      $this->nm_hr_ult_alt   = "111001"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_venta_res_mesa']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_venta_res_mesa']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_venta_res_mesa']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_venta_res_mesa';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_venta_res_mesa']['actual_lang']) || $_SESSION['scriptcase']['blank_venta_res_mesa']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_venta_res_mesa']['actual_lang'] = $this->str_lang;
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
          include_once("blank_venta_res_mesa_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_venta_res_mesa"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_venta_res_mesa"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_venta_res_mesa_erro.class.php"); 
      $this->Erro = new blank_venta_res_mesa_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_venta_res_mesa'); 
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
      if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXOZSX7HAvOVWXGHgvsDkBsDur/HMJeD9JmZSBOHIBeZMBqDErKHEXeV5FqZuB/D9NmDQFaHAveD5NUHgNKDkBOV5FYHMBiHQNmZSBqHArKV5FUDMrYZSXeV5FqHIJsHQBiZSBiHIBeHuX7HuBOVcBUH5FqDoFUHQBsVINUD1rwHuJsHgNOHEJGHEFqHMB/HQJKDQX7Z1N7HQBODMvmVcFKV5BmVoBqD9BsZkFGHArKV5FaDErKHENiV5FaDorqD9NwH9X7Z1rwD5NUHuBOVIBODWFYHMBiD9BsVIraD1rwV5X7HgBeHEFKV5FaDorqD9XsDQJsHArYD5NUHuvmDkB/V5X7VErqDcJUZ1B/Z1NOZMB/DMBYHEJqV5FaDoJeDcBwDQFGD1BeV5raHuNOVcBODWFYVoFGDcBqZkFUZ1NOD5BqDEBeHEBUDWF/HIJsD9XsZ9JeD1BeD5F7DMvmVcXKDWXKVoX7HQBiZ1B/Z1rYZMB/DMveVkJqDWX7HMFGDcXGH9FGHAveVWXGDMvOV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgvsHArsHEXCHINUHQXsDQB/D1vOV5BODMBOV9FiV5FYHMJwHQNwVINUD1rKD5JwDMveDkFeV5FqHINUDcXGH9FUD1veHQJsDMBOVcFiV5FYHMF7DcNmZ1FGHIBeHuFUDMvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMBYV9BUHEF/HMFGHQBiZ1X7D1vsZMXGDMvCHEFKV5B7ZuBqHQJKZSBiHArYHuBODMzGZSrCV5X/VEFGHQNwZSBOHArYHuJwHgBYHEFKV5FqHIFUDcXGDQB/HAveHQFaHgvOZSrCH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHErsHEXCHMBqDcXGDuBqHABYHuBOHgrwZSrCV5FYHIX7HQJmZkFGHIBeHQJsHgNOHAFKV5FqHIBOHQNwH9FUD1veHuF7DMBYZSrCV5FYHIJeHQXGZ1X7HArYHuJwHgveDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMzGV9BUHEF/HIraHQBsZ1BODSrYD5JwHgNOHEFKV5FqHMX7HQXsZ9F7D1BeV5FaDMNOZSJ3V5FYHMFGHQNwVINUHIBeHQX7DMvCDkBsV5FqDoJsHQJKDuBqD1veHurqDMBOVcFiH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHArsHEB3ZuBqHQFYH9FUDSvCVWJeDMvOZSrCV5FYHIJeHQXOZSBqDSBeHQF7HgrKDkFeV5B7DoJeHQXOZ9F7HIrwHuF7DMrYV9FiV5FYHIX7DcNmZ1BiD1NaZMB/HgNKHAFKH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9XOZ1F7HABYZMB/DEBeHENiV5FaHIFGHQJeZ9JeZ1rwHQFaHuzGVIBOV5X7DoF7D9XOZSB/HABYV5X7DMrYHErCDWXCVoXGD9XsDQJsHABYV5BqDMrwDkBsV5F/DoraD9BiZ1FGZ1rYD5NUDEBeZSXeH5FGDoB/D9NmZ9XGDSzGV5JwHuBYDkFCDuX7VEF7D9XOZSB/Z1BeD5FaDEvsHEFKV5FaDoXGDcJeZSFGHANOD5BqHuzGVcrsH5XCVoBqDcBqZ1FaD1rwV5FaHgvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9JmZ1F7Z1BeD5JeDEvsHENiV5FaZuFaDcBwDQFGHANOV5FUHuzGVcrsDWXCVoFGD9XOH9B/HArYD5XGDEvsVkXeDWFqDoJeHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoX7HQNmZ1BiHAvCZMB/HgveHErsHEB7DoJeHQXODuFaHAveD5NUHgNKDkBOV5FYHMBiDcJUVINUHIveV5FaHgNKHEJqDWr/VoX7D9NmDQB/HAN7HuBqHuzGDkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBeHEXeDuFYVoB/D9JKH9X7HArYD5NUHgrKVcrsDWJeVoraDcBwZ1FGD1rKV5FaDEBOHEFiDuFaDoraDcBwDQJsZ1rwHuFaHuNOZSrCH5FqDoXGHQJmZ1BiDSvOV5FUHgveHEBOV5JeZura";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['Gera_log_access'] = true;
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['initialize']      = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['embutida_init']) 
      {
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
          }
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
          }
          if (!isset($_SESSION['usr_centrocostos'])) 
          {
              $this->nm_falta_var .= "usr_centrocostos; ";
          }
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
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date1'];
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
       if (isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'blank_venta_res_mesa', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'blank_venta_res_mesa', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'blank_venta_res_mesa', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_venta_res_mesa']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_venta_res_mesa_apl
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

      $this->Ini = new blank_venta_res_mesa_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_venta_res_mesa']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_venta_res_mesa']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_venta_res_mesa']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_venta_res_mesa'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_venta_res_mesa']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_venta_res_mesa']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_venta_res_mesa') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_venta_res_mesa']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_venta_res_mesa")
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['blank_venta_res_mesa']['Gera_log_access'])
      {
          $this->Ini->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['blank_venta_res_mesa']['Gera_log_access'] = false;
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_venta_res_mesa']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_venta_res_mesa']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_venta_res_mesa']['exit'];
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
      include_once($this->Ini->path_aplicacao . "blank_venta_res_mesa_erro.class.php"); 
      $this->Erro      = new blank_venta_res_mesa_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_venta_res_mesa']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  $estado_caja = 0;
$msg_caja = '';
$id_ptv = 0;
$tipo_impresion = 0;
$vhtl = 0;
$cc = $this->sc_temp_usr_centrocostos;

 
      $nm_select = "SELECT cod_autoriza FROM centrocostos WHERE codigoempresa = $this->sc_temp_usr_centrocostos"; 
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

 
      $nm_select = "
	SELECT 
		id_ptv,
		estado,
		tipo_imp,
		resolucion_dian,
		funciones,
		(SELECT propina FROM empresa WHERE codigoempresa = $this->sc_temp_usr_empresa),
		tipo_cuenta,
		lista_1
	FROM 
		ptv 
	WHERE 
		(cajero = (SELECT name FROM sec_users WHERE login='$this->sc_temp_usr_login') AND 
		estado > 0 AND 
		centro_costo = $this->sc_temp_usr_centrocostos) 
	LIMIT 1
"; 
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

$caja_lista_precio = 1;

if(!empty($this->ds_caja )){
    $data_caja = $this->ds_caja[0];
    $funciones = explode(";",$data_caja[4]);
    $vhtl = (in_array('J', $funciones)) ? 1 : 0;
    $estado_caja = 1;
    $id_ptv = $data_caja[0];   
    $tipo_impresion = $data_caja[2]; 
	
	$caja_lista_precio = $data_caja[7]; 
	
    if($data_caja[1] == 2){
        $estado_caja = 2;   
    }
    
    $fecha_actual=date('Y-m-d');
     
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20) FROM factura_parametros WHERE id_factp = ".$data_caja[3]; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fecha_vence,121) FROM factura_parametros WHERE id_factp = ".$data_caja[3]; 
      }
      else
      { 
          $nm_select = "SELECT fecha_vence FROM factura_parametros WHERE id_factp = ".$data_caja[3]; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ca = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ca = false;
          $this->ds_ca_erro = $this->Db->ErrorMsg();
      } 
;
    if($this->ds_ca[0][0] < $fecha_actual){
        $estado_caja = 0;
        $msg_caja = 'Lo sentimos. La resolucion de facturacion esta vencida, por lo tanto no puede facturar con esta caja, comuniquese con el administrador del sistema';
    }
    
     
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM inventario_fisico WHERE centro_costo = $this->sc_temp_usr_centrocostos and estado = 1"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM inventario_fisico WHERE centro_costo = $this->sc_temp_usr_centrocostos and estado = 1"; 
      }
      else
      { 
          $nm_select = "SELECT * FROM inventario_fisico WHERE centro_costo = $this->sc_temp_usr_centrocostos and estado = 1"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ca = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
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
                        $this->ds_ca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ca = false;
          $this->ds_ca_erro = $this->Db->ErrorMsg();
      } 
;
    if(!empty($this->ds_ca )){
        $estado_caja = 0;
        $msg_caja = "Lo sentimos. Hay un inventario fisico en progreso, comuniquese con el administrador";
    }

}else{
    $msg_caja = 'Lo sentimos. Usted no está autorizado para utilizar las funciones de caja.';
}


?>
<html><head>
<meta charset="utf-8">
<title>Venta Pos</title>

<script  src="https://code.jquery.com/jquery-3.2.1.min.js" integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4=" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU="  crossorigin="anonymous"></script> 
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />    
    
<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet"> 
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" integrity="sha384-hWVjflwFxL6sNzntih27bfxkr27PmbbK/iSvJ+a4+0owXq79v+lsFkW54bOGbiDQ" crossorigin="anonymous">

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
        
<script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
<script src="//cdn.datatables.net/plug-ins/1.10.13/api/fnFilterClear.js"></script>
<script src="https://cdn.datatables.net/1.10.13/js/dataTables.bootstrap.min.js"></script>

<link href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css" rel="stylesheet"> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.5/sweetalert2.min.css" integrity="sha256-fmdDIg1KI3wbdH0gfFQGXexodQ3SQzBTHDGicLAgje8=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.5/sweetalert2.min.js" integrity="sha256-xofl41Tt0WRg2Q0LrntvSB6qv1Mzz/ZLvSyi+O08d1g=" crossorigin="anonymous"></script>

<style>
    .nav-tabs>li>a {
        background: #edeeef !important;
    }
    
    .nav-tabs>li.active>a {
        background-color: #98cce8 !important;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0 !important;
        margin-left: 0 !important;
    }
                            
    .datatable_style{
        background: red !important;
    }
    
    *:not(i){
    }
    
    .inactivo {
        cursor: not-allowed !important;
        background: #d64f4f !important;
    }
    
    #form_tipo_venta{
        width: 85%;
        margin: 10px auto;
    }
    

    table#detalles tbody tr td{
        padding: 0px !important;
        padding-top: 2px !important;
        padding-left: 6px !important;
        font-size: 0.9em;
    }

    table#detalles thead tr th{
        padding: 0px !important;
        padding-top: 2px !important;
        padding-left: 6px !important;
    }

    table#detalles tbody {
        height: 95%;
        overflow-y: auto;
        width: 100%;
    }

    table#detalles thead {
        width: 100%;
    }

    table#detalles tbody tr td.col-md-3{
        text-align: right;
    }

    table#detalles thead tr th.col-md-3{
        text-align: right;
    }

    table#detalles tbody tr td.col-md-2{
        text-align: right;
    }

    table#detalles thead tr th.col-md-2{
        text-align: right;
    }

    table#detalles tbody tr td.col-md-1{
        text-align: right;
    }

    table#detalles thead tr th.col-md-1{
        text-align: right;
    }

    table#table-summary td.col-md-6 {
        text-align: right;
    }

    div#itemsventa {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    div#itemsventa::-webkit-scrollbar {
        width: 4px;
    }

    div#itemsventa::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    div#itemsventa::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    div#itemsventa::-webkit-scrollbar-thumb:hover {
        background: #555;
    }



    ul#subgrupo {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    ul#subgrupo::-webkit-scrollbar {
        width: 4px;
    }

    ul#subgrupo::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul#subgrupo::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    #subgrupo::-webkit-scrollbar-thumb:hover {
        background: #555;
    }


    ul#Demo_scroll1 {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    ul#Demo_scroll1::-webkit-scrollbar {
        width: 4px;
    }

    ul#Demo_scroll1::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul#Demo_scroll1::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    ul#Demo_scroll1::-webkit-scrollbar-thumb:hover {
        background: #555;
    }



    ul#Demo_scroll {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    ul#Demo_scroll::-webkit-scrollbar {
        width: 4px;
    }

    ul#Demo_scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul#Demo_scroll::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    ul#Demo_scroll::-webkit-scrollbar-thumb:hover {
        background: #555;
    }



    ul#mesas {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    ul#mesas::-webkit-scrollbar {
        width: 4px;
    }

    ul#mesas::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul#mesas::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    #mesas::-webkit-scrollbar-thumb:hover {
        background: #555;
    }


    ul#mesas_ped {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    ul#mesas_ped::-webkit-scrollbar {
        width: 4px;
    }

    ul#mesas_ped::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul#mesas_ped::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    ul#mesas_ped::-webkit-scrollbar-thumb:hover {
        background: #555;
    }



    ul#mesas_creadas {
        height: 90%;
        overflow-y: auto;
        width: 100%;
        padding-right: 4px !important;
    }

    ul#mesas_creadas::-webkit-scrollbar {
        width: 4px;
    }

    ul#mesas_creadas::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul#mesas_creadas::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    ul#mesas_creadas::-webkit-scrollbar-thumb:hover {
        background: #555;
    }



    div#itemsventa2 {
        height: 90%;
        overflow-y: auto;
        width: 100%;
    }

    div#itemsventa2::-webkit-scrollbar {
        width: 4px;
    }

    div#itemsventa2::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    div#itemsventa2::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    div#itemsventa2::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    input[type=number]::-webkit-outer-spin-button,

    input[type=number]::-webkit-inner-spin-button {

        -webkit-appearance: none;

        margin: 0;

    }

    input[type=number] {

        -moz-appearance:textfield;

    }
    
    .flex-container {
        padding: 0;
        margin: 0;
        list-style: none;
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        -webkit-flex-flow: row wrap;
    }
    
    .flex-iteme1 {
        flex-direction: column;
        cursor: hand;
        background: rgb(33,156,201);
        padding: 5px;
        width: 75px;
        height: 75px;
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
        color: white;
        font-weight: bold;
        font-size: 0.9em;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        box-shadow: 4px 4px 3px rgb(183, 199, 206);
    }
    
    .flex-iteme {
        flex-direction: column;
        cursor: hand;
        background: rgb(33,156,201);
        padding: 5px;
        width: 95px;
        height: 95px;
        margin-top: 10px;
        margin-left: 10px;
        margin-right: 5px;
        margin-bottom: 10px;
        color: white;
        font-weight: bold;
        font-size: 0.9em;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50px;
        box-shadow: 4px 4px 3px rgb(183, 199, 206);
    
    }
    
    .flex-item {
        flex-direction: column;
        cursor: hand;
        background: rgb(33,156,201);
        padding: 5px;
        width: 94px;
        height: 94px;
        margin-top: 5px;
        margin-left: 8px;
        margin-right: 8px;
        margin-bottom: 2px;
        color: white;
        font-weight: bold;
        font-size: 0.9em;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        box-shadow: 4px 4px 3px rgb(183, 199, 206);
    
    }

    .flex-item4 {
        flex-direction: column;
        cursor: hand;
        background: rgb(33,156,201);
        padding: 5px;
        width: 90px;
        height: 90px;
        margin-top: 10px;
        margin-left: 10px;
        margin-right: 10px;
        margin-bottom: 10px;
        color: white;
        font-weight: bold;
        font-size: 0.9em;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        box-shadow: 4px 4px 3px rgb(183, 199, 206);
    
    }
    
    .tu { 
        margin: 0 5px ; 
    }
    
    .resgru {
        overflow-y: auto;
        height: 98%;
        BACKGROUND: rgb(0,127,184);
    }
    
    .resgrue {
        height: 100%;
        BACKGROUND: white;
    }
    
    .lineapro {
        margin-right: -15px;
        margin-left: -15px;
    }
    
    .lineapro1 {
        margin-right: -15px;
        margin-left: -15px;
    }
    
    .lineapro2 {
        margin-right: -15px;
        margin-left: -15px;
        background: #f7f7a1;
    }
    
    .htitulo {
        text-align: center;
        font-weight: bold;
        color: white;
        background: rgb(12, 109, 150);
        border-radius: 5px 5px 0 0;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 0px;
        margin-bottom: 0px;
        margin: 0px 3px 0 3px;
    }
    
    th {
      color: rgb(0,127,184);
    }
    
    .scrollable{
        height: 410px;
        overflow-y: scroll;
        display: block;
        margin: 0;
        float: left;
        width: 100%;
    }
    
          
    .ui-keyboard-button {
        height: 4em;
        min-width: 4em;
    }
    
    
    .cajaselect {
        background: none repeat scroll 0 0 #4cbeff;
        cursor: pointer;
    
        margin-left: 3px;
        margin-right: 3px;
        margin-top: 0px;

        padding: 5px 10px;
        position: relative;
        z-index: 1;
    }
    
    ul.listaselect {
        background: none repeat scroll 0 0 #fff;
        border: 1px solid #dedede;
        display: none;
        left: -1px;
        margin-left: 0;
        margin-top: 6px;
        padding-left: 0;
        position: relative;
        text-indent: 15px;
        top: 0;
        width: 100%;
        height: 146px;
    }
    
    ul.listaselect li {
        border-bottom: 1px solid #efefef;
        cursor: pointer;
        display: block;
        line-height: 15px;
        list-style: outside none none;
        margin: 0;
        padding: .5em 0.3em;
    }
    
    ul.listaselect li a {
        color: #333;
        text-decoration: none;
    }
    
    ul.listaselect li a:hover {
        color: #999797;
        text-decoration: none;
    }
    
    ul.SelectProductos li:last-child {
        border-bottom: medium none;
    }
    
    .seleccionado {
        color: white;
        display: block;
        font-weight: 700;
        line-height: 2;
        text-indent: 10px;
    }
    
    .trianguloinf {
        border-left: 9px solid rgba(0, 0, 0, 0);
        border-right: 9px solid rgba(0, 0, 0, 0);
        border-top: 13px solid #cfecfc;
        height: 0;
        position: absolute;
        right: 10px;
        top: 12px;
        width: 0;
    }
    
    .triangulosup {
        border-bottom: 13px solid #cfecfc;
        border-left: 9px solid rgba(0, 0, 0, 0);
        border-right: 9px solid rgba(0, 0, 0, 0);
        height: 0;
        position: absolute;
        right: 10px;
        top: 12px;
        width: 0;
    }
    
    
    .table-fixed thead {
        width: 100%;
    }
    
    .table-fixed tbody {
        height: 160px;
        overflow-y: auto;
        width: 100%;
    }
    
    .table-fixed thead, .table-fixed tbody, .table-fixed tr, .table-fixed td, .table-fixed th {
        display: block;
    }
    
    .table-fixed tbody td, .table-fixed thead > tr> th {
        float: left;
        border-bottom-width: 0;
    }
    
    .table-fixed tbody tr td:nth-child(6){
            text-align: end;       
    }
                
    .table-fixed thead tr th:nth-child(6){
            text-align: end;
    }
    
    
    .table-fixed2 thead {
        width: 100%;
    }
    
    .table-fixed2 tbody {
        height: 160px;
        overflow-y: auto;
        width: 100%;
    }
    
    .table-fixed2 thead, .table-fixed2 tbody, .table-fixed2 tr, .table-fixed2 td, .table-fixed2 th {
        display: block;
    }
    
    .table-fixed2 tbody td, .table-fixed2 thead > tr> th {
        float: none;
        border-bottom-width: 0;
    }
    
    .table-fixed2 tbody tr td:nth-child(7){
            text-align: end;       
    }
                
    .table-fixed2 thead tr th:nth-child(7){
            text-align: end;
    }
    
    .table-fixed2 td[class*=col-], .table-fixed2 th[class*=col-] {
        display: inline-block;
    }

        
    
    .table-fixed1 thead {
        width: 100%;
    }
    
    .table-fixed1 tbody {
        height: 95%;
        overflow-y: auto;
        width: 100%;
    }
    
    .table-fixed1 thead, .table-fixed1 tbody, .table-fixed1 tr, .table-fixed1 td, .table-fixed1 th {
        display: block;
    }
    
    .table-fixed1 tbody td, .table-fixed1 thead > tr> th {
        float: none;
        border-bottom-width: 0;
    }
    
    .table-fixed1 > tbody > tr{
        font-size: 0.9em;
    }
    
    .table-fixed1 tbody td, thead td{
        padding-top: 2px !important;
        padding-left: 6px !important;
    }
    
    .table-fixed1 tr td input{
        padding: 2px;
        width: 100% !important;
        font-size: auto;
        height: 1.5em !important;
    }
     
    
    .table-fixed1 td[class*=col-] {
        display: inline-block !important;
    }
    
    
    
    .disable{
         display: none !important;
    }
        
    
    
    .table-fixed3 tbody {
        width: 100%;
    }
    
    .table-fixed3 tbody td, .table-fixed3 thead > tr> th {
        float: none !important;
        
    }
    
    .table-fixed3 > tbody > tr{
        font-size: 0.8em;
    }
    
    .table-fixed3 tbody td{
        padding-top: 2px !important;
    }
        
    .table-fixed3 > tbody > tr > td{
        padding: 4px;
        border-top: 1px dashed #8e92e4 !important;
    }
    
    .table-fixed3 thead tr {
        display: flex;
    }
    
    .table-fixed3{
        margin-bottom: 0px !important;
    }
     
    
    .table-fixed3 thead tr td {
        display: flex;
        padding: 4px;
    }
    
    .table-fixed3 td[class*=col-], .table-fixed3 th[class*=col-] {
        display: inline-block;
    }
    
    
    
    .table-fixed4 tbody {
        height: 130px !important;
        overflow-y: auto;
        width: 100%;
    }
    
    .table-fixed4 tbody td, .table-fixed4 thead > tr> th {
        float: none !important;
    }
    
    .table-fixed4 > tbody > tr{
        font-size: 1em;
    }
        
    .table-fixed4 > tbody > tr > td{
        padding: 4px;
    }
    
    .table-fixed4 thead tr {
        display: flex;
    }
    
    .table-fixed4{
        margin-bottom: 0px !important;
    }
     
    .table-fixed4 thead tr td {
        display: flex;
        padding: 8px;
    }
    
    .table-fixed4 td[class*=col-], .table-fixed4 th[class*=col-] {
        display: inline-block;
    }
    
        
    .table-fixed4 thead, .table-fixed4 tbody, .table-fixed4 tr, .table-fixed4 td, .table-fixed4 th {
        display: block;
    }
    
    .table-fixed4 tbody td, .table-fixed4 thead > tr> th {
        border-bottom-width: 0;
    }
    
    .table-fixed4 tr td input{
        padding: 2px;
        width: 100% !important;
        font-size: auto;
        height: 1.5em !important;
    }
     
    
    
    
    .btn-default {
        color: rgb(255, 255, 255);
        background-color: rgb(241, 67, 67);
        border-color: #ccc;
    }
    
    .btn-default1 {
        color: rgb(255, 255, 255);
        background-color: #71cc2e;
        border-color: #ccc;
    }
    
    .table_fact tbody tr td{
        padding: 0px !important;
    }

    .table_fact thead tr th{
        padding: 0px !important;
    }
    
    .table_fact>tbody>tr:nth-of-type(odd) {
       background-color: #ffffff;
    }
    
    .table_fact>tbody>tr>td {
       border-top: 1px solid #ffffff;
    }

    .table_fact tbody tr td:nth-child(2){
            text-align: center;       
    }
    
    .table_fact tbody tr td:nth-child(1){
            text-align: center;       
    }
    
    .table_fact{
        width: 95%;
        margin: auto;
        height: 75%;
    }
    
    .table_fact>thead>tr>th {
    }
    .btn_com {
        display: inline-block;
        padding: 3px 3px;
    }
    .resumen{
        border-radius: 10px;
        width: 98%;
        margin: auto;
        background: #c7ccd4;
        box-shadow: 4px 4px #bec3be;
    }
    
    div#modalPagar .modal-dialog{
        width: 80% !important;
    }

    div#modalPagar .row{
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
    
    div#modalPagar .modal-footer{
        justify-content: space-between;
        padding: 15px;
        text-align: right;
        border-top: 1px solid #e5e5e5;
        display: flex;
        flex-direction: row;
        align-items: center;
    }


    table#pago_detalles tbody tr{
        font-size: 0.7em;
    }

    table#pago_detalles tbody tr [name=monto]{
        font-size: 1.3em;
    }

    .panel_summary{
        width: 60%;
        height: 5em;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    div#aPagar{
        color: green;
        font-weight: bold;
    }
    
    div#pago_cambio{
        color: orange;
    }

    div#pago_pendiente{
        color: red;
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
    .scrollable-med{
        height: 18em;
    }
    .ui-autocomplete {
        z-index: 5000;
    }

    table#art_result{
        font-size: 0.93em !important;
    }
    
    table#art_result_wrapper .row{
        margin: 0;
    }

    table#art_result thead th {
        white-space: nowrap;
    }
    form legend {
        margin: 4px auto !important;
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

    table#detalles_anticipo{
        font-size: 1em;
        margin: 0;
    }

    table#detalles_anticipo caption{
        font-size: 1.7em;
    }
    
    table#lista_notas caption{
        font-size: 1.7em;
    }

    table#detalles_anticipo tbody tr > td{
        padding: 0.3em;
    }

    div#pago_anticipos{
        background: white;
        box-shadow: 0px 2px 3px lightgray;
    }

    div#anticipos_panel{
        padding: 0.3em 0;
        background: lightgray;
    }

    div#notas_panel{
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

    .panel_summary *{
        margin: 0;
    }

    .changed{
        background: #fbe286 !important;
    }

    .saved{
        background: #78f9a0 !important;
    }

    form fieldset .row{
        margin: 0px !important;
    }
    
    .scrollable-med{
        height: 23em;
    }

    .scrollable-mini{
        height: 19.2em;
        overflow-y: scroll;
        display: block;
        margin: 0;
        float: left;
        width: 100%;
    }
    
    .flex-row{
        display: flex;
        justify-content: space-between;
    }
    
    input.edit {
        height: 22px !important;
        padding: 2px 2px !important;
    }
    
    input.edit2 {
        height: 22px !important;
        padding: 2px 2px !important;
    }
    
	.b-imagen {
		background-size: cover;
		-webkit-background-size: cover;
		-moz-background-size: cover;
		-o-background-size: cover;
		
		background-position: center;
		justify-content: flex-end;
		color: white;
   		text-shadow: 2px 0 black, -2px 0 black, 0 2px black, 0 -2px black, 1px 1px black, -1px -1px black, -1px 1px black, 1px -1px black;
	}
</style>
    
<script>
$(function(){
    estado_caja = <?php echo $estado_caja; ?>;
    msg_caja = "<?php echo $msg_caja; ?>";
    if(estado_caja == 0){
        swal({
             title: 'Ingreso a caja',
             text: msg_caja,
             type: 'info',
             showConfirmButton: false,
             allowEscapeKey: false,
             allowOutsideClick: false
    
        })
    }
    if(estado_caja == 2){
        swal({
          title: 'Ingreso a caja',
          text: 'Digite su contraseña',
          input: 'password',
          confirmButtonText: 'Acceder',
          showLoaderOnConfirm: true,
          preConfirm: function (password) {
            return new Promise(function (resolve, reject) {
              setTimeout(function() {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "pass", clave: password},
                    success: function(res){
                        var tipo = res.data;
                        if (tipo  == 'NO') {
                             reject('Contraseña incorrecta.');
                        } else {
                             resolve();
                        }
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                    }
                });
              }, 100)
            })
          },
          allowOutsideClick: false,
          allowEscapeKey: false
        }).then(function (){
            var idptv =<?php echo $id_ptv; ?>;
            $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante/index.php',
                    data: {funcion: "ausentar", data : idptv, fun : 'D'},
                    success: function(res){         
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        } 
                    }
            });
        });
    }
}); 
</script>

</head>

<body oncontextmenu="return false">
    <div>
        <div class="col-md-3 resgrue" style="background: rgb(219, 225, 228);">
            <div class="lineapro2" style="height: 56%; border-top-right-radius: 10px; border-top-left-radius: 10px;">
                <div class="htitulo">
                    <h5 style="font-weight: bold;" class="col-md-10">COMANDA</h5>
                    <i id="imp_comanda" class="col-md-2 fa fa-print fa-2x" aria-hidden="true" style="color:#ffffff" title="imprimir comanda"></i>
                </div>
                <div id='itemsventa2'>
                <table  class="table table-fixed1 table-fixed3" id="comanda">
                    <thead>
                        <tr>
                            <th class="col-md-5">Producto</th>
                            <th class="col-md-5">Observacion</th>
                            <th class="col-md-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>  
                </div>              
            </div>
            <div class="lineapro1" style="height: 44%; background: rgb(219, 225, 228)">
                <h5 class="htitulo" >OPCIONES</h5>
                <ul class="flex-container" style="width: 100%; height: 86%; position: relative;" id="Demo_scroll">  
                    <li id="opc1" class="flex-item opciones" value ="">
                        <i class="fa fa-plus-circle fa-3x" aria-hidden="true" style="color:#71cc2e"></i>
                        <span>CREAR PEDIDO</span>
                    </li>
                     <?php
                       if(in_array("DM", $funciones)){ 
                          echo '<li id="opc2" style="background: #d64f4f;" class="flex-item opciones" value ="">
                                <i class="fas fa-truck fa-3x" aria-hidden="true" style="color:#fbfbfb"></i>
                                <span>CREAR DOMICILIO</span>
                            </li>
                           ';                                   
                       }
                    ?>
                    <li id="opc3" style="background: #2c6063" class="flex-item opciones" value ="">
                        <i class="fas fa-file-alt fa-3x" aria-hidden="true" style="color:#f6f96b"></i>
                        <span>MODIFICAR PEDIDO</span>
                    </li>
                    
                    <li id="btn_productos" style="background: #71cc2e;" class="flex-item opciones" value ="">
                        <i class="fa fa-search fa-3x" aria-hidden="true" style="color:#219cc9"></i>
                        <span>PRODUCTOS</span>
                    </li>
                    <li id="btn_new_client" style="background: #49c75f;" class="flex-item opciones" value ="">
                        <i class="fa fa-user-plus fa-3x" aria-hidden="true" style="color:#1f7dc1"></i>
                        <span>AGREGAR CLIENTE</span>
                    </li>
                    <?php
                       if(!in_array("MS", $funciones)){ 
                          echo '<li id="btn_new_mesa" style="background: #1f7dc1;" class="flex-item opciones" value ="">
                                <i class="fa fa-th-large fa-3x" aria-hidden="true" style="color:#d64f4f"></i>
                                <span>CREAR MESA</span>
                            </li>
                            <li id="btn_print" style="background: #fbc443;" class="flex-item opciones" value ="">
                                <i class="fa fa-print fa-3x" aria-hidden="true" style="color:#d64f4f"></i>
                                <span>REIMPRIMIR</span>
                            </li>';                                   
                       }
                    ?>
                    <li id="opc4" style="background: #0c9ee6;" class="flex-item opciones" value ="">
                        <i class="fa fa-user-circle fa-3x" aria-hidden="true" style="color:#040806"></i>
                        <span>AUSENTE</span>
                    </li>
                </ul>
            </div>
        </div>
        <div  class="col-md-4 resgrue">
            <div class="lineapro1" style="height: 56%; border-top-right-radius: 10px; border-top-left-radius: 10px; ">
                <h4 id="ver_fact" class="htitulo" style="height: 30px">FACTURA</h4>
                <div id="msg_pedido" style="text-align: center;margin-top: 15%; color: gray;">
                    <i class="fa fa-exclamation-circle fa-5x" aria-hidden="true"></i>
                    <h3> CREAR UN NUEVO PEDIDO </h3>
                </div>
                <div id='itemsventa'>
                <table style="margin-bottom: 0px;" class="table disable" id="detalles">
                    <thead>
                        <tr>
                            <th class="col-md-6">Nombre</th>
                            <th class="col-md-2">Vlr. Unit</th>
                            <th class="col-md-1">Cant.</th>
                            <th class="col-md-3">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
            </div>  
            <div class="lineapro1" style="height: 44%; border-top-right-radius: 10px; border-top-left-radius: 10px;">
                <div class="row-menu br-down resumen">
                    <table id="table-summary" class="table table-striped table_fact">
                        <thead>
                            <th id="nomcl" colspan="3" style="text-align: center; text-transform: uppercase;"></th>
							
                        </thead>
                        <tbody>
                            <tr><td class="col-md-5">Items</td><td class="col-md-6" name="tot_cant">0</td><td></td></tr>
                            <tr><td class="col-md-5">Subtotal</td><td class="col-md-6" name="tot_sub">$0.00</td><td></td></tr>
                            <tr><td class="col-md-5">IVA (+) </td><td class="col-md-6" name="tot_iva">$0.00</td><td></td></tr>
                            <tr><td class="col-md-5">Imp. Consumo (+)</td><td class="col-md-6" name="tot_impo">$0.00</td><td></td></tr>
                            <tr><td class="col-md-5">Rete Fuente</td><td class="col-md-6" name="tot_retef">$0.00</td><td></td></tr>
                            <tr style="display:none;"><td class="col-md-5"></td><td class="col-md-6" name="tot_reteiv">$0.00</td><td></td></tr>
                            <tr style="display:none;"><td class="col-md-5"></td><td class="col-md-6" name="tot_reteic">$0.00</td><td></td></tr>
                            <tr style="<?php if(!in_array('AD', $funciones)){echo 'display:none;';}?> "><td class="col-md-5">Otros Dsto(-) </td><td class="col-md-6" name="tot_dsto">$0.00</td>
                            <td class="col-md-1" style=" vertical-align: middle; text-align: center; "><i id="<?php if(in_array('AD', $funciones)){echo 'eddi2';}?>" class="fas fa-pen"></i></td></tr>
                            <tr><td class="col-md-5">Propina </td><td class="col-md-6" name="tot_pro">$0.00</td>
                            <td class="col-md-1" style="vertical-align: middle; text-align: center;"><i id="eddi" class="fas fa-pen"></i></td></tr>
                            <tr><td class="col-md-5">TOTAL</td><td class="col-md-6" name="tot">$0.00</td><td></td></tr>

                        </tbody>
                    </table>
                </div>
                <?php
                   if(!in_array("MS", $funciones)){ 
                     echo '<div class="btn-group" role="group" style="display:flex; justify-content: center; width: 100%; margin-top: 10px;"><button type="button" class="btn btn-lg btn-success" id="btnModalPagar" style="padding: 8px 8px;" disabled=""><i class="fas fa-credit-card"></i> Pagar </button><button type="button" class="btn btn-lg btn-primary" id="btnsave" style="padding: 8px 8px;" disabled><i class="fa fa-save"></i> Guardar </button><button type="button" class="btn btn-lg btn-warning" id="btnpreimp" style="padding: 8px 8px;" disabled><i class="fa fa-print"></i> Pre-Factura </button><button type="button" class="btn btn-lg btn-dark " id="btn_add_obs" style="padding: 8px 8px;" ><i class="far fa-comment-alt control-info-icon"></i> Obs.</button></div>';  
                   }
                ?>
            </div>
        </div>
        <div  class="col-md-5">
            <div class="lineapro tu" style="BACKGROUND: rgb(219, 225, 228); border-top-right-radius: 10px; border-top-left-radius: 10px;">
                <div style="height: 45%; ">
                    <h5 class="htitulo" >CATEGORIAS</h5>
                    <ul class="flex-container" style="width: 100%; height: 87%; position: relative;" id="Demo_scroll1"> 
                    <?php

                      

                       

                        
      $nm_select = "SELECT menu_res, (SELECT descripcion FROM res_categoria_menu WHERE id = menu_res) as nom 
                       FROM articulo WHERE (tipo_art_restaurante = 2  OR tipo_grup = 1) and menu_res>0 and centrocost = $this->sc_temp_usr_empresa 
                       group by menu_res order by nom"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_medios = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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

                       if(!empty($this->ds_medios )){ 
                           $rand = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'a', 'b', 'c', 'd', 'e', 'f');
                           foreach($this->ds_medios  as $medio){                         
$color =
$this->generar_color('#'.$rand[rand(0,15)].$rand[rand(0,15)].$rand[rand(0,15)].$rand[rand(0,15)].$rand[rand(0,15)].$rand[rand(0,15)]);
     echo '<li style="background: ' .$color . '" class="flex-item4 grupores" value = "'. $medio[0] . '">' . $medio[1] . '</li>';
                           }                                    
                       }else{
                           
                           echo "<h4> No se encontraron tipos de producto registrados </h4>";
                       }
                    ?>
                    </ul>
                </div>
                <div style="height: 55%; ">
                    <h5 class="htitulo">PRODUCTOS</h5>
                    <ul id="subgrupo" style="width: 100%; height: 90%; position: relative;" class="flex-container"> 
                                                
                    </ul>
                </div>
            </div>
        </div>
    </div>

    
    <!-- MODALES -->
    <!-- MODAL-NORMAL-edit -->          
    <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" style="width: 400px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">OBSERVACION</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="comment">OBSERVACION:</label>
                        <textarea class="form-control" rows="2" id="sim_obs"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" id="btn-simple_cancel">Cancelar</button>
                    <button type="button" data-idped="" data-idpro="" class="btn btn-primary" id="btn-simple">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODAL-NORMAL -->           
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" style="width: 90%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalcomer">Contenido</h4>
                    <li class="disable" id="id_tmpcomer" value=""></li>
                </div>
                <div class="modal-body">
                    <div style="height: 320px;">
                    <table  class="table table-fixed2" id="contenido_pro">
                        <thead>
                            <tr>
                                <th class="col-md-3">Nombre</th>
                                <th class="col-md-2">Existencia</th>
                                <th class="col-md-1">Cantidad</th>
                                <th class="col-md-3">Observacion</th>
                                <th class="col-md-2">Opciones</th>
                                <th class="col-md-1"></th>
                            </tr>
                        </thead>
                        <tbody style="height: 280px !important;">
                            
                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" id="btn-comer_cancel">Cancelar</button>
                    <button type="button" data-idped="" data-idpro="" class="btn btn-primary" id="btn-comer">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    
   <!-- MODAL-COMBO --> 
    <div class="modal fade" id="mycombo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" style="width: 90%;">
            <div class="modal-content">
            
            </div>
        </div>
    </div>
    
    <!-- MODAL IMPRIMIR -->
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
                                <label class="checkbox-inline">Nº FACTURA o COMANDA:
                                    <input style="width: 100%;" type="text" class="form-control" id="ped_imp" required>
                                </label>
                                <label class="checkbox-inline">
                                    <input type="radio" name="tipo_print" value="F" checked> FACTURA
                                </label>
                                <label class="checkbox-inline">
                                    <input type="radio" name="tipo_print" value="C" checked> COMANDA
                                </label>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <div class="col-md-4">
                        <input id="s_comed" type="checkbox" name="s_comed" value="1" style="">
                        <span style="font-size: 15px; font-weight: bold;">Servicio Comedor</span>
                    </div>
                    <div class="col-md-8">  
                        <button type="button" class="btn btn-success" id="imp_ped_ult">ULT. FACTURA</button>
                        <button type="button" class="btn btn-primary" id="imp_ped">IMPRIMIR</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    </div>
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
                    <h4 class="modal-title" id="myModalLabel">Productos Disponible</h4>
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
                                    <th>Precio</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    
    <!-- MODAL PAGAR -->
    <div class="modal fade" id="modalPagar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" >
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-7">
                            <!--- TABLA DE RESULTADOS -->
                            <div class='scrollable-med pago_detalles_container' style="overflow-y: auto;">
                                <div class="container-capa disable" id="pago_anticipos">
                                    <div class="scrollable-mini">
                                        <table class="table table-striped" id="detalles_anticipo">
                                            <caption>Anticipos del cliente</caption>
                                            <thead>
                                                <tr>
                                                    <th>valor a descontar</th><th>saldo</th><th>saldo restante</th><th>Codigo anticipo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class='flex-row' id="anticipos_panel">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-primary btn-lg" id="btn_ant_save" > <i class="far fa-save" aria-hidden="true" ></i> </button>
                                            <button type="button" class="btn btn-danger btn-lg"id="btn_ant_cancel" > <i class="fa fa-times" aria-hidden="true" ></i>  </button>
                                            <button type="button" class="btn btn-warning btn-lg" data-toggle="tooltip" data-placement="top" title="Actualizar anticipos" id="btn_ant_refresh" > <i class="fas fa-sync-alt" aria-hidden="true"></i>  </button>
                                        </div>
                                        <div class="container-resume">
                                            <span>Total anticipo: </span>
                                            <h3 id="tot_anticipos" class="tot_panel">$0</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-capa disable" id="notas_credito">
                                    <div class="scrollable-mini">
                                        <table class="table table-striped" id="lista_notas">
                                            <caption>Notas de crédito</caption>
                                            <thead>
                                                <tr>
                                                    <th>valor a descontar</th><th>saldo</th><th>saldo restante</th><th>Código Nota</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class='flex-row' id="notas_panel">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-primary btn-lg" id="btn_nota_save" > <i class="far fa-save" aria-hidden="true" ></i> </button>
                                            <button type="button" class="btn btn-danger btn-lg"id="btn_nota_cancel" > <i class="fa fa-times" aria-hidden="true" ></i>  </button>
                                            <button type="button" class="btn btn-warning btn-lg" title="Actualizar notas" id="btn_nota_refresh" > <i class="fas fa-sync-alt" aria-hidden="true"></i>  </button>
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
                                 
      $nm_select = "SELECT * FROM medios_pago where tipo_medio != 5 and estado = 1"; 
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
                                        if(!empty($id_medio)){
                                             
      $nm_select = "SELECT id_comi,tarjeta FROM comision_bancos WHERE tipo=".$medio[0]." 
										and sede in (0,$sedx)"; 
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
                                            if(($medio[2] == 1) && ($encontrado == false)){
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
                                                    $medio_defecto["clase"] = "no hay";
                                                }
                                            }

                                            if(!empty($this->ds_comi )){
                                                foreach($this->ds_comi  as $operador){
                                                    $id = $operador[0];
                                                    $tarjeta = $operador[1];
                                                    if($medio[2] == 1){
                                                        echo "<button data-mid='M$iter_medio' class='opcion_pago ".$medio_defecto['clase']."' data-medio='$id_medio' data-id='$id' data-tipo='$tipo_medio'><h5 name='operador_nombre'>$tarjeta</h5><h6 name='medio_nombre'>$nombre_medio</h6></button>";
                                                    }else{
                                                        echo "<button data-mid='M$iter_medio' class='opcion_pago' data-medio='$id_medio' data-id='$id' data-tipo='$tipo_medio'><h5 name='operador_nombre'>$tarjeta</h5><h6 name='medio_nombre'>$nombre_medio</h6></button>";
                                                    }
                                                    $iter_medio++;
                                                }
                                            }else{
                                                if($medio[2] == 1){
                                                    echo "<button data-mid='M$iter_medio' class='opcion_pago ".$medio_defecto['clase']."' data-medio='$id_medio' data-id='0' data-tipo='$tipo_medio'><h5 name='medio_nombre'>$nombre_medio</h5></button>";  
                                                }else{
                                                    echo "<button data-mid='M$iter_medio' class='opcion_pago' data-medio='$id_medio' data-id='0' data-tipo='$tipo_medio'><h5 name='medio_nombre'>$nombre_medio</h5></button>";
                                                }
                                                $iter_medio++;
                                            }

                                        }
                                    }

                                }
                                echo "<button data-mid='M$iter_medio' class='opcion_pago' data-medio='3' data-id='0' data-tipo='3'><h5 name='medio_nombre'>CREDITO</h5></button>";
                                ?>
                            </div> <!-- cont_pagos -->
                            <div class="box-0">
                                <form id="form_tipo_venta">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="number" min="0" class="form-control" name="monto" id="monto" placeholder="Ingrese monto" required>
                                            <span class="input-group-btn">
                                                <button type="submit" id="btn_add_pago" class="btn btn-info" disabled>Agregar pago</button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-6">
                                            <label class="control-label" for="hab_tipo" style="font-size: 15px; font-weight: bold;">Resolución</label>
                                            <?php 
                                                
      $nm_select = "SELECT id_factp,concat(prefijo,' - ',
                                                CASE
                                                    WHEN res_electronica = 1 THEN 'ELECTRONICA'
                                                    WHEN res_electronica = 2 THEN 'POS'
                                                    WHEN res_electronica = 4 THEN 'PAPEL'
                                                    ELSE 'COMPUTADOR'
                                                END ) FROM factura_parametros WHERE idcentrocosto IN (0,$cc) 
                                                AND movimiento NOT IN (3,4,7) 
                                                and cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW())"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_reso = array();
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
                        $this->ds_reso[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_reso = false;
          $this->ds_reso_erro = $this->Db->ErrorMsg();
      } 
;

                                               if(!empty($this->ds_reso )) {
												  echo '<div class="input-group" style="margin-bottom: 8px;">';
                                                  echo '<select id="cli_resol" class="form-control selectpicker input-sm" name="cli_resol" disabled>';
                                                  echo "<option value='0'></option>";
                                                  foreach($this->ds_reso  as $tipos){
                                                    echo "<option value='".$tipos[0]."'>".$tipos[1]."</option>";
                                                  }
                                                  echo '</select>';
												  echo '<span class="input-group-btn">
														<button id="btn_cli_resol" class="btn" type="button" style="margin-left: 1px;" title="habilitar cambio de resolución">
															<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
														</button>
													  </span>
													</div>';
                                               }
                                            ?>                                            
                                            
                                            <input id="s_comedor" type="checkbox" name="s_comedor" value="1">
                                            <span style="font-size: 15px; font-weight: bold;">Servicio Comedor</span>
                                        </div>
                                        <div class="col-md-6">
                                            
                                            <?php 
                                                
      $nm_select = "
											   		SELECT 
														b.id,
														c.habitacion_id,
                                                		(SELECT 
															concat(d.codigo, ' (', b.serial, ')  - ', UPPER((select razon_social from clientes where id_cliente=b.cliente_id))) from hotel_habitaciones d where d.id=c.habitacion_id),
                                                		b.cliente_id 
													FROM 
														hotel_chekin_habitaciones c 
														join hotel_checkin b ON (c.chekin_id = b.id) 
													WHERE 
														b.estado = 1 
													group by c.habitacion_id, b.cliente_id
												"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipoh = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipoh[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipoh = false;
          $this->ds_tipoh_erro = $this->Db->ErrorMsg();
      } 
;

                                               if(!empty($this->ds_tipoh )){
                                                   
                                                  echo'<label class="control-label" for="hab_tipo" style="font-size: 15px; font-weight: bold;">Cargar Habitacion</label>';
                                                  echo '<select id="habitacion" class="form-control selectpicker input-sm" name="habita">';
                                                  echo "<option value=''></option>";
                                                  foreach($this->ds_tipoh  as $tipos){
                                                    echo "<option data-cli='".$tipos[3]."' data-hab='".$tipos[1]."' value='".$tipos[0]."'>".$tipos[2]."</option>";
                                                  }
                                                  echo '</select>';
                                               }
                                            ?>
											<input type="text" class="form-control" name="vendedor" id="vendedor" placeholder="escribir vendedor..." style="margin-top: 10px;">
                                        </div>

                                        <input type="hidden" name="tipo_venta" value="5" checked>
                                        <input type="hidden" name="tipo_venta_mov" value="1" checked>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <div class='panel_summary'>
                        <div style="width: 16% !important;">
                            <div class="form-group">
                                <label for="usr">Mesa:</label>
                                <input min="0" value="0" type="number" class="form-control" id="localizador" disabled>
                            </div>
                        </div>
                        <div>
                            <strong>Valor pagado: </strong>
                            <h3 id="pago_total"></h3>
                        </div>
                        <div>
                            <strong>Valor pendiente: </strong>
                            <h3 id="pago_pendiente"></h3>
                        </div>
                        <div>
                            <strong>Cambio: </strong>
                            <h3 id="pago_cambio"></h3>
                        </div>
                        <div>
                            <strong>Total a pagar: </strong>
                            <h3 id="aPagar"></h3>
                        </div>
                    </div>
                    <?php 
                       if($vhtl==1){
                    echo'
                    <div class="btn-group" style="width: 15%;margin-left: 2%;text-align: left;">
                        <div class="control-info-body"><strong>Fecha Factura</strong>
                            <input id="fecha_fact" name="fecha_fact" type="date" style="margin-bottom: 5px;background-color: #fff;background-image: none;border: 1px solid #ccc;border-radius: 4px;width: 90%;" >
                        </div>
                    </div>';
                        }
                    ?>
                    <div class="btn-group" role="group" style="width: 20%">
                        <button type="button" class="btn btn-success btn-lg" id="pagar"><i class="fa fa-money" aria-hidden="true"></i> Pagar</button>
                        <button type="button" class="btn btn-success btn-lg disable" id="findom"><i class="fa fa-money" aria-hidden="true"></i> Finalizar</button>
                        <button type="button" class="btn btn-default btn-lg" data-dismiss="modal"><i class="fa fa-angle-left" aria-hidden="true"></i> volver</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODAL-ERRORES -->  
    <div class="modal fade bs-example-modal-sm" id="modal_info" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">

            </div>
        </div>
    </div>
   
    <!-- MODAL CREAR CLIENTE -->    
<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
   <div class="modal-dialog" role="document" style="width: 50%;">
      <div class="modal-content">
         <div class="modal-body">
            <form class="form-horizontal" id="form_new_client" action="#">
               <fieldset>
                  <legend>CREAR CLIENTE</legend>
                  <div class="row">
                     <div class="col-sm-5">
                        <label class="control-label" for="type_id">Tipo de identificación <b style="color:red;">*</b></label>
                        <select id="type_id" class="form-control selectpicker input-sm" name="type_id" required></select>
                     </div>
                     <div class="col-sm-7">
                        <label class="control-label" for="number_id">Identificación <b style="color:red;">*</b></label>
                        <input class="form-control input-sm" min="0" type="number" id="number_id" name="number_id" required>
                        <span id="help_cedula" class="help-block" style="display:none;">Validación de usuarios</span>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-sm-4">
                        <label class="control-label" for="cliente_cuenta">Tipo de cuenta</label>
                        <?php 
                            
      $nm_select = "SELECT id_t, tipo FROM tipo_cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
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
                              echo '<select id="cliente_cuenta" class="form-control selectpicker input-sm" name="cliente_cuenta">';
                              echo "<option value=''></option>";
                            foreach($this->ds_cuentas  as $cuenta){
                              echo "<option value='".$cuenta[0]."'>".$cuenta[1]."</option>";
                            }
                            echo '</select>';   
                           }else{
                              echo '<select id="cliente_cuenta" class="form-control selectpicker input-sm" name="cliente_cuenta" disabled>';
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
                         
      $nm_select = "SELECT id, descripcion FROM regimen"; 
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
                          echo '<select id="cliente_regimen" class="form-control selectpicker input-sm" name="cliente_regimen">';
                            echo "<option value='-1'></option>";
                          foreach($this->ds_regimen  as $regi){
                            echo "<option value='".$regi[0]."'>".$regi[1]."</option>";
                          }
                          echo '</select>';
                          
                        }else{
                          echo '<select id="cliente_regimen" class="form-control selectpicker input-sm" name="cliente_regimen" disabled>';
                          echo "<option value='0'>NO EXISTEN CUENTAS</option>";
                          echo '</select>';
                        }
                       ?>
                    </div>
                  </div>
                  <div class="row razon_c">
                     <div class="col-sm-6">
                        <label class="control-label" for="primer_nombre">Primer nombre <b style="color:red;">*</b></label>
                        <input style="text-transform: uppercase;"class="form-control input-sm" type="text" id="primer_nombre" name="primer_nombre" required>
                     </div>
                     <div class="col-sm-6">
                        <label class="control-label" for="segundo_nombre">Segundo nombre</label>
                        <input style="text-transform: uppercase;" class="form-control input-sm" type="text" id="segundo_nombre" name="segundo_nombre">
                     </div>
                  </div>
                  <div class="row razon_c">
                     <div class="col-sm-6">
                        <label class="control-label" for="primer_apellido">Primer apellido <b style="color:red;">*</b></label>
                        <input style="text-transform: uppercase;" class="form-control input-sm" type="text" id="primer_apellido" name="primer_apellido" required>
                     </div>
                     <div class="col-sm-6">
                        <label class="control-label" for="segundo_apellido">Segundo apellido</label>
                        <input style="text-transform: uppercase;" class="form-control input-sm" type="text" id="segundo_apellido" name="segundo_apellido">
                     </div>
                  </div>
                  <div class="row razon_e">
					  <div class="col-sm-12">
						<label class="control-label" for="razon_empresa">Razón social <b style="color:red;">*</b></label>
						<input class="form-control input-sm" type="text" id="razon_empresa" name="razon_empresa">
					  </div>
                  </div>
               </fieldset>
               <fieldset>
                  <legend>Información de contacto</legend>
                  <div class="row">
                     <div class="col-sm-4">
                        <label class="control-label" for="telefono">Teléfono</label>
                        <input class="form-control input-sm" type="text" id="telefono" name="telefono">
                     </div>
                     <div class="col-sm-8">
                        <label class="control-label" for="email">Email <b style="color:red;">*</b></label>
                        <input class="form-control input-sm" type="mail" id="email" name="email" required>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-sm-12">
                        <label class="control-label" for="direccion">Dirección</label>
                        <input class="form-control input-sm" type="text" id="direccion" name="direccion">
                     </div>
                  </div>
               </fieldset>
				<div class="row">
				 <div class="col-sm-12">
					<p class="control-label" for="direccion">Los campos marcados con <b style="color:red;">*</b> son obligatorios</p>
				 </div>
			  </div>
               <input type="submit" style="display:none;" id="btn_submit_client">
            </form>
            <script>
               $(function(){
                    $.ajax({
						type: 'POST',
						dataType: 'json',
						url: '../service_restaurante_mesa/index.php',
						data: {funcion: "getTypeID"},
						success: function(res){
							var tipos = res.data;
							$("#form_new_client #type_id").append($("<option value=''></option>"));
							tipos.forEach(function(T){
								var selector = '<option value="'+T[0]+'">'+T[1]+'</option>';
								$("#form_new_client #type_id").append($(selector));
							});
						},
						error: function( jqXHR, textStatus, errorThrown ) {
							if (jqXHR.status === 0) {
								swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
							} else if (jqXHR.status == 404) {
								swal("Error!","Pagina no encontrada");
							} else if (jqXHR.status == 500) {
								swal("Error!","Error interno del servidor");
							} else if (textStatus === 'timeout') {
								swal("Error!","Error tiempo de espera.");
							} else if (textStatus === 'abort') {
								swal("Error!","Error peticion abortada.");
							} else {
								swal("Error!","Error no detectado: " + jqXHR.responseText);
							}   
						}
				   });
               
               });
               
            </script>
         </div>
         <div class="modal-footer" style=" text-align: center;">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btn-save-client">Registrar</button>
         </div>
      </div>
   </div>
</div>
    
        <!-- MODAL CREAR mesa -->   
<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
   <div class="modal-dialog" role="document" style="width: 600px;">
      <div class="modal-content">
         <div class="modal-body">
            <div style="height: 50%; ">
                <div class="col-sm-8">
                    <h5 class="htitulo">MESAS</h5>
                    <ul id="mesas_creadas" style="width: 100%; height: 85%; position: relative;" class="flex-container"> 

                    </ul>
                </div>
                <div class="col-sm-4">
                    <h5 class="htitulo">Opciones</h5>
                    <ul id="opc_mesas_creadas" style="width: 100%; height: 85%; position: relative; align-content: center; padding-left: 25%; padding-right: 20%;" class="flex-container"> 
                        <li name="eli" style ="background: #f14343" class="flex-iteme1 mesa_o" value ="" >ELIMINAR</li>
                        <li name="act" style ="background: #49c75f" class="flex-iteme1 mesa_o" value ="" >ACTIVAR</li>
                        <li name="des" style ="background: #fbc443" class="flex-iteme1 mesa_o" value ="" >DESACTIVAR</li>
                    </ul>
                </div>
            </div>
            <form class="form-horizontal" id="form_new_mesa" action="#">
               <fieldset>
                  <legend>CREAR MESA</legend>
                  <div class="row">
                     <div class="col-sm-3">
                        <label class="control-label" for="n_tipo">Categoria</label>
                        <select id="n_tipo" class="form-control selectpicker input-sm" name="n_tipo" required>
                            <option value=""></option>
                            <option value="1">Normal</option>
                            <option value="2">Especial</option>
                        </select>
                     </div>
                     <div class="col-sm-3">
                        <label class="control-label" for="n_mesa">Nº Mesa</label>
                        <input style="width: 50%;"class="form-control input-sm"min="1" type="number" id="n_mesa" name="n_mesa" required>
                        <span id="help_mesa" class="help-block" style="display:none;">Validación de mesa</span>
                     </div>
                      <div class="col-sm-3">
                        <label class="control-label" for="n_capacidad">Capacidad</label>
                        <input class="form-control input-sm" type="number" id="n_capacidad" name="n_capacidad">
                     </div>
                  </div>
               </fieldset>
               <input type="submit" style="display:none;" id="btn_submit_mesa">
            </form>
         </div>
         <div class="modal-footer" style=" text-align: center;">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btn-save-mesa">Registrar</button>
         </div>
      </div>
   </div>
</div>

    
    <div class="modal fade" id="modalcliente" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="col-sm-4">
                        <h4 class="modal-title" id="myModalLabel">Crear Pedido</h4>
                    </div>
                    <div class="col-sm-2" style=" background: #71cc2e; text-align: center; color: white;">
                        <h5 class="modal-title" id="myModalLabel"><b>LIBRE</b></h5>
                    </div>
                    <div class="col-sm-2" style="background: #d64f4f; text-align: center; color: white;">
                        <h5 class="modal-title" id="myModalLabel"><b>OCUPADA</b></h5>
                    </div>
                    <div class="col-sm-3" style="background: #fbc443; text-align: center; color: white;">
                        <h5 class="modal-title" id="myModalLabel"><b>SELECCIONADO</b></h5>
                    </div>
                    <li class="disable" id="mesa_select" value=""></li>
                </div>
                <div class="modal-body">
                    <div style="height: 45%; ">
                        <h5 class="htitulo">MESAS</h5>
                        <ul id="mesas" style="width: 100%; height: 90%; position: relative;" class="flex-container"> 

                        </ul>
                    </div>
                    <div id="client_pedido" style="width:100%; margin: 0 auto;">
                        <form class="form-horizontal" id="form_tipo_cli ">
                            <fieldset>
                                <legend align="center">Cliente</legend>
                                <div align="center" class="row">
                                    <div class="col-sm-12">
                                        <label class="control-label" for="auto_cli"> NOMBRE o IDENTIFICACION:</label>
                                        <input style="text-transform: uppercase; width: 50%;" type="text" class="form-control input-sm" id="auto_cli" required>
                                    </div>
                                </div>
                            </fieldset>                         
                        </form>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <button type="button" class="btn btn-primary" id="save_cli">Crear</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modalcliente2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <li class="disable" id="mesa_select" value=""></li>
                </div>
                <div class="modal-body">
                    <div >
                        <h5 class="htitulo">DOMICILIOS</h5>
                        <form class="form-horizontal" id="form_new_dom" action="#">
                       <fieldset>
                        <legend>Información de contacto</legend>
                         <div class="row">
                             <input class="disable" type="text" id="cliente3" name="cliente3">
                             <div class="col-sm-4">
                                <label class="control-label" for="telefono">Teléfono</label>
                                <input class="form-control input-sm" type="text" id="telefono2" name="telefono" required>
                             </div>
                             <div class="col-sm-8">
                                <label class="control-label" for="cliente2">Cliente Factura</label>
                                <input class="form-control input-sm" type="text" id="cliente2" name="cliente2" >
                             </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-6">
                                <label class="control-label" for="razon_2">Nombre</label>
                                <input class="form-control input-sm" type="text" id="razon_2" name="nombre" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="control-label" for="razon_3">Apellido</label>
                                <input class="form-control input-sm" type="text" id="razon_3" name="apellido" required>
                            </div>
                          </div>   
                          
                          <div class="row">
                             <div class="col-sm-6">
                                <label class="control-label" for="direccion">Dirección</label>
                                <input class="form-control input-sm" type="text" id="direccion2" name="direccion" required>
                             </div>
                             <div class="col-sm-6">
                                <label class="control-label" for="direccion">Inf. adicional</label>
                                <input class="form-control input-sm" type="text" id="direccion3" name="direccion2" >
                             </div>
                          </div>
                          <div class="row">
                             <div class="col-sm-4">
                                <label class="control-label" for="hora_entrega">Hora de Entrega</label>
                                <input class="form-control input-sm" type="time" id="hora_entrega" name="hora_entrega">
                             </div>
                              <div class="col-sm-4">
                                <label class="control-label" for="hora_entrega">Valor Domicilio</label>
                                <input class="form-control input-sm" type="number" id="vlrdom" name="vlrdom" required>
                             </div>
                             <div class="col-sm-4">
                                <label class="control-label" for="tienda">Recoger En Tienda</label>
                                <input class="form-control input-sm" type="checkbox" id="tienda" name="tienda" >
                             </div>

                          </div>

                            
                        
                       </fieldset>
                       <!--fieldset>
                            <legend align="center">Cliente</legend>
                            <div align="center" class="row">
                                <div class="col-sm-12">
                                    <label class="control-label" for="auto_cli"> NOMBRE o IDENTIFICACION:</label>
                                    <input style="text-transform: uppercase; width: 50%;" type="text" class="form-control input-sm" id="auto_cli" required>
                                </div>
                            </div>
                      </fieldset-->   
                    <input type="submit" style="display:none;" id="save_domi">  
                  </form>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <button type="button" class="btn btn-primary" id="btn-save-dom">Crear</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="cobrar_edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 100%;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="col-sm-4">
                        <h4 class="modal-title" id="myModalLabel">Seleccionar Mesa</h4>
                    </div>
                    <div class="col-sm-3" style=" background: #d64f4f; text-align: center; color: white;">
                        <h5 class="modal-title" id="myModalLabel"><b>CON PEDIDO</b></h5>
                    </div>
                    <div class="col-sm-3" style="background: #fbc443; text-align: center; color: white;">
                        <h5 class="modal-title" id="myModalLabel"><b>SELECCIONADO</b></h5>
                    </div>
                    <li class="disable" id="mesa_select_ped" value=""></li>
                    <li class="disable" id="mesa_select_cli" value=""></li>
                    <li class="disable" id="mesa_select_mesa" value=""></li>
                    <li class="disable" id="mesa_select_tip" value=""></li>
                    <li class="disable" id="mesa_select_val" value=""></li>
                    <li class="disable" id="mesa_select_val2" value=""></li>
					<li class="disable" id="mesa_select_nom" value=""></li>
                </div>
                <div class="modal-body" style="padding:0px;">
                    <div style="height: 45%; ">
                        <h5 class="htitulo">MESAS</h5>
                        <ul id="mesas_ped" style="width: 100%; height: 90%; position: relative;" class="flex-container"> 

                        </ul>
                    </div>
                    <div id="client_cambio" style="width:100%; margin: 0 auto;">
                        <form class="form-horizontal" id="form_tipo_cli_cambio" style="margin-bottom:0px;">
                            <fieldset>
                                <legend align="center">Cambiar Cliente</legend>
                                <div align="center" class="row">
                                    <div class="col-sm-12">
                                        <label class="control-label" for="auto_cli_cambio"> NOMBRE o IDENTIFICACION:</label>
                                        <input style="text-transform: uppercase; width: 50%;" type="text" class="form-control input-sm" id="auto_cli_cambio" required>
                                    </div>
                                    <button type="button" class="btn btn-primary" id="save_cli_cam"  style="text-align: center; margin-top: 5px;">Cambiar</button>
                                </div>
                            </fieldset>                         
                        </form>
                    </div>
                </div>
                <div class="modal-footer" style=" text-align: center;">
                    <button type="button" class="btn btn-default" id="delete_cli_ped">Eliminar Pedido</button>
                    <button type="button" class="btn btn-primary" id="save_cli_ped">Agregar o Pagar</button>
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
    
    <!-- Modal Confirm pagina guardada -->
    <div class="modal fade" id="myModal_confirmacion" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" style="margin-top: 15%; margin-left: 48%;">
            <div class="modal-content" style="width: 90;">
                <i dismiss="modal" data-dismiss="modal" class="fa fa-spinner fa-pulse fa-5x fa-fw" style="text-align: center;"></i>
            </div>
        </div>
    </div>

<script>
	
	function waitForImagesToLoad(windowObject, callback) {
		const images = windowObject.document.images;
		let loadedImages = 0;

		const checkAllImagesLoaded = () => {
			loadedImages++;
			if (loadedImages === images.length) {
				callback();
			}
		};

		if (images.length === 0) {
			callback();
		} else {
			for (let i = 0; i < images.length; i++) {
				images[ i].addEventListener('load', checkAllImagesLoaded);
				images[ i].addEventListener('error', checkAllImagesLoaded); 
			}
		}
	}
      
    $(window).ready(function(){
		obtenerUsuarioVendedor ();
        var feok = '<?php echo date("Y-m-d"); ?>';
        $("#fecha_fact").val(feok);
        $("#opc1").data("domi",0);
        $("#opc1").data("valor_dom",0);
        $("#opc1").data("clidom",'');

        $("#btn_add_obs").data("nfel",'');
        $("#btn_add_obs").data("nctg",'');
        $("#btn_add_obs").data("resolu","");

        $(this).keydown(function(e) {

            if(e.ctrlKey && e.keyCode == 77){ 
                e.preventDefault(); 
                $("#fel_cambio").modal('show');
                $("#auto_fel").data("id","0");
                $('#auto_fel').val("");
            }

            if(e.ctrlKey && e.keyCode == 75){ 
                e.preventDefault(); 
                $("#fel_ctg").modal('show');
                $("#auto_ctg").data("id","");
                $('#auto_ctg').val("");

                var fecok = '<?php echo date("Y-m-d"); ?>';
                $("#fech_ctg").val(fecok);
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
        
        var selected = '<?php echo $medio_defecto["clase"]; ?>' ;

        $('#auto_cli').keypress(function(e){
            if(e.which == 13){
                return false;
            }
        });
    
        $('#auto_cli_cambio').keypress(function(e){
            if(e.which == 13){
                return false;
            }
        });
    
        $('#myModal2').on('shown.bs.modal', function () {
            $(".razon_c").removeClass("disable");   
            $(".razon_e").addClass("disable");       
        });
    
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
                    
        $("#number_id").on("change", function(){
            var input = $(this);
            var id_cliente = $(this).val();
            var group = $(this).parent();
            var help = group.find(".help-block");
                if(id_cliente != ""){
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "getClientName", term:id_cliente},
                        success: function(res){
                            if(res.data != null){
                                group.addClass("has-error");
                                group.removeClass("has-success");
                                help.text("¡El numero "+id_cliente+" ya está registrado!");
                                help.show();
                                input.val("");
                            }else{
                                group.removeClass("has-error");
                                
                                help.hide();
                            }
                        },  
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    });
                }
            });
    
        $("#n_mesa").on("change", function(){
            var input = $(this);
            var id_mesa = $(this).val();
            var group = $(this).parent();
            var help = group.find(".help-block");
                if(id_mesa != ""){
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "getMesa", term:id_mesa},
                        success: function(res){
                            if(res.data != null){
                                group.addClass("has-error");
                                group.removeClass("has-success");
                                help.text("Ya está registrado");
                                help.show();
                                input.val("");
                            }else{
                                group.removeClass("has-error");
                                group.addClass("has-success");
                                help.text("Está disponible");
                                help.show();
                            }
                        },  
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    });
                }
            }); 

            $("#modalImp #form_tipo_print #ped_imp").autocomplete({
                source: function( request, response ) {
                   var tip = $('[name*="tipo_print"]:checked').val();
                   $.ajax({
                        url: '../service_restaurante_mesa/index.php',
                        type: 'POST',
                        dataType: "json",
                        data: {
                            funcion: "factura_comanda",
                            term: request.term,
                            tipo: tip
                        },
                        success: function( data ) {
                           response( data.data.slice(0,10) );
                        }
                   });
                }
      
            });
       
            $("#modalcliente #auto_cli").autocomplete({
                source: function (request, response) {
                    var request =  $.ajax({
                        url: '../service_restaurante_mesa/index.php',
                        type: 'POST',
                        dataType: "json",
                        data: {
                                funcion: "buscar_cliente",
                                term: request.term,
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
                focus: function (event, ui) {
                    event.preventDefault();
                    $('#auto_cli').val(ui.item.label);
                    $('#auto_cli').data("id",ui.item.value);
                },
                select: function (event, ui) {
                    event.preventDefault();
                    $('#auto_cli').val(ui.item.label);
                    $('#auto_cli').data("id",ui.item.value);
                },
                enter: function (event, ui) {
                    event.preventDefault();
                    $('#auto_cli').val(ui.item.label);
                    $('#auto_cli').data("id",ui.item.value);
                }
            });
    
            $("#auto_cli_cambio").autocomplete({
                source: function (request, response) {
                    var request =  $.ajax({
                        url: '../service_restaurante_mesa/index.php',
                        type: 'POST',
                        dataType: "json",
                        data: {
                                funcion: "buscar_cliente",
                                term: request.term,
                        }

                    });

                    request.done(function (clientList) {
                        response($.map(clientList.data.slice(0,5), function (client) {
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
    
            $(document).on("click", 'li.select_mesa', function(){
                $('#mesa_select').attr("value",$(this).val());
                $('#client_pedido').removeClass('disable');
                $('li.select_mesa').css("background","#71cc2e");
                $(this).css("background","#fbc443");
                return false;
            });

    
            $(document).on("dblclick", 'li.select_mesa_ped', function(){
                $("#auto_cli_cambio").val("");
                $("#auto_cli_cambio").data("id",0);
                $('#client_cambio').removeClass('disable');
                return false;
            });
    
            $(document).on("click", 'li.select_mesa_ped', function(){
                $('#mesa_select_ped').attr("value",$(this).val());
                $('#mesa_select_cli').attr("value",$(this).attr("data-cli"));
                $('#mesa_select_mesa').attr("value",$(this).attr("data-mesa"));
                $('#mesa_select_tip').attr("value",$(this).attr("data-tip"));
                $('#mesa_select_val').attr("value",$(this).attr("data-val"));
				$('#mesa_select_val2').attr("value",$(this).attr("data-val2"));
				$('#mesa_select_nom').attr("value",$(this).attr("data-nom"));
                $("#save_cli_ped").prop("disabled",false);
                $("#delete_cli_ped").prop("disabled",false);
                $('li.select_mesa_ped').css("background","#d64f4f");
                $(this).css("background","#fbc443");
                $('#client_cambio').addClass('disable');
                return false;
            });
    
            $(document).on("click", 'li.select_mesa_cre', function(){
                $('#opc_mesas_creadas').find('[name=des]').css("display","");
                $('#opc_mesas_creadas').find('[name=act]').css("display","none");
                $('#opc_mesas_creadas').find('[name=eli]').attr("value",$(this).val());
                $('#opc_mesas_creadas').find('[name=act]').attr("value",$(this).val());
                $('#opc_mesas_creadas').find('[name=des]').attr("value",$(this).val());
                $('li.select_mesa_cre').css("background","#71cc2e");
                $('li.select_mesa_cre1').css("background","#d64f4f");
                $(this).css("background","#fbc443");
                return false;
            });
    
            $(document).on("click", 'li.select_mesa_cre1', function(){
                $('#opc_mesas_creadas').find('[name=des]').css("display","none");
                $('#opc_mesas_creadas').find('[name=act]').css("display","");
                $('#opc_mesas_creadas').find('[name=eli]').attr("value",$(this).val());
                $('#opc_mesas_creadas').find('[name=act]').attr("value",$(this).val());
                $('#opc_mesas_creadas').find('[name=des]').attr("value",$(this).val());
                $('li.select_mesa_cre').css("background","#71cc2e");
                $('li.select_mesa_cre1').css("background","#d64f4f");
                $(this).css("background","#fbc443");
                return false;
            });
    
            $(document).on("click", 'li.mesa_o', function(){
                
                var idmesa = $(this).attr("value");
                var metodo = $(this).attr("name");
    
                if( metodo == "eli"){
                    swal({
                      title: '¿Esta seguro que desea eliminar esta mesa?',
                      type: 'warning',
                      showCancelButton: true,
                      confirmButtonColor: '#3085d6',
                      cancelButtonColor: '#d33',
                      confirmButtonText: 'Yes',
                      cancelButtonText: 'No',
                      confirmButtonClass: 'btn btn-success',
                      cancelButtonClass: 'btn btn-danger',
                      buttonsStyling: false
                    }).then(function () {
                        metodo = "eli";
                        exe();
                    }, function (dismiss) {
                      if (dismiss === 'cancel') {
                        return false;
                      }
                    })  
                }else{
                    exe();
                }
    
                function exe(){
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "opc_mesas", tipo:metodo, id:idmesa},
                        success: function(res){
                            $("#mesas_creadas").empty();
                            if(res.data != null){
                                var tipos = res.data;
                                tipos.forEach(function(T){
                                    if(T[5] == 1){    
        var item_pro = '<li style ="background: #71cc2e" class="flex-iteme select_mesa_cre" value ="' + T[0] + '">MESA ' +T[1]+'</li>';
                                    }
                                    if(T[5] == 2){ 
        var item_pro = '<li style ="background: #d64f4f" class="flex-iteme select_mesa_cre1" value ="' + T[0] + '">MESA ' +T[1]+'</li>';
                                    }                                               
                                    $("#mesas_creadas").append($(item_pro));
                                });
                            }
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    }); 
                }
                return false;
            });
       
            $("li.opciones").each(function(){
                $(this).on("click",function(){
                    if(($(this).attr("id") == "opc1")){
                        $('#client_pedido').addClass('disable');
                        $('#mesa_select').attr("value",'');
                            $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../service_restaurante_mesa/index.php',
                                    data: {funcion: "mesas"},
                                    success: function(res){
                                        $("#mesas").empty();
                                        if(res.data != null){
                                            var tipos = res.data;
                                            tipos.forEach(function(T){
                                                if(T[5] == 1){    
    var item_pro = '<li style ="background: #71cc2e" class="flex-iteme select_mesa" value ="' + T[0] + '">MESA ' + T[1] + '</li>';
                                                }
                                                if(T[5] == 0){
    var item_pro = '<li class="flex-iteme inactivo" value ="' + T[0] + '">MESA ' + T[1] + '</li>';
                                                }
                                                $("#mesas").append($(item_pro));
                                            });                                         
                                            $("#modalcliente").modal('show');
                                            $("#auto_cli").val("");
                                            $("#auto_cli").data("id",0);
                                        }else{
                                            swal("Info","No Hay Mesas Creadas.");
                                        }
                                    },
                                    error: function( jqXHR, textStatus, errorThrown ) {
                                      if (jqXHR.status === 0) {
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                      } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                      } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                      } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                      } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                      } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                      } 
                                   }
                            });       
                        return false;
                    }
					
					
       
                    if($(this).attr("id") == "opc2"){
                         $("#form_new_dom")[0].reset();
                        $("#modalcliente2").modal('show');
                        $("#auto_cli").val("");
                        $("#auto_cli").data("id",0);
                    }
    
                    if(($(this).attr("id") == "opc3")){
                            $('#client_cambio').addClass('disable');
                            $('#mesa_select_ped').attr("value",'');
                            $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../service_restaurante_mesa/index.php',
                                    data: {funcion: "mesa_ocupada"},
                                    success: function(res){
                                        $("#mesas_ped").empty();
                                        if(res.data != null){
                                            var tipos = res.data;
                                            tipos.forEach(function(T){
var item_pro = '<li style ="background: #d64f4f" class="flex-iteme select_mesa_ped" data-val2="'+ T[10] +'" data-val="'+ T[8] +'" data-tip="'+ T[6] +'" data-cli="'+ T[4] +'" data-mesa="'+ T[1] +'" data-nom="'+ T[9] +'" value ="' + T[3] + '">' + T[5] + T[1] + '</li>';
                                                $("#mesas_ped").append($(item_pro));
                                            });
                                            $("#save_cli_ped").prop("disabled",true);
                                            $("#delete_cli_ped").prop("disabled",true);
                                            $("#cobrar_edit").modal('show');
                                        }else{
                                            swal("Info","No Hay Pedidos Realizados.");
                                        }
                                    },
                                    error: function( jqXHR, textStatus, errorThrown ) {
                                      if (jqXHR.status === 0) {
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                      } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                      } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                      } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                      } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                      } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                      } 
                                   }
                            });       
                        return false;
                    }
    
                    if($(this).attr("id") == "opc4"){
                        var idptv =<?php echo $id_ptv; ?>;
                        $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../service_restaurante/index.php',
                                data: {funcion: "ausentar", data : idptv, fun : 'A'},
                                success: function(res){
                                    location.reload();
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                  if (jqXHR.status === 0) {
                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                  } else if (jqXHR.status == 404) {
                                    swal("Error!","Pagina no encontrada");
                                  } else if (jqXHR.status == 500) {
                                    swal("Error!","Error interno del servidor");
                                  } else if (textStatus === 'timeout') {
                                    swal("Error!","Error tiempo de espera.");
                                  } else if (textStatus === 'abort') {
                                    swal("Error!","Error peticion abortada.");
                                  } else {
                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                  } 
                                }
                        });
                    }
       
                    if($(this).attr("id") == "btn_new_client"){
                      $("#myModal2").modal('show');
                    }
    
                    if($(this).attr("id") == "btn_new_mesa"){
                        $('#opc_mesas_creadas').find('[name=des]').css("display","none");
                        $('#opc_mesas_creadas').find('[name=act]').css("display","none");
                        $('#opc_mesas_creadas').find('[name=eli]').attr("value","");
                        $('#opc_mesas_creadas').find('[name=act]').attr("value","");
                        $('#opc_mesas_creadas').find('[name=des]').attr("value","");
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../service_restaurante_mesa/index.php',
                            data: {funcion: "mesas"},
                            success: function(res){
                                $("#mesas_creadas").empty();
                                if(res.data != null){
                                    var tipos = res.data;
                                    tipos.forEach(function(T){
                                        if(T[5] == 1){    
    var item_pro = '<li style ="background: #71cc2e" class="flex-iteme select_mesa_cre" value ="' + T[0] + '">MESA ' +T[1]+'</li>';
                                        }
                                        if(T[5] == 2){ 
    var item_pro = '<li style ="background: #d64f4f" class="flex-iteme select_mesa_cre1" value ="' + T[0] + '">MESA ' +T[1]+'</li>';
                                        }                                               
                                        $("#mesas_creadas").append($(item_pro));
                                    });
                                }
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                if (jqXHR.status === 0) {
                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                } else if (jqXHR.status == 404) {
                                    swal("Error!","Pagina no encontrada");
                                } else if (jqXHR.status == 500) {
                                    swal("Error!","Error interno del servidor");
                                } else if (textStatus === 'timeout') {
                                    swal("Error!","Error tiempo de espera.");
                                } else if (textStatus === 'abort') {
                                    swal("Error!","Error peticion abortada.");
                                } else {
                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                }   
                            }
                        }); 
                      $("#myModal3").modal('show');
                    }
                        
                });
            });
    
            $("#delete_cli_ped").on("click", function(){
				
                var idped = $('#mesa_select_ped').val();
				<?php if((in_array("X", $funciones))){echo "
				$('#cobrar_edit').modal('hide');
				swal({
					  title: 'Codigo de Autorizacion',
					  text: 'Digite Aqui',
					  input: 'password',
					  confirmButtonText: 'Aceptar',
					  showLoaderOnConfirm: true,
					  showCancelButton: true,
					  preConfirm: function (password) {
						return new Promise(function (resolve, reject) {
						  setTimeout(function() {
							if (password  == '".$codig."') {
							   resolve(); 
							} else {
							   reject('Contraseña incorrecta.');
							}
						  }, 100)
						})
					  },
					  allowOutsideClick: false,
					  allowEscapeKey: false
					}).then(function (){";}else{echo "

                        swal({
                            title: '¿Está seguro que desea cancelar el pedido?',
                            type: 'question',
                            showCancelButton: true,
                            confirmButtonClass: 'btn-danger',
                            confirmButtonText: 'OK'
                        }).then(function(){
                    ";}?>
        
						$("#myModal_confirmacion").modal('show');
						$.ajax({
							type: 'POST',
							dataType: 'json',
							url: '../service_restaurante_mesa/index.php',
							data: {funcion: "cancel_pedido", data : idped},
							success: function(res){
								$("#ver_fact").text("FACTURA");
								$("#opc1").attr("value","");
								$("#opc1").data("id_client",0);
								$("#opc1").data("id_mesa",0);
								$("#auto_cli").data("id",0);
								$("#detalles tbody").empty(); 
								$("#comanda tbody").empty();
								$("#msg_pedido").removeClass("disable");
								$("#detalles").addClass("disable");
								summary();
								$("#localizador").val(0);
								refrescar_pagos();
								$("#myModal_confirmacion").modal('hide');
								$("#cobrar_edit").modal('hide');
								$("#btn_add_obs").data("obb","");
							},
							error: function( jqXHR, textStatus, errorThrown ) {
								  if (jqXHR.status === 0) {
									swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
								  } else if (jqXHR.status == 404) {
									swal("Error!","Pagina no encontrada");
								  } else if (jqXHR.status == 500) {
									swal("Error!","Error interno del servidor");
								  } else if (textStatus === 'timeout') {
									swal("Error!","Error tiempo de espera.");
								  } else if (textStatus === 'abort') {
									swal("Error!","Error peticion abortada.");
								  } else {
									swal("Error!","Error no detectado: " + jqXHR.responseText);
								  } 
								$("#myModal_confirmacion").modal('hide');
							}
						});
						return false;
					});

            }); 
    
            $("#save_cli_cam").on("click", function(){
                swal({
                    title: "¿Está seguro que desea cambiar el cliente?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "OK"
                }).then(function(){ 
                    $("#myModal_confirmacion").modal('show');
                    var mesa = $('#mesa_select_ped').val();
                    if($("#auto_cli_cambio").val() != ''){
                        var clie = $('#auto_cli_cambio').data("id");
						$('#mesa_select_nom').attr("value",$("#auto_cli_cambio").val() );
                    }else{
                        var clie = 0;
                    }
                    
                    $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../service_restaurante_mesa/index.php',
                            data: {funcion: "cambio_cliente", pedd : mesa, cliee:clie},
                            success: function(res){
                                if($("#opc1").attr("value") == $('#mesa_select_ped').val()){
                                    $("#opc1").data("id_client",clie);
                                }
                                $('#client_cambio').addClass('disable');
                                $("#myModal_confirmacion").modal('hide');
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                  if (jqXHR.status === 0) {
                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                  } else if (jqXHR.status == 404) {
                                    swal("Error!","Pagina no encontrada");
                                  } else if (jqXHR.status == 500) {
                                    swal("Error!","Error interno del servidor");
                                  } else if (textStatus === 'timeout') {
                                    swal("Error!","Error tiempo de espera.");
                                  } else if (textStatus === 'abort') {
                                    swal("Error!","Error peticion abortada.");
                                  } else {
                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                  } 
                                $("#myModal_confirmacion").modal('hide');
                            }
                    });
                    return false;
                });
            }); 
    
            $("#imp_comanda").on("click", function(){
                if($("#opc1").val() != ""){
                    var ped = $("#opc1").val();
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "print_comanda" , pedido: ped},
                        success: function(res){
                            if(res.data.impresion != ''){
                                var html_obj = $(""+res.data.impresion+"");
                                $("#modalImp").modal("hide");
    
                                const newWin = window.open("", "PRINT1", "height=800,width=800");
                                newWin.document.write(`<html><head><title>` + document.title  + `</title>`);
                                newWin.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } p {font-size: 12px !important;} .item1{font-size: 20px !important; font-weight: bold;} .item2{font-size: 18px !important; padding-left: 12px !important;} .item3{font-size: 16px !important; padding-left: 32px !important;}h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;  } }</style></head><body>`);
                                newWin.document.write(html_obj.html());
                                newWin.document.write(`</body></html>`);
								
								waitForImagesToLoad(newWin, () => {
									newWin.print();
									newWin.close();
								});
                                     
                            }
    
                            if(res.data.bebidas != ''){ 
                                var html_od = $(""+res.data.bebidas+"");
                                $("#modalImp").modal("hide");
    
                                const newWin1= window.open("", "PRINT12", "height=800,width=800");
                                newWin1.document.write(`<html><head><title>` + document.title  + `</title>`);
                                newWin1.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } p {font-size: 12px !important;} .item1{font-size: 20px !important; font-weight: bold;} .item2{font-size: 18px !important; padding-left: 12px !important;} .item3{font-size: 16px !important; padding-left: 32px !important;}h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;  } }</style></head><body>`);
                                newWin1.document.write(html_od.html());
                                newWin1.document.write(`</body></html>`);
								
								waitForImagesToLoad(newWin1, () => {
									newWin1.print();
                                	newWin1.close();
								});
                            } 
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    });
                }                   
            });

            $(document).on("keydown", ".edit.cant", function(e){  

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
        
            $(document).on("keydown", ".edit2.cant", function(e){  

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
		
    
            $("#save_cli_ped").on("click", function(){
                if($('#mesa_select_ped').val() != 0){
                    $("#myModal_confirmacion").modal('show');
                    var mesa = $('#mesa_select_ped').val();
                    var clie = $('#mesa_select_cli').val();
                    var nmesa = $('#mesa_select_mesa').val();
                    var nomcls = $('#mesa_select_nom').attr("value");
					var cliet = $('#mesa_select_val2').val();
                    refrescar();
                    $("#opc1").data("domi",0);
                    $("#opc1").data("valor_dom",$('#mesa_select_val').val());
                    if($("#opc1").data("domi") == 1){$("#btnsave").prop("disabled",false);}

                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "obtener_ped", pedido: mesa},
                        success: function(res){
                            $("#ver_fact").text("FACTURA - MESA "+ nmesa);
                            $("#opc1").attr("value",mesa);
                            $("#opc1").data("id_client",clie);
							$("#opc1").data("id_client-id",cliet);
                            $("#opc1").data("id_mesa",nmesa);
							$("#nomcl").text(nomcls);
							

                            $("#detalles").removeClass("disable");
                            $("#msg_pedido").addClass("disable"); 
                            $("#detalles tbody").empty(); 
                            $("#comanda tbody").empty();
                            $("#localizador").val(0);
                            refrescar_pagos();
                            if(res.data != null){
                                                                
                                var data_t= res.data;
                                data_t.forEach(function(data_row){

                                    var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");   
                                    if(fila_art.length > 0){
                                        var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
                                        cant_anter++;
                                        fila_art.eq(0).find('[name=cant]').val(cant_anter);
                                        fila_art.eq(0).find('[name=cant]').change();
                                        

                                    }else{

                                        var ivvaa = parseFloat(data_row.otro);
                                        var ivvaa2 = parseFloat(data_row.otro2);
                                        if(data_row.bolsa == 1){
                                            var impcom = (1*ivvaa);
                                            var impcom2 = 0;
                                            var sololect = ' readonly';
                                        }else{
                                            ipo_desc = data_row.base;
                                            var impcom=(parseFloat(data_row.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
                                            var impcom2=(parseFloat(data_row.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
                                        }

                                        if(data_row.modi == 1){
                                            var fila = $("<tr data-detped='"+data_row.id_det_ped+"' data-art='"+data_row.id_art+"' class='tr_detalle'><td name='nombre' class='col-md-6'>"+data_row.nombre+"</td><td class='col-md-2' name='vlr_venta'>"+number_for(data_row.vlr_venta)+"</td><td class='col-md-1'><input name='cant' data-id='"+data_row.id_art+"' type='text' value='"+data_row.cant+"' min='0' class='form-control edit2 cant' onclick='this.select()'></input></td><td name='iva' style='display:none;'>"+data_row.iva+"</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td><td name='total' class='col-md-3'>"+number_for1(data_row.total)+"</td><td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td></tr>");


                                        }else{
                                             var fila = $("<tr data-detped='"+data_row.id_det_ped+"' data-art='"+data_row.id_art+"' class='tr_detalle'><td name='nombre' class='col-md-6'>"+data_row.nombre+"</td><td class='col-md-2' name='vlr_venta'>"+number_for(data_row.vlr_venta)+"</td><td class='col-md-1'><input name='cant' data-id='"+data_row.id_art+"' type='text' value='"+data_row.cant+"' min='0' class='form-control edit cant' onclick='this.select()' readonly></input></td><td name='iva' style='display:none;'>"+data_row.iva+"</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td><td name='total' class='col-md-3'>"+number_for1(data_row.total)+"</td><td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td></tr>");
                                        }

                                       
                                        fila.data("cant_inv",data_row.cant_inv);
                                        fila.data("servv",data_row.servicio);
                                        fila.data("bolsa",data_row.bolsa);
                                        fila.data("otro",data_row.otro);
                                        fila.data("otro2",data_row.otro2);
                                        fila.data("costo",data_row.costpro);
                                        fila.data("grupo",data_row.grupo);
                                        fila.data("base",data_row.base);
                                        fila.data("modi",data_row.modi);
                                        
                                        $("#detalles tbody").append(fila);  
											fila.find('[name=cant]').change();
                                    }

                                    setTimeout(function(){
                                      summary();
                                    }, 100);

                                    if(data_row.nivel == 1){
                                        var fila1 = $("<tr data-detped='"+data_row.id_det_ped+"' data-art='"+data_row.id_art+"'><td class='col-md-5' name='nom' style='font-weight: bold;'>"+data_row.nombre+"</td><td class='col-md-5' name='obser'>"+data_row.obser+"</td><td class='col-md-2'><button data-toggle='modal' data-target= '#myModal1' type='button' class='btn btn-info btn_com edit_simple'><i class='fas fa-pen' aria-hidden='true'></i></button><button type='button' class='btn btn-default row_del btn_com'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
                                    }   
                                    if(data_row.nivel == 2){
                                        var fila1 = $("<tr data-detped='"+data_row.id_det_ped+"' data-art='"+data_row.id_art+"'><td class='col-md-5' name='nom' style='font-weight: bold;'>"+data_row.nombre+"</td><td class='col-md-5' name='obser'>"+data_row.obser+"</td><td class='col-md-2'><button data-toggle='modal' data-target= '#myModal' type='button' class='btn btn-info btn_com edit_comer'><i class='fas fa-pen' aria-hidden='true'></i></button> <button type='button' class='btn btn-default row_del btn_com'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
                                    }
                                    if(data_row.nivel == 3){
                                        var fila1 = $("<tr data-detped='"+data_row.id_det_ped+"' data-art='"+data_row.id_art+"'><td class='col-md-5' name='nom' style='font-weight: bold;'>"+data_row.nombre+"</td><td class='col-md-5' name='obser'>"+data_row.obser+"</td><td class='col-md-2'><button type='button' class='btn btn-info btn_com '><i class='fas fa-pen' aria-hidden='true'></i></button> <button type='button' class='btn btn-default row_del btn_com'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
                                    }
                                    $("#comanda tbody").append(fila1);

                                });
                            }else{
                                 setTimeout(function(){
                                  summary();
                                }, 100);
                            }
							$("#btn_add_obs").data("obb","");
                            $("#cobrar_edit").modal('hide');
                            $("#myModal_confirmacion").modal('hide');
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                            $("#myModal_confirmacion").modal('hide');
                        }
                    });
                }else{
                    swal({
                          type: 'info',
                          title: 'Error',
                          text: 'Escoja la mesa'
                        });
                }
                return false;
                                    
            }); 
       
            $("#save_cli").on("click", function(){
                if($('#mesa_select').val() != 0){
                    $("#myModal_confirmacion").modal('show');
                    if($("#auto_cli").val() != ''){
                        var ped = $("#auto_cli").data("id");
                    }else{
                        var ped = 0;
                    }
                    var mesa = $('#mesa_select').val();
                    $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../service_restaurante_mesa/index.php',
                            data: {funcion: "crear_pedido", cliente: ped, mesas: mesa},
                            success: function(res){
                                refrescar();
                                $("#ver_fact").text("FACTURA - MESA "+ res.data.nmesa);
                                $("#opc1").attr("value",res.data.pedido);
                                $("#opc1").data("id_client",res.data.cliente);
                                $("#opc1").data("id_mesa",res.data.nmesa);
                                $("#nomcl").text(res.data.nomcli);
                                $("#detalles").removeClass("disable");
                                $("#msg_pedido").addClass("disable"); 
                                $("#auto_cli").val("");
                                $("#detalles tbody").empty(); 
                                $("#comanda tbody").empty();
                                $("#localizador").val(0);
                                refrescar_pagos();
								summary();
                                $("#modalcliente").modal('hide');
                                var idcliente = res.data.cliente;
    
                                buscar_notas_credito(res.data.identi);

                                $.when(
                                    $.ajax({
                                            type: 'POST',
                                            dataType: 'json',
                                            url: '../blank_service_POS/index.php',
                                            data: {funcion: "getClientAnticipo", id_cliente: idcliente }
                                    })
                                ).then(function(data, status, objRes){
                                    if(objRes.statusText == "OK"){
                                        if(data.data != null){
                                            var lista_anticipos = data.data;
                                            $("#detalles_anticipo tbody").empty();
                                            lista_anticipos.forEach(function(anti){
                                                var col_anticipo = $("<tr class='fila-anticipo'><td class='disable'>"+anti.id_mov+"</td><td><input type='number' min='0' name='monto' class='form-control anticipo-monto' /></td><td class='saldo'>"+number_for(parseInt(anti.saldo))+"</td><td class='saldo-pendiente'>"+number_for(parseInt(anti.saldo))+"</td><td>"+anti.id_ban_caj+"</td><td class='mov_ban_caj disable'>"+anti.id_mov_bancaj+"</td><td class='tipo_fuente disable'>"+anti.tipo_fuente+"</td></tr>");
                                                $("#detalles_anticipo tbody").append(col_anticipo);
                                            });
                                        }
                                    }
                                });
    
                                $("#myModal_confirmacion").modal('hide');
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                if (jqXHR.status === 0) {
                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                } else if (jqXHR.status == 404) {
                                    swal("Error!","Pagina no encontrada");
                                } else if (jqXHR.status == 500) {
                                    swal("Error!","Error interno del servidor");
                                } else if (textStatus === 'timeout') {
                                    swal("Error!","Error tiempo de espera.");
                                } else if (textStatus === 'abort') {
                                    swal("Error!","Error peticion abortada.");
                                } else {
                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                }   
                                $("#myModal_confirmacion").modal('hide');
                            }
                    });
                }else{
                    swal({
                          type: 'info',
                          title: 'Error',
                          text: 'Escoja la mesa'
                        });
                }
                return false;
                                    
            }); 

            var form_dom = document.querySelector("#form_new_dom");
            form_dom.onsubmit = function(){
                $("#myModal_confirmacion").modal('show');
                var array_form = $("#form_new_dom").serializeArray();
                var data_json = {};
                array_form.forEach(function(input){
                    data_json[""+input.name+""] = input.value;
                });
                var idaux = $('#opc1').data('clidom');

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "crear_pedido2", cliente: 0, id_cli : idaux, data: JSON.stringify(data_json) },
                    success: function(res){
                        refrescar();
                        $("#ver_fact").text("FACTURA - DOMICILIO "+ res.data.nmesa);
                        $("#opc1").attr("value",res.data.pedido);
                        $("#opc1").data("id_client",res.data.cliente);
                        $("#opc1").data("id_mesa",res.data.nmesa);
                        $("#opc1").data("domi",1);
                        $("#opc1").data("valor_dom",res.data.valor);
                        $("#detalles").removeClass("disable");
                        $("#msg_pedido").addClass("disable"); 
                        $("#auto_cli").val("");
                        $("#detalles tbody").empty(); 
                        $("#comanda tbody").empty();
                        $("#localizador").val(0);
                        $("#btnsave").prop("disabled", false);
                        refrescar_pagos();
                        summary();
                        $("#modalcliente2").modal('hide');

                        $("#myModal_confirmacion").modal('hide');
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                        $("#myModal_confirmacion").modal('hide');
                    }
                });
                
                $("#form_new_dom")[0].reset();
                return false;
            };

            $("#btn-save-dom").on("click", function(){
               
                 $("#form_new_dom input[type=submit]").click();
            });

            $("#btnsave").on("click", function(){

              var validtp = 0;
              var detallescompra = $("#detalles tbody tr.tr_detalle");
              detallescompra.each(function(){ 
                  if(number_unfor($(this).find('[name*=total]').text()) == 0){
                      validtp = 1;
                      return false;
                  }                   

              });

              if(validtp > 0){
                  swal("Info!", "Hay un producto sin precio");
                  return false;
              }

              $("#localizador").val($("#opc1").data("id_mesa"));
              $("#modalPagar").modal("show");
              $("#pagar").addClass("disable");
              $("#findom").removeClass("disable");

                return false;
            });

            $("#findom").on("click", function(){
                
                swal({
                  title: "¿Está seguro de generar Pedido?",
                  type: "question",
                  showCancelButton: true,
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "OK"
                }).then(function(){

                    var detallesPago = $("table#pago_detalles tbody tr");
                    if(detallesPago.length == 0){
                        swal("Info!", "¡Aun no ha agregado detalles del pago por favor revise!");
                        return false;
                    }

                    if($("#detalles tbody tr.tr_detalle").length > 0){
                        var data_ajax = summaryAJSON2();

                        var tipo_ven = 0;
						var validt = 0;
                        var pagos_array = [];
                        var detallesPago = $("table#pago_detalles tbody tr");
                        if(detallesPago.length > 0){
                            var domic = parseInt($("#opc1").data("valor_dom"));
                            detallesPago.each(function(){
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
                                tipo_ven = (medio != 3) ? 0 : 1;
                                montaux = (medio == 1) ? (monto - parseInt(number_unfor($("#pago_cambio").text()))) : 0;
                                var obj_pago = {"monto":monto, "medio":medio, "operador":operador, "baucher":bauche, "domicilio":domic, "monto_aux":montaux};
                                domic = 0;
                                pagos_array.push(obj_pago);
                            });
							
                        }                            

                        data_ajax["detalles_pago"] = pagos_array;
                        data_ajax["cambio"] = number_unfor($("#pago_cambio").text());
                        data_ajax["tot_pagado"] = number_unfor($("#pago_total").text());
						data_ajax["usuario_vendedor"] = $("#vendedor").data("id");

                        var datajax = JSON.stringify(data_ajax);
                        var tot_pagado= number_unfor($("#pago_total").text());
                        var tot_pagar = number_unfor($("#aPagar").text());

                        if((parseInt(tot_pagar,10) > parseInt(tot_pagado,10)) || validt > 0){
                            swal({
                                title: 'Info!',
                                type: 'info',
                                text: 'NO PUEDE GENERARSE EL PEDIDO, EL MONTO A PAGAR NO CORRESPONDE O DEBE ESCOGER CUENTA',
                                timer: 4000
                            });

                        }else{

                            var obbb='';
                            if($("#btn_add_obs").data("obb") != ''){
                                obbb = $("#btn_add_obs").data("obb");
                            }                                   
                            
                            $("#myModal_confirmacion").modal('show');
                            $("#pagar").prop("disabled",true);
                            $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../service_restaurante_mesa/index.php',
                                data: {funcion:"savedom",data:datajax,obss:obbb},
                                success: function(res){ 

                                    $("#opc1").data("clidom",'');
                                    $("#pagar").prop("disabled",false);
                                    $("#myModal_confirmacion").modal('hide');

                                    if(res.state == 'OK'){
                                        $("#modalPagar").modal("hide"); 
                                    }else{
                                        $("#modalPagar").modal("hide");
                                        alert("Ocurrió un error al ingresar la factura");      
                                    }
                                    refrescar();
                                    refrescar_pagos();
                                },
                                error: function( jqXHR, textStatus, errorThrown ) {
                                    if (jqXHR.status === 0) {
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                    } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                    } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                    } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                    } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                    } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                    }   

                                    $("#myModal_confirmacion").modal('hide');
                                }
                            }); 
                        }
                    }
                });

                return false;
            });
            

             $("#telefono2").autocomplete({
                source: function (request, response) {
                    var request =  $.ajax({
                        url: '../service_restaurante_mesa/index.php',
                        type: 'POST',
                        dataType: "json",
                        data: {
                                funcion: "buscar_cliente2",
                                term: request.term,
                        }

                    });

                    request.done(function (clientList) {
                        response($.map(clientList.data.slice(0,5), function (client) {
                            return {
                                label: client.tel + ' - ' + client.dir,
                                value: client.tel,
                                label2: client.tel,
                                nomb: client.nom,
                                apel: client.ape,
                                dire: client.dir,
                                opcc: client.opc,
                                idd: client.idd
                            }
                        }));
                    });

                    request.fail(function (jqXHR, textStatus, errorThrown) {
                        response({
                            label: 'No Hay Cliente',
                            value: 0,
                            label2: '',
                            nomb: '',
                            apel: '',
                            dire: '',
                            opcc: '',
                            idd: ''
                        });
                    });

                },
                minLength: 2,
                focus: function (event, ui) {
                    event.preventDefault();
                    
                },
                select: function (event, ui) {
                    event.preventDefault();
                    $('#razon_2').val(ui.item.nomb);
                    $('#razon_3').val(ui.item.apel);
                    $('#direccion2').val(ui.item.dire);
                    $('#direccion3').val(ui.item.opcc);
                    $('#telefono2').val(ui.item.label2);
                    $("#opc1").data("clidom",ui.item.idd);
                },
                enter: function (event, ui) {
                    event.preventDefault();
                    $('#razon_2').val(ui.item.nomb);
                    $('#razon_3').val(ui.item.apel);
                    $('#direccion2').val(ui.item.dire);
                    $('#direccion3').val(ui.item.opcc);
                    $('#telefono2').val(ui.item.label2);
                    $("#opc1").data("clidom",ui.item.idd);
                }
            });



            $("#cliente2").autocomplete({
                source: function (request, response) {
                    var request =  $.ajax({
                        url: '../service_restaurante_mesa/index.php',
                        type: 'POST',
                        dataType: "json",
                        data: {
                                funcion: "buscar_cliente",
                                term: request.term,
                        }

                    });

                    request.done(function (clientList) {
                        response($.map(clientList.data.slice(0,5), function (client) {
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
                    $('#cliente2').val(ui.item.label);
                    $('#cliente3').val(ui.item.value);
                },
                select: function (event, ui) {
                    event.preventDefault();
                    $('#cliente2').val(ui.item.label);
                    $('#cliente3').val(ui.item.value);
                },
                enter: function (event, ui) {
                    event.preventDefault();
                    $('#cliente2').val(ui.item.label);
                    $('#cliente3').val(ui.item.value);
                }
            });

       
            var formulario_cliente = document.querySelector("#form_new_client");
                formulario_cliente.onsubmit = function(){
                    $("#myModal_confirmacion").modal('show');
                    var array_form = $("#form_new_client").serializeArray();
                    var data_json = {};
                    if($('#type_id').val() ==5 && $('#number_id').val().toString().length != 9){
                        swal("Info!","NIT INVALIDO");
                        return false;
                    }
                    array_form.forEach(function(input){
                        data_json[""+input.name+""] = input.value;
                    });

                    $.when(
                        $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../service_restaurante_mesa/index.php',
                                data: {funcion: "createClient", data: JSON.stringify(data_json) }
                        })
                    ).then(function(data, status, objRes){
                        if(objRes.statusText == "OK"){
                            if(data.data.inserted){
                                $("#myModal_confirmacion").modal('hide');
                                $("#myModal2").modal('hide');
                                swal({
                                    title: 'El cliente se ha creado con exito!',
                                    type: 'info',
                                    text:  'IDENTIFICACION: ' + data_json["number_id"],
                                    timer: 3000
                                });
                                
                            }else{
                                $("#myModal_confirmacion").modal('hide');
                                swal({
                                    title: 'Ocurrió un error al guardar el cliente!',
                                    text: ' POR FAVOR CONTACTESE CON EL ADMINISTRADOR DEL SISTEMA.',
                                    type: 'error',
                                    timer: 3000
                                });
                            }
                        }else{
                            console.log("error de respuesta al crear cliente");
                            $("#myModal_confirmacion").modal('hide');
                        }
                    });
                    $("#form_new_client")[0].reset();
                    return false;
                };
                
                $("#btn-save-client").on("click", function(){
                     $("#form_new_client input[type=submit]").click();
                });
                
                
                $('#myModal2').on('hide.bs.modal', function () {
                     $("#form_new_client")[0].reset();
                });
    
                var formulario_cliente = document.querySelector("#form_new_mesa");
                formulario_cliente.onsubmit = function(){
                    $("#myModal_confirmacion").modal('show');
                    var array_form = $("#form_new_mesa").serializeArray();
                    var data_json = {};
                    array_form.forEach(function(input){
                        data_json[""+input.name+""] = input.value;
                    });

                    $.when(
                        $.ajax({
                                type: 'POST',
                                dataType: 'json',
                                url: '../service_restaurante_mesa/index.php',
                                data: {funcion: "createMesa", data: JSON.stringify(data_json) }
                        })
                    ).then(function(res, status, objRes){
                        if(objRes.statusText == "OK"){
                            $("#mesas_creadas").empty()
                            if(res.data != null){
                                var tipos = res.data;
                                tipos.forEach(function(T){
                                    if(T[5] == 1){    
    var item_pro = '<li style ="background: #71cc2e" class="flex-iteme select_mesa_cre" value ="' + T[0] + '">MESA '+T[1]+'</li>';
                                    }
                                    if(T[5] == 2){ 
    var item_pro = '<li style ="background: #d64f4f" class="flex-iteme select_mesa_cre1" value ="' + T[0] + '">MESA '+T[1]+'</li>';
                                    }                                               
                                    $("#mesas_creadas").append($(item_pro));
                                });
                                $("#myModal_confirmacion").modal('hide');
  
                            }else{
                                $("#myModal_confirmacion").modal('hide');
                                swal({
                                    title: 'Ocurrió un error al guardar la mesa!',
                                    text: ' POR FAVOR CONTACTESE CON EL ADMINISTRADOR DEL SISTEMA.',
                                    type: 'error',
                                    timer: 3000
                                });
                            }
                        }else{
                            console.log("error de respuesta al crear cliente");
                            $("#myModal_confirmacion").modal('hide');
                        }
                    });
                    $("#form_new_mesa")[0].reset();
                    return false;
                };
                
                $("#btn-save-mesa").on("click", function(){
                     $("#form_new_mesa input[type=submit]").click();
                });
                
                
                $('#myModal3').on('hide.bs.modal', function () {
                     $("#form_new_mesa")[0].reset();
                });
       

                    
       
                    function refrescar_pagos(){
                        $("#pago_total").text('$0');
                        $("#pago_cambio").text('$0');
                        $("#pago_pendiente").text('$0');
                    }
       
                    $('#modalPagar').on('hide.bs.modal', function () {
                        $("table#pago_detalles tbody").empty();
                        $("#pagar").removeClass("disable");
                        refrescar_pagos();
                    });

                    $('#modalPagar').on('shown.bs.modal', function () {

                        var total = number_unfor(number_unfor2($('#table-summary [name="tot"]').text()));
                        var versum = parseInt(total) + parseInt($("#opc1").data("valor_dom"));
                        total = number_for(versum);
                
                        

                        $("#aPagar").text(total);

                        $("#pago_cambio").text("$0");
                        $("#pago_pendiente").text("$0");
                        $("#pago_total").text("$0");

                    });
       
       
                    $("#btnModalPagar").on("click", function(){
    
                        var validtp = 0;
                        var detallescompra = $("#detalles tbody tr.tr_detalle");
                        detallescompra.each(function(){ 
                            if(number_unfor($(this).find('[name*=total]').text()) == 0){
                                validtp = 1;
                                return false;
                            }                   
                        });
    
                        if(validtp > 0){
                            swal("Info!", "Hay un producto sin precio");
                            return false;
                        }
    
                        $("#localizador").val($("#opc1").data("id_mesa"));
                        $("#modalPagar").modal("show");
                        
                        return false;
                    });
    
                     $("#btnpreimp").on("click", function(){


    
                        var validtp = 0;
                        var detallescompra = $("#detalles tbody tr.tr_detalle");
                        detallescompra.each(function(){ 
                            if(number_unfor($(this).find('[name*=total]').text()) == 0){
                                validtp = 1;
                                return false;
                            }                   
                        });
    
                        if(validtp > 0){
                            swal("Info!", "Hay un producto sin precio");
                            return false;
                        }
                        
                        var data_ajax = summaryAJSON();
                        var articulos = filaAJSON2($("#detalles tbody tr.tr_detalle"),"F");
                        if(articulos.length > 0){
                            data_ajax["items"] = articulos; 
                        }
                        data_ajax["idpedido"] = $("#opc1").attr("value");
                        data_ajax["localizador"] = $("#opc1").data("id_mesa");
                        data_ajax["id_cliente"] = $("#opc1").data("id_client");
                        var datajax = JSON.stringify(data_ajax);
    
                        $("#myModal_confirmacion").modal('show');
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../service_restaurante_mesa/index.php',
                            data: {funcion: "pre_impresion" , data: datajax},
                            success: function(res){
                                if(res.data){
                                    if(res.data.impresion != ''){
                                        $("#s_comed").prop('checked', false);
                                        var html_obj = $(""+res.data.impresion+"");
                                        $("#modalImp").modal("hide");
                                        const newWin = window.open("", "_blank");
                                        newWin.document.write(`<html><head><title>` + document.title  + `</title>`);
                                        newWin.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: 'MS Courier New', monospace} p {font-size: 12px !important;}h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{font-size: 12px;text-align: center;}.hfont{font-size: 15px !important;} body{margin:0 !important;padding: 0 !important}  html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .vlr{display:flex;justify-content: space-between;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold;font-size: 14px;} body:after{content: 'COPIA'; font-size: 5em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;position: fixed;top: 33%;right: 0;bottom: 0;left: 0; -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>`);
                                        newWin.document.write(html_obj.html());
                                        newWin.document.write(`</body></html>`);
  
                                        newWin.document.close(); 
                                        newWin.focus(); 
                                        
										
										waitForImagesToLoad(newWin, () => {
											newWin.print();
											newWin.close();
										});
										
                                    }else{
                                        swal("Info!", "No Hay nada que imprimir");
                                    }
                                    $("#myModal_confirmacion").modal('hide');
                                }else{
                                    swal("Info!", "Ocurrió un error al ingresar el numero del pedido");
                                }
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                              if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                              } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                              } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                              } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                              } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                              } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                              } 
                                $("#myModal_confirmacion").modal('hide');
                            }
                        });
                        
                    });
    
                    $("#eddi").on("click", function(){
                        swal({
                            title: 'PROPINA',
                            input: 'number',
                            inputPlaceholder: 'Valor',
                            confirmButtonText: 'Modificar',
                            showLoaderOnConfirm: true,
                            showCancelButton: true,
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if(result){
                                oprr = (parseFloat(($('#table-summary [name="tot_sub"]').text())) + 
                                parseFloat(($('#table-summary [name="tot_iva"]').text())) + parseFloat(($('#table-summary [name="tot_impo"]').text()))) + parseInt(result);

                                rst = parseFloat(number_unfor1($('#table-summary [name="tot_retef"]').text())) +
                                parseFloat(number_unfor1($('#table-summary [name="tot_reteiv"]').text())) +
                                parseFloat(number_unfor1($('#table-summary [name="tot_reteic"]').text()));

                                $('#table-summary [name="tot"]').text(number_for1(Math.round(oprr-rst)));
                                $('#table-summary [name="tot_pro"]').text(number_for2(parseInt(result)));
                            }
                        });
                    });

                    $("#eddi2").on("click", function(){
                        swal({
                            title: 'Otros Descuento',
                            input: 'number',
                            inputPlaceholder: 'Valor',
                            confirmButtonText: 'Modificar',
                            showLoaderOnConfirm: true,
                            showCancelButton: true,
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if(result){
                                oprr = (parseFloat(number_unfor1($('#table-summary [name="tot"]').text()))) - parseInt(result);

                                $('#table-summary [name="tot"]').text(number_for1(Math.round(oprr)));
                                $('#table-summary [name="tot_dsto"]').text(number_for2(parseInt(result)));
                            }
                        });
                    });
       
       
	formulario_pago = document.querySelector("#form_tipo_venta");
	formulario_pago.onsubmit = function(){
		var MID =(typeof $(".opcion_pago.selected").attr("data-mid") !== undefined ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
		var medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== undefined ) ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
		var medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== undefined ) ? $(".opcion_pago.selected").attr("data-id") : 0 ;
		var tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== undefined ) ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
		var medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== undefined ) ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
		var operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== undefined ) ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
		var monto_cant = $("#monto").val();

		if(tipo_medio == 1 || tipo_medio == 3){
			var template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
		}else if (tipo_medio == 6) {
			var bankOptions = '<option value="" disabled selected>Elija cuenta bancaría</option>';

			$.ajax({
				type: 'POST',
				async: false,
				dataType: 'json',
				url: '../blank_service_POS/index.php',
				data: {funcion: "get_cuentas_bancarias"},
				success: function(res){
					res.data.forEach(item => {
						bankOptions += "<option value='"+ item.id +"'>"+ item.nombre +"</option>"
					});
				}
			 });

			template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td><select name='bank_accounts' class='form-control'>"+bankOptions+"</select></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-window-close' aria-hidden='true'></i></button></td></tr>");

		}else{
			var template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td><input name='baucher' type='text' class='form-control bauch'><span id='help_baucher' class='help-block' style='display:none;'></span></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
		}

		template_row.data("id_medio",medio_selected);
		template_row.data("id_operador",medio_operador);
		template_row.data("monto",monto_cant);
		template_row.data("tipo_medio",tipo_medio);

		if($("table#pago_detalles tbody tr").length > 0){
			if(tipo_medio == 1){
				if($("table#pago_detalles tbody tr[data-mid="+MID+"]").length > 0){
					var fila_pagos = $("table#pago_detalles tbody tr[data-mid="+MID+"]");
					var cant_anter = parseInt(number_unfor(fila_pagos.eq(0).find('[name=monto]').text()));
					var tot = number_for(parseInt(cant_anter+parseInt(monto_cant)));
					fila_pagos.eq(0).find('[name=monto]').text(tot);

					fila_pagos.data("monto",number_unfor(tot));

				}else{
					$("table#pago_detalles tbody").append(template_row);
				}
			}else{
				var verifi = parseInt(number_unfor($("#pago_pendiente").text()));
				if(parseInt(monto_cant) > verifi){
					 swal({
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
					 swal({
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
                                    url: '../service_restaurante_mesa/index.php',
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
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                      } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                      } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                      } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                      } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                      } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                      } 
                                    }
                                });
                            }
                        });
                        
                    $("#btn_add_pago").prop("disabled",true);
                            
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
                        var idcliente =  $("#opc1").data("id_client");
                                    $.when(
                                        $.ajax({
                                            type: 'POST',
                                            dataType: 'json',
                                            url: '../blank_service_POS/index.php',
                                            data: {funcion: "getClientAnticipo", id_cliente: idcliente }
                                        })
                                    ).then(function(data, status, objRes){
                                        if(objRes.statusText == "OK"){
                                            if(data.data != null){
                                                var lista_anticipos = data.data;
                                                $("#detalles_anticipo tbody").empty();
                                                lista_anticipos.forEach(function(anti){
                                                    var col_anticipo = $("<tr class='fila-anticipo'><td class='disable'>"+anti.id_mov+"</td><td><input type='number' min='0' name='monto' class='form-control anticipo-monto' /></td><td class='saldo'>"+number_for(parseInt(anti.saldo))+"</td><td class='saldo-pendiente'>"+number_for(parseInt(anti.saldo))+"</td><td>"+anti.id_ban_caj+"</td><td class='mov_ban_caj disable'>"+anti.id_mov_bancaj+"</td><td class='tipo_fuente disable'>"+anti.tipo_fuente+"</td></tr>");
                                                    $("#detalles_anticipo tbody").append(col_anticipo);
                                                });
                                            }
                                        }else{
                                            console.log("error de respuesta al crear cliente");
                                        }
                                    });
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
                    });

                    $(document).on("click", "#btn_ant_save",function(){
                        $(".anticipo-monto").each(function(i,e){
                            $(this).prop("disabled",true);
                        });
                        var res_anticipos = summary_anticipos();
                        if(res_anticipos.tot_asignado > number_unfor($("#aPagar").text())){
                            swal("Error","La cantidad asignada de los anticipos supera al valor total de la venta, no puede haber saldo a favor");
                        }else if(res_anticipos.tot_asignado == undefined || 0 > res_anticipos.tot_asignado){
                            swal("Error","No debe haber cantidades vacias en los abonos de anticipo. ingrese una cantidad");
                        }else{
                            
                            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== undefined ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
                            var medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== undefined ) ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
                            var medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== undefined ) ? $(".opcion_pago.selected").attr("data-id") : 0 ;
                            var tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== undefined ) ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
                            var medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== undefined ) ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
                            var operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== undefined ) ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
                            var monto_cant = res_anticipos.tot_asignado;
                            var template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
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
                    function buscar_notas_credito(idclie){
                            $.when(
                                $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../blank_service_POS/index.php',
                                    data: {funcion: "getClientNotasCre", id_cliente: idclie }
                                })
                            ).then(function(data, status, objRes){
                                if(objRes.statusText == "OK"){
                                    $("#lista_notas tbody").empty();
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
                    });

                    $(document).on("click", "#btn_nota_refresh",function(){
                        $("#tot_notas").text("$0");
                        buscar_notas_credito($("#opc1").data("id_client"));
                    });

                    $(document).on("click", "#btn_nota_save",function(){
                        $(".nota-monto").each(function(i,e){
                            $(this).prop("disabled",true);
                        });
                        var res_notas = summary_notas();
                        if(res_notas.tot_asignado > number_unfor($("#aPagar").text())){
                            swal("Error","La cantidad asignada de las notas crédito supera al valor total de la venta, no puede haber saldo a favor");
                            $(".nota-monto").each(function(i,e){
                                $(this).prop("disabled",false);
                            });
                        }else if(res_notas.tot_asignado == undefined || 0 > res_notas.tot_asignado){
                            swal("Error","No debe haber cantidades vacias en los abonos de notas crédito. ingrese una cantidad");
                            $(".nota-monto").each(function(i,e){
                                $(this).prop("disabled",false);
                            });
                        }else{
                            
                            var MID = (typeof $(".opcion_pago.selected").attr("data-mid") !== undefined ) ? $(".opcion_pago.selected").attr("data-mid") : 0 ;
                            var medio_selected = (typeof $(".opcion_pago.selected").attr("data-medio") !== undefined ) ? $(".opcion_pago.selected").attr("data-medio") : 0 ;
                            var medio_operador = (typeof $(".opcion_pago.selected").attr("data-id") !== undefined ) ? $(".opcion_pago.selected").attr("data-id") : 0 ;
                            var tipo_medio = (typeof $(".opcion_pago.selected").attr("data-tipo") !== undefined ) ? $(".opcion_pago.selected").attr("data-tipo") : 0 ;
                            var medio_nombre = (typeof $(".opcion_pago.selected").find('[name="medio_nombre"]').text() !== undefined ) ? $(".opcion_pago.selected").find('[name="medio_nombre"]').text() : "Medio" ;
                            var operador_nombre = (typeof $(".opcion_pago.selected").find('[name="operador_nombre"]').text() !== undefined ) ? $(".opcion_pago.selected").find('[name="operador_nombre"]').text() : "Operador" ;
                            var monto_cant = res_notas.tot_asignado;
                            var template_row = $("<tr data-mid='"+MID+"'><td name='monto'>"+ number_for(parseInt(monto_cant))+"</td><td><strong name='medio'>"+operador_nombre+"</strong> | <span name='operador'>"+medio_nombre+"</span></td><td><button type='button' id='btn_refresh' class='btn btn-default row_del_pago btn-sm'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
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
       
       
                    $("#pagar").on("click", function(){
                        var detallesPago = $("table#pago_detalles tbody tr");
                        if(detallesPago.length == 0){
                            swal("Info!", "¡Aun no ha agregado detalles del pago por favor revise!");
                            return false;
                        }
    
                        if(number_unfor($("#aPagar").text()) == 0){
                            swal("Info!", "Valor a Pagar es Cero");
                        }else{
                            if($("#localizador").val() == 0){
                                swal({
                                    title: "¿Falta Por Ingresar Mesa Desea Continuar?",
                                    type: "question",
                                    confirmButtonClass: "btn-danger",
                                    confirmButtonText: "OK"
                                });                         
                            }else{
                                pagarok();
                            }                        
                        }
                        return false;
                    });
                    
                    function pagarok(){
                        swal({
                          title: "¿Está seguro de generar la factura?",
                          type: "question",
                          showCancelButton: true,
                          confirmButtonClass: "btn-danger",
                          confirmButtonText: "OK"
                        }).then(function(){

                            var articulos = filaAJSON2($("#detalles tbody tr.tr_detalle"),"F");
                            if($("#detalles tbody tr.tr_detalle").length > 0){
                                var data_ajax = summaryAJSON();

                                var tipo_ven = 0;
                                var pagos_array = [];
                                var validt = 0;
                                var detallesPago = $("table#pago_detalles tbody tr");
                                if(detallesPago.length > 0){
                                    detallesPago.each(function(){
                                        if($(this).find('[name*=baucher]').val() == ''){
                                            validt = 1;
                                            return false;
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
                                        tipo_ven += (medio != 3) ? 0 : 1;
                                        var obj_pago = {"monto":monto, "medio":medio, "operador":operador, "baucher":bauche};
                                        pagos_array.push(obj_pago);
                                    });

                                    if(validt > 0){
                                        swal("Info!", "Falta Agregar Voucher");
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

                                data_ajax["detalles_pago"] = pagos_array;
                                if($('[name*="s_comedor"]:checked').val() != null){
                                    data_ajax["s_comedor"] = $('[name*="s_comedor"]:checked').val();
                                }else{
                                    data_ajax["s_comedor"] = 0;
                                }
                                data_ajax["id_ptv"] = <?php echo $id_ptv; ?>;
                                data_ajax["tot_pagado"] = number_unfor($("#pago_total").text());
                                data_ajax["tipo_venta"] = (tipo_ven != 1) ? $('#form_tipo_venta [name*="tipo_venta"]').val() : 6;
                                data_ajax["tipo_venta_mov"] = (tipo_ven != 1) ? $('#form_tipo_venta [name*="tipo_venta_mov"]').val() : 2;
                                data_ajax["cambio"] = number_unfor($("#pago_cambio").text());
                                data_ajax["localizador"] = $("#localizador").val();
								data_ajax["usuario_vendedor"] = $("#vendedor").data("id");
                                
                                if(articulos.length > 0){
                                    data_ajax["items"] = articulos; 
                                }
    
                                var obj_anticipos = summary_anticipos();
                                if(obj_anticipos.tot_asignado > 0){
                                    data_ajax["anticipos"] = obj_anticipos;
                                }

                                var obj_notas = summary_notas();
                                if(obj_notas.tot_asignado > 0){
                                    data_ajax["notas_credito"] = obj_notas;
                                }
                                
                                var few = '';
                                <?php if($vhtl==1){echo 'few = $("#fecha_fact").val();';}?>
								
								data_ajax["ptv_lista_precio"] = '<?php echo $caja_lista_precio; ?>';
    
                                var datajax = JSON.stringify(data_ajax);

                                var tot_pagado= number_unfor($("#pago_total").text());
                                var tot_pagar = number_unfor($("#aPagar").text());
                                if(parseInt(tot_pagar,10) > parseInt(tot_pagado,10)){
                                    swal({
                                        title: 'Info!',
                                        type: 'info',
                                        text: 'LO SENTIMOS! NO PUEDE GENERARSE LA FACTURA, EL MONTO A PAGAR NO CORRESPONDE CON EL TOTAL A PAGAR',
                                        timer: 4000
                                    });
                                    
                                }else{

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
                                    }

                                    if($("#btn_add_obs").data("nctg") != '' &&  opctg == 'FC'){
                                        nfel2 = $("#btn_add_obs").data("nctg");                                         
                                    }

                                    var obbb='';
                                    if($("#btn_add_obs").data("obb") != ''){
                                        obbb = $("#btn_add_obs").data("obb");
                                    }									
									
                                    $("#myModal_confirmacion").modal('show');
                                    $("#pagar").prop("disabled",true);
                                    $.ajax({
                                            type: 'POST',
                                            dataType: 'json',
                                            url: '../service_restaurante_mesa/index.php',
                                            data: {funcion:"pagar",data:datajax,fec:few,obss:obbb,resu:cli_resolu,numfel:nfel,ctgfec:ctgf,ncc:nfel2},
                                            success: function(res){ 
                                                $("#pagar").prop("disabled",false);
                                                $("#myModal_confirmacion").modal('hide');
                                                if(res.data.inserted){
													
													 $("#cli_resol").val("");
													 $("#btn_add_obs").data("resolu", "");
													
                                                    $("#modalPagar").modal("hide");
                                                    var cod_fact = res.data.codigo;
                                                    refrescar_pagos();
                                                    <?php 
                                                        if(isset($tipo_impresion)){
                                                            if($tipo_impresion == 2){
																echo 'if (!res?.data?.ocultar_impresion) {';
                                                                echo 'printFact(res.data.id_fact);';
                                                                echo 'refrescar();';
                                                                echo 'refrescar_pagos();';
																echo '} else { refrescar(); }';
                                                            }
                                                            if($tipo_impresion == 3){
																echo 'if (!res?.data?.ocultar_impresion) {';
                                                                echo 'var html_obj = $(""+res.data.factura+"");';
                                                                echo 'PrintElem2(html_obj);';
                                                                echo 'setTimeout(function(){refrescar();refrescar_pagos();}, 75);';
																echo '} else { refrescar(); }';
                                                            }
                                                            if($tipo_impresion == 1 || $tipo_impresion == 0){
																echo 'if (!res?.data?.ocultar_impresion) {';
                                                                echo 'var html_obj = $(""+res.data.factura+"");';
                                                                echo 'PrintElem(html_obj);';
                                                                echo 'setTimeout(function(){refrescar();refrescar_pagos();}, 75);';
																echo '} else { refrescar(); }';
                                                            }
                                                        }   
                                                    ?>
                                                }else{
                                                    if(res.data.mensaje != ''){                                         
                                                        swal("Información",res.data.mensaje);
                                                    }else{
                                                        alert("Ocurrió un error al ingresar la factura");
                                                    }                                                    
                                                }
                                            },
                                            error: function( jqXHR, textStatus, errorThrown ) {
                                                if (jqXHR.status === 0) {
                                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                                } else if (jqXHR.status == 404) {
                                                    swal("Error!","Pagina no encontrada");
                                                } else if (jqXHR.status == 500) {
                                                    swal("Error!","Error interno del servidor");
                                                } else if (textStatus === 'timeout') {
                                                    swal("Error!","Error tiempo de espera.");
                                                } else if (textStatus === 'abort') {
                                                    swal("Error!","Error peticion abortada.");
                                                } else {
                                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                                }   
                                                $("#pagar").prop("disabled",false);
                                                $("#myModal_confirmacion").modal('hide');
                                            }
                                    }); 
                                }

                            }
                        });
                            
                        return false;
                    }
   
       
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
                                $("#pago_cambio").text('$0');
                            }
                            if(totalAPagar > total_p){
                                $("#pago_pendiente").text(number_for(pendiente));
                            }else{
                                $("#pago_pendiente").text('$0');
                            }
                            $("#pago_total").text(number_for(total_p));
                        }else{
                            $("#pago_cambio").text('$0');
                            $("#pago_pendiente").text('$0');
                            $("#pago_total").text(number_for(0));
                        }
                    }
                        
                    $(document).on("click", ".row_del_pago", function(){
                        var fila = $(this);
                        swal({
                          title: "¿Desea eliminar este detalle de pago?",
                          type: "question",
                          showCancelButton: true,
                          confirmButtonClass: "btn-danger",
                          confirmButtonText: "OK"
                        }).then(function(){
                            fila.parent().parent().remove();
                            summaryPagos();
                        });
                        return false;
                    });
               
                   

                    <?php 
                        if(isset($tipo_impresion)){
                            if($tipo_impresion == 2){
                                echo "function printFact(id_fact){
                                var mywindow = window.open('../factura_pdf/index.php?input_fact='+id_fact+'&usr_empresa=".$this->sc_temp_usr_empresa."&in_dest=1&usr_login=".$this->sc_temp_usr_login."', '_blank');}";   
                                echo "function printCot(id_cot){
                                var mywindow = window.open('../cotizacion_pdf/index.php?input_coti='+id_cot+'&usr_empresa=".$this->sc_temp_usr_empresa."&in_dest=1&usr_login=".$this->sc_temp_usr_login."', '_blank');}"; 
                            }                           
                        }
                    ?>


                    function PrintElem(elem)
                    {
                        const mywindow = window.open("", "_blank");

                        mywindow.document.write(`<html><head><title>` + document.title  + `</title>`);
                        mywindow.document.write(`<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{font-size: 12px;text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold;font-size: 14px;} p{font-size: 12px}}</style></head><body>`);
                        mywindow.document.write(elem.html());
                        mywindow.document.write(`</body></html>`);

                        mywindow.document.close(); 
                        mywindow.focus(); 
                        
						
						waitForImagesToLoad(mywindow, () => {
							mywindow.print();
							mywindow.close();
						});
						
                        return true;
                    }
                    
                    
                    
                    function PrintElem2(elem)
                    {
                        const mywindow = window.open("", "_blank");

                        mywindow.document.write(`<html><head><title>` + document.title  + `</title>`);
                        mywindow.document.write(`<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{font-size: 12px;text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold; font-size: 14px;} p{font-size: 12px}}</style></head><body>`);
                        mywindow.document.write(elem.html());
                        mywindow.document.write(`</body></html>`);

                        mywindow.document.close(); 
                        mywindow.focus(); 
                        
						
						waitForImagesToLoad(mywindow, () => {
							mywindow.print();
						});
						
                    }

      
                    function refrescar(){
                        var feok2 = '<?php echo date("Y-m-d"); ?>';
                        $("#fecha_fact").val(feok2);
						obtenerUsuarioVendedor ();
						$("#btn_add_obs").data("resolu","");
						$("#cli_resol").val(0);
						$("#nomcl").text('');
                        
                        $("#btnModalPagar").prop("disabled", true);
                        $("#btnsave").prop("disabled", true);
                        $("#btnpreimp").prop("disabled", true);
                        $("#findom").addClass("disable");
                        $("#pagar").removeClass("disable");
    
                        $("#opc1").attr("value","");
                        $("#localizador").val(0);
                        $("#opc1").data("id_client",0);
                        $("#opc1").data("id_mesa",0);
                        $("#auto_cli").data("id",0);
                        $("#detalles tbody").empty(); 
                        $("#comanda tbody").empty();
                        $("#msg_pedido").removeClass("disable");
                        $("#detalles").addClass("disable");
                        $("#pagar").prop("disabled",false);
                        $("#s_comedor").prop('checked', false);
						$("#btn_add_obs").data("obb","");
                        $("#opc1").data("domi",0);
                        $("#opc1").data("valor_dom",0);
                        summary();
                    }
       
                
                    $("#btn_print").on("click", function(){
                         $("#modalImp").modal('show');
                         $("#ped_imp").val("");
                    });
       
                    $("#imp_ped").on("click", function(){
                        if($('input[name*="tipo_print"]:checked').length > 0){
                            var ped = $("#ped_imp").val();
                            var tipo = $('[name*="tipo_print"]:checked').val();
                            if($('[name*="s_comed"]:checked').val() != null){
                                var servicio = $('[name*="s_comed"]:checked').val();
                            }else{
                                var servicio = 0;
                            }
                            $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../service_restaurante_mesa/index.php',
                                    data: {funcion: "print" , pedido: ped, tipo_imp: tipo, comedor: servicio},
                                    success: function(res){
                                        if(res.data){
                                            if(res.data.impresion != ''){
                                                $("#s_comed").prop('checked', false);
                                                var html_obj = $(""+res.data.impresion+"");
                                                $("#modalImp").modal("hide");

                                                const newWin = window.open("", "PRINT2", "height=800,width=800");
                                                newWin.document.write(`<html><head><title>` + document.title  + `</title>`);
                                                newWin.document.write(`<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: 'MS Courier New', monospace} p {font-size: 12px !important;} h2.big{font-size: 40px; }h1,h2,h3,h4,h5,h6{text-align: center;} .item1{font-size: 20px !important; font-weight: bold;} .item2{font-size: 18px !important; padding-left: 12px !important;} .item3{font-size: 16px !important; padding-left: 32px !important;} .hfont{font-size: 15px !important;} body{margin:0 !important;padding: 0 !important}  html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold; font-size: 14px;} body:after{content: 'Copia'; font-size: 5em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;positio n: fixed;top: 12%;right: 0;bottom: 0;left: 0; -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>`);
              
                                                newWin.document.write(html_obj.html());
                                                newWin.document.write(`</body></html>`);
												
												waitForImagesToLoad(newWin, () => {
													newWin.print();
													newWin.close();
												});
												
                                            }else{
                                                swal("Info!", "No Hay nada que imprimir");
                                            }
                                        }else{
                                            swal("Info!", "Ocurrió un error al ingresar el numero del pedido");
                                        }
                                    },
                                    error: function( jqXHR, textStatus, errorThrown ) {
                                      if (jqXHR.status === 0) {
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                      } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                      } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                      } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                      } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                      } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                      } 
                                    }
                            });
                        }                   
                    }); 
    
    
                    $("#imp_ped_ult").on("click", function(){
                            var ped = 0;
                            if($('[name*="s_comed"]:checked').val() != null){
                                var servicio = $('[name*="s_comed"]:checked').val();
                            }else{
                                var servicio = 0;
                            }
                            $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../service_restaurante_mesa/index.php',
                                    data: {funcion: "print" , pedido: ped, tipo_imp: "U", comedor: servicio},
                                    success: function(res){
                                        if(res.data){
                                            $("#s_comed").prop('checked', false);
                                            var html_obj = $(""+res.data.factura+"");
                                            var html_obj1 = $(""+res.data.comanda+"");
                                            var html_obj2 = $(""+res.data.bebidas+"");
                                            $("#modalImp").modal("hide");
    
                                            const newWin = window.open("", "PRINT3", "height=800,width=800");
                                            newWin.document.write(`<html><head><title>` + document.title  + `</title>`);
                                            newWin.document.write(`<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: 'MS Courier New', monospace} p {font-size: 12px !important;} h2.big{font-size: 40px; }h1,h2,h3,h4,h5,h6{font-size: 12px !important; text-align: center;}.hfont{font-size: 15px !important;} body{margin:0 !important;padding: 0 !important}  html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold; font-size: 14px;} body:after{content: 'Copia'; font-size: 5em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;positio n: fixed;top: 12%;right: 0;bottom: 0;left: 0; -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>`);
                                            newWin.document.write(html_obj.html());
                                            newWin.document.write(`</body></html>`);
											
											waitForImagesToLoad(newWin, () => {
												newWin.print();
												newWin.close();
											});
                                            
    
                                            if(res.data.comanda != ''){
    
                                                const newWin1 = window.open("", "PRINT4", "height=800,width=800");
                                                newWin1.document.write(`<html><head><title>` + document.title  + `</title>`);
                                                newWin1.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: 'MS Courier New', monospace} p {font-size: 12px !important;}h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .item1{font-size: 20px !important; font-weight: bold;} .item2{font-size: 18px !important; padding-left: 12px !important;} .item3{font-size: 16px !important; padding-left: 32px !important;} .hfont{font-size: 15px !important;} body{margin:0 !important;padding: 0 !important}  html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} body:after{content: 'Copia'; font-size: 5em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;position: fixed;top: 12%;right: 0;bottom: 0;left: 0; -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>`);
                                                newWin1.document.write(html_obj1.html());
                                                newWin1.document.write(`</body></html>`);
												
												
												waitForImagesToLoad(newWin1, () => {
													newWin1.print();
                                                	newWin1.close();
												});
                                            }
    
                                            var tip_impe = "<?php echo $tipo_impresion; ?>"; 
                                            if(tip_impe == '2' && res.data.bebidas != ''){

                                                const newWin11 = window.open("", "PRINT11", "height=800,width=800");
                                                newWin11.document.write(`<html><head><title>` + document.title  + `</title>`);
                                                newWin11.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } p {font-size: 12px !important;} .item1{font-size: 20px !important; font-weight: bold;} .item2{font-size: 18px !important; padding-left: 12px !important;} .item3{font-size: 16px !important; padding-left: 32px !important;}h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;  } }</style></head><body>`);
                                                newWin11.document.write(html_obj2.html());
                                                newWin11.document.write(`</body></html>`);
												
												
												waitForImagesToLoad(newWin11, () => {
													newWin11.print();
                                                	newWin11.close();
												});
                                            }       
                                    
                                        }else{
                                            swal("Info!", "Ocurrió un error al imprimir ultima factura");
                                        }
                                    },
                                    error: function( jqXHR, textStatus, errorThrown ) {
                                      if (jqXHR.status === 0) {
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                      } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                      } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                      } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                      } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                      } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                      } 
                                    }
                            });                 
                    });
                    
       
       
            $("li.grupores").each(function(){
                $(this).on("click",function(){
                    var subgr = $(this).val();
                    var color = $(this).css("background");
                            $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '../service_restaurante_mesa/index.php',
                                    data: {funcion: "prod_com", subgrup: subgr},
                                    success: function(res){
                                        var tipos = res.data;
                                        if(res.state == 'OK'){
											
											var bg_img;
											
                                           $("#subgrupo").empty()
                                            tipos.forEach(function(T){
												bg_img = "background: "+color;
												
												if (T[5] != "") {
													bg_img = "background-image: url(<?php echo $this->Ini->path_imagens.$this->sc_temp_nit_emp;?>/"+T[5]+")";
												}
												
                                                if(T[2]>0){    
var item_pro = '<li style="'+bg_img+'" class="flex-item com_combo b-imagen" data-toggle="modal" data-target= "#mycombo" value ="' + T[0] + '">' + T[1] + '</li>';
                                                }else{
                                                   if(T[3]>0){    
var item_pro = '<li style="'+bg_img+'" class="flex-item com_simple b-imagen" data-toggle="modal" data-target= "#myModal" value ="' + T[0] + '">' + T[1] + '</li>';
                                                   }else{   
var item_pro = '<li style="'+bg_img+'" class="flex-item insum b-imagen" value ="' + T[0] + '">' + T[1]+' ['+parseInt(T[4]) +']</li>';
                                                   }
                                                }
                                               
                                                $("#subgrupo").append($(item_pro));
                                            });
                                        }else{
                                            swal({
                                                 title: 'Inventario Fisico',
                                                 text: 'Lo sentimos. Hay un inventario fisico en progreso, comuniquese con el administrador',
                                                 type: 'info',
                                                 showConfirmButton: false,
                                                 allowEscapeKey: false,
                                                 allowOutsideClick: false
                                            });
                                        }
                                    },
                                    error: function( jqXHR, textStatus, errorThrown ) {
                                      if (jqXHR.status === 0) {
                                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                      } else if (jqXHR.status == 404) {
                                        swal("Error!","Pagina no encontrada");
                                      } else if (jqXHR.status == 500) {
                                        swal("Error!","Error interno del servidor");
                                      } else if (textStatus === 'timeout') {
                                        swal("Error!","Error tiempo de espera.");
                                      } else if (textStatus === 'abort') {
                                        swal("Error!","Error peticion abortada.");
                                      } else {
                                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                                      } 
                                   }
                            });
                            return false;
                    });
         
                });

        
    <!--info simple-->
    $(document).on("click", 'li.insum', function(){
        var insumm = $(this).val();
        var fila_art2 = $("#detalles tbody tr[data-art='"+insumm+"']");
        if(fila_art2.length > 0 && fila_art2.eq(0).data("modi")==1){
            var cant_anter = parseFloat(fila_art2.eq(0).find('[name=cant]').val(),10);
            cant_anter = cant_anter + 1;
            fila_art2.eq(0).find('[name=cant]').val(cant_anter);
            fila_art2.eq(0).find('[name=cant]').change();
        }
        
        if($("#detalles").hasClass("disable")){
            swal({
                title: 'Info!',
                type: 'info',
                text: '¡Haga Click En Crear Pedido e Intentelo De Nuevo!',
                timer: 3000
            });           
        }else if(fila_art2.eq(0).data("modi")!=1){

            var insumm = $(this).val();
            var data_ped = $("#opc1").attr("value");
            var id_det_ped = 0;
            var data_ped = $("#opc1").attr("value");
            var cliped = $("#opc1").data("id_client");
            $("#myModal_confirmacion").modal('show');
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../service_restaurante_mesa/index.php',
                data: {funcion: "savedetped2", datainfo: insumm, idped: data_ped, clie:cliped},
                success: function(res){
                        var data_row = res.data.data;
                        var id_det_ped = res.data.id_det_ped;
                        var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");
                        if(fila_art.length > 0){
                            
                            var cant_anter = parseFloat(fila_art.eq(0).find('[name=cant]').val(),10);
                            cant_anter = cant_anter + 1;
                            fila_art.eq(0).find('[name=cant]').val(cant_anter);
                            fila_art.eq(0).find('[name=cant]').change();
  
                        }else{

                            var ivvaa = parseFloat(res.data.otro);
                            var ivvaa2 = parseFloat(res.data.otro2);
                            if(res.data.bolsa == 1){
                                var impcom = (1*ivvaa);
                                var impcom2 = 0;
                                var sololect = ' readonly';
                            }else{
                                ipo_desc = res.data.base;
                                var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
                                var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
                            }

                            if(res.data.modi == 1){
                                 var fila = $("<tr data-detped='"+id_det_ped+"' data-art='"+data_row.id_art+"' class='tr_detalle'><td name='nombre' class='col-md-6'>"+data_row.nombre+"</td><td class='col-md-2' name='vlr_venta'>"+number_for(data_row.vlr_venta)+"</td><td class='col-md-1'><input name='cant' data-id='"+data_row.id_art+"' type='text' value='1' min='0' class='form-control edit2 cant' onclick='this.select()'></input></td><td name='iva' style='display:none;'>"+data_row.iva+"</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td><td name='total' class='col-md-3'>"+number_for1(data_row.total)+"</td><td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td></tr>");
                            }else{
                                var fila = $("<tr data-detped='"+id_det_ped+"' data-art='"+data_row.id_art+"' class='tr_detalle'><td name='nombre' class='col-md-6'>"+data_row.nombre+"</td><td class='col-md-2' name='vlr_venta'>"+number_for(data_row.vlr_venta)+"</td><td class='col-md-1'><input name='cant' data-id='"+data_row.id_art+"' type='text' value='1' min='0' class='form-control edit cant' onclick='this.select()' readonly></input></td><td name='iva' style='display:none;'>"+data_row.iva+"</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td><td name='total' class='col-md-3'>"+number_for1(data_row.total)+"</td><td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td></tr>");
                            }

                           
                            fila.data("cant_inv",res.data.cant_inv);
                            fila.data("servv",res.data.servicio);
                            fila.data("bolsa",res.data.bolsa);
                            fila.data("otro",res.data.otro);
                            fila.data("otro2",res.data.otro2);
                            fila.data("costo",res.data.costpro);
                            fila.data("grupo",res.data.grupo);
                            fila.data("base",res.data.base);
                            fila.data("modi",res.data.modi);
                            $("#detalles tbody").append(fila);

                        }
                        
                        setTimeout(function(){
                          summary();
                        }, 100);
    
                        var fila1 = $("<tr data-detped='"+id_det_ped+"' data-art='"+data_row.id_art+"'><td class='col-md-5' name='nom' style='font-weight: bold;'>"+data_row.nombre+"</td><td class='col-md-5' name='obser'></td><td class='col-md-2'><button data-toggle='modal' data-target= '#myModal1' type='button' class='btn btn-info btn_com edit_simple'><i class='fas fa-pen' aria-hidden='true'></i></button><button type='button' class='btn btn-default row_del btn_com'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
                        $("#comanda tbody").append(fila1);
                        $("#myModal_confirmacion").modal('hide');
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                        swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                        swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                        swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                        swal("Error!","Error peticion abortada.");
                        } else {
                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                        } 
                    }
            });
            return false;
        }
    });


    <!--info comercial-->
    $(document).on("click", 'li.com_simple', function(){
        $("#myModal_confirmacion").modal('show');
        var insumm = $(this).val();
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '../service_restaurante_mesa/index.php',
            data: {funcion: "info_comercial", datainfo: insumm},
            success: function(res){
                $("#myModal_confirmacion").modal('hide');
                var tipos = res.data;

                $("#contenido_pro tbody tr").remove();
                $("#id_tmpcomer").empty();
                tipos.forEach(function(T){
                    $("#id_tmpcomer").attr("value",T["ingrediente"][0]);
                    $("#id_tmpcomer").text(T["ingrediente"][6]);  
                    $("#myModalcomer").text("CONTENIDO " + T["ingrediente"][6]); 
                    opc_pla=""; 

                    if(T["ingrediente"][7] != ""){
                        var opciones_plato = T["opcion"];

                        var opc_pla = "<select class='form-control cambio' name='opc_platos'>";
                        var opc_plat = "<option value='' selected ='selected'>Opciones</option>";
                        if(opciones_plato != null){
                            opciones_plato.forEach(function(W){
                                opc_plat = opc_plat + "<option data-exi='"+Math.round((W[2]/W[3]))+"' value='"+W[0]+"'>"+W[1]+"</option>";
                            });
                        }
                        opc_pla = opc_pla + opc_plat + "</select>";

                        var fila1 = $("<tr><td name='est' style='display:none;'>0</td><td name='idpro' style='display:none;' value='"+T["ingrediente"][0]+"'></td><td class='col-md-3' name='nom' value='"+T["ingrediente"][1]+"'>"+T["ingrediente"][3]+"</td><td class='col-md-2' name='uni' value='"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"'>"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"</td><td class='col-md-1'><input name='can' type='number' value='1' min='1' max='1' class='form-control cant alignRight'></input></td><td class='col-md-3'><textarea style='text-transform:uppercase;' name='obs' class='form-control' rows='1' id='comment_obs'></textarea></td><td class='col-md-2'>"+opc_pla+"</td><td class='col-md-1'><button type='button' class='btn btn-default row_del1'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");

                        $("#contenido_pro tbody").append(fila1);

                    }else{

                        var fila1 = $("<tr><td name='est' style='display:none;'>0</td><td name='idpro' style='display:none;' value='"+T["ingrediente"][0]+"'></td><td class='col-md-3' name='nom' value='"+T["ingrediente"][1]+"'>"+T["ingrediente"][3]+"</td><td class='col-md-2' name='uni' value='"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"'>"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"</td><td class='col-md-1'><input name='can' type='number' value='1' min='1' max='1' class='form-control cant alignRight'></input></td><td class='col-md-3'><textarea style='text-transform:uppercase;' name='obs' class='form-control' rows='1' id='comment_obs'></textarea></td><td class='col-md-2'>"+opc_pla+"</td><td class='col-md-1'><button type='button' class='btn btn-default row_del1'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");

                        $("#contenido_pro tbody").append(fila1);
                    }
                });
            },
            error: function( jqXHR, textStatus, errorThrown ) {
                $("#myModal_confirmacion").modal('hide');
                if (jqXHR.status === 0) {
                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                } else if (jqXHR.status == 404) {
                    swal("Error!","Pagina no encontrada");
                } else if (jqXHR.status == 500) {
                    swal("Error!","Error interno del servidor");
                } else if (textStatus === 'timeout') {
                    swal("Error!","Error tiempo de espera.");
                } else if (textStatus === 'abort') {
                    swal("Error!","Error peticion abortada.");
                } else {
                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                }   
            }
        });
            return false;
    });


       <!--info combo-->
       $(document).on("click", 'li.com_combo', function(){
            $("#myModal_confirmacion").modal('show');
            var insumm = $(this).val();
            $.ajax({
              type: 'POST',
              dataType: 'json',
              url: '../service_restaurante_mesa/index.php',
              data: {
                funcion: "info_combo",
                datainfo: insumm
              },
              success: function(res) {
                $("#myModal_confirmacion").modal('hide');
                var html_obj = $("" + res.data + "");
                $("#mycombo .modal-content").empty();
                $("#mycombo .modal-content").append(html_obj);  
              },
              error: function( jqXHR, textStatus, errorThrown ) {
                $("#myModal_confirmacion").modal('hide');
                if (jqXHR.status === 0) {
                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                } else if (jqXHR.status == 404) {
                    swal("Error!","Pagina no encontrada");
                } else if (jqXHR.status == 500) {
                    swal("Error!","Error interno del servidor");
                } else if (textStatus === 'timeout') {
                    swal("Error!","Error tiempo de espera.");
                } else if (textStatus === 'abort') {
                    swal("Error!","Error peticion abortada.");
                } else {
                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                }   
              }
            });
            return false;
       });
    
     
    $(document).on("click", '#btn-combo', function(){

            if ($("#detalles").hasClass("disable")) {
                swal({
                    title: 'Info!',
                    type: 'info',
                    text: '¡Haga Click En Crear Pedido e Intentelo De Nuevo!',
                    timer: 3000
                });

            } else {

              var id_det = 0;
              if ($("#combo_contenido1 tbody tr").length > 0) {

                if($("#btn-combo").hasClass("update")) {
                    var insumm = $("#btn-combo").attr("data-idped");
                    var data_ped = $("#opc1").attr("value");
                        
                    var N = 1;
                    var estado = 1;
                    $("#mycombo .tab-pane").each(function(index) {
                        if ($('[name*="combo_aco' + N + '"]').length){
                            if($('[name*="combo_aco' + N + '"]:checked').val() == null){
                                estado = 0;
                                swal("Error!", "Falta Escoger Acompañante Del Producto "+ N);
                                return false;
                            }
                        }
                        
                        if ($('[name*="combo_beb' + N + '"]').length){
                            if($('[name*="combo_beb' + N + '"]:checked').val() == null){
                                estado = 0;
                                swal("Error!", "Falta Escoger Bebida Del Producto "+ N);
                                return false;
                            }
                        }
                        N = N + 1;
                    });

                    if(estado != 0){

                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../service_restaurante_mesa/index.php',
                            data: {
                            funcion: "delete_pro",
                            datainfo: insumm,
                            idped: data_ped
                            },
                            success: function(res) {
                                var llego = res.state;
                                if(llego == "OK"){
                                    del_fil_fac($("#detalles tbody tr"), $("#btn-combo").attr("data-idpro"));
                                    del_fil_comanda($("#comanda tbody tr"), $("#btn-combo").attr("data-idped"));
                                    $("#btn-combo").removeClass("update");
                                    $("#btn-combo").attr("data-idped", "");
                                    $("#btn-combo").attr("data-idpro", "");
                                    console.log("ok");
                                    $("#myModal_confirmacion").modal('show');
                                    filaAJSON($("#combo_contenido1 tbody tr"), "DC");
                                }else{
                                    swal("Error!", "No se pudo editar");
                                }
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                if (jqXHR.status === 0) {
                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                } else if (jqXHR.status == 404) {
                                    swal("Error!","Pagina no encontrada");
                                } else if (jqXHR.status == 500) {
                                    swal("Error!","Error interno del servidor");
                                } else if (textStatus === 'timeout') {
                                    swal("Error!","Error tiempo de espera.");
                                } else if (textStatus === 'abort') {
                                    swal("Error!","Error peticion abortada.");
                                } else {
                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                }
                            }
                        });
                    }
                }else{
                    var N = 1;
                    var estado = 1;
                    $("#mycombo .tab-pane").each(function(index) {
                        if ($('[name*="combo_aco' + N + '"]').length){
                            if($('[name*="combo_aco' + N + '"]:checked').val() == null){
                                estado = 0;
                                swal("Error!", "Falta Escoger Acompañante Del Producto "+ N);
                                return false;
                            }
                        }
                        
                        if ($('[name*="combo_beb' + N + '"]').length){
                            if($('[name*="combo_beb' + N + '"]:checked').val() == null){
                                estado = 0;
                                swal("Error!", "Falta Escoger Bebida Del Producto "+ N);
                                return false;
                            }
                        }
                        N = N + 1;
                    });
                    if(estado != 0){
                        $("#myModal_confirmacion").modal('show');
                        filaAJSON($("#combo_contenido1 tbody tr"), "DC");
                    }
                }
              } else {
                swal({
                    title: 'Info!',
                    type: 'info',
                    text: '¡No hay productos agregado en los platos fuertes! Por favor ingrese productos e intentelo de nuevo',
                    timer: 3000
                });
              }

            }

          });

       
    
    $("#btn-comer").on("click", function(){
        if($("#detalles").hasClass("disable")){
            swal({
                title: 'Info!',
                text: '¡Haga Click En Crear Pedido e Intentelo De Nuevo!',
                timer: 3000
            });                     
        }else{
                            
            var id_det = 0;
                    
            if($("#contenido_pro tbody tr").length > 0){
                  
                    if($("#btn-comer").hasClass("update")){
                        var insumm = $("#btn-comer").attr("data-idped");
                        var data_ped = $("#opc1").attr("value");
                        
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '../service_restaurante_mesa/index.php',
                            data: {funcion: "delete_pro", datainfo: insumm, idped: data_ped},
                            success: function(res){  
                                var llego=res.state;
                                if(llego == "OK"){
                                    del_fil_fac($("#detalles tbody tr"),$("#btn-comer").attr("data-idpro"));
                                    del_fil_comanda($("#comanda tbody tr"),$("#btn-comer").attr("data-idped"));
                                    $("#btn-comer").removeClass("update");
                                    $("#btn-comer").attr("data-idped", "");
                                    $("#btn-comer").attr("data-idpro", "");
                                    console.log("ok");
                                    $("#myModal_confirmacion").modal('show');
                                    filaAJSON($("#contenido_pro tbody tr"),"DP");
                                }else{
                                    swal("Error!", "No se pudo editar");
                                }
                            },
                            error: function( jqXHR, textStatus, errorThrown ) {
                                if (jqXHR.status === 0) {
                                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                                } else if (jqXHR.status == 404) {
                                    swal("Error!","Pagina no encontrada");
                                } else if (jqXHR.status == 500) {
                                    swal("Error!","Error interno del servidor");
                                } else if (textStatus === 'timeout') {
                                    swal("Error!","Error tiempo de espera.");
                                } else if (textStatus === 'abort') {
                                    swal("Error!","Error peticion abortada.");
                                } else {
                                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                                }
                           }
                        });
                    }else{
                        $("#myModal_confirmacion").modal('show');
                        filaAJSON($("#contenido_pro tbody tr"),"DP");
                    }

            }else{
                swal({
                    title: 'Info!',
                    type: 'info',
                    text: '¡No hay contenido! Por favor ingrese productos e intentelo de nuevo',
                    timer: 3000
                });
            }   
       }
     });

    
    
    $("#btn-simple").on("click", function(){
        if($("#detalles").hasClass("disable")){
             swal({
                title: 'Info!',
                type: 'info',
                text: '¡Haga Click En Crear Pedido e Intentelo De Nuevo!',
                timer: 3000
            });                 
        }else{
                            
            var id_det = 0;     
            if($("#sim_obs").val().length > 0){
                
                if($("#btn-simple").hasClass("update")){
                    $("#myModal_confirmacion").modal('show');
                    var id_pro = $("#btn-simple").attr("data-idpro");
                    var id_det_ped = $("#btn-simple").attr("data-idped");
                    var id_ped = $("#opc1").attr("value");
                    var obser = $("#sim_obs").val();
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "update_ped2", datainfo: id_pro, idped: id_ped, iddet: id_det_ped, obs: obser},
                        success: function(res){
                            console.log("ok");
                            del_fil_comanda1($("#comanda tbody tr"),id_det_ped,obser);
                            $("#btn-simple").removeClass("update");
                            $("#myModal1").modal('hide');
                            $("#myModal_confirmacion").modal('hide');
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }
                            $("#myModal_confirmacion").modal('hide');
                        }
                   });                 
               }
           }
       }
     });


    $("#btn-simple_cancel").on("click", function(){
        $("#btn-simple").removeClass("update");
        $("#btn-simple").attr("data-idped", "");
        $("#btn-simple").attr("data-idpro", "");
    }); 

    $("#btn-comer_cancel").on("click", function(){
        $("#btn-comer").removeClass("update");
        $("#btn-comer").attr("data-idped", "");
        $("#btn-comer").attr("data-idpro", "");
    });

    $("#btn-combo_cancel").on("click", function(){
        $("#btn-combo").removeClass("update");
        $("#btn-combo").attr("data-idped", "");
        $("#btn-combo").attr("data-idpro", "");
    });
         
          
    function filaAJSON(filas, metodo) {
        var articulos = [];
        var acompanantes = [];
        var bebidass = [];

        var id_det_ped = 0;

        if (metodo == "DC") {
              
            var obsfull = "";
            var nombrefull = "";
            
            var N = 1;
            $("#mycombo .tab-pane").each(function(index) {
    
                var nombrepro = $(".combo_pla" + N).text();
                var obs = "";

                $("#combo_contenido" + N + " tbody tr").each(function(i, e) {
                    var obsm = "";
                    var fila = $(this);
                    var id_com = parseInt(fila.find('[name="idpro"]').attr("value"));
                    var id_prod = parseInt(fila.find('[name="nom"]').attr("value"));
                    var cant = parseInt(fila.find('[name="can"]').attr("value"));

                    var est = 0;
                    if (fila.find('[name="obs"]').val() != '') {
                      obs = obs + ', ' + fila.find('[name="nom"]').text() + ': ' + fila.find('[name="obs"]').val().toUpperCase();
                      obsm = fila.find('[name="nom"]').text() + ': ' + fila.find('[name="obs"]').val().toUpperCase();
                    }else{
                        if (fila.find('[name="opc_platos"]').length > 0) {
                          obs = obs + ', ' + fila.find('[name="nom"]').text();
                          obsm = fila.find('[name="nom"]').text() + ': ';
                        }
                    }

                    if(parseInt(fila.find('[name="est"]').text()) == 1){
                        obs  = obs + ', ' + 'SIN ' + fila.find('[name="nom"]').text();
                        obsm = 'SIN ' + fila.find('[name="nom"]').text();
                        est = 1;
                    }

                    var obj_art = {
                      "idcomer": id_com,
                      "idproducto": id_prod,
                      "cantidad": cant,
                      "estado": est,
                      "obser": obsm
                    };

                    articulos.push(obj_art);
                });


                
                var nom_aco = '';
                var nom_beb = '';

                if($('[name*="combo_aco' + N + '"]:checked').val() != null){

                    var obj_extra = {
                      "acomp": $('[name*="combo_aco' + N + '"]:checked').val()
                    };
                    acompanantes.push(obj_extra);
                    nom_aco = $('[name*="combo_aco' + N + '"]:checked').next('label').text();
                }

                if($('[name*="combo_beb' + N + '"]:checked').val() != null){

                    var obj_extra1 = {
                        "bebida": $('[name*="combo_beb' + N + '"]:checked').val()
                    };
                    bebidass.push(obj_extra1);
                    nom_beb = $('[name*="combo_beb' + N + '"]:checked').next('label').text();
                }


                if (obs != '') {
                      obsfull = obsfull + '<span style="font-weight:bold;">' + nombrepro + '</span><br />' + obs.substr(2) + '<br />';
                }
                nombrefull = nombrefull + '<span style="font-weight:bold;">' + nombrepro + '</span><br />' +  nom_aco + '<br />' + nom_beb + '<br />';

                N = N + 1;
            });
    
    
            data_ajax = {};
            data_ajax["codped"] = $("#opc1").attr("value");
            data_ajax["idcombo"] = $("#id_tmpcombo").attr("value");
            data_ajax["acomp"] = '';
            data_ajax["bebida"] = '';
              
    
            if (articulos.length > 0) {
                data_ajax["items"] = articulos;
            }

            if (acompanantes.length > 0) {
                data_ajax["acomp"] = acompanantes;
            }

            if (bebidass.length > 0) {
                data_ajax["bebida"] = bebidass;
            }
    
            datajax = JSON.stringify(data_ajax);
            var cliped = $("#opc1").data("id_client");
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '../service_restaurante_mesa/index.php',
                data: { funcion: "savedetped", data: datajax, clie:cliped},
                success: function(res) {
                    var nombre = '<span style="font-weight:bold;">' + $("#id_tmpcombo").text() + '</span><br />' + nombrefull ;

                    var data_row = res.data.data;
                    var id_det_ped = res.data.id_det_ped;
                    var fila_art = $("#detalles tbody tr[data-art='" + data_row.id_art + "']");
                    if(fila_art.length > 0) {
                        
                        var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
                        cant_anter++;
                        fila_art.eq(0).find('[name=cant]').val(cant_anter);
                        fila_art.eq(0).find('[name=cant]').change();

                    }else{

                        var ivvaa = parseFloat(res.data.otro);
                        var ivvaa2 = parseFloat(res.data.otro2);
                        if(res.data.bolsa == 1){
                            var impcom = (1*ivvaa);
                            var impcom2 = 0;
                            var sololect = ' readonly';
                        }else{
                            ipo_desc = res.data.base;
                            var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
                            var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
                        }

                        var fila = $("<tr data-detped='" + id_det_ped + "' data-art='" + data_row.id_art + "' class='tr_detalle'><td name='nombre' class='col-md-6'>" + data_row.nombre + "</td><td class='col-md-2' name='vlr_venta'>" + number_for(data_row.vlr_venta) + "</td><td class='col-md-1'><input name='cant' data-id='"+data_row.id_art+"' type='text' value='1' min='0' class='form-control edit cant' onclick='this.select()' readonly></input></td><td name='iva' style='display:none;'>" +data_row.iva+ "</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td><td name='total' class='col-md-3'>" + number_for1(data_row.total) + "</td><td name='vlr_iva' style='display:none'>" + data_row.vlrIva + "</td></tr>");
                        fila.data("existe_inv",res.data.existe_inv.toString());
                        fila.data("cant_inv",res.data.cant_inv);
                        fila.data("servv",res.data.servicio);
                        fila.data("bolsa",res.data.bolsa);
                        fila.data("otro",res.data.otro);
                        fila.data("otro2",res.data.otro2);
                        fila.data("costo",res.data.costpro);
                        fila.data("grupo",res.data.grupo);
                        fila.data("base",res.data.base);
                        fila.data("modi",0);
                        $("#detalles tbody").append(fila);
                    }

                    setTimeout(function(){
                      summary();
                    }, 100);
                    
                    var fila1 = $("<tr data-detped='" + id_det_ped + "' data-art='" + data_row.id_art + "'><td class='col-md-5' name='nom' >" + nombre + "</td><td class='col-md-5' name='obser'>" + obsfull + "</td><td class='col-md-2'><button type='button' class='btn btn-info btn_com '><i class='fas fa-pen' aria-hidden='true'></i></button> <button type='button' class='btn btn-default row_del btn_com'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
                    $("#comanda tbody").append(fila1);
                    $("#myModal_confirmacion").modal('hide');
                    $("#mycombo").modal('hide');
                },
                error: function( jqXHR, textStatus, errorThrown ) {
                  if (jqXHR.status === 0) {
                    swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                  } else if (jqXHR.status == 404) {
                    swal("Error!","Pagina no encontrada");
                  } else if (jqXHR.status == 500) {
                    swal("Error!","Error interno del servidor");
                  } else if (textStatus === 'timeout') {
                    swal("Error!","Error tiempo de espera.");
                  } else if (textStatus === 'abort') {
                    swal("Error!","Error peticion abortada.");
                  } else {
                    swal("Error!","Error no detectado: " + jqXHR.responseText);
                  }
                  $("#myModal_confirmacion").modal('hide');
                }
            });  
        }
    
        
        if(metodo == "DP"){
            var nompro = $("#id_tmpcomer").text();
            var obs = "";
            filas.each(function(i,e){
                var obsm = "";
                var fila = $(this);
                var id_com = parseInt(fila.find('[name="idpro"]').attr("value"));
                var id_prod = parseInt(fila.find('[name="nom"]').attr("value"));
                var cant = parseInt(fila.find('[name="can"]').attr("value"));

                var est = 0;

                if(fila.find('[name="obs"]').val() != ''){
                    obs = obs + ', ' + fila.find('[name="nom"]').text() + ': ' + fila.find('[name="obs"]').val().toUpperCase();
                    obsm = fila.find('[name="nom"]').text() + ': ' + fila.find('[name="obs"]').val().toUpperCase();
                }else{
                    if (fila.find('[name="opc_platos"]').length > 0) {
                        obs = obs + ', ' + fila.find('[name="nom"]').text() ;
                        obsm = fila.find('[name="nom"]').text() + ': ';
                    }
                }

                if(parseInt(fila.find('[name="est"]').text()) == 1){
                    obs  = obs + ', ' + 'SIN ' + fila.find('[name="nom"]').text();
                    obsm = 'SIN ' + fila.find('[name="nom"]').text();
                    est = 1;
                }

                var obj_art = {
                    "idcomer" : id_com,
                    "idproducto" : id_prod,
                    "cantidad" : cant,
                    "estado" : est,
                    "obser": obsm
                };

                articulos.push(obj_art);    
            }); 


            data_ajax = {};
            data_ajax["codped"] = $("#opc1").attr("value");
            data_ajax["idcomer"] = $("#id_tmpcomer").attr("value");

            if(articulos.length > 0){
                data_ajax["items"] = articulos; 
            }

            datajax = JSON.stringify(data_ajax);
            var cliped = $("#opc1").data("id_client");
            $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "savedetped1" , data: datajax, clie:cliped},
                    success: function(res){
                        var data_row = res.data.data;
                        var id_det_ped = res.data.id_det_ped;
                        var fila_art = $("#detalles tbody tr[data-art='"+data_row.id_art+"']");   
                        if(fila_art.length > 0){

                            
                            var cant_anter = parseInt(fila_art.eq(0).find('[name=cant]').val(),10);
                            cant_anter++;
                            fila_art.eq(0).find('[name=cant]').val(cant_anter);
                            fila_art.eq(0).find('[name=cant]').change();

                        }else{

                            var ivvaa = parseFloat(res.data.otro);
                            var ivvaa2 = parseFloat(res.data.otro2);
                            if(res.data.bolsa == 1){
                                var impcom = (1*ivvaa);
                                var impcom2 = 0;
                                var sololect = ' readonly';
                            }else{
                                ipo_desc = res.data.base;
                                var impcom = (parseFloat(res.data.otro) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa)) : ivvaa;
                                var impcom2 = (parseFloat(res.data.otro2) < 1) ? ((data_row.vlr_venta/ipo_desc)*(ivvaa2)) : ivvaa2;
                            }

                            var fila = $("<tr data-detped='"+id_det_ped+"' data-art='"+data_row.id_art+"' class='tr_detalle'><td name='nombre' class='col-md-6'>"+data_row.nombre+"</td><td class='col-md-2' name='vlr_venta'>"+number_for(data_row.vlr_venta)+"</td><td class='col-md-1'><input name='cant' data-id='"+data_row.id_art+"' type='text' value='1' min='0' class='form-control edit cant' onclick='this.select()' readonly></input></td><td name='iva' style='display:none;'>"+data_row.iva+"</td><td name='impoo' style='display:none'>"+impcom+"</td><td name='impoo2' style='display:none'>"+impcom2+"</td><td name='total' class='col-md-3'>"+number_for1(data_row.total)+"</td><td name='vlr_iva' style='display:none'>"+data_row.vlrIva+"</td></tr>");
                            fila.data("existe_inv",res.data.existe_inv.toString());
                            fila.data("cant_inv",res.data.cant_inv);
                            fila.data("servv",res.data.servicio);
                            fila.data("bolsa",res.data.bolsa);
                            fila.data("otro",res.data.otro);
                            fila.data("otro2",res.data.otro2);
                            fila.data("costo",res.data.costpro);
                            fila.data("grupo",res.data.grupo);
                            fila.data("base",res.data.base);
                            fila.data("modi",0);
                            $("#detalles tbody").append(fila);    
                        }

                        setTimeout(function(){
                          summary();
                        }, 100);

                        var fila1 = $("<tr data-detped='"+id_det_ped+"' data-art='"+data_row.id_art+"'><td class='col-md-5' name='nom' style='font-weight: bold;'>"+nompro+"</td><td class='col-md-5' name='obser'>"+obs.substr(2)+"</td><td class='col-md-2'><button data-toggle='modal' data-target= '#myModal' type='button' class='btn btn-info btn_com edit_comer'><i class='fas fa-pen' aria-hidden='true'></i></button> <button type='button' class='btn btn-default row_del btn_com'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
                        $("#comanda tbody").append(fila1);
                        $("#myModal_confirmacion").modal('hide');
                        $("#myModal").modal('hide');
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                        swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                        swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                        swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                        swal("Error!","Error peticion abortada.");
                        } else {
                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }
                        $("#myModal_confirmacion").modal('hide');
                    }
            });
        }
            return false;    
    }
    

        function summaryAJSON(){
			var obscf='';
			if($("#btn_add_obs").data("obb") != '' && $("#btn_add_obs").data("obb") != undefined){
				obscf=$("#btn_add_obs").data("obb");
			}

            var grupos_art2= [];
            var repetido2 = 0;
            var filas =  $("#detalles tbody tr");

            filas.each(function(i,e){

                var fila = $(this);
                
                var iva_por_real = parseFloat(fila.data("base"));
                var grupd = fila.data("grupo");
                var subtot= ((parseFloat(number_unfor(fila.find('[name="vlr_venta"]').text())) * parseFloat(fila.find('[name="cant"]').val())) / (iva_por_real));
                var desct = 0;
                var basegru = 0;
       
                    basegru = (subtot-desct);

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
                "descuento": 0,
                "iva": number_unfor1($('#table-summary [name="tot_iva"]').text()),
                "total" : number_unfor1($('#table-summary [name="tot"]').text()),
                "propina": number_unfor1($('#table-summary [name="tot_pro"]').text()),
                "otrdsto": number_unfor1($('#table-summary [name="tot_dsto"]').text()),
                "tipo_cliente" : $("#type_client").data("type"),
                "tot_retef" : number_unfor1($('#table-summary [name="tot_retef"]').text()),
                "tot_reteiv" : number_unfor1($('#table-summary [name="tot_reteiv"]').text()),
                "tot_reteic" : number_unfor1($('#table-summary [name="tot_reteic"]').text()),
                "tot_adm" : 0,
                "tot_imp" : 0,
                "tot_uti" : 0,
                "tot_iva_aiu" : 0,
                "tot_impo" : number_unfor1($('#table-summary [name="tot_impo"]').text()),
                "tot_impo2" : 0,
                "id_cliente": $("#opc1").data("id_client"),
                "obser": obscf,
                "id_pedido": $("#opc1").attr("value"),
                "grupos" : grupos_art2
            }  
            return obj_data;
        }


        function summaryAJSON2(){

            obj_data = {
                "total" : number_unfor1($('#table-summary [name="tot"]').text()),
                "id_pedido": $("#opc1").attr("value")
            }  
            return obj_data;
        }
   
    
		 function del_fil_fac(filas, data){
			filas.each(function(i,e){
				if($(this).attr("data-art") == data){
					if(parseInt($(this).eq(0).find('[name=cant]').val(),10) > 1 && $(this).data("modi") == 0){

						var cant_anter = parseInt($(this).eq(0).find('[name=cant]').val(), 10);
						cant_anter--;
						$(this).eq(0).find('[name=cant]').val(cant_anter);
						$(this).eq(0).find('[name=cant]').change();

						
					}else{
						$(this).remove();
					}
					summary();
				}
			});
			$("#myModal_confirmacion").modal('hide');
		 }
    
		function del_fil_comanda(filas, data){
			filas.each(function(i,e){
				if($(this).attr("data-detped") == data){
					$(this).remove();
				}
			});
		 }

		function del_fil_comanda1(filas, data, obs){
			filas.each(function(i,e){
				if($(this).attr("data-detped") == data){
					$(this).eq(0).find('[name="obser"]').text(obs);
				}
			});
		 }

    
        $(document).on("click", ".edit_combo", function(i,e){ 
            var id_pro = $(this).parent().parent().attr("data-art");
            var id_det_ped = $(this).parent().parent().attr("data-detped");
            var id_ped = $("#opc1").attr("value");
            $("#btn-combo").addClass("update");
            $("#btn-combo").attr("data-idped",$(this).parent().parent().attr("data-detped"));
            $("#btn-combo").attr("data-idpro",$(this).parent().parent().attr("data-art"));
            $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "info_ped", datainfo: id_pro, idped: id_ped, iddet: id_det_ped},
                    success: function(res){
    
                        var tipos = res.data.data;
                        var tipos1 = res.data.detalle;
                        var idcom = res.data.idcombo;
                        var dat_acom = res.data.acom;
                        var dat_bebi = res.data.bebi;
    
                        $("#id_tmpcombo").empty();
                        $("#combo_plato").empty();
                        $("#combo_acom").empty();
                        $("#combo_bebida ").empty();
                        $("#combo_contenido tbody tr").remove();
    
                        if(dat_acom != null){
                            $(".combo_aco").text(dat_acom[0][1]);
                            $(".combo_aco").attr("id",dat_acom[0][0]);
                        }
                        if(dat_bebi != null){
                            $(".combo_beb").text(dat_bebi[0][1]);
                            $(".combo_beb").attr("id",dat_bebi[0][0]);
                        }
                                                
                        $("#id_tmpcombo").attr("value",idcom);
    
                        tipos.forEach(function(T){
                            if(T[0]==1){     
                                var fila = $('<li class="combo_pla" value = "'+T[1]+'">'+ T[2] +'</li>');
                                $("#combo_plato ").append(fila);
                                $("#id_tmpcombo").text(T[3]);
                            }else{
                                if(T[0]==2){    
                                    var fila = $('<li value = "'+T[1]+'">'+ T[2] +'</li>');
                                    $("#combo_acom ").append(fila);
                                }else{  
                                    var fila = $('<li value = "'+T[1]+'">'+ T[2] +'</li>');
                                    $("#combo_bebida ").append(fila);
                                }
                            }
                        });
                                             
                        tipos1.forEach(function(T){
var fila1 = $("<tr><td name='idpro' style='display:none;' value='"+T[0]+"'></td><td class='col-md-4' name='nom' value='"+T[1]+"'>"+T[3]+"</td><td class='col-md-2' name='uni' value='"+Math.round((T[4]/T[5]))+"'>"+Math.round((T[4]/T[5]))+"</td><td class='col-md-1' name='can'value='1'>1</td><td class='col-md-4'><textarea style='text-transform:uppercase;' name='obs' class='form-control' rows='1' id='comment_obs'>"+T[7]+"</textarea></td><td class='col-md-1'><button type='button' class='btn btn-default row_del1'><i class='fas fa-trash-alt' aria-hidden='true'></i></button></td></tr>");
$("#combo_contenido tbody").append(fila1);

                       });
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }
                   }
            });
            return false;       
        });
    

        $(document).on("click", ".edit_comer", function(i,e){
            $("#myModal_confirmacion").modal('show');
            var id_pro = $(this).parent().parent().attr("data-art");
            var id_det_ped = $(this).parent().parent().attr("data-detped");
            var id_ped = $("#opc1").attr("value");
            $("#btn-comer").addClass("update");
            $("#btn-comer").attr("data-idped",$(this).parent().parent().attr("data-detped"));
            $("#btn-comer").attr("data-idpro",$(this).parent().parent().attr("data-art"));
            $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "info_ped1", datainfo: id_pro, idped: id_ped, iddet: id_det_ped},
                    success: function(res){  
                        $("#myModal_confirmacion").modal('hide');
                        var tipos = res.data;
                                        
                        $("#contenido_pro tbody tr").remove();
                        $("#id_tmpcomer").empty();
                        tipos.forEach(function(T){
                            $("#myModal_confirmacion").modal('hide');
                            $("#id_tmpcomer").attr("value",T["ingrediente"][0]);
                            $("#id_tmpcomer").text(T["ingrediente"][6]);  
                            $("#myModalcomer").text("CONTENIDO " + T["ingrediente"][6]); 
          
                            opc_pla=""; 
                            var observa = "";
                            var estado = "0";
                            var fun = "row_del1";
                            var icono = "fas fa-trash-alt";

                            if(T["ingrediente"][7] != ""){
                                var temp = T["ingrediente"][7].split(":");
                                if(temp.length > 1){
                                    observa = temp[1].trim();
                                }
                            }

                            if(T["ingrediente"][9] != "0"){
                                estado = "1";
                                observa = "";
                                fun = "row_del2";
                                icono = "fa fa-check";
                            }

                            if(T["ingrediente"][8] != ""){
                                    var opciones_plato = T["opcion"];

                                    var opc_pla = "<select class='form-control cambio' name='opc_platos'>";
                                    var opc_plat = "<option value='' selected ='selected'>Opciones</option>";
                                    if(opciones_plato != null){
                                        opciones_plato.forEach(function(W){
                                            opc_plat = opc_plat + "<option data-exi='"+Math.round((W[2]/W[3]))+"' value='"+W[0]+"'>"+W[1]+"</option>";
                                        });
                                    }
                                    opc_pla = opc_pla + opc_plat + "</select>";

var fila1 = $("<tr><td name='est' style='display:none;'>"+estado+"</td><td name='idpro' style='display:none;' value='"+T["ingrediente"][0]+"'></td><td class='col-md-3' name='nom' value='"+T["ingrediente"][1]+"'>"+T["ingrediente"][3]+"</td><td class='col-md-2' name='uni' value='"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"'>"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"</td><td class='col-md-1'><input name='can' type='number' value='1' min='1' max='1' class='form-control cant alignRight'></input></td><td class='col-md-3'><textarea style='text-transform:uppercase;' name='obs' class='form-control' rows='1' id='comment_obs' onClick='this.select()'>"+observa+"</textarea></td><td class='col-md-2'>"+opc_pla+"</td><td class='col-md-1'><button type='button' class='btn btn-default "+fun+"'><i class='"+icono+"' aria-hidden='true'></i></button></td></tr>");

                                $("#contenido_pro tbody").append(fila1);

                            }else{  
    
var fila1 = $("<tr><td name='est' style='display:none;'>"+estado+"</td><td name='idpro' style='display:none;' value='"+T["ingrediente"][0]+"'></td><td class='col-md-3' name='nom' value='"+T["ingrediente"][1]+"'>"+T["ingrediente"][3]+"</td><td class='col-md-2' name='uni' value='"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"'>"+Math.round((T["ingrediente"][4]/T["ingrediente"][5]))+"</td><td class='col-md-1'><input name='can' type='number' value='1' min='1' max='1' class='form-control cant alignRight'></input></td><td class='col-md-3'><textarea style='text-transform:uppercase;' name='obs' class='form-control' rows='1' id='comment_obs' onClick='this.select()'>"+observa+"</textarea></td><td class='col-md-2'>"+opc_pla+"</td><td class='col-md-1'><button type='button' class='btn btn-default "+fun+"'><i class='"+icono+"' aria-hidden='true'></i></button></td></tr>");

                                $("#contenido_pro tbody").append(fila1);
                            }
                        });
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        $("#myModal_confirmacion").modal('hide');
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }
                   }
            });
            return false;       
        });


        $(document).on("click", ".edit_simple", function(i,e){
            $("#myModal_confirmacion").modal('show');
            var id_pro = $(this).parent().parent().attr("data-art");
            var id_det_ped = $(this).parent().parent().attr("data-detped");
            var id_ped = $("#opc1").attr("value");
            $("#btn-simple").addClass("update");
            $("#btn-simple").attr("data-idped",$(this).parent().parent().attr("data-detped"));
            $("#btn-simple").attr("data-idpro",$(this).parent().parent().attr("data-art"));
            $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "info_ped2", datainfo: id_pro, idped: id_ped, iddet: id_det_ped},
                    success: function(res){
                        var observ = res.data;
                        $("#sim_obs").val(observ);
                        $("#myModal_confirmacion").modal('hide');
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }
                        $("#myModal_confirmacion").modal('hide');
                   }
            });
            return false;       
        });
    

        $(document).on("click", ".row_del", function(i,e){
			
			var fila = $(this);
            var insumm = $(this).parent().parent().attr("data-detped");
            var data_ped = $("#opc1").attr("value");
			<?php if((in_array("X", $funciones))){echo "
				$('#cobrar_edit').modal('hide');
				swal({
					  title: 'Codigo de Autorizacion',
					  text: 'Digite Aqui',
					  input: 'password',
					  confirmButtonText: 'Aceptar',
					  showLoaderOnConfirm: true,
					  showCancelButton: true,
					  preConfirm: function (password) {
						return new Promise(function (resolve, reject) {
						  setTimeout(function() {
							if (password  == '".$codig."') {
							   resolve(); 
							} else {
							   reject('Contraseña incorrecta.');
							}
						  }, 100)
						})
					  },
					  allowOutsideClick: false,
					  allowEscapeKey: false
					}).then(function (){";}else{echo "
					
                        swal({
                            title: '¿Esta seguro que desea remover el producto?',
                            type: 'question',
                            showCancelButton: true,
                            confirmButtonClass: 'btn-danger',
                            confirmButtonText: 'OK'
                        }).then(function(){
                    ";}?>
			

                $("#myModal_confirmacion").modal('show');
                $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: '../service_restaurante_mesa/index.php',
                        data: {funcion: "delete_pro", datainfo: insumm, idped: data_ped},
                        success: function(res){
                            var llego=res.state;
                            if(llego == "OK"){
                                del_fil_fac($("#detalles tbody tr"),fila.parent().parent().attr("data-art"));
                                fila.parent().parent().remove();
                                console.log("ok");   
                            }else{
                                $("#myModal_confirmacion").modal('hide');
                                swal("Error!", "No se pudo eliminar");
                            }
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }
                            $("#myModal_confirmacion").modal('hide');
                       }
                });         
            });
 
             return false;
        });
    
        $(document).on("click", ".row_del1", function(i,e){
            var fila = $(this);
            swal({
                    title: "¿Esta seguro que desea remover el producto?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "OK"
                }).then(function(){
                    fila.parent().parent().find('[name="est"]').text("1");
                    fila.removeClass("row_del1");
                    fila.addClass("row_del2");
                    fila.find('.fa-remove').addClass("fa-check");
                    fila.find('.fa-remove').removeClass("fa-remove");
                    fila.addClass("btn-default1");
                    fila.removeClass("btn-default");
                    fila.parent().parent().find('[name="obs"]').addClass("disable");
                    fila.parent().parent().find('[name="opc_platos"]').addClass("disable");  
                });
                return false;
        });

        $(document).on("click", ".row_del2", function(i,e){
            var fila = $(this);
            swal({
                    title: "¿Esta seguro que desea agregar el producto?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "OK"
                }).then(function(){
                    fila.parent().parent().find('[name=est]').text("0");
                    fila.removeClass("row_del2");
                    fila.addClass("row_del1");
                    fila.find('.fa-check').addClass("fa-remove");
                    fila.find('.fa-check').removeClass("fa-check");  
                    fila.addClass("btn-default");
                    fila.removeClass("btn-default1");
                    fila.parent().parent().find('[name="obs"]').removeClass("disable"); 
                    fila.parent().parent().find('[name="opc_platos"]').removeClass("disable");  
                });
                return false;
        });

        function number_unfor(number){
            return number.replace("$","").replace(/\./g, "");
        }

        function number_for2(number){
            return number.toFixed(2);
        }

        function number_for1(number){
            return "$"+number.toFixed(2).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
        }

        function number_unfor1(number){
            var auu = number_unfor(number);
            return auu.substring(0, auu.length-2) + "." + auu.substring(auu.length,auu.length-2);
        }

        function number_unfor2(number){
            return number.substring(0, number.length-3);
        }

        function precision(numero, decimal){
            var str_numero = parseFloat(numero).toFixed(decimal);
            return parseFloat(str_numero);
        }
                    
        function number_for(number){
            return "$"+number.toFixed(0).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
        }
       
        


        $(document).on("change", ".edit", function(){

            var fila = $(this).parent().parent();
            var dscto =0;     
            var vlr_venta = parseInt(number_unfor(fila.find('[name="vlr_venta"]').text()));
            
            var iva = parseFloat(fila.find('[name="vlr_iva"]').text());
            var cant = parseFloat(fila.find('input[name="cant"]').val());
                               

                validar(null);  

            function validar(res){
                
                


                var iva_por = parseFloat((iva/100)); 
                var iva_por_real = parseFloat(fila.data("base")); 
                var subtotal = ((vlr_venta*cant)-(dscto*cant));
                
                var ivva = parseFloat(fila.data("otro"));
                var ivva2 = parseFloat(fila.data("otro2"));
                if(fila.data("bolsa") == 1){
                    var impcon = (cant*ivva);
                    var impcon2 = 0;
                }else{
                    var impcon = (parseFloat(fila.data("otro")) < 1) ? ((subtotal/iva_por_real)*(ivva)) : (cant*ivva);
                    var impcon2 = (parseFloat(fila.data("otro2")) < 1) ? ((subtotal/iva_por_real)*(ivva2)) : (cant*ivva2);
                }

                var iva_pesos = parseFloat((subtotal/iva_por_real)*iva_por);
                var total = subtotal;

                fila.find('[name="iva"]').text(iva_pesos);
                fila.find('[name="impoo"]').text(impcon);
                fila.find('[name="impoo2"]').text(impcon2);
                fila.find('[name="total"]').text(number_for1((total)));
                fila.find('[name="dscto"]').val(Math.round(dscto));
                fila.find('[name="dscto"]').data("dscto_und",Math.round(dscto));

                setTimeout(function(){
                  summary();
                }, 100);
            }
        });

        $(document).on("change", ".edit2", function(){

            var fila = $(this).parent().parent();
            var dscto =0;     
            var vlr_venta = parseInt(number_unfor(fila.find('[name="vlr_venta"]').text()));
            
            var iva = parseFloat(fila.find('[name="vlr_iva"]').text());
            var cant = parseFloat(fila.find('input[name="cant"]').val());
                               

                var insumm = $(this).parent().parent().attr("data-detped");
                var data_ped = $("#opc1").attr("value");

                $.ajax({
                    async: false,
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "modifi", id_art: insumm, cant_actual : cant},
                    success: function(res){
                        validar2(null);
                    },  
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }
                        validar2(null);
                    }
                });

            function validar2(res){
                
                


                var iva_por = parseFloat((iva/100)); 
                var iva_por_real = parseFloat(fila.data("base")); 
                var subtotal = ((vlr_venta*cant)-(dscto*cant));
                
                var ivva = parseFloat(fila.data("otro"));
                var ivva2 = parseFloat(fila.data("otro2"));
                if(fila.data("bolsa") == 1){
                    var impcon = (cant*ivva);
                    var impcon2 = 0;
                }else{
                    var impcon = (parseFloat(fila.data("otro")) < 1) ? ((subtotal/iva_por_real)*(ivva)) : (cant*ivva);
                    var impcon2 = (parseFloat(fila.data("otro2")) < 1) ? ((subtotal/iva_por_real)*(ivva2)) : (cant*ivva2);
                }

                var iva_pesos = parseFloat((subtotal/iva_por_real)*iva_por);
                var total = subtotal;

                fila.find('[name="iva"]').text(iva_pesos);
                fila.find('[name="impoo"]').text(impcon);
                fila.find('[name="impoo2"]').text(impcon2);
                fila.find('[name="total"]').text(number_for1((total)));
                fila.find('[name="dscto"]').val(Math.round(dscto));
                fila.find('[name="dscto"]').data("dscto_und",Math.round(dscto));

                setTimeout(function(){
                  summary();
                }, 100);
            }
        });
            
        function summary(){
            if($("#detalles tbody tr").length > 0){
                if($("#opc1").data("domi") == 0){$("#btnModalPagar").prop("disabled",false);}
                $("#btnpreimp").prop("disabled",false);
                
                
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
                var propinaa = ($("#btnsave").prop("disabled")) ? <?php echo $data_caja[5]?> : 0;

                var grupos_art= [];
                var repetido = 0;

                            
                $("#detalles tbody tr").each(function(i,e){

                    var iva = parseFloat($(this).find('[name="vlr_iva"]').text()); 
                    var iva_por = parseFloat((iva/100)); 
                    var iva_por_real = parseFloat($(this).data("base"));

   
                    tot_cant = parseFloat($(this).find('[name="cant"]').val()) + parseFloat(tot_cant);
                    var grupd = $(this).data("grupo");
                    var subtot =((parseFloat(number_unfor($(this).find('[name="vlr_venta"]').text())) * parseFloat($(this).find('[name="cant"]').val())) / (iva_por_real));
                    var desct = 0;
                    var t_iva = parseFloat($(this).find('[name="iva"]').text());
                    var impp1 = parseFloat($(this).find('[name="impoo"]').text());
                    var impp2 = 0;

                    tot_desc    += desct; 
                    tot_iva     += t_iva;
                    tot_impcon  += impp1;
                    tot_impcon2 += impp2;
                    tot_sub     += subtot;

                    tot_iva2  += t_iva;
                    tot_sub2  += subtot;
                    tot_desc2 += desct;
                    basegru = (subtot-desct);
                                                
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

                var id_client = $("#opc1").data("id_client");
                var modell = "<?php echo $data_caja[6];?>";

                var json_data = JSON.stringify({
                    "id_client": id_client,
                    "base_iva": tot_iva2,
                    "base_rete" : (tot_sub2-tot_desc2),
                    "tipo_ven" : modell,
                    "det" : grupos_art
                });

                var respro = Math.round((tot_sub*(propinaa/100))/100)*100;
                var totp = precision(tot_sub,2)+precision(tot_impcon,2)+precision(tot_impcon2,2)+precision(tot_iva,2)+precision(respro,2);

                $('#table-summary [name="tot_sub"]').text(number_for2(tot_sub));
                $('#table-summary [name="tot_iva"]').text(number_for2(tot_iva));
                $('#table-summary [name="tot"]').text(number_for1(Math.round(totp)));
                $('#table-summary [name="tot_pro"]').text(number_for2(respro));
                $('#table-summary [name="tot_cant"]').text(number_for2(tot_cant));
                $('#table-summary [name="tot_impo"]').text(number_for2(tot_impcon));
				$('#table-summary [name="tot_dsto"]').text("$0.00");

                if(id_client > 0){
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

                                tot = (((precision(tot_sub,2)+precision(tot_impcon,2)+precision(tot_impcon2,2)+precision(tot_iva,2)+precision(respro,2)))-(precision(rete_f,2)+precision(rete_iva,2)+precision(rete_ica,2)));

                                $('#table-summary [name="tot"]').text(number_for1(Math.round(tot)));
                            }
                            
                        },
                        error: function( jqXHR, textStatus, errorThrown ) {
                           
                            if (jqXHR.status === 0) {
                                swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                            } else if (jqXHR.status == 404) {
                                swal("Error!","Pagina no encontrada");
                            } else if (jqXHR.status == 500) {
                                swal("Error!","Error interno del servidor");
                            } else if (textStatus === 'timeout') {
                                swal("Error!","Error tiempo de espera.");
                            } else if (textStatus === 'abort') {
                                swal("Error!","Error peticion abortada.");
                            } else {
                                swal("Error!","Error no detectado: " + jqXHR.responseText);
                            }   
                        }
                    });
                }
                
                     
            }else{
                $("#btnModalPagar").prop("disabled",true);
                $("#btnpreimp").prop("disabled",true);
                $('#table-summary [name="tot_sub"]').text("$0.00");
                $('#table-summary [name="tot_iva"]').text("$0.00");
                $('#table-summary [name="tot_impo"]').text("$0.00");
                $('#table-summary [name="tot_cant"]').text(0);
                $('#table-summary [name="tot"]').text("$0.00");
                $('#table-summary [name="tot_pro"]').text("$0.00");
                $('#table-summary [name="tot_dsto"]').text("$0.00");
                $('#table-summary [name="tot_retef"]').text("$0.00");
                $('#table-summary [name="tot_reteiv"]').text("$0.00");
                $('#table-summary [name="tot_reteic"]').text("$0.00");
            }
        }

        $(document).on("change", ".cambio", function(){
            if($(this).find("option:selected").text() != "Opciones"){
                $(this).parent().parent().find("[name='nom']").attr("value",$(this).find("option:selected").val());
                $(this).parent().parent().find("[name='nom']").text($(this).find("option:selected").text());

                if($(this).find("option:selected").attr("data-exi") != "NaN"){
                    $(this).parent().parent().find("[name='uni']").attr("value",$(this).find("option:selected").attr("data-exi"));
                    $(this).parent().parent().find("[name='uni']").text($(this).find("option:selected").attr("data-exi"));
                }else{
                    $(this).parent().parent().find("[name='uni']").attr("value","0");
                    $(this).parent().parent().find("[name='uni']").text("0");
                }
                    
            }
        });
        
        $(document).on("change", '#habitacion', function(){  
            var chek = $('option:selected',this).val();
            var habit = $('option:selected',this).data("hab");
            var client = $('option:selected',this).data("cli");
            var nomhab = $('option:selected',this).text();
            swal({
              title: '¿Esta seguro de cargar la cuenta a la habitacion '+nomhab+' ?',
              type: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Yes',
              cancelButtonText: 'No',
              confirmButtonClass: 'btn btn-success',
              cancelButtonClass: 'btn btn-danger',
              buttonsStyling: false
            }).then(function () {
                
                var data_ajax = summaryAJSON();

                var articulos = filaAJSON2($("#detalles tbody tr.tr_detalle"),"F");
                if(articulos.length > 0){
                    data_ajax["items"] = articulos; 
                }
                data_ajax["idpedido"] = $("#opc1").attr("value");
                data_ajax["localizador"] = $("#opc1").data("id_mesa");
                data_ajax["id_cliente"] = client;
        
                data_ajax["id_ptv"] = <?php echo $id_ptv; ?>;
                data_ajax["tot_pagado"] = number_unfor($("#pago_total").text());
                data_ajax["tipo_venta"] = $('#form_tipo_venta [name*="tipo_venta"]').val();
                data_ajax["tipo_venta_mov"] = $('#form_tipo_venta [name*="tipo_venta_mov"]').val();
                data_ajax["cambio"] = number_unfor($("#pago_cambio").text());

                data_ajax["idhab"] = habit;
                data_ajax["idche"] = chek;

                var datajax = JSON.stringify(data_ajax);

                $("#myModal_confirmacion").modal('show');
                $("#pagar").prop("disabled",true);
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '../service_restaurante_mesa/index.php',
                    data: {funcion: "uphotel" , data: datajax },
                    success: function(res){ 
                        $("#habitacion").val("");
                        $("#pagar").prop("disabled",false);
                        $("#myModal_confirmacion").modal('hide');
                        $("#modalPagar").modal("hide");
                        refrescar_pagos();
                        refrescar();
                        if(res.data){
                            if(res.data.impresion != ''){
                                $("#s_comed").prop('checked', false);
                                var html_obj = $(""+res.data.impresion+"");
                                $("#modalImp").modal("hide");
                                const newWin = window.open("", "_blank");
                                newWin.document.write(`<html><head><title>` + document.title  + `</title>`);
                                newWin.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: 'MS Courier New', monospace} p {font-size: 12px !important;}h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{font-size: 12px;text-align: center;}.hfont{font-size: 15px !important;} body{margin:0 !important;padding: 0 !important}  html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .vlr{display:flex;justify-content: space-between;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold;font-size: 14px;} body:after{content: 'COPIA'; font-size: 5em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;position: fixed;top: 33%;right: 0;bottom: 0;left: 0; -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>`);
                                newWin.document.write(html_obj.html());
                                newWin.document.write(`</body></html>`);

                                newWin.document.close(); 
                                newWin.focus(); 

								
								waitForImagesToLoad(newWin, () => {
									newWin.print();
									newWin.close();
								});
								
                            }else{
                                swal("Info!", "No Hay nada que imprimir");
                            }
                        }   
                    },
                    error: function( jqXHR, textStatus, errorThrown ) {
                        if (jqXHR.status === 0) {
                            swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                        } else if (jqXHR.status == 404) {
                            swal("Error!","Pagina no encontrada");
                        } else if (jqXHR.status == 500) {
                            swal("Error!","Error interno del servidor");
                        } else if (textStatus === 'timeout') {
                            swal("Error!","Error tiempo de espera.");
                        } else if (textStatus === 'abort') {
                            swal("Error!","Error peticion abortada.");
                        } else {
                            swal("Error!","Error no detectado: " + jqXHR.responseText);
                        }   
                        $("#pagar").prop("disabled",false);
                        $("#myModal_confirmacion").modal('hide');
                    }
                }); 
                
    
            },function (dismiss) {
                $("#habitacion").val("");
            }); 
                
        });

        function filaAJSON2(filas,metodo){
            var falla = false;
            var mensaje_error = "";
            var articulos = [];
            
            filas.each(function(i,e){
                var fila = $(this);
                var id_art = fila.attr("data-art");
                var tot_sub = precision((parseFloat(number_unfor(fila.find('[name="vlr_venta"]').text())) * parseFloat(fila.find('[name="cant"]').val())),2);
                var tot_iva =  precision(parseFloat(fila.find('[name="iva"]').text()),2);
                var tot_ipo =  precision(parseFloat(fila.find('[name="impoo"]').text()),2);
                var tot_ipo2 = 0;
                var tot_desc = 0;

                var tot = parseInt(number_unfor1(fila.find('[name="total"]').text()));
                var tot_cant = parseFloat(fila.find('[name="cant"]').val());
                var valor_v = precision(parseFloat(number_unfor(fila.find('[name="vlr_venta"]').text())),2);
                var ref = fila.find('[name="ref"]').text();
                var nombre = fila.find('[name="nombre"]').text();
                var pos = (nombre.indexOf("(Dscto") > 1) ? nombre.indexOf("(Dscto") : nombre.length;
                nombre = nombre.substring(0,pos);
                var serrv = fila.data("servv");
                var bolsas = fila.data("bolsa");

                
                if( tot_cant == 0 ){
                    mensaje_error += '<li>EL ARTICULO CON REFERENCIA <strong>'+ref+' - '+nombre+'</strong> NO PUEDE TENER CANTIDADES EN 0</li>';
                    falla = true;
                }
                if( 0 >= valor_v && bolsas == 0){
                    mensaje_error += '<li>EL ARTICULO CON REFERENCIA <strong>'+ref+'</strong> NO TIENE PRECIO DE VENTA </li>';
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
                    "servicio" : serrv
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

        var table_arts = $("#art_result").DataTable({

            "language": {
                "lengthMenu": "Mostrar _MENU_  por página",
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
                "url": "../service_restaurante_mesa/index.php",
                "data": {funcion: "getArts"}
            },
            columns: [
                {
                    "className":      'details-control',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": ''
                },
                { data: 'id_art' },
                { data: 'nombre' },
                { data: 'precio' }
            ],
            scrollY:        '52vh',
            scrollCollapse: true
        });

        $("#btn_productos").on("click", function(){
             $("#modalArticulo2").modal('show');
        });

        $('#modalArticulo2').on('shown.bs.modal', function () {
            table_arts.search('').draw();
            $("#ref_product").click();
        });
		
		$("#btn_add_obs").on("click",function(){
			var txt='';
			if($("#btn_add_obs").data("obb") != '' && $("#btn_add_obs").data("obb") != undefined){
				txt=$("#btn_add_obs").data("obb");
			}
			swal({
				title: 'Observacion',
				input: 'textarea',
				inputValue: txt,
				inputPlaceholder: 'Observacion',
				confirmButtonText: 'Continuar',
				showLoaderOnConfirm: true,
				showCancelButton: true,
				allowOutsideClick: false,
				allowEscapeKey: false
			}).then((result) => {
				if(result){
					$("#btn_add_obs").data("obb",result);
				}
			});
		});

        $(document).on("change","#cli_resol",function(){
            if($(this).val() != "0"){               
                $("#btn_add_obs").data("resolu",$(this).val());
                swal("Resolucion", "Guardada", "success")                            
            }else{
                $("#btn_add_obs").data("resolu","");
            }
             $("#cli_resol").prop("disabled",true);
        });

        $(document).on("click", "#btn_cli_resol", function(){ 
            $("#cli_resol").prop("disabled",false);
        });

        $('#fel_cambio').on('shown.bs.modal', function () {
            $("#auto_fel").focus();
        }); 

        $("#save_fel_cam").on("click", function(){
            if($("#auto_fel").data("id") != "0"){
                swal({
                    title: "¿Está seguro que desea cambiar el numero de factura?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "OK"
                }).then(function(){ 
                    
                    var nommcf = $("#auto_fel").val();
                    $("#btn_add_obs").data("nfel",nommcf);
                    $("#btn_add_obs").data("nctg","");
                    $("#btn_add_obs").data("resolu",$("#auto_fel").data("id"));   
                    $("#fel_cambio").modal('hide'); 
                    swal("Factura", "Numero guardado", "success")       
                    
                    return false;
                });
            }else{
                swal("Factura", "Numero Incorrecto!", "error")
                $("#auto_fel").val("");
            }
        }); 

        $('#fel_ctg').on('shown.bs.modal', function () {
            $("#auto_ctg").focus();
        }); 

        $("#save_fel_ctg").on("click", function(){
            swal({
                title: "¿Está seguro de guardar este numero?",
                type: "question",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "OK"
            }).then(function(){ 

                var noctg = $("#auto_ctg").val();
                $("#btn_add_obs").data("nctg",noctg);
                $("#btn_add_obs").data("nfel","");

                $("#fel_ctg").modal('hide');
                return false;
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
                        swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
                    } else if (jqXHR.status == 404) {
                        swal("Error!","Pagina no encontrada");
                    } else if (jqXHR.status == 500) {
                        swal("Error!","Error interno del servidor");
                    } else if (textStatus === 'timeout') {
                        swal("Error!","Error tiempo de espera.");
                    } else if (textStatus === 'abort') {
                        swal("Error!","Error peticion abortada.");
                    } else {
                        swal("Error!","Error no detectado: " + jqXHR.responseText);
                    }   
                }
            });
            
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
		
		
    
   });
	
	function obtenerUsuarioVendedor () {
            
		$.ajax({
			type: 'POST',
			dataType: 'json',
			url: '../blank_service_POS/index.php',
			data: {
				funcion: "getVendedorUsuario",
				codigo_cot: null
			},
			success: function(res){
				$('#vendedor').val(res.data[0]["razon"]);
				$('#vendedor').data("id", res.data[0]["id"]);
			}
		});
	}

    
</script>
</body>
</html>
<?php
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['blank_venta_res_mesa']['contr_erro'] = 'off'; 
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
function generar_color($rgb){
$_SESSION['scriptcase']['blank_venta_res_mesa']['contr_erro'] = 'on';
   
                        $vermell= substr($rgb,1,2); 
                        $verd = substr($rgb,3,2); 
                        $blau = substr($rgb,5,2); 

                        $enter_vermell= hexdec($vermell); 
                        $enter_verd= hexdec($verd); 
                        $enter_blau= hexdec($blau); 

                        $valor = hexdec(22); 

                        $umbral = 255/2; 

                        $foscor= ($enter_vermell + $enter_verd + $enter_blau) /3; 

                        if($foscor >= $umbral){ 
                            $enter_vermell = ($enter_vermell-$valor<00) ? 00 : $enter_vermell-$valor; 
                            $enter_verd = ($enter_verd-$valor<00) ? 00 : $enter_verd-$valor; 
                            $enter_blau = ($enter_blau-$valor<00) ? 00 : $enter_blau-$valor;  
                        } 

                        $vermell=dechex($enter_vermell); 
                        $verd=dechex($enter_verd); 
                        $blau=dechex($enter_blau); 

                        $rgb="#".$vermell.$verd.$blau; 
                        return $rgb; 
                    
$_SESSION['scriptcase']['blank_venta_res_mesa']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['blank_venta_res_mesa']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_venta_res_mesa($nmgp_val);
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
            nm_limpa_str_blank_venta_res_mesa($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_venta_res_mesa']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_venta_res_mesa") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_POST["usr_empresa"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_empresa"]);
   }
   if (isset($_GET["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_GET["usr_empresa"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_empresa"]);
   }
   if (!isset($_SESSION["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = "";
   }
   if (isset($_POST["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_POST["usr_login"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_login"]);
   }
   if (isset($_GET["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_GET["usr_login"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_login"]);
   }
   if (!isset($_SESSION["usr_login"])) 
   {
       $_SESSION["usr_login"] = "";
   }
   if (isset($_POST["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_POST["usr_centrocostos"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_centrocostos"]);
   }
   if (isset($_GET["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = $_GET["usr_centrocostos"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_centrocostos"]);
   }
   if (!isset($_SESSION["usr_centrocostos"])) 
   {
       $_SESSION["usr_centrocostos"] = "";
   }
   if (isset($_POST["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_POST["nit_emp"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["nit_emp"]);
   }
   if (isset($_GET["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_GET["nit_emp"];
       nm_limpa_str_blank_venta_res_mesa($_SESSION["nit_emp"]);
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_venta_res_mesa";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_venta_res_mesa' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_venta_res_mesa' == $sReferer || 'blank_venta_res_mesa_' == substr($sReferer, 0, 21))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   $STR_lang    = (isset($_SESSION['scriptcase']['str_lang']) && !empty($_SESSION['scriptcase']['str_lang'])) ? $_SESSION['scriptcase']['str_lang'] : "es";
   if (isset($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['lang'])) {
       $STR_lang = $_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['lang'];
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
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_venta_res_mesa')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_venta_res_mesa_erro.php");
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
                nm_limpa_str_blank_venta_res_mesa($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($usr_empresa)) 
       {
           $_SESSION['usr_empresa'] = $usr_empresa;
           nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_empresa"]);
       }
       if (isset($usr_login)) 
       {
           $_SESSION['usr_login'] = $usr_login;
           nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_login"]);
       }
       if (isset($usr_centrocostos)) 
       {
           $_SESSION['usr_centrocostos'] = $usr_centrocostos;
           nm_limpa_str_blank_venta_res_mesa($_SESSION["usr_centrocostos"]);
       }
       if (isset($nit_emp)) 
       {
           $_SESSION['nit_emp'] = $nit_emp;
           nm_limpa_str_blank_venta_res_mesa($_SESSION["nit_emp"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
       if (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N") 
       { 
           $_SESSION['scriptcase']['sc_apl_seg']['blank_venta_res_mesa'] = "on";
       } 
       if (!$_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['opc_psq'] && !isset($_SESSION['scriptcase']['blank_venta_res_mesa']['session_timeout']['redir'])) 
       { 
          if (!isset($_SESSION['scriptcase']['sc_apl_seg']['blank_venta_res_mesa']) || $_SESSION['scriptcase']['sc_apl_seg']['blank_venta_res_mesa'] != "on")
          { 
              $NM_Mens_Erro = $Nm_lang['lang_errm_unth_user'];
              $nm_botao_ok = ($_SESSION['sc_session'][$script_case_init]['blank_venta_res_mesa']['iframe_menu']) ? false : true;
              if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
              {
                  foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
                  {
                      if (in_array("blank_venta_res_mesa", $apls_aba))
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
   $contr_blank_venta_res_mesa = new blank_venta_res_mesa_apl();
   $contr_blank_venta_res_mesa->controle();
//
   function nm_limpa_str_blank_venta_res_mesa(&$str)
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

<?php
   include_once('blank_factura_venta_detalles_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_factura_venta_detalles_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_factura_venta_detalles"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "admin"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20220921"; 
      $this->nm_hr_criacao   = "175623"; 
      $this->nm_autor_alt    = "csibaja"; 
      $this->nm_dt_ult_alt   = "20260224"; 
      $this->nm_hr_ult_alt   = "115834"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_factura_venta_detalles']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_factura_venta_detalles']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_factura_venta_detalles';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['actual_lang']) || $_SESSION['scriptcase']['blank_factura_venta_detalles']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_factura_venta_detalles']['actual_lang'] = $this->str_lang;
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
          include_once("blank_factura_venta_detalles_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_factura_venta_detalles"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_factura_venta_detalles"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_factura_venta_detalles_erro.class.php"); 
      $this->Erro = new blank_factura_venta_detalles_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_factura_venta_detalles'); 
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
      if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXsDQJwD1BeVWJeDMzGVIBODuFGVoF7DcNmZkFGDSBeZMJeDMBYVkXeV5FaVoB/HQXsH9FUD1veD5FaHgrwV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgveVkJ3DWF/VoBiDcJUZSX7Z1BYHuFaHuzGVcFKV5F/HIXGD9JmH9BqD1rwZMBqDMveHArsH5F/DoJsDcBiH9X7D1veHuFaHuNOZSrCH5FqDoXGHQJmZ1F7HArYD5BqDMNKZSXeDWr/DoJeD9XsZSX7Z1N7VWFaHgrKV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgvCZSXeDWr/VoX7DcJeDQX7Z1N7D5B/HgrYDkBODWF/VoB/DcBqH9FaD1rKZMFaDErKVkXeDWX7DoFUD9NmH9X7HABYD5NUHuBYVcFKDWFaVoJwDcJUZ1F7HArYZMB/DMBYHEXeDuFYVoX7DcBwDQFGD1BOD5NUHuzGVcFKDur/VorqHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoJeHQFYZ9XGHAvCVWBqHgrKZSNiH5XCHIX7HQXGZkBiHArKZMJeHgBOHEXeDWX7VoFGHQJKDQJsZ1vCV5FGHuNOV9FeDWXCHIF7HQBqZSBqHANOHQFUDMvCHArsDWr/HMJwHQXGDuFaD1vOVWJeDMrYVcXKHEF/VoBiHQFYZkFGHANOHQBqDMvCHErCHEXCHMJsHQXGDQFUHIrwHuBODMNODkB/H5XCHMF7DcBwH9B/HIrwV5JeDMBYDkBsH5FYHMBqHQJeH9FUDSBYHQJeHgrwVcBUDur/HIJsHQFYZkBiHIBeHQX7HgBeHEJqDuJeHMFaHQXGDuBqDSzGVWJeHgrwVcB/DWB3VEX7HQFYZkFGHArYHuFUHgNOHENiDWF/DoJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBOHQBqZSBqZ1rYHQFaHgNKHEJqDuJeHIBOHQXGDuFaZ1N7HuB/DMNODkBsDWFaHIFUHQFYZ1BOHANOHuB/DMvCHErCH5FYHMJeHQXGDQFUHANOHQFaHgrwVcB/DWB3VoFGDcBwH9B/HIrwV5JeDMBYDkBsH5FYHIF7HQJeH9BiDSrwHuraHgvOVcB/HEF/HIBiHQFYZ1BOHAN7HQNUHgveZSJqHEXCHIraHQXGDQFUDSzGVWJeDMrYDkBsH5FqHMF7HQFYZ1BODSNOHQJsHgNKHErCDWr/HMJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBqHQBqVINUHIBeHuFGDMveDkXKDWB3DoJeHQXGDQFUHANOHQJsDMzGDkBsDur/HINUHQFYZkBiHAvCZMBOHgNKZSJ3H5X/ZuB/HQXGDuFaZ1N7HuBODMvOZSJqH5B3VEraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwV5JeHgvsVcFCH5XCDoX7DcNwH9BqD1NaZMJwHgvCZSJqDWF/DoJeD9XsZSX7HIrwV5BOHgvsVcBOV5X/VoFaHQBsZSB/DSrYV5FGDMzGHEJGH5X/DoB/HQNmH9X7HABYVWJsDMBYVcBODWFaDoFUDcJUZkFUZ1BeZMBqHgBYHAFKV5FaZuBqD9NmZSFGHIrwV5BOHuNODkBOV5X7VENUHQFYH9FaD1rwD5rqDErKVkXeHEFqDoBOD9NmDQJsD1BeV5FUHuzGDkBOH5XKVoraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwD5BOHuNODkFCH5FqVENUDcNwH9FaD1rKV5FaDErKVkXeDWX7DoBOD9NwDQJwD1BeV5BqHgrKVcFCDWJeVErqDcJUZ1FaHAN7HQJwDEBODkFeH5FYVoFGHQJKDQBqHAvmV5JeDMvOZSNiDWBmVorqHQNmVINUHAvCZMB/HgBeHEFiV5B3DoF7D9XsDuFaHAveHuF7HgvOZSNiH5XCVorqD9BsZkBiHABYHQNUHgBeVkJGHEFqHIXGHQBiZSX7DSN7VWBODMrYVcFKH5XKDoXGHQJmZ1F7Z1vmD5rqDEBOHArCDWF/HIJwD9XsDQJsHABYD5FaHgvsVcBOV5F/DoNUD9XOZSB/Z1BOD5raHgBOHEFiDWFqVoX7DcBwZSX7HArYD5JsHuNODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBYHAFKV5B3DoBO";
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['embutida_init']) 
      {
          if (!isset($_SESSION['fecha_ini'])) 
          {
              $this->nm_falta_var .= "fecha_ini; ";
          }
          if (!isset($_SESSION['fecha_fin'])) 
          {
              $this->nm_falta_var .= "fecha_fin; ";
          }
          if (!isset($_SESSION['tipo_cliente'])) 
          {
              $this->nm_falta_var .= "tipo_cliente; ";
          }
          if (!isset($_SESSION['centrocosto'])) 
          {
              $this->nm_falta_var .= "centrocosto; ";
          }
          if (!isset($_SESSION['con_retefuente'])) 
          {
              $this->nm_falta_var .= "con_retefuente; ";
          }
          if (!isset($_SESSION['cliente'])) 
          {
              $this->nm_falta_var .= "cliente; ";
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
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_factura_venta_detalles']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_factura_venta_detalles_apl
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

      $this->Ini = new blank_factura_venta_detalles_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_factura_venta_detalles']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_factura_venta_detalles']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_factura_venta_detalles']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_factura_venta_detalles'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_factura_venta_detalles']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_factura_venta_detalles']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_factura_venta_detalles') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_factura_venta_detalles']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_factura_venta_detalles")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_factura_venta_detalles']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_factura_venta_detalles']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_factura_venta_detalles']['exit'];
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
      include_once($this->Ini->path_aplicacao . "blank_factura_venta_detalles_erro.class.php"); 
      $this->Erro      = new blank_factura_venta_detalles_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'on';
if (!isset($_SESSION['cliente'])) {$_SESSION['cliente'] = "";}
if (!isset($this->sc_temp_cliente)) {$this->sc_temp_cliente = (isset($_SESSION['cliente'])) ? $_SESSION['cliente'] : "";}
if (!isset($_SESSION['con_retefuente'])) {$_SESSION['con_retefuente'] = "";}
if (!isset($this->sc_temp_con_retefuente)) {$this->sc_temp_con_retefuente = (isset($_SESSION['con_retefuente'])) ? $_SESSION['con_retefuente'] : "";}
if (!isset($_SESSION['centrocosto'])) {$_SESSION['centrocosto'] = "";}
if (!isset($this->sc_temp_centrocosto)) {$this->sc_temp_centrocosto = (isset($_SESSION['centrocosto'])) ? $_SESSION['centrocosto'] : "";}
if (!isset($_SESSION['tipo_cliente'])) {$_SESSION['tipo_cliente'] = "";}
if (!isset($this->sc_temp_tipo_cliente)) {$this->sc_temp_tipo_cliente = (isset($_SESSION['tipo_cliente'])) ? $_SESSION['tipo_cliente'] : "";}
if (!isset($_SESSION['fecha_fin'])) {$_SESSION['fecha_fin'] = "";}
if (!isset($this->sc_temp_fecha_fin)) {$this->sc_temp_fecha_fin = (isset($_SESSION['fecha_fin'])) ? $_SESSION['fecha_fin'] : "";}
if (!isset($_SESSION['fecha_ini'])) {$_SESSION['fecha_ini'] = "";}
if (!isset($this->sc_temp_fecha_ini)) {$this->sc_temp_fecha_ini = (isset($_SESSION['fecha_ini'])) ? $_SESSION['fecha_ini'] : "";}
  $fecha_inicio = date('d/m/Y', strtotime($this->sc_temp_fecha_ini));
$fecha_fin = date('d/m/Y', strtotime($this->sc_temp_fecha_fin));

if ($fecha_inicio == $fecha_fin) {
	$txt_title = " Fecha: " . $fecha_inicio;
} else {
	$txt_title = "Fecha: ". $fecha_inicio . " - " . $fecha_fin;
}

$txt_title .= " TIPO DE CLIENTE: ". $this->get_tipo_cliente($this->sc_temp_tipo_cliente);
$txt_title .= " CENTRO DE COSTO: ". $this->get_centro_costo($this->sc_temp_centrocosto);


?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<title>Factura venta</title>
		<link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/jq-3.3.1/jszip-2.5.0/dt-1.10.18/b-1.5.4/b-colvis-1.5.4/b-flash-1.5.4/b-html5-1.5.4/b-print-1.5.4/cr-1.5.0/fh-3.1.4/r-2.2.2/datatables.min.css"/>
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
		<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.5.0/css/bootstrap4-toggle.min.css" rel="stylesheet">
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
		<script type="text/javascript" src="https://cdn.datatables.net/v/dt/jq-3.3.1/jszip-2.5.0/dt-1.10.18/b-1.5.4/b-colvis-1.5.4/b-flash-1.5.4/b-html5-1.5.4/b-print-1.5.4/cr-1.5.0/fh-3.1.4/r-2.2.2/datatables.min.js"></script>


		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
		<!-- 		<link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet"> -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" integrity="sha512-wnea99uKIC3TJF7v4eKk4Y+lMz2Mklv18+r4na2Gn1abDRPPOeef95xTzdwGD9e6zXJBteMIhZ1+68QC5byJZw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.5.0/js/bootstrap4-toggle.min.js"></script>

		<!-- sweet alert -->
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<!-- sweet alert -->

		<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'spinner_loader', 'css/spinner_loader.css'); ?>" />

		<style type="text/css">
			
			.titulo {
				margin-bottom: 15px;
				padding: 10px;
				border-bottom: 2px solid black;
			}
			.titulo h1 {
				font-family:'Play', sans-serif !important;
				font-size: 18px;
				text-align: center;
				font-weight: bold;
			}
			.tg  {
				border-collapse:collapse; border-spacing:0;
			}
			.tg td{
				font-family:'Play', sans-serif !important;
				font-size:13px;
				padding:10px 5px;
				border-style:solid;
				border-width:1px 0 0 0;
				overflow:hidden;
				word-break:normal;
				border-color:black;
			}
			.tg th{
				font-family:'Play', sans-serif !important;
				font-size:13px;
				font-weight:normal;
				padding:10px 5px;
				border-style:solid;
				border-width:0 0 1px 0;
				overflow:hidden;
				word-break:normal;
				border-color:#d0d0d0;
			}
			.tg .tg-lghr{
				border-color:#d0d0d0;
				text-align:center
			}
			.tg .tg-pj2w{
				background-color:#339ef5;
				color:#ffffff;
				border-color:#d0d0d0;
				text-align: center;
			}
			.color-dark {
				background-color:#217eca !important;
			}
			@media screen and (max-width: 767px) { 
				.tg {width: auto !important;}
				.tg col {width: auto !important;}
				.tg-wrap {overflow-x: auto;-webkit-overflow-scrolling: touch;}
			}
			.btnExport {
				background-color: #F5F5F5 !important;
				font-size: 11px !important;
				border: 1px solid #D8D8D8 !important;
				border-radius: 3px !important;
				height: 28px !important;
				vertical-align: middle !important;
				display: inline-block !important;
				text-shadow: 0px 1px 0px #FFF !important;
				color: #222 !important;
			}
			.btn-back {
				box-sizing: border-box;
				margin-right: 0.333em;
				margin-bottom: 0.333em;
				padding: 0.5em 1em;
				border: 1px solid #999;
				border-radius: 2px;
				cursor: pointer;
				font-size: 0.8em;
				font-weight: 500;
				color: black;
				white-space: nowrap;
				overflow: hidden;
				background-color: #e9e9e9;
				background-image: -webkit-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: -moz-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: -ms-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: -o-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: linear-gradient(to bottom, #fff 0%, #e9e9e9 100%);
				filter: progid:DXImageTransform.Microsoft.gradient(GradientType=0,StartColorStr='white', EndColorStr='#e9e9e9');
				-webkit-user-select: none;
				-moz-user-select: none;
				-ms-user-select: none;
				user-select: none;
				text-decoration: none;
				outline: none;
			}
			.float-right { 
				float: right !important;
			}

			input {
				border:1px solid;
				border-radius:4px;
				outline-offset: 0px !important;
			}

			.text-left {text-align: left !important;}
			.text-center {text-align: center !important;}
			.text-bold {font-weight: bold !important;}
			#tableT tbody td:nth-child(1), #tableT thead th:nth-child(1){ text-align: center !important; }
			#tableT tbody td:nth-child(n+7), #tableT thead th:nth-child(n+7){ text-align: right !important; }
			#tableT tbody td:nth-child(n+2):nth-child(-n+5), #tableT thead th:nth-child(n+2):nth-child(-n+5){ text-align: left !important; }

			#tableT2 tbody td:nth-child(n+2), #tableT thead th:nth-child(n+13){ text-align: right !important; }

			.text-right {
				text-align: right !important;
			}
			.btn-switch {
				margin-right: 5px;
				top: -2px;
				float: right !important;
			}
			#tableT2_filter {
				display: none;
			}

			.hiden {
				display: none !important;
			}
		</style>

	</head>
	<body>
		<div id="page-loader"><span class="preloader-interior"></span></div>
		<div class="titulo">
			<h1>
				<span class="table_title">FACTURA VENTAS DETALLE | <?php echo $txt_title; ?></span>
				<small>
					<a href="../control_factura_venta_detalles" class="btn-back float-right text-decoration-none text-reset">Volver</a>
				</small>
				<small>
					<input id="toggle-event" type="checkbox" checked data-toggle="toggle" data-size="sm" data-on="Resumen" data-off="Detalles">
				</small>
			</h1>
		</div>

		
		<div class="tg-wrap mx-4 mt-4">
			<div class="d-flex justify-content-start mb-2">
				<div class="d-flex flex-column align-items-start mr-4">

					<div class="d-flex align-items-center">
						<span class="font-semibold">TOTALES FEL</span>
						<span class="font-semibold ml-4" id="total_ind_fel">0</span>
					</div>

					<div class="w-full bg-white border text-blue-400 rounded-lg flex items-center p-4 mb-6 xl:mb-0">
						<svg
							 class="w-8 h-10 fill-current mr-2 hidden lg:block"
							 viewBox="0 0 20 20"
							 >
							<path
								  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
									 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
									 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
									 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
									 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
								  ></path>
						</svg>

						<div class="text-gray-700 mr-2 text-nowrap">
							<p class="text-xs font-extrabold">IVA 0%</p>
							<p class="text-xs font-extrabold">IVA 5%</p>
							<p class="text-xs font-extrabold">IVA 19%</p>
							<p class="text-xs font-extrabold">INC</p>
						</div>
						<div class="text-gray-700 mr-2 text-right text-nowrap">
							<p class="font-semibold text-xs text-green-500" id="tot_fel_iva_0">0</p>
							<p class="font-semibold text-xs text-green-500" id="tot_fel_iva_5">0</p>
							<p class="font-semibold text-xs text-green-500" id="tot_fel_iva_19">0</p>
							<p class="font-semibold text-xs text-green-500" id="base_inc_fel">0</p> 
						</div>

						<div class="text-gray-700 mr-2 text-nowrap">
							<p class="text-xs font-extrabold">BASE</p>
							<p class="text-xs font-extrabold">BASE</p>
							<p class="text-xs font-extrabold">BASE</p>
							<p class="text-xs font-extrabold">BOLSA</p>
						</div>
						<div class="text-gray-700 text-right text-nowrap">
							<p class="font-semibold text-xs text-green-500" id="base_fel_iva_0">0</p>
							<p class="font-semibold text-xs text-green-500" id="base_fel_iva_5">0</p>
							<p class="font-semibold text-xs text-green-500" id="base_fel_iva_19">0</p>
							<p class="font-semibold text-xs text-green-500" id="tot_inc_fel">0</p>
						</div>
					</div>
				</div>
				<div class="d-flex flex-column align-items-start mr-4">

					<div class="d-flex align-items-center">
						<span class="font-semibold">TOTALES OTRAS FACTURAS</span>
						<span class="font-semibold ml-4" id="total_ind_of">0</span>
					</div>

					<div class="w-full bg-white border text-blue-400 rounded-lg flex items-center p-4 mb-6 xl:mb-0">
						<svg
							 class="w-8 h-10 fill-current mr-2 hidden lg:block"
							 viewBox="0 0 20 20"
							 >
							<path
								  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
									 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
									 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
									 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
									 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
								  ></path>
						</svg>

						<div class="text-gray-700 mr-2 text-nowrap">
							<p class="text-xs font-extrabold">IVA 0%</p>
							<p class="text-xs font-extrabold">IVA 5%</p>
							<p class="text-xs font-extrabold">IVA 19%</p>
							<p class="text-xs font-extrabold">INC</p>
						</div>
						<div class="text-gray-700 mr-2 text-right text-nowrap">
							<p class="font-semibold text-xs text-green-500" id="tot_of_iva_0">0</p>
							<p class="font-semibold text-xs text-green-500" id="tot_of_iva_5">0</p>
							<p class="font-semibold text-xs text-green-500" id="tot_of_iva_19">0</p>
							<p class="font-semibold text-xs text-green-500" id="base_inc">0</p>
						</div>

						<div class="text-gray-700 mr-2 text-nowrap">
							<p class="text-xs font-extrabold">BASE</p>
							<p class="text-xs font-extrabold">BASE</p>
							<p class="text-xs font-extrabold">BASE</p>
							<p class="text-xs font-extrabold">BOLSA</p>
						</div>
						<div class="text-gray-700 text-right text-nowrap">
							<p class="font-semibold text-xs text-green-500" id="base_of_iva_0">0</p>
							<p class="font-semibold text-xs text-green-500" id="base_of_iva_5">0</p>
							<p class="font-semibold text-xs text-green-500" id="base_of_iva_19">0</p>
							<p class="font-semibold text-xs text-green-500" id="tot_inc">0</p> 
						</div>
					</div>
				</div>
				<div class="d-flex flex-column align-items-start mr-4">
				
				<div class="d-flex align-items-center">
					<span class="font-semibold">TOTALES DEVOLUCIONES</span>
					<span class="font-semibold ml-4" id="total_devoluciones">0</span>
				</div>
				
				<div class="w-full bg-white border text-blue-400 rounded-lg flex items-center p-4 mb-6 xl:mb-0">
					<svg
						 class="w-8 h-10 fill-current mr-2 hidden lg:block"
						 viewBox="0 0 20 20"
						 >
						<path
							  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
								 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
								 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
								 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
								 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
							  ></path>
					</svg>

					<div class="text-gray-700 mr-2 text-nowrap">
						<p class="text-xs font-extrabold">IVA 0%</p>
						<p class="text-xs font-extrabold">IVA 5%</p>
						<p class="text-xs font-extrabold">IVA 19%</p>
						<p class="text-xs font-extrabold">INC</p>
					</div>
					<div class="text-gray-700 mr-2 text-right text-nowrap">
						<p class="font-semibold text-xs text-red-500" id="tot_dev_iva_0">0</p>
						<p class="font-semibold text-xs text-red-500" id="tot_dev_iva_5">0</p>
						<p class="font-semibold text-xs text-red-500" id="tot_dev_iva_19">0</p>
						<p class="font-semibold text-xs text-red-500" id="base_inc_dev">0</p>
					</div>

					<div class="text-gray-700 mr-2 text-nowrap">
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BOLSA</p>
					</div>
					<div class="text-gray-700 text-right text-nowrap">
						<p class="font-semibold text-xs text-red-500" id="base_dev_iva_0">0</p>
						<p class="font-semibold text-xs text-red-500" id="base_dev_iva_5">0</p>
						<p class="font-semibold text-xs text-red-500" id="base_dev_iva_19">0</p>
						<p class="font-semibold text-xs text-red-500" id="tot_inc_dev">0</p>
					</div>
				</div>
			</div>
				<div class="d-flex flex-column align-items-start mr-4">
				<div class="d-flex align-items-center">
					<span class="font-semibold">INFORMACIÓN DE FACTURAS</span>
				</div>
				
				<div class="w-full bg-white border text-blue-400 rounded-lg flex items-center p-4 mb-6 xl:mb-0" style="height: 114px;">
					<svg
						 class="w-8 h-10 fill-current mr-2 hidden lg:block"
						 viewBox="0 0 20 20"
						 >
						<path
							  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
								 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
								 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
								 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
								 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
							  ></path>
					</svg>

					<div class="text-gray-700 mr-2 text-nowrap">
						<p class="text-xs font-extrabold">NÚMERO DE FACTURAS</p>
						<p class="text-xs font-extrabold">VALOR PROMEDIO</p>
					</div>
					<div class="text-gray-700 mr-2 text-right text-nowrap">
						<p class="font-semibold text-xs text-green-500" id="num_ticket">0</p>
						<p class="font-semibold text-xs text-warning" id="ticket_promedio">0</p>
					</div>
				</div>
			</div>
			</div>
		</div>
		
		<hr class="mt-3 mb-3">

		<!-- <div class="flex flex-wrap -mx-auto mb-10">
			<div class="w-full sm:w-1/2 xl:w-1/3 px-3">
				<span class="font-semibold">TOTALES FEL</span>
				<span class="font-semibold ml-4" id="total_ind_fel">0</span>
				<div
					 class="
							w-full
							bg-white
							border
							text-blue-400
							rounded-lg
							flex
							items-center
							p-4
							mb-6
							xl:mb-0
							"
					 >
					<svg
						 class="w-8 h-10 fill-current mr-2 hidden lg:block"
						 viewBox="0 0 20 20"
						 >
						<path
							  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
								 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
								 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
								 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
								 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
							  ></path>
					</svg>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">IVA 0%</p>
						<p class="text-xs font-extrabold">IVA 5%</p>
						<p class="text-xs font-extrabold">IVA 19%</p>
						<p class="text-xs font-extrabold">INC</p>
					</div>
					<div class="text-gray-700 mr-2 text-right">
						<p class="font-semibold text-xs text-green-500" id="tot_fel_iva_0">0</p>
						<p class="font-semibold text-xs text-green-500" id="tot_fel_iva_5">0</p>
						<p class="font-semibold text-xs text-green-500" id="tot_fel_iva_19">0</p>
						<p class="font-semibold text-xs text-green-500" id="base_inc_fel">0</p> 
					</div>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BOLSA</p>
					</div>
					<div class="text-gray-700 text-right">
						<p class="font-semibold text-xs text-green-500" id="base_fel_iva_0">0</p>
						<p class="font-semibold text-xs text-green-500" id="base_fel_iva_5">0</p>
						<p class="font-semibold text-xs text-green-500" id="base_fel_iva_19">0</p>
						<p class="font-semibold text-xs text-green-500" id="tot_inc_fel">0</p>
					</div>
				</div>
			</div>
			<div class="w-full sm:w-1/2 xl:w-1/3 px-3">
				<span class="font-semibold">TOTALES OTRAS FACTURAS</span>
				<span class="font-semibold ml-4" id="total_ind_of">0</span>
				<div
					 class="
							w-full
							bg-white
							border
							text-blue-400
							rounded-lg
							flex
							items-center
							p-4
							mb-6
							xl:mb-0
							"
					 >
					<svg
						 class="w-8 h-10 fill-current mr-2 hidden lg:block"
						 viewBox="0 0 20 20"
						 >
						<path
							  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
								 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
								 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
								 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
								 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
							  ></path>
					</svg>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">IVA 0%</p>
						<p class="text-xs font-extrabold">IVA 5%</p>
						<p class="text-xs font-extrabold">IVA 19%</p>
						<p class="text-xs font-extrabold">INC</p>
					</div>
					<div class="text-gray-700 mr-2 text-right">
						<p class="font-semibold text-xs text-green-500" id="tot_of_iva_0">0</p>
						<p class="font-semibold text-xs text-green-500" id="tot_of_iva_5">0</p>
						<p class="font-semibold text-xs text-green-500" id="tot_of_iva_19">0</p>
						<p class="font-semibold text-xs text-green-500" id="base_inc">0</p>
					</div>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BOLSA</p>
					</div>
					<div class="text-gray-700 text-right">
						<p class="font-semibold text-xs text-green-500" id="base_of_iva_0">0</p>
						<p class="font-semibold text-xs text-green-500" id="base_of_iva_5">0</p>
						<p class="font-semibold text-xs text-green-500" id="base_of_iva_19">0</p>
						<p class="font-semibold text-xs text-green-500" id="tot_inc">0</p> 
					</div>
				</div>
			</div>
			<div class="w-full sm:w-1/2 xl:w-1/3 px-3">
				<span class="font-semibold">TOTALES DEVOLUCIONES</span>
				<span class="font-semibold ml-4" id="total_devoluciones">0</span>
				<div
					 class="
							w-full
							bg-white
							border
							text-blue-400
							rounded-lg
							flex
							items-center
							p-4
							mb-6
							xl:mb-0
							"
					 >
					<svg
						 class="w-8 h-10 fill-current mr-2 hidden lg:block"
						 viewBox="0 0 20 20"
						 >
						<path
							  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
								 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
								 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
								 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
								 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
							  ></path>
					</svg>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">IVA 0%</p>
						<p class="text-xs font-extrabold">IVA 5%</p>
						<p class="text-xs font-extrabold">IVA 19%</p>
						<p class="text-xs font-extrabold">INC</p>
					</div>
					<div class="text-gray-700 mr-2 text-right">
						<p class="font-semibold text-xs text-red-500" id="tot_dev_iva_0">0</p>
						<p class="font-semibold text-xs text-red-500" id="tot_dev_iva_5">0</p>
						<p class="font-semibold text-xs text-red-500" id="tot_dev_iva_19">0</p>
						<p class="font-semibold text-xs text-red-500" id="base_inc_dev">0</p>
					</div>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BASE</p>
						<p class="text-xs font-extrabold">BOLSA</p>
					</div>
					<div class="text-gray-700 text-right">
						<p class="font-semibold text-xs text-red-500" id="base_dev_iva_0">0</p>
						<p class="font-semibold text-xs text-red-500" id="base_dev_iva_5">0</p>
						<p class="font-semibold text-xs text-red-500" id="base_dev_iva_19">0</p>
						<p class="font-semibold text-xs text-red-500" id="tot_inc_dev">0</p>
					</div>
				</div>
			</div>

			<div class="w-full sm:w-1/2 xl:w-1/3 px-3">
				<span class="font-semibold">INFORMACION TICKETS</span>
				<div
					 class="
							w-full
							bg-white
							border
							text-blue-400
							rounded-lg
							flex
							items-center
							p-4
							mb-6
							xl:mb-0
							"
					 >
					<svg
						 class="w-8 h-10 fill-current mr-2 hidden lg:block"
						 viewBox="0 0 20 20"
						 >
						<path
							  d="M18.378,1.062H3.855c-0.309,0-0.559,0.25-0.559,0.559c0,0.309,0.25,0.559,0.559,0.559h13.964v13.964
								 c0,0.309,0.25,0.559,0.559,0.559c0.31,0,0.56-0.25,0.56-0.559V1.621C18.938,1.312,18.688,1.062,18.378,1.062z M16.144,3.296H1.621
								 c-0.309,0-0.559,0.25-0.559,0.559v14.523c0,0.31,0.25,0.56,0.559,0.56h14.523c0.309,0,0.559-0.25,0.559-0.56V3.855
								 C16.702,3.546,16.452,3.296,16.144,3.296z M15.586,17.262c0,0.31-0.25,0.558-0.56,0.558H2.738c-0.309,0-0.559-0.248-0.559-0.558
								 V4.972c0-0.309,0.25-0.559,0.559-0.559h12.289c0.31,0,0.56,0.25,0.56,0.559V17.262z"
							  ></path>
					</svg>

					<div class="text-gray-700 mr-2">
						<p class="text-xs font-extrabold">NUMERO DE TICKETS</p>
						<p class="text-xs font-extrabold">TICKET PROMEDIO</p>
					</div>
					<div class="text-gray-700 mr-2 text-right">
						<p class="font-semibold text-xs text-green-500" id="num_ticket">0</p>
						<p class="font-semibold text-xs text-green-500" id="ticket_promedio">0</p>
					</div>
				</div>
			</div>
		</div> -->



		<div class="tg-wrap" id="tabla1" style="margin:10px;">
			<table id="tableT" class="tg display" style="width:100%">
				<thead>
					<tr>
						<th class="tg-pj2w">FECHA FACTURA</th>
						<th class="tg-pj2w">SEDE</th>
						<th class="tg-pj2w">CAJA</th>
						<th class="tg-pj2w">FACTURA</th>
						<th class="tg-pj2w">TIPO</th>
						<th class="tg-pj2w">IDENTIFICACIÓN</th>
						<th class="tg-pj2w">CLIENTE</th>
						<th class="tg-pj2w">CLIENTE DIRECCIÓN</th>
						<th class="tg-pj2w sum">BASE</th>
						<th class="tg-pj2w sum">IVA</th>
						<th class="tg-pj2w sum">INC</th>
						<th class="tg-pj2w sum">OTROS IMP</th>
						<th class="tg-pj2w sum">PROPINA</th>
						<th class="tg-pj2w sum">OTROS DESCUENTOS</th>
						<th class="tg-pj2w sum">RETEIVA</th>
						<th class="tg-pj2w sum">RETEICA</th>
						<th class="tg-pj2w sum">RETEFUENTE</th>
						<th class="tg-pj2w sum">EFECTIVO</th>
						<th class="tg-pj2w sum">T.DEBITO</th>
						<th class="tg-pj2w sum">T.CREDITO</th>
						<th class="tg-pj2w sum">TRANSFERENCIA</th>
						<th class="tg-pj2w sum">OTROS</th>
						<th class="tg-pj2w sum">VTA. CRÉDITO</th>
						<th class="tg-pj2w sum">TOTAL</th>
						<th class="tg-pj2w sum">COSTO</th>
						<th class="tg-pj2w sum">UTILIDAD</th>
						<th class="tg-pj2w sum">RTB / VENTA</th>
						<th class="tg-pj2w sum">VENDEDOR</th>
						<th class="tg-pj2w sum">MEDIO PAGO</th>
					</tr>
				</thead>
				<tfoot>
					<tr class="total tg-pj2w">
						<td colspan="8" class="text-left" style="font-size: 14px;">TOTALES</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;"></td>
						<td class="text-right color-dark" style="font-size: 15px;"></td>
					</tr>
				</tfoot>
			</table>
		</div>

		<div class="tg-wrap" id="tabla2" style="margin:10px;">
			<table id="tableT2" class="tg display" style="width:100%">
				<thead>
					<tr>
						<th class="tg-pj2w">FECHA FACTURA</th>
						<th class="tg-pj2w sum">BASE</th>
						<th class="tg-pj2w sum">IVA 0%</th>
						<th class="tg-pj2w sum">IVA 5%</th>
						<th class="tg-pj2w sum">IVA 19%</th>
						<th class="tg-pj2w sum">RETEIVA</th>
						<th class="tg-pj2w sum">RETEICA</th>
						<th class="tg-pj2w sum">RETEFUENTE</th>
						<th class="tg-pj2w sum">EFECTIVO</th>
						<th class="tg-pj2w sum">T.DEBITO</th>
						<th class="tg-pj2w sum">T.CREDITO</th>
						<th class="tg-pj2w sum">TRANSFERENCIA</th>
						<th class="tg-pj2w sum">OTROS</th>
						<th class="tg-pj2w sum">VTA. CRÉDITO</th>
						<th class="tg-pj2w sum">INC</th>
						<th class="tg-pj2w sum">TOTAL</th>
						<th class="tg-pj2w sum">COSTO</th>
					</tr>
				</thead>
				<tfoot>
					<tr class="total tg-pj2w">
						<td class="text-left" style="font-size: 14px;">TOTALES</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
						<td class="text-right color-dark" style="font-size: 15px;">0</td>
					</tr>
				</tfoot>
			</table>
		</div>

		<script src="<?php echo sc_url_library('prj', 'spinner_loader', 'js/spinner_loader.js'); ?>"></script>
		<script>

			var totBase;
			var totIva;
			var totInc;
			var totOtrosImp;
			var totOtrosDescuentos;
			var totReteiva;
			var totReteica;
			var totRetefuente;
			var totEfectivo;
			var totDebito;
			var totCredito;
			var totOtros;
			var totVentaCredito;
			var totTotal;
			var totCosto;
			var totUtilidad;
			var totRentabilidad;
			var transferencia;
			var totPropina;
			var totSinDevo;



			$(document).ready(function() {


				$('#tabla2').hide();
				$(".toggle.btn.btn-primary.btn-sm").addClass("btn-switch");

				var table_1 = $('#tableT').DataTable( {
					"serverSide" : true,
					"processing" : true,
					"ajax": {
						"type": "POST",
						"url": "../blank_factura_venta_detalles_service/index.php",
						async: false,
						"data": {
							fecha_ini: "<?php echo $this->sc_temp_fecha_ini; ?>",
							fecha_fin: "<?php echo $this->sc_temp_fecha_fin; ?>",
							con_retefuente: "<?php echo $this->sc_temp_con_retefuente; ?>",
							centro_costo: "<?php echo $this->sc_temp_centrocosto; ?>",
							tipo_cliente: "<?php echo $this->sc_temp_tipo_cliente; ?>",
							cliente: "<?php echo $this->sc_temp_cliente; ?>",
						},
						"dataSrc": function ( data ) {
							totBase = data.tot_base;
							totIva = data.tot_iva;
							totReteiva = data.tot_reteiva;
							totReteica = data.tot_reteica;
							totRetefuente = data.tot_retefuente;
							totEfectivo = data.tot_efectivo;
							totDebito = data.tot_debito;
							totCredito = data.tot_credito;
							totOtros = data.tot_otros;
							totVentaCredito = data.tot_venta_credito;
							totInc = data.tot_inc;
							totTotal = data.tot_total;
							totCosto = data.tot_costo;
							totUtilidad = data.tot_utilidad;
							totRentabilidad = data.tot_rentabilidad;
							totOtrosImp = data.tot_otros_imp;
							totOtrosDescuentos = data.tot_otros_descuentos;
							transferencia = data.transferencia;
							totPropina = data.tot_propina;
							totSinDevo = data.total_sin_devoluciones;

							return data.data;
						}
					},
					"info": true,
					"fixedHeader": false,
					"dom": 'Bfrtip',
					"language": {
						"url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json",
						buttons: {
							pageLength: {
								_: "Ver %d filas",
								'-1': "Ver todo"
							}
						}
					},
					"lengthMenu": [[500, 1000, 2000, 3000], [500, 1000, 2000, 3000]],
					"pageLength": 500,
					"buttons": [
						{
							extend: 'pageLength',
							className: 'btnExport'
						},
						{ 
							extend: 'excelHtml5',
							title: 'FACTURA VENTA DETALLE - <?php echo $txt_title; ?>',
							footer: true, 
							className: 'btnExport',
							autoFilter: true
						},
						{ 
							extend: 'csvHtml5', 
							title: 'factura_venta_detalle',
							footer: true, 
							className: 'btnExport'
						},
						{ 
							extend: 'pdfHtml5', 
							title: 'factura_venta_detalle',
							footer: true, 
							orientation: 'landscape', 
							pageSize: 'LEGAL', 
							className: 'btnExport'
						},
						{
							text: 'Generar reporte Excel',
							className: 'btnExport buttons-email-excel',
							action: async function ( e, dt, node, config ) {
								const dtDatos = dt.data();

								if (dtDatos.length > 0) {
									const { value: email } = await Swal.fire({
										title: 'Generar reporte en excel',
										text: 'El reporte se genera en segundo plano y será enviado al correo electrónico',
										input: 'email',
										showCancelButton: true,
										cancelButtonText: 'Volver',
										confirmButtonText: 'Enviar',
										showLoaderOnConfirm: true,
										inputValue: '<?php echo $this->get_usuario_email(); ?>',
										inputLabel: 'El máximo número de registros a generar es de 300.000',
										inputPlaceholder: 'Ingrese su correo electrónico'
									})

									if (email) {
										$.ajax({
											type: 'POST',
											dataType: 'json',
											url: '../blank_factura_venta_detalles_api_service/index.php',
											data:{
												type: "GENERAR_REPORTE_EN_EXCEL",
												email,
												fecha_ini: "<?php echo $this->sc_temp_fecha_ini; ?>",
												fecha_fin: "<?php echo $this->sc_temp_fecha_fin; ?>",
												con_retefuente: "<?php echo $this->sc_temp_con_retefuente; ?>",
												centro_costo: "<?php echo $this->sc_temp_centrocosto; ?>",
												tipo_cliente: "<?php echo $this->sc_temp_tipo_cliente; ?>",
												cliente: "<?php echo $this->sc_temp_cliente; ?>",
												descripcion: "<?php echo $txt_title; ?>",
											},
											success: function(res){
												if (res?.ok) {
													Swal.fire({
													icon: 'success',
													title: "El reporte una vez esté listo, será enviado al correo: " + email,
													text: res.message,
													});
											} else {
											Swal.fire({
											icon: 'error',
											title: 'Error al generar el reporte',
											text: res?.message,
										});
									}

									dtEventos.ajax.reload();
									$(".preloader-wrapper").css("display", "none");
								},
									error: function(jqXHR) {
										let err = JSON.stringify(jqXHR);

										Swal.fire({
											icon: 'error',
											title: 'Error al programar la generación del reporte',
											text: 'Vuelva a intentarlo nuevamente',
											html: '<pre>'+ err +'</pre>',
										});
									}
							});
						}
						} else {
						Swal.fire({
						icon: 'warning',
						title: 'Error al programar la generación del reporte',
						text: 'No se encontraron datos para generar el reporte.',
						});
						}
						}
						}
					],
					"footerCallback": function ( row, data, start, end, display ) {
						var api = this.api(), data;

						$( api.column( 8 ).footer() ).html( formatNumber(totBase) );
						$( api.column( 9 ).footer() ).html( formatNumber(totIva) );
						$( api.column( 10 ).footer() ).html( formatNumber(totInc) );
						$( api.column( 11 ).footer() ).html( formatNumber(totOtrosImp) );
						$( api.column( 12 ).footer() ).html( formatNumber(totPropina) );
						$( api.column( 13 ).footer() ).html( formatNumber(totOtrosDescuentos) );
						$( api.column( 14 ).footer() ).html( formatNumber(totReteiva) );
						$( api.column( 15 ).footer() ).html( formatNumber(totReteica) );
						$( api.column( 16 ).footer() ).html( formatNumber(totRetefuente) );
						$( api.column( 17 ).footer() ).html( formatNumber(totEfectivo) );
						$( api.column( 18 ).footer() ).html( formatNumber(totDebito) );
						$( api.column( 19 ).footer() ).html( formatNumber(totCredito) );
						$( api.column( 20 ).footer() ).html( formatNumber(transferencia) );
						$( api.column( 21 ).footer() ).html( formatNumber(totOtros) );
						$( api.column( 22 ).footer() ).html( formatNumber(totVentaCredito) );
						$( api.column( 23 ).footer() ).html( formatNumber(totTotal) );
						$( api.column( 24 ).footer() ).html( formatNumber(totCosto) );
						$( api.column( 25 ).footer() ).html( formatNumber(totUtilidad) );
						$( api.column( 26 ).footer() ).html( formatNumber(totRentabilidad) );							
					},
					"columns": [
						{ data: 'fecha', "searchable" : false},			
						{ data: 'sede'},								
						{ data: 'caja'},								
						{ data: 'factura'},
						{ data: 'tipo_fact',"searchable" : true },	
						{ data: 'identificacion'},
						{ data: 'cliente'},		
						{ data: 'cliente_direccion', "searchable" : false, "visible": false },
						{ data: 'base', "searchable" : false },						
						{ data: 'iva', "searchable" : false },
						{ data: 'inc', "searchable" : false },
						{ data: 'otros_imp', "searchable" : false },
						{ data: 'propina', "searchable" : false },
						{ data: 'otros_descuentos', "searchable" : false },
						{ data: 'reteiva', "searchable" : false },		
						{ data: 'reteica', "searchable" : false },		
						{ data: 'retefuente', "searchable" : false },	
						{ data: 'efectivo', "searchable" : false },		
						{ data: 'debito', "searchable" : false },		
						{ data: 'credito', "searchable" : false },
						{ data: 'transferencia', "searchable" : false },
						{ data: 'otros', "searchable" : false },		
						{ data: 'venta_credito', "searchable" : false },	
						{ data: 'total', "searchable" : false },		
						{ data: 'costo', "searchable" : false },		
						{ data: 'utilidad', "searchable" : false },	
						{ data: 'rentabilidad', "searchable" : false },
						{ data: 'vendedor', "searchable" : false},
						{ data: 'medio_pago'}
					],
					"columnDefs": [
						{
							targets: 1,
							className: 'noVis'
						},
						{
							"render": $.fn.dataTable.render.number( ',', '.', 2 ),
							"targets": [8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26],
						},

					],
					"initComplete": function (settings, json) {
						var api = this.api();
						if (json?.recordsTotal > 3000) {
							api.buttons('.buttons-excel').nodes().addClass('hiden');
							api.buttons('.buttons-csv').nodes().addClass('hiden');
							api.buttons('.buttons-pdf').nodes().addClass('hiden');

							api.buttons('.buttons-email-excel').nodes().removeClass('hiden');
							} else {
							api.buttons('.buttons-excel').nodes().removeClass('hiden');
							api.buttons('.buttons-csv').nodes().removeClass('hiden');
							api.buttons('.buttons-pdf').nodes().removeClass('hiden');

							api.buttons('.buttons-email-excel').nodes().addClass('hiden');
							}

							if ( totBase == 0 ) {
							api.column(8).visible( false );
							}

							if ( totIva == 0 ) {
							api.column(9).visible( false );
							}

							if ( totInc == 0 ) {
							api.column(10).visible( false );
							}

							if ( totOtrosImp == 0 ) {
							api.column(11).visible( false );
							}

							if ( totPropina == 0 ) {
							api.column(12).visible( false );
							}

							if ( totOtrosDescuentos == 0 ) {
							api.column(13).visible( false );
							}

							if ( totReteiva == 0 ) {
							api.column(14).visible( false );
							}

							if ( totReteica == 0 ) {
							api.column(15).visible( false );
							}

							if ( totRetefuente == 0 ) {
							api.column(16).visible( false );
							}

							if ( totEfectivo == 0 ) {
							api.column(17).visible( false );
							}

							if ( totDebito == 0 ) {
							api.column(18).visible( false );
							}

							if ( totCredito == 0 ) {
							api.column(19).visible( false );
							}

							if ( transferencia == 0 ) {
							api.column(20).visible( false );
							}


							if ( totOtros == 0 ) {
							api.column(21).visible( false );
							}

							if ( totVentaCredito == 0 ) {
							api.column(22).visible( false );
							}

							if ( totTotal == 0 ) {
							api.column(23).visible( false );
							}

							if ( totCosto == 0 ) {
							api.column(24).visible( false );
							}

							if ( totUtilidad == 0 ) {
							api.column(25).visible( false );
							}

							if ( totRentabilidad == 0 ) {
							api.column(26).visible( false );
							}	

							}
							} );

							var table_2 = $("#tableT2").DataTable( {
							"serverSide" : true,
							"processing" : true,
							"ajax": {
							"type": "POST",
							"url": "../blank_factura_venta_detalles_agrupado_service/index.php",
							"data": {
							fecha_ini: "<?php echo $this->sc_temp_fecha_ini; ?>",
							fecha_fin: "<?php echo $this->sc_temp_fecha_fin; ?>",
							con_retefuente: "<?php echo $this->sc_temp_con_retefuente; ?>",
							centro_costo: "<?php echo $this->sc_temp_centrocosto; ?>",
							tipo_cliente: "<?php echo $this->sc_temp_tipo_cliente; ?>",
							cliente: "<?php echo $this->sc_temp_cliente; ?>",
							},
							dataSrc: function (data) {


							$("#tot_fel_iva_0").text(data.tot_fel_iva_0);
							$("#tot_fel_iva_5").text(data.tot_fel_iva_5);
							$("#tot_fel_iva_19").text(data.tot_fel_iva_19);
							$("#tot_inc_fel").text(data.tot_inc_fel);
							$("#base_fel_iva_0").text(data.base_fel_iva_0);
							$("#base_fel_iva_5").text(data.base_fel_iva_5);
							$("#base_fel_iva_19").text(data.base_fel_iva_19);
							$("#base_inc_fel").text(data.base_inc_fel);


							$("#tot_of_iva_0").text(data.tot_of_iva_0);
							$("#tot_of_iva_5").text(data.tot_of_iva_5);
							$("#tot_of_iva_19").text(data.tot_of_iva_19);
							$("#tot_inc").text(data.tot_inc);
							$("#base_of_iva_0").text(data.base_of_iva_0);
							$("#base_of_iva_5").text(data.base_of_iva_5);
							$("#base_of_iva_19").text(data.base_of_iva_19);
							$("#base_inc").text(data.base_inc);


							$("#tot_dev_iva_0").text(data.tot_dev_iva_0);
							$("#tot_dev_iva_5").text(data.tot_dev_iva_5);
							$("#tot_dev_iva_19").text(data.tot_dev_iva_19);
							$("#tot_inc_dev").text(data.tot_inc_dev);

							$("#base_dev_iva_0").text(data.base_dev_iva_0);
							$("#base_dev_iva_5").text(data.base_dev_iva_5);
							$("#base_dev_iva_19").text(data.base_dev_iva_19);
							$("#base_inc_dev").text(data.base_inc_dev);


							$("#total_ind_fel").text(data.total_ind_fel);
							$("#total_ind_of").text(data.total_ind_of);
							$("#total_devoluciones").text(data.total_devoluciones);


							let num_ticket = unformatNumber(data.total_ind_fel) + unformatNumber(data.total_ind_of);
							
							$("#num_ticket").text(formatNumber(num_ticket));
							
							let ticket_promedio = (num_ticket !== 0 ) ? unformatNumber(totSinDevo) / num_ticket : 0;
							
							$("#ticket_promedio").text("$ " + formatNumber(ticket_promedio));

							return data.data;

						}
					},
					"info": true,
					"paging": true,
					"fixedHeader": true,
					"dom": 'Bfrtip',
					"columnDefs": [
						{
							targets: 1,
							className: 'noVis'
						}
					],
					"language": {
						"url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json",
						buttons: {
							pageLength: {
								_: "Ver %d filas",
								'-1': "Ver todo"
							}
						}
					},
					"lengthMenu": [[50, 100, 200, 500, 1000, 2000, 3000], [50, 100, 200, 500, 1000, 2000, 3000]],
					"pageLength": 500,
					"buttons": [
						{
							extend: 'pageLength',
							className: 'btnExport'
						},
						{ 
							extend: 'copyHtml5',
							text: 'Copiar al portapapeles',
							footer: true, 
							className: 'btnExport' 
						},
						{ 
							extend: 'excelHtml5',
							title: 'FACTURA VENTA DETALLE RESUMEN - <?php echo $txt_title; ?>',
							footer: true, 
							className: 'btnExport',
							autoFilter: true
						},
						{ 
							extend: 'csvHtml5', 
							title: 'factura_venta_detalle',
							footer: true, 
							className: 'btnExport'
						},
						{ 
							extend: 'pdfHtml5', 
							title: 'factura_venta_detalle',
							footer: true, 
							orientation: 'landscape', 
							pageSize: 'LEGAL', 
							className: 'btnExport'
						},
						{
							extend: 'print',
							text: 'Imprimir',
							autoPrint: false,
							footer: true, 
							className: 'btnExport' 
						}
					],
					"footerCallback": function ( row, data, start, end, display ) {
						var api = this.api(), data;

						api.columns('.sum', { page: 'current'}).every( function () {
							var sum = this
							.data()
							.reduce( function (a, b) {
								return unformatNumber(a) + unformatNumber(b);
							}, 0 );

							this.footer().innerHTML = formatNumber(sum);
						});
					},
					"columns": [
						{ data: 'fecha', "searchable" : false},							
						{ data: 'base', "searchable" : false },

						{ data: 'iva_0', "searchable" : false },
						{ data: 'iva_5', "searchable" : false },
						{ data: 'iva_19', "searchable" : false },

						{ data: 'reteiva', "searchable" : false },
						{ data: 'reteica', "searchable" : false },
						{ data: 'retefuente', "searchable" : false },
						{ data: 'efectivo', "searchable" : false },
						{ data: 'debito', "searchable" : false },
						{ data: 'credito', "searchable" : false },
						{ data: 'transferencia', "searchable" : false },
						{ data: 'otros', "searchable" : false },
						{ data: 'venta_credito', "searchable" : false },
						{ data: 'inc', "searchable" : false },
						{ data: 'total', "searchable" : false },
						{ data: 'costo', "searchable" : false },
					],
					"columnDefs": [
						{
							"render": $.fn.dataTable.render.number( ',', '.', 2 ),
							"targets": [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16]
						},

					]
				} );

				$('#toggle-event').change(function() {
					if ($(this).prop('checked')) {
						table_1.fixedHeader.enable();

						$('#tabla1').css("display","block");
						$('#tabla2').css("display","none");

						$('.table_title').empty();
						$('.table_title').append("FACTURA VENTAS DETALLE | <?php echo $txt_title; ?>");
					} else {
						table_1.fixedHeader.disable();
						table_2.fixedHeader.enable();

						$('#tabla1').css("display","none");
						$('#tabla2').css("display","block");


						$('.table_title').empty();
						$('.table_title').append("FACTURA VENTAS DETALLE - RESUMEN | <?php echo $txt_title; ?>");
					}
				});
			} );

			function formatNumber(i) {
				return (i * 1).toFixed(2).replace(',', '.').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,');
			}

			function unformatNumber (i) {
				return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0;
			}

		</script>
	</body>
</html>

<?php


if (isset($this->sc_temp_fecha_ini)) {$_SESSION['fecha_ini'] = $this->sc_temp_fecha_ini;}
if (isset($this->sc_temp_fecha_fin)) {$_SESSION['fecha_fin'] = $this->sc_temp_fecha_fin;}
if (isset($this->sc_temp_tipo_cliente)) {$_SESSION['tipo_cliente'] = $this->sc_temp_tipo_cliente;}
if (isset($this->sc_temp_centrocosto)) {$_SESSION['centrocosto'] = $this->sc_temp_centrocosto;}
if (isset($this->sc_temp_con_retefuente)) {$_SESSION['con_retefuente'] = $this->sc_temp_con_retefuente;}
if (isset($this->sc_temp_cliente)) {$_SESSION['cliente'] = $this->sc_temp_cliente;}
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'off'; 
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
function get_centro_costo($id_centro_costo)
{
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT  razonsocial 
	FROM centrocostos WHERE codigoempresa = $id_centro_costo
	ORDER BY razonsocial
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_centro_c = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_centro_c[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_centro_c = false;
          $ds_centro_c_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($ds_centro_c ) ? $ds_centro_c[0][0] : "TODOS";
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'off';
}
function get_tipo_cliente($tipo_cliente_id)
{
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT nombre 
	FROM nom_lista_precios_art 
	WHERE id = '$tipo_cliente_id'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tipo_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tipo_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tipo_cliente = false;
          $ds_tipo_cliente_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($ds_tipo_cliente ) ? $ds_tipo_cliente[0][0] : "TODOS";
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'off';
}
function get_usuario_email()
{
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['blank_factura_venta_detalles']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_factura_venta_detalles($nmgp_val);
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
            nm_limpa_str_blank_factura_venta_detalles($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_factura_venta_detalles']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_factura_venta_detalles") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_factura_venta_detalles']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["fecha_ini"])) 
   {
       $_SESSION["fecha_ini"] = $_POST["fecha_ini"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["fecha_ini"]);
   }
   if (isset($_GET["fecha_ini"])) 
   {
       $_SESSION["fecha_ini"] = $_GET["fecha_ini"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["fecha_ini"]);
   }
   if (!isset($_SESSION["fecha_ini"])) 
   {
       $_SESSION["fecha_ini"] = "";
   }
   if (isset($_POST["fecha_fin"])) 
   {
       $_SESSION["fecha_fin"] = $_POST["fecha_fin"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["fecha_fin"]);
   }
   if (isset($_GET["fecha_fin"])) 
   {
       $_SESSION["fecha_fin"] = $_GET["fecha_fin"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["fecha_fin"]);
   }
   if (!isset($_SESSION["fecha_fin"])) 
   {
       $_SESSION["fecha_fin"] = "";
   }
   if (isset($_POST["tipo_cliente"])) 
   {
       $_SESSION["tipo_cliente"] = $_POST["tipo_cliente"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["tipo_cliente"]);
   }
   if (isset($_GET["tipo_cliente"])) 
   {
       $_SESSION["tipo_cliente"] = $_GET["tipo_cliente"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["tipo_cliente"]);
   }
   if (!isset($_SESSION["tipo_cliente"])) 
   {
       $_SESSION["tipo_cliente"] = "";
   }
   if (isset($_POST["centrocosto"])) 
   {
       $_SESSION["centrocosto"] = $_POST["centrocosto"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["centrocosto"]);
   }
   if (isset($_GET["centrocosto"])) 
   {
       $_SESSION["centrocosto"] = $_GET["centrocosto"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["centrocosto"]);
   }
   if (!isset($_SESSION["centrocosto"])) 
   {
       $_SESSION["centrocosto"] = "";
   }
   if (isset($_POST["con_retefuente"])) 
   {
       $_SESSION["con_retefuente"] = $_POST["con_retefuente"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["con_retefuente"]);
   }
   if (isset($_GET["con_retefuente"])) 
   {
       $_SESSION["con_retefuente"] = $_GET["con_retefuente"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["con_retefuente"]);
   }
   if (!isset($_SESSION["con_retefuente"])) 
   {
       $_SESSION["con_retefuente"] = "";
   }
   if (isset($_POST["cliente"])) 
   {
       $_SESSION["cliente"] = $_POST["cliente"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["cliente"]);
   }
   if (isset($_GET["cliente"])) 
   {
       $_SESSION["cliente"] = $_GET["cliente"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["cliente"]);
   }
   if (!isset($_SESSION["cliente"])) 
   {
       $_SESSION["cliente"] = "";
   }
   if (isset($_POST["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_POST["usr_login"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["usr_login"]);
   }
   if (isset($_GET["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_GET["usr_login"];
       nm_limpa_str_blank_factura_venta_detalles($_SESSION["usr_login"]);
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_factura_venta_detalles";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_factura_venta_detalles' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_factura_venta_detalles' == $sReferer || 'blank_factura_venta_detalles_' == substr($sReferer, 0, 29))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_factura_venta_detalles')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_factura_venta_detalles']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_factura_venta_detalles_erro.php");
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
                nm_limpa_str_blank_factura_venta_detalles($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($fecha_ini)) 
       {
           $_SESSION['fecha_ini'] = $fecha_ini;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["fecha_ini"]);
       }
       if (isset($fecha_fin)) 
       {
           $_SESSION['fecha_fin'] = $fecha_fin;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["fecha_fin"]);
       }
       if (isset($tipo_cliente)) 
       {
           $_SESSION['tipo_cliente'] = $tipo_cliente;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["tipo_cliente"]);
       }
       if (isset($centrocosto)) 
       {
           $_SESSION['centrocosto'] = $centrocosto;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["centrocosto"]);
       }
       if (isset($con_retefuente)) 
       {
           $_SESSION['con_retefuente'] = $con_retefuente;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["con_retefuente"]);
       }
       if (isset($cliente)) 
       {
           $_SESSION['cliente'] = $cliente;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["cliente"]);
       }
       if (isset($usr_login)) 
       {
           $_SESSION['usr_login'] = $usr_login;
           nm_limpa_str_blank_factura_venta_detalles($_SESSION["usr_login"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_factura_venta_detalles = new blank_factura_venta_detalles_apl();
   $contr_blank_factura_venta_detalles->controle();
//
   function nm_limpa_str_blank_factura_venta_detalles(&$str)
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

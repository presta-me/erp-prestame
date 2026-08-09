<?php
   include_once('gs_blank_pdf_historia_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class gs_blank_pdf_historia_ini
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "gs_blank_pdf_historia"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "alejodelgado"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20160404"; 
      $this->nm_hr_criacao   = "231424"; 
      $this->nm_autor_alt    = "alejodelgado"; 
      $this->nm_dt_ult_alt   = "20250602"; 
      $this->nm_hr_ult_alt   = "193414"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['gs_blank_pdf_historia']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['gs_blank_pdf_historia']['save_session']['data'] = '';
      } 
      $this->str_schema_all    = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "Sc8_BlueWood/Sc8_BlueWood";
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/gs_blank_pdf_historia';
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['actual_lang']) || $_SESSION['scriptcase']['gs_blank_pdf_historia']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['gs_blank_pdf_historia']['actual_lang'] = $this->str_lang;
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
          include_once("gs_blank_pdf_historia_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_blank_pdf_historia"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_blank_pdf_historia"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['path_doc'] = $this->path_doc; 
      $_SESSION['scriptcase']['nm_path_prod'] = $this->root . $this->path_prod . "/"; 
      if (empty($this->path_imag_cab))
      {
          $this->path_imag_cab = $this->path_img_global;
      }
      if (!is_dir($this->root . $this->path_prod))
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#6a93ad; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#c0c5ed; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:Tahoma, Arial, sans-serif; color:#7d7d7d; font-size:13px; font-weight:normal; text-decoration:none; border-width:1px; border-color:#c9c9c9; border-style:solid; border-radius:3px; background-color:#e6e6e6; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list:hover { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list_disabled { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; filter: alpha(opacity=45); opacity:0.45; cursor:default;  }";
          echo ".scButton_default_list_selected { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; cursor:pointer; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_default_list:active { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_small { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:hover { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#6a93ad; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:active { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#c0c5ed; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small_disabled { font-family:Tahoma, Arial, sans-serif; color:#7d7d7d; font-size:13px; font-weight:normal; text-decoration:none; border-width:1px; border-color:#c9c9c9; border-style:solid; border-radius:3px; background-color:#e6e6e6; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:default;  }";
          echo ".scButton_small_selected { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small_list { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_small_list:hover { filter: alpha(opacity=100); opacity:1;  }";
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
          echo ".scLink_default:visited { text-decoration: underline; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:active { text-decoration: underline; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:hover { text-decoration: none; font-size: 12px; color: #0000AA;  }";
          echo "</style>";
          echo "<table width=\"80%\" border=\"1\" height=\"117\">";
          echo "<tr>";
          echo "   <td bgcolor=\"\">";
          echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_cmlb_nfnd'] . "</font>";
          echo "  " . $this->root . $this->path_prod;
          echo "   </b></td>";
          echo " </tr>";
          echo "</table>";
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "gs_blank_pdf_historia_erro.class.php"); 
      $this->Erro = new gs_blank_pdf_historia_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('gs_blank_pdf_historia'); 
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
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQJKDuBqHAN7V5FUDMrYVIBsDur/HMFGHQNmH9BOHArYD5rqDEvsHErCDWFqHMBOHQXsDQBqD1BeHuFaHuNOZSrCH5FqDoXGHQJmZ1BiHAN7HQJwDEBODkFeH5FYVoFGHQJKDQFaHAvCVWBOHuvmV9BUDWJeDorqHQNwZ1FaD1rwHuBODEvsHArCDWr/DoBqD9NmDQFGDSBYHuFaHuNOZSrCH5FqDoXGHQJmZ1F7HArYD5BqDMNKZSXeDWr/DoJeD9XsZSX7Z1N7VWFaHgrKV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgvCZSXeDuFaDoXGDcXOZSX7HANOD5rqHgvsVcBOV5F/DoFUDcNwH9FaHArKV5B/DMzGVkJqV5FaVoJeD9JKDQFGD1BeVWJsHuNODkFCDWJeDoFGDcBqZkFUZ1NOD5BqDEBeHEBUDWF/HIJsD9XsZ9JeD1BeD5F7DMvmVcrsDWF/HIrqHQBiZ1BOHIBeHQBqHgveHErCH5FYHMJeHQXsDQFaHAN7HuJwDMvmVcFKV5BmVoBqD9BsZkFGHArKHuBOHgBYVkJ3DWXCHIBiDcXGDuBqHANOHQB/DMrwV9FeH5XKVErqHQNwZ1X7DSNOD5JwHgvCHArCDWXCHIBODcXGDQFaDSN7HQFaDMrwVcB/DuX7HMX7HQBsH9BOD1rKHQBODMrYZSXeDuFYVoXGDcJeZ9rqD1BeHQXGDMvsVIB/HEFYHIrqDcFYZ1BiHIveHuFUHgvCHArsDuFaHIFGHQJKDQFUHIrKHQJsDMrwV9BUHEX/VErqDcFYZ1BOHAvsZMXGHgvCHArCDWFqHMBiHQFYDQB/HAveV5FaHgNKDkBODuFqDoFGDcBqVIJwD1rwHQF7HgBYVkJ3V5FqHIB/HQXODQFUHIrKHuJeDMrwV9FeV5F/HMFUHQBsH9BqHABYHuJsHgvCHEJqDWXCHMFaDcXGDQFaD1BeHQBODMrwVcB/DWJeHIBiDcFYZ1BOHAvsD5JeDMrYZSXeDuFYVoXGDcJeZ9rqD1BeHuFGDMvsVIBsHEX7HMJwDcNmZ1BODSNOHuJwHgvCHEJqDWr/HIraHQBiZSFUDSN7HuFUDMrwVcB/HEX/VErqHQNwH9BqD1rwHQBOHgvCHEJqHEXCHIJwHQXODQFaHANOHQFaHgNKDkBODuFqDoFGDcBqVIJwD1rwHQrqHgBYDkXKDuFaHMX7DcBiZ9XGHAvCV5BODMrwVcB/DWJeHINUHQXOH9BqHIveHuB/HgvCHArsDWrGZuBqHQXOZSBiD1BOVWJwDMrwV9FeV5F/HMX7HQNmVIJsD1vsZMFaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7VorqDcBqZ1FaD1rKV5XGDMNKZSJ3H5X/ZuJsHQXGZSFUHAveV5BOHuNODkBODuX7VoX7DcBqZ1B/Z1vOD5raHgBOVkXeHEFqVoX7DcBwDQFGD1BOV5JwDMBYVIBODWFYVENUHQBiZ1B/HABYV5JsDMzGHAFKV5FaZuBOHQJeDuBOZ1rwVWXGHuBYDkFCDuX7VoX7D9BsH9B/Z1BeZMB/HgvCZSJGH5FYDoF7D9NwH9X7DSBYV5JeHuBYVcFKH5FqVoB/D9XOH9B/D1zGD5FaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7DoX7D9BsH9FaD1rwZMB/DMNKZSJGH5F/VoB/D9NwH9X7HArYV5JeHuzGVcrsH5FqVoFGDcJUZ1FaHAN7ZMBqDMzGHEJGDWr/HIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWrmVorqHQNmVINUD1zGD5BqHgNKDkXKDWBmDoJeHQJKDQJsZ1vCV5FGHuNOV9FeDWXCVoF7HQXGZSFaHArKHuJsHgNOHEFiV5FqZuFaHQXsDQX7HIBOVWJeDMvmVcFKV5BmVoBqD9BsZkFGHArKHQJsDEBOHEFiDWFqVoJsDcJeDQX7Z1N7D5JsHuzGVIBOV5FGVoFaHQBsZ1F7HArYV5FGDMzGZSXeDWX7VoFaD9XsZSBiHAveD5NUHgNKDkBOV5FYHMBiHQBqZkFUZ1vmD5Bq";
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan'])) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
                  echo "<a href='" . $_SESSION['scriptcase']['nm_sc_retorno'] . "' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_scriptcase8_BlueWood_bvoltar.gif' title='" . $this->Nm_lang['lang_btns_rtrn_scrp_hint'] . "' align=absmiddle></a> \n" ; 
              } 
              else 
              { 
                  echo "<a href='$nm_url_saida' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_scriptcase8_BlueWood_bsair.gif' title='" . $this->Nm_lang['lang_btns_exit_appl_hint'] . "' align=absmiddle></a> \n" ; 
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
              if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao']) && $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil']) && $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['embutida_init']) 
      {
          if (!isset($_SESSION['var_paciente'])) 
          {
              $this->nm_falta_var .= "var_paciente; ";
          }
          if (!isset($_SESSION['medicos'])) 
          {
              $this->nm_falta_var .= "medicos; ";
          }
          if (!isset($_SESSION['tipo'])) 
          {
              $this->nm_falta_var .= "tipo; ";
          }
          if (!isset($_SESSION['fecha_i'])) 
          {
              $this->nm_falta_var .= "fecha_i; ";
          }
          if (!isset($_SESSION['fecha_f'])) 
          {
              $this->nm_falta_var .= "fecha_f; ";
          }
          if (!isset($_SESSION['var_destino'])) 
          {
              $this->nm_falta_var .= "var_destino; ";
          }
          if (!isset($_SESSION['mail_paciente'])) 
          {
              $this->nm_falta_var .= "mail_paciente; ";
          }
          if (!isset($_SESSION['var_consulta'])) 
          {
              $this->nm_falta_var .= "var_consulta; ";
          }
          if (!isset($_SESSION['var_control'])) 
          {
              $this->nm_falta_var .= "var_control; ";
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
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date1'];
      }
// 
      if (!empty($this->nm_falta_var) || !empty($this->nm_falta_var_db) || $nm_crit_perfil)
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#6a93ad; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#c0c5ed; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:Tahoma, Arial, sans-serif; color:#7d7d7d; font-size:13px; font-weight:normal; text-decoration:none; border-width:1px; border-color:#c9c9c9; border-style:solid; border-radius:3px; background-color:#e6e6e6; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:8px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list:hover { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list_disabled { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; filter: alpha(opacity=45); opacity:0.45; cursor:default;  }";
          echo ".scButton_default_list_selected { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; cursor:pointer; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_default_list:active { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_small { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:hover { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#6a93ad; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:active { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#c0c5ed; border-style:solid; border-radius:3px; background-color:#5D6D7E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small_disabled { font-family:Tahoma, Arial, sans-serif; color:#7d7d7d; font-size:13px; font-weight:normal; text-decoration:none; border-width:1px; border-color:#c9c9c9; border-style:solid; border-radius:3px; background-color:#e6e6e6; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:default;  }";
          echo ".scButton_small_selected { font-family:Tahoma, Arial, sans-serif; color:#FFFFFF; font-size:13px; font-weight:normal; text-shadow:;transition: all 0.5s;-o-transition: all 0.5s;-ms-transition: all 0.5s;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-webkit-backface-visibility: hidden;-webkit-transition: background-color linear 0.2s; text-decoration:none; border-width:1px; border-color:#253E4D; border-style:solid; border-radius:3px; background-color:#34495E; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small_list { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_small_list:hover { filter: alpha(opacity=100); opacity:1;  }";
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
          echo ".scLink_default:visited { text-decoration: underline; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:active { text-decoration: underline; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:hover { text-decoration: none; font-size: 12px; color: #0000AA;  }";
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_historia']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class gs_blank_pdf_historia_apl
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

      $this->Ini = new gs_blank_pdf_historia_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_pdf_historia']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_pdf_historia']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_blank_pdf_historia']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_blank_pdf_historia'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_pdf_historia']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_pdf_historia']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_pdf_historia']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_blank_pdf_historia")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_blank_pdf_historia']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_blank_pdf_historia']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_blank_pdf_historia']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      if (!function_exists("SC_Mail_Image"))
      {
          include_once("gs_blank_pdf_historia_sc_mail_image.php");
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
      include_once($this->Ini->path_aplicacao . "gs_blank_pdf_historia_erro.class.php"); 
      $this->Erro      = new gs_blank_pdf_historia_erro();
      $this->Erro->Ini = $this->Ini;
      $old_dir = getcwd();
      chdir($this->Ini->path_third . "/tcpdf/");
      include_once("tcpdf.php");
      chdir($old_dir);
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
if (!isset($_SESSION['var_control'])) {$_SESSION['var_control'] = "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($_SESSION['var_consulta'])) {$_SESSION['var_consulta'] = "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
if (!isset($_SESSION['entorno'])) {$_SESSION['entorno'] = "";}
if (!isset($this->sc_temp_entorno)) {$this->sc_temp_entorno = (isset($_SESSION['entorno'])) ? $_SESSION['entorno'] : "";}
if (!isset($_SESSION['mail_paciente'])) {$_SESSION['mail_paciente'] = "";}
if (!isset($this->sc_temp_mail_paciente)) {$this->sc_temp_mail_paciente = (isset($_SESSION['mail_paciente'])) ? $_SESSION['mail_paciente'] : "";}
if (!isset($_SESSION['var_destino'])) {$_SESSION['var_destino'] = "";}
if (!isset($this->sc_temp_var_destino)) {$this->sc_temp_var_destino = (isset($_SESSION['var_destino'])) ? $_SESSION['var_destino'] : "";}
if (!isset($_SESSION['fecha_f'])) {$_SESSION['fecha_f'] = "";}
if (!isset($this->sc_temp_fecha_f)) {$this->sc_temp_fecha_f = (isset($_SESSION['fecha_f'])) ? $_SESSION['fecha_f'] : "";}
if (!isset($_SESSION['fecha_i'])) {$_SESSION['fecha_i'] = "";}
if (!isset($this->sc_temp_fecha_i)) {$this->sc_temp_fecha_i = (isset($_SESSION['fecha_i'])) ? $_SESSION['fecha_i'] : "";}
if (!isset($_SESSION['tipo'])) {$_SESSION['tipo'] = "";}
if (!isset($this->sc_temp_tipo)) {$this->sc_temp_tipo = (isset($_SESSION['tipo'])) ? $_SESSION['tipo'] : "";}
if (!isset($_SESSION['medicos'])) {$_SESSION['medicos'] = "";}
if (!isset($this->sc_temp_medicos)) {$this->sc_temp_medicos = (isset($_SESSION['medicos'])) ? $_SESSION['medicos'] : "";}
if (!isset($_SESSION['var_paciente'])) {$_SESSION['var_paciente'] = "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
  $_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
$paciente = $this->sc_temp_var_paciente;
$login_med = $this->sc_temp_medicos;
$tipo_historia = $this->sc_temp_tipo;
$fecha_ini = $this->sc_temp_fecha_i;
$fecha_fin = $this->sc_temp_fecha_f;
$modo_salida = $this->sc_temp_var_destino;
$mail_to = $this->sc_temp_mail_paciente;


$this->sc_temp_entorno = 2; 



sc_include_library("sys", "header_historia", "header_hc.php", "false", "true");

$index_imagen = 2;
 
      $nm_select = "SELECT convenio FROM gs_consulta WHERE cita in (SELECT id from gs_agenda WHERE id_paciente = $paciente) "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_conv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conv = false;
          $this->ds_conv_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_conv[0][0]))
{
	$buenaventura = $this->ds_conv[0][0];
	if($buenaventura == 6156 )
		$index_imagen = 6;
	else
		$index_imagen = 2;
}


 
      $nm_select = "SELECT archivo FROM gs_configuracion_imagenes WHERE id_imagen = $index_imagen"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomarchivo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nomarchivo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomarchivo = false;
          $this->ds_nomarchivo_erro = $this->Db->ErrorMsg();
      } 
;
$nom_archivo = $this->ds_nomarchivo[0][0];
$ruta_entorno = $this->RUTA_IMAGENES($this->sc_temp_entorno);
$directorio = $ruta_entorno."img"."Imagen_Corporativa";
$ruta_archivo = $directorio."/".$nom_archivo; 


$file= $ruta_archivo;

 
      $nm_select = "SELECT nit, razonsocial, direccion, departamento, municipio, telempresa FROM empresa_matriz WHERE codigoempresa = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_infoempresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_infoempresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_infoempresa = false;
          $this->ds_infoempresa_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT CONCAT((SELECT cod2 FROM tipo_identifica  WHERE idtipo_identifica = tipo_identi), identificacion), identificacion FROM clientes WHERE  id_cliente = $paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_infopaci = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_infopaci[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_infopaci = false;
          $this->ds_infopaci_erro = $this->Db->ErrorMsg();
      } 
;
$nombre_pac = $this->nombre_paciente($paciente);
$hc_num = $this->ds_infopaci[0][0];
$id_paci = $this->ds_infopaci[0][1];
$tipo_id = "NIT";
$num_id = $this->ds_infoempresa[0][0];
$razon_social = $this->ds_infoempresa[0][1];
$direccion = $this->ds_infoempresa[0][2];
$id_depto = $this->ds_infoempresa[0][3];
 
      $nm_select = "SELECT nombre FROM departamento WHERE iddepartamento = $id_depto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_depto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_depto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_depto = false;
          $this->ds_depto_erro = $this->Db->ErrorMsg();
      } 
;
$departamento = $this->ds_depto[0][0];
$id_muni = $this->ds_infoempresa[0][4];
 
      $nm_select = "SELECT nombremunicipio FROM municipio WHERE idmunicipios = $id_muni"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_muni = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_muni[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_muni = false;
          $this->ds_muni_erro = $this->Db->ErrorMsg();
      } 
;
$municipio = $this->ds_muni[0][0];
$telefono = $this->ds_infoempresa[0][5];

$o_razon = "$razon_social $tipo_id $num_id";
$inf_empresa = "$direccion, $municipio - Tel: $telefono";


if($index_imagen == 6)
{
	$o_razon = "CENTRO DE FISIOTERAPIA Y REHABILITACION PACIFICO SAS NIT 900256351-4";
	$inf_empresa = "CL 45 A 45 SEC NARANJITO - Buenaventura Tel: 2401123";
}

$this->sc_temp_pdf = new TCPDF1(PDF_PAGE_ORIENTATION, PDF_UNIT, 'letter', true, 'UTF-8', false);
$this->sc_temp_pdf->SetCreator('Alejandro Delgado H.');
$this->sc_temp_pdf->SetAuthor('TerApps Tecnología Informática');
$this->sc_temp_pdf->SetTitle('Historia Clínica');
$this->sc_temp_pdf->SetSubject('Software Development');

switch($modo_salida)
{
	case 1:	
		$destino = 'FI';
		$ruta = $this->RUTA_IMAGENES($this->sc_temp_entorno);
		$ruta_doc = $ruta."doc/"; 
		$this->sc_temp_pdf->SetProtection(array('modify','copy','print'), $id_paci, "T3r4pps_*", 0, null);
		break;

	case 2:	
		$destino = 'D';
		$this->sc_temp_pdf->SetProtection(array('modify','copy','print'), $id_paci, "T3r4pps_*", 0, null);
		$ruta_doc = "";
		break;

	case 3: 
		$destino = 'I';
		$ruta_doc = "";
		break;

	default:
		$destino = 'I';
		$ruta_doc = "";
}


if (file_exists($file)) 
{
	$this->sc_temp_pdf->ruta_historia=$this->CONVERTIR_IMAGEN($file);
}

$this->sc_temp_pdf->historia_pac = $nombre_pac;
$this->sc_temp_pdf->historia_idpac = $hc_num;
$this->sc_temp_pdf->historia_rz = $o_razon;
$this->sc_temp_pdf->historia_info = $inf_empresa;

$this->sc_temp_pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

$this->sc_temp_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$this->sc_temp_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

$this->sc_temp_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$this->sc_temp_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$this->sc_temp_pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$this->sc_temp_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$this->sc_temp_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$this->sc_temp_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$preferences = array(
	'HideToolbar' => true,
	'HideMenubar' => true,
	'HideWindowUI' => true,
);


$this->sc_temp_pdf->setViewerPreferences($preferences);

if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$this->sc_temp_pdf->setLanguageArray($l);
}
$this->sc_temp_pdf->SetFont('helvetica', '', 8);
$this->sc_temp_pdf->AddPage();

if(!empty($login_med))	
{
	$arr_medicos = explode(",",$login_med);
	$str_medicos = implode("','",$arr_medicos);
	$s_medico = "id_medico IN('".$str_medicos."')";
}
else	
{
	$s_medico = 1; 
}

switch($tipo_historia)
{
	case 1://COMPLETA
		$s_consulta = 1;
		$s_control = 1;
		$s_fecha = 1;
		break;
	case 2://POR INGRESO
		
		break;
	case 3://POR FECHA
		$s_consulta = 1;
		$s_control = 1;
		if(!empty($fecha_ini) and !empty($fecha_fin))
		{$s_fecha = "fecha BETWEEN CAST('".$fecha_ini."' AS DATE) AND CAST('".$fecha_fin."' AS DATE)";}
		else
		{$s_fecha = 1;}
		break;
	case 4://ESTA CONSULTA
		$s_consulta = "consulta = ".$this->sc_temp_var_consulta;
		$s_control = "control = ".$this->sc_temp_var_control;
		$s_fecha = 1;
		break;
}

 
      $nm_select = "SELECT fecha, cita, consulta, control, estado FROM gs_consulta WHERE cita in (SELECT id from gs_agenda WHERE ((id_paciente = $paciente) AND ($s_medico)) AND (($s_consulta) AND ($s_control) AND ($s_fecha))) ORDER BY fecha"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconsultas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsconsultas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconsultas = false;
          $this->dsconsultas_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->dsconsultas ))
{
	$estilo = $this->ESTILO_CSS();
	$informacion_pac = $this->INFORMACION_PACIENTE($paciente);
	$antecedentes_pac = $this->ANTECEDENTES($paciente);
	$titulo_historia = '<h1 class = "titulo1">HISTORIA CLINICA</h1>';
	$inicio = $estilo.$informacion_pac.$antecedentes_pac.$titulo_historia;

	$this->sc_temp_pdf->writeHTML($inicio, true, false, false, false, '');
	foreach($this->dsconsultas  as $fila => $registro) 
	{
		$in_cita =  $registro[1];
		$in_consulta = $registro[2];
		$in_control = $registro[3];

		 
      $nm_select = "SELECT id_medico, tipo_cita FROM gs_agenda WHERE id = $in_cita "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_infomedico = array();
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
                        $this->ds_infomedico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_infomedico = false;
          $this->ds_infomedico_erro = $this->Db->ErrorMsg();
      } 
;
		$medico = $this->ds_infomedico[0][0];
		 
      $nm_select = "SELECT especialidad_medica FROM sec_users WHERE login = '$medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_especialidad = array();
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
                        $this->ds_especialidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_especialidad = false;
          $this->ds_especialidad_erro = $this->Db->ErrorMsg();
      } 
;
		$especialidad = $this->ds_especialidad[0][0];
		$datos_generales = $this->DATOS_GENERALES($in_consulta, $in_control, $medico);
		if($registro[4] == 0)
		{
			$info_consulta = "";
			$data_consulta = "";
		}
		else
		{		
			$data_consulta = $this->CONSULTA($in_consulta, $in_control);
			if($especialidad == 5)
			{
				$examen_fisico = $this->LAB_EXAMEN_FISICO($in_consulta, $in_control);
				$riesgos_laboral = $this->LAB_RIESGOS_LABORAL($in_consulta, $in_control);
				$result_monitoreo = $this->MONITOREO($in_consulta, $in_control);
				$accidentes_labo = $this->LAB_ACCIDENTES_LABO($in_consulta, $in_control);
				$enfermedades_lab = $this->LAB_ENFERMEDADE_LAB($in_consulta, $in_control);
				$actividad_fisic = $this->LAB_ACTIVIDAD_FISIC($in_consulta, $in_control);
				$habitos_toxicos = $this->LAB_HABITOS_TOXICOS($in_consulta, $in_control);
				$concepto_medocu = $this->LAB_CONCEPTO_MEDOCU($in_consulta, $in_control,$medico);
				$recomen_ocupaci = $this->LAB_RECOMEN_OCUPACI($in_consulta, $in_control);
				$lab_paraclinico = $this->LAB_PARACLINICOS($in_consulta, $in_control);
				$laboral = $examen_fisico.$riesgos_laboral.$result_monitoreo.$accidentes_labo.$enfermedades_lab.$actividad_fisic.$habitos_toxicos.$lab_paraclinico.$concepto_medocu.$recomen_ocupaci;
			}
			else
			{
				$laboral = $this->EXAMEN_FISICO($in_consulta, $in_control);
			}

			if($especialidad == 19)
			{
				$problema_actual = $this->NP_PROBLEMA_ACTUAL($in_consulta, $in_control);
				$historia_personal = $this->NP_HISTORIA_PERSONAL($in_consulta, $in_control);
				$sumario = $this->NP_SUMARIO($in_consulta, $in_control);
			}
			else
			{
				$problema_actual = "";	
				$historia_personal = "";
				$sumario = "";
			}

			if($especialidad == 23)
			{
				$optometria = $this->OPT_CONSULTA($in_consulta, $in_control);
			}
			else
			{
				$optometria = "";
			}
			if($especialidad == 20)
			{
				$fonoaudiologia = $this->FONO_CONSULTA($in_consulta, $in_control);
			}
			else
			{
				$fonoaudiologia = "";
			}

			if($especialidad == 4)
			{
				$espirometria = $this->ESPIROMETRIA($in_consulta, $in_control);
			}
			else
			{
				$espirometria = "";
			}
			$analisis = $this->ANALISIS($in_consulta, $in_control);
			$diagnostico = $this->DIAGNOSTICO($in_consulta, $in_control);
			$imagenes = $this->IMAGENES($in_consulta, $in_control);
			$paraclinicos = $this->PARACLINICOS($in_consulta, $in_control);
			$prescripcion = $this->PRESCRIPCION($in_consulta, $in_control);
			$interconsulta = $this->INTERCONSULTA($in_consulta, $in_control);
			$incapacidad = $this->INCAPACIDAD($in_consulta, $in_control);
			$procedimientos =$this->PROCEDIMIENTOS($in_consulta, $in_control);
			$recomendaciones = $this->RECOMENDACIONES($in_consulta, $in_control);
			$nota_operatoria = $this->NOTA_OPERATORIA($in_consulta, $in_control);
			$evolucion = $this->EVOLUCION($in_consulta, $in_control);
			$anotaciones = $this->NOTA_ACLARATORIA($in_consulta, $in_control);
			$firma = $this->FIRMA($in_consulta, $in_control,$medico,$paciente);
			$info_consulta = $optometria.$fonoaudiologia.$espirometria.$laboral.$analisis.$diagnostico.$imagenes.$paraclinicos.$prescripcion.$interconsulta.$incapacidad.$procedimientos.$recomendaciones.$problema_actual.$historia_personal.$sumario.$evolucion.$nota_operatoria.$anotaciones.$firma;
		}

		$info_completa = $estilo.$datos_generales.$data_consulta.$info_consulta;
		$this->sc_temp_pdf->writeHTML($info_completa, true, false, false, false, '');
	}
	$nombre_archivo = $ruta_doc."HC".$id_paci.".pdf";
	$this->sc_temp_pdf->Output($nombre_archivo, $destino);
	
	if($modo_salida == 2)
		{
		$this->ENVIA_MAIL($nombre_archivo,$mail_to);
		}
}
else
{
	$params = array(
		'title' => 'No se encontraron consultas!',
		'type' => 'error',
		'timer' => '',
		'showConfirmButton' => true,
		'toast' => true
	);
	$this->nm_mens_alert[] = "Revise los filtros";$this->nm_params_alert[] = $params;}
if (isset($this->sc_temp_var_paciente)) {$_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_medicos)) {$_SESSION['medicos'] = $this->sc_temp_medicos;}
if (isset($this->sc_temp_tipo)) {$_SESSION['tipo'] = $this->sc_temp_tipo;}
if (isset($this->sc_temp_fecha_i)) {$_SESSION['fecha_i'] = $this->sc_temp_fecha_i;}
if (isset($this->sc_temp_fecha_f)) {$_SESSION['fecha_f'] = $this->sc_temp_fecha_f;}
if (isset($this->sc_temp_var_destino)) {$_SESSION['var_destino'] = $this->sc_temp_var_destino;}
if (isset($this->sc_temp_mail_paciente)) {$_SESSION['mail_paciente'] = $this->sc_temp_mail_paciente;}
if (isset($this->sc_temp_entorno)) {$_SESSION['entorno'] = $this->sc_temp_entorno;}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
if (isset($this->sc_temp_var_consulta)) {$_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) {$_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off'; 
$confirmButtonClass = '';
$cancelButtonClass  = '';
$confirmButtonText  = $this->Ini->Nm_lang['lang_btns_cfrm'];
$cancelButtonText   = $this->Ini->Nm_lang['lang_btns_cncl'];
$confirmButtonFA    = '';
$cancelButtonFA     = '';
$confirmButtonFAPos = '';
$cancelButtonFAPos  = '';
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['style']) && '' != $this->arr_buttons['bsweetalert_ok']['style']) {
	$confirmButtonClass = 'scButton_' . $this->arr_buttons['bsweetalert_ok']['style'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['style']) && '' != $this->arr_buttons['bsweetalert_cancel']['style']) {
	$cancelButtonClass = 'scButton_' . $this->arr_buttons['bsweetalert_cancel']['style'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['value']) && '' != $this->arr_buttons['bsweetalert_ok']['value']) {
	$confirmButtonText = $this->arr_buttons['bsweetalert_ok']['value'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['value']) && '' != $this->arr_buttons['bsweetalert_cancel']['value']) {
	$cancelButtonText = $this->arr_buttons['bsweetalert_cancel']['value'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['fontawesomeicon']) && '' != $this->arr_buttons['bsweetalert_ok']['fontawesomeicon']) {
	$confirmButtonFA = $this->arr_buttons['bsweetalert_ok']['fontawesomeicon'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['fontawesomeicon']) && '' != $this->arr_buttons['bsweetalert_cancel']['fontawesomeicon']) {
	$cancelButtonFA = $this->arr_buttons['bsweetalert_cancel']['fontawesomeicon'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['display_position']) && 'img_right' != $this->arr_buttons['bsweetalert_ok']['display_position']) {
	$confirmButtonFAPos = 'text_right';
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['display_position']) && 'img_right' != $this->arr_buttons['bsweetalert_cancel']['display_position']) {
	$cancelButtonFAPos = 'text_right';
}
?>
<script type="text/javascript">
	var scSweetAlertConfirmButton = "<?php echo $confirmButtonClass ?>";
	var scSweetAlertCancelButton = "<?php echo $cancelButtonClass ?>";
	var scSweetAlertConfirmButtonText = "<?php echo $confirmButtonText ?>";
	var scSweetAlertCancelButtonText = "<?php echo $cancelButtonText ?>";
	var scSweetAlertConfirmButtonFA = "<?php echo $confirmButtonFA ?>";
	var scSweetAlertCancelButtonFA = "<?php echo $cancelButtonFA ?>";
	var scSweetAlertConfirmButtonFAPos = "<?php echo $confirmButtonFAPos ?>";
	var scSweetAlertCancelButtonFAPos = "<?php echo $cancelButtonFAPos ?>";
</script>
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery/js/jquery.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />

<script type="text/javascript" src="<?php echo $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_prod']; ?>/third/sweetalert/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="<?php echo $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_prod']; ?>/third/sweetalert/polyfill.min.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>

<script type="text/javascript" src="gs_blank_pdf_historia_message.js"></script>
<script type="text/javascript">
$(function() {
<?php
if (count($this->nm_mens_alert)) {
   if (isset($this->Ini->nm_mens_alert) && !empty($this->Ini->nm_mens_alert))
   {
       if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
       {
           $this->nm_mens_alert   = array_merge($this->Ini->nm_mens_alert, $this->nm_mens_alert);
           $this->nm_params_alert = array_merge($this->Ini->nm_params_alert, $this->nm_params_alert);
       }
       else
       {
           $this->nm_mens_alert   = $this->Ini->nm_mens_alert;
           $this->nm_params_alert = $this->Ini->nm_params_alert;
       }
   }
   if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
   {
       foreach ($this->nm_mens_alert as $i_alert => $mensagem)
       {
           $alertParams = array();
           if (isset($this->nm_params_alert[$i_alert]))
           {
               foreach ($this->nm_params_alert[$i_alert] as $paramName => $paramValue)
               {
                   if (in_array($paramName, array('title', 'timer', 'confirmButtonText', 'confirmButtonFA', 'confirmButtonFAPos', 'cancelButtonText', 'cancelButtonFA', 'cancelButtonFAPos', 'footer', 'width', 'padding')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif (in_array($paramName, array('showConfirmButton', 'showCancelButton', 'toast')) && in_array($paramValue, array(true, false)))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('position' == $paramName && in_array($paramValue, array('top', 'top-start', 'top-end', 'center', 'center-start', 'center-end', 'bottom', 'bottom-start', 'bottom-end')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('type' == $paramName && in_array($paramValue, array('warning', 'error', 'success', 'info', 'question')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('background' == $paramName)
                   {
                       $image_param = $paramValue;
                       preg_match_all('/url\(([\s])?(["|\'])?(.*?)(["|\'])?([\s])?\)/i', $paramValue, $matches, PREG_PATTERN_ORDER);
                       if (isset($matches[3])) {
                           foreach ($matches[3] as $match) {
                               if ('http:' != substr($match, 0, 5) && 'https:' != substr($match, 0, 6) && '/' != substr($match, 0, 1)) {
                                   $image_param = str_replace($match, "{$this->Ini->path_img_global}/{$match}", $image_param);
                               }
                           }
                       }
                       $paramValue = $image_param;
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
               }
           }
           $jsonParams = json_encode($alertParams);
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_pdf_historia']['ajax_nav'])
           { 
               $this->Ini->Arr_result['AlertJS'][] = NM_charset_to_utf8($mensagem);
               $this->Ini->Arr_result['AlertJSParam'][] = $alertParams;
           } 
           else 
           { 
?>
       scJs_alert('<?php echo $mensagem ?>', <?php echo $jsonParams ?>);
<?php
           } 
       }
   }
}
?>
})
</script>
<?php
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
function ANALISIS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT `analisis` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $analisis = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $analisis[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $analisis = false;
          $analisis_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($analisis[0][0]))
{
	$info_basica = $analisis ;
	$headers_info = array("ANÁLISIS Y CONCEPTO");
	$ancho[0] = 100;
	$titulo = "";
	$analisis_valora = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$analisis_valoracion = $analisis_valora;
}
else
{
	$analisis_valoracion = "";
}

return $analisis_valoracion;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function ANTECEDENTES($in_paciente)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT medicos_enfpropias, medicos_enffamiliares, medicos_psiquiatricos, medicos_ocupacionales, medicamentos, alergias, quirurgicos, traumaticos FROM gs_antecedentes WHERE paciente = $in_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $antecedentes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $antecedentes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $antecedentes = false;
          $antecedentes_erro = $this->Db->ErrorMsg();
      } 
;

$headers = array("Enfermedades Propias", "Enfermedades Familiares", "Enfermedades Psiquiátricas", "Antecedentes Ocupacionales/Laborales", "Medicamentos", "Alergias", "Quirúrgicos", "Traumáticos");

$antecedentes = isset($antecedentes ) ? $antecedentes  : []; 


$u = 0;
$antecedente = [];
$headers_info = [];

if (is_array($antecedentes) && !empty($antecedentes)) {
    foreach ($antecedentes as $fila => $registro) {
        $num = count($registro);

        
        for ($t = 0; $t < $num; $t++) {
         
            
            if (!empty($registro[$t])) {
            
                $antecedente[0][$u] = $registro[$t];
                $headers_info[$u] = $headers[$t];
                $u++;
            }
        }
    }
} 


if(!empty($antecedente))
{
	$ancho[0] = 34;
	$ancho[1] = 33; 
	$ancho[2] = 33;
	$titulo = "ANTECEDENTES";
	$tab_antecedentes = $this->ORGANIZA_DATOS($titulo,$headers_info,$antecedente,3,$ancho);
}
else
{
	$tab_antecedentes = "";
}
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';

$titulo3 = '<table><tr><td class = "titulo2">ANTECEDENTES GINECOLÓGICOS Y OBSTÉTRICOS:</td></tr></table>';
 
      $nm_select = "SELECT (SELECT check_antecedente FROM tipo_antecedentes WHERE id_antecedentes = chk_ginob), gine_planifica, gine_menarca, gine_ciclos, gine_fur, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos FROM gs_antecedentes  WHERE paciente = $in_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $gineco = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $gineco[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $gineco = false;
          $gineco_erro = $this->Db->ErrorMsg();
      } 
;


$headers3 = array("Anticoncepción","Método Anticonceptivo","Edad Menarca","Ciclos", "F.U.R","Gestaciones","Partos","Cesáreas","U.P.N","Hijos Vivos");

$u = 0;
$antecedente3 = [];
$headers_info3 = [];
foreach($gineco  as $fila3 => $registro3) 
{

	for($t=0;$t<count($registro3);$t++)
	{

		if(!empty($registro3[$t]))
		{

			$antecedente3[0][$u] = $registro3[$t];
			$headers_info3[$u] = $headers3[$t];
			$u=$u+1;
		}
	}
}

if(!empty($antecedente3))
{
	$ancho[0] = 34;
	$ancho[1] = 33; 
	$ancho[2] = 33;
	$titulo = "";
	$tab_ginec = $this->ORGANIZA_DATOS($titulo,$headers_info3,$antecedente3,3,$ancho);
	$tab_gineco = $titulo3.$tab_ginec;
}
else
{
	$tab_gineco = "";
}

$titulo2 = '<table><tr><td class = "titulo2">ANTECEDENTES POR SISTEMAS:</td></tr></table>';
 
      $nm_select = "SELECT pulmonar, gastro, endocrino, hematologico, cardio, renal, neuro FROM gs_antecedentes  WHERE paciente = $in_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $sistema = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $sistema[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $sistema = false;
          $sistema_erro = $this->Db->ErrorMsg();
      } 
;


$headers1 = array("Pulmonar","Gastrointestinal","Endocrino", "Hematológico","Cardiovascular","Renal","Nervioso");

$u = 0;
$antecedente1 = [];
$headers_info1 = [];
foreach($sistema  as $fila1 => $registro1) 
{

	for($t=0;$t<count($registro1);$t++)
	{

		if(!empty($registro1[$t]))
		{

			$antecedente1[0][$u] = $registro1[$t];
			$headers_info1[$u] = $headers1[$t];
			$u=$u+1;
		}
	}
}

if(!empty($antecedente1))
{
	$ancho[0] = 34;
	$ancho[1] = 33; 
	$ancho[2] = 33;
	$titulo = "";
	$tab_sistem = $this->ORGANIZA_DATOS($titulo,$headers_info1,$antecedente1,3,$ancho);
	$tab_sistema = $titulo2.$tab_sistem;
}
else
{
	$tab_sistema = "";
}
return $tab_antecedentes.$tab_gineco.$tab_sistema;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function CHECK_SELECCION($titulo, $headers, $datos, $columnas, $ancho)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$f = -1;
$c = 0;
$num_data = count($headers);
for($i=0;$i<$num_data;$i++)
	{
	$residuo = fmod($c,$columnas);
	if($residuo == 0)
		{
		$c = 0;
		$f = $f + 1;
		}
	$arr_labels[$f][$c] = $headers[$i];
	$arr_values[$f][$c] = $datos[0][$i];
	$c = $c + 1;
	}
$cols_data = "";
$cols = "";
$row = "";
foreach($arr_labels as $fila => $registro)
	{
	$num_col = count($arr_labels[$fila]);
	for($t=0;$t<$num_col;$t++)
		{	
		$cols = $cols.'<td class = "tabulado_encabezado" width = "'.$ancho[$t].'%">'.$registro[$t].'</td>';
		$cols_data =  $cols_data.'<td class = "tabulado_datos" width = "'.$ancho[$t].'%">'.$arr_values[$fila][$t].'</td>';
		}
	$row = $row.'<tr>'.$cols_data.'</tr>';
	$cols = "";
	$cols_data = "";
	}

if(!empty($titulo))
$table_title = '<h1 class = "titulo1">'.$titulo.'</h1>';
else
$table_title = "";

$tabla =  $table_title.'<table class = "tabla_tabulado">'.$row.'</table>';

return $tabla;



$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function CONSULTA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT `motivo_consulta` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_consulta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_consulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_consulta = false;
          $ds_consulta_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_consulta[0][0]))
{
	$info_basica = $ds_consulta ;
	$headers_info = array("Motivo de Consulta");
	$ancho[0] = 100;
	$titulo = "";
	$motivo = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$motivo_cons = $motivo;
}
else
{
	$motivo_cons = "";
}
 
      $nm_select = "SELECT `enf_actual` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_enfermedad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_enfermedad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_enfermedad = false;
          $ds_enfermedad_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_enfermedad[0][0]))
{
	$info_basica = $ds_enfermedad ;
	$headers_info = array("Enfermedad Actual");
	$ancho[0] = 100;
	$titulo = "";
	$enfermedad = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$enfermedad_act = $enfermedad;
}
else
{
	$enfermedad_act = "";
}
 
      $nm_select = "SELECT (SELECT origen FROM gs_list_origenenfermedad WHERE id_origen = origen_enfermedad) FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_origen = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_origen[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_origen = false;
          $ds_origen_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($ds_origen[0][0]))
{
	$info_basica = $ds_origen ;
	$headers_info = array("Origen de la Enfermedad");
	$ancho[0] = 100;
	$titulo = "";
	$origen_e = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$origen_enf = $origen_e;
}
else
{
	$origen_enf = "";
}

$data_consulta = $motivo_cons.$enfermedad_act.$origen_enf;
return $data_consulta;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function CONVERTIR_IMAGEN($archivo)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro']='off';

if ( is_file($archivo) ) 
    { 
        $imagen = imagecreatefrompng($archivo); 
		$findme=".png";
	    $pos = strpos($archivo, $findme);
		
		if ($pos === false) {
    		 $archivo=$archivo; 
		} else {
    		 $archivo=str_replace(".png", ".jpg", $archivo); 
		}
    	$bg = imagecreatetruecolor(imagesx($imagen), imagesy($imagen));
		imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
		imagealphablending($bg, TRUE);
		imagecopy($bg, $imagen, 0, 0, 0, 0, imagesx($imagen), imagesy($imagen));
		imagedestroy($imagen);
		imagejpeg($bg,$archivo,100); 
		       
    } 
   return $archivo;


$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function DATOS_GENERALES($in_consulta, $in_control, $in_medico)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$title1 = '<h1 class = "titulo3">DATOS GENERALES DE LA CONSULTA</h1>';
 
      $nm_select = "SELECT `fecha`, `edad`, (SELECT nombre FROM departamento WHERE iddepartamento = departamento), (SELECT nombremunicipio FROM municipio WHERE  idmunicipios = `ciudad`) FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infoconsulta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $infoconsulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $infoconsulta = false;
          $infoconsulta_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $infoconsulta ;
$headers_info = array("Fecha", "Edad del Paciente", "Departamento", "Ciudad");
$ancho[0] = 25;
$ancho[1] = 25;
$ancho[2] = 25;
$ancho[3] = 25;
$titulo = "";
$info_cons = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,4,$ancho);
 
      $nm_select = "SELECT `nombre_ac`, `parentesco_ac`, `responsable_ac`, `telefono_ac` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infoacompa = array();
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
                        $infoacompa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $infoacompa = false;
          $infoacompa_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($infoacompa[0][0]))
{
	$info_basica = $infoacompa ;
	$headers_info = array("Nombre del Acompañante", "Parentesco", "Responsable", "Teléfono");
	$ancho[0] = 25;
	$ancho[1] = 25;
	$ancho[2] = 25;
	$ancho[3] = 25;
	$titulo = "";
	$info_acompa = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,4,$ancho);
}
else
{
	$info_basica[0][0] = "Sin Acompañante";
	$info_basica[0][1] = "No Aplica";
	$info_basica[0][2] = "No Aplica";
	$info_basica[0][3] = "No Aplica";
	$headers_info = array("Nombre del Acompañante", "Parentesco", "Responsable", "Teléfono");
	$ancho[0] = 25;
	$ancho[1] = 25;
	$ancho[2] = 25;
	$ancho[3] = 25;
	$titulo = "";
	$info_acompa = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,4,$ancho);
}
 
      $nm_select = "SELECT `nombre_responsable`, `parentesco_resp`, `tel_responsable` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infoacompa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $infoacompa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $infoacompa = false;
          $infoacompa_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($infoacompa[0][0]))
{
	$info_basica = $infoacompa ;
	$headers_info = array("Nombre del Responsable", "Parentesco", "Teléfono");
	$ancho[0] = 40;
	$ancho[1] = 30;
	$ancho[2] = 30;
	$titulo = "";
	$info_resp = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
}
else
{
	$info_basica[0][0] = "No Aplica";
	$info_basica[0][1] = "No Aplica";
	$info_basica[0][2] = "No Aplica";
	$info_basica[0][3] = "No Aplica";
	$headers_info =  array("Nombre del Responsable", "Parentesco", "Teléfono");
	$ancho[0] = 40;
	$ancho[1] = 30;
	$ancho[2] = 30;
	$titulo = "";
	$info_resp = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
}

 
      $nm_select = "SELECT (SELECT nombre FROM articulo WHERE idarticulo = id_portafolio), (SELECT razon_social 
FROM clientes WHERE id_cliente = convenio), consulta FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infoservicio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $infoservicio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $infoservicio = false;
          $infoservicio_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $infoservicio ;
$headers_info = array("Consulta", "Aseguradora/Convenio", "Código");
$ancho[0] = 50;
$ancho[1] = 30;
$ancho[2] = 20;
$titulo = "";

$info_servicios = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
$medico_tratante = $this->nombre_medico($in_medico);

 
      $nm_select = "SELECT a.registro_gs FROM proveedores a WHERE a.identificacion = (select b.identificacion 
				from terceros b where b.id=(select nom_ext from sec_users where login='$in_medico') limit 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_registro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_registro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_registro = false;
          $ds_registro_erro = $this->Db->ErrorMsg();
      } 
;

$registro_medico = $ds_registro[0][0];
$info_med[0][0] = $medico_tratante;
$info_med[0][1] = $registro_medico;
$headers_info = array("Médico Tratante", "Registro Médico");
$ancho[0] = 25;
$ancho[1] = 75;
$titulo = "";
$info_medico = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_med,2,$ancho);
$datos_generales = $title1.$info_cons.$info_acompa.$info_resp.$info_servicios.$info_medico;
return $datos_generales;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function DIAGNOSTICO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT (SELECT cod4 FROM gs_list_cie10 WHERE id_cie10 = id_codcie10),(SELECT desc4 FROM gs_list_cie10 WHERE id_cie10 = id_codcie10), (SELECT tipo FROM gs_list_tipodiagnostico WHERE id_tipodiagnostico = tipo_diagnostico), `comentarios` FROM `gs_diagnostico` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_diagnostico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_diagnostico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_diagnostico = false;
          $ds_diagnostico_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_diagnostico ))
	$diagnosticos = "";
else
{
	$titulo = "DIAGNOSTICOS";
	$encabezado = array("CIE10","Diagnóstico","Tipo","Comentarios");
	$ancho = array(10,30,30,30);
	$diagnosticos = $this->TABLA($titulo,$encabezado,$ds_diagnostico ,$ancho);
}
return $diagnosticos;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function ENVIA_MAIL($full_ruta, $mail_destino)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  

 
      $nm_select = "SELECT smtpserver, smtpuser, smtppassword, emailaccount, smtpport, smtpsecurityflag FROM smtpcorreo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_mailparam = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_mailparam[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_mailparam = false;
          $ds_mailparam_erro = $this->Db->ErrorMsg();
      } 
;

$mail_smtp_server    = $ds_mailparam[0][0];        
$mail_smtp_user      = $ds_mailparam[0][1];        
$mail_smtp_pass      = $ds_mailparam[0][2];        
$mail_from           = $ds_mailparam[0][3];          
$mail_to             = $mail_destino;         
$mail_subject        = 'Historia Clínica - IMPACTO IPS'; 
$mail_message        = 'Reciba un cordial saludo, atendiendo su solicitud enviamos anexa a este correo su historia clínica.'; 
$mail_format         = 'H';                       
$mail_copies         = "";
$mail_tp_copies      = '';                       
$mail_port          = $ds_mailparam[0][4];                     
$mail_tp_connection = 'S';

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
    $Temp_mail = $full_ruta;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $full_ruta);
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

if($sc_mail_ok )
	{
	$this->nm_mens_alert[] = "Correo enviado exitosamente!";$this->nm_params_alert[] = array();}
else
	{
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Error enviando correo! revise su configuración";
;
	}
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function ESPIROMETRIA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$check_table = 'gs_espirometria';    
$check_where = "consulta = '$in_consulta' AND control = '$in_control'"; 

$check_sql = 'SELECT *'
	. ' FROM '  . $check_table
	. ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dataset = false;
          $dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $dataset )
{
}
elseif ($dataset->EOF)
{
	$espirometria = "";
}
else
{
	 
      $nm_select = "
	SELECT 
	fvc, 
	fev1, 
	pef, 
	fef2575, 
	fet,
	(SELECT descripcion FROM gs_list_normal WHERE id_normal = interpretacion_resultados), 
	informe_medico 
	FROM 
	gs_espirometria 
	WHERE 
	consulta = '$in_consulta' AND control = '$in_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_espiro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_espiro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_espiro = false;
          $ds_espiro_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_espiro[0][0])) $fvc_e=$ds_espiro[0][0];	else $fvc_e= 0;	
	if(!empty($ds_espiro[0][1])) $fev1_e=$ds_espiro[0][1];	else $fev1_e= 0;
	if(!empty($ds_espiro[0][2])) $pef_e=$ds_espiro[0][2];	else $pef_e= 0;
	if(!empty($ds_espiro[0][3])) $fef275_e=$ds_espiro[0][3];	else $fef275_e= 0;
	if(!empty($ds_espiro[0][4])) $fet_e=$ds_espiro[0][4];	else $fet_e= 0;
	if(!empty($ds_espiro[0][5])) $interpretacion=$ds_espiro[0][5];	else $interpretacion = "";
	if(!empty($ds_espiro[0][6])) $informe = $ds_espiro[0][6];	else $informe = "";

	if($interpretacion != '')
	{

		$tabla_espirometria = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="5" class="titulo">ESPIROMETRÍA</th>
		  </tr>

		  <!-- Fila 1 -->
		  <tr class="encabezado">
			<td>FVC</td>
			<td>FEV1</td>
			<td>PEF</td>
			<td>FEF 25–75</td>
			<td>FET</td>
		  </tr>
		  <tr>
			<td>' . $fvc_e . '</td>
			<td>' . $fev1_e . '</td>
			<td>' . $pef_e . '</td>
			<td>' . $fef275_e . '</td>
			<td>' . $fet_e . '</td>
		  </tr>

		  <!-- Fila 2 -->
		  <tr class="encabezado">
			<td colspan="2">Interpretación de Resultados</td>
			<td colspan="3">Informe Médico</td>
		  </tr>
		  <tr>
			<td colspan="2">' . $interpretacion . '</td>
			<td colspan="3">' . $informe . '</td>
		  </tr>
		</table>';

		$espirometria = $tabla_espirometria. '<br><br>';
	}
	else
	{
		$espirometria = "";
	}

}


return $espirometria;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function ESTILO_CSS()
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$estilo = 
'<html>
<head>
<style>
.tabla_titulo{
width: 100%;
font-weight: bold;
border-collapse: collapse;
border: 1px solid black;
padding: 1px 1px;
vertical-align: middle;
text-align: center;
background-color: lightgray;
}
.titulo1{
width: 100%;
font-weight: bold;
font-size: 10px;
border: 1px solid black;
vertical-align: middle !important;
text-align: center;
background-color: lightgray;
}
.titulo2{
width: 100%;
font-weight: bold;
font-size: 10px;
border: none;
vertical-align: middle !important;
text-align: left;
background-color: white;
}
.titulo3{
width: 100%;
font-weight: bold;
font-size: 10px;
border-top: 1px solid black;
vertical-align: middle !important;
text-align: left;
background-color: white;
}

.td_titulo{
font-weight: bold;
border-collapse: collapse;
border: 1px solid black;
padding: 1px 1px;
vertical-align: middle;
text-align: center;
background-color: lightgray;
}

.tabla_subtitulo{
width: 100%;
font-weight: bold;
border-collapse: collapse;
border: none;
padding: 1px 1px;
vertical-align: middle;
text-align: center;
background-color: white;
}

.tabla_tabulado{
width: 100%;
border: none;
padding: 1px 1px;
vertical-align: middle;
text-align: left;
background-color: white;
}
.tabulado_titulo {
 width: 100%;
 font-weight: bold;
 vertical-align: middle;
 border: none;
 text-align: left;
}
.tabulado_encabezado {
 font-weight: bold;
 vertical-align: middle;
 border: none;
 text-align: left;
}
.tabulado_datos {
vertical-align: middle;
text-align: left;
border: none;
text-align: left;
}

.tablas_tabla{
width: 100%;
border-collapse: collapse;
border: 1px solid black;
padding: 1px 1px;
vertical-align: middle;
text-align: left;
background-color: white;
}
.tablas_titulo {
 font-weight: bold;
 vertical-align: middle;
 border: none;
 text-align: left;
}
.tablas_encabezado {
padding: 2px 2px;
font-weight: bold;
border: none;
vertical-align: middle;
text-align: center;
background-color: lightgray;
}
.tablas_datos {
padding: 2px;
border-collapse: collapse;
border: 1px solid black;
vertical-align: middle;
text-align: justify;
}

.opt_tabla{
width: 100%;
border-collapse: collapse;
border: none;
padding: 1px 1px;
vertical-align: middle;
text-align: left;
background-color: white;
}
.opt_encabezado {
padding: 2px 2px;
font-weight: bold;
border: 1px solid black;
vertical-align: middle;
text-align: center;
background-color: lightgray;
}
.opt_datos, td {
padding: 2px;
border-collapse: collapse;
border: 1px solid black;
vertical-align: middle;
text-align: justify;
}
</style>
</head>
</html>';
return $estilo;

$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function EVOLUCION($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT `str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20)`, `evolucion` FROM `gs_evolucion` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT `convert(char(23),fecha,121)`, `evolucion` FROM `gs_evolucion` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT `fecha`, `evolucion` FROM `gs_evolucion` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_evolucion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_evolucion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_evolucion = false;
          $ds_evolucion_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_evolucion[0][1]))
	$evolucion = "";
else
{
	$titulo = "EVOLUCION";
	$encabezado = array("Fecha","Evolución");
	$ancho = array(15,85);
	$evolucion = $this->TABLA($titulo,$encabezado,$ds_evolucion ,$ancho);
}
return $evolucion;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function EXAMEN_FISICO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT `presion_sistolica`, `presion_diastolica`, `temperatura`, `frec_respiratoria`, `frec_cardiaca`, `saturometria`, `talla`, `peso`, `imc` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $examenfisico = array();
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
                        $examenfisico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $examenfisico = false;
          $examenfisico_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT `hallazgos` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $hallazgo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $hallazgo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $hallazgo = false;
          $hallazgo_erro = $this->Db->ErrorMsg();
      } 
;

$headers = array("Presión Sistólica (mm/Hg)", "Presión Diastólica (mm/Hg)", "Temperatura (°C)", "Frecuencia Respiratoria", "Frecuencia Cardiaca (Latidos/min)","Saturometría (%)", "Talla (cm)", "Peso (Kg)", "IMC (Kg/m2)");

$u=0;
$examen = [];
$headers_info = [];
foreach($examenfisico  as $fila => $registro) 
{

	for($t=0;$t<count($registro);$t++)
	{
		if(!empty($registro[$t]) and $registro[$t] != 0)
		{
			$examen[0][$u] = $registro[$t];
			$headers_info[$u] = $headers[$t];
			$u=$u+1;
		}
	}
}

	if(!empty($examen))
	{
		$ancho[0] = 34;
		$ancho[1] = 33; 
		$ancho[2] = 33;
		$titulo = "";
		$examen = $this->ORGANIZA_DATOS($titulo,$headers_info,$examen,3,$ancho);
	}
	else
	{
		$examen = "";
	}

	if(!empty($hallazgo[0][0]))
	{
		$header_halla = array("Hallazgos y valoración");
		$ancho[0] = 100;
		$titulo = "";
		$halla = $this->ORGANIZA_DATOS($titulo,$header_halla,$hallazgo ,1,$ancho);
	}
	else
	{
		$halla = "";
	}
	if(empty($examen) and empty($hallazgo[0][0]))
	{
		$title1 = "";
	}
	else
	{
		$title1 = '<table><tr><td class = "subtitle" >EXAMEN FISICO GENERAL</td></tr></table>';
	}
	$examen_fisico = $title1.$examen.$halla;
	return $examen_fisico;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function FIRMA($in_consulta, $in_control, $in_medico, $in_paciente)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
if (!isset($_SESSION['entorno'])) {$_SESSION['entorno'] = "";}
if (!isset($this->sc_temp_entorno)) {$this->sc_temp_entorno = (isset($_SESSION['entorno'])) ? $_SESSION['entorno'] : "";}
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro']='off';
$medico_tratante = $this->nombre_medico($in_medico);
 
      $nm_select = "SELECT fecha,(SELECT nombremunicipio FROM municipio WHERE  idmunicipios = `ciudad`), (SELECT nombre FROM departamento WHERE iddepartamento = departamento) FROM gs_consulta WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_infocons = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_infocons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_infocons = false;
          $ds_infocons_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT a.registro_gs, firma_gs, identificacion FROM proveedores a WHERE a.identificacion = (select b.identificacion 
				from terceros b where b.id=(select nom_ext from sec_users where login='$in_medico') limit 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmedic = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsmedic[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmedic = false;
          $dsmedic_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($dsmedic ))
{
	$regis = $dsmedic[0][0];
	$registromd = "Registro Médico: $regis";
	$fecha_cons = $ds_infocons[0][0];
	$muni_cons = $ds_infocons[0][1];
	$depto_cons = $ds_infocons[0][2];
	$lugaryfecha = "$fecha_cons - $muni_cons, $depto_cons";
	$signa = $dsmedic[0][1];
	$carpeta = "img".$dsmedic[0][2];
	$anchofirma = 20;
	$largofirma = 60;
	$ruta_entorno = $this->RUTA_IMAGENES($this->sc_temp_entorno);
	$ruta_imagen =  $ruta_entorno.$carpeta."/".$signa;

	if(file_exists($ruta_imagen) and !empty($signa))
	{
		$ruta_signa = $ruta_imagen;
	}
	else
	{
		 
      $nm_select = "SELECT archivo FROM gs_configuracion_imagenes WHERE id_imagen = 5"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_firma = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_firma[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_firma = false;
          $ds_firma_erro = $this->Db->ErrorMsg();
      } 
;
		$firma_defecto = $ds_firma[0][0];
		$carpeta = "imgImagen_Corporativa";
		$ruta_entorno = $this->RUTA_IMAGENES($this->sc_temp_entorno);
		$ruta_signa = $ruta_entorno.$carpeta."/".$firma_defecto; 	
	}
	 
      $nm_select = "SELECT CONCAT((SELECT cod2 FROM tipo_identifica  WHERE idtipo_identifica = tipo_identi), identificacion), identificacion FROM clientes WHERE  id_cliente = $in_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infopaci = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $infopaci[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $infopaci = false;
          $infopaci_erro = $this->Db->ErrorMsg();
      } 
;
	$nom_paciente = $this->nombre_paciente($in_paciente);
	$info_paciente = $infopaci[0][0];
	 
      $nm_select = "SELECT firma_paciente FROM gs_identificacion_pac WHERE id_paciente = $in_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_firmapac = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_firmapac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_firmapac = false;
          $ds_firmapac_erro = $this->Db->ErrorMsg();
      } 
;
	$ruta_firma = $this->RUTA_IMAGENES($this->sc_temp_entorno);
	if(!empty($ds_firmapac ))
	{
		$firmapac = $ds_firmapac[0][0];
		$file_firma = $infopaci[0][1]."_".$in_paciente.".jpg";
		$ruta_pac = $ruta_firma."firmas_paciente/$file_firma";

		if(file_exists($ruta_pac))
		{
			$ruta_signa_pac = $ruta_pac;
		}
		else
		{
			$ruta_signa_pac = $ruta_firma.'firmas_paciente/signa_defecto_pac.jpg';
		}
	}
	else
	{
		$ruta_signa_pac = $ruta_firma.'firmas_paciente/signa_defecto_pac.jpg';
	}
	
	$sign = '<table class = "tabla_firma"><tr><td><img src="'.$ruta_signa.'" width="180" height="60" border="0"/></td><td><img src="'.$ruta_signa_pac.'" width="180" height="60" border="0"/></td></tr></table>';
	$texto_sign ='<table class = "td_firma"><tr><td>'.$medico_tratante.'</td><td>'.$nom_paciente.'</td></tr><tr><td>'.$registromd.'</td><td>'.$info_paciente.'</td></tr></table>';
	$signature = $sign.$texto_sign;
}
return $signature;
if (isset($this->sc_temp_entorno)) {$_SESSION['entorno'] = $this->sc_temp_entorno;}
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function FONO_CONSULTA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  

$check_table = 'gs_audio';    
$check_where = "consulta = '$in_consulta' AND control = '$in_control'"; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dataset = false;
          $dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $dataset )
{
}
elseif ($dataset->EOF)
{
	$fonoaudiologia = "";
}
else
{
	 
      $nm_select = "
	SELECT
		ocupacion_anterior,
		(SELECT seleccion FROM gs_list_sino WHERE id_sino = exposicion_ruido),
		antiguedad_anterior,
		(SELECT seleccion FROM gs_list_sino WHERE id_sino = utilizaba_proteccion),
		tipo_proteccion,
		(SELECT motivo FROM gs_list_lab_motivo_audiometria WHERE id_motivo = motivo_evaluacion),
		ocupacion_actual,
		antiguedad_actual,
		elementos_proteccion,
		(SELECT frecuencia FROM gs_list_lab_freq_proteccion WHERE id_frecuencia = frecuecia_proteccion),
		proteccion_texto,
		factores_riesgo,
		otro_riesgo,
		frecuencia_riesgo,
		solventes_organicos,
		soventes_otros,
		quimicos_industriales,
		industriales_otros,
		antecedentes_morbidos,
		antecedentes_otologicos,
		(SELECT seleccion FROM gs_list_sino WHERE id_sino =audiometrias_anteriores),
		audiometria_ago,
		(SELECT normalidad FROM gs_list_normalterado WHERE id_normal = resultado_audiometria),
		detalle_audiometria,
		(SELECT descripcion FROM gs_list_normal WHERE id_normal = otoscopia_derecho_mt),
		(SELECT descripcion FROM gs_list_normal WHERE id_normal = otoscopia_derecho_cae),
		(SELECT descripcion FROM gs_list_normal WHERE id_normal = otoscopia_izquierdo_mt),
		(SELECT descripcion FROM gs_list_normal WHERE id_normal = otoscopia_izquierdo_cae),
		(SELECT normalidad FROM gs_list_normalterado WHERE id_normal = impresion_diagnostica),
		(SELECT normalidad FROM gs_list_normalterado WHERE id_normal = impresion_diagnostica_i),
		texto_diagnostico,
		texto_diagnostico_i,
		conducta
	FROM
		gs_audio
	WHERE 
		consulta = '$in_consulta' AND control = '$in_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_fono = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_fono[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_fono = false;
          $ds_fono_erro = $this->Db->ErrorMsg();
      } 
;


	   if(!empty($ds_fono[0][0])) $ocupacion_ant=$ds_fono[0][0];	else $ocupacion_ant='No refiere';
	   if(!empty($ds_fono[0][1])) $expo_ruido=$ds_fono[0][1]; else $expo_ruido='No refiere';
	   if(!empty($ds_fono[0][2])) $antiguedad=$ds_fono[0][2]; else $antiguedad='No refiere';
	   if(!empty($ds_fono[0][3])) $proteccion=$ds_fono[0][3]; else $proteccion='No refiere';
	   if(!empty($ds_fono[0][4])) $tipo_prote=$ds_fono[0][4]; else $tipo_prote='No refiere';

	   if(!empty($ds_fono[0][5])) $motivo_eva=$ds_fono[0][5]; else $motivo_eva='No refiere';
	   if(!empty($ds_fono[0][6])) $ocupacion_act=$ds_fono[0][6]; else $ocupacion_act='No refiere';
	   if(!empty($ds_fono[0][7])) $antiguedad_act=$ds_fono[0][7]; else $antiguedad_act='No refiere';

	   if(!empty($ds_fono[0][8])) {$elementos_prote=$this->GENERA_LISTA($ds_fono[0][8],"proteccion","gs_list_lab_proteccion_audio","id_proteccion");} else $elementos_prote='No refiere';
	   if(!empty($ds_fono[0][9])) $frecuencia_prote=$ds_fono[0][9]; else $frecuencia_prote='No refiere';
	   if(!empty($ds_fono[0][10])) $proteccion_txt=$ds_fono[0][10]; else $proteccion_txt='No refiere';

	   if(!empty($ds_fono[0][11])) {$factores_risk = $this->GENERA_LISTA($ds_fono[0][11], "factores_riesgo", "gs_list_lab_expo_riesgo", "id_expo");}else $factores_risk='No refiere';
	   if(!empty($ds_fono[0][12])) $otros_risk=$ds_fono[0][12]; else $otros_risk='No refiere';
	   if(!empty($ds_fono[0][13])) $frecuencia_risk=$ds_fono[0][13]; else	$frecuencia_risk='No refiere';

	   if(!empty($ds_fono[0][14])) {$solventes_org = $this->GENERA_LISTA($ds_fono[0][14],"solventes_organicos","gs_list_lab_solventes","id_solventes");} else $solventes_org='No refiere';
	   if(!empty($ds_fono[0][15])) $solventes_otros=$ds_fono[0][15]; else	$solventes_otros='';
	   if(!empty($ds_fono[0][16])) {$quimicos_indu = $this->GENERA_LISTA($ds_fono[0][16],"quimicos_industriales","gs_list_lab_quimicos","id_quimicos");} else $quimicos_indu='No refiere';
	   if(!empty($ds_fono[0][17])) $indust_otros=$ds_fono[0][17];	else $indust_otros='No refiere';

	   if(!empty($ds_fono[0][18])) {$ante_morbidos = $this->GENERA_LISTA($ds_fono[0][18],"antecedente_morbido","gs_list_lab_morbidos","id_morbidos");} else $ante_morbidos='No refiere';
	   if(!empty($ds_fono[0][19])) {$ante_otologicos = $this->GENERA_LISTA($ds_fono[0][19],"antecedente_otologico","gs_list_lab_otologicos","id_otologicos");} else	$ante_otologicos='No refiere';

	   if(!empty($ds_fono[0][20])) $audio_anteriores = $ds_fono[0][20];	else $audio_anteriores='No refiere';
	   if(!empty($ds_fono[0][21])) $audio_ago = $ds_fono[0][21]; else $audio_ago='No refiere';
	   if(!empty($ds_fono[0][22])) $audio_result = $ds_fono[0][22];	else $audio_result='No refiere';
	   if(!empty($ds_fono[0][23])) $audio_detail = $ds_fono[0][23];	else $audio_detail='No refiere';

	   if(!empty($ds_fono[0][24])) $oto_right_mt=$ds_fono[0][24];	else $oto_right_mt='No refiere';
	   if(!empty($ds_fono[0][25])) $oto_right_cae=$ds_fono[0][25]; else $oto_right_cae='No refiere';
	   if(!empty($ds_fono[0][26])) $oto_left_mt=$ds_fono[0][26]; else	$oto_left_mt='No refiere';
	   if(!empty($ds_fono[0][27])) $oto_left_cae=$ds_fono[0][27];	else $oto_left_cae='No refiere';

	   if(!empty($ds_fono[0][28])) $imp_diag_right=$ds_fono[0][28]; else $imp_diag_right='No refiere';
	   if(!empty($ds_fono[0][29])) $imp_diag_left=$ds_fono[0][29]; else $imp_diag_left='No refiere';
	   if(!empty($ds_fono[0][30])) $text_diag_right=$ds_fono[0][30]; else	$text_diag_right='No refiere';
	   if(!empty($ds_fono[0][31])) $text_diag_left=$ds_fono[0][31]; else	$text_diag_left='No refiere';
	   if(!empty($ds_fono[0][32])) {$conducta_s = $this->GENERA_LISTA($ds_fono[0][32],"conducta","gs_list_lab_conducta","id_conducta");} else	$conducta_s='';


	   $tabla_info = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="5" class="titulo">INFORMACIÓN DEL CARGO ANTERIOR</th>
		  </tr>
		  <tr class="encabezado">
			<td>Ocupación Anterior</td>
			<td>Antigüedad en Cargo Anterior</td>
			<td>Exposición a Ruido</td>
			<td>¿Utilizaba Elementos de Protección Auditiva?</td>
			<td>Tipo de Protección</td>
		  </tr>
		  <tr>
			<td>' . $ocupacion_ant . '</td>
			<td>' . $antiguedad . '</td>
			<td>' . $expo_ruido . '</td>
			<td>' . $proteccion . '</td>
			<td>' . $tipo_prote . '</td>
		  </tr>
		</table>';
			   $tabla_historia = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="3" class="titulo">HISTORIA LABORAL EXPOSICIÓN ACTUAL</th>
		  </tr>
		  <tr class="encabezado">
			<td>Motivo de Evaluación Auditiva</td>
			<td>Ocupación - Actividad Actual</td>
			<td>Antigüedad en Cargo Actual</td>
		  </tr>
		  <tr>
			<td>' . $motivo_eva . '</td>
			<td>' . $ocupacion_act . '</td>
			<td>' . $antiguedad_act . '</td>
		  </tr>
		</table>';

			   $tabla_proteccion = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="3" class="titulo">UTILIZACIÓN DE ELEMENTO DE PROTECCIÓN AUDITIVA</th>
		  </tr>
		  <tr class="encabezado">
			<td>Utilización de Elementos de Protección</td>
			<td>Frecuencia de Uso de Protección</td>
			<td>¿Por qué?</td>
		  </tr>
		  <tr>
			<td>' . $elementos_prote . '</td>
			<td>' . $frecuencia_prote . '</td>
			<td>' . $proteccion_txt . '</td>
		  </tr>
		</table>';

			   $tabla_riesgos = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="3" class="titulo">EXPOSICIÓN A FACTORES DE RIESGO</th>
		  </tr>
		  <tr class="encabezado">
			<td>Factores de Riesgo</td>
			<td>Frecuencia de Exposición al Riesgo</td>
			<td>Otros Riesgos</td>
		  </tr>
		  <tr>
			<td>' . $factores_risk . '</td>
			<td>' . $frecuencia_risk . '</td>
			<td>' . $otros_risk . '</td>
		  </tr>
		</table>';
			   $tabla_ototoxicos = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="4" class="titulo">EXPOSICIÓN LABORAL A OTOTÓXICOS</th>
		  </tr>
		  <tr class="encabezado">
			<td>Solventes Orgánicos</td>
			<td>Otros Solventes</td>
			<td>Químicos Industriales</td>
			<td>Otros Químicos Industriales</td>
		  </tr>
		  <tr>
			<td>' . $solventes_org . '</td>
			<td>' . $solventes_otros . '</td>
			<td>' . $quimicos_indu . '</td>
			<td>' . $indust_otros . '</td>
		  </tr>
		</table>';

			   $tabla_antecedentes = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="2" class="titulo">ANTECEDENTES MÉDICOS</th>
		  </tr>
		  <tr class="encabezado">
			<td>Antecedentes Médicos Generales</td>
			<td>Antecedentes Otológicos</td>
		  </tr>
		  <tr>
			<td>' . $ante_morbidos . '</td>
			<td>' . $ante_otologicos . '</td>
		  </tr>
		</table>';

			   $tabla_audiometrias = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="4" class="titulo">AUDIOMETRÍAS ANTERIORES</th>
		  </tr>
		  <tr class="encabezado">
			<td>Audiometrías Anteriores</td>
			<td>Hace Cuánto Tiempo?</td>
			<td>Resultado</td>
			<td>Detalle</td>
		  </tr>
		  <tr>
			<td>' . $audio_anteriores . '</td>
			<td>' . $audio_ago . '</td>
			<td>' . $audio_result . '</td>
			<td>' . $audio_detail . '</td>
		  </tr>
		</table>';

			   $tabla_otoscopia = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="4" class="titulo">OTOSCOPIA</th>
		  </tr>
		  <tr class="encabezado">
			<td>Oído Derecho - Membrana Timpánica</td>
			<td>Oído Derecho - Conducto Auditivo Externo</td>
			<td>Oído Izquierdo - Membrana Timpánica</td>
			<td>Oído Izquierdo - Conducto Auditivo Externo</td>
		  </tr>
		  <tr>
			<td>' . $oto_right_mt . '</td>
			<td>' . $oto_right_cae . '</td>
			<td>' . $oto_left_mt . '</td>
			<td>' . $oto_left_cae . '</td>
		  </tr>
		</table>';

			   $tabla_impresion = '
		<table class="tabla-trabajador">
		  <tr>
			<th colspan="4" class="titulo">IMPRESIÓN DIAGNÓSTICA</th>
		  </tr>
		  <tr class="encabezado">
			<td>Impresión Diagnóstica Oído Derecho</td>
			<td>Observaciones Oído Derecho</td>
			<td>Impresión Diagnóstica Oído Izquierdo</td>
			<td>Observaciones Oído Izquierdo</td>
		  </tr>
		  <tr>
			<td>' . $imp_diag_right . '</td>
			<td>' . $text_diag_right . '</td>
			<td>' . $imp_diag_left . '</td>
			<td>' . $text_diag_left . '</td>
		  </tr>
		</table>';

			   $tabla_conducta = '
		<table class="tabla-trabajador">
		  <tr>
			<th class="titulo">CONDUCTA</th>
		  </tr>
		  <tr>
			<td>' . $conducta_s . '</td>
		  </tr>
		</table>';

			   $fonoaudiologia= $tabla_info 
				   . '<br><br>' . $tabla_historia 
				   . '<br><br>' . $tabla_proteccion 
				   . '<br><br>' . $tabla_riesgos 
				   . '<br><br>' . $tabla_ototoxicos 
				   . '<br><br>' . $tabla_antecedentes 
				   . '<br><br>' . $tabla_audiometrias 
				   . '<br><br>' . $tabla_otoscopia 
				   . '<br><br>' . $tabla_impresion 
				   . '<br><br>' . $tabla_conducta;
}
   return $fonoaudiologia;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function GENERA_LISTA($str_lista, $campo, $tabla, $id_tabla)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
if(!empty($str_lista))
{
	$arr_lista = explode(";",$str_lista);
	$t=0;
	$arr_elementos =[];
	foreach($arr_lista as $elemento)
	{
		 
      $nm_select = "SELECT ".$campo." FROM ".$tabla." WHERE ". $id_tabla." = '$elemento'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_risk = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_risk[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_risk = false;
          $ds_risk_erro = $this->Db->ErrorMsg();
      } 
;
		$arr_elementos[$t] = $ds_risk[0][0];
		$t++;
	}
	$str_elementos = implode("<br>",$arr_elementos); 
}
else 
{
	$str_elementos='No refiere';
}

return $str_elementos;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function IMAGENES($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';


$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT c.fecha, (SELECT a.codigo FROM gs_list_cups as a WHERE a.id_cups = c.id_cups), (SELECT b.descripcion FROM gs_list_cups as b WHERE b.id_cups = c.id_cups), c.comentarios FROM gs_conducta_imagenes_1 as c WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_imag = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_imag[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_imag = false;
          $ds_imag_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_imag ))
	$imagenes = "";
else
{
	$titulo = "IMÁGENES DIAGNÓSTICAS";
	$encabezado = array("Fecha","CUPS","Descripción","Comentarios");
	$ancho = array(15,10,40,35);
	$imagenes = $this->TABLA($titulo,$encabezado,$ds_imag ,$ancho);
}

return $imagenes;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function INCAPACIDAD($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
$title1 = '<table><tr><td class = "subtitle" border = "0">INCAPACIDAD</td></tr></table>';
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha_incap,102), '.', '-') + ' ' + convert(char(8),fecha_incap,20), dias_incapacidad FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fecha_incap,121), dias_incapacidad FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT fecha_incap, dias_incapacidad FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_incapacidad = array();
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
                        $ds_incapacidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_incapacidad = false;
          $ds_incapacidad_erro = $this->Db->ErrorMsg();
      } 
;
$fecha_in = $ds_incapacidad[0][0];
$dias_in = $ds_incapacidad[0][1];
$add_days  = $dias_in - 1;  
$add_months = 0;  
$add_years = 0;   
$fecha_fin = 
         $this->nm_data->CalculaData($fecha_in, 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;
$dc_incapacidad[0][0] = $dias_in;
$dc_incapacidad[0][1] = $fecha_in;
$dc_incapacidad[0][2] = $fecha_fin;
if(!empty($ds_incapacidad[0][0]))
{
	$info_basica = $dc_incapacidad;
	$headers_info = array("Número de Días","Fecha de Inicio","Fecha de Terminación");
	$ancho[0] = 33;
	$ancho[1] = 33;
	$ancho[2] = 34;
	$titulo = "";
	$incapa = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$incapacidad = $title1.$incapa;
}
else
{
	$incapacidad = "";
}

return $incapacidad;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function INFORMACION_PACIENTE($in_pac)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT razon_social, CONCAT((SELECT cod2 FROM tipo_identifica  WHERE idtipo_identifica = tipo_identi), identificacion), (SELECT nombre FROM estado_civil WHERE `estado_civil`= idt), (SELECT nombre FROM estado_sexo WHERE id = sexo), ocupacion_gs, (SELECT nombre FROM gs_rips_codigoseapb WHERE id_codEAPB = eps_gs), (SELECT tipo_usuario FROM gs_list_tipo_usuario WHERE id_ripstipous = tipo_usuario_gs) FROM clientes WHERE  id_cliente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infopaci = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $infopaci[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $infopaci = false;
          $infopaci_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $infopaci ;
$headers_info = array("Nombre del Paciente", "Documento de Identificación", "Estado Civil", "Sexo", "Ocupación", "EPS", "Tipo de Vinculación");
$ancho[0] = 34;
$ancho[1] = 33;
$ancho[2] = 33;
$titulo = "";
$datos_generales = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
 
      $nm_select = "SELECT fecha_nacimiento, (SELECT name FROM country WHERE pais_nacimiento_gs =  id), (SELECT nombre 
FROM departamento WHERE iddepartamento = dep_nacimiento_gs), (SELECT nombremunicipio FROM municipio WHERE  idmunicipios = mun_nacimiento_gs) FROM clientes WHERE id_cliente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nacimiento = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nacimiento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nacimiento = false;
          $ds_nacimiento_erro = $this->Db->ErrorMsg();
      } 
;
$nacimiento = $ds_nacimiento ;
$headers_naci = array("Fecha de Nacimiento","Pais","Departamento","Ciudad");
$ancho[0] = 25;
$ancho[1] = 25;
$ancho[2] = 25;
$ancho[3] = 25;
$titulo = "FECHA Y LUGAR DE NACIMIENTO";
$datos_nacimiento = $this->ORGANIZA_DATOS($titulo,$headers_naci,$nacimiento,4,$ancho);

 
      $nm_select = "SELECT (SELECT name FROM country WHERE pais =  id), (SELECT nombre FROM departamento WHERE iddepartamento = departamento), (SELECT nombremunicipio FROM municipio WHERE idmunicipios = municipio), direccion, mail, telefono FROM clientes WHERE id_cliente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_residencia = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_residencia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_residencia = false;
          $ds_residencia_erro = $this->Db->ErrorMsg();
      } 
;
$residencia = $ds_residencia ;
$headers_resi = array("Pais","Departamento","Ciudad","Dirección","Correo Electrónico","Teléfono");
$ancho[0] = 34;
$ancho[1] = 33;
$ancho[2] = 33;
$titulo = "INFORMACIÓN DE CONTACTO";
$datos_contacto = $this->ORGANIZA_DATOS($titulo,$headers_resi,$residencia,3,$ancho);

$info_paciente = $datos_generales.$datos_nacimiento.$datos_contacto;

return $info_paciente;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function INTERCONSULTA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT c.fecha, (SELECT a.codigo FROM gs_list_cups as a WHERE a.id_cups = c.id_cups), (SELECT b.descripcion FROM gs_list_cups as b WHERE b.id_cups = c.id_cups), c.anotaciones FROM gs_conducta_interconsulta as c WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_interconsulta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_interconsulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_interconsulta = false;
          $ds_interconsulta_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_interconsulta ))
	$interconsulta = "";
else
{
	$titulo = "INTERCONSULTA";
	$encabezado = array("Fecha","CUPS","Descripción","Anotaciones");
	$ancho = array(15,10,40,35);
	$interconsulta = $this->TABLA($titulo,$encabezado,$ds_interconsulta ,$ancho);
}
return $interconsulta;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_ACCIDENTES_LABO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), empresa, tipo, parte_afectada, secuelas, dias_incapacidad, reportado_arl, antencion_recibida FROM gs_laboral_accidentes WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fecha,121), empresa, tipo, parte_afectada, secuelas, dias_incapacidad, reportado_arl, antencion_recibida FROM gs_laboral_accidentes WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT fecha, empresa, tipo, parte_afectada, secuelas, dias_incapacidad, reportado_arl, antencion_recibida FROM gs_laboral_accidentes WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_accidentes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_accidentes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_accidentes = false;
          $ds_accidentes_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_accidentes ))
	$accidentes = "";
else
{
	$titulo = "ACCIDENTES LABORALES";
	$encabezado = array("Fecha","Empresa", "Tipo","Secuelas","Reportado ARL", "Dias Incapacidad","Atención Recibida");
	$ancho = array(10,20,20,20,5,5,20);
	$accidentes = $this->TABLA($titulo,$encabezado,$ds_accidentes ,$ancho);
}
return $accidentes;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_ACTIVIDAD_FISIC($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT (SELECT  actividad FROM gs_list_actifisica WHERE id_list_actfisica = habito), cantidad, frecuencia, Observaciones FROM gs_laboral_actividad WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_actifisica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_actifisica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_actifisica = false;
          $ds_actifisica_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_actifisica ))
	$actifisica = "";
else
{
	$titulo = "ACTIVIDAD FISICA";
	$encabezado = array("Actividad","Cantidad", "Frecuencia","Observaciones");
	$ancho = array(40,10,20,30,);
	$actifisica = $this->TABLA($titulo,$encabezado,$ds_actifisica ,$ancho);
}
return $actifisica;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_CONCEPTO_MEDOCU($in_consulta, $in_control, $in_medico)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20) FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fecha,121) FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT fecha FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_infocert = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_infocert[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_infocert = false;
          $ds_infocert_erro = $this->Db->ErrorMsg();
      } 
;

$info_basica = $ds_infocert ;
$headers_info = array("Fecha de la evaluación médica ocupacional:");
$ancho[0] = 100;
$titulo = "";
$datos_fecha = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
 
      $nm_select = "SELECT lab_tipo_consulta FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_infocerti = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_infocerti[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_infocerti = false;
          $ds_infocerti_erro = $this->Db->ErrorMsg();
      } 
;
$title1 = '<table><tr><td class = "titulo2">Evaluación realizada para:</td></tr></table>';
if(!empty($ds_infocerti[0][0]))	{
	$seleccionados = $ds_infocerti[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT proposito FROM gs_list_lab_propositoconsulta WHERE  id_proposito ='$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ce = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ce[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ce = false;
          $ds_ce_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_ce[0][0];
		$encabezado[$t] = $ds_ce[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$ancho[3] = 20;
	$ancho[4] = 20;
	$titulo = "";
	$info_proposito = $this->CHECK_SELECCION($titulo,$encabezado,$selected,4,$ancho);
	$info_proposito = $title1.$info_proposito;
}
else
{
	$info_proposito = "";
}
 
      $nm_select = "SELECT (SELECT b.Nombre FROM gs_lab_empresa b WHERE b.id_empresa = lab_empresa), lab_cargo FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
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
$title2 = '<table><tr><td class = "tabulado_encabezado">Empresa para la cual se realiza la evaluación:</td><td class = "tabulado_encabezado">Cargo para el cual se realiza la evaluación:</td></tr></table>';
$info_empresa = $title2.'<table><tr><td class = "tabulado_datos">'.$ds_empresa[0][0].'</td><td class = "tabulado_datos">'.$ds_empresa[0][1].'</td></tr></table>';
$datos_certificado = $datos_fecha.$info_proposito.$info_empresa;




$hc = 1;
$ho = 1;
$cc = 1;
$co = 1;
$ac = 1;
$ao = 1;
$medico_tratante = $this->nombre_medico($in_medico);
$texto_concepto = "El servicio médico ocupacional de IMPACTO IPS con el/la Dr. ".$medico_tratante." Médico especialista en Salud Ocupacional, mediante el examen físico y revisión de exámenes complementarios correspondientes al mismo conceptua:";

 
      $nm_select = "SELECT (SELECT a.restricciones FROM gs_list_restricciones a WHERE a.id_restricciones = b.Restricciones), b.obs_restricciones FROM gs_concepto_laboral b WHERE b.consulta = $in_consulta AND b.control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_restricciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_restricciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_restricciones = false;
          $ds_restricciones_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($ds_restricciones[0][0]))
	{
	$restriccion = $ds_restricciones[0][0];
	$obs_restriccion = $ds_restricciones[0][1];
	}
else
	{
	$restriccion = "";
	$obs_restriccion = "";
	}		

 
      $nm_select = "SELECT (SELECT a.concepto FROM gs_list_concepto a WHERE a.id_concepto = b.concepto_medico), b.observaciones_concepto, b.concepto_otro, b.concepto_medico FROM gs_concepto_laboral b WHERE b.consulta = $in_consulta AND b.control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_concepto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_concepto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_concepto = false;
          $ds_concepto_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_concepto[0][0]))
	$concepto = $ds_concepto[0][0];
else
	$concepto = "";
if(!empty($ds_concepto[0][1]))
	$observaciones = $ds_concepto[0][1];
else
	$observaciones = "";
if(!empty($ds_concepto[0][2]))
	$otro_concept = $ds_concepto[0][2];
else
	$otro_concept = "";
if(!empty($ds_concepto[0][3]))
	{
	$concepto_o = $ds_concepto[0][3];
	if($concepto_o == 5)
		$concepto = $otro_concept;
	}
else
	$concepto_o = "";

$texto = '<tr><td class = "texto_datos">'.$texto_concepto.'</td></tr>';
$t_concepto = '<tr><td class = "titulo2">'."  ".$concepto." ".$restriccion.'</td></tr>';

if(!empty($obs_restriccion))
	{
	$t_restriccion = '<tr><td class = "texto_datos">'.$obs_restriccion.'</td></tr>';
	}
else
	$t_restriccion = "";

if(!empty($observaciones))
	{
	$t_observaciones = '<tr><td class = "texto_datos">'.$observaciones.'</td></tr>';
	}
else
	$t_observaciones = "";
 
      $nm_select = "SELECT presunta_enfermedad, obs_presunta FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_presunta = array();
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
                        $ds_presunta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_presunta = false;
          $ds_presunta_erro = $this->Db->ErrorMsg();
      } 
;
$con_presunta = "";
$obs_presunta = "";
if(!empty($ds_presunta[0][0]))
	{
switch($ds_presunta[0][0])
	{
	case 1:
		$con_presunta = "  Hay evidencia de presunta enfermedad laboral";
	break;
	case 2:
		$con_presunta = "  No hay evidencia de presunta enfermedad laboral";
	break;
	case 3:
		$con_presunta = "";
	break;
	}
	}
else
	$con_presunta = "";

if(!empty($ds_presunta[0][1]))
	{
	$obs_presunta = $ds_presunta[0][1];
	}
else
	{
	$obs_presunta = "";
	}
if(!empty($con_presunta))
	{
	$t_conpresunta = '<tr><td class = "titulo2">'.$con_presunta.'</td></tr>';
	$cp = 0;
	}
else
	{
	$t_conpresunta = "";
	}
if(!empty($obs_presunta))
	{
	$t_obspresunta = '<tr><td class = "texto_datos">'.$obs_presunta.'</td></tr>';
	$op = 0;
	}
else
	{
	$t_obspresunta = "";
	}
 
      $nm_select = "SELECT secuelas_accidente, obs_secuelas FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_secuelas = array();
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
                        $ds_secuelas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_secuelas = false;
          $ds_secuelas_erro = $this->Db->ErrorMsg();
      } 
;
$con_secuelas = "";
$obs_secuelas = "";
if(!empty($ds_secuelas[0][0]))
	{
switch($ds_secuelas[0][0])
	{
	case 1:
		$con_secuelas = "  Presenta secuelas por presunto accidente laboral";
	break;
	case 2:
		$con_secuelas = "  No presenta secuelas por presunto accidente laboral";
	break;
	case 3:
		$con_secuelas = "";
	break;
	}
	}
else
	{
	$con_secuelas = "";
	}
if(!empty($ds_secuelas[0][1]))
	{
	$obs_secuelas = $ds_secuelas[0][1];
	}
else
	{
	$obs_secuelas = "";
	}
if(!empty($con_secuelas))
	{
	$t_consecuelas = '<tr><td class = "titulo2">'.$con_secuelas.'</td></tr>';
	$cp = 0;
	}
else
	{
	$t_consecuelas= "";
	}
if(!empty($obs_secuelas))
	{
	$t_obssecuelas = '<tr><td class = "texto_datos">'.$obs_secuelas.'</td></tr>';
	$op = 0;
	}
else
	{
	$t_obssecuelas = "";
	}
 
      $nm_select = "SELECT enfermedad_calificada, obs_calificada FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_calificada = array();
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
                        $ds_calificada[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_calificada = false;
          $ds_calificada_erro = $this->Db->ErrorMsg();
      } 
;
$con_calificada = "";
$obs_calificada = "";
if(!empty($ds_calificada[0][0]))
	{
switch($ds_calificada[0][0])
	{
	case 1:
		$con_calificada = "  Presenta enfermedad laboral calificada";
	break;
	case 2:
		$con_calificada = "  No presenta enfermedad laboral calificada";
	break;
	case 3:
		$con_calificada = "";
	break;
	}
	}
else
	$con_calificada = "";

if(!empty($ds_calificada[0][1]))
	{
	$obs_calificada = $ds_calificada[0][1];
	}
else
	{
	$obs_calificada = "";
	}
if(!empty($con_calificada))
	{
	$t_concalificada = '<tr><td class = "titulo2">'.$con_calificada.'</td></tr>';
	$cp = 0;
	}
else
	{
	$t_concalificada= "";
	}
if(!empty($obs_calificada))
	{
	$t_obscalificada = '<tr><td class = "texto_datos">'.$obs_calificada.'</td></tr>';
	$op = 0;
	}
else
	{
	$t_obscalificada = "";
	}
 
      $nm_select = "SELECT enfermedad_comun, obs_comun FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_comun = array();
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
                        $ds_comun[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_comun = false;
          $ds_comun_erro = $this->Db->ErrorMsg();
      } 
;
$con_comun = "";
$obs_comun = "";
if(!empty($ds_comun[0][0]))
	{
switch($ds_comun[0][0])
	{
	case 1:
		$con_comun = "  Presenta enfermedad de muy probable origen comun";
	break;
	case 2:
		$con_comun = "  No presenta enfermedad de probable origen comun";
	break;
	case 3:
		$con_comun = "";
	break;
	}
	}
else
	$con_comun = "";

if(!empty($ds_comun[0][1]))
	{
	$obs_comun = $ds_comun[0][1];
	}
else
	{
	$obs_comun = "";
	}
if(!empty($con_comun))
	{
	$t_concomun = '<tr><td class = "titulo2">'.$con_comun.'</td></tr>';
	$cp = 0;
	}
else
	{
	$t_concomun= "";
	}
if(!empty($obs_comun))
	{
	$t_obscomun = '<tr><td class = "texto_datos">'.$obs_comun.'</td></tr>';
	$op = 0;
	}
else
	{
	$t_obscomun = "";
	}
$linea = '<h1 class = "titulo3">  </h1>';
$table_title = '<h1 class = "titulo1" valign = "middle">CONCEPTO MÉDICO OCUPACIONAL</h1>';
$tabla_concepto = $table_title.'<table>'.$texto.$t_concepto.$t_restriccion.$t_observaciones.$t_conpresunta.$t_obspresunta.$t_consecuelas.$t_obssecuelas.$t_concalificada.$t_obscalificada.$t_concomun.$t_obscomun.'</table>'.$linea;

 
      $nm_select = "SELECT requ_alturas, obs_alturas FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_requalturas = array();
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
                        $ds_requalturas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_requalturas = false;
          $ds_requalturas_erro = $this->Db->ErrorMsg();
      } 
;
$req_alturas = "";
$obs_alturas = "";
if(!empty($ds_requalturas[0][0]))
	{
switch($ds_requalturas[0][0])
	{
	case 1:
		$req_alturas = "  Cumple con los requisitos de salud para trabajar en alturas";
	break;
	case 2:
		$req_alturas = "  No cumple con los requisitos de salud para trabajar en alturas";
	break;
	case 3:
		$req_alturas = "  Concepto aplazado sobre el cumplimiento de los requisitos de salud para trabajar en alturas";
	break;
	case 4:
		$req_alturas = "";
	break;
	}
	}
else
	$req_alturas = "";
if(!empty($ds_requalturas[0][1]))
	{
	$obs_alturas = $ds_requalturas[0][1];
	}
else
	{
	$obs_alturas = "";
	}
if(!empty($req_alturas))
	{
	$t_conalturas = '<tr><td class = "titulo2">'.$req_alturas.'</td></tr>';
	$hc = 0;
	}
else
	{
	$t_conalturas = "";
	}
if(!empty($obs_alturas))
	{
	$t_obsalturas = '<tr><td class = "texto_datos">'.$obs_alturas.'</td></tr>';
	$ho = 0;
	}
else
	{
	$t_obsalturas = "";
	}
 
      $nm_select = "SELECT requ_confinados, obs_confinados FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_requconfinados = array();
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
                        $ds_requconfinados[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_requconfinados = false;
          $ds_requconfinados_erro = $this->Db->ErrorMsg();
      } 
;
$req_confinados = "";
$obs_confinados = "";
if(!empty($ds_requconfinados[0][0]))
	{
switch($ds_requconfinados[0][0])
	{
	case 1:
		$req_confinados = "  Cumple con los requisitos de salud para trabajar en espacios confinados";
	break;
	case 2:
		$req_confinados = "  No cumple con los requisitos de salud para trabajar en espacios confinados";
	break;
	case 3:
		$req_confinados = "  Concepto aplazado sobre el cumplimiento de los requisitos de salud para trabajar en espacios confinados";
	break;
	case 4:
		$req_confinados = "";
	break;
	}
	}
else
	$req_confinados = "";

if(!empty($ds_requconfinados[0][1]))
	{
	$obs_confinados = $ds_requconfinados[0][1];
	}
else
	{
	$obs_confinados = "";
	}
if(!empty($req_confinados))
	{
	$t_conconfinados = '<tr><td class = "titulo2">'.$req_confinados.'</td></tr>';
	$cc = 0;
	}
else
	{
	$t_conconfinados = "";
	}
if(!empty($obs_confinados))
	{
	$t_obsconfinados = '<tr><td class = "texto_datos">'.$obs_confinados.'</td></tr>';
	$co = 0;
	}
else
	{
	$t_obsconfinados = "";
	}
 
      $nm_select = "SELECT requ_alimentos, obs_alimentos FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_requalimentos = array();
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
                        $ds_requalimentos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_requalimentos = false;
          $ds_requalimentos_erro = $this->Db->ErrorMsg();
      } 
;
$req_alimentos = "";
$obs_alimentos = "";
if(!empty($ds_requalimentos[0][0]))
	{
switch($ds_requalimentos[0][0])
	{
	case 1:
		$req_alimentos = "  Cumple con los requisitos de salud para manipulación de alimentos";
	break;
	case 2:
		$req_alimentos = "  No cumple con los requisitos de salud para manipulación de alimentos";
	break;
	case 3:
		$req_alimentos = "  Concepto aplazado sobre el cumplimiento de los requisitos de salud para manipulación de alimentos";
	break;
	case 4:
		$req_alimentos = "";
	break;
	}
	}
else
	$req_alimentos = "";
if(!empty($ds_requalimentos[0][1]))
	{
	$obs_alimentos = $ds_requalimentos[0][1];
	}
else
	{
	$obs_alimentos = "";
	}
if(!empty($req_alimentos))
	{
	$t_conalimentos = '<tr><td class = "titulo2">'.$req_alimentos.'</td></tr>';
	$ac = 0;
	}
else
	{
	$t_conalimentos = "";
	}
if(!empty($obs_alimentos))
	{
	$t_obsalimentos = '<tr><td class = "texto_datos">'.$obs_alimentos.'</td></tr>';
	$ao = 0;
	}
else
	{
	$t_obsalimentos = "";
	}
$imprime = $hc*$ho*$cc*$co*$ac*$ao;
$texto_requisitos = "Cumplimiento de los requisitos de salud para realizar las siguientes labores especificas:";
if($imprime == 0)
	{
	$t_requisitos = '<tr><td class = "texto_datos">'.$texto_requisitos.'</td></tr>';
	$tabla_requisitos = '<table>'.$t_requisitos.$t_conalturas.$t_obsalturas.$t_conconfinados.$t_obsconfinados.$t_conalimentos.$t_obsalimentos.'</table>';
	}
else
	{
	$tabla_requisitos = "";
	}

$tabla_completa = $datos_certificado.$tabla_concepto.$tabla_requisitos;

return $tabla_completa;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_ENFERMEDADE_LAB($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT fecha_diagnostico, (SELECT cod4 FROM gs_list_cie10 WHERE id_cie10 = id_codcie10),(SELECT desc4 FROM gs_list_cie10 WHERE id_cie10 = id_codcie10) FROM `gs_laboral_enfermedad` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_enfermedad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_enfermedad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_enfermedad = false;
          $ds_enfermedad_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_enfermedad ))
	$enfermedades = "";
else
{
	$titulo = "ENFERMEDADES LABORALES";
	$encabezado = array("Fecha","Código", "Diagnóstico");
	$ancho = array(20,10,70);
	$enfermedades = $this->TABLA($titulo,$encabezado,$ds_enfermedad ,$ancho);
}
return $enfermedades;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_EXAMEN_FISICO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';

$title1 = '<h1 class = "titulo2">Signos Vitales</h1>';
 
      $nm_select = "SELECT sv_presion_diastolica, sv_presion_sistolica, sv_frec_respiratoria, sv_frec_cardiaca, sv_temperatura FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_signos = array();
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
                        $ds_signos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_signos = false;
          $ds_signos_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_signos ;
$headers_info = array("Presión Diastólica", "Presión Sistólica", "Frecuencia Respiratoria","Frecuencia Cardiaca","Temperatura");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_signos ))	{
	$info_signos = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_signos = $title1.$info_signos;
	}
else
	{
	$info_signos = "";
	}
$title2 = '<h1 class = "titulo2">Talla y Peso</h1>';
 
      $nm_select = "SELECT typ_peso, typ_talla, typ_imc, typ_perimetro_abdominal, typ_interpretacion FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tallapeso = array();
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
                        $ds_tallapeso[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tallapeso = false;
          $ds_tallapeso_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_tallapeso ;
$headers_info = array("Peso (Kg)", "Talla (cm)", "IMC ()","Perímetro Abdominal (cm)");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_tallapeso ))
	{
	$info_talla = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_talla = $title2.$info_talla;
	}
else
	{
	$info_talla = "";
	}
$title3 = '<h1 class = "titulo2">Cabeza</h1>';
 
      $nm_select = "SELECT cabeza_cuero_cabelludo, cabeza_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cabeza = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cabeza[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cabeza = false;
          $ds_cabeza_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_cabeza ;
$check = count($ds_cabeza );
$headers_info = array("Cuero Cabelludo", "Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_cabeza ))
	{
	$info_cabeza = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_cabeza = $title3.$info_cabeza;
	}
else
	{
	$info_cabeza = "";
	}
$title4 = '<h1 class = "titulo2">Ojos</h1>';
 
      $nm_select = "SELECT ojos_escleras, ojos_estrabismo, ojos_hiperemia, ojos_pupilas, ojos_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ojos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ojos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ojos = false;
          $ds_ojos_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_ojos ;
$headers_info = array("Escleras", "Estrabismo", "Hiperemia","Pupilas","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_ojos ))
	{
	$info_ojos = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_ojos = $title4.$info_ojos;
	}
else
	{
	$info_ojos = "";
	}
$title5 = '<h1 class = "titulo2">Oidos</h1>';
 
      $nm_select = "SELECT oidos_exam_externo, oidos_timpanos, oidos_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_oidos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_oidos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_oidos = false;
          $ds_oidos_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_oidos ;
$headers_info = array("Examen Externo", "Tímpanos", "Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_oidos ))
	{
	$info_oidos = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_oidos = $title5.$info_oidos;
	}
else
	{
	$info_oidos = "";
	}
$title6 = '<h1 class = "titulo2">Nariz</h1>';
 
      $nm_select = "SELECT nariz_tabique, nariz_rinorrea, nariz_sangrado, nariz_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nariz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nariz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nariz = false;
          $ds_nariz_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_nariz ;
$headers_info = array("Tabique", "Rinorrea", "Sangrado (epístaxis)","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_nariz ))
	{
	$info_nariz = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_nariz = $title6.$info_nariz;
	}
else
	{
	$info_nariz = "";
	}
$title7 = '<h1 class = "titulo2">Boca</h1>';
 
      $nm_select = "SELECT boca_mucosa_oral, boca_dentadura, boca_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_boca = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_boca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_boca = false;
          $ds_boca_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_boca ;
$headers_info = array("Mucosa Oral", "Dentadura", "Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_boca ))
	{
	$info_boca = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_boca= $title7.$info_boca;
	}
else
	{
	$info_boca = "";
	}
$title8 = '<h1 class = "titulo2">Cuello</h1>';
 
      $nm_select = "SELECT cuello_movilidad, cuello_masas, cuello_adenopatias, cuello_ing_yugular, cuello_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuello = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cuello[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuello = false;
          $ds_cuello_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_cuello ;
$headers_info = array("Movilidad", "Masas", "Adenopatías","Ingurgitación Yugular","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_cuello ))
	{
	$info_cuello = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_cuello = $title8.$info_cuello;
	}
else
	{
	$info_cuello = "";
	}
$title9 = '<h1 class = "titulo2">Torax</h1>';
 
      $nm_select = "SELECT torax_expansion, torax_ganglios, torax_mamas, torax_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_torax = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_torax[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_torax = false;
          $ds_torax_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_torax ;
$headers_info = array("Expansión Torácica", "Ganglios Axilares", "Mamas y Pezón","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_torax ))
	{
	$info_torax = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_torax = $title9.$info_torax;
	}
else
	{
	$info_torax = "";
	}
$title10 = '<h1 class = "titulo2">Cardio Pulmonar</h1>';
 
      $nm_select = "SELECT cardio_ruidos, cardio_auscultacion, cardio_otros FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cardio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cardio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cardio = false;
          $ds_cardio_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_cardio ;
$headers_info = array("Ruidos Cardiacos", "Auscultación Pulmonar","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_cardio ))
	{
	$info_pulmonar = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_pulmonar  = $title10.$info_pulmonar ;
	}
else
	{
	$info_pulmonar  = "";
	}
$title11 = '<h1 class = "titulo2">Abdomen</h1>';
 
      $nm_select = "SELECT abdomen_inspeccion, abdomen_palpacion, abdomen_auscultacion, abdomen_otros FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_abdomen = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_abdomen[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_abdomen = false;
          $ds_abdomen_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_abdomen ;
$headers_info = array("Inspección", "Palpación","Auscultación","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_abdomen ))
	{
	$info_abdomen = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_abdomen  = $title11.$info_abdomen;
	}
else
	{
	$info_abdomen  = "";
	}
$title12 = '<h1 class = "titulo2">Genitales</h1>';
 
      $nm_select = "SELECT genitales_externos, genitales_tacto, genitales_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_genitales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_genitales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_genitales = false;
          $ds_genitales_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_genitales ;
$headers_info = array("Genitales Externos", "Tacto Vaginal","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_genitales ))
	{
	$info_genitales = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_genitales = $title12.$info_genitales;
	}
else
	{
	$info_genitales  = "";
	}
$title13 = '<h1 class = "titulo2">Osteomuscular</h1>';
 
      $nm_select = "SELECT osteomus_articulaciones, osteomus_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_osteo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_osteo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_osteo = false;
          $ds_osteo_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_osteo ;
$headers_info = array("Articulaciones","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_osteo ))
	{
	$info_osteo = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_osteo = $title13.$info_osteo;
	}
else
	{
	$info_osteo  = "";
	}
$title14 = '<h1 class = "titulo2">Piel y Faneras</h1>';
 
      $nm_select = "SELECT piel_faneras, piel_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_piel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_piel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_piel = false;
          $ds_piel_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_piel ;
$headers_info = array("Piel y Faneras","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_piel ))
	{
	$info_piel = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_piel = $title14.$info_piel;
	}
else
	{
	$info_piel  = "";
	}
$title15 = '<h1 class = "titulo2">Neurológico</h1>';
 
      $nm_select = "SELECT neuro_fuerza, neuro_sensibilidad, neuro_otro FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_neuro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_neuro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_neuro = false;
          $ds_neuro_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_neuro ;
$headers_info = array("Fuerza Muscular", "Sensibilidad","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_neuro ))
	{
	$info_neuro = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_neuro = $title15.$info_neuro;
	}
else
	{
	$info_neuro  = "";
	}
$title16 = '<h1 class = "titulo2">Extremidades</h1>';
 
      $nm_select = "SELECT extrem_inspeccion, extrem_deformidad, extrem_edemas, extrem_otros FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_extrem = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_extrem[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_extrem = false;
          $ds_extrem_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_extrem ;
$headers_info = array("Inspección", "Deformidad", "Edemas","Otros");
$ancho[0] = 20;
$ancho[1] = 20;
$ancho[2] = 20;
$ancho[3] = 20;
$ancho[4] = 20;
$titulo = "";
if(!empty($ds_extrem ))
	{
	$info_extrem = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,5,$ancho);
	$info_extrem = $title16.$info_extrem;
	}
else
	{
	$info_extrem  = "";
	}
$title17 = '<h1 class = "titulo2">Otros Hallazgos</h1>';
 
      $nm_select = "SELECT otros_hallazgos FROM gs_examen_fisico WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_halla = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_halla[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_halla = false;
          $ds_halla_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_halla ;
$headers_info = array("Otros Hallazgos");
$ancho[0] = 100;
$titulo = "";
if(!empty($ds_extrem ))
	{
	$info_halla = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	}
else
	{
	$info_halla  = "";
	}

$examen_fisico = $info_signos.$info_talla.$info_cabeza.$info_ojos.$info_oidos.$info_nariz.$info_boca.$info_cuello.$info_torax.$info_pulmonar.$info_abdomen.$info_genitales.$info_osteo.$info_piel.$info_neuro.$info_extrem.$info_halla;
return $examen_fisico;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_HABITOS_TOXICOS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT (SELECT h.habito FROM gs_list_habitostox h WHERE h.id_lista_habitos = a.habito), a.cantidad, a.frecuencia, a.Observaciones FROM `gs_laboral_habitos` a WHERE a.consulta = $in_consulta AND a.control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_habito = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_habito[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_habito = false;
          $ds_habito_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_habito ))
	$habitos = "";
else
{
	$titulo = "HABITOS TOXICOS";
	$encabezado = array("Hábito","Cantidad", "Frecuencia","Observaciones");
	$ancho = array(40,10,20,30,);
	$habitos = $this->TABLA($titulo,$encabezado,$ds_habito ,$ancho);
}
return $habitos;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_PARACLINICOS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
$a1 = 1; $a2 = 1; $a3 = 1; $a4 = 1; $a5 = 1; $a6 = 1; $a7 = 1; $a8 = 1;$a9 = 1;$a10 = 1;$a11 = 1;$a12 = 1;
$title1 = '<h1 class = "titulo2">Audiometría</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = oido_derecho), oido_derecho_res, oido_derecho_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_oido_derecho = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_oido_derecho[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_oido_derecho = false;
          $ds_oido_derecho_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_oido_derecho ;
$headers_info = array("Oido Derecho", "Resultados", "Observaciones");

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = oido_izquierdo), oido_izquierdo_res, oido_izquierdo_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_oido_izquierdo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_oido_izquierdo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_oido_izquierdo = false;
          $ds_oido_izquierdo_erro = $this->Db->ErrorMsg();
      } 
;
$info_basicai = $ds_oido_izquierdo ;
$headers_infoi = array("Oido Izquierdo", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_oido_derecho[0][0]) or !empty($ds_oido_izquierdo[0][0]))	{
	$oido_derecho = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$oido_izquierdo = $this->ORGANIZA_DATOS($titulo,$headers_infoi,$info_basicai,3,$ancho);
	$audiometria = $title1.$oido_derecho.$oido_izquierdo;
	$a1 = 0;
	}
else
	{
	$audiometria = "";
	}
$title2 = '<h1 class = "titulo2">Visiometría</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = ojo_derecho), ojo_derecho_res, ojo_derecho_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ojo_derecho = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ojo_derecho[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ojo_derecho = false;
          $ds_ojo_derecho_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_ojo_derecho ;
$headers_info = array("Ojo Derecho", "Resultados", "Observaciones");

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = ojo_izquierdo), ojo_izquierdo_res, ojo_izquierdo_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ojo_izquierdo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ojo_izquierdo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ojo_izquierdo = false;
          $ds_ojo_izquierdo_erro = $this->Db->ErrorMsg();
      } 
;
$info_basicai = $ds_ojo_izquierdo ;
$headers_infoi = array("Ojo Izquierdo", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_ojo_derecho[0][0]) or !empty($ds_ojo_izquierdo[0][0]))	{
	$ojo_derecho = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$ojo_izquierdo = $this->ORGANIZA_DATOS($titulo,$headers_infoi,$info_basicai,3,$ancho);
	$visiometria = $title2.$ojo_derecho.$ojo_izquierdo;
	$a2 = 0;
	}
else
	{
	$visiometria = "";
	}

$title3 = '<h1 class = "titulo2">Hemoglobina</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_niveles WHERE id_niveles  = hemoglobina), hemoglobina_res, hemoglobina_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_hemoglobina = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_hemoglobina[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_hemoglobina = false;
          $ds_hemoglobina_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_hemoglobina ;
$headers_info = array("Hemoglobina", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_hemoglobina[0][0]))	{
	$hemoglobina = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$hemoglobina = $title3.$hemoglobina;
	$a3 = 0;
	}
else
	{
	$hemoglobina = "";
	}
$title4 = '<h1 class = "titulo2">Hematocrito</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_niveles WHERE id_niveles  = hematocrito), hematocrito_res, hematocrito_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_hematocrito = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_hematocrito[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_hematocrito = false;
          $ds_hematocrito_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_hematocrito ;
$headers_info = array("Hematocrito", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_hematocrito[0][0]))	{
	$hematocrito = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$hematocrito = $title4.$hematocrito;
	$a4 = 0;
	}
else
	{
	$hematocrito = "";
	}
$title5 = '<h1 class = "titulo2">Colesterol</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = hematocrito), colesterol_res, colesterol_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_colesterol = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_colesterol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_colesterol = false;
          $ds_colesterol_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_colesterol ;
$headers_info = array("Colesterol", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_colesterol[0][0]))	{
	$colesterol = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$colesterol = $title5.$colesterol;
	$a5 = 0;
	}
else
	{
	$colesterol = "";
	}
$title6 = '<h1 class = "titulo2">Trigliceridos</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = trigliceridos), trigliceridos_res, trigliceridos_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_trigliceridos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_trigliceridos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_trigliceridos = false;
          $ds_trigliceridos_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_trigliceridos ;
$headers_info = array("Trigliceridos", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_trigliceridos[0][0]))	{
	$trigliceridos = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$trigliceridos = $title6.$trigliceridos;
	$a6 = 0;
	}
else
	{
	$trigliceridos = "";
	}
$title7 = '<h1 class = "titulo2">HDL</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = hdl), hdl_res, hdl_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_hdl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_hdl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_hdl = false;
          $ds_hdl_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_hdl ;
$headers_info = array("HDL", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_hdl[0][0]))	{
	$hdl = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$hdl = $title6.$hdl;
	$a7 = 0;
	}
else
	{
	$hdl = "";
	}
$title8 = '<h1 class = "titulo2">Glicemia en ayunas</h1>';
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_niveles WHERE id_niveles  = glicemia), glicemia_res, glicemia_obs FROM gs_lab_paraclinicos WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_glicemia = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_glicemia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_glicemia = false;
          $ds_glicemia_erro = $this->Db->ErrorMsg();
      } 
;
$info_basica = $ds_glicemia ;
$headers_info = array("Glicemia en ayunas", "Resultados", "Observaciones");
$ancho[0] = 20;
$ancho[1] = 40;
$ancho[2] = 40;
$titulo = "";
if(!empty($ds_glicemia[0][0]))	{
	$glicemia = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
	$glicemia = $title8.$glicemia;
	$a8 = 0;
	}
else
	{
	$glicemia = "";
	}

$imprime = $a1*$a2*$a3*$a4*$a5*$a6*$a7*$a8;

if($imprime == 0)
	{
	$title = '<h1 class = "titulo2">EXÁMENES PARACLINICOS REALIZADOS</h1>';
	$lab_paraclinicos = $title.$audiometria.$visiometria.$hemoglobina.$hematocrito.$colesterol.$trigliceridos.$hdl.$glicemia;
	}
else
	{
	$lab_paraclinicos = "";
	}

return $lab_paraclinicos;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_RECOMEN_OCUPACI($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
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
	$rec_fumar = '<tr><td>'.'  Dejar de fumar. '.$ds_rec_habitos[0][1].'</td></tr>';
	$rf=0;
	}
else{
	$rec_fumar = "";
	}
if($ds_rec_habitos[0][2] == 1)
	{
	$rec_habitos = '<tr><td>'.'  Habitos saludables. '.$ds_rec_habitos[0][3].'</td></tr>';
	$rh=0;
	}
else{
	$rec_habitos = "";
	}
if($ds_rec_habitos[0][4] == 1)
	{
	$rec_muscular = '<tr><td>'.'  Fortelecimiento muscular. '.$ds_rec_habitos[0][5].'</td></tr>';
	$rm=0;
	}
else{
	$rec_muscular = "";
	}
if($ds_rec_habitos[0][6] == 1)
	{
	$rec_peso = '<tr><td>'.'  Control de peso. '.$ds_rec_habitos[0][7].'</td></tr>';
	$rp=0;
	}
else{
	$rec_peso = "";
	}
if($ds_rec_habitos[0][8] == 1)
	{
	$rec_actividad = '<tr><td>'.'  Actividad física aeróbica. '.$ds_rec_habitos[0][9].'</td></tr>';
	$ra=0;
	}
else{
	$rec_actividad = "";
	}
if($ds_rec_habitos[0][10] == 1)
	{
	$rec_deporte = '<tr><td>'.'  Hacer deporte. '.$ds_rec_habitos[0][11].'</td></tr>';
	$rd=0;
	}
else
	$rec_deporte = "";
if($ds_rec_habitos[0][12] == 1)
	{
	$rec_alcohol = '<tr><td>'.'  Dejar o reducir bebidas alcoholicas. '.$ds_rec_habitos[0][13].'</td></tr>';
	$ral=0;
	}
else{
	$rec_alcohol = "";
	}
if($ds_rec_habitos[0][14] == 1)
	{
	$rec_dieta = '<tr><td>'.'  Dieta balanceada. '.$ds_rec_habitos[0][15].'</td></tr>';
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
$rec_subtitulo = '<tr><td class = "titulo2">Hábitos y Estilos de Vida Saludables:</td></tr>';
$rec_estilo =$rec_subtitulo.$rec_fumar.$rec_habitos.$rec_muscular.$rec_peso.$rec_actividad.$rec_deporte.$rec_acohol.$rec_dieta;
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
	$rec_manejo = '<tr><td>'.'  Continuar manejo médico. '.$ds_rec_medicas[0][1].'</td></tr>';
	$rm1=0;
	}
else
	$rec_manejo = "";
if($ds_rec_medicas[0][2] == 1)
	{
	$rec_arp = '<tr><td>'.'  Seguimiento caso por ARL. '.$ds_rec_medicas[0][3].'</td></tr>';
	$rm2=0;
	}
else
	$rec_arp = "";
if($ds_rec_medicas[0][4] == 1)
	{
	$rec_eps = '<tr><td>'.'  Remisión a EPS. '.$ds_rec_medicas[0][5].'</td></tr>';
	$rm3=0;
	}
else
	$rec_eps = "";
if($ds_rec_medicas[0][6] == 1)
	{
	$rec_medias = '<tr><td>'.'  Usar medias antivárices. '.$ds_rec_medicas[0][7].'</td></tr>';
	$rm4=0;
	}
else
	$rec_medias = "";
if($ds_rec_medicas[0][8] == 1)
	{
	$rec_gafas = '<tr><td>'.'  Gafas de seguridad formuladas. '.$ds_rec_medicas[0][9].'</td></tr>';
	$rm5=0;
	}
else
	$rec_gafas = "";
if($ds_rec_medicas[0][10] == 1)
	{
	$rec_visual = '<tr><td>'.'  Usar corrección visual. '.$ds_rec_medicas[0][11].'</td></tr>';
	$rm6=0;
	}
else
	$rec_visual = "";
if($ds_rec_medicas[0][12] == 1)
	{
	$rec_vcontrol = '<tr><td>'.'  Examen visual de control en un año. '.$ds_rec_medicas[0][13].'</td></tr>';
	$rm7=0;
	}
else
	$rec_vcontrol = "";
if($ds_rec_medicas[0][14] == 1)
	{
	$rec_audio = '<tr><td>'.'  Audiometría de control en un año. '.$ds_rec_medicas[0][15].'</td></tr>';
	$rm8=0;
	}
else
	{
	$rec_audio = "";
	}
if($ds_rec_medicas[0][16] == 1)
	{
	$rec_espiro = '<tr><td>'.'  Espriometría de control en un año. '.$ds_rec_medicas[0][17].'</td></tr>';
	$rm9=0;
	}
else
	{
	$rec_espiro = "";
	}
if($ds_rec_medicas[0][18] == 1)
	{
	$rec_especialista = '<tr><td>'.'  Remisión a Especialista. '.$ds_rec_medicas[0][19].'</td></tr>';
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
$rec_subt_rm = '<tr><td class = "titulo2">Recomendaciones médicas:</td></tr>';
$rec_medicas=$rec_subt_rm.$rec_manejo.$rec_arp.$rec_eps.$rec_medias.$rec_gafas.$rec_visual.$rec_vcontrol.$rec_audio.$rec_espiro.$rec_especialista;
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
	$rec_epp = '<tr><td>'.'  Uso de EPP. '.$ds_rec_ocupacionales[0][1].'</td></tr>';
	$ro1=0;
	}
else
	$rec_epp = "";
if($ds_rec_ocupacionales[0][2] == 1)
	{
	$rec_svevisual = '<tr><td>'.'  SVE visual. '.$ds_rec_ocupacionales[0][3].'</td></tr>';
	$ro2=0;
	}
else
	$rec_svevisual = "";
if($ds_rec_ocupacionales[0][4] == 1)
	{
	$rec_svecardio = '<tr><td>'.'  SVE Cardiovascular. '.$ds_rec_ocupacionales[0][5].'</td></tr>';
	$ro3=0;
	}
else
	$rec_svecardio = "";
if($ds_rec_ocupacionales[0][6] == 1)
	{
	$rec_pausa = '<tr><td>'.'  Pausas activas e higiene postural. '.$ds_rec_ocupacionales[0][7].'</td></tr>';
	$ro4=0;
	}
else
	$rec_pausa = "";
if($ds_rec_ocupacionales[0][8] == 1)
	{
	$rec_sveosteo = '<tr><td>'.'  SVE Osteomuscular. '.$ds_rec_ocupacionales[0][9].'</td></tr>';
	$ro5=0;
	}
else
	$rec_sveosteo = "";
if($ds_rec_ocupacionales[0][10] == 1)
	{
	$rec_dobleaudio = '<tr><td>'.'  Doble protección auditiva. '.$ds_rec_ocupacionales[0][11].'</td></tr>';
	$ro6=0;
	}
else
	$rec_dobleaudio = "";
if($ds_rec_ocupacionales[0][12] == 1)
	{
	$rec_pesomayor = '<tr><td>'.'  No levantar peso mayor de. '.$ds_rec_ocupacionales[0][13].'</td></tr>';
	$ro7=0;
	}
else
	$rec_pesomayor = "";
if($ds_rec_ocupacionales[0][14] == 1)
	{
	$rec_capacitacion = '<tr><td>'.'  Capacitación. '.$ds_rec_ocupacionales[0][15].'</td></tr>';
	$ro8=0;
	}
else
	{
	$rec_capacitacion = "";
	}
if($ds_rec_ocupacionales[0][16] == 1)
	{
	$rec_puesto = '<tr><td>'.'  Revisión puesto de trabajo. '.$ds_rec_ocupacionales[0][17].'</td></tr>';
	$ro9=0;
	}
else
	{
	$rec_puesto = "";
	}
if($ds_rec_ocupacionales[0][18] == 1)
	{
	$rec_reubicacion = '<tr><td>'.'  Reubicación. '.$ds_rec_ocupacionales[0][19].'</td></tr>';
	$ro10=0;
	}
else
	{
	$rec_reubicacion = "";
	}
if($ds_rec_ocupacionales[0][20] == 1)
	{
	$rec_sveaudio = '<tr><td>'.'  SVE Auditivo. '.$ds_rec_ocupacionales[0][21].'</td></tr>';
	$ro11=0;
	}
else
	{
	$rec_sveaudio = "";
	}
if($ds_rec_ocupacionales[0][22] == 1)
	{
	$rec_otros = '<tr><td>'.'  Otras. '.$ds_rec_ocupacionales[0][23].'</td></tr>';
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
$rec_subt_ro = '<tr><td class = "titulo2">Recomendaciones ocupacionales:</td></tr>';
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
	$titu_observa = '<tr><td class = "titulo2">Observaciones y Recomendaciones Adicionales</td></tr>';
	$rec_observaciones  = $titu_observa.'<tr><td>'.$ds_observaciones[0][0].'</td></tr>';
	}
else
	{
	$rec_observaciones = "";
	}
$imprime_titulo = $re*$rmx*$ro;
if($imprime_titulo == 0)
	{
$table_title = '<h1 class = "titulo1" valign = "middle">RECOMENDACIONES MEDICO OCUPACIONALES</h1>';
$rec_tabla = $table_title.'<table>'.$rec_estilo.$rec_medicas.$rec_ocupacionales.$rec_observaciones.'</table>';
	}
else
	{
	$rec_tabla = "";
	}
return $rec_tabla;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function LAB_RIESGOS_LABORAL($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
$title = '<h1 class = "titulo2">RIESGOS DEL PUESTO DE TRABAJO</h1>';
$seleccionados = array();
$selected = array();
$encabezado = array();
$title1 = '<h1 class = "titulo2">Riesgos Físicos</h1>';
 
      $nm_select = "SELECT fisicos, observaciones_fisicos FROM gs_consulta_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_riesgo_fisico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_riesgo_fisico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_riesgo_fisico = false;
          $ds_riesgo_fisico_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_riesgo_fisico[0][0]))	{
	$seleccionados = $ds_riesgo_fisico[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rf = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rf = false;
          $ds_rf_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_rf[0][0];
		$encabezado[$t] = $ds_rf[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$ancho[3] = 20;
	$ancho[4] = 20;
	$titulo = "";
	$info_fisico = $this->CHECK_SELECCION($titulo,$encabezado,$selected,4,$ancho);
	$info_fisico = $title1.$info_fisico;
}
else
{
	$info_fisico = "";
}
if(!empty($ds_riesgo_fisico[0][1]))
	{
	$obs_info[0][0] = $ds_riesgo_fisico[0][1];
	$header_info = array("Observaciones");
	$ancho[0] = 100;

	$titulo = "";
	$obs_fisico = $this->ORGANIZA_DATOS($titulo,$header_info,$obs_info,1,$ancho);
	}
else
	{
	$obs_fisico = "";
	}
$seleccionados = array();
$selected = array();
$encabezado = array();
$title2 = '<h1 class = "titulo2">Riesgos Biológicos</h1>';
 
      $nm_select = "SELECT biologicos, observaciones_biologicos FROM gs_consulta_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_riesgo_biologico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_riesgo_biologico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_riesgo_biologico = false;
          $ds_riesgo_biologico_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_riesgo_biologico[0][0]))	{
	$seleccionados = $ds_riesgo_biologico[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rb = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rb[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rb = false;
          $ds_rb_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_rb[0][0];
		$encabezado[$t] = $ds_rb[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$ancho[3] = 20;
	$ancho[4] = 20;
	$titulo = "";
	$info_biologico = $this->CHECK_SELECCION($titulo,$encabezado,$selected,4,$ancho);
	$info_biologico = $title2.$info_biologico;
}
else
{
	$info_biologico = "";
}
if(!empty($ds_riesgo_biologico[0][1]))
	{
	$obs_info[0][0] = $ds_riesgo_biologico[0][1];
	$header_info = array("Observaciones");
	$ancho[0] = 100;

	$titulo = "";
	$obs_biologico = $this->ORGANIZA_DATOS($titulo,$header_info,$obs_info,1,$ancho);
	}
else
	{
	$obs_biologico = "";
	}
$seleccionados = array();
$selected = array();
$encabezado = array();
$title3 = '<h1 class = "titulo2">Riesgos Biomecánicos</h1>';
 
      $nm_select = "SELECT biomecanicos, observaciones_biomecanicos FROM gs_consulta_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_riesgo_biomecanico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_riesgo_biomecanico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_riesgo_biomecanico = false;
          $ds_riesgo_biomecanico_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_riesgo_biomecanico[0][0]))	{
	$seleccionados = $ds_riesgo_biomecanico[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rbm = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rbm[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rbm = false;
          $ds_rbm_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_rbm[0][0];
		$encabezado[$t] = $ds_rbm[0][0]; 
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$ancho[3] = 20;
	$ancho[4] = 20;
	$titulo = "";
	$info_biomecanico = $this->CHECK_SELECCION($titulo,$encabezado,$selected,4,$ancho);
	$info_biomecanico = $title3.$info_biomecanico;
}
else
{
	$info_biomecanico = "";
}
if(!empty($ds_riesgo_biomecanico[0][1]))
	{
	$obs_info[0][0] = $ds_riesgo_biomecanico[0][1];
	$header_info = array("Observaciones");
	$ancho[0] = 100;

	$titulo = "";
	$obs_biomecanico = $this->ORGANIZA_DATOS($titulo,$header_info,$obs_info,1,$ancho);
	}
else
	{
	$obs_biomecanico = "";
	}
$seleccionados = array();
$selected = array();
$encabezado = array();
$title4 = '<h1 class = "titulo2">Riesgos Químicos</h1>';
 
      $nm_select = "SELECT quimicos, observaciones_quimicos FROM gs_consulta_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_riesgo_quimico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_riesgo_quimico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_riesgo_quimico = false;
          $ds_riesgo_quimico_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_riesgo_quimico[0][0]))	{
	$seleccionados = $ds_riesgo_quimico[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rq = false;
          $ds_rq_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_rq[0][0];
		$encabezado[$t] = $ds_rq[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$ancho[3] = 20;
	$ancho[4] = 20;
	$titulo = "";
	$info_quimico = $this->CHECK_SELECCION($titulo,$encabezado,$selected,4,$ancho);
	$info_quimico = $title4.$info_quimico;
}
else
{
	$info_quimico = "";
}
if(!empty($ds_riesgo_quimico[0][1]))
	{
	$obs_info[0][0] = $ds_riesgo_quimico[0][1];
	$header_info = array("Observaciones");
	$ancho[0] = 100;

	$titulo = "";
	$obs_quimico = $this->ORGANIZA_DATOS($titulo,$header_info,$obs_info,1,$ancho);
	}
else
	{
	$obs_quimico = "";
	}
$seleccionados = array();
$selected = array();
$encabezado = array();
$title5 = '<h1 class = "titulo2">Riesgos Psicosocialess</h1>';
 
      $nm_select = "SELECT psicosociales, observaciones_psicosocial FROM gs_consulta_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_riesgo_psico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_riesgo_psico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_riesgo_psico = false;
          $ds_riesgo_psico_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_riesgo_psico[0][0]))	{
	$seleccionados = $ds_riesgo_psico[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rp = false;
          $ds_rp_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_rp[0][0];
		$encabezado[$t] = $ds_rp[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$ancho[3] = 20;
	$ancho[4] = 20;
	$titulo = "";
	$info_psicosociales = $this->CHECK_SELECCION($titulo,$encabezado,$selected,4,$ancho);
	$info_psicosociales = $title5.$info_psicosociales;
}
else
{
	$info_psicosociales = "";
}
if(!empty($ds_riesgo_psico[0][1]))
	{
	$obs_info[0][0] = $ds_riesgo_psico[0][1];
	$header_info = array("Observaciones");
	$ancho[0] = 100;

	$titulo = "";
	$obs_psicosocial = $this->ORGANIZA_DATOS($titulo,$header_info,$obs_info,1,$ancho);
	}
else
	{
	$obs_psicosocial = "";
	}



$riesgo_laboral = $title.$info_fisico.$obs_fisico.$info_biologico.$obs_biologico.$info_biomecanico.$obs_biomecanico.$info_quimico.$obs_quimico.$info_psicosociales.$obs_psicosocial; 

return $riesgo_laboral;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function MONITOREO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';


$title1 = '<h1 class = "titulo2">RESULTADOS DE MONITOREO AMBIENTAL Y BIOLÓGICO</h1>';
 
      $nm_select = "SELECT `monitoreo` FROM `gs_consulta_laboral` WHERE consulta = '$in_consulta' AND control = '$in_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $resultados = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $resultados[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $resultados = false;
          $resultados_erro = $this->Db->ErrorMsg();
      } 
;
if(($resultados[0][0] != ''))
{
	$info_basica = $resultados ;
	$headers_info = array("RESULTADOS DE MONITOREO AMBIENTAL Y BIOLÓGICO");
	$ancho[0] = 100;
	$titulo = "";
	$result = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$resultados = $result.'<br><br>';
}
else
{
	$resultados = $title1."No definidos".'<br><br>';
}

return $resultados;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function NOTA_ACLARATORIA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';


$title1 = '<h1 class = "titulo2">NOTA ACLARATORIA</h1>';
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT nota, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20) FROM gs_nota_aclaratoria WHERE consulta = '$in_consulta' AND control = '$in_control'"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT nota, convert(char(23),fecha,121) FROM gs_nota_aclaratoria WHERE consulta = '$in_consulta' AND control = '$in_control'"; 
      }
      else
      { 
          $nm_select = "SELECT nota, fecha FROM gs_nota_aclaratoria WHERE consulta = '$in_consulta' AND control = '$in_control'"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $resultados = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $resultados[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $resultados = false;
          $resultados_erro = $this->Db->ErrorMsg();
      } 
;
if($resultados[0][0] != '')
{
	
	$info_basica = $resultados ;
	$headers_info = array("NOTA ACLARATORIA");
	$ancho[0] = 100;
	$titulo = "";
	$result = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$resultados = $result.'<br><br>';
}
else
{
	$resultados = ''.'<br><br>';;
}

return $resultados;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function NOTA_OPERATORIA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  



$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function NP_HISTORIA_PERSONAL($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$titulo1 = '<h2 class = "titulo2">'."HISTORIA PERSONAL Y SOCIAL".'</h2>';
 
      $nm_select = "SELECT `experiencias_estudios` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_experiencias = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_experiencias[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_experiencias = false;
          $ds_experiencias_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_experiencias[0][0]))
{
	$info_basica = $ds_experiencias ;
	$headers_info = array("Experiencias durante los estudios (recurso y apoyo, problemas de conducta, indisciplina):");
	$ancho[0] = 100;
	$titulo = "";
	$experiencia = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$experiencia_cons = $experiencia;
}
else
{
	$experiencia_cons = "";
}

 
      $nm_select = "SELECT `problemas_afectivos` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_problemas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_problemas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_problemas = false;
          $ds_problemas_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_problemas[0][0]))
{
	$info_basica = $ds_problemas ;
	$headers_info = array("Problemas afectivos o conducta durante su niñez:");
	$ancho[0] = 100;
	$titulo = "";
	$problemas = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$problemas_cons = $problemas;
}
else
{
	$problemas_cons = "";
}

 
      $nm_select = "SELECT `particularidades` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_particularidades = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_particularidades[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_particularidades = false;
          $ds_particularidades_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_particularidades[0][0]))
{
	$info_basica = $ds_particularidades ;
	$headers_info = array("Particularidades de la adolescencia:");
	$ancho[0] = 100;
	$titulo = "";
	$particularidades = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$particularidades_cons = $particularidades;
}
else
{
	$particularidades_cons = "";
}

 
      $nm_select = "SELECT  `problemas_legales` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_legales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_legales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_legales = false;
          $ds_legales_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_legales[0][0]))
{
	$info_basica = $ds_legales ;
	$headers_info = array("Problemas legales: ");
	$ancho[0] = 100;
	$titulo = "";
	$legales = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$legales_cons = $legales;
}
else
{
	$legales_cons = "";
}

 
      $nm_select = "SELECT  `habitos_intereses` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_habitos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_habitos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_habitos = false;
          $ds_habitos_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_habitos[0][0]))
{
	$info_basica = $ds_habitos ;
	$headers_info = array("Hábitos e intereses (consumo de alcohol, drogas, etc.):");
	$ancho[0] = 100;
	$titulo = "";
	$habitos = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$habitos_cons = $habitos;
}
else
{
	$habitos_cons = "";
}

 
      $nm_select = "SELECT `eleccion_profesion` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_eleccion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_eleccion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_eleccion = false;
          $ds_eleccion_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_eleccion[0][0]))
{
	$info_basica = $ds_eleccion ;
	$headers_info = array("Elección de profesión u Oficio (libre, influenciado o forzado):");
	$ancho[0] = 100;
	$titulo = "";
	$eleccion = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$eleccion_cons = $eleccion;
}
else
{
	$eleccion_cons = "";
}

 
      $nm_select = "SELECT  `ambiente_social` FROM `gs_np_personalysocial` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ambiente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ambiente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ambiente = false;
          $ds_ambiente_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_ambiente[0][0]))
{
	$info_basica = $ds_ambiente ;
	$headers_info = array("Ambiente social Actual Trabajo (actual y anteriores):");
	$ancho[0] = 100;
	$titulo = "";
	$ambiente = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$ambiente_cons = $ambiente;
}
else
{
	$ambiente_cons = "";
}

$historia = $titulo1.$experiencia_cons.$problemas_cons.$particularidades_cons.$legales_cons.$habitos_cons.$eleccion_cons.$ambiente_cons;

return $historia;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function NP_PROBLEMA_ACTUAL($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
$titulo1 = '<h2 class = "titulo2">'."PROBLEMA ACTUAL".'</h2>';
 
      $nm_select = "SELECT `np_inicio_curso` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_inicio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_inicio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_inicio = false;
          $ds_inicio_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_inicio[0][0]))
{
	$info_basica = $ds_inicio ;
	$headers_info = array("Inicio y Curso (síntomas):");
	$ancho[0] = 100;
	$titulo = "";
	$inicio = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$inicio_cons = $inicio;
}
else
{
	$inicio_cons = "";
}
 
      $nm_select = "SELECT `np_episodios` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_episodios = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_episodios[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_episodios = false;
          $ds_episodios_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_episodios[0][0]))
{
	$info_basica = $ds_episodios ;
	$headers_info = array("Episodios previos (inicio y curso síntomas):");
	$ancho[0] = 100;
	$titulo = "";
	$episodios = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$episodios_act = $episodios;
}
else
{
	$episodios_act = "";
}

 
      $nm_select = "SELECT `np_factores` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factores = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factores[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factores = false;
          $ds_factores_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_factores[0][0]))
{
	$info_basica = $ds_factores ;
	$headers_info = array("Factores desencadenantes del problema Actual (agravantes y repercusión en su vida social, riesgos para sí o los demás):");
	$ancho[0] = 100;
	$titulo = "";
	$factores = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$factores_act = $factores;
}
else
{
	$factores_act = "";
}

 
      $nm_select = "SELECT `fecha`, `tratamiento` FROM `gs_np_tratamientos` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tratamiento = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tratamiento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tratamiento = false;
          $ds_tratamiento_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_tratamiento ))
	$tratamientos = "";
else
{
	$titulo = "Últimos Tratamientos Recibidos (físicos y psicológicos):";
	$encabezado = array("Fecha","Tratamiento");
	$ancho = array(30,70);
	$tratamientos = $this->TABLA($titulo,$encabezado,$ds_tratamiento ,$ancho);
}

 
      $nm_select = "SELECT `np_personalidad` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_personalidad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_personalidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_personalidad = false;
          $ds_personalidad_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_personalidad[0][0]))
{
	$info_basica = $ds_personalidad ;
	$headers_info = array("¿Cómo podría describir su personalidad?");
	$ancho[0] = 100;
	$titulo = "";
	$personalidad = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$personalidad_act = $personalidad;
}
else
{
	$personalidad_act = "";
}

 
      $nm_select = "SELECT `np_filosofia` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_filosofia = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_filosofia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_filosofia = false;
          $ds_filosofia_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_filosofia[0][0]))
{
	$info_basica = $ds_filosofia ;
	$headers_info = array("¿Cuál es su filosofía de vida?");
	$ancho[0] = 100;
	$titulo = "";
	$filosofia = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$filosofia_act = $filosofia;
}
else
{
	$filosofia_act = "";
}


$problema_actual = $titulo1.$inicio_cons.$episodios_act.$factores_act.$tratamientos.$personalidad_act.$filosofia_act;
return $problema_actual;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function NP_SUMARIO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
$titulo1 = '<h2 class = "titulo2">'."SUMARIO DIAGNÓSTICO - RESULTADOS DE EXAMEN - TRATAMIENTO Y EVOLUCIÓN".'</h2>';
 
      $nm_select = "SELECT `signos_sintomas`, `patologias_sindromes`, `trastornos`, `afectacion` FROM `gs_np_diagnostico` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_diagnostico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_diagnostico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_diagnostico = false;
          $ds_diagnostico_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_diagnostico ))
	$diagnosticos = "";
else
{
	$titulo = "SUMARIO DIAGNOSTICO";
	$encabezado = array("Signos y Síntomas", "Patologías y Síndromes", "Trastornos", "Nivel de Afectación (Leve,Moderado,Grave)");
	$ancho = array(25,25,25,25);
	$diagnosticos = $this->TABLA($titulo,$encabezado,$ds_diagnostico ,$ancho);
}

 
      $nm_select = "SELECT `aproximacion_dx` FROM `gs_np_sumario` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aproximacion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aproximacion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aproximacion = false;
          $ds_aproximacion_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_aproximacion[0][0]))
{
	$info_basica = $ds_aproximacion ;
	$headers_info = array("Aproximación diagnostica:");
	$ancho[0] = 100;
	$titulo = "";
	$aproximacion = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$aproximacion_cons = $aproximacion;
}
else
{
	$aproximacion_cons = "";
}

 
      $nm_select = "SELECT `conclusion_dx` FROM `gs_np_sumario` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_conclusion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_conclusion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_conclusion = false;
          $ds_conclusion_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_conclusion[0][0]))
{
	$info_basica = $ds_conclusion ;
	$headers_info = array("Conclusión diagnostica:");
	$ancho[0] = 100;
	$titulo = "";
	$conclusion = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$conclusion_cons = $conclusion;
}
else
{
	$conclusion_cons = "";
}

 
      $nm_select = "SELECT  `sintesis_encontrado` FROM `gs_np_sumario` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sintesis = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_sintesis[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sintesis = false;
          $ds_sintesis_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_sintesis[0][0]))
{
	$info_basica = $ds_sintesis ;
	$headers_info = array("Síntesis de lo encontrado:");
	$ancho[0] = 100;
	$titulo = "";
	$sintesis = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$sintesis_cons = $sintesis;
}
else
{
	$sintesis_cons = "";
}

 
      $nm_select = "SELECT `baterias`, `resultado` FROM `gs_np_baterias` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_bate = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_bate[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_bate = false;
          $ds_bate_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_bate ))
	$bates = "";
else
{
	$titulo = "EVALUACIÓN PSICOLÓGICA - BATERÍAS APLICADAS:";
	$encabezado = array("Batería","Resultado");
	$ancho = array(50,50);
	$bates = $this->TABLA($titulo,$encabezado,$ds_bate ,$ancho);
}

 
      $nm_select = "SELECT `sintesis_baterias` FROM `gs_np_sumario` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_baterias = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_baterias[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_baterias = false;
          $ds_baterias_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_baterias[0][0]))
{
	$info_basica = $ds_baterias ;
	$headers_info = array("Síntesis de los hallazgos de las baterías:");
	$ancho[0] = 100;
	$titulo = "";
	$baterias = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$baterias_cons = $baterias;
}
else
{
	$baterias_cons = "";
}

 
      $nm_select = "SELECT `tratamiento` FROM `gs_np_sumario` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tratamiento = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tratamiento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tratamiento = false;
          $ds_tratamiento_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_tratamiento[0][0]))
{
	$info_basica = $ds_tratamiento ;
	$headers_info = array("Programa de Tratamiento Propuesto:");
	$ancho[0] = 100;
	$titulo = "";
	$tratamiento = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$tratamiento_cons = $tratamiento;
}
else
{
	$tratamiento_cons = "";
}

$sumario = $titulo1.$diagnosticos.$aproximacion_cons.$conclusion_cons.$sintesis_cons.$bates.$baterias_cons.$tratamiento_cons;

return $sumario;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function OPT_CONSULTA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$check_table = 'gs_consulta_oftalmologia';    
$check_where = "consulta = '$in_consulta' AND control = '$in_control'"; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dataset = false;
          $dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $dataset )
{
}
elseif ($dataset->EOF)
{
	$optometria = "";
}
else
{
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT `rx_uso_od_esf`, `rx_uso_od_cil`, `rx_uso_od_eje`, `rx_uso_od_av`, `rx_uso_od_add`, `rx_uso_od_av1`, `rx_uso_oi_esf`, `rx_uso_oi_cil`, `rx_uso_oi_eje`, `rx_uso_oi_av`, `rx_uso_oi_add`, `rx_uso_oi_av1`, `rx_uso_od_tipo_lente`, `rx_uso_oi_tipo_lente`, `rx_uso_observaciones`, `av_sinrx_od_vl`, `av_sinrx_od_vp`, `av_sinrx_od_ph`, `av_sinrx_od_examen_externo`, `av_sinrx_oi_vl`, `av_sinrx_oi_vp`, `av_sinrx_oi_ph`, `av_sinrx_oi_examen_externo`, `av_sinrx_observaciones`, `moti_ocular_ct_vl`, `moti_ocular_ct_vp`, `moti_ocular_ppc_or`, `moti_ocular_ppc_fr`, `moti_ocular_ppc_luz`, `ducciones_od`, `ducciones_oi`, `versiones`, `queratometria_od`, `queratometria_oi`, `oftalmoscopia_od`, `oftalmoscopia_oi`, `refraccion_od_esf`, `refraccion_od_cil`, `refraccion_od_eje`, `refraccion_oi_eje`, `refraccion_od_av`, `refraccion_od_estatica`, `refraccion_oi_esf`, `refraccion_oi_cil`, `refraccion_oi_av`, `refraccion_oi_estatica`, `test_color`, `esteropsis`, `ojo_dominante`, `rx_final_od_esf`, `rx_final_od_cil`, `rx_final_od_av`, `rx_final_od_add`, `rx_final_od_eje`, `rx_final_od_av1`, `rx_final_oi_esf`, `rx_final_oi_cil`, `rx_final_oi_av`, `rx_final_oi_add`, `rx_final_oi_eje`, `rx_final_oi_av1`, `dp_od`, `dp_oi`, `rx_lc_od_tipolente`, `rx_lc_oi_tipolente`, `rx_lc_od_esf`, `rx_lc_od_cil`, `rx_lc_od_eje`, `rx_lc_oi_esf`, `rx_lc_oi_cil`, `rx_lc_oi_eje`, `str_replace (convert(char(10),fecha_control,102), '.', '-') + ' ' + convert(char(8),fecha_control,20)`, `observaciones`, `recomendaciones` FROM `gs_consulta_oftalmologia` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT `rx_uso_od_esf`, `rx_uso_od_cil`, `rx_uso_od_eje`, `rx_uso_od_av`, `rx_uso_od_add`, `rx_uso_od_av1`, `rx_uso_oi_esf`, `rx_uso_oi_cil`, `rx_uso_oi_eje`, `rx_uso_oi_av`, `rx_uso_oi_add`, `rx_uso_oi_av1`, `rx_uso_od_tipo_lente`, `rx_uso_oi_tipo_lente`, `rx_uso_observaciones`, `av_sinrx_od_vl`, `av_sinrx_od_vp`, `av_sinrx_od_ph`, `av_sinrx_od_examen_externo`, `av_sinrx_oi_vl`, `av_sinrx_oi_vp`, `av_sinrx_oi_ph`, `av_sinrx_oi_examen_externo`, `av_sinrx_observaciones`, `moti_ocular_ct_vl`, `moti_ocular_ct_vp`, `moti_ocular_ppc_or`, `moti_ocular_ppc_fr`, `moti_ocular_ppc_luz`, `ducciones_od`, `ducciones_oi`, `versiones`, `queratometria_od`, `queratometria_oi`, `oftalmoscopia_od`, `oftalmoscopia_oi`, `refraccion_od_esf`, `refraccion_od_cil`, `refraccion_od_eje`, `refraccion_oi_eje`, `refraccion_od_av`, `refraccion_od_estatica`, `refraccion_oi_esf`, `refraccion_oi_cil`, `refraccion_oi_av`, `refraccion_oi_estatica`, `test_color`, `esteropsis`, `ojo_dominante`, `rx_final_od_esf`, `rx_final_od_cil`, `rx_final_od_av`, `rx_final_od_add`, `rx_final_od_eje`, `rx_final_od_av1`, `rx_final_oi_esf`, `rx_final_oi_cil`, `rx_final_oi_av`, `rx_final_oi_add`, `rx_final_oi_eje`, `rx_final_oi_av1`, `dp_od`, `dp_oi`, `rx_lc_od_tipolente`, `rx_lc_oi_tipolente`, `rx_lc_od_esf`, `rx_lc_od_cil`, `rx_lc_od_eje`, `rx_lc_oi_esf`, `rx_lc_oi_cil`, `rx_lc_oi_eje`, `convert(char(23),fecha_control,121)`, `observaciones`, `recomendaciones` FROM `gs_consulta_oftalmologia` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT `rx_uso_od_esf`, `rx_uso_od_cil`, `rx_uso_od_eje`, `rx_uso_od_av`, `rx_uso_od_add`, `rx_uso_od_av1`, `rx_uso_oi_esf`, `rx_uso_oi_cil`, `rx_uso_oi_eje`, `rx_uso_oi_av`, `rx_uso_oi_add`, `rx_uso_oi_av1`, `rx_uso_od_tipo_lente`, `rx_uso_oi_tipo_lente`, `rx_uso_observaciones`, `av_sinrx_od_vl`, `av_sinrx_od_vp`, `av_sinrx_od_ph`, `av_sinrx_od_examen_externo`, `av_sinrx_oi_vl`, `av_sinrx_oi_vp`, `av_sinrx_oi_ph`, `av_sinrx_oi_examen_externo`, `av_sinrx_observaciones`, `moti_ocular_ct_vl`, `moti_ocular_ct_vp`, `moti_ocular_ppc_or`, `moti_ocular_ppc_fr`, `moti_ocular_ppc_luz`, `ducciones_od`, `ducciones_oi`, `versiones`, `queratometria_od`, `queratometria_oi`, `oftalmoscopia_od`, `oftalmoscopia_oi`, `refraccion_od_esf`, `refraccion_od_cil`, `refraccion_od_eje`, `refraccion_oi_eje`, `refraccion_od_av`, `refraccion_od_estatica`, `refraccion_oi_esf`, `refraccion_oi_cil`, `refraccion_oi_av`, `refraccion_oi_estatica`, `test_color`, `esteropsis`, `ojo_dominante`, `rx_final_od_esf`, `rx_final_od_cil`, `rx_final_od_av`, `rx_final_od_add`, `rx_final_od_eje`, `rx_final_od_av1`, `rx_final_oi_esf`, `rx_final_oi_cil`, `rx_final_oi_av`, `rx_final_oi_add`, `rx_final_oi_eje`, `rx_final_oi_av1`, `dp_od`, `dp_oi`, `rx_lc_od_tipolente`, `rx_lc_oi_tipolente`, `rx_lc_od_esf`, `rx_lc_od_cil`, `rx_lc_od_eje`, `rx_lc_oi_esf`, `rx_lc_oi_cil`, `rx_lc_oi_eje`, `fecha_control`, `observaciones`, `recomendaciones` FROM `gs_consulta_oftalmologia` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_optometria = array();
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
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[36] = str_replace(',', '.', $SCrx->fields[36]);
                 $SCrx->fields[37] = str_replace(',', '.', $SCrx->fields[37]);
                 $SCrx->fields[38] = str_replace(',', '.', $SCrx->fields[38]);
                 $SCrx->fields[39] = str_replace(',', '.', $SCrx->fields[39]);
                 $SCrx->fields[40] = str_replace(',', '.', $SCrx->fields[40]);
                 $SCrx->fields[42] = str_replace(',', '.', $SCrx->fields[42]);
                 $SCrx->fields[43] = str_replace(',', '.', $SCrx->fields[43]);
                 $SCrx->fields[44] = str_replace(',', '.', $SCrx->fields[44]);
                 $SCrx->fields[46] = str_replace(',', '.', $SCrx->fields[46]);
                 $SCrx->fields[47] = str_replace(',', '.', $SCrx->fields[47]);
                 $SCrx->fields[48] = str_replace(',', '.', $SCrx->fields[48]);
                 $SCrx->fields[49] = str_replace(',', '.', $SCrx->fields[49]);
                 $SCrx->fields[50] = str_replace(',', '.', $SCrx->fields[50]);
                 $SCrx->fields[51] = str_replace(',', '.', $SCrx->fields[51]);
                 $SCrx->fields[52] = str_replace(',', '.', $SCrx->fields[52]);
                 $SCrx->fields[53] = str_replace(',', '.', $SCrx->fields[53]);
                 $SCrx->fields[54] = str_replace(',', '.', $SCrx->fields[54]);
                 $SCrx->fields[55] = str_replace(',', '.', $SCrx->fields[55]);
                 $SCrx->fields[56] = str_replace(',', '.', $SCrx->fields[56]);
                 $SCrx->fields[57] = str_replace(',', '.', $SCrx->fields[57]);
                 $SCrx->fields[58] = str_replace(',', '.', $SCrx->fields[58]);
                 $SCrx->fields[59] = str_replace(',', '.', $SCrx->fields[59]);
                 $SCrx->fields[60] = str_replace(',', '.', $SCrx->fields[60]);
                 $SCrx->fields[61] = str_replace(',', '.', $SCrx->fields[61]);
                 $SCrx->fields[62] = str_replace(',', '.', $SCrx->fields[62]);
                 $SCrx->fields[65] = str_replace(',', '.', $SCrx->fields[65]);
                 $SCrx->fields[66] = str_replace(',', '.', $SCrx->fields[66]);
                 $SCrx->fields[67] = str_replace(',', '.', $SCrx->fields[67]);
                 $SCrx->fields[68] = str_replace(',', '.', $SCrx->fields[68]);
                 $SCrx->fields[69] = str_replace(',', '.', $SCrx->fields[69]);
                 $SCrx->fields[70] = str_replace(',', '.', $SCrx->fields[70]);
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
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[21] = (strpos(strtolower($SCrx->fields[21]), "e")) ? (float)$SCrx->fields[21] : $SCrx->fields[21];
                 $SCrx->fields[21] = (string)$SCrx->fields[21];
                 $SCrx->fields[36] = (strpos(strtolower($SCrx->fields[36]), "e")) ? (float)$SCrx->fields[36] : $SCrx->fields[36];
                 $SCrx->fields[36] = (string)$SCrx->fields[36];
                 $SCrx->fields[37] = (strpos(strtolower($SCrx->fields[37]), "e")) ? (float)$SCrx->fields[37] : $SCrx->fields[37];
                 $SCrx->fields[37] = (string)$SCrx->fields[37];
                 $SCrx->fields[38] = (strpos(strtolower($SCrx->fields[38]), "e")) ? (float)$SCrx->fields[38] : $SCrx->fields[38];
                 $SCrx->fields[38] = (string)$SCrx->fields[38];
                 $SCrx->fields[39] = (strpos(strtolower($SCrx->fields[39]), "e")) ? (float)$SCrx->fields[39] : $SCrx->fields[39];
                 $SCrx->fields[39] = (string)$SCrx->fields[39];
                 $SCrx->fields[40] = (strpos(strtolower($SCrx->fields[40]), "e")) ? (float)$SCrx->fields[40] : $SCrx->fields[40];
                 $SCrx->fields[40] = (string)$SCrx->fields[40];
                 $SCrx->fields[42] = (strpos(strtolower($SCrx->fields[42]), "e")) ? (float)$SCrx->fields[42] : $SCrx->fields[42];
                 $SCrx->fields[42] = (string)$SCrx->fields[42];
                 $SCrx->fields[43] = (strpos(strtolower($SCrx->fields[43]), "e")) ? (float)$SCrx->fields[43] : $SCrx->fields[43];
                 $SCrx->fields[43] = (string)$SCrx->fields[43];
                 $SCrx->fields[44] = (strpos(strtolower($SCrx->fields[44]), "e")) ? (float)$SCrx->fields[44] : $SCrx->fields[44];
                 $SCrx->fields[44] = (string)$SCrx->fields[44];
                 $SCrx->fields[46] = (strpos(strtolower($SCrx->fields[46]), "e")) ? (float)$SCrx->fields[46] : $SCrx->fields[46];
                 $SCrx->fields[46] = (string)$SCrx->fields[46];
                 $SCrx->fields[47] = (strpos(strtolower($SCrx->fields[47]), "e")) ? (float)$SCrx->fields[47] : $SCrx->fields[47];
                 $SCrx->fields[47] = (string)$SCrx->fields[47];
                 $SCrx->fields[48] = (strpos(strtolower($SCrx->fields[48]), "e")) ? (float)$SCrx->fields[48] : $SCrx->fields[48];
                 $SCrx->fields[48] = (string)$SCrx->fields[48];
                 $SCrx->fields[49] = (strpos(strtolower($SCrx->fields[49]), "e")) ? (float)$SCrx->fields[49] : $SCrx->fields[49];
                 $SCrx->fields[49] = (string)$SCrx->fields[49];
                 $SCrx->fields[50] = (strpos(strtolower($SCrx->fields[50]), "e")) ? (float)$SCrx->fields[50] : $SCrx->fields[50];
                 $SCrx->fields[50] = (string)$SCrx->fields[50];
                 $SCrx->fields[51] = (strpos(strtolower($SCrx->fields[51]), "e")) ? (float)$SCrx->fields[51] : $SCrx->fields[51];
                 $SCrx->fields[51] = (string)$SCrx->fields[51];
                 $SCrx->fields[52] = (strpos(strtolower($SCrx->fields[52]), "e")) ? (float)$SCrx->fields[52] : $SCrx->fields[52];
                 $SCrx->fields[52] = (string)$SCrx->fields[52];
                 $SCrx->fields[53] = (strpos(strtolower($SCrx->fields[53]), "e")) ? (float)$SCrx->fields[53] : $SCrx->fields[53];
                 $SCrx->fields[53] = (string)$SCrx->fields[53];
                 $SCrx->fields[54] = (strpos(strtolower($SCrx->fields[54]), "e")) ? (float)$SCrx->fields[54] : $SCrx->fields[54];
                 $SCrx->fields[54] = (string)$SCrx->fields[54];
                 $SCrx->fields[55] = (strpos(strtolower($SCrx->fields[55]), "e")) ? (float)$SCrx->fields[55] : $SCrx->fields[55];
                 $SCrx->fields[55] = (string)$SCrx->fields[55];
                 $SCrx->fields[56] = (strpos(strtolower($SCrx->fields[56]), "e")) ? (float)$SCrx->fields[56] : $SCrx->fields[56];
                 $SCrx->fields[56] = (string)$SCrx->fields[56];
                 $SCrx->fields[57] = (strpos(strtolower($SCrx->fields[57]), "e")) ? (float)$SCrx->fields[57] : $SCrx->fields[57];
                 $SCrx->fields[57] = (string)$SCrx->fields[57];
                 $SCrx->fields[58] = (strpos(strtolower($SCrx->fields[58]), "e")) ? (float)$SCrx->fields[58] : $SCrx->fields[58];
                 $SCrx->fields[58] = (string)$SCrx->fields[58];
                 $SCrx->fields[59] = (strpos(strtolower($SCrx->fields[59]), "e")) ? (float)$SCrx->fields[59] : $SCrx->fields[59];
                 $SCrx->fields[59] = (string)$SCrx->fields[59];
                 $SCrx->fields[60] = (strpos(strtolower($SCrx->fields[60]), "e")) ? (float)$SCrx->fields[60] : $SCrx->fields[60];
                 $SCrx->fields[60] = (string)$SCrx->fields[60];
                 $SCrx->fields[61] = (strpos(strtolower($SCrx->fields[61]), "e")) ? (float)$SCrx->fields[61] : $SCrx->fields[61];
                 $SCrx->fields[61] = (string)$SCrx->fields[61];
                 $SCrx->fields[62] = (strpos(strtolower($SCrx->fields[62]), "e")) ? (float)$SCrx->fields[62] : $SCrx->fields[62];
                 $SCrx->fields[62] = (string)$SCrx->fields[62];
                 $SCrx->fields[65] = (strpos(strtolower($SCrx->fields[65]), "e")) ? (float)$SCrx->fields[65] : $SCrx->fields[65];
                 $SCrx->fields[65] = (string)$SCrx->fields[65];
                 $SCrx->fields[66] = (strpos(strtolower($SCrx->fields[66]), "e")) ? (float)$SCrx->fields[66] : $SCrx->fields[66];
                 $SCrx->fields[66] = (string)$SCrx->fields[66];
                 $SCrx->fields[67] = (strpos(strtolower($SCrx->fields[67]), "e")) ? (float)$SCrx->fields[67] : $SCrx->fields[67];
                 $SCrx->fields[67] = (string)$SCrx->fields[67];
                 $SCrx->fields[68] = (strpos(strtolower($SCrx->fields[68]), "e")) ? (float)$SCrx->fields[68] : $SCrx->fields[68];
                 $SCrx->fields[68] = (string)$SCrx->fields[68];
                 $SCrx->fields[69] = (strpos(strtolower($SCrx->fields[69]), "e")) ? (float)$SCrx->fields[69] : $SCrx->fields[69];
                 $SCrx->fields[69] = (string)$SCrx->fields[69];
                 $SCrx->fields[70] = (strpos(strtolower($SCrx->fields[70]), "e")) ? (float)$SCrx->fields[70] : $SCrx->fields[70];
                 $SCrx->fields[70] = (string)$SCrx->fields[70];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_optometria[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_optometria = false;
          $ds_optometria_erro = $this->Db->ErrorMsg();
      } 
;


	if(!empty($ds_optometria[0][0])) $var_rx_uso_od_esf= $ds_optometria[0][0]; else $var_rx_uso_od_esf='';
	if(!empty($ds_optometria[0][1])) $var_rx_uso_od_cil= $ds_optometria[0][1]; else $var_rx_uso_od_cil='';
	if(!empty($ds_optometria[0][2])) $var_rx_uso_od_eje= $ds_optometria[0][2]; else $var_rx_uso_od_eje='';
	if(!empty($ds_optometria[0][3])) $var_rx_uso_od_av= $ds_optometria[0][3]; else $var_rx_uso_od_av='';
	if(!empty($ds_optometria[0][4])) $var_rx_uso_od_add= $ds_optometria[0][4]; else $var_rx_uso_od_add='';
	if(!empty($ds_optometria[0][5])) $var_rx_uso_od_av1= $ds_optometria[0][5]; else $var_rx_uso_od_av1='';
	if(!empty($ds_optometria[0][6])) $var_rx_uso_oi_esf= $ds_optometria[0][6]; else $var_rx_uso_oi_esf='';
	if(!empty($ds_optometria[0][7])) $var_rx_uso_oi_cil= $ds_optometria[0][7]; else $var_rx_uso_oi_cil='';
	if(!empty($ds_optometria[0][8])) $var_rx_uso_oi_eje= $ds_optometria[0][8]; else $var_rx_uso_oi_eje='';
	if(!empty($ds_optometria[0][9])) $var_rx_uso_oi_av= $ds_optometria[0][9]; else $var_rx_uso_oi_av='';
	if(!empty($ds_optometria[0][10])) $var_rx_uso_oi_add= $ds_optometria[0][10]; else $var_rx_uso_oi_add='';
	if(!empty($ds_optometria[0][11])) $var_rx_uso_oi_av1= $ds_optometria[0][11]; else $var_rx_uso_oi_av1='';
	if(!empty($ds_optometria[0][12])) {$tipo_d = $ds_optometria[0][12]; 
      $nm_select = "SELECT tipo_lente FROM gs_list_opt_tipolente WHERE id_tipolente = $tipo_d"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tipod = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tipod[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tipod = false;
          $ds_tipod_erro = $this->Db->ErrorMsg();
      } 
; $var_rx_uso_od_tipo_lente= $ds_tipod[0][0];} else $var_rx_uso_od_tipo_lente='';
	if(!empty($ds_optometria[0][13])) {$tipo_i = $ds_optometria[0][13]; 
      $nm_select = "SELECT tipo_lente FROM gs_list_opt_tipolente WHERE id_tipolente = $tipo_i"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tipoi = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tipoi[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tipoi = false;
          $ds_tipoi_erro = $this->Db->ErrorMsg();
      } 
; $var_rx_uso_oi_tipo_lente= $ds_tipoi[0][0];} else $var_rx_uso_oi_tipo_lente='';
	if(!empty($ds_optometria[0][14])) $var_rx_uso_observaciones= $ds_optometria[0][14]; else $var_rx_uso_observaciones='';

	if(!empty($ds_optometria[0][15])) $var_av_sinrx_od_vl= $ds_optometria[0][15]; else $var_av_sinrx_od_vl='';
	if(!empty($ds_optometria[0][16])) $var_av_sinrx_od_vp= $ds_optometria[0][16]; else $var_av_sinrx_od_vp='';
	if(!empty($ds_optometria[0][17])) $var_av_sinrx_od_ph= $ds_optometria[0][17]; else $var_av_sinrx_od_ph='';
	if(!empty($ds_optometria[0][18])) $var_av_sinrx_od_examen_externo= $ds_optometria[0][18]; else $var_av_sinrx_od_examen_externo='';
	if(!empty($ds_optometria[0][19])) $var_av_sinrx_oi_vl= $ds_optometria[0][19]; else $var_av_sinrx_oi_vl='';
	if(!empty($ds_optometria[0][20])) $var_av_sinrx_oi_vp= $ds_optometria[0][20]; else $var_av_sinrx_oi_vp='';
	if(!empty($ds_optometria[0][21])) $var_av_sinrx_oi_ph= $ds_optometria[0][21]; else $var_av_sinrx_oi_ph='';
	if(!empty($ds_optometria[0][22])) $var_av_sinrx_oi_examen_externo= $ds_optometria[0][22]; else $var_av_sinrx_oi_examen_externo='';
	if(!empty($ds_optometria[0][23])) $var_av_sinrx_observaciones= $ds_optometria[0][23]; else $var_av_sinrx_observaciones='';

	if(!empty($ds_optometria[0][24])) $var_moti_ocular_ct_vl= $ds_optometria[0][24]; else $var_moti_ocular_ct_vl='';
	if(!empty($ds_optometria[0][25])) $var_moti_ocular_ct_vp= $ds_optometria[0][25]; else $var_moti_ocular_ct_vp='';
	if(!empty($ds_optometria[0][26])) $var_moti_ocular_ppc_or= $ds_optometria[0][26]; else $var_moti_ocular_ppc_or='';
	if(!empty($ds_optometria[0][27])) $var_moti_ocular_ppc_fr= $ds_optometria[0][27]; else $var_moti_ocular_ppc_fr='';
	if(!empty($ds_optometria[0][28])) $var_moti_ocular_ppc_luz= $ds_optometria[0][28]; else $var_moti_ocular_ppc_luz='';
	if(!empty($ds_optometria[0][29])) $var_ducciones_od= $ds_optometria[0][29]; else $var_ducciones_od='';
	if(!empty($ds_optometria[0][30])) $var_ducciones_oi= $ds_optometria[0][30]; else $var_ducciones_oi='';
	if(!empty($ds_optometria[0][31])) $var_versiones= $ds_optometria[0][31]; else $var_versiones='';

	if(!empty($ds_optometria[0][32])) $var_queratometria_od= $ds_optometria[0][32]; else $var_queratometria_od='';
	if(!empty($ds_optometria[0][33])) $var_queratometria_oi= $ds_optometria[0][33]; else $var_queratometria_oi='';
	if(!empty($ds_optometria[0][34])) $var_oftalmoscopia_od= $ds_optometria[0][34]; else $var_oftalmoscopia_od='';
	if(!empty($ds_optometria[0][35])) $var_oftalmoscopia_oi= $ds_optometria[0][35]; else $var_oftalmoscopia_oi='';

	if(!empty($ds_optometria[0][36])) $var_refraccion_od_esf= $ds_optometria[0][36]; else $var_refraccion_od_esf='';
	if(!empty($ds_optometria[0][37])) $var_refraccion_od_cil= $ds_optometria[0][37]; else $var_refraccion_od_cil='';
	if(!empty($ds_optometria[0][38])) $var_refraccion_od_eje= $ds_optometria[0][38]; else $var_refraccion_od_eje='';
	if(!empty($ds_optometria[0][39])) $var_refraccion_oi_eje= $ds_optometria[0][39]; else $var_refraccion_oi_eje='';
	if(!empty($ds_optometria[0][40])) $var_refraccion_od_av= $ds_optometria[0][40]; else $var_refraccion_od_av='';
	if(!empty($ds_optometria[0][41])) $var_refraccion_od_estatica= $ds_optometria[0][41]; else $var_refraccion_od_estatica='';
	if(!empty($ds_optometria[0][42])) $var_refraccion_oi_esf= $ds_optometria[0][42]; else $var_refraccion_oi_esf='';
	if(!empty($ds_optometria[0][43])) $var_refraccion_oi_cil= $ds_optometria[0][43]; else $var_refraccion_oi_cil='';
	if(!empty($ds_optometria[0][44])) $var_refraccion_oi_av= $ds_optometria[0][44]; else $var_refraccion_oi_av='';
	if(!empty($ds_optometria[0][45])) $var_refraccion_oi_estatica= $ds_optometria[0][45]; else $var_refraccion_oi_estatica='';

	if(!empty($ds_optometria[0][46])) $var_test_color= $ds_optometria[0][46]; else $var_test_color='';
	if(!empty($ds_optometria[0][47])) $var_esteropsis= $ds_optometria[0][47]; else $var_esteropsis='';
	if(!empty($ds_optometria[0][48])) $var_ojo_dominante= $ds_optometria[0][48]; else $var_ojo_dominante='';

	if(!empty($ds_optometria[0][49])) $var_rx_final_od_esf= $ds_optometria[0][49]; else $var_rx_final_od_esf='';
	if(!empty($ds_optometria[0][50])) $var_rx_final_od_cil= $ds_optometria[0][50]; else $var_rx_final_od_cil='';
	if(!empty($ds_optometria[0][51])) $var_rx_final_od_av= $ds_optometria[0][51]; else $var_rx_final_od_av='';
	if(!empty($ds_optometria[0][52])) $var_rx_final_od_add= $ds_optometria[0][52]; else $var_rx_final_od_add='';
	if(!empty($ds_optometria[0][53])) $var_rx_final_od_eje= $ds_optometria[0][53]; else $var_rx_final_od_eje='';
	if(!empty($ds_optometria[0][54])) $var_rx_final_od_av1= $ds_optometria[0][54]; else $var_rx_final_od_av1='';
	if(!empty($ds_optometria[0][55])) $var_rx_final_oi_esf= $ds_optometria[0][55]; else $var_rx_final_oi_esf='';
	if(!empty($ds_optometria[0][56])) $var_rx_final_oi_cil= $ds_optometria[0][56]; else $var_rx_final_oi_cil='';
	if(!empty($ds_optometria[0][57])) $var_rx_final_oi_av= $ds_optometria[0][57]; else $var_rx_final_oi_av='';
	if(!empty($ds_optometria[0][58])) $var_rx_final_oi_add= $ds_optometria[0][58]; else $var_rx_final_oi_add='';
	if(!empty($ds_optometria[0][59])) $var_rx_final_oi_eje= $ds_optometria[0][59]; else $var_rx_final_oi_eje='';
	if(!empty($ds_optometria[0][60])) $var_rx_final_oi_av1= $ds_optometria[0][60]; else $var_rx_final_oi_av1='';
	if(!empty($ds_optometria[0][61])) $var_dp_od= $ds_optometria[0][61]; else $var_dp_od='';
	if(!empty($ds_optometria[0][62])) $var_dp_oi= $ds_optometria[0][62]; else $var_dp_oi='';

	if(!empty($ds_optometria[0][63])) $var_rx_lc_od_tipolente= $ds_optometria[0][63]; else $var_rx_lc_od_tipolente='';
	if(!empty($ds_optometria[0][64])) $var_rx_lc_oi_tipolente= $ds_optometria[0][64]; else $var_rx_lc_oi_tipolente='';
	if(!empty($ds_optometria[0][65])) $var_rx_lc_od_esf= $ds_optometria[0][65]; else $var_rx_lc_od_esf='';
	if(!empty($ds_optometria[0][66])) $var_rx_lc_od_cil= $ds_optometria[0][66]; else $var_rx_lc_od_cil='';
	if(!empty($ds_optometria[0][67])) $var_rx_lc_od_eje= $ds_optometria[0][67]; else $var_rx_lc_od_eje='';
	if(!empty($ds_optometria[0][68])) $var_rx_lc_oi_esf= $ds_optometria[0][68]; else $var_rx_lc_oi_esf='';
	if(!empty($ds_optometria[0][69])) $var_rx_lc_oi_cil= $ds_optometria[0][69]; else $var_rx_lc_oi_cil='';
	if(!empty($ds_optometria[0][70])) $var_rx_lc_oi_eje= $ds_optometria[0][70]; else $var_rx_lc_oi_eje='';

	if(!empty($ds_optometria[0][71])) $var_fecha_control= $ds_optometria[0][71]; else $var_fecha_control='';
	if(!empty($ds_optometria[0][72])) $var_observaciones= $ds_optometria[0][72]; else $var_observaciones='';
	if(!empty($ds_optometria[0][73])) $var_recomendaciones= $ds_optometria[0][73]; else $var_recomendaciones='';





	
	$tabla_rx_en_uso = 
		'<h2 class = "titulo2">RX EN USO</h2>
<table>
<tr><td style="background-color:white;border-style:none !important;"></td><td  colspan="4">VISION LEJANA</td><td colspan="2">VISION PROXIMA</td><td></td></tr>
<tr class = "opt_encabezado"><td  style="background-color:white;border-style:none;" ></td><td>ESF</td><td>CIL</td><td>EJE</td><td>AV</td><td>ADD</td><td>AV</td><td>TIPO DE LENTE</td></tr>
<tr><td class = "opt_encabezado">Ojo Derecho</td><td>'.$var_rx_uso_od_esf.'</td><td>'.$var_rx_uso_od_cil.'</td><td>'.$var_rx_uso_od_eje.'</td><td> 20/'.$var_rx_uso_od_av.'</td><td>'.$var_rx_uso_od_add.'</td><td> 20/'.$var_rx_uso_od_av1.'</td><td>'. $var_rx_uso_od_tipo_lente.'</td></tr>
<tr><td class = "opt_encabezado">Ojo Izquierdo</td><td>'.$var_rx_uso_oi_esf.'</td><td>'.$var_rx_uso_oi_cil.'</td><td>'.$var_rx_uso_oi_eje.'</td><td> 20/'.$var_rx_uso_oi_av.'</td><td>'.$var_rx_uso_oi_add.'</td><td> 20/'.$var_rx_uso_oi_av1.'</td><td>'. $var_rx_uso_oi_tipo_lente.'</td></tr></table>
<br>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td>Observaciones</td></tr>
<tr><td>'.$var_rx_uso_observaciones.'</td></tr>
</table>
';
	$tabla_av_sin_rx = 
		'<h2 class = "titulo2">AV SIN RX</h2>
<table class = "opt_tabla">

<tr class = "opt_encabezado"><td></td><td>VL</td><td>VP</td><td>PH</td><td>EXAMEN EXTERNO</td></tr>
<tr><td class = "opt_encabezado">Ojo Derecho</td><td> 20/'.$var_av_sinrx_od_vl.'</td><td> 20/'.$var_av_sinrx_od_vp.'</td><td> 20/'.$var_av_sinrx_od_ph.'</td><td>'. $var_av_sinrx_od_examen_externo.'</td></tr>
<tr><td class = "opt_encabezado">Ojo Izquierdo</td><td> 20/'.$var_av_sinrx_oi_vl.'</td><td> 20/'.$var_av_sinrx_oi_vp.'</td><td> 20/'.$var_av_sinrx_oi_ph.'</td><td>'. $var_av_sinrx_oi_examen_externo.'</td></tr></table>
<br>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td>Observaciones</td></tr>
<tr><td>'.$var_av_sinrx_observaciones.'</td></tr>
</table>
';
	$tabla_moti_ocular = 
		'<h2 class = "titulo2">MOTILIDAD OCULAR</h2>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td rowspan = "2">CT</td><td>VL</td><td>VP</td><td rowspan = "2">PPC</td><td>O.R</td><td>F.R</td><td>LUZ</td><td rowspan = "2">DUCCIONES</td><td>OD</td><td>'.$var_ducciones_od.'</td></tr>
<tr><td>'.$var_moti_ocular_ct_vl.'</td><td>'.$var_moti_ocular_ct_vp.'</td><td>'.$var_moti_ocular_ppc_or.'</td><td>'.$var_moti_ocular_ppc_fr.'</td><td>'.$var_moti_ocular_ppc_luz.'</td><td>OI</td><td>'.$var_ducciones_oi.'</td></tr>
</table>
<br>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td>VERSIONES</td></tr>
<tr><td>'.$var_versiones.'</td></tr>
</table>
';
	$tabla_querato_oftalmos = 
		'<table class = "opt_tabla">
<tr><td colspan = "2">QUERATOMETRIA</td><td colspan ="2">OFTALMOSCOPIA</td></tr>
<tr><td class = "opt_encabezado">Ojo Derecho</td><td>'. $var_queratometria_od.'</td><td class = "opt_encabezado">Ojo Derecho</td><td>'.$var_oftalmoscopia_od.'</td></tr>
<tr><td class = "opt_encabezado">Ojo Izquierdo</td><td>'. $var_queratometria_oi.'</td><td class = "opt_encabezado">Ojo Izquierdo</td><td>'.$var_oftalmoscopia_oi.'</td></tr>
</table>';
	$tabla_refraccion = 
		'<h2 class = "titulo2">REFRACCION</h2>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td></td><td  colspan="3">VISION LEJANA</td><td  colspan="2">VISION PROXIMA</td></tr>
<tr class = "opt_encabezado"><td></td><td>ESF</td><td>CIL</td><td>EJE</td><td>AV</td><td>ESTATICA</td></tr>
<tr><td class = "opt_encabezado">Ojo Derecho</td><td>'.$var_refraccion_od_esf.'</td><td>'.$var_refraccion_od_cil.'</td><td>'.$var_refraccion_od_eje.'</td><td> 20/'.$var_refraccion_od_av.'</td><td>'.$var_refraccion_od_estatica.'</td></tr>
<tr><td class = "opt_encabezado">Ojo Izquierdo</td><td>'.$var_refraccion_oi_esf.'</td><td>'.$var_refraccion_oi_cil.'</td><td>'.$var_refraccion_oi_eje.'</td><td> 20/'.$var_refraccion_oi_av.'</td><td>'.$var_refraccion_oi_estatica.'</td></tr>
</table>';
	$tabla_color_estero_dominante = 
		'<h2 class = "titulo2">  </h2>
<table class = "opt_tabla">
<tr><td>TEST COLOR</td><td>ESTEROSIS</td><td>OJO DOMINANTE</td></tr>
<tr><td>'.$var_test_color.'</td><td>'.$var_esteropsis.'</td><td>'.$var_ojo_dominante.'</td></tr>
</table>';
	$tabla_rx_final = 
		'<h2 class = "titulo2">RX FINAL LENTES OFTALMICOS</h2>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td></td><td  colspan="4">VISION LEJANA</td><td colspan="2">VISION PROXIMA</td><td rowspan = "2">DISTANCIA PUPILAR</td></tr>
<tr class = "opt_encabezado"><td></td><td>ESF</td><td>CIL</td><td>EJE</td><td>AV</td><td>ADD</td><td>AV</td></tr>
<tr><td class = "opt_encabezado">Ojo Derecho</td><td>'.$var_rx_final_od_esf.'</td><td>'.$var_rx_final_od_cil.'</td><td>'.$var_rx_final_od_eje.'</td><td> 20/'.$var_rx_final_od_av.'</td><td>'.$var_rx_final_od_add.'</td><td> 20/'.$var_rx_final_od_av1.'</td><td>'.$var_dp_od.'</td></tr>
<tr><td class = "opt_encabezado">Ojo Izquierdo</td><td>'.$var_rx_final_oi_esf.'</td><td>'.$var_rx_final_oi_cil.'</td><td>'.$var_rx_final_oi_eje.'</td><td> 20/'.$var_rx_final_oi_av.'</td><td>'.$var_rx_final_oi_add.'</td><td> 20/'.$var_rx_final_oi_av1.'</td><td>'.$var_dp_oi.'</td></tr>
</table>';
	$tabla_rx_final_lc = 
		'<h2 class = "titulo2">RX FINAL LENTES DE CONTACTO</h2>
<table class = "opt_tabla">
<tr class = "opt_encabezado"><td></td><td>ESF</td><td>CIL</td><td>EJE</td><td>TIPO DE LENTE</td></tr>
<tr><td class = "opt_encabezado">Ojo Derecho</td><td>'.$var_rx_lc_od_esf.'</td><td>'.$var_rx_lc_od_cil.'</td><td>'.$var_rx_lc_od_eje.'</td><td>'.$var_rx_lc_od_tipolente.'</td></tr>
<tr><td class = "opt_encabezado">Ojo Izquierdo</td><td>'.$var_rx_lc_oi_esf.'</td><td>'.$var_rx_lc_oi_cil.'</td><td>'.$var_rx_lc_oi_eje.'</td><td>'.$var_rx_lc_oi_tipolente.'</td></tr>
</table>';
	$tabla_observa_recomienda = 
		'<h2 class = "titulo2">  </h2>
<table class = "opt_tabla">
<tr><td width="48%">OBSERVACIONES</td><td width="4%"> </td><td width="48%">RECOMENDACIONES</td></tr>
<tr><td>'.$var_observaciones.'</td><td> </td><td>'.$var_recomendaciones.'</td></tr>
</table>';

	$optometria = $tabla_rx_en_uso.$tabla_av_sin_rx.$tabla_moti_ocular.$tabla_querato_oftalmos.$tabla_refraccion.$tabla_color_estero_dominante.$tabla_rx_final.$tabla_rx_final_lc.$tabla_observa_recomienda;

}
return $optometria;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function ORGANIZA_DATOS($titulo, $headers, $datos, $columnas, $ancho)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$f = -1;
$c = 0;
$num_data = count($headers);
for($i=0;$i<$num_data;$i++)
	{
	$residuo = fmod($c,$columnas);
	if($residuo == 0)
		{
		$c = 0;
		$f = $f + 1;
		}
	$arr_labels[$f][$c] = $headers[$i];
	$arr_values[$f][$c] = $datos[0][$i];
	$c = $c + 1;
	}
$cols_data = "";
$cols = "";
$row = "";
foreach($arr_labels as $fila => $registro)
	{
	$num_col = count($arr_labels[$fila]);
	for($t=0;$t<$num_col;$t++)
		{	
		$cols = $cols.'<td class = "tabulado_encabezado"  width = "'.$ancho[$t].'%">'.$registro[$t].'</td>';
		$cols_data =  $cols_data.'<td class = "tabulado_datos" width = "'.$ancho[$t].'%">'.strip_tags($arr_values[$fila][$t], '<br>').'</td>';
		}
	$row = $row.'<tr>'.$cols.'</tr>'.'<tr>'.$cols_data.'</tr>';
	$cols = "";
	$cols_data = "";
	}

if(!empty($titulo))
$table_title = '<h1 class = "titulo1">'.$titulo.'</h1>';
else
$table_title = "";

$tabla =  $table_title.'<table class = "tabla_tabulado">'.$row.'</table>';

return $tabla;



$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function PARACLINICOS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT c.fecha, (SELECT a.codigo FROM gs_list_cups as a WHERE a.id_cups = c.id_cups), (SELECT b.descripcion FROM gs_list_cups as b WHERE b.id_cups = c.id_cups), c.comentarios FROM gs_conducta_paraclinicos as c WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_paraclinicos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_paraclinicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_paraclinicos = false;
          $ds_paraclinicos_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_paraclinicos[0][1]))
	$paraclinicos = "";
else
{
	$titulo = "EXÁMENES PARACLÍNICOS";
	$encabezado = array("Fecha","CUPS","Descripción","Comentarios");
	$ancho = array(15,10,40,35);
	$paraclinicos = $this->TABLA($titulo,$encabezado,$ds_paraclinicos ,$ancho);
}
return $paraclinicos;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function PRESCRIPCION($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT `str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20)`, `medicamento`, `dosificacion`, `comentarios` FROM `gs_conducta_prescripcion` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT `convert(char(23),fecha,121)`, `medicamento`, `dosificacion`, `comentarios` FROM `gs_conducta_prescripcion` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT `fecha`, `medicamento`, `dosificacion`, `comentarios` FROM `gs_conducta_prescripcion` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_prescripcion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_prescripcion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_prescripcion = false;
          $ds_prescripcion_erro = $this->Db->ErrorMsg();
      } 
;

if(empty($ds_prescripcion ))
	$prescripcion = "";
else
{
	$titulo = "PRESCRIPCIÓN DE MEDICAMENTOS";
	$encabezado = array("Fecha","Medicamento","Dosificación","Comentarios");
	$ancho = array(15,29,28,28);
	$prescripcion = $this->TABLA($titulo,$encabezado,$ds_prescripcion ,$ancho);
}
return $prescripcion;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function PROCEDIMIENTOS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT c.fecha, (SELECT a.codigo FROM gs_list_cups as a WHERE a.id_cups = c.id_cups), (SELECT b.descripcion FROM gs_list_cups as b WHERE b.id_cups = c.id_cups), c.anotaciones FROM gs_conducta_procedimientos as c WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_procedimientos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_procedimientos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_procedimientos = false;
          $ds_procedimientos_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($ds_procedimientos ))
	$procedimientos = "";
else
{
	$titulo = "PROCEDIMIENTOS";
	$encabezado = array("Fecha","CUPS","Descripción","Anotaciones");
	$ancho = array(15,10,40,35);
	$procedimientos = $this->TABLA($titulo,$encabezado,$ds_procedimientos ,$ancho);
}
return $procedimientos;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function RECOMENDACIONES($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
 
      $nm_select = "SELECT `recomendaciones` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $recomenda = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $recomenda[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $recomenda = false;
          $recomenda_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($recomenda[0][0]))
{
	$info_basica = $recomenda ;
	$headers_info = array("RECOMENDACIONES");
	$ancho[0] = 100;
	$titulo = "";
	$recom = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
	$recomendacion = $recom;
}
else
{
	$recomendacion = "";
}

return $recomendacion;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function RUTA_IMAGENES($sel_entorno)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  

switch($sel_entorno)
	{
	case 1: 
			$ruta_archivo = $_SERVER['DOCUMENT_ROOT']."scriptcase/file/";
	break;
		
	case 2: 
			$ruta_archivo = $_SERVER['DOCUMENT_ROOT']."_lib/file/";
	break;  
	}

return $ruta_archivo;


$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function TABLA($titulo, $header, $datos, $ancho)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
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



$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT name, int_ext, nom_ext FROM sec_users WHERE login = '$id_medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_name = array();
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
                        $ds_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_name = false;
          $ds_name_erro = $this->Db->ErrorMsg();
      } 
;
	$tipo_usuario = $ds_name[0][1];
	$id_empleado = $ds_name[0][0];
	$id_tercero = $ds_name[0][2];
	if(!empty($ds_name ))
	{
		switch($tipo_usuario)
		{
			case 0://empleados
				 
      $nm_select = "SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido), mail FROM empleados WHERE id_t = $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nomempleado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nomempleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nomempleado = false;
          $ds_nomempleado_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($ds_nomempleado[0][0]);
				break;
			case 1://externos
				 
      $nm_select = "SELECT razonsocial, email FROM terceros WHERE id = $id_tercero"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nomexterno = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nomexterno[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nomexterno = false;
          $ds_nomexterno_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($ds_nomexterno[0][0]);
				break;
		}
	}
	else
	{
		$nombre_medico = "No definido";
	}
	return $nombre_medico;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT CONCAT(primer_nom,\" \",segundo_nom,\" \",primer_apell,\" \",segundo_apell) FROM clientes WHERE id_cliente = $id_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_paciente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_paciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_paciente = false;
          $ds_paciente_erro = $this->Db->ErrorMsg();
      } 
;
	$nombre_pac = strtoupper($ds_paciente[0][0]);
	return $nombre_pac;
$_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['gs_blank_pdf_historia']['contr_erro'] = 'off';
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
            nm_limpa_str_gs_blank_pdf_historia($nmgp_val);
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
            nm_limpa_str_gs_blank_pdf_historia($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['gs_blank_pdf_historia']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "gs_blank_pdf_historia") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['gs_blank_pdf_historia']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["entorno"])) 
   {
       $_SESSION["entorno"] = $_POST["entorno"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["entorno"]);
   }
   if (isset($_GET["entorno"])) 
   {
       $_SESSION["entorno"] = $_GET["entorno"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["entorno"]);
   }
   if (!isset($_SESSION["entorno"])) 
   {
       $_SESSION["entorno"] = "";
   }
   if (isset($_POST["var_paciente"])) 
   {
       $_SESSION["var_paciente"] = $_POST["var_paciente"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_paciente"]);
   }
   if (isset($_GET["var_paciente"])) 
   {
       $_SESSION["var_paciente"] = $_GET["var_paciente"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_paciente"]);
   }
   if (!isset($_SESSION["var_paciente"])) 
   {
       $_SESSION["var_paciente"] = "";
   }
   if (isset($_POST["medicos"])) 
   {
       $_SESSION["medicos"] = $_POST["medicos"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["medicos"]);
   }
   if (isset($_GET["medicos"])) 
   {
       $_SESSION["medicos"] = $_GET["medicos"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["medicos"]);
   }
   if (!isset($_SESSION["medicos"])) 
   {
       $_SESSION["medicos"] = "";
   }
   if (isset($_POST["tipo"])) 
   {
       $_SESSION["tipo"] = $_POST["tipo"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["tipo"]);
   }
   if (isset($_GET["tipo"])) 
   {
       $_SESSION["tipo"] = $_GET["tipo"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["tipo"]);
   }
   if (!isset($_SESSION["tipo"])) 
   {
       $_SESSION["tipo"] = "";
   }
   if (isset($_POST["fecha_i"])) 
   {
       $_SESSION["fecha_i"] = $_POST["fecha_i"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["fecha_i"]);
   }
   if (isset($_GET["fecha_i"])) 
   {
       $_SESSION["fecha_i"] = $_GET["fecha_i"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["fecha_i"]);
   }
   if (!isset($_SESSION["fecha_i"])) 
   {
       $_SESSION["fecha_i"] = "";
   }
   if (isset($_POST["fecha_f"])) 
   {
       $_SESSION["fecha_f"] = $_POST["fecha_f"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["fecha_f"]);
   }
   if (isset($_GET["fecha_f"])) 
   {
       $_SESSION["fecha_f"] = $_GET["fecha_f"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["fecha_f"]);
   }
   if (!isset($_SESSION["fecha_f"])) 
   {
       $_SESSION["fecha_f"] = "";
   }
   if (isset($_POST["var_destino"])) 
   {
       $_SESSION["var_destino"] = $_POST["var_destino"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_destino"]);
   }
   if (isset($_GET["var_destino"])) 
   {
       $_SESSION["var_destino"] = $_GET["var_destino"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_destino"]);
   }
   if (!isset($_SESSION["var_destino"])) 
   {
       $_SESSION["var_destino"] = "";
   }
   if (isset($_POST["mail_paciente"])) 
   {
       $_SESSION["mail_paciente"] = $_POST["mail_paciente"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["mail_paciente"]);
   }
   if (isset($_GET["mail_paciente"])) 
   {
       $_SESSION["mail_paciente"] = $_GET["mail_paciente"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["mail_paciente"]);
   }
   if (!isset($_SESSION["mail_paciente"])) 
   {
       $_SESSION["mail_paciente"] = "";
   }
   if (isset($_POST["pdf"])) 
   {
       $_SESSION["pdf"] = $_POST["pdf"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["pdf"]);
   }
   if (isset($_GET["pdf"])) 
   {
       $_SESSION["pdf"] = $_GET["pdf"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["pdf"]);
   }
   if (!isset($_SESSION["pdf"])) 
   {
       $_SESSION["pdf"] = "";
   }
   if (isset($_POST["var_consulta"])) 
   {
       $_SESSION["var_consulta"] = $_POST["var_consulta"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_consulta"]);
   }
   if (isset($_GET["var_consulta"])) 
   {
       $_SESSION["var_consulta"] = $_GET["var_consulta"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_consulta"]);
   }
   if (!isset($_SESSION["var_consulta"])) 
   {
       $_SESSION["var_consulta"] = "";
   }
   if (isset($_POST["var_control"])) 
   {
       $_SESSION["var_control"] = $_POST["var_control"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_control"]);
   }
   if (isset($_GET["var_control"])) 
   {
       $_SESSION["var_control"] = $_GET["var_control"];
       nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_control"]);
   }
   if (!isset($_SESSION["var_control"])) 
   {
       $_SESSION["var_control"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "gs_blank_pdf_historia";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'gs_blank_pdf_historia' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('gs_blank_pdf_historia' == $sReferer || 'gs_blank_pdf_historia_' == substr($sReferer, 0, 22))
       {
           $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'gs_blank_pdf_historia')
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_historia']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/gs_blank_pdf_historia_erro.php");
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
                nm_limpa_str_gs_blank_pdf_historia($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($entorno)) 
       {
           $_SESSION['entorno'] = $entorno;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["entorno"]);
       }
       if (isset($var_paciente)) 
       {
           $_SESSION['var_paciente'] = $var_paciente;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_paciente"]);
       }
       if (isset($medicos)) 
       {
           $_SESSION['medicos'] = $medicos;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["medicos"]);
       }
       if (isset($tipo)) 
       {
           $_SESSION['tipo'] = $tipo;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["tipo"]);
       }
       if (isset($fecha_i)) 
       {
           $_SESSION['fecha_i'] = $fecha_i;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["fecha_i"]);
       }
       if (isset($fecha_f)) 
       {
           $_SESSION['fecha_f'] = $fecha_f;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["fecha_f"]);
       }
       if (isset($var_destino)) 
       {
           $_SESSION['var_destino'] = $var_destino;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_destino"]);
       }
       if (isset($mail_paciente)) 
       {
           $_SESSION['mail_paciente'] = $mail_paciente;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["mail_paciente"]);
       }
       if (isset($pdf)) 
       {
           $_SESSION['pdf'] = $pdf;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["pdf"]);
       }
       if (isset($var_consulta)) 
       {
           $_SESSION['var_consulta'] = $var_consulta;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_consulta"]);
       }
       if (isset($var_control)) 
       {
           $_SESSION['var_control'] = $var_control;
           nm_limpa_str_gs_blank_pdf_historia($_SESSION["var_control"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_gs_blank_pdf_historia = new gs_blank_pdf_historia_apl();
   $contr_gs_blank_pdf_historia->controle();
//
   function nm_limpa_str_gs_blank_pdf_historia(&$str)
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

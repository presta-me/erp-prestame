<?php
   include_once('gs_blank_pdf_certificado_new_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class gs_blank_pdf_certificado_new_ini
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "gs_blank_pdf_certificado_new"; 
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
      $this->nm_dt_ult_alt   = "20221222"; 
      $this->nm_hr_ult_alt   = "014719"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/gs_blank_pdf_certificado_new';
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['actual_lang']) || $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['actual_lang'] = $this->str_lang;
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
          include_once("gs_blank_pdf_certificado_new_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_blank_pdf_certificado_new"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_blank_pdf_certificado_new"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "gs_blank_pdf_certificado_new_erro.class.php"); 
      $this->Erro = new gs_blank_pdf_certificado_new_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('gs_blank_pdf_certificado_new'); 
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
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXsH9FUHAN7D5BqHgrKVcFeDWFaHMX7DcNwVIJsHArYHuFUHgBOVkJ3HEFqHMBiD9XsDuFaHAveD5NUHgNKDkBOV5FYHMBiHQNmZkFGZ1vOZMJwHgBOVkJ3H5F/HIB/HQBiH9FUHAvOD5F7DMNOV9BUDWBmVENUDcNmZSBODSvmV5X7HgBOVkJqDWXCHMBiHQNwH9FUHANKD5F7HgrwDkB/Dur/HMB/DcFYZ1X7HIBOD5rqDEBOHEFiHEFqDoF7DcJUZSBiZ1zGVWFaHgvOV9FeDuFqHIJsHQBqZ1X7D1vsV5X7HgNKZSJ3H5FYHIJwDcBiDQFaDSvCD5F7DMvsV9BUDWF/HMraHQXGZ1BiHINKV5X7HgBOHEJqH5F/HMJsHQFYDQB/DSvCV5FGHuNOVcFKHEFYVoBqDcBwH9BqHINKZMJwHgvsHEJqH5FGZuB/DcBiDQB/HAvCD5F7DMBYVIBsDWFaHMB/HQJmZ1BOHAzGV5X7DMvCVkJ3HEXCHMBiHQJKZSBiZ1vCD5F7DMBOVIB/DWXCHMraHQXGZ1BiD1NaD5rqDEBOHEFiHEFqDoF7DcJUZSBiDSzGVWFaDMzGDkBsDWFYHMFGDcNmZSBOHAvsV5X7HgNOVkJ3DuXKDoXGDcBiH9BiHINaD5F7HgvOV9BUDWBmVEF7HQJmH9BOHIBOV5X7DMveVkJ3DWFGZuFaHQJKH9FUHANKV5FGHuNOVcFKHEFYVoBqDcBwH9BqDSvOZMJwHgNKZSJqDWr/DoJsHQXOZ9XGHAvmD5F7DMBOVIBsHEF/HIraHQXOZ1FGDSvmV5X7HgveDkXKDuXKZuBqHQJKZ9F7D1vOD5F7DMBYVIB/DurGVoFGHQNwZ1BiD1zGD5rqDEBOHEFiHEFqDoF7DcJUZSFGD1BeV5FGHgrYDkFCDWXCVoB/D9BiZ1F7HIveD5BiHgBeDkB/HEB3DoB/HQFYDQJwHANOV5JwHgrKDkFCDWJeVoB/D9BsZkFUHArKHQraDEBeHEXeDuFYVoB/D9NwZ9rqZ1rwHQBOHgrKVcFCH5XCHIF7DcBqZ1B/DSBeV5FaHgvCZSJGDWB3ZuXGHQXGZSFGHIrwVWXGHuBYDkFCDWJeVoraD9BsH9FaD1vsD5FaDErKZSXeH5FYDoJeD9JKDQFGHAveVWJsHgvsDkBODWFaVoFGDcJUZkFUZ1BOD5rqDEBOHEFiHEFqDoF7DcJUZSFGD1BeV5FGHgrYDkBODur/VoraD9XOH9FaD1rKD5BiDEvsHEFiDWFqDoJeDcJeDQFGHAveV5JeHuzGDkFCH5FqDoraD9XOZSFaHANOV5FaDErKVkJ3DWF/VoBiDcJUZSX7Z1BYHuFaHgrKVcFKV5X7DoFUDcFYZSB/D1rwV5X7HgrKHEXeV5FqDoBODcJeZSX7DSBYVWBODMvmVcFKV5BmVoBqD9BsZkFGHAvsD5FaDMzGZSJGH5FYDoFUDcJeH9X7HIBeV5FUHuNOVIBOHEX7VoJwD9XOZ1F7D1rKV5BqDMNKZSXeH5FYVoB/D9NwH9FGD1veD5BqHgrKVIBOHEFYVoBqDcBqZ1B/D1rKD5FaDMNKZSXeV5XCVoB/D9NmZ9rqZ1N7V5JeHuvmVcrsDWXCHMBiD9BsVIraD1rwV5X7HgBeHErCDWF/VoBiDcJUZSX7Z1BYHuFaHgrKDkBsV5F/VEFGD9BsH9B/HAN7V5B/HgrKHErsDWr/DoXGDcBiDQB/Z1rwVWXGHgrKDkFCDur/HMBiD9BsVIraD1rwV5X7HgBeHEFiDWFqDoBODcXOZSX7HANOV5BOHuNODkBOV5F/VEBiDcJUZkFGHArKV5FUDMrYZSXeV5FqHIJsHQBiZ9XGHANKV5BODMvOZSNiDWXKVoX7HQNmVINUHAN7HQJwDEBODkFeH5FYVoFGHQJKDQFaD1veHuBODMBYVcXKHEFYVoFGHQXGZSBqHIrwHQBiDEBOHArCH5F/ZuFaD9NwDQJwD1BeV5FaDMBOVIBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBeHEXeDuFYVoB/D9JKH9X7HArYD5NUHgrKVcrsDWJeVoraDcBwZ1FGD1rKV5FaDEBOHEFiDuFaDoraDcBwDQJsZ1rwHuFaHuNOZSrCH5FqDoXGHQJmZ1BiDSvOV5FUHgveHEBOV5JeZura";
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao']) && $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil']) && $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['embutida_init']) 
      {
          if (!isset($_SESSION['cert_paciente'])) 
          {
              $this->nm_falta_var .= "cert_paciente; ";
          }
          if (!isset($_SESSION['cert_consulta'])) 
          {
              $this->nm_falta_var .= "cert_consulta; ";
          }
          if (!isset($_SESSION['cert_control'])) 
          {
              $this->nm_falta_var .= "cert_control; ";
          }
          if (!isset($_SESSION['cert_alturas'])) 
          {
              $this->nm_falta_var .= "cert_alturas; ";
          }
          if (!isset($_SESSION['cert_osteo'])) 
          {
              $this->nm_falta_var .= "cert_osteo; ";
          }
          if (!isset($_SESSION['pdf'])) 
          {
              $this->nm_falta_var .= "pdf; ";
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
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['gs_blank_pdf_certificado_new']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class gs_blank_pdf_certificado_new_apl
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

      $this->Ini = new gs_blank_pdf_certificado_new_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_pdf_certificado_new']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_blank_pdf_certificado_new']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_blank_pdf_certificado_new']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_blank_pdf_certificado_new'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_pdf_certificado_new']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_pdf_certificado_new']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_certificado_new') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_blank_pdf_certificado_new']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_blank_pdf_certificado_new")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_blank_pdf_certificado_new']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_blank_pdf_certificado_new']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_blank_pdf_certificado_new']['exit'];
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
      include_once($this->Ini->path_aplicacao . "gs_blank_pdf_certificado_new_erro.class.php"); 
      $this->Erro      = new gs_blank_pdf_certificado_new_erro();
      $this->Erro->Ini = $this->Ini;
      $old_dir = getcwd();
      chdir($this->Ini->path_third . "/tcpdf/");
      include_once("tcpdf.php");
      chdir($old_dir);
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
if (!isset($_SESSION['cert_osteo'])) {$_SESSION['cert_osteo'] = "";}
if (!isset($this->sc_temp_cert_osteo)) {$this->sc_temp_cert_osteo = (isset($_SESSION['cert_osteo'])) ? $_SESSION['cert_osteo'] : "";}
if (!isset($_SESSION['cert_alturas'])) {$_SESSION['cert_alturas'] = "";}
if (!isset($this->sc_temp_cert_alturas)) {$this->sc_temp_cert_alturas = (isset($_SESSION['cert_alturas'])) ? $_SESSION['cert_alturas'] : "";}
if (!isset($_SESSION['cert_control'])) {$_SESSION['cert_control'] = "";}
if (!isset($this->sc_temp_cert_control)) {$this->sc_temp_cert_control = (isset($_SESSION['cert_control'])) ? $_SESSION['cert_control'] : "";}
if (!isset($_SESSION['cert_consulta'])) {$_SESSION['cert_consulta'] = "";}
if (!isset($this->sc_temp_cert_consulta)) {$this->sc_temp_cert_consulta = (isset($_SESSION['cert_consulta'])) ? $_SESSION['cert_consulta'] : "";}
if (!isset($_SESSION['cert_paciente'])) {$_SESSION['cert_paciente'] = "";}
if (!isset($this->sc_temp_cert_paciente)) {$this->sc_temp_cert_paciente = (isset($_SESSION['cert_paciente'])) ? $_SESSION['cert_paciente'] : "";}
  $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
$paciente = $this->sc_temp_cert_paciente;
$consulta = $this->sc_temp_cert_consulta;
$control =  $this->sc_temp_cert_control;
$genera_alturas = $this->sc_temp_cert_alturas;
$genera_osteo = $this->sc_temp_cert_osteo;



sc_include_library("sys", "header_certificado", "header_certificado.php", "false", "true");
$index_imagen = 4;
 
      $nm_select = "SELECT convenio FROM gs_consulta WHERE cita in (SELECT id from gs_agenda WHERE id_paciente = $paciente and consulta = $consulta AND control = $control) "; 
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
		$index_imagen = 4;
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
$ruta_entorno = $this->RUTA_IMAGENES(2);
$directorio = $ruta_entorno."img"."Imagen_Corporativa";
$file = $directorio."/".$nom_archivo; 
 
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
 
      $nm_select = "SELECT identificacion FROM clientes WHERE  id_cliente = $paciente"; 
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
$id_paci = $this->ds_infopaci[0][0];
$cert_num = $this->ds_infopaci[0][0].$consulta.$control;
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
$this->sc_temp_pdf = new TCPDF1(PDF_PAGE_ORIENTATION, PDF_UNIT, 'letter', true, 'UTF-8', false);
$this->sc_temp_pdf->SetCreator('Alejandro Delgado H.');
$this->sc_temp_pdf->SetAuthor('TerApps Tecnología Informática');
$this->sc_temp_pdf->SetTitle('Certificado Médico Ocupacional');
$this->sc_temp_pdf->SetSubject('Software Development');

if (file_exists($file)) 
{
	$this->sc_temp_pdf->ruta_certificado=$this->CONVERTIR_IMAGEN($file);
}
$this->sc_temp_pdf->nombre_paciente = $nombre_pac;
$this->sc_temp_pdf->numero_certificado = $cert_num;
$this->sc_temp_pdf->certificado_rz = $o_razon;
$this->sc_temp_pdf->certificado_info = $inf_empresa;
$this->sc_temp_pdf->titulo = 'CERTIFICADO MEDICO OCUPACIONAL';

$this->sc_temp_pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

$this->sc_temp_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$this->sc_temp_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

$this->sc_temp_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$this->sc_temp_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$this->sc_temp_pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$this->sc_temp_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$this->sc_temp_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$this->sc_temp_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$this->sc_temp_pdf->setLanguageArray($l);
}
$this->sc_temp_pdf->SetFont('helvetica', '', 8);
$this->sc_temp_pdf->AddPage();



 
      $nm_select = "SELECT id_consulta, cita, consulta, control, estado FROM `gs_consulta` WHERE consulta = $consulta AND control = $control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconsultas = array();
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
$in_cita = $this->dsconsultas[0][1];
 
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
$estilo = $this->ESTILO_CSS();
$informacion_pac = $this->INFORMACION_PACIENTE($consulta,$control,$paciente);
$concepto = $this->CONCEPTO($consulta,$control,$medico);
$recomendaciones = $this->RECOMENDACIONES($consulta,$control);
$firma = $this->FIRMA($consulta,$control,$medico,$paciente);
$inicio = $estilo.$informacion_pac.$concepto.$recomendaciones.$firma;

$this->sc_temp_pdf->writeHTML($inicio, true, false, false, false, '');


if($genera_alturas == 1)
{
	$this->sc_temp_pdf->titulo = 'ANEXO PARA TRABAJO EN ALTURAS';
	$this->sc_temp_pdf->AddPage();
	$ante_examen = $this->ANTECEDENTES_PERSONALES($consulta,$control);
	$concepto = $this->CONCEPTO_ALTURAS($consulta,$control);
	$recomendaciones = $this->RECOMENDACIONES_ALTURAS($consulta,$control);
	$firma = $this->FIRMA($consulta,$control,$medico,$paciente);
	$alturas = $estilo.$informacion_pac.$ante_examen.$concepto.$recomendaciones.$firma;
	$this->sc_temp_pdf->writeHTML($alturas, true, false, false, false, '');
}

if($genera_osteo == 1)
{
	$this->sc_temp_pdf->titulo = 'ANEXO OSTEOMUSCULAR';
	$this->sc_temp_pdf->AddPage();
	$expo_riesgo = $this->EXPOSICION_RIESGO($consulta,$control);
	$examen_fisico = $this->EXAMEN_FISICO($consulta,$control);
	$maniobras = $this->MANIOBRAS($consulta,$control);
	$concepto = $this->CONCEPTO_OSTEO($consulta,$control);
	$firma = $this->FIRMA($consulta,$control,$medico,$paciente);
	$osteomuscular = $estilo.$informacion_pac.$expo_riesgo.$examen_fisico.$maniobras.$concepto.$firma;
	$this->sc_temp_pdf->writeHTML($osteomuscular, true, false, false, false, '');
}

$ruta_archivo = $_SERVER['DOCUMENT_ROOT']."_lib/file/doc/";
$full_ruta = $ruta_archivo.'CL_'.$id_paci.'.pdf';
$this->sc_temp_pdf->Output($full_ruta, 'FI');
if (isset($this->sc_temp_cert_paciente)) {$_SESSION['cert_paciente'] = $this->sc_temp_cert_paciente;}
if (isset($this->sc_temp_cert_consulta)) {$_SESSION['cert_consulta'] = $this->sc_temp_cert_consulta;}
if (isset($this->sc_temp_cert_control)) {$_SESSION['cert_control'] = $this->sc_temp_cert_control;}
if (isset($this->sc_temp_cert_alturas)) {$_SESSION['cert_alturas'] = $this->sc_temp_cert_alturas;}
if (isset($this->sc_temp_cert_osteo)) {$_SESSION['cert_osteo'] = $this->sc_temp_cert_osteo;}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off'; 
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
function ANTECEDENTES_PERSONALES($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT ante_hta FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_hta = array();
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
                        $ds_hta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_hta = false;
          $ds_hta_erro = $this->Db->ErrorMsg();
      } 
;
$row_hta = "";
switch($ds_hta[0][0])
	{
	case 1:
		$row_hta = '<td>HTA</td><td>Si</td>';
	break;
	case 2:
		$row_hta = '<td>HTA</td><td>No</td>';
	break;
	case 3:
		$row_hta = '<td>HTA</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_hipoglicemia FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_hipo = array();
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
                        $ds_hipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_hipo = false;
          $ds_hipo_erro = $this->Db->ErrorMsg();
      } 
;
$row_hipo = "";
switch($ds_hipo[0][0])
	{
	case 1:
		$row_hipo = '<td>Hipoglicemia</td><td>Si</td>';
	break;
	case 2:
		$row_hipo = '<td>Hipoglicemia</td><td>No</td>';
	break;
	case 3:
		$row_hipo = '<td>Hipoglicemia</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_dislipidemia FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_disli = array();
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
                        $ds_disli[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_disli = false;
          $ds_disli_erro = $this->Db->ErrorMsg();
      } 
;
$row_disli = "";
switch($ds_disli[0][0])
	{
	case 1:
		$row_disli = '<td>Dislipidemia</td><td>Si</td>';
	break;
	case 2:
		$row_disli = '<td>Dislipidemia</td><td>No</td>';
	break;
	case 3:
		$row_disli = '<td>Dislipidemia</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_sconvulsivo FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_convul = array();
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
                        $ds_convul[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_convul = false;
          $ds_convul_erro = $this->Db->ErrorMsg();
      } 
;
$row_convul = "";
switch($ds_convul[0][0])
	{
	case 1:
		$row_convul = '<td>Sindrome Convulsivo</td><td>Si</td>';
	break;
	case 2:
		$row_convul = '<td>Sindrome Convulsivo</td><td>No</td>';
	break;
	case 3:
		$row_convul = '<td>Sindrome Convulsivo</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_svertiginoso FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_verti = array();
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
                        $ds_verti[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_verti = false;
          $ds_verti_erro = $this->Db->ErrorMsg();
      } 
;
$row_verti = "";
switch($ds_verti[0][0])
	{
	case 1:
		$row_verti = '<td>Sindrome Vertiginoso</td><td>Si</td>';
	break;
	case 2:
		$row_verti = '<td>Sindrome Vertiginoso</td><td>No</td>';
	break;
	case 3:
		$row_verti = '<td>Sindrome Vertiginoso</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_defvision FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_vision = array();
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
                        $ds_vision[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_vision = false;
          $ds_vision_erro = $this->Db->ErrorMsg();
      } 
;
$row_vision = "";
switch($ds_vision[0][0])
	{
	case 1:
		$row_vision = '<td>Defectos de visión</td><td>Si</td>';
	break;
	case 2:
		$row_vision = '<td>Defectos de visión</td><td>No</td>';
	break;
	case 3:
		$row_vision = '<td>Defectos de visión</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_defauditiva FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_audio = array();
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
                        $ds_audio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_audio = false;
          $ds_audio_erro = $this->Db->ErrorMsg();
      } 
;
$row_audio = "";
switch($ds_audio[0][0])
	{
	case 1:
		$row_audio = '<td>Deficiencia Auditiva</td><td>Si</td>';
	break;
	case 2:
		$row_audio = '<td>Deficiencia Auditiva</td><td>No</td>';
	break;
	case 3:
		$row_audio = '<td>Deficiencia Auditiva</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_fobialturas FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_fobia = array();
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
                        $ds_fobia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_fobia = false;
          $ds_fobia_erro = $this->Db->ErrorMsg();
      } 
;
$row_fobia = "";
switch($ds_fobia[0][0])
	{
	case 1:
		$row_fobia = '<td>Fobia a las alturas</td><td>Si</td>';
	break;
	case 2:
		$row_fobia = '<td>Fobia a las alturas</td><td>No</td>';
	break;
	case 3:
		$row_fobia = '<td>Fobia a las alturas</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_psiquiatricos FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_psqui = array();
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
                        $ds_psqui[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_psqui = false;
          $ds_psqui_erro = $this->Db->ErrorMsg();
      } 
;
$row_psqui = "";
switch($ds_psqui[0][0])
	{
	case 1:
		$row_psqui = '<td>Antecedentes Psiquiátricos</td><td>Si</td>';
	break;
	case 2:
		$row_psqui = '<td>Antecedentes Psiquiátricos</td><td>No</td>';
	break;
	case 3:
		$row_psqui = '<td>Antecedentes Psiquiátricos</td><td>No Aplica</td>';
	break;
	}
 
      $nm_select = "SELECT ante_otros FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_otros = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_otros[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_otros = false;
          $ds_otros_erro = $this->Db->ErrorMsg();
      } 
;
$row_otros = "";
if(!empty($ds_otros[0][0]))
	{
	$tit_otros = '<tr><td class = "tabulado_encabezado">Otros Antecedentes:</td></tr>';
	$row_otros = '<table>'.$tit_otros.'<tr><td class = "tabulado_datos">'.strip_tags($ds_otros[0][0],'<br>').'</td></tr></table>';
	}
else
	{
	$row_otros = "";
	}
$tit_antecedentes = '<h1 class = "titulo1" valign = "middle">ANTECEDENTES PERSONALES</h1>';
$row1_antecedentes = '<tr>'.$row_hta.$row_audio.'</tr>';
$row2_antecedentes = '<tr>'.$row_hipo.$row_vision.'</tr>';	
$row3_antecedentes = '<tr>'.$row_disli.$row_fobia.'</tr>';	
$row4_antecedentes = '<tr>'.$row_convul.$row_psqui.'</tr>';
$row5_antecedentes = '<tr>'.$row_verti.'<td></td>'.'</tr>';
$tab_antecedentes = $tit_antecedentes.'<table>'.$row1_antecedentes.$row2_antecedentes.$row3_antecedentes.$row4_antecedentes.$row5_antecedentes.'</table>'.$row_otros;
 
      $nm_select = "SELECT exa_osteomuscular FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_osteo = array();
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
$row_osteo = "";
switch($ds_osteo[0][0])
	{
	case 1:
		$row_osteo = '<td>Osteo</td><td>Normal</td>';
	break;
	case 2:
		$row_osteo = '<td>Osteo</td><td>Anormal</td>';
	break;
	case 3:
		$row_osteo = "";
	break;
	}
 
      $nm_select = "SELECT exa_vestibular  FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_vestibular = array();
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
                        $ds_vestibular[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_vestibular = false;
          $ds_vestibular_erro = $this->Db->ErrorMsg();
      } 
;
$row_vestibular = "";
switch($ds_vestibular[0][0])
	{
	case 1:
		$row_vestibular = '<td>Prueba Vestibular</td><td>Normal</td>';
	break;
	case 2:
		$row_vestibular = '<td>Prueba Vestibular</td><td>Anormal</td>';
	break;
	case 3:
		$row_vestibular = "";
	break;
	} 
 
      $nm_select = "SELECT exa_complementarios FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_comple = array();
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
                        $ds_comple[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_comple = false;
          $ds_comple_erro = $this->Db->ErrorMsg();
      } 
;
$row_comple = "";
switch($ds_comple[0][0])
	{
	case 1:
		$row_comple = '<td>Exámenes complementarios</td><td>Normal</td>';
	break;
	case 2:
		$row_comple = '<td>Exámenes complementarios</td><td>Anormal</td>';
	break;
	case 3:
		$row_comple = "";
	break;
	}  
 
      $nm_select = "SELECT exa_paraclinicos FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_para = array();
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
                        $ds_para[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_para = false;
          $ds_para_erro = $this->Db->ErrorMsg();
      } 
;
$row_para = "";
switch($ds_para[0][0])
	{
	case 1:
		$row_para = '<td>Exámenes Paraclínicos</td><td>Normal</td>';
	break;
	case 2:
		$row_para = '<td>Exámenes Paraclínicos</td><td>Anormal</td>';
	break;
	case 3:
		$row_para = "";
	break;
	} 
 
      $nm_select = "SELECT exa_otros FROM gs_anexo_alturas  WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_otros_c = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_otros_c[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_otros_c = false;
          $ds_otros_c_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_otros_c[0][0]))
	{
	$tit_otros_c = '<tr><td class = "tabulado_encabezado">Otros Exámenes:</td></tr>';
	$row_otros_c = '<table>'.$tit_otros_c.'<tr><td class = "tabulado_datos">'.$ds_otros_c[0][0].'</td></tr></table>';
	}
else
	{
	$row_otros_c = "";
	}
$tit_examenes = '<h1 class = "titulo1" valign = "middle">EXÁMENES COMPLEMENTARIOS</h1>';
$row1_exam = '<tr>'.$row_osteo.$row_comple.'</tr>';
$row2_exam = '<tr>'.$row_vestibular.$row_para.'</tr>';
$tab_examenes = $tit_examenes.'<table>'.$row1_exam.$row2_exam.'</table>'.$row_otros_c;

$ante_examenes = $tab_antecedentes.$tab_examenes;

return $ante_examenes;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function CHECK_SELECCION($titulo, $headers, $datos, $columnas, $ancho)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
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



$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function CONCEPTO($in_consulta, $in_control, $in_medico)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$hc = 1;
$ho = 1;
$cc = 1;
$co = 1;
$ac = 1;
$ao = 1;
$medico_tratante = $this->nombre_medico($in_medico);

 
      $nm_select = "SELECT tele_medicina FROM gs_agenda WHERE id IN(SELECT cita FROM gs_consulta WHERE consulta = $in_consulta AND control = $in_control)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tele = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tele[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tele = false;
          $ds_tele_erro = $this->Db->ErrorMsg();
      } 
;
if($ds_tele[0][0] == 0)
{
	$texto_concepto = "El servicio médico ocupacional de IMPACTO IPS con el/la Dr. ".$medico_tratante." Médico especialista en Salud Ocupacional, mediante el examen físico y revisión de exámenes complementarios correspondientes al mismo conceptua:";
}
else
{
	$texto_concepto = "El servicio médico ocupacional de IMPACTO IPS con el/la Dr. ".$medico_tratante." Médico especialista en Salud Ocupacional, mediante la valoración y la entrevista virtual en modalidad de Teleconsulta teniendo en cuenta lo establecido en la Resolución 2654 de 2019  del Ministerio de Salud y Protección Social conceptua:";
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
	$restriccion = $ds_restricciones[0][0];
else
	$restriccion = "";

$obs_restriccion = $ds_restricciones[0][1];
$concepto = $ds_concepto[0][0];
$observaciones = $ds_concepto[0][1];
$otro_concept = $ds_concepto[0][2];
$concepto_o = $ds_concepto[0][3];
if($concepto_o == 5)
	$concepto = $otro_concept;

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
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha_retiro,102), '.', '-') + ' ' + convert(char(8),fecha_retiro,20) FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fecha_retiro,121) FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT fecha_retiro FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_fecha = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_fecha[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_fecha = false;
          $ds_fecha_erro = $this->Db->ErrorMsg();
      } 
;
if($ds_fecha[0][0] != "0000-00-00")
{
	$info_basica = $ds_fecha ;
	$headers_info = array("Fecha de Retiro");
	$ancho[0] = 50;
	$titulo = "";
	$info_fecha = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,1,$ancho);
}
else
{
	$info_fecha = "";
}
if(!empty($ds_fecha[0][0]))
{
	$t_fecha = '<tr><td class = "titulo2">'.$info_fecha.'</td></tr>';
}
else
{
	$t_fecha = "";
}
 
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
$tabla_concepto = $table_title.'<table>'.$texto.$t_concepto.$t_restriccion.$t_observaciones.$t_fecha.$t_conpresunta.$t_obspresunta.$t_consecuelas.$t_obssecuelas.$t_concalificada.$t_obscalificada.$t_concomun.$t_obscomun.'</table>'.$linea;

 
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

$tabla_completa = $tabla_concepto.$tabla_requisitos;
 
      $nm_select = "SELECT lab_aptitud_especifica FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_enfasis = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_enfasis[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_enfasis = false;
          $ds_enfasis_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_enfasis[0][0]))	{
	$seleccionados = $ds_enfasis[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	$t_enfasis = "";
	$co = count($arr_selec) - 1;
	if(in_array("1",$arr_selec))
		$arr_selec = array();
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT tarea FROM gs_list_lab_aptitudespecifica WHERE  id_especifica ='$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ce1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ce1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ce1 = false;
          $ds_ce1_erro = $this->Db->ErrorMsg();
      } 
;
		$selected[0][$t] = $ds_ce1[0][0];
		if($t<$co)
			{
			if($t==0)
				$t_enfasis = " con énfasis en ".$selected[0][$t];
			else
				$t_enfasis = $t_enfasis.", ".$selected[0][$t];
			}
		else
			{
			if($t==0)
				$t_enfasis = " con énfasis en ".$selected[0][$t];
			else
				$t_enfasis = $t_enfasis." y ".$selected[0][$t];
			}
		$t= $t + 1;
	}
}
else
{
	$t_enfasis = "";
}
 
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
$texto_examenes = '<table><tr><td class = "titulo_foto">El concepto se emitió con base en los siguientes exámenes practicados:</td></tr></table>';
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
		$selected[0][$t] = "Examen médico ocupacional de ".$ds_ce[0][0].$t_enfasis;
		$encabezado[$t] = $ds_ce[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 100;
	$titulo = "";
	$info_proposito = $this->CHECK_SELECCION($titulo,$encabezado,$selected,1,$ancho);
	$info_proposito = $texto_examenes.$info_proposito;
}
else
{
	$info_proposito = "";
}

 
      $nm_select = "SELECT lab_paraclinicos FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_para = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_para[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_para = false;
          $ds_para_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_para[0][0]))	{
	$selecci = $ds_para[0][0];
	$arr_selecci = explode(";",$selecci);
	$t = 0;
	foreach($arr_selecci as $opcion)
	{
		 
      $nm_select = "SELECT paraclinico FROM gs_list_paraclinicos_lab WHERE  id_paraclinicos ='$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ce2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ce2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ce2 = false;
          $ds_ce2_erro = $this->Db->ErrorMsg();
      } 
;
		$sele[0][$t] = $ds_ce2[0][0];
		$encabezado[$t] = $ds_ce[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 50;
	$ancho[1] = 50;
	$titulo = "";
	$info_paracli = $this->CHECK_SELECCION($titulo,$encabezado,$sele,2,$ancho);
}
else
{
	$info_paracli = "";
}

$tabla_completa = $tabla_concepto.$tabla_requisitos.$info_proposito.$info_paracli;


return $tabla_completa;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function CONCEPTO_ALTURAS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT (SELECT concepto FROM gs_list_concepto_alturas WHERE id_concepto = concepto_aptitud) FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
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
	{
$tit_concepto = '<h1 class = "titulo1">CONCEPTO DE APTITUD PSICOFISICA</h1>';
$tab_concepto = $tit_concepto.'<table><tr><td class = "tabulado_titulo">'.$ds_concepto[0][0].'</td></tr></table>';
	}
else
	{
	$tab_concepto = "";
	}
return $tab_concepto;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function CONCEPTO_OSTEO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = resultado_examen), observaciones FROM gs_osteomuscular WHERE consulta = $in_consulta AND control = $in_control"; 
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
	{
$tit_concepto = '<table><tr><td class = "tabulado_titulo" width = "35%">RESULTADO EXAMEN OSTEOMUSCULAR:</td><td class = "tabulado_titulo" width = "65%">'.$ds_concepto[0][0].'</td></tr></table>';
$tab_concepto = $tit_concepto;
	}
else
	{
	$tab_concepto = "";
	}
if(!empty($ds_concepto[0][1]))
	{
$tit_observa = '<table><tr><td class = "tabulado_titulo">Observaciones</td></tr></table>';
$tab_observa = $tit_observa.'<table><tr><td class = "tabulado_datos">'.$ds_concepto[0][1].'</td></tr></table>';
	}
else
	{
	$tab_observa = "";
	}


return $tab_concepto.$tab_observa;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function CONVERTIR_IMAGEN($archivo)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro']='off';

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


$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function DATOS_GENERALES($in_consulta, $in_control, $in_medico)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  

$title1 = '<h1 class = "titulo3">DATOS GENERALES DE LA CONSULTA</h1>';
 
      $nm_select = "SELECT `fecha`, (SELECT nombre FROM departamento WHERE iddepartamento = departamento), (SELECT nombremunicipio FROM municipio WHERE  idmunicipios = `ciudad`) FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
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
$headers_info = array("Fecha", "Departamento", "Ciudad");
$ancho[0] = 34;
$ancho[1] = 33;
$ancho[2] = 33;
$titulo = "";
$info_cons = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
 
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
	$info_acompa = "";
}
 
      $nm_select = "SELECT `id_portafolio`, `convenio`, consulta FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $infoservicio = array();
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
$headers_info = array("Consulta", "Convenio", "Código");
$ancho[0] = 50;
$ancho[1] = 30;
$ancho[2] = 20;
$titulo = "";

$info_servicios = $this->ORGANIZA_DATOS($titulo,$headers_info,$info_basica,3,$ancho);
 
      $nm_select = "SELECT login FROM sec_users WHERE name = '$in_medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_idmedico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_idmedico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_idmedico = false;
          $ds_idmedico_erro = $this->Db->ErrorMsg();
      } 
;
$id_med = $ds_idmedico[0][0];
$medico_tratante = $this->nombre_medico($id_med);
 
      $nm_select = "SELECT registro_gs FROM proveedores WHERE idproveedores = '$in_medico'"; 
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
$datos_generales = $title1.$info_cons.$info_acompa.$info_servicios.$info_medico;
return $datos_generales;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function ESTILO_CSS()
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$estilo = 
'<html>
<head>
<style>
.tabla_titulo{
width: 100%;
font-weight: bold;
border-collapse: collapse;
border: 1px solid black;
padding: 1px 1px 1px 1px;
text-align: center;
background-color: lightgray;
}
.titulo1{
width: 100%;
font-weight: bold;
font-size: 10px;
border: 1px solid black;
vertical-align: bottom !important;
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
padding: 1px 1px 1px 1px;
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
.texto_datos {
padding: 2px;
border-collapse: collapse;
border: none;
vertical-align: middle;
text-align: justify;
}
</style>
</head>
</html>';
return $estilo;

$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function EXAMEN_FISICO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = fuerza), fuerza_obs, (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = sensibilidad), sensibilidad_obs, (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = motilidad), motilidad_obs, (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = marcha), marcha_obs, (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = columna), columna_obs, (SELECT estado FROM gs_list_normalidad WHERE id_normalidad = reflejos), reflejos_obs FROM gs_osteomuscular WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_fisico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_fisico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_fisico = false;
          $ds_fisico_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($ds_fisico[0][0]))
{$fuerza = '<tr><td width = "25%">Fuerza</td><td width = "10%">'.$ds_fisico[0][0].'</td><td width = "65%">'.$ds_fisico[0][1].'</td></tr>';}
else
{$fuerza = "";}
if(!empty($ds_fisico[0][2]))
{$sensibilidad = '<tr><td width = "25%">Sensibilidad</td><td width = "10%">'.$ds_fisico[0][2].'</td><td width = "65%">'.$ds_fisico[0][3].'</td></tr>';}
else
{$sensibilidad = "";}
if(!empty($ds_fisico[0][4]))
{$motilidad = '<tr><td width = "25%">Motilidad</td><td width = "10%">'.$ds_fisico[0][4].'</td><td width = "65%">'.$ds_fisico[0][5].'</td></tr>';}
else
{$motilidad = "";}
if(!empty($ds_fisico[0][6]))
{$marcha = '<tr><td width = "25%">Marcha</td><td width = "10%">'.$ds_fisico[0][6].'</td><td width = "65%">'.$ds_fisico[0][7].'</td></tr>';}
else
{$marcha = "";}
if(!empty($ds_fisico[0][8]))
{$columna = '<tr><td width = "25%">Columna Vertebral</td><td width = "10%">'.$ds_fisico[0][8].'</td><td width = "65%">'.$ds_fisico[0][9].'</td></tr>';}
else
{$columna = "";}
if(!empty($ds_fisico[0][10]))
{$reflejos = '<tr><td width = "25%">Reflejos OT</td><td width = "10%">'.$ds_fisico[0][10].'</td><td width = "65%">'.$ds_fisico[0][11].'</td></tr>';}
else
{$reflejos = "";}
$title1 = '<h1 class = "titulo1">EXAMEN FISICO</h1>';
$tab_fisico = $title1.'<table>'.$fuerza.$sensibilidad.$motilidad.$marcha.$columna.$reflejos.'</table>';

return $tab_fisico;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function EXPOSICION_RIESGO($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$a1=1;$a2=1;$a3=1;
 
      $nm_select = "SELECT antecedentes_osteo FROM gs_osteomuscular WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_riesgo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_riesgo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_riesgo = false;
          $ds_riesgo_erro = $this->Db->ErrorMsg();
      } 
;
$title1 = '<h1 class = "titulo1">ANTECEDENTES DE EXPOSICION A FACTORES DE RIESGO</h1>';
$subtit1 = '<table><tr><td class = "titulo2">Factores de Riesgo</td></tr></table>';
if(!empty($ds_riesgo[0][0]))	{
	$a1=0;
	$seleccionados = $ds_riesgo[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT antecedente FROM gs_list_antecedentes WHERE id_antecedentes ='$opcion'"; 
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
	$titulo = "";
	$info_riesgo = $this->CHECK_SELECCION($titulo,$encabezado,$selected,3,$ancho);
	$info_riesgo = $subtit1.$info_riesgo;
}
else
{
	$info_riesgo = "";
}

 
      $nm_select = "SELECT antecedentes_carga FROM gs_osteomuscular WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cargas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cargas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cargas = false;
          $ds_cargas_erro = $this->Db->ErrorMsg();
      } 
;
$subtit2 = '<table><tr><td class = "titulo2">Manejo de Cargas</td></tr></table>';
if(!empty($ds_cargas[0][0]))	{
	$a2=0;
	$seleccionados = $ds_cargas[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT manejo FROM gs_list_manejo_carga WHERE id_manejo ='$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ca = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ca = false;
          $ds_ca_erro = $this->Db->ErrorMsg();
      } 
;
		$selectedc[0][$t] = $ds_ca[0][0];
		$encabezadoc[$t] = $ds_ca[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$titulo = "";
	$info_cargas = $this->CHECK_SELECCION($titulo,$encabezadoc,$selectedc,3,$ancho);
	$info_cargas = $subtit2.$info_cargas;
}
else
{
	$info_cargas = "";
}

$imprime = $a1*$a2*$a3;

if($imprime == 0)
	{
	$tab_ante = $title1.$info_riesgo.$info_cargas;
	}	
else
	$tab_ante = "";
$b1 = 1;
 
      $nm_select = "SELECT antecedentes_carga FROM gs_osteomuscular WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cargas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cargas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cargas = false;
          $ds_cargas_erro = $this->Db->ErrorMsg();
      } 
;
$subtit2 = '<table><tr><td class = "titulo2">Manejo de Cargas</td></tr></table>';
if(!empty($ds_cargas[0][0]))	{
	$b1=0;
	$seleccionados = $ds_cargas[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT manejo FROM gs_list_manejo_carga WHERE id_manejo ='$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ca = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ca = false;
          $ds_ca_erro = $this->Db->ErrorMsg();
      } 
;
		$selectedc[0][$t] = $ds_ca[0][0];
		$encabezadoc[$t] = $ds_ca[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$titulo = "";
	$info_cargas = $this->CHECK_SELECCION($titulo,$encabezadoc,$selectedc,3,$ancho);
	$info_cargas = $subtit2.$info_cargas;
}
else
{
	$info_cargas = "";
}

$imprime = $b1;

if($imprime == 0)
	{
	$tab_ante = $title1.$info_riesgo.$info_cargas;
	}	
else
	$tab_ante = "";
 
      $nm_select = "SELECT antecedentes_otros FROM gs_osteomuscular WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_observa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_observa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_observa = false;
          $ds_observa_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_observa[0][0]))	{
	$subtit3 = '<table><tr><td class = "titulo2">Observaciones</td></tr></table>';
	$ante_observa = $subtit3.'<table><tr><td class = "tabulado_datos">'.$ds_observa[0][0].'</td></tr></table>';
}
else
{
	$ante_observa = "";
}
 
      $nm_select = "SELECT sintomas FROM gs_osteomuscular WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_sintomas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_sintomas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_sintomas = false;
          $ds_sintomas_erro = $this->Db->ErrorMsg();
      } 
;
$title2 = '<h1 class = "titulo1">SINTOMAS Y PARTE CORPORAL AFECTADOS</h1>';
if(!empty($ds_sintomas[0][0]))	{
	$a3=0;
	$seleccionados = $ds_sintomas[0][0];
	$arr_selec = explode(";",$seleccionados);
	$t = 0;
	foreach($arr_selec as $opcion)
	{
		 
      $nm_select = "SELECT sintoma FROM gs_list_sintomas WHERE id_sintomas ='$opcion'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cb = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cb[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cb = false;
          $ds_cb_erro = $this->Db->ErrorMsg();
      } 
;
		$selecteds[0][$t] = $ds_cb[0][0];
		$encabezados[$t] = $ds_cb[0][0];
		$t= $t + 1;
	}
	$ancho[0] = 20;
	$ancho[1] = 20;
	$ancho[2] = 20;
	$titulo = "";
	$info_sintomas = $this->CHECK_SELECCION($titulo,$encabezados,$selecteds,3,$ancho);
	$info_sintomas = $title2.$info_sintomas;
}
else
{
	$info_sintomas = "";
}
 
      $nm_select = "SELECT sintomas_otros FROM gs_osteomuscular WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_obsesintoma = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_obsesintoma[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_obsesintoma = false;
          $ds_obsesintoma_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_obsesintoma[0][0]))	{
	$subtit4 = '<table><tr><td class = "titulo2">Observaciones</td></tr></table>';
	$ante_obsintoma = $subtit4.'<table><tr><td class = "tabulado_datos">'.$ds_obsesintoma[0][0].'</td></tr></table>';
}
else
{
	$ante_obsintoma = "";
}
$imprime = $a1*$a2*$a3*$b1;

$tab_ante = $title1.$info_riesgo.$info_cargas.$ante_observa.$info_sintomas.$ante_obsintoma;

return $tab_ante;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function FIRMA($in_consulta, $in_control, $in_medico, $in_paciente)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro']='off';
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
	$ruta_entorno = $this->RUTA_IMAGENES(2);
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
		$ruta_entorno = $this->RUTA_IMAGENES(2);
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
	$ruta_firma = $this->RUTA_IMAGENES(2);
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
	
	
	$texto = '<h1 class = "titulo3">  </h1><table><tr><td class = "texto_datos">La presente certificación se expide con previo consentimiento del paciente abajo firmante y con base en la historia clínica ocupacional, la cual es de caracter confidencial</td></tr></table>';
	$sign = '<table class = "tabla_firma"><tr><td><img src="'.$ruta_signa.'" width="180" height="60" border="0"/></td><td><img src="'.$ruta_signa_pac.'" width="180" height="60" border="0"/></td></tr></table>';
	$texto_sign ='<table class = "td_firma"><tr><td>'.$medico_tratante.'</td><td>'.$nom_paciente.'</td></tr><tr><td>'.$registromd.'</td><td>'.$info_paciente.'</td></tr></table>';
	$signature = $texto.$sign.$texto_sign;
}
return $signature;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function FIRMA_PACIENTE($imgStr, $nombre_archivo)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
?>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'signature', 'jSignature/libs/jquery.js'); ?>"> </script>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'signature', 'jSignature/src/jSignature.js'); ?>"> 
</script>
<?php
$ruta = sc_url_library('prj', 'signature', 'jSignature/extras/SignatureDataConversion_PHP/core/jSignature_Tools_Base30.php');
require_once($ruta);

$ruta_archivo = $this->RUTA_IMAGENES(1);
$filename = $ruta_archivo.'firmas_paciente/'.$nombre_archivo; 
$this->base30_to_jpeg($imgStr,$filename);

return;


$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function INFORMACION_PACIENTE($in_consulta, $in_control, $in_pac)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  


 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),DATE(fecha),102), '.', '-') + ' ' + convert(char(8),DATE(fecha),20) as sc_alias_0 FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),DATE(fecha),121) as sc_alias_0 FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT DATE(fecha) FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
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
 
      $nm_select = "SELECT foto_paciente FROM gs_identificacion_pac WHERE id_paciente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_foto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_foto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_foto = false;
          $ds_foto_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($ds_foto ))
{
	$ruta = $this->RUTA_IMAGENES(2);
	$ruta_foto = $ruta."fotos_paciente/".$ds_foto[0][0].".png";		
	if(file_exists($ruta_foto))
	{
		$ruta_foto = $ruta_foto;
	}
	else
	{
		 
      $nm_select = "SELECT archivo FROM gs_configuracion_imagenes WHERE id_imagen = 7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_photo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_photo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_photo = false;
          $ds_photo_erro = $this->Db->ErrorMsg();
      } 
;
		$foto_defecto = $ds_photo[0][0];
		$carpeta = "imgImagen_Corporativa";
		$ruta_entorno = $this->RUTA_IMAGENES(2);
		$ruta_foto = $ruta_entorno.$carpeta."/".$foto_defecto; 	
	}
}
else
{
	 
      $nm_select = "SELECT archivo FROM gs_configuracion_imagenes WHERE id_imagen = 7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_photo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_photo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_photo = false;
          $ds_photo_erro = $this->Db->ErrorMsg();
      } 
;
	$foto_defecto = $ds_photo[0][0];
	$carpeta = "imgImagen_Corporativa";
	$ruta_entorno = $this->RUTA_IMAGENES(2);
	$ruta_foto = $ruta_entorno.$carpeta."/".$foto_defecto; 
}



$info_basica = $ds_infocert ;
$headers_info = array("FECHA DE CERTIFICADO:");
$ancho[0] = 50;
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
$title1 = '<table><tr><td class = "titulo_foto">CERTIFICADO EMITIDO PARA:</td></tr></table>';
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
	$ancho[0] = 50;
	$titulo = "";
	$info_proposito = $this->CHECK_SELECCION($titulo,$encabezado,$selected,1,$ancho);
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

$info_empresa = '<table><tr><td class = "tabulado_encabezado">EMPRESA DONDE TRABAJÓ, TRABAJA O TRABAJARÁ</td></tr><tr><td class = "tabulado_datos">'.$ds_empresa[0][0].'</td></tr><tr><td class = "tabulado_encabezado">CARGO QUE OCUPÓ, OCUPA U OCUPARÁ</td></tr>
<tr><td class = "tabulado_datos">'.$ds_empresa[0][1].'</td></tr></table>';

$foto = '<img src='.'"'.$ruta_foto.'"'.' width = "130px">';
$datos_certificado = '<table><tr><td style = "width: 60%;">'.$datos_fecha.$info_proposito.$info_empresa.'</td><td style = "vertical-align: top; text-align: right; width: 40%;">'.$foto.'</td></tr></table>';

 
      $nm_select = "SELECT razon_social, CONCAT((SELECT cod2 FROM tipo_identifica  WHERE idtipo_identifica = tipo_identi), identificacion), (SELECT nombre FROM estado_civil  WHERE estado_civil= idt),  (SELECT nombre FROM estado_sexo WHERE id = sexo), ocupacion_gs FROM clientes WHERE  id_cliente = $in_pac"; 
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
 
      $nm_select = "SELECT edad FROM gs_consulta WHERE consulta = $in_consulta and control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_edad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_edad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_edad = false;
          $ds_edad_erro = $this->Db->ErrorMsg();
      } 
;
$edad = $ds_edad[0][0];
$info_basica = $infopaci ;
$info_basica[0][5] = $edad;
$headers_info = array("Nombre del Paciente", "Documento de Identificación", "Estado Civil", "Sexo", "Ocupación","Edad");
$ancho[0] = 34;
$ancho[1] = 33;
$ancho[2] = 33;

$titulo = "DATOS GENERALES DEL TRABAJADOR";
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

 
      $nm_select = "SELECT (SELECT name FROM country WHERE pais =  id), (SELECT nombre FROM departamento WHERE iddepartamento = departamento), (SELECT nombremunicipio FROM municipio WHERE idmunicipios = municipio), direccion, mail, celular FROM clientes WHERE id_cliente = $in_pac"; 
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

$info_paciente = $datos_certificado.$datos_generales.$datos_contacto;
return $info_paciente;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function MANIOBRAS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT (SELECT resultado FROM gs_list_positivo WHERE id_positivo = tinel_manos), tinelmanos_obs, (SELECT resultado FROM gs_list_positivo WHERE id_positivo = phanel_manos), phanelmanos_obs, (SELECT resultado FROM gs_list_positivo WHERE id_positivo = filkestein), filkestein_obs, (SELECT resultado FROM gs_list_positivo WHERE id_positivo = hombros), hombros_obs, (SELECT resultado FROM gs_list_positivo WHERE id_positivo = rodillas_cajon), rodillascajon_obs, (SELECT resultado FROM gs_list_positivo WHERE id_positivo = rodillas_bostezo), rodillasostezo_obs, (SELECT resultado FROM gs_list_positivo WHERE id_positivo = lasegue), lasegue_obs FROM gs_osteomuscular WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maniobras = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_maniobras[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_maniobras = false;
          $ds_maniobras_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($ds_maniobras[0][0]))
{$tinel = '<tr><td width = "25%">Tinel Manos</td><td width = "10%">'.$ds_maniobras[0][0].'</td><td width = "65%">'.$ds_maniobras[0][1].'</td></tr>';}
else
{$tinel = "";}
if(!empty($ds_maniobras[0][2]))
{$phanel = '<tr><td width = "25%">Phanel Manos</td><td width = "10%">'.$ds_maniobras[0][2].'</td><td width = "65%">'.$ds_maniobras[0][3].'</td></tr>';}
else
{$phanel = "";}
if(!empty($ds_maniobras[0][4]))
{$filkestein = '<tr><td width = "25%">Filkestein</td><td width = "10%">'.$ds_maniobras[0][4].'</td><td width = "65%">'.$ds_maniobras[0][5].'</td></tr>';}
else
{$filkestein = "";}
if(!empty($ds_maniobras[0][6]))
{$hombros = '<tr><td width = "25%">Maniobras para Hombros</td><td width = "10%">'.$ds_maniobras[0][6].'</td><td width = "65%">'.$ds_maniobras[0][7].'</td></tr>';}
else
{$hombros = "";}
if(!empty($ds_maniobras[0][8]))
{$cajon = '<tr><td width = "25%">Signo del Cajón de Rodillas</td><td width = "10%">'.$ds_maniobras[0][8].'</td><td width = "65%">'.$ds_maniobras[0][9].'</td></tr>';}
else
{$cajon = "";}
if(!empty($ds_maniobras[0][10]))
{$bostezo = '<tr><td width = "25%">Signo del Bostezo de Rodillas</td><td width = "10%">'.$ds_maniobras[0][10].'</td><td width = "65%">'.$ds_maniobras[0][11].'</td></tr>';}
else
{$bostezo = "";}
if(!empty($ds_maniobras[0][12]))
{$lasegue = '<tr><td width = "25%">Signo Lasegue</td><td width = "10%">'.$ds_maniobras[0][12].'</td><td width = "65%">'.$ds_maniobras[0][13].'</td></tr>';}
else
{$lasegue = "";}
$title1 = '<h1 class = "titulo1">MANIOBRAS ESPECIALES</h1>';
$tab_maniobras = $title1.'<table>'.$tinel.$phanel.$filkestein.$hombros.$cajon.$bostezo.$lasegue.'</table>';

return $tab_maniobras;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function ORGANIZA_DATOS($titulo, $headers, $datos, $columnas, $ancho)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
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



$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function RECOMENDACIONES($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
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
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function RECOMENDACIONES_ALTURAS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
 
      $nm_select = "SELECT restricciones FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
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
	$tit_restricciones = '<tr><td class = "titulo2">Restricciones Médico Ocupacionales</td></tr>';
	$restricciones  = '<table>'.$tit_restricciones.'<tr><td>'.strip_tags($ds_restricciones[0][0], '<br>').'</td></tr></table>';
	}
else
	{
	$restricciones = "";
	}
 
      $nm_select = "SELECT recomendaciones FROM gs_anexo_alturas WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_recomendaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_recomendaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_recomendaciones = false;
          $ds_recomendaciones_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_recomendaciones[0][0]))
	{
	$tit_recomendaciones = '<tr><td class = "titulo2">Recomendaciones y Observaciones Generales</td></tr>';
	$recomendaciones  = '<table>'.$tit_recomendaciones.'<tr><td>'.strip_tags($ds_recomendaciones[0][0], '<br>').'</td></tr></table>';
	}
else
	{
	$recomendaciones = "";
	}
$rec_tabla = $restricciones.$recomendaciones;
return $rec_tabla;
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function RUTA_IMAGENES($sel_entorno)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
switch($sel_entorno)
	{
	case 1: 
			$ruta_archivo = "../../../file/";
	break;
		
	case 2: 
			$ruta_archivo = $_SERVER['DOCUMENT_ROOT']."_lib/file/";
	break;  
	}

return $ruta_archivo;


$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function TABLA($titulo, $header, $datos, $ancho)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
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



$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function base30_to_jpeg($base30_string, $output_file) {
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
	$data = str_replace('data:image/jsignature;base30,', '', $base30_string);
	$converter = new jSignature_Tools_Base30();
	$raw = $converter->Base64ToNative($data);
	$width = 0;
	$height = 0;
	foreach($raw as $line)
	{
		if (max($line['x'])>$width)$width=max($line['x']);
		if (max($line['y'])>$height)$height=max($line['y']);
	}

	$im = imagecreatetruecolor($width+20,$height+20);

	imagesavealpha($im, true);
	$trans_colour = imagecolorallocatealpha($im, 255, 255, 255, 127);
	imagefill($im, 0, 0, $trans_colour);
	imagesetthickness($im, 2);
	$black = imagecolorallocate($im, 0, 0, 0);   
	for ($i = 0; $i < count($raw); $i++)
	{
		for ($j = 0; $j < count($raw[$i]['x']); $j++)
		{
			if ( ! isset($raw[$i]['x'][$j])) 
				break;
			if ( ! isset($raw[$i]['x'][$j+1])) 
				imagesetpixel ( $im, $raw[$i]['x'][$j], $raw[$i]['y'][$j], $black); 
			else
				imageline($im, $raw[$i]['x'][$j], $raw[$i]['y'][$j], $raw[$i]['x'][$j+1], $raw[$i]['y'][$j+1], $black);
		}
	} 

	$ifp = fopen($output_file, "wb"); 
	imagepng($im, $output_file);
	fclose($ifp);  
	imagedestroy($im);

	return $output_file; 

$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['contr_erro'] = 'off';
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
            nm_limpa_str_gs_blank_pdf_certificado_new($nmgp_val);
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
            nm_limpa_str_gs_blank_pdf_certificado_new($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "gs_blank_pdf_certificado_new") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['gs_blank_pdf_certificado_new']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["cert_paciente"])) 
   {
       $_SESSION["cert_paciente"] = $_POST["cert_paciente"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_paciente"]);
   }
   if (isset($_GET["cert_paciente"])) 
   {
       $_SESSION["cert_paciente"] = $_GET["cert_paciente"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_paciente"]);
   }
   if (!isset($_SESSION["cert_paciente"])) 
   {
       $_SESSION["cert_paciente"] = "";
   }
   if (isset($_POST["cert_consulta"])) 
   {
       $_SESSION["cert_consulta"] = $_POST["cert_consulta"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_consulta"]);
   }
   if (isset($_GET["cert_consulta"])) 
   {
       $_SESSION["cert_consulta"] = $_GET["cert_consulta"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_consulta"]);
   }
   if (!isset($_SESSION["cert_consulta"])) 
   {
       $_SESSION["cert_consulta"] = "";
   }
   if (isset($_POST["cert_control"])) 
   {
       $_SESSION["cert_control"] = $_POST["cert_control"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_control"]);
   }
   if (isset($_GET["cert_control"])) 
   {
       $_SESSION["cert_control"] = $_GET["cert_control"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_control"]);
   }
   if (!isset($_SESSION["cert_control"])) 
   {
       $_SESSION["cert_control"] = "";
   }
   if (isset($_POST["cert_alturas"])) 
   {
       $_SESSION["cert_alturas"] = $_POST["cert_alturas"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_alturas"]);
   }
   if (isset($_GET["cert_alturas"])) 
   {
       $_SESSION["cert_alturas"] = $_GET["cert_alturas"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_alturas"]);
   }
   if (!isset($_SESSION["cert_alturas"])) 
   {
       $_SESSION["cert_alturas"] = "";
   }
   if (isset($_POST["cert_osteo"])) 
   {
       $_SESSION["cert_osteo"] = $_POST["cert_osteo"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_osteo"]);
   }
   if (isset($_GET["cert_osteo"])) 
   {
       $_SESSION["cert_osteo"] = $_GET["cert_osteo"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_osteo"]);
   }
   if (!isset($_SESSION["cert_osteo"])) 
   {
       $_SESSION["cert_osteo"] = "";
   }
   if (isset($_POST["pdf"])) 
   {
       $_SESSION["pdf"] = $_POST["pdf"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["pdf"]);
   }
   if (isset($_GET["pdf"])) 
   {
       $_SESSION["pdf"] = $_GET["pdf"];
       nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["pdf"]);
   }
   if (!isset($_SESSION["pdf"])) 
   {
       $_SESSION["pdf"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "gs_blank_pdf_certificado_new";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'gs_blank_pdf_certificado_new' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('gs_blank_pdf_certificado_new' == $sReferer || 'gs_blank_pdf_certificado_new_' == substr($sReferer, 0, 29))
       {
           $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'gs_blank_pdf_certificado_new')
   {
       $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['gs_blank_pdf_certificado_new']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/gs_blank_pdf_certificado_new_erro.php");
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
                nm_limpa_str_gs_blank_pdf_certificado_new($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($cert_paciente)) 
       {
           $_SESSION['cert_paciente'] = $cert_paciente;
           nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_paciente"]);
       }
       if (isset($cert_consulta)) 
       {
           $_SESSION['cert_consulta'] = $cert_consulta;
           nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_consulta"]);
       }
       if (isset($cert_control)) 
       {
           $_SESSION['cert_control'] = $cert_control;
           nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_control"]);
       }
       if (isset($cert_alturas)) 
       {
           $_SESSION['cert_alturas'] = $cert_alturas;
           nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_alturas"]);
       }
       if (isset($cert_osteo)) 
       {
           $_SESSION['cert_osteo'] = $cert_osteo;
           nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["cert_osteo"]);
       }
       if (isset($pdf)) 
       {
           $_SESSION['pdf'] = $pdf;
           nm_limpa_str_gs_blank_pdf_certificado_new($_SESSION["pdf"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_gs_blank_pdf_certificado_new = new gs_blank_pdf_certificado_new_apl();
   $contr_gs_blank_pdf_certificado_new->controle();
//
   function nm_limpa_str_gs_blank_pdf_certificado_new(&$str)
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

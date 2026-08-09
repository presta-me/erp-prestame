<?php
   include_once('balance_general_comparativo_mensual_session.php');
   @session_start() ;
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_doc']        = "";
//
class balance_general_comparativo_mensual_ini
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
//
   function init($Tp_init = "")
   {
       global
             $nm_url_saida, $nm_apl_dependente, $script_case_init, $nmgp_opcao;

      if (!function_exists("sc_check_mobile"))
      {
          include_once("../_lib/lib/php/nm_check_mobile.php");
      }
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
      $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "balance_general_comparativo_mensual"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "edergarces"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20160820"; 
      $this->nm_hr_criacao   = "104015"; 
      $this->nm_autor_alt    = "admin"; 
      $this->nm_dt_ult_alt   = "20180808"; 
      $this->nm_hr_ult_alt   = "142355"; 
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
      //check publication with the prod
      $str_path_apl_url = $_SERVER['PHP_SELF'];
      $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
      $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
      $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
      $str_path_apl_dir = substr($str_path_sys, 0, strrpos($str_path_sys, "/"));
      $str_path_apl_dir = substr($str_path_apl_dir, 0, strrpos($str_path_apl_dir, "/")+1);
      //check prod
      if(empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_prod']))
      {
              /*check prod*/$_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
      }
      //check img
      if(empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imagens']))
      {
              /*check img*/$_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
      }
      //check tmp
      if(empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imag_temp']))
      {
              /*check tmp*/$_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
      }
      //check doc
      if(empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_doc']))
      {
              /*check doc*/$_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
      }
      //end check publication with the prod
      $this->sc_site_ssl     = $this->appIsSsl();
      $this->sc_protocolo    = $this->sc_site_ssl ? 'https://' : 'http://';
      $this->sc_protocolo    = "";
      $this->path_prod       = $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_imag_temp'];
      $this->path_doc        = $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_path_doc'];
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/balance_general_comparativo_mensual';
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
          include_once("balance_general_comparativo_mensual_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['ancor_save'] = $_POST['ancor_save'];
          $oJson = new Services_JSON();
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
                      $this->Arr_result['redirInfo']['script_case_session'] = session_id();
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
      global $under_dashboard, $dashboard_app, $own_widget, $parent_widget, $compact_mode;
      if (!isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['compact_mode']    = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["balance_general_comparativo_mensual"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["balance_general_comparativo_mensual"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']))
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
      $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['path_doc'] = $this->path_doc; 
      $_SESSION['scriptcase']['nm_path_prod'] = $this->root . $this->path_prod . "/"; 
      if (empty($this->path_imag_cab))
      {
          $this->path_imag_cab = $this->path_img_global;
      }
      if (!is_dir($this->root . $this->path_prod))
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family: Arial, sans-serif; font-size: 11px; color: #222; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_disabled { font-family: Arial, sans-serif; font-size: 11px; color: #999999; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_onmousedown { font-family: Arial, sans-serif; font-size: 11px; color: #222; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_onmouseover { font-family: Arial, sans-serif; font-size: 11px; color: #222; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_small { font-family: Tahoma, Arial, sans-serif; font-size: 8px; color: #000000; font-weight: normal; background-color: #EEEEEE; border-style: solid; border-width: 1px; padding: 4px 8px;  }";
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
          if (!$_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "balance_general_comparativo_mensual_erro.class.php"); 
      $this->Erro = new balance_general_comparativo_mensual_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('balance_general_comparativo_mensual'); 
// 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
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
      $this->regionalDefault();
      $this->Str_btn_grid    = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
      $this->Str_btn_css     = trim($str_button) . "/" . trim($str_button) . ".css";
      include($this->path_btn . $this->Str_btn_grid);
      $_SESSION['scriptcase']['erro']['str_schema_dir'] = $this->str_schema_all . "_error" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
      $this->sc_tem_trans_banco = false;
      $this->nm_bases_access     = array("access", "ado_access");
      $this->nm_bases_db2        = array("db2", "db2_odbc", "odbc_db2", "odbc_db2v6", "pdo_db2_odbc", "pdo_ibm");
      $this->nm_bases_ibase      = array("ibase", "firebird", "pdo_firebird", "borland_ibase");
      $this->nm_bases_informix   = array("informix", "informix72", "pdo_informix");
      $this->nm_bases_mssql      = array("mssql", "ado_mssql", "odbc_mssql", "mssqlnative", "pdo_sqlsrv", "pdo_dblib");
      $this->nm_bases_mysql      = array("mysql", "mysqlt", "mysqli", "maxsql", "pdo_mysql");
      $this->nm_bases_postgres   = array("postgres", "postgres64", "postgres7", "pdo_pgsql");
      $this->nm_bases_oracle     = array("oci8", "oci805", "oci8po", "odbc_oracle", "oracle", "pdo_oracle");
      $this->sqlite_version      = "old";
      $this->nm_bases_sqlite     = array("sqlite", "sqlite3", "pdosqlite");
      $this->nm_bases_sybase     = array("sybase", "pdo_sybase_odbc", "pdo_sybase_dblib");
      $this->nm_bases_vfp        = array("vfp");
      $this->nm_bases_odbc       = array("odbc");
      $this->nm_bases_progress     = array("progress", "pdo_progress_odbc");
      $this->nm_bases_all        = array_merge($this->nm_bases_access, $this->nm_bases_db2, $this->nm_bases_ibase, $this->nm_bases_informix, $this->nm_bases_mssql, $this->nm_bases_mysql, $this->nm_bases_postgres, $this->nm_bases_oracle, $this->nm_bases_sqlite, $this->nm_bases_sybase, $this->nm_bases_vfp, $this->nm_bases_odbc, $this->nm_bases_progress);
      $this->nm_font_ttf = array("ar", "ja", "pl", "ru", "sk", "thai", "zh_cn", "zh_hk", "cz", "el", "ko", "mk");
      $this->nm_ttf_arab = array("ar");
      $this->nm_ttf_jap  = array("ja");
      $this->nm_ttf_rus  = array("pl", "ru", "sk", "cz", "el", "mk");
      $this->nm_ttf_thai = array("thai");
      $this->nm_ttf_chi  = array("zh_cn", "zh_hk", "ko");
      $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcJeDQFGHABYVWJsHuzGVcXKDuX7HMX7HQNwZ1F7DSrYD5F7HgvCHArCHEXCHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWJeHMBiD9BsVIraD1rwV5X7HgBeHErsDWFqVoJeHQBiH9X7HABYV5FGHuBYZSJ3V5FYHMBqDcNmZ1B/HAzGZMXGHgBeVkJGDWXCHIJsD9XsZ9JeD1BeD5F7DMvmVcFKDWFYVorqDcNwH9B/HAN7D5XGDEBOZSXeV5XCZuJsDcBwDuFaHAveD5NUHgNKDkBOV5FYHMBiHQFYH9B/HAN7D5NUDEBOHEFiDWX7VoBiDcJeZSX7HABYV5raHgrKDkBODWFYDoJsDcJUZ1FaHAN7D5NUDEBOHENiV5FaDoF7D9XsZSX7Z1BYV5JeHgvsVcFCDWJeVoB/D9BiZ1F7DSrYZMBqDEBOZSJqV5FaVoFGDcBwDQX7Z1N7V5BqHuBYVcBODWFaDoJeHQFYZSFaHArKV5XGDErKHErCDWF/VoBiDcJUZSX7Z1BYHuFaDMzGDkBsDuFqDoJeD9BsZ1F7Z1rYHuJsDEvsHErsDWr/HMJeD9JKZSBiDSN7D5FaDMvmVcFKV5BmVoBqD9BsZkFGHArKHuBOHgBYVkJ3DWFqDoJsHQXsDuFaDSNaVWJeDMrwV9BUH5B7VENUHQXOZSBODSvmZMXGHgvCHArCV5XCHINUHQJKH9BiZ1N7HuFUDMrwV9FeV5FYHMraHQBsVINUHAN7HQNUDMrYZSXeDuFYVoXGDcJeZ9rqD1BeHuX7DMvsVIBsDuFqHIX7HQNwZSBOHAN7HuFUHgvCHArsHEFqHMJwHQXsDQFaZ1vCVWJsDMrwVcB/H5XCHIraDcFYZ1BOHAvmZMBOHgvCHArsDuJeHIBOHQNwH9BiD1BeHuNUHgNKDkBODuFqDoFGDcBqVIJwD1rwHQrqHgBYDkXKDuFaHMX7DcBiZ9XGHAvCV5BODMrwVcB/DWJeHINUHQXOH9BqHIveHuB/HgvCHArsDWrGZuBqHQXOZSBiD1BOVWJwDMrwV9FeV5F/HMX7HQNmVIJsD1vsZMFaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7VorqDcBqZ1FaD1rKV5XGDMNKZSJ3H5X/ZuJsHQXGZSFUHAveV5BOHuNODkBODuX7VoX7DcBqZ1B/Z1vOD5raHgBOVkXeHEFqVoX7DcBwDQFGD1BOV5JwDMBYVIBODWFYVENUHQBiZ1B/HABYV5JsDMzGHAFKV5FaZuBOHQJeDuBOZ1rwVWXGHuBYDkFCDuX7VoX7D9BsH9B/Z1BeZMB/HgvCZSJGH5FYDoF7D9NwH9X7DSBYV5JeHuBYVcFKH5FqVoB/D9XOH9B/D1zGD5FaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7DoX7D9BsH9FaD1rwZMB/DMNKZSJGDuFaVoXGD9XsH9FGD1BeD5JwHuzGVIFCDWF/DoraD9XOZSBqHArKV5FUDMrYZSXeV5FqHIJsHQBiZ9XGHANKV5XGDMvsVcBUDWB3VEX7HQNmZkBiD1rKHQJwDEBODkFeH5FYVoFGHQJKDQBqHAvmV5XGHgvsDkBsV5F/HMraHQJmH9BODSrYD5BOHgrKHArCDuJeHMBiD9XsZSFUHANOD5BOHuBYDkFCDWXCHMBiD9BsVIraD1rwV5X7HgBeHErCDWX7VoX7DcBwDQX7DSN7V5FUHuNOVIBOH5XCVoX7D9BsVIJwHArKHQFUDMzGHEXeDuFYVoBqDcJeDQX7D1veV5JwDMvmVcFKV5BmVoBqD9BsZkFGHAvsZMJeHgvCDkXKDWBmZura";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['Gera_log_access'] = true;
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['initialize']      = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao']) && $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil']) && $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao']))
      {
          ob_start();
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['embutida_init']) 
      {
          if (!isset($_SESSION['tipobalance'])) 
          {
              $this->nm_falta_var .= "tipobalance; ";
          }
          if (!isset($_SESSION['insqlestado'])) 
          {
              $this->nm_falta_var .= "insqlestado; ";
          }
          if (!isset($_SESSION['glo_complemento'])) 
          {
              $this->nm_falta_var .= "glo_complemento; ";
          }
          if (!isset($_SESSION['classifica'])) 
          {
              $this->nm_falta_var .= "classifica; ";
          }
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
          }
          if (!isset($_SESSION['insqlestado2'])) 
          {
              $this->nm_falta_var .= "insqlestado2; ";
          }
          if (!isset($_SESSION['cabezaf'])) 
          {
              $this->nm_falta_var .= "cabezaf; ";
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
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date1'];
      }
// 
      if (!empty($this->nm_falta_var) || !empty($this->nm_falta_var_db) || $nm_crit_perfil)
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family: Arial, sans-serif; font-size: 11px; color: #222; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_disabled { font-family: Arial, sans-serif; font-size: 11px; color: #999999; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_onmousedown { font-family: Arial, sans-serif; font-size: 11px; color: #222; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_onmouseover { font-family: Arial, sans-serif; font-size: 11px; color: #222; font-weight: normal; background-color: #F5F5F5; border-style: solid; border-width: 1px; padding: 5px 10px;  }";
          echo ".scButton_small { font-family: Tahoma, Arial, sans-serif; font-size: 8px; color: #000000; font-weight: normal; background-color: #EEEEEE; border-style: solid; border-width: 1px; padding: 4px 8px;  }";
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
          if (!$_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['balance_general_comparativo_mensual']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp'); 
      } 
      else 
      { 
          ob_start();
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $this->nm_database_encoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date1'];
           }
           return $delim . $var . $delim1;
       }
       else
       {
           return $var;
       }
   } // sc_Sql_Protect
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
       if (isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'balance_general_comparativo_mensual', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'balance_general_comparativo_mensual', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'balance_general_comparativo_mensual', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['balance_general_comparativo_mensual']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class balance_general_comparativo_mensual_apl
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

      $this->Ini = new balance_general_comparativo_mensual_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['balance_general_comparativo_mensual']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['balance_general_comparativo_mensual']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['balance_general_comparativo_mensual']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['balance_general_comparativo_mensual'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['balance_general_comparativo_mensual']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['balance_general_comparativo_mensual']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('balance_general_comparativo_mensual') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['balance_general_comparativo_mensual']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "balance_general_comparativo_mensual")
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['balance_general_comparativo_mensual']['Gera_log_access'])
      {
          $this->Ini->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['balance_general_comparativo_mensual']['Gera_log_access'] = false;
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['balance_general_comparativo_mensual']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['balance_general_comparativo_mensual']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['balance_general_comparativo_mensual']['exit'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      if (!function_exists("SC_Mail_Image"))
      {
          include_once("balance_general_comparativo_mensual_sc_mail_image.php");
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
      include_once($this->Ini->path_aplicacao . "balance_general_comparativo_mensual_erro.class.php"); 
      $this->Erro      = new balance_general_comparativo_mensual_erro();
      $this->Erro->Ini = $this->Ini;
      $old_dir = getcwd();
      chdir($this->Ini->path_third . "/tcpdf/");
      include_once("tcpdf.php");
      chdir($old_dir);
//
      $_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['cabezaf'])) {$_SESSION['cabezaf'] = "";}
if (!isset($this->sc_temp_cabezaf)) {$this->sc_temp_cabezaf = (isset($_SESSION['cabezaf'])) ? $_SESSION['cabezaf'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['reng'])) {$_SESSION['reng'] = "";}
if (!isset($this->sc_temp_reng)) {$this->sc_temp_reng = (isset($_SESSION['reng'])) ? $_SESSION['reng'] : "";}
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['classifica'])) {$_SESSION['classifica'] = "";}
if (!isset($this->sc_temp_classifica)) {$this->sc_temp_classifica = (isset($_SESSION['classifica'])) ? $_SESSION['classifica'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
                                                                                                                                     $_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';


require("../_lib/orden_compra.php");

 
      $nm_select = "select razonsocial,CONCAT('Tel: ',telempresa,' , ',direccion), CONCAT((select nombremunicipio from municipio where idmunicipios=municipio),' , ',(select nombre from departamento where iddepartamento=departamento)),logo,nit from empresa_matriz"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsempresa = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsempresa[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsempresa = false;
          $this->dsempresa_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "select logo from empresa where codigoempresa = $this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsline = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsline[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsline = false;
          $this->dsline_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "select niif,(select concat(cuenta_cmp,cuenta) from puc where id_puc=cta_utilidad_basica),(select concat(cuenta_cmp,cuenta) from puc where id_puc=cta_utilidad_niif) from parametrizacion_contabilidad"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_puc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_puc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_puc = false;
          $this->ds_puc_erro = $this->Db->ErrorMsg();
      } 
;

$comple=$this->ds_puc[0][0];

$clasif=$this->sc_temp_classifica;


if($comple==1)
{
	$this->sc_temp_glo_complemento=1;
}
else
{
	$this->sc_temp_glo_complemento=0;
}

$identificacion=$this->dsempresa[0][4];
$carpeta='img'.$identificacion;

if(!empty ($this->dsline[0][0]))
	$nomarchivo=$this->dsline[0][0];
else
	$nomarchivo = $this->dsempresa[0][3];


$path = $_SERVER['DOCUMENT_ROOT']."_lib/file/".$carpeta;
$file = $path."/".$nomarchivo;

$this->sc_temp_pdf = new InvoicePdf('P', 'pt', 'LETTER', true, 'UTF-8', false);
$this->sc_temp_pdf->SetMargins( 15, 110, 0, true );
$this->sc_temp_pdf->SetCreator(PDF_CREATOR);
$this->sc_temp_pdf->SetAuthor('Terapps');
$this->sc_temp_pdf->SetTitle("Balance general");
$this->sc_temp_pdf->SetSubject('Balance general');
$this->sc_temp_pdf->titulo = $this->dsempresa[0][0];
$this->sc_temp_pdf->direccion = $this->dsempresa[0][1];
$this->sc_temp_pdf->ciudad = $this->dsempresa[0][2];
$this->sc_temp_pdf->nit = $this->dsempresa[0][4];


$this->sc_temp_pdf->imagenlogo = $file;
$this->sc_temp_pdf->SetAutoPageBreak( true, 120);

$this->sc_temp_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$this->sc_temp_pdf->setLanguageArray($l);
}

$this->sc_temp_pdf->AddPage();
$this->sc_temp_pdf->SetFont( 'helvetica', '', 7 );
$this->sc_temp_pdf->SetY( 130, true ); 

# Column size, wide (description) column, table indent, row height.
$style = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
$linea = $this->sc_temp_pdf->GetY();
$col = 77;
$col1=5;
$wideCol =0; 
$line = 18;

$this->sc_temp_reng=145;
$this->sc_temp_reng=$this->sc_temp_reng+1;
list($col2, $ancho) =$this->columnas_aut(4);

if($this->sc_temp_tipobalance==1)
{
$this->escribir($this->sc_temp_reng,0,2,"BALANCE GENERAL", 
			 'helvetica', 'B', 12,$ancho[1]+450,0,'C',0,'L','C');
	$this->sc_temp_reng=$this->sc_temp_reng+1;
}
else
{
$this->escribir($this->sc_temp_reng,0,2,"BALANCE GENERAL", 
			 'helvetica', 'B', 12,$ancho[1]+450,0,'C',0,'L','C');
	$this->sc_temp_reng=$this->sc_temp_reng+1;

}


$linea1 = $this->sc_temp_pdf->GetY();
$ampliar_col=0;
$ampliar_col2=0;
$this->sc_temp_pdf->Ln();

$indent = 10;

$this->sc_temp_pdf->SetTextColor(0, 0, 0);
$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );

$fech=$this->sc_temp_cabezaf;
$fech2=date("d/m/Y",strtotime($fech)); 

$nuevafecha = strtotime ( '-1 month' , strtotime ( $fech ) ) ;
$nuevafecha = date ( 'd/m/Y' , $nuevafecha );
######################################################################################################
$nombre_cta=$this->buscar_descripcion_cuenta(1); 

$arreglo=$this->busqueda(1,'1',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta.' - '.$fech2, 0, 0, 'L',FALSE );
	$total_final_act=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$arreglo=$this->busqueda2(1,'1',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta.' - '.$nuevafecha, 0, 0, 'L',FALSE );
	$total_final_act2=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}



$nombre_cta=$this->buscar_descripcion_cuenta(2); 
$arreglo=$this->busqueda(2,'2',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta.' - '.$fech2, 0, 0, 'C',FALSE );
	$total_final_pas=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);
	}

$arreglo=$this->busqueda2(2,'2',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta.' - '.$nuevafecha, 0, 0, 'C',FALSE );
	$total_final_pas2=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

######################################################################################################################
$nombre_cta=$this->buscar_descripcion_cuenta(41); 
$arreglo=$this->busqueda(2,'41',2,4175,4);
if(!empty($arreglo)){
	$total_final=$this->datos_no_mostrar($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo=$this->busqueda2(2,'41',2,4175,4);
if(!empty($arreglo)){
	$total_final2=$this->datos_no_mostrar($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

#########################################################

$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(4175); 
$arreglo1=$this->busqueda(2,'4175',4,0,0);
if(!empty($arreglo1)){
	$total_finaldescuento=$this->datos_no_mostrar($arreglo1,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo1=$this->busqueda2(2,'4175',4,0,0);
if(!empty($arreglo1)){
	$total_finaldescuento2=$this->datos_no_mostrar($arreglo1,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$gran_total=$total_final+$total_finaldescuento;

$gran_total2=$total_final2+$total_finaldescuento2;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(6); 
$arreglo2=$this->busqueda(1,'6',1,0,0);
if(!empty($arreglo2)){
	$total_costo=$this->datos_no_mostrar($arreglo2,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$arreglo2=$this->busqueda2(1,'6',1,0,0);
if(!empty($arreglo2)){
	$total_costo2=$this->datos_no_mostrar($arreglo2,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$total_utilidad=$gran_total-$total_costo;

$total_utilidad2=$gran_total2-$total_costo2;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(51); 
$arreglo3=$this->busqueda(1,'51',2,0,0);
if(!empty($arreglo3)){
	$total_final_1=$this->datos_no_mostrar($arreglo3,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo3=$this->busqueda2(1,'51',2,0,0);
if(!empty($arreglo3)){
	$total_final_12=$this->datos_no_mostrar($arreglo3,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(52); 
$arreglo4=$this->busqueda(1,'52',2,0,0);
if(!empty($arreglo4)){
	$total_final_9=$this->datos_no_mostrar($arreglo4,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo4=$this->busqueda2(1,'52',2,0,0);
if(!empty($arreglo4)){
	$total_final_92=$this->datos_no_mostrar($arreglo4,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}



$total_gastos_opera=($total_final_1 +$total_final_9);

$total_gastos_opera2=($total_final_12 +$total_final_92);

$utilidad_opera=$total_utilidad-$total_gastos_opera;

$utilidad_opera2=$total_utilidad2-$total_gastos_opera2;



$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(53); 
$arreglo5=$this->busqueda(1,'53',2,0,0);
if(!empty($arreglo5)){
	$total_final_101=$this->datos_no_mostrar($arreglo5,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$this->sc_temp_pdf->lastpage();
$arreglo5=$this->busqueda2(1,'53',2,0,0);
if(!empty($arreglo5)){
	$total_final_1012=$this->datos_no_mostrar($arreglo5,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta(7); 

$arreglo6=$this->busqueda(1,'7',1,0);
if(!empty($arreglo6)){
	$total_final_11=$this->datos_no_mostrar($arreglo6,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo6=$this->busqueda2(1,'7',1,0);
if(!empty($arreglo6)){
	$total_final_112=$this->datos_no_mostrar($arreglo6,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$total_final_102=$total_final_1012+$total_final_112;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(42); 
$arreglo7=$this->busqueda(2,'42',2,0,0);
if(!empty($arreglo7)){
	$total_final_11=$this->datos_no_mostrar($arreglo7,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo7=$this->busqueda2(2,'42',2,0,0);
if(!empty($arreglo7)){
	$total_final_112=$this->datos_no_mostrar($arreglo7,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$utilidad_antes=$utilidad_opera-$total_final_10+$total_final_11;

$utilidad_antes2=$utilidad_opera2-$total_final_102+$total_final_112;

$nombre_cta=$this->buscar_descripcion_cuenta(3);
$comple2=trim($this->ds_puc[0][1]);

$arreglo=$this->busqueda(2,'3',1,$comple2,9);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol+$ampliar_col, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_80=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$arreglo=$this->busqueda2(2,'3',1,$comple2,9);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol+$ampliar_col, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_802=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta($comple2);
$this->sc_temp_pdf->SetFont( '', 'b',8 );
$this->sc_temp_pdf->Multicell( 200, $line, $nombre_cta.' - '.$fech2, 0,'L',0,0);
$this->sc_temp_pdf->Multicell( 150, $line, number_format($utilidad_antes,2,",","."), 0,'L',0,0);

$this->sc_temp_pdf->Ln();
$this->sc_temp_pdf->Multicell( 200, $line, $nombre_cta.' - '.$nuevafecha, 0,'L',0,0);
$this->sc_temp_pdf->Multicell( 150, $line, number_format($utilidad_antes2,2,",","."), 0,'L',0,0);


$this->sc_temp_pdf->Ln();

$total_resultado=$total_final_80+$utilidad_antes;

$total_resultado2=$total_final_802+$utilidad_antes2;


$this->sc_temp_pdf->SetFont( '', 'b',8 );
$this->sc_temp_pdf->Multicell( 250, $line, "TOTAL PATRIMONIO - ".$fech2, 0,'L',0,0);
$this->sc_temp_pdf->Cell( $col1, $line, number_format("$total_resultado",2,",","."), 0, 0, 'R',FALSE );
	$this->sc_temp_pdf->Ln();

$this->sc_temp_pdf->Multicell( 250, $line, "TOTAL PATRIMONIO - ".$nuevafecha, 0,'L',0,0);
$this->sc_temp_pdf->Cell( $col1, $line, number_format("$total_resultado2",2,",","."), 0, 0, 'R',FALSE );


$this->sc_temp_pdf->Ln();

$this->sc_temp_pdf->Output("Balance General.pdf", 'I' );
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_classifica)) {$_SESSION['classifica'] = $this->sc_temp_classifica;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
if (isset($this->sc_temp_reng)) {$_SESSION['reng'] = $this->sc_temp_reng;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_cabezaf)) {$_SESSION['cabezaf'] = $this->sc_temp_cabezaf;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off'; 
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
                  $Arr_rastro[] = "'<a href=\"" . $apls['link'] . "?script_case_init=" . $this->sc_init_menu . "&script_case_session=" . session_id() . "\" target=\"#NMIframe#\">" . $apls['label'] . "</a>'";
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
                <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
           }
?>
                <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>                <META http-equiv="Pragma" content="no-cache"/>
                <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
                <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery/js/jquery.js"></script>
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
function ColoredTable($header, $databla, $colu, $rows, $interlinea, $c1, $c2, $c3, $c4, $c5, $c6, $c7, $c8, $c9, $colorf, $liadi)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = "off";

$top=30;
$espacio=4;

$data = array();



foreach($databla as $fila => $aux) 
	{
    foreach($aux as $colum=>$num) 
   		{
        $data[$fila][$colum]=$num;
		}
	}


$y=$rows;
$this->sc_temp_pdf->SetFont('helvetica', 'B', 8);

        
$w = array($c1,$c2,$c3,$c4,$c5,$c6,$c7,$c8,$c9);
$num_headers = count($header);
$this->sc_temp_pdf->SetXY($colu,$y);
$size=$interlinea*$espacio;

for($i = 0; $i < $num_headers; ++$i) 
	{
	if (!empty($header[$i]))
        $this->sc_temp_pdf->Cell($w[$i],0, $header[$i], 1, 0, 'C', 1);
 	}
    
$this->sc_temp_pdf->Ln();
$this->sc_temp_pdf->SetFont('helvetica', '', 7);
        
$linea  = array_sum($w);
$rell = 'FALSE';
	
if($colorf==1)
	{
	$this->sc_temp_pdf->SetFont('helvetica', 'B', 7);
    $this->sc_temp_pdf->SetFillColor(202,205,202);
	$rell = true;
	}
else
	{
	$rell = false;
	}
$i=0;
		
foreach($data as $row) 
	{
	$i++;
	for($j = 0; $j < $num_headers; ++$j)
		{
		$verificatexto=$row[$j];
		$findme   = '$';
		$pos = strpos($verificatexto, $findme);
		if ($pos === false) {
				$coma   = ',';
				$pos1 = strpos($verificatexto, $coma);
				if ($pos1 === false) {
						$alinear='L';
					}
				else
					{
						$long=strlen($verificatexto);
						$posicoma=$long-3;
						if($pos1==$posicoma)
							$alinear='R';
						else
							$alinear='L';
					
					}
					
		} else {
				$alinear='R';
			
		}
			
		$this->sc_temp_pdf->MultiCell($w[$j],0, $row[$j],1,$alinear,$rell,0);
		}
	$this->sc_temp_pdf->Ln();
   	}

$numelineas = $liadi-$i;

if($numelineas>0)
	{

for($p=1;$p<=$numelineas;$p++) 
	{

	for($j = 0; $j < $num_headers; ++$j)
		{
		$this->sc_temp_pdf->MultiCell($w[$j],0, " ",1,'C',$rell,0);
		}
	$this->sc_temp_pdf->Ln();
   	}
	}
$yfin = $this->sc_temp_pdf->GetY();
$this->sc_temp_pdf->SetXY($colu,$yfin);
$this->sc_temp_pdf->Cell($linea, 0, '', 'T');

return array($yfin);



if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function actualizar_RQ($entrada)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';



 
      $nm_select = "select idrequi 
from articulo_req where id IN(select consecutivotmp 
from detalle_orden_compra 
where id_ordenc=$entrada)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds10 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds10[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds10 = false;
          $ds10_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty($ds10 ))
	{
		$identi=$ds10[0][0];
			    
		 
      $nm_select = "select count(bandera) from articulo_req where bandera='P' and idrequi=$identi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsreq = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsreq[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsreq = false;
          $dsreq_erro = $this->Db->ErrorMsg();
      } 
;
			
		if(($dsreq[0][0])==0) 
		  {
			
     $nm_select = "UPDATE requisiciones SET estado=4,fechaoc=NOW() WHERE id = $identi"; 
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function buscar_descripcion_cuenta($varcuenta)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

		 
      $nm_select = "select descripcion from puc where cuenta=$varcuenta and cuenta_cmp=''"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_descrip = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_descrip[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_descrip = false;
          $ds_descrip_erro = $this->Db->ErrorMsg();
      } 
;

		$nom=$ds_descrip[0][0];
	
return $nom;
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function busqueda($tipo, $cuent, $cant_num, $excepto, $num_cadena)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['insqlestado'])) {$_SESSION['insqlestado'] = "";}
if (!isset($this->sc_temp_insqlestado)) {$this->sc_temp_insqlestado = (isset($_SESSION['insqlestado'])) ? $_SESSION['insqlestado'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

if($excepto==0)
	$cadena=' ';
else
	$cadena=" and (SUBSTRING(a.cuenta, 1, $num_cadena) != $excepto)";

if($this->sc_temp_tipobalance==1)
{

	if($tipo==1)
	{

		 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.debito)-(sum(a.credito)))  as resultado,
				((sum(a.debito))-(sum(a.credito))) as resultado1
				FROM 
					asientos as a
				where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and 					a.tipo_puc=$this->sc_temp_tipobalance and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado $cadena
				group by a.cuenta
				order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

	}
	else
	{
		 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.credito)-(sum(a.debito)))  as resultado,
				((sum(a.credito))-(sum(a.debito))) as resultado1
				FROM 
					asientos as a
				where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent)  and  (a.debito <> 0 or  a.credito <> 0 ) and 					a.tipo_puc=	$this->sc_temp_tipobalance and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado $cadena
				group by a.cuenta
				order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;
	}
}
else
{
	if($tipo==1)
	{


		if($this->sc_temp_glo_complemento==1)
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta, 
				a.fecha_asiento, 
				(sum(a.debito)+(select COALESCE(sum(c.debito),0) from asientos as c where 							c.anulacion=0 and (SUBSTRING(c.cuenta, 3,9) = a.cuenta) and (SUBSTRING(c.cuenta, 3,$cant_num) 
				= $cuent ) and (c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-(sum(a.credito)+(select 							COALESCE(sum(d.credito),0) from asientos as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 3, 9) = 					a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  
				(d.debito <> 0 or  d.credito <> 0) 	and d.tipo_puc=	8)))  as resultado,
				((sum(a.debito)+(select COALESCE(sum(c.debito),0) from asientos as c where c.anulacion=0 and 						(SUBSTRING(c.cuenta, 3,9) = a.cuenta ) and (SUBSTRING(c.cuenta, 3, $cant_num) = $cuent ) and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=				8))-(sum(a.credito)+ (select COALESCE(sum(d.credito),0) from asientos as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 3, 								9) = a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) 	and 						d.tipo_puc=	8))) 
				as resultado1
					FROM 
						asientos as a
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							    and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;  
		}
		else
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.debito)+(select sum(c.debito) from asientos as c where c.anulacion=0 and (SUBSTRING(c.cuenta, 1,$cant_num) 
				= $cuent ) and (c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-(sum(a.credito)+(select sum(d.credito) from asientos 				as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) 	
				and d.tipo_puc=	8)))  as resultado,
				((sum(a.debito)+(select sum(c.debito) from asientos as c where c.anulacion=0 and (SUBSTRING(c.cuenta, 1, $cant_num) = $cuent )  and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=	8))-(sum(a.credito)+ (select sum(d.credito) from asientos as d where d.anulacion=0 and  (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) 
				and  (d.debito <> 0 or  d.credito <> 0) and d.tipo_puc=	8))) as resultado1
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							    and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

		}
	}
	else
	{

		if($this->sc_temp_glo_complemento==1)
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				((sum(a.credito)+(select COALESCE(sum(c.credito),0) from asientos as c where 							c.anulacion=0 and (SUBSTRING(c.cuenta, 3, 9) = a.cuenta ) and
				(SUBSTRING(c.cuenta, 3, $cant_num) = $cuent ) and (c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-
				(sum(a.debito)+(select COALESCE(sum(d.debito),0) 
				from asientos 
				as d 
				where d.anulacion=0 and (SUBSTRING(d.cuenta, 3,9) = a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  (d.debito <> 0 or  					d.credito <> 0) 	
				and d.tipo_puc=	8))),2)  as resultado,
				((sum(a.credito)+(select COALESCE(sum(c.credito),0) from asientos as c where  c.anulacion=0 and (SUBSTRING(c.cuenta, 3, 									9) = a.cuenta ) and(SUBSTRING(c.cuenta, 3, $cant_num) = 
				$cuent )  and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=	8))-(sum(a.debito)+ 
				(select COALESCE(sum(d.debito),0) 
				from asientos as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 3,9) = a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  					(d.debito <> 0 or  d.credito <> 0) 	and d.tipo_puc=	8))) 
				as resultado1
					FROM 
						asientos as a
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							   and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;  
		}
		else
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.credito)+(select COALESCE(sum(c.credito),0) from asientos as c 
				where c.anulacion=0 and (SUBSTRING(c.cuenta, 1, $cant_num) = $cuent ) and  
				(c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-(sum(a.debito)+(select sum(d.debito) from asientos 									as d where 	d.anulacion=0 and (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) 	
				and d.tipo_puc=	8)))  as resultado,
				((sum(a.credito)+(select sum(c.credito) from asientos as c where c.anulacion=0 and (SUBSTRING(c.cuenta, 1, $cant_num) = $cuent )  						and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=	8))-(sum(a.debito)+ (select sum(d.debito) from 									asientos as d 
				where d.anulacion=0 and (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) and 										d.tipo_puc=	8))) as resultado1
					FROM 
						asientos as a
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							  and a.anulacion=0  and a.fecha_asiento $this->sc_temp_insqlestado $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

		}

	}


}


return ($dsoc );
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_insqlestado)) {$_SESSION['insqlestado'] = $this->sc_temp_insqlestado;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function busqueda2($tipo, $cuent, $cant_num, $excepto, $num_cadena)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['insqlestado2'])) {$_SESSION['insqlestado2'] = "";}
if (!isset($this->sc_temp_insqlestado2)) {$this->sc_temp_insqlestado2 = (isset($_SESSION['insqlestado2'])) ? $_SESSION['insqlestado2'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

if($excepto==0)
	$cadena=' ';
else
	$cadena=" and (SUBSTRING(a.cuenta, 1, $num_cadena) != $excepto)";

if($this->sc_temp_tipobalance==1)
{

	if($tipo==1)
	{

		 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.debito)-(sum(a.credito)))  as resultado,
				((sum(a.debito))-(sum(a.credito))) as resultado1
				FROM 
					asientos as a
				where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and 					a.tipo_puc=$this->sc_temp_tipobalance and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado2 $cadena
				group by a.cuenta
				order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

	}
	else
	{
		 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.credito)-(sum(a.debito)))  as resultado,
				((sum(a.credito))-(sum(a.debito))) as resultado1
				FROM 
					asientos as a
				where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent)  and  (a.debito <> 0 or  a.credito <> 0 ) and 					a.tipo_puc=	$this->sc_temp_tipobalance and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado2 $cadena
				group by a.cuenta
				order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;
	}
}
else
{
	if($tipo==1)
	{


		if($this->sc_temp_glo_complemento==1)
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta, 
				a.fecha_asiento, 
				(sum(a.debito)+(select COALESCE(sum(c.debito),0) from asientos as c where 							c.anulacion=0 and (SUBSTRING(c.cuenta, 3,9) = a.cuenta) and (SUBSTRING(c.cuenta, 3,$cant_num) 
				= $cuent ) and (c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-(sum(a.credito)+(select 							COALESCE(sum(d.credito),0) from asientos as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 3, 9) = 					a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  
				(d.debito <> 0 or  d.credito <> 0) 	and d.tipo_puc=	8)))  as resultado,
				((sum(a.debito)+(select COALESCE(sum(c.debito),0) from asientos as c where c.anulacion=0 and 						(SUBSTRING(c.cuenta, 3,9) = a.cuenta ) and (SUBSTRING(c.cuenta, 3, $cant_num) = $cuent ) and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=				8))-(sum(a.credito)+ (select COALESCE(sum(d.credito),0) from asientos as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 3, 								9) = a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) 	and 						d.tipo_puc=	8))) 
				as resultado1
					FROM 
						asientos as a
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							    and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado2 $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;  
		}
		else
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.debito)+(select sum(c.debito) from asientos as c where c.anulacion=0 and (SUBSTRING(c.cuenta, 1,$cant_num) 
				= $cuent ) and (c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-(sum(a.credito)+(select sum(d.credito) from asientos 				as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) 	
				and d.tipo_puc=	8)))  as resultado,
				((sum(a.debito)+(select sum(c.debito) from asientos as c where c.anulacion=0 and (SUBSTRING(c.cuenta, 1, $cant_num) = $cuent )  and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=	8))-(sum(a.credito)+ (select sum(d.credito) from asientos as d where d.anulacion=0 and  (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) 
				and  (d.debito <> 0 or  d.credito <> 0) and d.tipo_puc=	8))) as resultado1
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							    and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado2 $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

		}
	}
	else
	{

		if($this->sc_temp_glo_complemento==1)
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				((sum(a.credito)+(select COALESCE(sum(c.credito),0) from asientos as c where 							c.anulacion=0 and (SUBSTRING(c.cuenta, 3, 9) = a.cuenta ) and
				(SUBSTRING(c.cuenta, 3, $cant_num) = $cuent ) and (c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-
				(sum(a.debito)+(select COALESCE(sum(d.debito),0) 
				from asientos 
				as d 
				where d.anulacion=0 and (SUBSTRING(d.cuenta, 3,9) = a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  (d.debito <> 0 or  					d.credito <> 0) 	
				and d.tipo_puc=	8))),2)  as resultado,
				((sum(a.credito)+(select COALESCE(sum(c.credito),0) from asientos as c where  c.anulacion=0 and (SUBSTRING(c.cuenta, 3, 									9) = a.cuenta ) and(SUBSTRING(c.cuenta, 3, $cant_num) = 
				$cuent )  and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=	8))-(sum(a.debito)+ 
				(select COALESCE(sum(d.debito),0) 
				from asientos as d where d.anulacion=0 and (SUBSTRING(d.cuenta, 3,9) = a.cuenta ) and (SUBSTRING(d.cuenta, 3, $cant_num) = $cuent ) and  					(d.debito <> 0 or  d.credito <> 0) 	and d.tipo_puc=	8))) 
				as resultado1
					FROM 
						asientos as a
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							   and a.anulacion=0 and a.fecha_asiento $this->sc_temp_insqlestado2 $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;  
		}
		else
		{
			 
      $nm_select = "SELECT (select descripcion from puc as p where p.cuenta=a.cuenta and p.cuenta_cmp=''),
				a.cuenta,
				a.fecha_asiento,
				(sum(a.credito)+(select COALESCE(sum(c.credito),0) from asientos as c 
				where c.anulacion=0 and (SUBSTRING(c.cuenta, 1, $cant_num) = $cuent ) and  
				(c.debito <> 0 or c.credito <> 0) and c.tipo_puc=8)-(sum(a.debito)+(select sum(d.debito) from asientos 									as d where 	d.anulacion=0 and (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) 	
				and d.tipo_puc=	8)))  as resultado,
				((sum(a.credito)+(select sum(c.credito) from asientos as c where c.anulacion=0 and (SUBSTRING(c.cuenta, 1, $cant_num) = $cuent )  						and (c.debito <> 0 or  c.credito <> 0) and c.tipo_puc=	8))-(sum(a.debito)+ (select sum(d.debito) from 									asientos as d 
				where d.anulacion=0 and (SUBSTRING(d.cuenta, 1, $cant_num) = $cuent ) and  (d.debito <> 0 or  d.credito <> 0) and 										d.tipo_puc=	8))) as resultado1
					FROM 
						asientos as a
					where (SUBSTRING(a.cuenta, 1, $cant_num) = $cuent )  and  (a.debito <> 0 or  a.credito <> 0 ) and a.tipo_puc=1 							  and a.anulacion=0  and a.fecha_asiento $this->sc_temp_insqlestado2 $cadena
					group by a.cuenta
					order by a.cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsoc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsoc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsoc = false;
          $dsoc_erro = $this->Db->ErrorMsg();
      } 
;

		}

	}


}


return ($dsoc );
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_insqlestado2)) {$_SESSION['insqlestado2'] = $this->sc_temp_insqlestado2;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function columnas_aut($columnas)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

$max = 800;
$num_col = $columnas;
$esp_col = 800/$num_col;
$var=100/$columnas;

$col[1]=15;

for($i=2;$i<=$columnas;$i++)
	{
		$col[$i]=$col[$i-1]+$esp_col;
	
	}
	


for($i=1;$i<=$columnas;$i++)
	{
		$ancho[$i]= (($max-15)*$var/100)-2;
	}



return array($col, $ancho);


$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function convertir_imagen($archivo)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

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


$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function datos($data_source, $texto_cta, $indent_1, $wideCol_1, $line_1, $ampliar_col_1, $ampliar_col2_1, $col1_1, $tab_espacio)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['classifica'])) {$_SESSION['classifica'] = "";}
if (!isset($this->sc_temp_classifica)) {$this->sc_temp_classifica = (isset($_SESSION['classifica'])) ? $_SESSION['classifica'] : "";}
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';


$data = array();



foreach($data_source as $fila => $aux)
{
	foreach($aux as $colum=>$num)
	{
		$data[$fila][$colum]=$num;
	}
}

if(!empty ($data))
{

	$this->sc_temp_pdf->SetFont( '', 'b',10 );
	$this->sc_temp_pdf->Cell( $indent_1 );
	$this->sc_temp_pdf->Multicell( $wideCol_1, $line_1, $gasto, 0,'L',0,0);   
	$this->sc_temp_pdf->Ln();

	# Table content rows
	$linedata = 10;
	$this->sc_temp_pdf->SetFont( 'helvetica', '', 7 );

	$cuenta_ini=substr($data[0][1]);

	$cuenta_group_ini=substr($data[0][1], 0, 2);
	$cuenta_clase_in=substr($data[0][1], 0, 1);
	$suma_cuenta_mostrar=0;

	 
      $nm_select = "SELECT clase FROM configuracion_balance_general WHERE clasenum=$cuenta_clase_in and grupo_inicial<=$cuenta_group_ini and grupo_final>=$cuenta_group_ini order by grupo_inicial limit 1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $class_cuent_ini = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $class_cuent_ini[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $class_cuent_ini = false;
          $class_cuent_ini_erro = $this->Db->ErrorMsg();
      } 
;

	$des_clase_cuenta=$class_cuent_ini[0][0];


	
	####
	$this->sc_temp_pdf->Cell( $indent_1 );
	$startX = $this->sc_temp_pdf->GetX();
	$startY =$this->sc_temp_pdf->GetY();

	$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,$des_clase_cuenta,0,'L',1,0);
	if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
	$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,'-',0,'R',1,0);
	if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

	$this->sc_temp_pdf->SetXY($startX,$startY);

	$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
	$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
	$this->sc_temp_pdf->Ln();
	####




	foreach($data as $item ) {


		$clasif2=$this->sc_temp_classifica;
		$cuenta_tipo=substr($item[1], 0, $clasif2);

		$maxnocells = 0;
		$cellcount = 0;

		if ($cuenta_tipo==$cuenta_ini){

			$sumatoria=$sumatoria+$item[3];

			$cuenta_print=$cuenta_tipo;

		}else{


			if ($sumatoria<>0){

				$cuenta_group=substr($cuenta_ini, 0, 2);
				$cuenta_clase=substr($cuenta_ini, 0, 1);
				 
      $nm_select = "SELECT clase, grupo_inicial, grupo_final FROM configuracion_balance_general WHERE clasenum=$cuenta_clase and grupo_inicial<=$cuenta_group and grupo_final>=$cuenta_group order by grupo_inicial limit 1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $class_cuent = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $class_cuent[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $class_cuent = false;
          $class_cuent_erro = $this->Db->ErrorMsg();
      } 
;

				
				$clase_cuenta=$class_cuent[0][0];
				$grupo_inicialx=$class_cuent[0][1];
				$grupo_finalx=$class_cuent[0][2];

				if ($des_clase_cuenta<>$clase_cuenta){

					$this->sc_temp_pdf->Cell( $indent_1 );
					$startX = $this->sc_temp_pdf->GetX();
					$startY =$this->sc_temp_pdf->GetY();

					$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,TOTAL,0,'L',0,0);	
					if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
					$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,number_format($suma_cuenta_mostrar, 2, ',', '.'),'T','R',0,0);
					if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

					$this->sc_temp_pdf->SetXY($startX,$startY);

					$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
					$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
					$this->sc_temp_pdf->Ln();

					####
					$this->sc_temp_pdf->Cell( $indent_1 );
					$startX = $this->sc_temp_pdf->GetX();
					$startY =$this->sc_temp_pdf->GetY();

					$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,$clase_cuenta,0,'L',1,0);	
					if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
					$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,'-',0,'R',1,0);
					if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

					$this->sc_temp_pdf->SetXY($startX,$startY);

					$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
					$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
					$this->sc_temp_pdf->Ln();
					####

					$suma_cuenta_mostrar=0;
					$des_clase_cuenta=$clase_cuenta;

				}



				if(($grupo_inicialx<=$cuenta_group) and ($grupo_finalx>=$cuenta_group)){

					$suma_cuenta_mostrar=$suma_cuenta_mostrar+$sumatoria;


					 
      $nm_select = "SELECT descripcion FROM puc WHERE cuenta=$cuenta_ini and cuenta_cmp=''"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $cuenta_4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $cuenta_4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $cuenta_4 = false;
          $cuenta_4_erro = $this->Db->ErrorMsg();
      } 
;
					$cuenta_04=$cuenta_4[0][0];

					$this->sc_temp_pdf->Cell( $indent_1 );
					$startX = $this->sc_temp_pdf->GetX();
					$startY =$this->sc_temp_pdf->GetY();

					$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,$cuenta_04,0,'L',0,0);	
					if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
					$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,number_format($sumatoria, 2, ',', '.'),0,'R',0,0);
					if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

					$this->sc_temp_pdf->SetXY($startX,$startY);

					$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
					$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
					$this->sc_temp_pdf->Ln();



				}



			}


			$sumatoria=$item[3];
			$cuenta_ini=$cuenta_tipo;

		}	

		$total_finaldescuento=$total_finaldescuento+$item[4];

	}

	########################

	$cuenta_group=substr($cuenta_ini, 0, 2);
	$cuenta_clase=substr($cuenta_ini, 0, 1);
	 
      $nm_select = "SELECT clase FROM configuracion_balance_general WHERE clasenum=$cuenta_clase and grupo_inicial<=$cuenta_group and grupo_final>=$cuenta_group order by grupo_inicial limit 1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $class_cuent = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $class_cuent[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $class_cuent = false;
          $class_cuent_erro = $this->Db->ErrorMsg();
      } 
;




	if ($des_clase_cuenta<>$clase_cuenta){


		$this->sc_temp_pdf->Cell( $indent_1 );
		$startX = $this->sc_temp_pdf->GetX();
		$startY =$this->sc_temp_pdf->GetY();

		$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,TOTAL,0,'L',0,0);	
		if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
		$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,number_format($suma_cuenta_mostrar, 2, ',', '.'),0,'R',0,0);
		if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

		$this->sc_temp_pdf->SetXY($startX,$startY);

		$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
		$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
		$this->sc_temp_pdf->Ln();

		####
		$this->sc_temp_pdf->Cell( $indent_1 );
		$startX = $this->sc_temp_pdf->GetX();
		$startY =$this->sc_temp_pdf->GetY();

		$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,$clase_cuenta,0,'L',1,0);	
		if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
		$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,'-',0,'R',1,0);
		if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

		$this->sc_temp_pdf->SetXY($startX,$startY);

		$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
		$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
		$this->sc_temp_pdf->Ln();
		####



		$this->sc_temp_pdf->Ln();

	}



	if(($grupo_inicialx<=$cuenta_group) and ($grupo_finalx>=$cuenta_group)){

		 
      $nm_select = "SELECT descripcion FROM puc WHERE cuenta=$cuenta_ini and cuenta_cmp=''"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $cuenta_4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $cuenta_4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $cuenta_4 = false;
          $cuenta_4_erro = $this->Db->ErrorMsg();
      } 
;
		$cuenta_04=$cuenta_4[0][0];

		$this->sc_temp_pdf->Cell( $indent_1 );
		$startX = $this->sc_temp_pdf->GetX();
		$startY =$this->sc_temp_pdf->GetY();

		$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,$cuenta_04,0,'L',0,0);	
		if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
		$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,number_format($sumatoria, 2, ',', '.'),0,'R',0,0);
		if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

		$this->sc_temp_pdf->SetXY($startX,$startY);

		$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
		$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
		$this->sc_temp_pdf->Ln();




	}


	$this->sc_temp_pdf->Cell( $indent_1 );
	$startX = $this->sc_temp_pdf->GetX();
	$startY =$this->sc_temp_pdf->GetY();

	$cellcount=$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+100,$linedata,TOTAL,0,'L',0,0);	
	if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}
	$cellcount=$this->sc_temp_pdf->Multicell($col1_1+$ampliar_col2_1+110,$linedata,number_format($suma_cuenta_mostrar+$sumatoria, 2, ',', '.'),'T','R',0,0);
	if ($cellcount > $maxnocells ) {$maxnocells = $cellcount;}

	$this->sc_temp_pdf->SetXY($startX,$startY);

	$this->sc_temp_pdf->MultiCell($wideCol_1+$ampliar_col_1+110,$maxnocells * $linedata,'',0,'L',0,0);
	$this->sc_temp_pdf->MultiCell($col1_1+$ampliar_col2_1+110,$maxnocells * $linedata,'',0,'L',0,0);
	$this->sc_temp_pdf->Ln();


	###############


	$this->sc_temp_pdf->SetFont( '', 'b',10 );
	$this->sc_temp_pdf->Cell( $indent_1 );
	$this->sc_temp_pdf->Multicell($wideCol_1+$ampliar_col_1+110, $line_1, "TOTAL $texto_cta", 0,'L',0,0);
	$this->sc_temp_pdf->Cell($col1_1+$ampliar_col2_1+110, $line_1, number_format("$total_finaldescuento",2,",","."), 0, 0, 'R',FALSE );
	$this->sc_temp_pdf->Ln();

	return $total_finaldescuento;


}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
if (isset($this->sc_temp_classifica)) {$_SESSION['classifica'] = $this->sc_temp_classifica;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function datos_no_mostrar($data_source, $texto_cta, $indent_1, $wideCol_1, $line_1, $ampliar_col_1, $ampliar_col2_1, $col1_1)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';


$data = array();



foreach($data_source as $fila => $aux) 
	{
    foreach($aux as $colum=>$num) 
   		{
        $data[$fila][$colum]=$num;
		}
	}



if(!empty ($data))
			{

	
		
		foreach($data as $item ) { 
			$maxnocells = 0;
			$cellcount = 0;
			
			$total_finaldescuento=$total_finaldescuento+$item[4];			
			
			
			
		}
		
	
		return $total_finaldescuento;
	
		
		}



$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function enviar_correo($ped, $file, $centroc)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     




$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function escribir($row, $columna, $interlinea, $texto, $tipo_letra, $negrilla, $size_letra, $ancho, $bordes, $alineacion, $relleno, $calign, $valign)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['reng'])) {$_SESSION['reng'] = "";}
if (!isset($this->sc_temp_reng)) {$this->sc_temp_reng = (isset($_SESSION['reng'])) ? $_SESSION['reng'] : "";}
if (!isset($_SESSION['valy'])) {$_SESSION['valy'] = "";}
if (!isset($this->sc_temp_valy)) {$this->sc_temp_valy = (isset($_SESSION['valy'])) ? $_SESSION['valy'] : "";}
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
if (!isset($_SESSION['renglon'])) {$_SESSION['renglon'] = "";}
if (!isset($this->sc_temp_renglon)) {$this->sc_temp_renglon = (isset($_SESSION['renglon'])) ? $_SESSION['renglon'] : "";}
if (!isset($_SESSION['rutafirma'])) {$_SESSION['rutafirma'] = "";}
if (!isset($this->sc_temp_rutafirma)) {$this->sc_temp_rutafirma = (isset($_SESSION['rutafirma'])) ? $_SESSION['rutafirma'] : "";}
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';

$top=35;
$espacio=3;
$falso = 'F';
$verdadero = 'T';
$firmap = 'FIRMA';
if($texto == $falso)
	$imag = '../_lib/img/checkbox_off.png';
if($texto == $verdadero)
	$imag = '../_lib/img/Checkbox_true.png';
if($texto == $firmap)
	$imag = $this->sc_temp_rutafirma;

if($row<=1)
	{
	$this->sc_temp_renglon=1;
	$y=$top;
	$this->sc_temp_pdf->SetY($y);
	}
else
	{
	if($row<>$this->sc_temp_renglon)
		$y = $this->sc_temp_pdf-> GetY();
	else
		$y = $this->sc_temp_valy;
	}


if($texto == $falso or $texto == $verdadero or $texto == $firmap)
	{
	$this->sc_temp_pdf->Image($imag,$columna,$y,2, 2, '','','N');
	}
else{
	$this->sc_temp_pdf->SetFont($tipo_letra,$negrilla,$size_letra);
	$this->sc_temp_pdf->SetFillColor(191,191,191);
	$this->sc_temp_pdf->SetXY($columna,$y);
	$l=strlen($texto)*2;
	$alto=0;
	$this->sc_temp_pdf->startTransaction();
	$this->sc_temp_pdf->Multicell($ancho,$alto,$texto,$bordes,$alineacion,$relleno,1,$columna,$y,true,0,false,true,0);
	$posy = $this->sc_temp_pdf-> GetY();
	if($posy>250)
		{
		$this->sc_temp_pdf = $this->sc_temp_pdf->rollbackTransaction();
		$this->sc_temp_pdf->AddPage();
		$this->sc_temp_reng=1;
		$y=$top;
		$this->sc_temp_pdf->SetY($y);
		$this->sc_temp_pdf->Multicell($ancho,$alto,$texto,$bordes,$alineacion,$relleno,1,$columna,$y,true,0,false,true,0);
		}
	else
		{
		
		$this->sc_temp_pdf->commitTransaction();
		}
	}
$this->sc_temp_renglon=$row;
$this->sc_temp_valy = $y;
return;


if (isset($this->sc_temp_rutafirma)) {$_SESSION['rutafirma'] = $this->sc_temp_rutafirma;}
if (isset($this->sc_temp_renglon)) {$_SESSION['renglon'] = $this->sc_temp_renglon;}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
if (isset($this->sc_temp_valy)) {$_SESSION['valy'] = $this->sc_temp_valy;}
if (isset($this->sc_temp_reng)) {$_SESSION['reng'] = $this->sc_temp_reng;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function fecha_actual($nomdia, $dia, $mes, $ano)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
 $arrayMeses = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
   'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
 
   $arrayDias = array( 'Domingo', 'Lunes', 'Martes',
       'Miercoles', 'Jueves', 'Viernes', 'Sabado');
     
$final= $arrayDias[$nomdia].", ".$dia." de ".$arrayMeses[$mes-1]." de ".$ano;


return $final;


$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function insertar_recepcion_pedido($entradaoc, $centro)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

 
      $nm_select = "select id_oc from recepcion_pedido where id_oc=$entradaoc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds = false;
          $ds_erro = $this->Db->ErrorMsg();
      } 
;

if(empty ($ds )){

	$insert_table  = 'recepcion_pedido';      
	$insert_fields = array(   
		 'id_oc' => "'$entradaoc'",
		 'centrocosto' => "'$centro'",
		 'estado' => "'1'",
		 'tipo' => "'1'", 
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function left()
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['reng'])) {$_SESSION['reng'] = "";}
if (!isset($this->sc_temp_reng)) {$this->sc_temp_reng = (isset($_SESSION['reng'])) ? $_SESSION['reng'] : "";}
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['classifica'])) {$_SESSION['classifica'] = "";}
if (!isset($this->sc_temp_classifica)) {$this->sc_temp_classifica = (isset($_SESSION['classifica'])) ? $_SESSION['classifica'] : "";}
                                                                                                                                     
 
      $nm_select = "select niif,(select concat(cuenta_cmp,cuenta) from puc where id_puc=cta_utilidad_basica),(select concat(cuenta_cmp,cuenta) from puc where id_puc=cta_utilidad_niif) from parametrizacion_contabilidad"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_puc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_puc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_puc = false;
          $ds_puc_erro = $this->Db->ErrorMsg();
      } 
;


$comple=$ds_puc[0][0];

$clasif=$this->sc_temp_classifica;


if($comple==1)
{
	$this->sc_temp_glo_complemento=1;
}
else
{
	$this->sc_temp_glo_complemento=0;
}


$total_resultado=0;
$total_final_80=0;
$utilidad_antes=0;

$this->sc_temp_pdf->SetFont( 'helvetica', '', 7 );
$this->sc_temp_pdf->SetX( 10, true );
$this->sc_temp_pdf->SetY( 130, true ); 

# Column size, wide (description) column, table indent, row height.
$style = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
$linea = $this->sc_temp_pdf->GetY();
$col = 77;
$col1=90;
$wideCol =0;
$line = 18;

$this->sc_temp_reng=145;
$this->sc_temp_reng=$this->sc_temp_reng+1;
list($col2, $ancho) =$this->columnas_aut(4);

if($this->sc_temp_tipobalance==1)
{
$this->escribir($this->sc_temp_reng,0,2,"BALANCE GENERAL", 
			 'helvetica', 'B', 12,$ancho[1]+450,0,'C',0,'L','C');
	$this->sc_temp_reng=$this->sc_temp_reng+1;
}
else
{
$this->escribir($this->sc_temp_reng,0,2,"BALANCE GENERAL", 
			 'helvetica', 'B', 12,$ancho[1]+450,0,'C',0,'L','C');
	$this->sc_temp_reng=$this->sc_temp_reng+1;

}



$linea1 = $this->sc_temp_pdf->GetY();
$ampliar_col=0;
$ampliar_col2=0;
$this->sc_temp_pdf->Ln();

$indent =10;

$this->sc_temp_pdf->SetTextColor(0, 0, 0);
$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );



$nombre_cta=$this->buscar_descripcion_cuenta(1); 
$arreglo=$this->busqueda2(1,'1',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_act=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta(2); 
$arreglo=$this->busqueda2(2,'2',1,0);


if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_pas=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta(41); 
$arreglo=$this->busqueda2(2,'41',2,4175,4);
if(!empty($arreglo)){
	$total_final=$this->datos_no_mostrar($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(4175); 
$arreglo1=$this->busqueda2(2,'4175',4,0,0);
if(!empty($arreglo1)){
	$total_finaldescuento=$this->datos_no_mostrar($arreglo1,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$gran_total=$total_final+$total_finaldescuento;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(6); 
$arreglo2=$this->busqueda2(1,'6',1,0,0);
if(!empty($arreglo2)){
	$total_costo=$this->datos_no_mostrar($arreglo2,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$total_utilidad=$gran_total-$total_costo;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(51); 
$arreglo3=$this->busqueda2(1,'51',2,0,0);
if(!empty($arreglo3)){
	$total_final_1=$this->datos_no_mostrar($arreglo3,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(52); 
$arreglo4=$this->busqueda2(1,'52',2,0,0);
if(!empty($arreglo4)){
	$total_final_9=$this->datos_no_mostrar($arreglo4,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$total_gastos_opera=($total_final_1 +$total_final_9);

$utilidad_opera=$total_utilidad-$total_gastos_opera;



$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(53); 
$arreglo5=$this->busqueda2(1,'53',2,0,0);
if(!empty($arreglo5)){
	$total_final_101=$this->datos_no_mostrar($arreglo5,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$nombre_cta=$this->buscar_descripcion_cuenta(7); 

$arreglo6=$this->busqueda2(1,'7',1,0);
if(!empty($arreglo6)){
	$total_final_11=$this->datos_no_mostrar($arreglo6,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$total_final_10=$total_final_101+$total_final_11;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(42); 
$arreglo7=$this->busqueda2(2,'42',2,0,0);
if(!empty($arreglo7)){
	$total_final_11=$this->datos_no_mostrar($arreglo7,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$utilidad_antes=$utilidad_opera-$total_final_10+$total_final_11;

$nombre_cta=$this->buscar_descripcion_cuenta(3);
$comple2=trim($ds_puc[0][1]);

$arreglo=$this->busqueda2(2,'3',1,$comple2,9);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol+$ampliar_col, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_80=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta($comple2);
$this->sc_temp_pdf->Cell( $wideCol+$ampliar_col, $line, $nombre_cta, 0, 0, 'C',FALSE );
$this->sc_temp_pdf->Cell( $col1+200, $line, number_format("$utilidad_antes",2,",","."), 0, 0, 'R',FALSE );
$this->sc_temp_pdf->Ln();

$total_resultado=$total_final_80+$utilidad_antes;	


$this->sc_temp_pdf->SetFont( '', 'b',10 );
$this->sc_temp_pdf->Cell( $indent );
$this->sc_temp_pdf->Multicell( $wideCol+$ampliar_col, $line, "TOTAL PATRIMONIO", 0,'L',0,0);
$this->sc_temp_pdf->Cell( $col1, $line, number_format("$total_resultado",2,",","."), 0, 0, 'R',FALSE );
$this->sc_temp_pdf->Ln();
if (isset($this->sc_temp_classifica)) {$_SESSION['classifica'] = $this->sc_temp_classifica;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
if (isset($this->sc_temp_reng)) {$_SESSION['reng'] = $this->sc_temp_reng;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function numtoletras($xcifra)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                      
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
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
$xsub =$this->subfijo($xaux); 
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
$xsub =$this->subfijo($xaux);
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
$xsub =$this->subfijo($xaux);
$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
} 
break;
} 
} 
$xi = $xi + 3;
} 
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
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
$xcadena = "CERO PESOS ";
}
if ($xcifra >= 1 && $xcifra < 2)
{
$xcadena = "UN PESO ";
}
if ($xcifra >= 2)
{
$xcadena.= " PESOS "; 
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

$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                      
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';	
$xx = trim($xx);
$xstrlen = strlen($xx);
if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
$xsub = "";
if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
$xsub = "MIL";
return $xsub;

$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function num_letras($n_letra)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

 


 




 $letra =$this->numtoletras($n_letra);

return $letra;



$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function rigth()
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['reng'])) {$_SESSION['reng'] = "";}
if (!isset($this->sc_temp_reng)) {$this->sc_temp_reng = (isset($_SESSION['reng'])) ? $_SESSION['reng'] : "";}
if (!isset($_SESSION['pdf'])) {$_SESSION['pdf'] = "";}
if (!isset($this->sc_temp_pdf)) {$this->sc_temp_pdf = (isset($_SESSION['pdf'])) ? $_SESSION['pdf'] : "";}
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['classifica'])) {$_SESSION['classifica'] = "";}
if (!isset($this->sc_temp_classifica)) {$this->sc_temp_classifica = (isset($_SESSION['classifica'])) ? $_SESSION['classifica'] : "";}
                                                                                                                                     
 
      $nm_select = "select niif,(select concat(cuenta_cmp,cuenta) from puc where id_puc=cta_utilidad_basica),(select concat(cuenta_cmp,cuenta) from puc where id_puc=cta_utilidad_niif) from parametrizacion_contabilidad"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_puc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_puc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_puc = false;
          $ds_puc_erro = $this->Db->ErrorMsg();
      } 
;


$comple=$ds_puc[0][0];

$clasif=$this->sc_temp_classifica;


if($comple==1)
{
	$this->sc_temp_glo_complemento=1;
}
else
{
	$this->sc_temp_glo_complemento=0;
}

$this->sc_temp_pdf->SetFont( 'helvetica', '', 7 );
$this->sc_temp_pdf->SetX( 10, true );
$this->sc_temp_pdf->SetY( 130, true ); 

# Column size, wide (description) column, table indent, row height.
$style = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
$linea = $this->sc_temp_pdf->GetY();
$col = 77;
$col1=90;
$wideCol = 0;
$line = 18;

$this->sc_temp_reng=145;
$this->sc_temp_reng=$this->sc_temp_reng+1;
list($col2, $ancho) =$this->columnas_aut(4);

if($this->sc_temp_tipobalance==1)
{
$this->escribir($this->sc_temp_reng,0,2,"BALANCE GENERAL", 
			 'helvetica', 'B', 12,$ancho[1]+450,0,'C',0,'L','C');
	$this->sc_temp_reng=$this->sc_temp_reng+1;
}
else
{
$this->escribir($this->sc_temp_reng,0,2,"BALANCE GENERAL", 
			 'helvetica', 'B', 12,$ancho[1]+450,0,'C',0,'L','C');
	$this->sc_temp_reng=$this->sc_temp_reng+1;

}


$linea1 = $this->sc_temp_pdf->GetY();
$ampliar_col=0;
$ampliar_col2=0;
$this->sc_temp_pdf->Ln();

$indent = 60;

$this->sc_temp_pdf->SetTextColor(0, 0, 0);
$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );



$nombre_cta=$this->buscar_descripcion_cuenta(1); 
$arreglo=$this->busqueda(1,'1',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_act=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}



$nombre_cta=$this->buscar_descripcion_cuenta(2); 
$arreglo=$this->busqueda(2,'2',1,0);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_pas=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta(41); 
$arreglo=$this->busqueda(2,'41',2,4175,4);
if(!empty($arreglo)){
	$total_final=$this->datos_no_mostrar($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(4175); 
$arreglo1=$this->busqueda(2,'4175',4,0,0);
if(!empty($arreglo1)){
	$total_finaldescuento=$this->datos_no_mostrar($arreglo1,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$gran_total=$total_final+$total_finaldescuento;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(6); 
$arreglo2=$this->busqueda(1,'6',1,0,0);
if(!empty($arreglo2)){
	$total_costo=$this->datos_no_mostrar($arreglo2,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$total_utilidad=$gran_total-$total_costo;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(51); 
$arreglo3=$this->busqueda(1,'51',2,0,0);
if(!empty($arreglo3)){
	$total_final_1=$this->datos_no_mostrar($arreglo3,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(52); 
$arreglo4=$this->busqueda(1,'52',2,0,0);
if(!empty($arreglo4)){
	$total_final_9=$this->datos_no_mostrar($arreglo4,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$total_gastos_opera=($total_final_1 +$total_final_9);

$utilidad_opera=$total_utilidad-$total_gastos_opera;



$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(53); 
$arreglo5=$this->busqueda(1,'53',2,0,0);
if(!empty($arreglo5)){
	$total_final_101=$this->datos_no_mostrar($arreglo5,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$nombre_cta=$this->buscar_descripcion_cuenta(7); 

$arreglo6=$this->busqueda(1,'7',1,0);
if(!empty($arreglo6)){
	$total_final_11=$this->datos_no_mostrar($arreglo6,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$total_final_10=$total_final_101+$total_final_11;


$this->sc_temp_pdf->SetFont( 'helvetica', 'b', 9 );
$nombre_cta=$this->buscar_descripcion_cuenta(42); 
$arreglo7=$this->busqueda(2,'42',2,0,0);
if(!empty($arreglo7)){
	$total_final_11=$this->datos_no_mostrar($arreglo7,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}

$utilidad_antes=$utilidad_opera-$total_final_10+$total_final_11;

$nombre_cta=$this->buscar_descripcion_cuenta(3);
$comple2=trim($ds_puc[0][1]);

$arreglo=$this->busqueda(2,'3',1,$comple2,9);
if(!empty($arreglo)){
	$this->sc_temp_pdf->Cell( $wideCol+$ampliar_col, $line, $nombre_cta, 0, 0, 'C',FALSE );
	$total_final_80=$this->datos($arreglo,$nombre_cta,$indent,$wideCol, $line,$ampliar_col2,$col1,$line);}


$nombre_cta=$this->buscar_descripcion_cuenta($comple2);
$this->sc_temp_pdf->Cell( $wideCol+$ampliar_col, $line, $nombre_cta, 0, 0, 'C',FALSE );
$this->sc_temp_pdf->Cell( $col1, $line, number_format("$utilidad_antes",2,",","."), 0, 0, 'R',FALSE );
$this->sc_temp_pdf->Ln();

$total_resultado=$total_final_80+$utilidad_antes;	


$this->sc_temp_pdf->SetFont( '', 'b',10 );
$this->sc_temp_pdf->Cell( $indent );
$this->sc_temp_pdf->Multicell( $wideCol+$ampliar_col, $line, "TOTAL PATRIMONIO", 0,'L',0,0);
$this->sc_temp_pdf->Cell( $col1, $line, number_format("$total_resultado",2,",","."), 0, 0, 'R',FALSE );
$this->sc_temp_pdf->Ln();
if (isset($this->sc_temp_classifica)) {$_SESSION['classifica'] = $this->sc_temp_classifica;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
if (isset($this->sc_temp_pdf)) {$_SESSION['pdf'] = $this->sc_temp_pdf;}
if (isset($this->sc_temp_reng)) {$_SESSION['reng'] = $this->sc_temp_reng;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';


	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indiceret group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsrete[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
					$total_rete=round($base_gru*$ret);
					$cta_ret=$this->traer_cuenta_puc($ds_cuentas[0][2]);
					$observ_final=$observ_rete.' '."Retefuente del ".$ds_cuentas[0][0].'%';
					$result_natu=$this->debito_credito($tipo_ret,$total_rete);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecrete,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
												  $sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$subrete,$tipo_asi
												  ,$indiceret,NULL,$ds_cuentas[0][3],NULL,NULL,NULL,NULL,$base_gru);

				}

			}
		}
	}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	 
      $nm_select = "select articulo,total from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_art = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_art[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
			and movimiento=1)  and servicio_art=$art_id and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_serv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_serv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_serv = false;
          $ds_serv_erro = $this->Db->ErrorMsg();
      } 
;

			$serv_cuenta=$ds_serv[0][0];


			if($variable_ser==6 and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($dsconiva[0][0]);
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($dsconiva[0][0]);
				}


			}

			if($variable_ser==25 and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($dssiniva[0][0]);
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($dssiniva[0][0]);

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				$cta_con=$this->traer_cuenta_puc($serv_cuenta);
				$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
											  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc,$tipo_asi_serv,$indice_serv,
											  $comprasiva,NULL,NULL,NULL,NULL,NULL,$valor_base);

			}


		}


	}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc , $fecha_grupo, $indice){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	 
      $nm_select = "SELECT exento_iva FROM proveedores where idproveedores=(select proveedorid from _tmp_orden_compra 
	where id=$indice)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
			where id=iva_compra),grupo_tipo,iva_compra from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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





		if($variable_case==6 and $por_base > 0)
		{

			if($resuliva==2){

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice and iva>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($dsconiva[0][0]);
			}
			else{

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($dsconiva[0][0]);
			}


		}

		if($variable_case==25 and $por_base == 0)
		{

			if($resuliva==2){
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and iva=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($dssiniva[0][0]);
			}else{
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($dssiniva[0][0]);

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


			$cta_con=$this->traer_cuenta_puc($basegra);
			$result_natu=$this->debito_credito($tipo_con,$valor_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
										  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
										  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);

		}
		else
		{

			if($tipo_grupo==3)
			{
			$this->servicio_compra($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
								$id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc,
								$fecha_grupo,$indice,$ivacompras);

			}
			else
			{
				$cta_con=$this->traer_cuenta_puc($cta_dafault);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
											  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     


	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indicec group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		$grup=$ds_grup[$g][0];
		 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_grupo),iva_compra  
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuentas = false;
          $ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
		$iva_comp=$ds_cuentas[0][0];


		 
      $nm_select = "select  ROUND(COALESCE(SUM(iva),0)),COALESCE(SUM((recibida*valor)-dscto),0) 
			from _tmp_detalle_orden_compra 	where idcausacion=$indicec and  grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivagru = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_ivagru[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivagru = false;
          $ds_ivagru_erro = $this->Db->ErrorMsg();
      } 
;
		$tot_iva=$ds_ivagru[0][0];
		$base_iva=$ds_ivagru[0][1];




		if($iva_comp > 0)
		{


			$cta_ivag=$this->traer_cuenta_puc($iva_comp);
			$observ_finalivag=$observ_ivag.' '."IVA del ".$ds_cuentas[0][1].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fec_ivag,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);



		}
		else
		{


			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fec_ivag,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);

		}



	}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= round(($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= round(($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	 
      $nm_select = "select porcentaje,cta_contable,base from tipo_retenciones where id=$id_conceptorete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retetabla = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_retetabla[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	 
      $nm_select = "select porcentaje,cta_contable from tabla_iva where id=$id_concept"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivatabla = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_ivatabla[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	$total_rete=0;

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$causa group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsrete[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['codigo'])) {$_SESSION['codigo'] = "";}
if (!isset($this->sc_temp_codigo)) {$this->sc_temp_codigo = (isset($_SESSION['codigo'])) ? $_SESSION['codigo'] : "";}
if (!isset($_SESSION['razon_prov'])) {$_SESSION['razon_prov'] = "";}
if (!isset($this->sc_temp_razon_prov)) {$this->sc_temp_razon_prov = (isset($_SESSION['razon_prov'])) ? $_SESSION['razon_prov'] : "";}
if (!isset($_SESSION['valor_minimo'])) {$_SESSION['valor_minimo'] = "";}
if (!isset($this->sc_temp_valor_minimo)) {$this->sc_temp_valor_minimo = (isset($_SESSION['valor_minimo'])) ? $_SESSION['valor_minimo'] : "";}
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	 
      $nm_select = "select dscto,cod_provee,codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsprov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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


				$this->sc_temp_valor_minimo[$p]=$val-$resultado;

				$this->sc_temp_razon_prov[$p]=$dsprov[0][1];

				$this->sc_temp_codigo[$p]=$dsprov[0][2];	
			}


		}
	}


	$c= min($this->sc_temp_valor_minimo);

	$clave = array_search($c, $this->sc_temp_valor_minimo); 

	$idp=$this->sc_temp_razon_prov[$clave];	

	$cod_art=$this->sc_temp_codigo[$clave];	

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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_prim[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_prim = false;
          $ds_prim_erro = $this->Db->ErrorMsg();
      } 
;
		$cod_art=$ds_prim[0][0];
	}

	$this->sc_temp_valor_minimo = "";
	$this->sc_temp_razon_prov =  "";

	$c='';
	$idp='';


	return $cod_art;
if (isset($this->sc_temp_valor_minimo)) {$_SESSION['valor_minimo'] = $this->sc_temp_valor_minimo;}
if (isset($this->sc_temp_razon_prov)) {$_SESSION['razon_prov'] = $this->sc_temp_razon_prov;}
if (isset($this->sc_temp_codigo)) {$_SESSION['codigo'] = $this->sc_temp_codigo;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
                                                                                                                                     
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		 
      $nm_select = "SELECT id_pro, valor FROM promociones_detalle WHERE (articulo=$idarti and (SELECT estado FROM promociones WHERE id = id_pro) = 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $promos_arti = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $promos_arti[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $promos_arti = false;
          $promos_arti_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($promos_arti )){
			$array_promos = [];
			$array_valores = [];
			foreach($promos_arti  as $promo){
				array_push($array_promos,$promo[0]);
				array_push($array_valores,$promo[1]);
			}
			$ids = implode(",",$array_promos);
			
			 
      $nm_select = "SELECT *, IF(INSTR(dias,'$dia')>0,1,0) as valido_hoy, TIME_TO_SEC(TIMEDIFF(hora_final,'$hora_actual')) as tiempo_restante FROM promociones WHERE ( id IN($ids) and INSTR(dias,'$dia') > 0 and ('$fecha_actual' >= fecha_inicio and '$fecha_actual' <= fecha_final) and FIND_IN_SET('$this->sc_temp_usr_centrocostos', sede) > 0 and estado = 1) HAVING tiempo_restante > 0 and valido_hoy = 1 ORDER BY fecha_final, hora_final ASC, tiempo_restante ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $promo_infoo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $promo_infoo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $promo_infoo = false;
          $promo_infoo_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($promo_infoo )){
				$array_promociones = [];
				foreach($promo_infoo  as $promo_obj){
					$val_porcen = 0;
					 
      $nm_select = "SELECT valor FROM promociones_detalle WHERE id_pro=".$promo_obj[0]." and articulo=$idarti"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_porce_promo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_porce_promo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_porce_promo = false;
          $ds_porce_promo_erro = $this->Db->ErrorMsg();
      } 
;
					$val_porcen = (!empty($ds_porce_promo )) ? $ds_porce_promo[0][0] : 0;
					$obj_prom = [
						"id" => $promo_obj[0],
						"nombre" => $promo_obj[1],
						"tipo" => $promo_obj[4],
						"valor_tope" => $promo_obj[7],
						"val_porcentaje" => $val_porcen,
						"dias" => $promo_obj[11],
						"fecha_final" => $promo_obj[3],
						"hora_final" => $promo_obj[10]
					];
					array_push($array_promociones,$obj_prom);
				}
				$res["hay_errores"] = false;
				$res["message"] = "El articulo tiene vigente las siguintes promociones";
				$res["promociones_vigentes"] = $array_promociones;
			}else{
				$res["hay_errores"] = false;
				$res["message"] = "No se encontraron promociones vigentes para este articulo";
			}
		}else{
			$res["hay_errores"] = false;
			$res["message"] = "No existen promociones activas para este articulo.";
		}
	}else{
		$res["hay_errores"] = true;
		$res["error_message"] = $log_errores;
	}
	return $res;
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     



	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinvdev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsinvdev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinvdev = false;
          $dsinvdev_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($dsinvdev ))
	{

		$inv_id_libinternadev=$dsinvdev[0][0];
		$cant_antigua_libinternadev=$dsinvdev[0][10];
		$valor_antiguo_libinternadev=$dsinvdev[0][11];
		$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
		$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev) / 											$cantidades_inv_libinternadev);

		
     $nm_select = "UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinternadev, 																c_saldo=$valor_antiguo_libinternadev,total_saldop=$total_antiguo_libinternadev, 													cantidad_nueva=$cantidad_1_libinternadev, c_nuevo=$valorinv_inicial_libinternadev, 													total_nuevop=$total_nuevo_libinternadev, total_unidades=$cantidades_inv_libinternadev, 												costo_promedioinv=$costo_promedio_nuevo_libinternadev  WHERE id_inv = $inv_id_libinternadev"; 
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

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and 										ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC 								LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv1dev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsinv1dev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv1dev = false;
          $dsinv1dev_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($dsinv1dev ))
		{
			$cant_antigua_libinternadev=0;
			$valor_antiguo_libinternadev=0;
			$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
			$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
			$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

			$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

		$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

		}
		else
		{


			$fultimo_libinternadev=$dsinv1dev[0][1];

			if($fultimo_libinternadev<$fec_libinternadev)	
			{		    

				$inv_id_libinternadev=$dsinv1dev[0][0];
				$cant_antigua_libinternadev=$dsinv1dev[0][10];
				$valor_antiguo_libinternadev=$dsinv1dev[0][11];
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

			}
			else
			{

				$cant_antigua_libinternadev=0;
				$valor_antiguo_libinternadev=0;
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);


			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 







			}


		}
	}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	if($indice_puc >0){
		 
      $nm_select = "select concat(cuenta_cmp,cuenta) from puc where id_puc=$indice_puc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstraer_ctapuc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dstraer_ctapuc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	

	$res_df = [];
	 
      $nm_select = "SELECT FM.id_formulario, (SELECT F.formulario FROM tipo_formularios as F WHERE F.id=FM.id_formulario), FM.id_fuente, FM.id_mov,(SELECT count(FP.id_pref) FROM tipo_formulario_prefijo as FP WHERE FP.id_formulario=FM.id_formulario),(SELECT count(I.movimiento) FROM relacion_tcuenta_tmovimiento as I WHERE I.movimiento = FM.id_formulario) FROM tipo_formulario_maestro as FM WHERE FM.id_formulario=$id_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $lib_ds_form = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $lib_ds_form[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$detalles_form =$this->detalles_formulario($id_formulario);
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $lib_ds_nommov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function proceso_inventario_interno($articulo_proc, $fecha_var_proc, $sitio_proc, $tipo_cont_pro_proc){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsinv_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv_proc = false;
          $dsinv_proc_erro = $this->Db->ErrorMsg();
      } 
;

	$contar_proc = count($dsinv_proc );



	for($inv_proc=0;$inv_proc<$contar_proc;$inv_proc++)
	{

		$inv_id_proc=$dsinv_proc[$inv_proc][0];
		$fec_proc=$dsinv_proc[$inv_proc][1];

		 
      $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 							fecha<'$fec_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsfecha_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsfecha_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsfecha_proc = false;
          $dsfecha_proc_erro = $this->Db->ErrorMsg();
      } 
;

		if(empty($dsfecha_proc ))
		{
			$cant_antigua_proc=$dsinv_proc[$inv_proc][4];
			$valor_antiguo_proc=$dsinv_proc[$inv_proc][5];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$dsinv_proc[$inv_proc][7];
			$costoinser_proc=$dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;



		}
		else
		{	
			$cant_antigua_proc=$dsfecha_proc[0][10];
			$valor_antiguo_proc=$dsfecha_proc[0][11];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$dsinv_proc[$inv_proc][7];
			$costoinser_proc=$dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;


		}
		if($cantidades_inv_proc==0)
			$costo_promedio_nuevo_proc=0;
		else
			$costo_promedio_nuevo_proc=(($total_antiguo_proc+$total_nuevo_proc)/$cantidades_inv_proc);

		
     $nm_select = "UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_proc, c_saldo=$valor_antiguo_proc, 									total_saldop=$total_antiguo_proc, cantidad_nueva=$rec_proc, c_nuevo=$costoinser_proc, 												total_nuevop=$total_nuevo_proc,total_unidades=$cantidades_inv_proc, 																costo_promedioinv=$costo_promedio_nuevo_proc  WHERE id_inv = $inv_id_proc"; 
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 												$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     



	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsinv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv = false;
          $dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($dsinv ))
	{

		$inv_id_libinterna=$dsinv[0][0];
		$cant_antigua_libinterna=$dsinv[0][10];
		$valor_antiguo_libinterna=$dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna) / 											$cantidades_inv_libinterna);

		
     $nm_select = "UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinterna, 																c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 															cantidad_nueva=$cantidad_1_libinterna, c_nuevo=$valorinv_inicial_libinterna, 														total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 													costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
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

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and 														ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv1 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsinv1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsinv1 = false;
          $dsinv1_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($dsinv1 ))
		{
			$cant_antigua_libinterna=0;
			$valor_antiguo_libinterna=0;
			$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
			$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
			$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

			$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 



		}
		else
		{


			$fultimo_libinterna=$dsinv1[0][1];

			if($fultimo_libinterna<$fec_libinterna)	
			{		    

				$inv_id_libinterna=$dsinv1[0][0];
				$cant_antigua_libinterna=$dsinv1[0][10];
				$valor_antiguo_libinterna=$dsinv1[0][11];
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 


			}
			else
			{

				$cant_antigua_libinterna=0;
				$valor_antiguo_libinterna=0;
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);


			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 






			}


		}
	}



$this->proceso_inventario_interno($cauarticulo_libinterna,$fec_libinterna,$sede_libinterna,$tipocontabilidad_libinterna);  

	if($tipocontabilidad_libinterna==1)	
	{
	$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
			existencia_x_cc where articulos =$cant_art_pro and  tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cant_verifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_cant_verifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsult_costo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='')
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$momento_actual_kardex=date('Y-m-d h:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardex"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscaract = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dscaract[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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

	$insert_table_kardex  = 'existencia_x_cc';      
	$insert_fields__kardex = array(   
		'fecha' => "'$momento_actual_kardex'",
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	 
      $nm_select = "select id_inv,total_unidades from inv_costopromedio where art=$cauarticulo and ccosto=$sede and 					tipo_contabilidad = $libro_cont order by id_inv DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsinv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsinv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_cant_cp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	

	$obj_consecutivo = [];
	$log_errores = "";
	if($pref == null){
		$obj_consecutivo["con_prefijo"] = false;
		 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto='')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_conse = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_conse[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_conse = false;
          $ds_conse_erro = $this->Db->ErrorMsg();
      } 
;

	}else{
		$obj_consecutivo["con_prefijo"] = true;
		 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto=$subcen and pref='$pref')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_conse = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_conse[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_conse = false;
          $ds_conse_erro = $this->Db->ErrorMsg();
      } 
;

	}

	if(!empty($ds_conse )){

		$obj_consecutivo["mov_dinamico"] = $ds_conse[0][0];
		$obj_consecutivo["descripcion"] = $ds_conse[0][1];
		$obj_consecutivo["fuente_contable"] = $ds_conse[0][2];
		$obj_consecutivo["formulario"] = $formulario;
		$obj_consecutivo["mov_inventario"] = $mov_inve;
		$obj_consecutivo["subcentro"] = $subcen;

		if($pref == null){
			if(!empty($ds_conse[0][2])){
				 
      $nm_select = "SELECT consecutivo FROM fuentes_contables WHERE id=".$ds_conse[0][2] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_consecutivo = false;
          $ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
				$obj_consecutivo["conse_actual"] = (int)$ds_consecutivo[0][0];
				$obj_consecutivo["estado"] = "ok";
			}else{
				$log_errores .= "El movimiento no tiene fuente contable.";
				$obj_consecutivo["estado"] = "error";
			}
		}else{
			$obj_consecutivo["prefijo"] = $pref;
			 
      $nm_select = "SELECT id_pref,consecutivo FROM tipo_formulario_prefijo WHERE(id_formulario=$formulario and subcentro=$subcen and mov_inventario=$mov_inve and prefijo='$pref')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_consecutivo = false;
          $ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($ds_consecutivo )){
				$obj_consecutivo["id_pref"] = $ds_consecutivo[0][0];
				$obj_consecutivo["conse_actual"] = $ds_consecutivo[0][1];
				$obj_consecutivo["estado"] = "ok";
			}else{
				$log_errores .= "No se encontró consecutivo para el prefijo $pref";
				$obj_consecutivo["estado"] = "error" ;
			}
		}

	}else{
		$log_errores .= "No se encontró movimiento dinámico. para formulario=$formulario, movinve=$mov_inve, subcen=$subcen";
		$obj_consecutivo["estado"] = "error";
	}

	if($log_errores != ""){
		$obj_consecutivo["errores"] = $log_errores;
	}

	return $obj_consecutivo;
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	

	$realizado = false;
	if($objconse != null){
		if($objconse["con_prefijo"] == false){
			$new_conse = $objconse["conse_actual"] + 1;
			
     $nm_select = "UPDATE fuentes_contables SET consecutivo=$new_conse WHERE id=".$objconse["fuente_contable"]; 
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
			$new_conse = ($objconse["conse_actual"] + 1);
			
     $nm_select = "UPDATE tipo_formulario_prefijo SET consecutivo=$new_conse WHERE id_pref=".$objconse["id_pref"]; 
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $consecutivo_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $consecutivo_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$res_conse = [];
	if($movimiento_lib != 0){
		 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib),mov_inventario FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario_lib and mov_inventario=$movimiento_lib)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $consecutivo_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $consecutivo_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id = 
		(select otros_imp_ventas from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_ivart[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     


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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_resolid = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_resolid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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

		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $ds_resolid[0][6];
		$result_res["conse_final"] = $ds_resolid[0][7];
		$result_res["prefijo"] = $ds_resolid[0][2];
		$result_res["centro_costo"] = $ds_resolid[0][1];
		$result_res["observacion"] = $ds_resolid[0][9];
		$result_res["resolucion"] = $ds_resolid[0][3]." de ".$ds_resolid[0][2]." ".$ds_resolid[0][6]." a ".$ds_resolid[0][2]." ".$ds_resolid[0][7];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$sql_resol = "select * from factura_parametros where idcentrocosto=$centroc and movimiento in($mov,99)";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_resolid = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_resolid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_resol[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	 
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_valido[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0),(select nombre from articulo where idarticulo=$art_pro) FROM 
			existencia_x_cc where articulos =$art_pro and centro_costo=	$centro_verifica and tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsverifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsverifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select utilidad,id,automatico from lista_precios_venta where id_articulo=$idproducto and centro_costo=$centro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsutil = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsutil[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsutil = false;
          $dsutil_erro = $this->Db->ErrorMsg();
      } 
;

	$auto=$dsutil[0][2];

	if($auto==1)
	{

		if(!empty ($dsutil ))
		{
			$util=$dsutil[0][0];
			$identifica=$dsutil[0][1];

			$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

			$valor_utilidad=round(($costo_p*$util)/100); 

			$valor_iva=round((($valor_utilidad+$costo_p)*$porcentaje_iva)/100);

			$valor_venta=round($costo_p+$valor_utilidad+$valor_iva); 

			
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

			$valor_iva=round((($valor_utilidad+$costo_p)*$porcentaje_iva)/100);

			$costo_mas_iva=$costo_p+$valor_iva;

			$valor_venta=round($costo_p+$valor_utilidad+$valor_iva); 


			$insert_table  = 'lista_precios_venta';      
			$insert_fields = array(   
				'id_articulo' => "'$idproducto'", 	
				'centro_costo' => "'$centro '",
				'utilidad' => "'$util'",
				'valor_venta' => "'$valor_venta'",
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstipocuenta = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dstipocuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstipocuenta = false;
          $dstipocuenta_erro = $this->Db->ErrorMsg();
      } 
;

	$id_reteiva=$dstipocuenta[0][3];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_retiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_ret[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_retica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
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

$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	 
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM exist_cc_consolidado WHERE articulo=$articulo1 and 
	centro_costo=$centro LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds = false;
          $ds_erro = $this->Db->ErrorMsg();
      } 
;
	

	$costo_p= (!empty($ds ) && !empty($ds[0][0])) ? $ds[0][0] : 0 ;

	return $costo_p;
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     	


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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	
	 
      $nm_select = "select porcentaje from tabla_iva where id = 
		(select $iva_tipo from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $ds_ivart[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=NULL,
								   $por_ret_ica=NULL,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                                                     
	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';

	if($tipo_as==NULL){	

		 
      $nm_select = "SELECT `id_puc` FROM `puc` WHERE concat(TRIM(`cuenta_cmp`),`cuenta`) =$cuenta_cont_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsctaas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsctaas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		$insert_table_det  = 'asientos_detalles_formularios';      
		$insert_fields_det = array(   
			'maestro_asi' => "'$identificacion_as'",
			'idformulario_asi' => "'$tipomov_as'",	
			'cuenta_asi' => "'$cuenta_cont_as'",
			'debito_asi' => "'$valor_debito_as'",
			'credito_asi' => "'$valor_credito_as'",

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

	}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     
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

$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'on';
                                                                                                                                     

	$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro']='off';
	 
      $nm_select = "select * from smtpcorreo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmtp = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsmtp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $dsmail[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		$mail_to             =  $dsmail[0][0];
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
$_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
}
   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT")
       {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT")
       {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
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
   $_SESSION['scriptcase']['balance_general_comparativo_mensual']['contr_erro'] = 'off';
   $Sc_lig_md5 = false;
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
            nm_limpa_str_balance_general_comparativo_mensual($nmgp_val);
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
            nm_limpa_str_balance_general_comparativo_mensual($nmgp_val);
            $nmgp_val = NM_decode_input($nmgp_val);
            $$nmgp_var = $nmgp_val;
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["pdf"])) 
   {
       $_SESSION["pdf"] = $_POST["pdf"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["pdf"]);
   }
   if (isset($_GET["pdf"])) 
   {
       $_SESSION["pdf"] = $_GET["pdf"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["pdf"]);
   }
   if (!isset($_SESSION["pdf"])) 
   {
       $_SESSION["pdf"] = "";
   }
   if (isset($_POST["tipobalance"])) 
   {
       $_SESSION["tipobalance"] = $_POST["tipobalance"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["tipobalance"]);
   }
   if (isset($_GET["tipobalance"])) 
   {
       $_SESSION["tipobalance"] = $_GET["tipobalance"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["tipobalance"]);
   }
   if (!isset($_SESSION["tipobalance"])) 
   {
       $_SESSION["tipobalance"] = "";
   }
   if (isset($_POST["insqlestado"])) 
   {
       $_SESSION["insqlestado"] = $_POST["insqlestado"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["insqlestado"]);
   }
   if (isset($_GET["insqlestado"])) 
   {
       $_SESSION["insqlestado"] = $_GET["insqlestado"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["insqlestado"]);
   }
   if (!isset($_SESSION["insqlestado"])) 
   {
       $_SESSION["insqlestado"] = "";
   }
   if (isset($_POST["glo_complemento"])) 
   {
       $_SESSION["glo_complemento"] = $_POST["glo_complemento"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["glo_complemento"]);
   }
   if (isset($_GET["glo_complemento"])) 
   {
       $_SESSION["glo_complemento"] = $_GET["glo_complemento"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["glo_complemento"]);
   }
   if (!isset($_SESSION["glo_complemento"])) 
   {
       $_SESSION["glo_complemento"] = "";
   }
   if (isset($_POST["classifica"])) 
   {
       $_SESSION["classifica"] = $_POST["classifica"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["classifica"]);
   }
   if (isset($_GET["classifica"])) 
   {
       $_SESSION["classifica"] = $_GET["classifica"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["classifica"]);
   }
   if (!isset($_SESSION["classifica"])) 
   {
       $_SESSION["classifica"] = "";
   }
   if (isset($_POST["rutafirma"])) 
   {
       $_SESSION["rutafirma"] = $_POST["rutafirma"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["rutafirma"]);
   }
   if (isset($_GET["rutafirma"])) 
   {
       $_SESSION["rutafirma"] = $_GET["rutafirma"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["rutafirma"]);
   }
   if (!isset($_SESSION["rutafirma"])) 
   {
       $_SESSION["rutafirma"] = "";
   }
   if (isset($_POST["renglon"])) 
   {
       $_SESSION["renglon"] = $_POST["renglon"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["renglon"]);
   }
   if (isset($_GET["renglon"])) 
   {
       $_SESSION["renglon"] = $_GET["renglon"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["renglon"]);
   }
   if (!isset($_SESSION["renglon"])) 
   {
       $_SESSION["renglon"] = "";
   }
   if (isset($_POST["valy"])) 
   {
       $_SESSION["valy"] = $_POST["valy"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["valy"]);
   }
   if (isset($_GET["valy"])) 
   {
       $_SESSION["valy"] = $_GET["valy"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["valy"]);
   }
   if (!isset($_SESSION["valy"])) 
   {
       $_SESSION["valy"] = "";
   }
   if (isset($_POST["reng"])) 
   {
       $_SESSION["reng"] = $_POST["reng"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["reng"]);
   }
   if (isset($_GET["reng"])) 
   {
       $_SESSION["reng"] = $_GET["reng"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["reng"]);
   }
   if (!isset($_SESSION["reng"])) 
   {
       $_SESSION["reng"] = "";
   }
   if (isset($_POST["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_POST["usr_empresa"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["usr_empresa"]);
   }
   if (isset($_GET["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_GET["usr_empresa"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["usr_empresa"]);
   }
   if (!isset($_SESSION["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = "";
   }
   if (isset($_POST["insqlestado2"])) 
   {
       $_SESSION["insqlestado2"] = $_POST["insqlestado2"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["insqlestado2"]);
   }
   if (isset($_GET["insqlestado2"])) 
   {
       $_SESSION["insqlestado2"] = $_GET["insqlestado2"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["insqlestado2"]);
   }
   if (!isset($_SESSION["insqlestado2"])) 
   {
       $_SESSION["insqlestado2"] = "";
   }
   if (isset($_POST["cabezaf"])) 
   {
       $_SESSION["cabezaf"] = $_POST["cabezaf"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["cabezaf"]);
   }
   if (isset($_GET["cabezaf"])) 
   {
       $_SESSION["cabezaf"] = $_GET["cabezaf"];
       nm_limpa_str_balance_general_comparativo_mensual($_SESSION["cabezaf"]);
   }
   if (!isset($_SESSION["cabezaf"])) 
   {
       $_SESSION["cabezaf"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "balance_general_comparativo_mensual";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'balance_general_comparativo_mensual' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('balance_general_comparativo_mensual' == $sReferer || 'balance_general_comparativo_mensual_' == substr($sReferer, 0, 36))
       {
           $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'balance_general_comparativo_mensual')
   {
       $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['balance_general_comparativo_mensual']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/balance_general_comparativo_mensual_erro.php");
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
                nm_limpa_str_balance_general_comparativo_mensual($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($pdf)) 
       {
           $_SESSION['pdf'] = $pdf;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["pdf"]);
       }
       if (isset($tipobalance)) 
       {
           $_SESSION['tipobalance'] = $tipobalance;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["tipobalance"]);
       }
       if (isset($insqlestado)) 
       {
           $_SESSION['insqlestado'] = $insqlestado;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["insqlestado"]);
       }
       if (isset($glo_complemento)) 
       {
           $_SESSION['glo_complemento'] = $glo_complemento;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["glo_complemento"]);
       }
       if (isset($classifica)) 
       {
           $_SESSION['classifica'] = $classifica;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["classifica"]);
       }
       if (isset($rutafirma)) 
       {
           $_SESSION['rutafirma'] = $rutafirma;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["rutafirma"]);
       }
       if (isset($renglon)) 
       {
           $_SESSION['renglon'] = $renglon;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["renglon"]);
       }
       if (isset($valy)) 
       {
           $_SESSION['valy'] = $valy;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["valy"]);
       }
       if (isset($reng)) 
       {
           $_SESSION['reng'] = $reng;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["reng"]);
       }
       if (isset($usr_empresa)) 
       {
           $_SESSION['usr_empresa'] = $usr_empresa;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["usr_empresa"]);
       }
       if (isset($insqlestado2)) 
       {
           $_SESSION['insqlestado2'] = $insqlestado2;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["insqlestado2"]);
       }
       if (isset($cabezaf)) 
       {
           $_SESSION['cabezaf'] = $cabezaf;
           nm_limpa_str_balance_general_comparativo_mensual($_SESSION["cabezaf"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_balance_general_comparativo_mensual = new balance_general_comparativo_mensual_apl();
   $contr_balance_general_comparativo_mensual->controle();
//
   function nm_limpa_str_balance_general_comparativo_mensual(&$str)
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

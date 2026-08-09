<?php
//
   include_once('gs_form_auditoria_consultas_session.php');
           include_once("../_lib/lib/php/fix.php");
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
       if (!function_exists("sc_check_mobile"))
       {
           include_once("../_lib/lib/php/nm_check_mobile.php");
       }
       $_SESSION['scriptcase']['device_mobile'] = sc_check_mobile();
       if (!isset($_SESSION['scriptcase']['display_mobile']))
       {
           $_SESSION['scriptcase']['display_mobile'] = true;
       }
       if ($_SESSION['scriptcase']['device_mobile'])
       {
           if ($_SESSION['scriptcase']['display_mobile'] && isset($_POST['_sc_force_mobile']) && 'out' == $_POST['_sc_force_mobile'])
           {
               $_SESSION['scriptcase']['display_mobile'] = false;
           }
           elseif (!$_SESSION['scriptcase']['display_mobile'] && isset($_POST['_sc_force_mobile']) && 'in' == $_POST['_sc_force_mobile'])
           {
               $_SESSION['scriptcase']['display_mobile'] = true;
           }
       }

   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['error_buffer'] = '';

   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_cache']  = "";
   $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_doc']        = "";
   $NM_dir_atual = getcwd();
   if (empty($NM_dir_atual))
   {
       $str_path_sys  = (isset($_SERVER['SCRIPT_FILENAME'])) ? $_SERVER['SCRIPT_FILENAME'] : $_SERVER['ORIG_PATH_TRANSLATED'];
       $str_path_sys  = str_replace("\\", '/', $str_path_sys);
   }
   else
   {
       $sc_nm_arquivo = explode("/", $_SERVER['PHP_SELF']);
       $str_path_sys  = str_replace("\\", "/", getcwd()) . "/" . $sc_nm_arquivo[count($sc_nm_arquivo)-1];
   }
   //check publication with the prod
   $str_path_apl_url = $_SERVER['PHP_SELF'];
   $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
   $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
   $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
   $str_path_apl_dir = substr($str_path_sys, 0, strrpos($str_path_sys, "/"));
   $str_path_apl_dir = substr($str_path_apl_dir, 0, strrpos($str_path_apl_dir, "/")+1);
   //check prod
   if(empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_prod']))
   {
           /*check prod*/$_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
   }
   //check img
   if(empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imagens']))
   {
           /*check img*/$_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
   }
   //check tmp
   if(empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imag_temp']))
   {
           /*check tmp*/$_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   //check cache
   if(empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_cache']))
   {
           /*check cache*/$_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
   }
   //check doc
   if(empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_doc']))
   {
           /*check doc*/$_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
   }
   //end check publication with the prod
//
class gs_form_auditoria_consultas_ini
{
   var $nm_cod_apl;
   var $nm_nome_apl;
   var $nm_seguranca;
   var $nm_grupo;
   var $nm_grupo_versao;
   var $nm_autor;
   var $nm_versao_sc;
   var $nm_tp_lic_sc;
   var $nm_dt_criacao;
   var $nm_hr_criacao;
   var $nm_autor_alt;
   var $nm_dt_ult_alt;
   var $nm_hr_ult_alt;
   var $nm_timestamp;
   var $cor_bg_table;
   var $border_grid;
   var $cor_bg_grid;
   var $cor_cab_grid;
   var $cor_borda;
   var $cor_txt_cab_grid;
   var $cab_fonte_tipo;
   var $cab_fonte_tamanho;
   var $rod_fonte_tipo;
   var $rod_fonte_tamanho;
   var $cor_rod_grid;
   var $cor_txt_rod_grid;
   var $cor_barra_nav;
   var $cor_titulo;
   var $cor_txt_titulo;
   var $titulo_fonte_tipo;
   var $titulo_fonte_tamanho;
   var $cor_grid_impar;
   var $cor_grid_par;
   var $cor_txt_grid;
   var $texto_fonte_tipo;
   var $texto_fonte_tamanho;
   var $cor_lin_grupo;
   var $cor_txt_grupo;
   var $grupo_fonte_tipo;
   var $grupo_fonte_tamanho;
   var $cor_lin_sub_tot;
   var $cor_txt_sub_tot;
   var $sub_tot_fonte_tipo;
   var $sub_tot_fonte_tamanho;
   var $cor_lin_tot;
   var $cor_txt_tot;
   var $tot_fonte_tipo;
   var $tot_fonte_tamanho;
   var $cor_link_cab;
   var $cor_link_dados;
   var $img_fun_pag;
   var $img_fun_cab;
   var $img_fun_rod;
   var $img_fun_tit;
   var $img_fun_gru;
   var $img_fun_tot;
   var $img_fun_sub;
   var $img_fun_imp;
   var $img_fun_par;
   var $root;
   var $server;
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
   var $str_schema_all;
   var $str_google_fonts;
   var $str_conf_reg;
   var $path_cep;
   var $path_secure;
   var $path_js;
   var $path_adodb;
   var $path_grafico;
   var $path_atual;
   var $Gd_missing;
   var $sc_site_ssl;
   var $nm_cont_lin;
   var $nm_limite_lin;
   var $nm_limite_lin_prt;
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
   var $nm_col_dinamica   = array();
   var $nm_order_dinamico = array();
   var $nm_hidden_pages   = array();
   var $nm_page_names     = array();
   var $nm_page_blocks    = array();
   var $nm_block_page     = array();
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
   var $sc_lig_iframe = array();
   var $force_db_utf8 = true;
//
   function init()
   {
       global
             $nm_url_saida, $nm_apl_dependente, $script_case_init;

      @ini_set('magic_quotes_runtime', 0);
      $this->sc_page = $script_case_init;
      $_SESSION['scriptcase']['sc_num_page'] = $script_case_init;
      $_SESSION['scriptcase']['sc_ctl_ajax'] = 'part';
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
      $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "gs_form_auditoria_consultas"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "alejodelgado"; 
      $this->nm_script_by    = "netmake"; 
      $this->nm_script_type  = "PHP"; 
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20200928"; 
      $this->nm_hr_criacao   = "095842"; 
      $this->nm_autor_alt    = "alejodelgado"; 
      $this->nm_dt_ult_alt   = "20250523"; 
      $this->nm_hr_ult_alt   = "152125"; 
      list($NM_usec, $NM_sec) = explode(" ", microtime()); 
      $this->nm_timestamp    = (float) $NM_sec; 
      $this->nm_app_version  = "1.1.0"; 
// 
      $this->border_grid           = ""; 
      $this->cor_bg_grid           = ""; 
      $this->cor_bg_table          = ""; 
      $this->cor_borda             = ""; 
      $this->cor_cab_grid          = ""; 
      $this->cor_txt_pag           = ""; 
      $this->cor_link_pag          = ""; 
      $this->pag_fonte_tipo        = ""; 
      $this->pag_fonte_tamanho     = ""; 
      $this->cor_txt_cab_grid      = ""; 
      $this->cab_fonte_tipo        = ""; 
      $this->cab_fonte_tamanho     = ""; 
      $this->rod_fonte_tipo        = ""; 
      $this->rod_fonte_tamanho     = ""; 
      $this->cor_rod_grid          = ""; 
      $this->cor_txt_rod_grid      = ""; 
      $this->cor_barra_nav         = ""; 
      $this->cor_titulo            = ""; 
      $this->cor_txt_titulo        = ""; 
      $this->titulo_fonte_tipo     = ""; 
      $this->titulo_fonte_tamanho  = ""; 
      $this->cor_grid_impar        = ""; 
      $this->cor_grid_par          = ""; 
      $this->cor_txt_grid          = ""; 
      $this->texto_fonte_tipo      = ""; 
      $this->texto_fonte_tamanho   = ""; 
      $this->cor_lin_grupo         = ""; 
      $this->cor_txt_grupo         = ""; 
      $this->grupo_fonte_tipo      = ""; 
      $this->grupo_fonte_tamanho   = ""; 
      $this->cor_lin_sub_tot       = ""; 
      $this->cor_txt_sub_tot       = ""; 
      $this->sub_tot_fonte_tipo    = ""; 
      $this->sub_tot_fonte_tamanho = ""; 
      $this->cor_lin_tot           = ""; 
      $this->cor_txt_tot           = ""; 
      $this->tot_fonte_tipo        = ""; 
      $this->tot_fonte_tamanho     = ""; 
      $this->cor_link_cab          = ""; 
      $this->cor_link_dados        = ""; 
      $this->img_fun_pag           = ""; 
      $this->img_fun_cab           = ""; 
      $this->img_fun_rod           = ""; 
      $this->img_fun_tit           = ""; 
      $this->img_fun_gru           = ""; 
      $this->img_fun_tot           = ""; 
      $this->img_fun_sub           = ""; 
      $this->img_fun_imp           = ""; 
      $this->img_fun_par           = ""; 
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
// 
      $this->sc_site_ssl     = (isset($_SERVER['HTTP_REFERER']) && strtolower(substr($_SERVER['HTTP_REFERER'], 0, 5)) == 'https') ? true : false;
      $this->sc_protocolo    = ($this->sc_site_ssl) ? 'https://' : 'http://';
      $this->path_prod       = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_prod'];
      $this->path_imagens    = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imag_temp'];
      $this->path_cache      = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_doc'];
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
      $this->str_schema_all  = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
      $this->str_google_fonts  = isset($str_google_fonts)?$str_google_fonts:'';
      $this->server          = (isset($_SERVER['SERVER_NAME'])) ? $_SERVER['SERVER_NAME'] : $_SERVER['HTTP_HOST'];
      if (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] != 80 && !$this->sc_site_ssl )
      {
          $this->server         .= ":" . $_SERVER['SERVER_PORT'];
      }
      $this->server_pdf      = $this->sc_protocolo . $this->server;
      $this->server          = "";
      $this->sc_protocolo    = "";
      $str_path_web          = $_SERVER['PHP_SELF'];
      $str_path_web          = str_replace("\\", '/', $str_path_web);
      $str_path_web          = str_replace('//', '/', $str_path_web);
      $this->root            = substr($str_path_sys, 0, -1 * strlen($str_path_web));
      $this->path_aplicacao  = substr($str_path_sys, 0, strrpos($str_path_sys, '/'));
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/gs_form_auditoria_consultas';
      $this->path_embutida   = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/') + 1);
      $this->path_aplicacao .= '/';
      $this->path_link       = substr($str_path_web, 0, strrpos($str_path_web, '/'));
      $this->path_link       = substr($this->path_link, 0, strrpos($this->path_link, '/')) . '/';
      $this->path_help       = $this->path_link . "_lib/webhelp/";
      $this->path_lang       = "../_lib/lang/";
      $this->path_lang_js    = "../_lib/js/";
      $this->path_botoes     = $this->path_link . "_lib/img";
      $this->path_img_global = $this->path_link . "_lib/img";
      $this->path_img_modelo = $this->path_link . "_lib/img";
      $this->path_icones     = $this->path_link . "_lib/img";
      $this->path_imag_cab   = $this->path_link . "_lib/img";
      $this->path_btn        = $this->root . $this->path_link . "_lib/buttons/";
      $this->path_css        = $this->root . $this->path_link . "_lib/css/";
      $this->path_lib_php    = $this->root . $this->path_link . "_lib/lib/php/";
      $this->url_lib_js      = $this->path_link . "_lib/lib/js/";
      $this->url_lib         = $this->path_link . '/_lib/';
      $this->url_third       = $this->path_prod . '/third/';
      $this->path_cep        = $this->path_prod . "/cep";
      $this->path_cor        = $this->path_prod . "/cor";
      $this->path_js         = $this->path_prod . "/lib/js";
      $this->path_libs       = $this->root . $this->path_prod . "/lib/php";
      $this->path_third      = $this->root . $this->path_prod . "/third";
      $this->path_secure     = $this->root . $this->path_prod . "/secure";
      $this->path_adodb      = $this->root . $this->path_prod . "/third/adodb";

      $_SESSION['scriptcase']['dir_temp'] = $this->root . $this->path_imag_temp;
      if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['actual_lang']) || $_SESSION['scriptcase']['gs_form_auditoria_consultas']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['gs_form_auditoria_consultas']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      global $inicial_gs_form_auditoria_consultas;
      if (isset($_SESSION['scriptcase']['user_logout']))
      {
          foreach ($_SESSION['scriptcase']['user_logout'] as $ind => $parms)
          {
              if (isset($_SESSION[$parms['V']]) && $_SESSION[$parms['V']] == $parms['U'])
              {
                  $nm_apl_dest = $parms['R'];
                  $dir = explode("/", $nm_apl_dest);
                  if (count($dir) == 1)
                  {
                      $nm_apl_dest = str_replace(".php", "", $nm_apl_dest);
                      $nm_apl_dest = $this->path_link . SC_dir_app_name($nm_apl_dest) . "/";
                  }
                  unset($_SESSION['scriptcase']['user_logout'][$ind]);
                  if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag) && $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag)
                  {
                      $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['action']  = $nm_apl_dest;
                      $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['target']  = $parms['T'];
                      $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['metodo']  = "post";
                      $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
                      gs_form_auditoria_consultas_pack_ajax_response();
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
      $str_path = substr($this->path_prod, 0, strrpos($this->path_prod, '/') + 1); 
      if (!is_file($this->root . $str_path . 'devel/class/xmlparser/nmXmlparserIniSys.class.php'))
      {
          unset($_SESSION['scriptcase']['nm_sc_retorno']);
          unset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']);
      }
      include($this->path_lang . $this->str_lang . ".lang.php");
      include($this->path_lang . "config_region.php");
      include($this->path_lang . "lang_config_region.php");
      $_SESSION['scriptcase']['charset'] = "UTF-8";
      ini_set('default_charset', $_SESSION['scriptcase']['charset']);
      $_SESSION['scriptcase']['charset_html']  = (isset($this->sc_charset[$_SESSION['scriptcase']['charset']])) ? $this->sc_charset[$_SESSION['scriptcase']['charset']] : $_SESSION['scriptcase']['charset'];

      asort($this->Nm_lang_conf_region);
      foreach ($this->Nm_lang_conf_region as $ind => $dados)
      {
         if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
         {
             $this->Nm_lang_conf_region[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
         }
      }
      if (isset($this->Nm_lang['lang_errm_dbcn_conn']))
      {
          $_SESSION['scriptcase']['db_conn_error'] = $this->Nm_lang['lang_errm_dbcn_conn'];
      }
      if (!function_exists("mb_convert_encoding"))
      {
          echo "<div><font size=6>" . $this->Nm_lang['lang_othr_prod_xtmb'] . "</font></div>";exit;
      } 
      elseif (!function_exists("sc_convert_encoding"))
      {
          echo "<div><font size=6>" . $this->Nm_lang['lang_othr_prod_xtsc'] . "</font></div>";exit;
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
      if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "  </HEAD>\r\n";
              $SS_cod_html .= "   <body>\r\n";
          }
          else {
              $SS_cod_html .= "    <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n";
              $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_form.css\"/>\r\n";
              $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_form" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\"/>\r\n";
              $SS_cod_html .= "  </HEAD>\r\n";
              $SS_cod_html .= "   <body class=\"scFormPage\">\r\n";
              $SS_cod_html .= "    <table align=\"center\"><tr><td style=\"padding: 0\"><div class=\"scFormBorder\">\r\n";
              $SS_cod_html .= "    <table width='100%' cellspacing=0 cellpadding=0><tr><td class=\"scFormDataOdd\" style=\"padding: 15px 30px; text-align: center\">\r\n";
              $SS_cod_html .= $this->Nm_lang['lang_errm_expired_session'] . "\r\n";
              $SS_cod_html .= "     <form name=\"Fsession_redir\" method=\"post\"\r\n";
              $SS_cod_html .= "           target=\"_self\">\r\n";
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']);
          unset($_SESSION['sc_session']);
      }
      if (isset($SS_cod_html) && isset($_GET['nmgp_opcao']) && (substr($_GET['nmgp_opcao'], 0, 14) == "ajax_aut_comp_" || substr($_GET['nmgp_opcao'], 0, 13) == "ajax_autocomp"))
      {
          unset($_SESSION['sc_session']);
          $oJson = new Services_JSON();
          echo $oJson->encode("ss_time_out");
          exit;
      }
      elseif (isset($SS_cod_html) && isset($_POST['nmgp_opcao']) && ($_POST['nmgp_opcao'] == "ajax_dyn_refresh_field" || $_POST['nmgp_opcao'] == "ajax_add_dyn_search" || $_POST['nmgp_opcao'] == "ajax_ch_bi_dyn_search"))
      {
          unset($_SESSION['sc_session']);
          $this->Arr_result = array();
          $this->Arr_result['ss_time_out'] = true;
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      elseif (isset($SS_cod_html) && isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']))
      {
          $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['action']  = "./";
          $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['target']  = "_self";
          $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['metodo']  = "post";
          $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
          gs_form_auditoria_consultas_pack_ajax_response();
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir']))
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
      if (-1 != version_compare(phpversion(), '5.0.0'))
      {
         $this->path_grafico    = $this->root . $this->path_prod . "/third/jpgraph5/src";
      }
      else
      {
          $this->path_grafico    = $this->root . $this->path_prod . "/third/jpgraph4/src";
      }
      $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['path_doc'] = $this->path_doc; 
      $_SESSION['scriptcase']['nm_path_prod'] = $this->root . $this->path_prod . "/"; 
      $_SESSION['scriptcase']['nm_root_cep']  = $this->root; 
      $_SESSION['scriptcase']['nm_path_cep']  = $this->path_cep; 
      if (empty($this->path_imag_cab))
      {
          $this->path_imag_cab = $this->path_img_global;
      }
      if (!is_dir($this->root . $this->path_prod))
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:'Play', sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=40); opacity:0.4; line-height:18px; height:18px; padding:5px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:hover { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:active { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_disabled { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=45); opacity:0.45; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_selected { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_image { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:hover { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:active { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image_disabled { font-family:'Play', sans-serif; filter: alpha(opacity=40); opacity:0.4;  }";
          echo ".scButton_image_selected { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scLink_default { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:visited { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:active { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:hover { text-decoration: none; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo "</style>";
          echo "<table width=\"80%\" border=\"1\" height=\"117\">";
          echo "<tr>";
          echo "   <td bgcolor=\"\">";
          echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_cmlb_nfnd'] . "</font>";
          echo "  " . $this->root . $this->path_prod;
          echo "   </b></td>";
          echo " </tr>";
          echo "</table>";
          if (!$_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'] != 'gs_form_auditoria_consultas')) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
?>
                  <input type="button" id="sai" onClick="window.location='<?php echo $_SESSION['scriptcase']['nm_sc_retorno'] ?>'; return false" class="scButton_default" value="<?php echo $this->Nm_lang['lang_btns_back'] ?>" title="<?php echo $this->Nm_lang['lang_btns_back_hint'] ?>" style="<?php echo $sCondStyle; ?>vertical-align: middle;display: ''">

<?php
              } 
              else 
              { 
?>
                  <input type="button" id="sai" onClick="window.location='<?php echo $nm_url_saida ?>'; return false" class="scButton_default" value="<?php echo $this->Nm_lang['lang_btns_exit'] ?>" title="<?php echo $this->Nm_lang['lang_btns_exit_hint'] ?>" style="<?php echo $sCondStyle; ?>vertical-align: middle;display: ''">

<?php
              } 
          } 
          exit ;
      }

      $this->path_atual  = getcwd();
      $opsys = strtolower(php_uname());

      global $under_dashboard, $dashboard_app, $own_widget, $parent_widget, $compact_mode, $remove_margin, $remove_border;
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_form_auditoria_consultas"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_form_auditoria_consultas"] as $sTmpTargetLink => $sTmpTargetWidget)
              {
                  if (isset($this->sc_lig_target[$sTmpTargetLink]))
                  {
                      if (isset($this->sc_lig_iframe[$this->sc_lig_target[$sTmpTargetLink]]))
                      {
                          $this->sc_lig_iframe[$this->sc_lig_target[$sTmpTargetLink]] = $sTmpTargetWidget;
                      }
                      $this->sc_lig_target[$sTmpTargetLink] = $sTmpTargetWidget;
                  }
              }
          }
      }
      $this->nm_cont_lin       = 0;
      $this->nm_limite_lin     = 0;
      $this->nm_limite_lin_prt = 0;
// 
      include_once($this->path_adodb . "/adodb.inc.php");
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod");
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib");
      if(function_exists('set_php_timezone'))  set_php_timezone('gs_form_auditoria_consultas'); 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/fix.php", "", "") ; 
      $this->nm_data = new nm_data("es");
      global $inicial_gs_form_auditoria_consultas, $NM_run_iframe;
      if ((isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag) && $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag) || (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['embutida_call']) && $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['embutida_call']) || $NM_run_iframe == 1)
      {
           $_SESSION['scriptcase']['sc_ctl_ajax'] = 'part';
      }
      perfil_lib($this->path_libs);
      if (!isset($_SESSION['sc_session'][$this->sc_page]['SC_Check_Perfil']))
      {
          if(function_exists("nm_check_perfil_exists")) nm_check_perfil_exists($this->path_libs, $this->path_prod);
          $_SESSION['sc_session'][$this->sc_page]['SC_Check_Perfil'] = true;
      }
      if (function_exists("nm_check_pdf_server")) $this->server_pdf = nm_check_pdf_server($this->path_libs, $this->server_pdf);
      if (!isset($_SESSION['scriptcase']['sc_num_img']) || empty($_SESSION['scriptcase']['sc_num_img']))
      { 
          $_SESSION['scriptcase']['sc_num_img'] = 1; 
      } 
      $this->Export_img_zip = false;;
      $this->Img_export_zip  = array();
      $this->regionalDefault();
      $this->sc_tem_trans_banco = false;
      $this->nm_bases_access     = array("access", "ado_access", "ace_access");
      $this->nm_bases_db2        = array("db2", "db2_odbc", "odbc_db2", "odbc_db2v6", "pdo_db2_odbc", "pdo_ibm");
      $this->nm_bases_ibase      = array("ibase", "firebird", "pdo_firebird", "borland_ibase");
      $this->nm_bases_informix   = array("informix", "informix72", "pdo_informix");
      $this->nm_bases_mssql      = array("mssql", "ado_mssql", "adooledb_mssql", "odbc_mssql", "mssqlnative", "pdo_sqlsrv", "pdo_dblib", "azure_mssql", "azure_ado_mssql", "azure_adooledb_mssql", "azure_odbc_mssql", "azure_mssqlnative", "azure_pdo_sqlsrv", "azure_pdo_dblib", "googlecloud_mssql", "googlecloud_ado_mssql", "googlecloud_adooledb_mssql", "googlecloud_odbc_mssql", "googlecloud_mssqlnative", "googlecloud_pdo_sqlsrv", "googlecloud_pdo_dblib", "amazonrds_mssql", "amazonrds_ado_mssql", "amazonrds_adooledb_mssql", "amazonrds_odbc_mssql", "amazonrds_mssqlnative", "amazonrds_pdo_sqlsrv", "amazonrds_pdo_dblib");
      $this->nm_bases_mysql      = array("mysql", "mysqlt", "mysqli", "maxsql", "pdo_mysql", "azure_mysql", "azure_mysqlt", "azure_mysqli", "azure_maxsql", "azure_pdo_mysql", "googlecloud_mysql", "googlecloud_mysqlt", "googlecloud_mysqli", "googlecloud_maxsql", "googlecloud_pdo_mysql", "amazonrds_mysql", "amazonrds_mysqlt", "amazonrds_mysqli", "amazonrds_maxsql", "amazonrds_pdo_mysql");
      $this->nm_bases_postgres   = array("postgres", "postgres64", "postgres7", "pdo_pgsql", "azure_postgres", "azure_postgres64", "azure_postgres7", "azure_pdo_pgsql", "googlecloud_postgres", "googlecloud_postgres64", "googlecloud_postgres7", "googlecloud_pdo_pgsql", "amazonrds_postgres", "amazonrds_postgres64", "amazonrds_postgres7", "amazonrds_pdo_pgsql");
      $this->nm_bases_oracle     = array("oci8", "oci805", "oci8po", "odbc_oracle", "oracle", "pdo_oracle", "oraclecloud_oci8", "oraclecloud_oci805", "oraclecloud_oci8po", "oraclecloud_odbc_oracle", "oraclecloud_oracle", "oraclecloud_pdo_oracle", "amazonrds_oci8", "amazonrds_oci805", "amazonrds_oci8po", "amazonrds_odbc_oracle", "amazonrds_oracle", "amazonrds_pdo_oracle");
      $this->nm_bases_sqlite     = array("sqlite", "sqlite3", "pdosqlite");
      $this->nm_bases_sybase     = array("sybase", "pdo_sybase_odbc", "pdo_sybase_dblib");
      $this->nm_bases_vfp        = array("vfp");
      $this->nm_bases_odbc       = array("odbc");
      $this->nm_bases_progress   = array("progress", "pdo_progress_odbc");
      $this->nm_bases_all        = array_merge($this->nm_bases_access, $this->nm_bases_db2, $this->nm_bases_ibase, $this->nm_bases_informix, $this->nm_bases_mssql, $this->nm_bases_mysql, $this->nm_bases_postgres, $this->nm_bases_oracle, $this->nm_bases_sqlite, $this->nm_bases_sybase, $this->nm_bases_vfp, $this->nm_bases_odbc, $this->nm_bases_progress);
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcBiDQFGHAveVWXGHgrKVcFeDuX7VorqHQXGZkBiHArKV5XGHgBeHEFiV5B3DoF7D9XsDuFaHANKV5BODMvmVcFKV5BmVoBqD9BsZkFGHArKHuJwHgBOHEFiH5F/DoBqD9XsH9BiHAN7HQJsHgvOV9FeDWXCDoJsDcBwH9B/Z1rYHQJwDMzGHEJGDWF/DoFUDcJeH9FGHANOV5JwHuNOVIFCHEF/DoraHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoB/DcBwZSFGD1BeV5raHgrKVIBOV5X7VoX7D9BsZ1BOZ1BeD5NUDEvsHEXeH5F/VoXGD9NmDQJsZ1rwV5BOHuvmVcBODWFaVoJwDcBqH9B/Z1BeV5FUDErKZSJGDWFqVoX7D9NmDQJsHArYV5BqDMrwVIFCDWXCDoX7D9XOZ1FGHArKV5FUDMrYZSXeV5FqHIJsHQXsH9X7Z1rwHQBOHuzGDkBODWrmVoFGD9BsZ1FGHIrwHQFGDMvCHArCV5XCZuFaD9NmZ9XGD1BeHuF7DMBYDkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgvsHArsHEXCHINUHQXsDQB/D1vOV5BODMBOV9FiV5FYHMJwHQNwVINUD1rKD5JwDMveDkFeV5FqHINUDcXGH9FUD1veHQJsDMBOVcFiV5FYHMF7DcNmZ1FGHIBeHuFUDMvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMBYV9BUHEF/HMFGHQBiZ1X7D1vsZMXGDMvCHEFKV5B7ZuBqHQJKZSBiHArYHuBODMzGZSrCV5X/VEFGHQNwZSBOHArYHuJwHgBYHEFKV5FqHIFUDcXGDQB/HAveHQFaHgvOZSrCH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHErsHEXCHMBqDcXGDuBqHABYHuBOHgrwZSrCV5FYHIX7HQJmZkFGHIBeHQJsHgNOHAFKV5FqHIBOHQNwH9FUD1veHuF7DMBYZSrCV5FYHIJeHQXGZ1X7HArYHuJwHgveDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMzGV9BUHEF/HIraHQBsZ1BODSrYD5JwHgNOHEFKV5FqHMX7HQXsZ9F7D1BeV5FaDMNOZSJ3V5FYHMFGHQNwVINUHIBeHQX7DMvCDkBsV5FqDoJsHQJKDuBqD1veHurqDMBOVcFiH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHArsHEB3ZuBqHQFYH9FUDSvCVWJeDMvOZSrCV5FYHIJeHQXOZSBqDSBeHQF7HgrKDkFeV5B7DoJeHQXOZ9F7HIrwHuF7DMrYV9FiV5FYHIX7DcNmZ1BiD1NaZMB/HgNKHAFKH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9XOZ1F7HABYZMB/DEBeHENiV5FaHIFGHQJeZ9JeZ1rwHQFaHuzGVIBOV5X7DoF7D9XOZSB/HABYV5X7DMrYHErCDWXCVoXGD9XsDQJsHABYV5BqDMrwDkBsV5F/DoraD9BiZ1FGZ1rYD5NUDEBeZSXeH5FGDoB/D9NmZ9XGDSzGV5JwHuBYDkFCDuX7VEF7D9XOZSB/Z1BeD5FaDEvsHEFKV5FaDoXGDcJeZSFGHANOD5BqHuzGVcrsH5XCVoBqDcBqZ1FaD1rwV5FaHgvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9JmZ1F7Z1BeD5JeDEvsHENiV5FaZuFaDcBwDQFGHANOV5FUHuzGVcrsDWXCVoFGD9XOH9B/HArYD5XGDEvsVkXeDWFqDoJeHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoX7HQNmZ1BiHAvCZMFaHgveHErsH5FGDoJeHQBiZSBiHAveD5NUHgNKDkBOV5FYHMBiHQJmZ1FaD1NaZMBODEvsHEBUDWBmZuJeHQBiDQFaHArYHuFGHuvmVcFKDWF/HIFUHQJmZ1F7Z1vmD5rqDEBOHArCDWF/HIJwD9XsDQJsHABYD5FaHgvsVcBOV5F/DoNUD9XOZSB/Z1BOD5raHgBOHEFiDWFqVoX7DcBwZSX7HArYD5JsHuNODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBYHAFKV5B3DoBO";
      $this->prep_conect();
      $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['ordem_cmp'] = "fecha"; 
      $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['ordem_ord'] = " DESC"; 
      if (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['Gera_log_access'] = true;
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'] != 'gs_form_auditoria_consultas')) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
                  echo "<a href='" . $_SESSION['scriptcase']['nm_sc_retorno'] . "' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_WhiteSmoke2_bvoltar.gif' title='" . $this->Nm_lang['lang_btns_rtrn_scrp_hint'] . "' align=absmiddle></a> \n" ; 
              } 
              else 
              { 
                  echo "<a href='$nm_url_saida' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_WhiteSmoke2_bsair.gif' title='" . $this->Nm_lang['lang_btns_exit_appl_hint'] . "' align=absmiddle></a> \n" ; 
              } 
          } 
          exit ;
      } 
   }
   function prep_conect()
   {
      $con_devel             =  (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']) && $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil']) && $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']))
      {
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_perfil'];
      }
      elseif (isset($_SESSION['scriptcase']['glo_perfil']) && !empty($_SESSION['scriptcase']['glo_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['glo_perfil'];
      }
      if (!empty($perfil_trab))
      {
          $_SESSION['scriptcase']['glo_senha_protect'] = "";
          carrega_perfil($perfil_trab, $this->path_libs, "S");
          if (empty($_SESSION['scriptcase']['glo_senha_protect']))
          {
              $nm_crit_perfil = true;
          }
      }
      else
      {
          $perfil_trab = $con_devel;
      }
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['embutida_form'] || !$_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['embutida_proc']) 
      {
          if (!isset($_SESSION['consultas_rips'])) 
          {
              $this->nm_falta_var .= "consultas_rips; ";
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
      if (isset($_SESSION['scriptcase']['glo_db2_autocommit']))
      {
          $this->nm_con_db2['db2_autocommit'] = $_SESSION['scriptcase']['glo_db2_autocommit']; 
      }
      if (isset($_SESSION['scriptcase']['glo_database_encoding']))
      {
          $this->nm_database_encoding = $_SESSION['scriptcase']['glo_database_encoding']; 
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
      if (isset($_SESSION['scriptcase']['oracle_type']))
      {
          $this->nm_arr_db_extra_args['oracle_type'] = $_SESSION['scriptcase']['oracle_type']; 
      }
      $this->date_delim  = "'";
      $this->date_delim1 = "'";
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_access))
      {
          $this->date_delim  = "#";
          $this->date_delim1 = "#";
      }
      if (isset($_SESSION['scriptcase']['glo_decimal_db']) && !empty($_SESSION['scriptcase']['glo_decimal_db']))
      {
         $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date1'];
      }
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = "gs_consulta"; 
      }
// 
      if (!empty($this->nm_falta_var) || !empty($this->nm_falta_var_db) || $nm_crit_perfil)
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:'Play', sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=40); opacity:0.4; line-height:18px; height:18px; padding:5px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:hover { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:active { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_disabled { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=45); opacity:0.45; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_selected { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_image { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:hover { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:active { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image_disabled { font-family:'Play', sans-serif; filter: alpha(opacity=40); opacity:0.4;  }";
          echo ".scButton_image_selected { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scLink_default { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:visited { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:active { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:hover { text-decoration: none; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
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
          if (!$_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['iframe_menu'] && (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['sc_outra_jan']) || $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['sc_outra_jan'] != 'gs_form_auditoria_consultas')) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
?>
                  <input type="button" id="sai" onClick="window.location='<?php echo $_SESSION['scriptcase']['nm_sc_retorno'] ?>'; return false" class="scButton_default" value="<?php echo $this->Nm_lang['lang_btns_back'] ?>" title="<?php echo $this->Nm_lang['lang_btns_back_hint'] ?>" style="<?php echo $sCondStyle; ?>vertical-align: middle;display: ''">

<?php
              } 
              else 
              { 
?>
                  <input type="button" id="sai" onClick="window.location='<?php echo $nm_url_saida ?>'; return false" class="scButton_default" value="<?php echo $this->Nm_lang['lang_btns_exit'] ?>" title="<?php echo $this->Nm_lang['lang_btns_exit_hint'] ?>" style="<?php echo $sCondStyle; ?>vertical-align: middle;display: ''">

<?php
              } 
          } 
          exit ;
      }

      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_db2) && $this->force_db_utf8) {
          putenv('DB2CODEPAGE=1208');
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
// 
  function conectDB()
  {
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
         if (!isset($this->nm_con_persistente))
         {
            $this->nm_con_persistente = 'N';
         }
         if (!isset($this->nm_con_db2))
         {
            $this->nm_con_db2 = '';
         }
         if (!isset($this->nm_database_encoding))
         {
            $this->nm_database_encoding = '';
         }
         if ($this->force_db_utf8)
         {
            $this->nm_database_encoding = 'utf8';
         }
         if (!isset($this->nm_arr_db_extra_args))
         {
            $this->nm_arr_db_extra_args = array();
         }
         $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $this->nm_database_encoding, $this->nm_arr_db_extra_args); 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_ibase))
      {
          if (function_exists('ibase_timefmt'))
          {
              ibase_timefmt('%Y-%m-%d %H:%M:%S');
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
          $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['decimal_db'] = "."; 
      } 
  }

  function setConnectionHash() {
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'])) {
      list($connectionDbms, $connectionHost, $connectionUser, $connectionPassword, $connectionDatabase) = db_conect_devel($_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8);
    }
    else {
      $connectionDbms     = $this->nm_tpbanco;
      $connectionHost     = $this->nm_servidor;
      $connectionUser     = $this->nm_usuario;
      $connectionPassword = $this->nm_senha;
      $connectionDatabase = $this->nm_banco;
    }

    $this->connectionHash = "{$connectionDbms}_SC_" . md5("{$connectionHost}_SC_{$connectionUser}_SC_{$connectionPassword}_SC_{$connectionDatabase}");
  } // setConnectionHash
// 

   function regionalDefault($sConfReg = '')
   {
      if ('' == $sConfReg)
      {
         $sConfReg = $this->str_conf_reg;
      }

      $_SESSION['scriptcase']['reg_conf']['date_format']           = (isset($this->Nm_conf_reg[$sConfReg]['data_format']))              ?  $this->Nm_conf_reg[$sConfReg]['data_format']                  : "ddmmyyyy";
      $_SESSION['scriptcase']['reg_conf']['date_sep']              = (isset($this->Nm_conf_reg[$sConfReg]['data_sep']))                 ?  $this->Nm_conf_reg[$sConfReg]['data_sep']                     : "/";
      $_SESSION['scriptcase']['reg_conf']['date_week_ini']         = (isset($this->Nm_conf_reg[$sConfReg]['prim_dia_sema']))            ?  $this->Nm_conf_reg[$sConfReg]['prim_dia_sema']                : "SU";
      $_SESSION['scriptcase']['reg_conf']['time_format']           = (isset($this->Nm_conf_reg[$sConfReg]['hora_format']))              ?  $this->Nm_conf_reg[$sConfReg]['hora_format']                  : "hhiiss";
      $_SESSION['scriptcase']['reg_conf']['time_sep']              = (isset($this->Nm_conf_reg[$sConfReg]['hora_sep']))                 ?  $this->Nm_conf_reg[$sConfReg]['hora_sep']                     : ":";
      $_SESSION['scriptcase']['reg_conf']['time_pos_ampm']         = (isset($this->Nm_conf_reg[$sConfReg]['hora_pos_ampm']))            ?  $this->Nm_conf_reg[$sConfReg]['hora_pos_ampm']                : "right_without_space";
      $_SESSION['scriptcase']['reg_conf']['time_simb_am']          = (isset($this->Nm_conf_reg[$sConfReg]['hora_simbolo_am']))          ?  $this->Nm_conf_reg[$sConfReg]['hora_simbolo_am']              : "am";
      $_SESSION['scriptcase']['reg_conf']['time_simb_pm']          = (isset($this->Nm_conf_reg[$sConfReg]['hora_simbolo_pm']))          ?  $this->Nm_conf_reg[$sConfReg]['hora_simbolo_pm']              : "pm";
      $_SESSION['scriptcase']['reg_conf']['simb_neg']              = (isset($this->Nm_conf_reg[$sConfReg]['num_sinal_neg']))            ?  $this->Nm_conf_reg[$sConfReg]['num_sinal_neg']                : "-";
      $_SESSION['scriptcase']['reg_conf']['grup_num']              = (isset($this->Nm_conf_reg[$sConfReg]['num_sep_agr']))              ?  $this->Nm_conf_reg[$sConfReg]['num_sep_agr']                  : ".";
      $_SESSION['scriptcase']['reg_conf']['dec_num']               = (isset($this->Nm_conf_reg[$sConfReg]['num_sep_dec']))              ?  $this->Nm_conf_reg[$sConfReg]['num_sep_dec']                  : ",";
      $_SESSION['scriptcase']['reg_conf']['neg_num']               = (isset($this->Nm_conf_reg[$sConfReg]['num_format_num_neg']))       ?  $this->Nm_conf_reg[$sConfReg]['num_format_num_neg']           : 2;
      $_SESSION['scriptcase']['reg_conf']['monet_simb']            = (isset($this->Nm_conf_reg[$sConfReg]['unid_mont_simbolo']))        ?  $this->Nm_conf_reg[$sConfReg]['unid_mont_simbolo']            : "$";
      $_SESSION['scriptcase']['reg_conf']['monet_f_pos']           = (isset($this->Nm_conf_reg[$sConfReg]['unid_mont_format_num_pos'])) ?  $this->Nm_conf_reg[$sConfReg]['unid_mont_format_num_pos']     : 3;
      $_SESSION['scriptcase']['reg_conf']['monet_f_neg']           = (isset($this->Nm_conf_reg[$sConfReg]['unid_mont_format_num_neg'])) ?  $this->Nm_conf_reg[$sConfReg]['unid_mont_format_num_neg']     : 13;
      $_SESSION['scriptcase']['reg_conf']['grup_val']              = (isset($this->Nm_conf_reg[$sConfReg]['unid_mont_sep_agr']))        ?  $this->Nm_conf_reg[$sConfReg]['unid_mont_sep_agr']            : ".";
      $_SESSION['scriptcase']['reg_conf']['dec_val']               = (isset($this->Nm_conf_reg[$sConfReg]['unid_mont_sep_dec']))        ?  $this->Nm_conf_reg[$sConfReg]['unid_mont_sep_dec']            : ",";
      $_SESSION['scriptcase']['reg_conf']['num_group_digit']       = (isset($this->Nm_conf_reg[$sConfReg]['num_group_digit']))          ?  $this->Nm_conf_reg[$sConfReg]['num_group_digit']              : "1";
      $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'] = (isset($this->Nm_conf_reg[$sConfReg]['unid_mont_group_digit']))    ?  $this->Nm_conf_reg[$sConfReg]['unid_mont_group_digit']        : "1";
      $_SESSION['scriptcase']['reg_conf']['html_dir']              = (isset($this->Nm_conf_reg[$sConfReg]['ger_ltr_rtl']))              ?  " DIR='" . $this->Nm_conf_reg[$sConfReg]['ger_ltr_rtl'] . "'" : "";
      $_SESSION['scriptcase']['reg_conf']['css_dir']               = (isset($this->Nm_conf_reg[$sConfReg]['ger_ltr_rtl']))              ?  $this->Nm_conf_reg[$sConfReg]['ger_ltr_rtl'] : "LTR";
      if ('' == $_SESSION['scriptcase']['reg_conf']['num_group_digit'])
      {
          $_SESSION['scriptcase']['reg_conf']['num_group_digit'] = '1';
      }
      if ('' == $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'])
      {
          $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'] = '1';
      }
   }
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_form_auditoria_consultas']['SC_sep_date1'];
           }
           return $delim . $var . $delim1;
       }
       else
       {
           return $var;
       }
   } // sc_Sql_Protect
}
//===============================================================================
class gs_form_auditoria_consultas_edit
{
    var $contr_gs_form_auditoria_consultas;
    function inicializa()
    {
        global $nm_opc_lookup, $nm_opc_php, $script_case_init;
        require_once("gs_form_auditoria_consultas_apl.php");
        require_once("gs_form_auditoria_consultas_form0.php");
        $this->contr_gs_form_auditoria_consultas = new gs_form_auditoria_consultas_form();
    }
}
if (!function_exists("NM_is_utf8"))
{
    include_once("../_lib/lib/php/nm_utf8.php");
}
ob_start();
//
//----------------  
//
    $_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'off';
    if (!function_exists("NM_is_utf8"))
    {
        include_once("../_lib/lib/php/nm_utf8.php");
    }
    if (!function_exists("SC_dir_app_ini"))
    {
        include_once("../_lib/lib/php/nm_ctrl_app_name.php");
    }
    SC_dir_app_ini('gestion_erp');
    $sc_conv_var = array();
    $sc_conv_var['id_consulta'] = "id_consulta_";
    $sc_conv_var['cita'] = "cita_";
    $sc_conv_var['consulta'] = "consulta_";
    $sc_conv_var['control'] = "control_";
    $sc_conv_var['fecha'] = "fecha_";
    $sc_conv_var['departamento'] = "departamento_";
    $sc_conv_var['ciudad'] = "ciudad_";
    $sc_conv_var['nombre_ac'] = "nombre_ac_";
    $sc_conv_var['parentesco_ac'] = "parentesco_ac_";
    $sc_conv_var['responsable_ac'] = "responsable_ac_";
    $sc_conv_var['telefono_ac'] = "telefono_ac_";
    $sc_conv_var['codigo_consulta'] = "codigo_consulta_";
    $sc_conv_var['finalidad_consulta'] = "finalidad_consulta_";
    $sc_conv_var['causa_externa'] = "causa_externa_";
    $sc_conv_var['edad'] = "edad_";
    $sc_conv_var['motivo_consulta'] = "motivo_consulta_";
    $sc_conv_var['enf_actual'] = "enf_actual_";
    $sc_conv_var['origen_enfermedad'] = "origen_enfermedad_";
    $sc_conv_var['lab_tipo_consulta'] = "lab_tipo_consulta_";
    $sc_conv_var['lab_aptitud_especifica'] = "lab_aptitud_especifica_";
    $sc_conv_var['lab_empresa'] = "lab_empresa_";
    $sc_conv_var['lab_cargo'] = "lab_cargo_";
    $sc_conv_var['lab_paraclinicos'] = "lab_paraclinicos_";
    $sc_conv_var['temperatura'] = "temperatura_";
    $sc_conv_var['presion_sistolica'] = "presion_sistolica_";
    $sc_conv_var['presion_diastolica'] = "presion_diastolica_";
    $sc_conv_var['saturometria'] = "saturometria_";
    $sc_conv_var['frec_respiratoria'] = "frec_respiratoria_";
    $sc_conv_var['frec_cardiaca'] = "frec_cardiaca_";
    $sc_conv_var['talla'] = "talla_";
    $sc_conv_var['peso'] = "peso_";
    $sc_conv_var['imc'] = "imc_";
    $sc_conv_var['hallazgos'] = "hallazgos_";
    $sc_conv_var['sist_osteo'] = "sist_osteo_";
    $sc_conv_var['sist_neuro'] = "sist_neuro_";
    $sc_conv_var['sist_respiratorio'] = "sist_respiratorio_";
    $sc_conv_var['sist_gastro'] = "sist_gastro_";
    $sc_conv_var['sist_cardio'] = "sist_cardio_";
    $sc_conv_var['sist_endo'] = "sist_endo_";
    $sc_conv_var['sist_hema'] = "sist_hema_";
    $sc_conv_var['sist_renal'] = "sist_renal_";
    $sc_conv_var['sist_otros'] = "sist_otros_";
    $sc_conv_var['analisis'] = "analisis_";
    $sc_conv_var['recomendaciones'] = "recomendaciones_";
    $sc_conv_var['dias_incapacidad'] = "dias_incapacidad_";
    $sc_conv_var['fecha_incap'] = "fecha_incap_";
    $sc_conv_var['telemedicina'] = "telemedicina_";
    $sc_conv_var['estado'] = "estado_";
    $sc_conv_var['id_portafolio'] = "id_portafolio_";
    $sc_conv_var['convenio'] = "convenio_";
    $sc_conv_var['remision'] = "remision_";
    $sc_conv_var['np_inicio_curso'] = "np_inicio_curso_";
    $sc_conv_var['np_episodios'] = "np_episodios_";
    $sc_conv_var['np_factores'] = "np_factores_";
    $sc_conv_var['np_personalidad'] = "np_personalidad_";
    $sc_conv_var['np_filosofia'] = "np_filosofia_";
    $sc_conv_var['nombre_responsable'] = "nombre_responsable_";
    $sc_conv_var['tel_responsable'] = "tel_responsable_";
    $sc_conv_var['parentesco_resp'] = "parentesco_resp_";
    $sc_conv_var['tipo_usuario'] = "tipo_usuario_";
    $sc_conv_var['numero_autorizacion'] = "numero_autorizacion_";
    $sc_conv_var['cobertura_plan_beneficios'] = "cobertura_plan_beneficios_";
    $sc_conv_var['numero_contrato'] = "numero_contrato_";
    $sc_conv_var['numero_poliza'] = "numero_poliza_";
    $sc_conv_var['modalidad_servicios'] = "modalidad_servicios_";
    $sc_conv_var['grupo_servicios'] = "grupo_servicios_";
    $sc_conv_var['codigo_servicios'] = "codigo_servicios_";
    $sc_conv_var['medico'] = "medico_";
    $sc_conv_var['paciente'] = "paciente_";
    if (!empty($_FILES))
    {
        foreach ($_FILES as $nmgp_campo => $nmgp_valores)
        {
             if (isset($sc_conv_var[$nmgp_campo]))
             {
                 $nmgp_campo = $sc_conv_var[$nmgp_campo];
             }
             elseif (isset($sc_conv_var[strtolower($nmgp_campo)]))
             {
                 $nmgp_campo = $sc_conv_var[strtolower($nmgp_campo)];
             }
             $tmp_scfile_name     = $nmgp_campo . "_scfile_name";
             $tmp_scfile_type     = $nmgp_campo . "_scfile_type";
             $$nmgp_campo = is_array($nmgp_valores['tmp_name']) ? $nmgp_valores['tmp_name'][0] : $nmgp_valores['tmp_name'];
             $$tmp_scfile_type   = is_array($nmgp_valores['type'])     ? $nmgp_valores['type'][0]     : $nmgp_valores['type'];
             $$tmp_scfile_name   = is_array($nmgp_valores['name'])     ? $nmgp_valores['name'][0]     : $nmgp_valores['name'];
        }
    }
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
             if (isset($sc_conv_var[$nmgp_var]))
             {
                 $nmgp_var = $sc_conv_var[$nmgp_var];
             }
             elseif (isset($sc_conv_var[strtolower($nmgp_var)]))
             {
                 $nmgp_var = $sc_conv_var[strtolower($nmgp_var)];
             }
             nm_limpa_str_gs_form_auditoria_consultas($nmgp_val);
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
             if (isset($sc_conv_var[$nmgp_var]))
             {
                 $nmgp_var = $sc_conv_var[$nmgp_var];
             }
             elseif (isset($sc_conv_var[strtolower($nmgp_var)]))
             {
                 $nmgp_var = $sc_conv_var[strtolower($nmgp_var)];
             }
             nm_limpa_str_gs_form_auditoria_consultas($nmgp_val);
             $nmgp_val = NM_decode_input($nmgp_val);
             $$nmgp_var = $nmgp_val;
        }
    }
    if (!isset($_SERVER['HTTP_REFERER']) || (!isset($nmgp_parms) && !isset($script_case_init) && !isset($_POST['rs']) && !isset($nmgp_start) ))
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
        elseif (is_file($root . $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
            $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['gs_form_auditoria_consultas']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
        }
        if (isset($apl_def)) {
            if ($apl_def[0] != "gs_form_auditoria_consultas") {
                $_SESSION['scriptcase']['sem_session'] = true;
                if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                    $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir'] = $apl_def[0];
                }
                else {
                    $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
                }
                $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
                $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir_tp'] = $Redir_tp;
            }
            if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
                $_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
    if (isset($SC_where_pdf) && !empty($SC_where_pdf))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['where_filter'] = $SC_where_pdf;
    }

    if (isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']) && !isset($_SESSION['scriptcase']['gs_form_auditoria_consultas']['session_timeout']['redir']))
    {
        if ('ajax_gs_form_auditoria_consultas_validate_medico_' == $_POST['rs'])
        {
            $medico_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_paciente_' == $_POST['rs'])
        {
            $paciente_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_convenio_' == $_POST['rs'])
        {
            $convenio_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_fecha_' == $_POST['rs'])
        {
            $fecha_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_numero_autorizacion_' == $_POST['rs'])
        {
            $numero_autorizacion_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_id_portafolio_' == $_POST['rs'])
        {
            $id_portafolio_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_modalidad_servicios_' == $_POST['rs'])
        {
            $modalidad_servicios_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_grupo_servicios_' == $_POST['rs'])
        {
            $grupo_servicios_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_codigo_servicios_' == $_POST['rs'])
        {
            $codigo_servicios_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_finalidad_consulta_' == $_POST['rs'])
        {
            $finalidad_consulta_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_causa_externa_' == $_POST['rs'])
        {
            $causa_externa_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_tipo_usuario_' == $_POST['rs'])
        {
            $tipo_usuario_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_cobertura_plan_beneficios_' == $_POST['rs'])
        {
            $cobertura_plan_beneficios_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_numero_contrato_' == $_POST['rs'])
        {
            $numero_contrato_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_validate_numero_poliza_' == $_POST['rs'])
        {
            $numero_poliza_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_auditoria_consultas_refresh_grupo_servicios_' == $_POST['rs'])
        {
            $grupo_servicios_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        for ($iSeq = 1; $iSeq <= 25; $iSeq++)
        {
            if ('ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_' . $iSeq == $_POST['rs'])
            {
                $id_portafolio_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        for ($iSeq = 1; $iSeq <= 25; $iSeq++)
        {
            if ('ajax_gs_form_auditoria_consultas_autocomp_convenio_' . $iSeq == $_POST['rs'])
            {
                $convenio_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        if ('ajax_gs_form_auditoria_consultas_submit_form' == $_POST['rs'])
        {
            $medico_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $paciente_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $convenio_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $fecha_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $numero_autorizacion_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_portafolio_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $modalidad_servicios_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $grupo_servicios_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $codigo_servicios_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $finalidad_consulta_ = NM_utf8_urldecode($_POST['rsargs'][9]);
            $causa_externa_ = NM_utf8_urldecode($_POST['rsargs'][10]);
            $tipo_usuario_ = NM_utf8_urldecode($_POST['rsargs'][11]);
            $cobertura_plan_beneficios_ = NM_utf8_urldecode($_POST['rsargs'][12]);
            $numero_contrato_ = NM_utf8_urldecode($_POST['rsargs'][13]);
            $numero_poliza_ = NM_utf8_urldecode($_POST['rsargs'][14]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][15]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][16]);
            $nmgp_url_saida = NM_utf8_urldecode($_POST['rsargs'][17]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][18]);
            $nmgp_ancora = NM_utf8_urldecode($_POST['rsargs'][19]);
            $nmgp_num_form = NM_utf8_urldecode($_POST['rsargs'][20]);
            $nmgp_parms = NM_utf8_urldecode($_POST['rsargs'][21]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][22]);
            $csrf_token = NM_utf8_urldecode($_POST['rsargs'][23]);
        }
        if ('ajax_gs_form_auditoria_consultas_navigate_form' == $_POST['rs'])
        {
            $id_consulta_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][2]);
            $nmgp_ordem = NM_utf8_urldecode($_POST['rsargs'][3]);
            $nmgp_arg_dyn_search = NM_utf8_urldecode($_POST['rsargs'][4]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][5]);
        }
        if ('ajax_gs_form_auditoria_consultas_add_new_line' == $_POST['rs'])
        {
            $sc_clone = NM_utf8_urldecode($_POST['rsargs'][0]);
            $sc_seq_clone = NM_utf8_urldecode($_POST['rsargs'][1]);
            $sc_seq_vert = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        if ('ajax_gs_form_auditoria_consultas_backup_line' == $_POST['rs'])
        {
            $id_consulta_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        if ('ajax_gs_form_auditoria_consultas_table_refresh' == $_POST['rs'])
        {
            $id_consulta_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][2]);
            $nmgp_ordem = NM_utf8_urldecode($_POST['rsargs'][3]);
            $nmgp_fast_search = NM_utf8_urldecode($_POST['rsargs'][4]);
            $nmgp_cond_fast_search = NM_utf8_urldecode($_POST['rsargs'][5]);
            $nmgp_arg_fast_search = NM_utf8_urldecode($_POST['rsargs'][6]);
            $nmgp_arg_dyn_search = NM_utf8_urldecode($_POST['rsargs'][7]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][8]);
        }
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
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup']     = false;
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup_cb']  = '';
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup_row'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_call']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_call'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_proc']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_proc'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_insert']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_insert'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_update']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_update'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_delete']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_delete'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_grid_edit']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_grid_edit'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_grid_edit_link']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_grid_edit_link'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_qtd_reg']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_qtd_reg'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_tp_pag']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_liga_tp_pag'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_modal']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_modal'] = isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'];
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_proc'])
    {
        return;
    }
    if (isset($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_parms']))
    { 
        $tmp_nmgp_parms = '';
        if (isset($nmgp_parms) && '' != $nmgp_parms)
        {
            $tmp_nmgp_parms = $nmgp_parms . '?@?';
        }
        $nmgp_parms = $tmp_nmgp_parms . $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_parms'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_parms']);
    } 
    if (isset($nmgp_parms) && !empty($nmgp_parms) && !is_array($nmgp_parms)) 
    { 
        if (isset($_SESSION['nm_aba_bg_color'])) 
        { 
            unset($_SESSION['nm_aba_bg_color']);
        }   
        $nmgp_parms = NM_decode_input($nmgp_parms);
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
               nm_limpa_str_gs_form_auditoria_consultas($cadapar[1]);
               if (isset($sc_conv_var[$cadapar[0]]))
               {
                   $cadapar[0] = $sc_conv_var[$cadapar[0]];
               }
               elseif (isset($sc_conv_var[strtolower($cadapar[0])]))
               {
                   $cadapar[0] = $sc_conv_var[strtolower($cadapar[0])];
               }
               if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
               $Tmp_par   = $cadapar[0];
               $$Tmp_par = $cadapar[1];
           }
           $ix++;
        }
        if (isset($consultas_rips)) 
        {
            $_SESSION['consultas_rips'] = $consultas_rips;
        }
    } 
    elseif (isset($script_case_init) && !empty($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['parms']))
    {
        if (!isset($nmgp_opcao) || ($nmgp_opcao != "incluir" && $nmgp_opcao != "novo" && $nmgp_opcao != "recarga" && $nmgp_opcao != "muda_form"))
        {
            $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['parms']);
            $todo  = explode("?@?", $todox);
            $ix = 0;
            while (!empty($todo[$ix]))
            {
               $cadapar = explode("?#?", $todo[$ix]);
               if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
               {
                   $cadapar[0] = substr($cadapar[0], 11);
                   $cadapar[1] = $_SESSION[$cadapar[1]];
               }
               if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
               $Tmp_par   = $cadapar[0];
               $$Tmp_par = $cadapar[1];
               $ix++;
            }
        }
    } 
    if (isset($script_case_init) && $script_case_init != preg_replace('/[^0-9.]/', '', $script_case_init))
    {
        unset($script_case_init);
    }
    if (!isset($script_case_init) || empty($script_case_init) || is_array($script_case_init))
    {
        $script_case_init = rand(2, 10000);
    }
    $salva_run = "N";
    $salva_iframe = false;
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu']))
    {
        $salva_iframe = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu']);
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe']))
    {
        $salva_run = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "gs_form_auditoria_consultas";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'gs_form_auditoria_consultas' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu']  = true;
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['mostra_cab']   = "S";
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe']   = "N";
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'] = "";
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe']  = $salva_run;
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['iframe_menu'] = $salva_iframe;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['db_changed']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['db_changed'] = false;
    }
    if (isset($_GET['nmgp_outra_jan']) && 'true' == $_GET['nmgp_outra_jan'] && isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'])
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['db_changed'] = false;
    }

    if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'gs_form_auditoria_consultas')
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'] = true;
         unset($_SESSION['scriptcase']['sc_outra_jan']);
    }
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        if (isset($nmgp_url_saida) && $nmgp_url_saida == "modal")
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_modal'] = true;
            $nm_url_saida = "gs_form_auditoria_consultas_fim.php"; 
        }
        $nm_apl_dependente = 0;
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'] = true;
    }
    if (!isset($nm_apl_dependente)) {
        $nm_apl_dependente = 0;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['initialize']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['initialize'] = true;
    }
    elseif (!isset($_SERVER['HTTP_REFERER']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['initialize'] = false;
    }
    elseif (false === strpos($_SERVER['HTTP_REFERER'], '/gs_form_auditoria_consultas/'))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['initialize'] = true;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['initialize'] = false;
    }

    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['first_time']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['first_time'] = false;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['first_time'] = true;
    }

    $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['menu_desenv'] = false;   
    if (!defined("SC_ERROR_HANDLER"))
    {
        define("SC_ERROR_HANDLER", 1);
    }
    include_once(dirname(__FILE__) . "/gs_form_auditoria_consultas_erro.php");
    $nm_browser = strpos($_SERVER['HTTP_USER_AGENT'], "Konqueror") ;
    if (is_int($nm_browser))   
    {
        $nm_browser = "Konqueror"; 
    } 
    else  
    {
        $nm_browser = strpos($_SERVER['HTTP_USER_AGENT'], "Opera") ;
        if (is_int($nm_browser))   
        {
            $nm_browser = "Opera"; 
        }
    } 
    $_SESSION['scriptcase']['change_regional_old'] = '';
    $_SESSION['scriptcase']['change_regional_new'] = '';
    if (!empty($nmgp_opcao) && ($nmgp_opcao == "change_lang_t" || $nmgp_opcao == "change_lang_b" || $nmgp_opcao == "change_lang_f" || $nmgp_opcao == "force_lang"))  
    {
        $Temp_lang = $nmgp_opcao == "force_lang" ? explode(";" , $nmgp_idioma) : explode(";" , $nmgp_idioma_novo);  
        if (isset($Temp_lang[0]) && !empty($Temp_lang[0]))  
        { 
            $_SESSION['scriptcase']['str_lang'] = $Temp_lang[0];
        } 
        if (isset($Temp_lang[1]) && !empty($Temp_lang[1])) 
        { 
            $_SESSION['scriptcase']['change_regional_old'] = (isset($_SESSION['scriptcase']['str_conf_reg']) && !empty($_SESSION['scriptcase']['str_conf_reg'])) ? $_SESSION['scriptcase']['str_conf_reg'] : "es_co";
            $_SESSION['scriptcase']['str_conf_reg']        = $Temp_lang[1];
            $_SESSION['scriptcase']['change_regional_new'] = $_SESSION['scriptcase']['str_conf_reg'];
        } 
        $nmgp_opcao = $nmgp_opcao == "force_lang" ? "inicio" : "igual";
    } 
    if (!empty($nmgp_opcao) && ($nmgp_opcao == "change_schema_t" || $nmgp_opcao == "change_schema_b" || $nmgp_opcao == "change_schema_f"))  
    {
        if ($nmgp_opcao == "change_schema_t")  
        {
            $nmgp_schema = $nmgp_schema_t . "/" . $nmgp_schema_t;  
        } 
        elseif ($nmgp_opcao == "change_schema_b")  
        {
            $nmgp_schema = $nmgp_schema_b . "/" . $nmgp_schema_b;  
        } 
        else 
        {
            $nmgp_schema = $nmgp_schema_f . "/" . $nmgp_schema_f;  
        } 
        $_SESSION['scriptcase']['str_schema_all'] = $nmgp_schema;
        $nmgp_opcao = "recarga";  
    } 
    if (!empty($nmgp_opcao) && $nmgp_opcao == "lookup")  
    {
        $nm_opc_lookup = $nmgp_opcao;
    }
    elseif (!empty($nmgp_opcao) && $nmgp_opcao == "formphp")  
    {
        $nm_opc_form_php = $nmgp_opcao;
    }
    else
    {
        if (!empty($nmgp_opcao))  
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['opcao'] = $nmgp_opcao ; 
        }
        if (isset($_POST["consultas_rips"])) 
        {
            $_SESSION['consultas_rips'] = $_POST["consultas_rips"];
            nm_limpa_str_gs_form_auditoria_consultas($_SESSION['consultas_rips']);
        }
        if (isset($_GET["consultas_rips"])) 
        {
            $_SESSION['consultas_rips'] = $_GET["consultas_rips"];
            nm_limpa_str_gs_form_auditoria_consultas($_SESSION['consultas_rips']);
        }
        if (!empty($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_redirect_apl']))
        {
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_redirect_apl']; 
            $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_redirect_tp']; 
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_redirect_apl'] = "";
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_redirect_tp'] = "";
            $nm_url_saida = "gs_form_auditoria_consultas_fim.php"; 
        }
        elseif (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'] == 'true')
        {
               $nm_url_saida = "gs_form_auditoria_consultas_fim.php"; 
        }
        elseif ($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "R")
        {
           $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
           $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida); 
            $nm_saida_global = $nm_url_saida;
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'] = $nmgp_url_saida ; 
            } 
            if (!empty($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'])) 
            {
                $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'] . "?script_case_init=" . $script_case_init;  
                $nm_apl_dependente = 1 ; 
                $nm_saida_global = $nm_url_saida;
            } 
            if ($nm_apl_dependente != 1) 
            { 
                $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] = "N"; 
            } 
            if ($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "R" && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_call']) || !$_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_call']))
            { 
                $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
                $nm_url_saida = "gs_form_auditoria_consultas_fim.php"; 
                $_SESSION['scriptcase']['sc_tp_saida'] = "P"; 
                if ($nm_apl_dependente == 1) 
                { 
                    $_SESSION['scriptcase']['sc_tp_saida'] = "D"; 
                } 
                if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1) 
                { 
                    $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['scriptcase']['nm_sc_retorno']; 
                } 
            } 
        }
        if (empty($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_tp']) && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "R")
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_php'] = $nm_url_saida;
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_apl'] = $nm_saida_global;
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_ss']  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_dep'] = $nm_apl_dependente;
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_tp']  = (isset($_SESSION['scriptcase']['sc_tp_saida'])) ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
        }
        $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_php'];
        $nm_saida_global = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_php'];
        $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_dep'];
        if ($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "R" && !empty($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_ss'])) 
        { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_ss'];
            $_SESSION['scriptcase']['sc_tp_saida']  = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['volta_tp'];
        } 
        if ($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] == "R") 
        { 
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['retorno_edit'] = $nmgp_url_saida . "?script_case_init=" . $script_case_init; 
            } 
        } 
        if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['run_iframe'] != "R") 
        { 
            $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['menu_desenv'] = true;   
        } 
    }
    if (isset($nmgp_redir)) 
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['redir'] = $nmgp_redir;   
    } 
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'] = true;
         if ($nmgp_url_saida == "modal")
         {
             $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_modal'] = true;
             $nm_url_saida = "gs_form_auditoria_consultas_fim.php"; 
         }
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_outra_jan'])
    {
        $nm_apl_dependente = 0;
    }
    $GLOBALS["NM_ERRO_IBASE"] = 0;  
    $inicial_gs_form_auditoria_consultas = new gs_form_auditoria_consultas_edit();
    $inicial_gs_form_auditoria_consultas->inicializa();

    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html'] = array();
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['modalidad_servicios_'] = "class=\\\"sc-js-input scFormObjectOddMult css_modalidad_servicios__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_modalidad_servicios_\" . \$sc_seq_vert . \"\\\" name=\\\"modalidad_servicios_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['grupo_servicios_'] = "class=\\\"sc-js-input scFormObjectOddMult css_grupo_servicios__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_grupo_servicios_\" . \$sc_seq_vert . \"\\\" name=\\\"grupo_servicios_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['codigo_servicios_'] = "class=\\\"sc-js-input scFormObjectOddMult css_codigo_servicios__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_codigo_servicios_\" . \$sc_seq_vert . \"\\\" name=\\\"codigo_servicios_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['finalidad_consulta_'] = "class=\\\"sc-js-input scFormObjectOddMult css_finalidad_consulta__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_finalidad_consulta_\" . \$sc_seq_vert . \"\\\" name=\\\"finalidad_consulta_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['causa_externa_'] = "class=\\\"sc-js-input scFormObjectOddMult css_causa_externa__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_causa_externa_\" . \$sc_seq_vert . \"\\\" name=\\\"causa_externa_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['tipo_usuario_'] = "class=\\\"sc-js-input scFormObjectOddMult css_tipo_usuario__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_tipo_usuario_\" . \$sc_seq_vert . \"\\\" name=\\\"tipo_usuario_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['select_html']['cobertura_plan_beneficios_'] = "class=\\\"sc-js-input scFormObjectOddMult css_cobertura_plan_beneficios__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_cobertura_plan_beneficios_\" . \$sc_seq_vert . \"\\\" name=\\\"cobertura_plan_beneficios_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";

    if (!defined('SC_SAJAX_LOADED'))
    {
        include_once(dirname(__FILE__) . '/gs_form_auditoria_consultas_sajax.php');
        define('SC_SAJAX_LOADED', 'YES');
    }
    if (!class_exists('Services_JSON'))
    {
        include_once(dirname(__FILE__) . '/gs_form_auditoria_consultas_json.php');
    }
    $sajax_request_type = "POST";
    sajax_init();
    //$sajax_debug_mode = 1;
    sajax_export("ajax_gs_form_auditoria_consultas_validate_medico_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_paciente_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_convenio_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_fecha_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_numero_autorizacion_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_id_portafolio_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_modalidad_servicios_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_grupo_servicios_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_codigo_servicios_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_finalidad_consulta_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_causa_externa_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_tipo_usuario_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_cobertura_plan_beneficios_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_numero_contrato_");
    sajax_export("ajax_gs_form_auditoria_consultas_validate_numero_poliza_");
    sajax_export("ajax_gs_form_auditoria_consultas_refresh_grupo_servicios_");
    for ($iSeq = 1; $iSeq <= 75; $iSeq++)
    {
        sajax_export("ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_" . $iSeq);
    }
    for ($iSeq = 1; $iSeq <= 75; $iSeq++)
    {
        sajax_export("ajax_gs_form_auditoria_consultas_autocomp_convenio_" . $iSeq);
    }
    sajax_export("ajax_gs_form_auditoria_consultas_submit_form");
    sajax_export("ajax_gs_form_auditoria_consultas_navigate_form");
    sajax_export("ajax_gs_form_auditoria_consultas_add_new_line");
    sajax_export("ajax_gs_form_auditoria_consultas_backup_line");
    sajax_export("ajax_gs_form_auditoria_consultas_table_refresh");
    sajax_handle_client_request();

    $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
//
    function nm_limpa_str_gs_form_auditoria_consultas(&$str)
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

    function ajax_gs_form_auditoria_consultas_validate_medico_($medico_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_medico_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'medico_' => NM_utf8_urldecode($medico_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_medico_

    function ajax_gs_form_auditoria_consultas_validate_paciente_($paciente_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_paciente_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'paciente_' => NM_utf8_urldecode($paciente_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_paciente_

    function ajax_gs_form_auditoria_consultas_validate_convenio_($convenio_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_convenio_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_convenio_

    function ajax_gs_form_auditoria_consultas_validate_fecha_($fecha_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_fecha_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'fecha_' => NM_utf8_urldecode($fecha_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_fecha_

    function ajax_gs_form_auditoria_consultas_validate_numero_autorizacion_($numero_autorizacion_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_numero_autorizacion_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'numero_autorizacion_' => NM_utf8_urldecode($numero_autorizacion_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_numero_autorizacion_

    function ajax_gs_form_auditoria_consultas_validate_id_portafolio_($id_portafolio_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_id_portafolio_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_id_portafolio_

    function ajax_gs_form_auditoria_consultas_validate_modalidad_servicios_($modalidad_servicios_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_modalidad_servicios_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'modalidad_servicios_' => NM_utf8_urldecode($modalidad_servicios_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_modalidad_servicios_

    function ajax_gs_form_auditoria_consultas_validate_grupo_servicios_($grupo_servicios_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_grupo_servicios_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'grupo_servicios_' => NM_utf8_urldecode($grupo_servicios_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_grupo_servicios_

    function ajax_gs_form_auditoria_consultas_validate_codigo_servicios_($codigo_servicios_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_codigo_servicios_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'codigo_servicios_' => NM_utf8_urldecode($codigo_servicios_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_codigo_servicios_

    function ajax_gs_form_auditoria_consultas_validate_finalidad_consulta_($finalidad_consulta_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_finalidad_consulta_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'finalidad_consulta_' => NM_utf8_urldecode($finalidad_consulta_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_finalidad_consulta_

    function ajax_gs_form_auditoria_consultas_validate_causa_externa_($causa_externa_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_causa_externa_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'causa_externa_' => NM_utf8_urldecode($causa_externa_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_causa_externa_

    function ajax_gs_form_auditoria_consultas_validate_tipo_usuario_($tipo_usuario_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_tipo_usuario_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'tipo_usuario_' => NM_utf8_urldecode($tipo_usuario_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_tipo_usuario_

    function ajax_gs_form_auditoria_consultas_validate_cobertura_plan_beneficios_($cobertura_plan_beneficios_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_cobertura_plan_beneficios_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'cobertura_plan_beneficios_' => NM_utf8_urldecode($cobertura_plan_beneficios_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_cobertura_plan_beneficios_

    function ajax_gs_form_auditoria_consultas_validate_numero_contrato_($numero_contrato_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_numero_contrato_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'numero_contrato_' => NM_utf8_urldecode($numero_contrato_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_numero_contrato_

    function ajax_gs_form_auditoria_consultas_validate_numero_poliza_($numero_poliza_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'validate_numero_poliza_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'numero_poliza_' => NM_utf8_urldecode($numero_poliza_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_validate_numero_poliza_

    function ajax_gs_form_auditoria_consultas_refresh_grupo_servicios_($grupo_servicios_, $nmgp_refresh_row, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'refresh_grupo_servicios_';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'grupo_servicios_' => NM_utf8_urldecode($grupo_servicios_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_refresh_grupo_servicios_

    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_1($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_1';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_1
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_2($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_2';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_2
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_3($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_3';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_3
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_4($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_4';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_4
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_5($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_5';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_5
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_6($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_6';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_6
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_7($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_7';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_7
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_8($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_8';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_8
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_9($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_9';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_9
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_10($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_10';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_10
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_11($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_11';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_11
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_12($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_12';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_12
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_13($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_13';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_13
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_14($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_14';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_14
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_15($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_15';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_15
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_16($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_16';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_16
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_17($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_17';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_17
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_18($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_18';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_18
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_19($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_19';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_19
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_20($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_20';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_20
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_21($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_21';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_21
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_22($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_22';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_22
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_23($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_23';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_23
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_24($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_24';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_24
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_25($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_25';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_25
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_26($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_26';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_26
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_27($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_27';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_27
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_28($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_28';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_28
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_29($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_29';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_29
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_30($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_30';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_30
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_31($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_31';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_31
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_32($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_32';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_32
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_33($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_33';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_33
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_34($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_34';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_34
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_35($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_35';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_35
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_36($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_36';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_36
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_37($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_37';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_37
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_38($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_38';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_38
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_39($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_39';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_39
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_40($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_40';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_40
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_41($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_41';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_41
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_42($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_42';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_42
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_43($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_43';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_43
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_44($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_44';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_44
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_45($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_45';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_45
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_46($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_46';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_46
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_47($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_47';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_47
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_48($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_48';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_48
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_49($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_49';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_49
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_50($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_50';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_50
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_51($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_51';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_51
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_52($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_52';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_52
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_53($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_53';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_53
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_54($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_54';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_54
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_55($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_55';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_55
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_56($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_56';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_56
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_57($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_57';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_57
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_58($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_58';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_58
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_59($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_59';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_59
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_60($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_60';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_60
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_61($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_61';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_61
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_62($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_62';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_62
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_63($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_63';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_63
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_64($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_64';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_64
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_65($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_65';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_65
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_66($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_66';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_66
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_67($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_67';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_67
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_68($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_68';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_68
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_69($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_69';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_69
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_70($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_70';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_70
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_71($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_71';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_71
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_72($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_72';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_72
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_73($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_73';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_73
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_74($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_74';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_74
    function ajax_gs_form_auditoria_consultas_autocomp_id_portafolio_75($id_portafolio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_id_portafolio_75';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['id_portafolio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_id_portafolio_75

    function ajax_gs_form_auditoria_consultas_autocomp_convenio_1($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_1';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_1
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_2($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_2';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_2
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_3($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_3';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_3
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_4($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_4';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_4
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_5($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_5';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_5
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_6($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_6';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_6
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_7($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_7';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_7
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_8($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_8';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_8
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_9($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_9';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_9
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_10($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_10';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_10
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_11($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_11';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_11
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_12($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_12';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_12
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_13($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_13';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_13
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_14($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_14';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_14
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_15($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_15';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_15
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_16($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_16';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_16
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_17($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_17';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_17
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_18($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_18';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_18
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_19($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_19';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_19
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_20($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_20';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_20
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_21($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_21';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_21
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_22($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_22';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_22
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_23($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_23';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_23
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_24($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_24';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_24
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_25($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_25';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_25
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_26($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_26';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_26
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_27($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_27';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_27
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_28($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_28';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_28
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_29($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_29';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_29
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_30($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_30';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_30
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_31($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_31';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_31
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_32($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_32';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_32
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_33($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_33';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_33
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_34($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_34';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_34
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_35($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_35';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_35
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_36($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_36';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_36
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_37($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_37';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_37
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_38($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_38';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_38
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_39($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_39';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_39
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_40($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_40';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_40
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_41($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_41';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_41
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_42($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_42';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_42
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_43($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_43';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_43
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_44($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_44';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_44
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_45($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_45';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_45
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_46($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_46';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_46
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_47($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_47';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_47
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_48($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_48';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_48
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_49($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_49';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_49
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_50($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_50';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_50
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_51($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_51';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_51
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_52($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_52';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_52
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_53($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_53';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_53
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_54($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_54';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_54
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_55($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_55';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_55
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_56($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_56';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_56
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_57($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_57';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_57
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_58($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_58';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_58
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_59($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_59';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_59
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_60($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_60';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_60
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_61($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_61';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_61
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_62($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_62';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_62
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_63($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_63';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_63
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_64($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_64';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_64
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_65($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_65';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_65
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_66($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_66';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_66
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_67($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_67';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_67
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_68($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_68';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_68
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_69($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_69';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_69
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_70($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_70';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_70
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_71($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_71';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_71
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_72($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_72';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_72
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_73($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_73';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_73
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_74($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_74';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_74
    function ajax_gs_form_auditoria_consultas_autocomp_convenio_75($convenio_, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'autocomp_convenio_75';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_'] = utf8_decode(urldecode($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['convenio_']));
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_autocomp_convenio_75

    function ajax_gs_form_auditoria_consultas_submit_form($medico_, $paciente_, $convenio_, $fecha_, $numero_autorizacion_, $id_portafolio_, $modalidad_servicios_, $grupo_servicios_, $codigo_servicios_, $finalidad_consulta_, $causa_externa_, $tipo_usuario_, $cobertura_plan_beneficios_, $numero_contrato_, $numero_poliza_, $nmgp_refresh_row, $nm_form_submit, $nmgp_url_saida, $nmgp_opcao, $nmgp_ancora, $nmgp_num_form, $nmgp_parms, $script_case_init, $csrf_token)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'submit_form';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'medico_' => NM_utf8_urldecode($medico_),
                  'paciente_' => NM_utf8_urldecode($paciente_),
                  'convenio_' => NM_utf8_urldecode($convenio_),
                  'fecha_' => NM_utf8_urldecode($fecha_),
                  'numero_autorizacion_' => NM_utf8_urldecode($numero_autorizacion_),
                  'id_portafolio_' => NM_utf8_urldecode($id_portafolio_),
                  'modalidad_servicios_' => NM_utf8_urldecode($modalidad_servicios_),
                  'grupo_servicios_' => NM_utf8_urldecode($grupo_servicios_),
                  'codigo_servicios_' => NM_utf8_urldecode($codigo_servicios_),
                  'finalidad_consulta_' => NM_utf8_urldecode($finalidad_consulta_),
                  'causa_externa_' => NM_utf8_urldecode($causa_externa_),
                  'tipo_usuario_' => NM_utf8_urldecode($tipo_usuario_),
                  'cobertura_plan_beneficios_' => NM_utf8_urldecode($cobertura_plan_beneficios_),
                  'numero_contrato_' => NM_utf8_urldecode($numero_contrato_),
                  'numero_poliza_' => NM_utf8_urldecode($numero_poliza_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_url_saida' => NM_utf8_urldecode($nmgp_url_saida),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ancora' => NM_utf8_urldecode($nmgp_ancora),
                  'nmgp_num_form' => NM_utf8_urldecode($nmgp_num_form),
                  'nmgp_parms' => NM_utf8_urldecode($nmgp_parms),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'csrf_token' => NM_utf8_urldecode($csrf_token),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_submit_form

    function ajax_gs_form_auditoria_consultas_navigate_form($id_consulta_, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'navigate_form';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_consulta_' => NM_utf8_urldecode($id_consulta_),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ordem' => NM_utf8_urldecode($nmgp_ordem),
                  'nmgp_arg_dyn_search' => NM_utf8_urldecode($nmgp_arg_dyn_search),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_navigate_form

    function ajax_gs_form_auditoria_consultas_add_new_line($sc_clone, $sc_seq_clone, $sc_seq_vert, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'add_new_line';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'sc_clone' => NM_utf8_urldecode($sc_clone),
                  'sc_seq_clone' => NM_utf8_urldecode($sc_seq_clone),
                  'sc_seq_vert' => NM_utf8_urldecode($sc_seq_vert),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_add_new_line

    function ajax_gs_form_auditoria_consultas_backup_line($id_consulta_, $nmgp_refresh_row, $nm_form_submit, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'backup_line';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_consulta_' => NM_utf8_urldecode($id_consulta_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_backup_line

    function ajax_gs_form_auditoria_consultas_table_refresh($id_consulta_, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_fast_search, $nmgp_cond_fast_search, $nmgp_arg_fast_search, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_gs_form_auditoria_consultas;
        //register_shutdown_function("gs_form_auditoria_consultas_pack_ajax_response");
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_flag          = true;
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao         = 'table_refresh';
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param'] = array(
                  'id_consulta_' => NM_utf8_urldecode($id_consulta_),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ordem' => NM_utf8_urldecode($nmgp_ordem),
                  'nmgp_fast_search' => NM_utf8_urldecode($nmgp_fast_search),
                  'nmgp_cond_fast_search' => NM_utf8_urldecode($nmgp_cond_fast_search),
                  'nmgp_arg_fast_search' => NM_utf8_urldecode($nmgp_arg_fast_search),
                  'nmgp_arg_dyn_search' => NM_utf8_urldecode($nmgp_arg_dyn_search),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->controle();
        exit;
    } // ajax_table_refresh


   function gs_form_auditoria_consultas_pack_ajax_response()
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp = array();

      if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['empty_filter']))
      {
          $aResp['empty_filter'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['empty_filter'];
      }
      if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['dyn_search']['NM_Dynamic_Search']))
      {
          $aResp['dyn_search']['NM_Dynamic_Search'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['dyn_search']['NM_Dynamic_Search'];
      }
      if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str']))
      {
          $aResp['dyn_search']['id_dyn_search_cmd_str'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str'];
      }
      if ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['calendarReload'])
      {
         $aResp['result'] = 'CALENDARRELOAD';
      }
      elseif ('' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['autoComp'])
      {
         $aResp['result'] = 'AUTOCOMP';
      }
//mestre_detalhe
      elseif (!empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['newline']))
      {
         $aResp['result'] = 'NEWLINE';
         ob_end_clean();
      }
      elseif (!empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['tableRefresh']))
      {
         $aResp['result'] = 'TABLEREFRESH';
      }
//-----
      elseif (!empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['errList']))
      {
         $aResp['result'] = 'ERROR';
      }
      elseif (!empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fldList']))
      {
         $aResp['result'] = 'SET';
      }
      else
      {
         $aResp['result'] = 'OK';
      }
      if ('AUTOCOMP' == $aResp['result'])
      {
         $aResp = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['autoComp'];
      }
//mestre_detalhe
      elseif ('NEWLINE' == $aResp['result'])
      {
         $aResp = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['newline'];
      }
      else
//-----
      {
         $aResp['ajaxRequest'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_opcao;
         if ('CALENDARRELOAD' == $aResp['result'])
         {
            gs_form_auditoria_consultas_pack_calendar_reload($aResp);
         }
         elseif ('ERROR' == $aResp['result'])
         {
            gs_form_auditoria_consultas_pack_ajax_errors($aResp);
         }
         elseif ('SET' == $aResp['result'])
         {
            gs_form_auditoria_consultas_pack_ajax_set_fields($aResp);
         }
         elseif ('TABLEREFRESH' == $aResp['result'])
         {
            gs_form_auditoria_consultas_pack_ajax_set_fields($aResp);
            $aResp['tableRefresh'] = gs_form_auditoria_consultas_pack_protect_string($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['tableRefresh']);
         }
         if ('OK' == $aResp['result'] || 'SET' == $aResp['result'])
         {
            gs_form_auditoria_consultas_pack_ajax_ok($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['focus']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['focus'])
         {
            $aResp['setFocus'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['focus'];
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['closeLine']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['closeLine'])
         {
            $aResp['closeLine'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['closeLine'];
         }
         else
         {
            $aResp['closeLine'] = 'N';
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['clearUpload']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['clearUpload'])
         {
            $aResp['clearUpload'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['clearUpload'];
         }
         else
         {
            $aResp['clearUpload'] = 'N';
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['varList']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['varList']))
         {
            gs_form_auditoria_consultas_pack_var_list($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['masterValue']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['masterValue'])
         {
            gs_form_auditoria_consultas_pack_master_value($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxAlert']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxAlert'])
         {
            gs_form_auditoria_consultas_pack_ajax_alert($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage'])
         {
            gs_form_auditoria_consultas_pack_ajax_message($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxJavascript']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxJavascript'])
         {
            gs_form_auditoria_consultas_pack_ajax_javascript($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir']))
         {
            gs_form_auditoria_consultas_pack_ajax_redir($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redirExit']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redirExit']))
         {
            gs_form_auditoria_consultas_pack_ajax_redir_exit($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['blockDisplay']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['blockDisplay']))
         {
            gs_form_auditoria_consultas_pack_ajax_block_display($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fieldDisplay']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fieldDisplay']))
         {
            gs_form_auditoria_consultas_pack_ajax_field_display($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplay']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplay']))
         {
            $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplay'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->nmgp_botoes;
            gs_form_auditoria_consultas_pack_ajax_button_display($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplayVert']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplayVert']))
         {
            gs_form_auditoria_consultas_pack_ajax_button_display_vert($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fieldLabel']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fieldLabel']))
         {
            gs_form_auditoria_consultas_pack_ajax_field_label($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['readOnly']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['readOnly']))
         {
            gs_form_auditoria_consultas_pack_ajax_readonly($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']))
         {
            gs_form_auditoria_consultas_pack_ajax_nav_status($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navSummary']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navSummary']))
         {
            gs_form_auditoria_consultas_pack_ajax_nav_Summary($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navPage']))
         {
            gs_form_auditoria_consultas_pack_ajax_navPage($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['btnVars']) && !empty($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['btnVars']))
         {
            gs_form_auditoria_consultas_pack_ajax_btn_vars($aResp);
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['quickSearchRes']) && $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['quickSearchRes'])
         {
            $aResp['quickSearchRes'] = 'Y';
         }
         else
         {
            $aResp['quickSearchRes'] = 'N';
         }
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['event_field']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['event_field'])
         {
            $aResp['eventField'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['event_field'];
         }
         else
         {
            $aResp['eventField'] = '__SC_NO_FIELD';
         }
         $aResp['htmOutput'] = '';
                   ob_end_clean();
      }
      if (is_array($aResp))
      {
          $oJson = new Services_JSON();
          echo "var res = " . trim(sajax_get_js_repr($oJson->encode($aResp))) . "; res;";
      }
      else
      {
          echo "var res = " . trim(sajax_get_js_repr($aResp)) . "; res;";
      }
      exit;
   } // gs_form_auditoria_consultas_pack_ajax_response

   function gs_form_auditoria_consultas_pack_calendar_reload(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['calendarReload'] = 'OK';
   } // gs_form_auditoria_consultas_pack_calendar_reload

   function gs_form_auditoria_consultas_pack_ajax_errors(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['errList'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['errList'] as $sField => $aMsg)
      {
         if ('geral_gs_form_auditoria_consultas' == $sField)
         {
             $aMsg = gs_form_auditoria_consultas_pack_ajax_remove_erros($aMsg);
         }
         foreach ($aMsg as $sMsg)
         {
            $iNumLinha = (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['nmgp_refresh_row']) && 'geral_gs_form_auditoria_consultas' != $sField)
                       ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['nmgp_refresh_row'] : "";
            $aResp['errList'][] = array('fldName'  => $sField,
                                        'msgText'  => gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($sMsg)),
                                        'numLinha' => $iNumLinha);
         }
      }
   } // gs_form_auditoria_consultas_pack_ajax_errors

   function gs_form_auditoria_consultas_pack_ajax_remove_erros($aErrors)
   {
       $aNewErrors = array();
       if (!empty($aErrors))
       {
           $sErrorMsgs = str_replace(array('<br />', '<br>', '<BR />'), array('<BR>', '<BR>', '<BR>'), implode('<br />', $aErrors));
           $aErrorMsgs = explode('<BR>', $sErrorMsgs);
           foreach ($aErrorMsgs as $sErrorMsg)
           {
               $sErrorMsg = trim($sErrorMsg);
               if ('' != $sErrorMsg && !in_array($sErrorMsg, $aNewErrors))
               {
                   $aNewErrors[] = $sErrorMsg;
               }
           }
       }
       return $aNewErrors;
   } // gs_form_auditoria_consultas_pack_ajax_remove_erros

   function gs_form_auditoria_consultas_pack_ajax_ok(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $iNumLinha = (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      $aResp['msgDisplay'] = array('msgText'  => gs_form_auditoria_consultas_pack_protect_string($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['msgDisplay']),
                                   'numLinha' => $iNumLinha);
   } // gs_form_auditoria_consultas_pack_ajax_ok

   function gs_form_auditoria_consultas_pack_ajax_set_fields(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $iNumLinha = (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      if ('' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['rsSize'])
      {
         $aResp['rsSize'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['rsSize'];
      }
      $aResp['fldList'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fldList'] as $sField => $aData)
      {
         $aField = array();
         if (isset($aData['colNum']))
         {
            $aField['colNum'] = $aData['colNum'];
         }
         if (isset($aData['row']))
         {
            $aField['row'] = $aData['row'];
         }
         if (isset($aData['imgFile']))
         {
            $aField['imgFile'] = gs_form_auditoria_consultas_pack_protect_string($aData['imgFile']);
         }
         if (isset($aData['imgOrig']))
         {
            $aField['imgOrig'] = gs_form_auditoria_consultas_pack_protect_string($aData['imgOrig']);
         }
         if (isset($aData['imgLink']))
         {
            $aField['imgLink'] = gs_form_auditoria_consultas_pack_protect_string($aData['imgLink']);
         }
         if (isset($aData['keepImg']))
         {
            $aField['keepImg'] = $aData['keepImg'];
         }
         if (isset($aData['hideName']))
         {
            $aField['hideName'] = $aData['hideName'];
         }
         if (isset($aData['docLink']))
         {
            $aField['docLink'] = gs_form_auditoria_consultas_pack_protect_string($aData['docLink']);
         }
         if (isset($aData['docIcon']))
         {
            $aField['docIcon'] = gs_form_auditoria_consultas_pack_protect_string($aData['docIcon']);
         }
         if (isset($aData['docReadonly']))
         {
            $aField['docReadonly'] = gs_form_auditoria_consultas_pack_protect_string($aData['docReadonly']);
         }
         if (isset($aData['keyVal']))
         {
            $aField['keyVal'] = $aData['keyVal'];
         }
         if (isset($aData['optComp']))
         {
            $aField['optComp'] = $aData['optComp'];
         }
         if (isset($aData['optClass']))
         {
            $aField['optClass'] = $aData['optClass'];
         }
         if (isset($aData['optMulti']))
         {
            $aField['optMulti'] = $aData['optMulti'];
         }
         if (isset($aData['switch']))
         {
            $aField['switch'] = $aData['switch'];
         }
         if (isset($aData['lookupCons']))
         {
            $aField['lookupCons'] = $aData['lookupCons'];
         }
         if (isset($aData['imgHtml']))
         {
            $aField['imgHtml'] = gs_form_auditoria_consultas_pack_protect_string($aData['imgHtml']);
         }
         if (isset($aData['mulHtml']))
         {
            $aField['mulHtml'] = gs_form_auditoria_consultas_pack_protect_string($aData['mulHtml']);
         }
         if (isset($aData['updInnerHtml']))
         {
            $aField['updInnerHtml'] = $aData['updInnerHtml'];
         }
         if (isset($aData['htmComp']))
         {
            $aField['htmComp'] = str_replace("'", '__AS__', str_replace('"', '__AD__', $aData['htmComp']));
         }
         $aField['fldName']  = $sField;
         $aField['fldType']  = $aData['type'];
         $aField['numLinha'] = $iNumLinha;
         $aField['valList']  = array();
         foreach ($aData['valList'] as $iIndex => $sValue)
         {
            $aValue = array();
            if (isset($aData['labList'][$iIndex]))
            {
               $aValue['label'] = gs_form_auditoria_consultas_pack_protect_string($aData['labList'][$iIndex]);
            }
            $aValue['value']     = ('_autocomp' != substr($sField, -9)) ? gs_form_auditoria_consultas_pack_protect_string($sValue) : $sValue;
            $aField['valList'][] = $aValue;
         }
         foreach ($aField['valList'] as $iIndex => $aFieldData)
         {
             if ("null" == $aFieldData['value'])
             {
                 $aField['valList'][$iIndex]['value'] = '';
             }
         }
         if (isset($aData['optList']) && false !== $aData['optList'])
         {
            if (is_array($aData['optList']))
            {
               $aField['optList'] = array();
               foreach ($aData['optList'] as $aOptList)
               {
                  foreach ($aOptList as $sValue => $sLabel)
                  {
                     $sOpt = ($sValue !== $sLabel) ? $sValue : $sLabel;
                     $aField['optList'][] = array('value' => gs_form_auditoria_consultas_pack_protect_string($sOpt),
                                                  'label' => gs_form_auditoria_consultas_pack_protect_string($sLabel));
                  }
               }
            }
            else
            {
               $aField['optList'] = $aData['optList'];
            }
         }
         $aResp['fldList'][] = $aField;
      }
   } // gs_form_auditoria_consultas_pack_ajax_set_fields

   function gs_form_auditoria_consultas_pack_ajax_redir(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aInfo              = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session', 'h_modal', 'w_modal');
      $aResp['redirInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir'][$sTag]))
         {
            $aResp['redirInfo'][$sTag] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redir'][$sTag];
         }
      }
   } // gs_form_auditoria_consultas_pack_ajax_redir

   function gs_form_auditoria_consultas_pack_ajax_redir_exit(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aInfo                  = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session');
      $aResp['redirExitInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redirExit'][$sTag]))
         {
            $aResp['redirExitInfo'][$sTag] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['redirExit'][$sTag];
         }
      }
   } // gs_form_auditoria_consultas_pack_ajax_redir_exit

   function gs_form_auditoria_consultas_pack_var_list(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['varList'] as $varData)
      {
         $aResp['varList'][] = array('index' => key($varData),
                                      'value' => current($varData));
      }
   } // gs_form_auditoria_consultas_pack_var_list

   function gs_form_auditoria_consultas_pack_master_value(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['masterValue'] as $sIndex => $sValue)
      {
         $aResp['masterValue'][] = array('index' => $sIndex,
                                         'value' => $sValue);
      }
   } // gs_form_auditoria_consultas_pack_master_value

   function gs_form_auditoria_consultas_pack_ajax_alert(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['ajaxAlert'] = array('message' => $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxAlert']['message'], 'params' =>  $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxAlert']['params']);
   } // gs_form_auditoria_consultas_pack_ajax_alert

   function gs_form_auditoria_consultas_pack_ajax_message(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['ajaxMessage'] = array('message'      => gs_form_auditoria_consultas_pack_protect_string($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['message']),
                                    'title'        => gs_form_auditoria_consultas_pack_protect_string($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['title']),
                                    'modal'        => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['modal'])        ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['modal']        : 'N',
                                    'timeout'      => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['timeout'])      ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['timeout']      : '',
                                    'button'       => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['button'])       ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['button']       : '',
                                    'button_label' => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['button_label']) ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['button_label'] : 'Ok',
                                    'top'          => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['top'])          ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['top']          : '',
                                    'left'         => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['left'])         ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['left']         : '',
                                    'width'        => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['width'])        ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['width']        : '',
                                    'height'       => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['height'])       ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['height']       : '',
                                    'redir'        => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['redir'])        ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['redir']        : '',
                                    'show_close'   => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['show_close'])   ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['show_close']   : 'Y',
                                    'body_icon'    => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['body_icon'])    ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['body_icon']    : 'Y',
                                    'toast'        => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['toast'])        ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['toast']        : 'N',
                                    'toast_pos'    => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['toast_pos'])    ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['toast_pos']    : '',
                                    'type'         => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['type'])         ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['type']         : '',
                                    'redir_target' => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['redir_target']) ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['redir_target'] : '',
                                    'redir_par'    => isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['redir_par'])    ? $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxMessage']['redir_par']    : '');
   } // gs_form_auditoria_consultas_pack_ajax_message

   function gs_form_auditoria_consultas_pack_ajax_javascript(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['ajaxJavascript'] as $aJsFunc)
      {
         $aResp['ajaxJavascript'][] = $aJsFunc;
      }
   } // gs_form_auditoria_consultas_pack_ajax_javascript

   function gs_form_auditoria_consultas_pack_ajax_block_display(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['blockDisplay'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['blockDisplay'] as $sBlockName => $sBlockStatus)
      {
        $aResp['blockDisplay'][] = array($sBlockName, $sBlockStatus);
      }
   } // gs_form_auditoria_consultas_pack_ajax_block_display

   function gs_form_auditoria_consultas_pack_ajax_field_display(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['fieldDisplay'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fieldDisplay'] as $sFieldName => $sFieldStatus)
      {
        $aResp['fieldDisplay'][] = array($sFieldName, $sFieldStatus);
      }
   } // gs_form_auditoria_consultas_pack_ajax_field_display

   function gs_form_auditoria_consultas_pack_ajax_button_display(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['buttonDisplay'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplay'] as $sButtonName => $sButtonStatus)
      {
        $aResp['buttonDisplay'][] = array($sButtonName, $sButtonStatus);
      }
   } // gs_form_auditoria_consultas_pack_ajax_button_display

   function gs_form_auditoria_consultas_pack_ajax_button_display_vert(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['buttonDisplayVert'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['buttonDisplayVert'] as $aButtonData)
      {
        $aResp['buttonDisplayVert'][] = $aButtonData;
      }
   } // gs_form_auditoria_consultas_pack_ajax_button_display

   function gs_form_auditoria_consultas_pack_ajax_field_label(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['fieldLabel'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['fieldLabel'] as $sFieldName => $sFieldLabel)
      {
        $aResp['fieldLabel'][] = array($sFieldName, gs_form_auditoria_consultas_pack_protect_string($sFieldLabel));
      }
   } // gs_form_auditoria_consultas_pack_ajax_field_label

   function gs_form_auditoria_consultas_pack_ajax_readonly(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['readOnly'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['readOnly'] as $sFieldName => $sFieldStatus)
      {
        $aResp['readOnly'][] = array($sFieldName, $sFieldStatus);
      }
   } // gs_form_auditoria_consultas_pack_ajax_readonly

   function gs_form_auditoria_consultas_pack_ajax_nav_status(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['navStatus'] = array();
      if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']['ret']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']['ret'])
      {
         $aResp['navStatus']['ret'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']['ret'];
      }
      if (isset($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']['ava']) && '' != $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']['ava'])
      {
         $aResp['navStatus']['ava'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navStatus']['ava'];
      }
   } // gs_form_auditoria_consultas_pack_ajax_nav_status

   function gs_form_auditoria_consultas_pack_ajax_nav_Summary(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['navSummary'] = array();
      $aResp['navSummary']['reg_ini'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navSummary']['reg_ini'];
      $aResp['navSummary']['reg_qtd'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navSummary']['reg_qtd'];
      $aResp['navSummary']['reg_tot'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navSummary']['reg_tot'];
   } // gs_form_auditoria_consultas_pack_ajax_nav_Summary

   function gs_form_auditoria_consultas_pack_ajax_navPage(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['navPage'] = $inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['navPage'];
   } // gs_form_auditoria_consultas_pack_ajax_navPage


   function gs_form_auditoria_consultas_pack_ajax_btn_vars(&$aResp)
   {
      global $inicial_gs_form_auditoria_consultas;
      $aResp['btnVars'] = array();
      foreach ($inicial_gs_form_auditoria_consultas->contr_gs_form_auditoria_consultas->NM_ajax_info['btnVars'] as $sBtnName => $sBtnValue)
      {
        $aResp['btnVars'][] = array($sBtnName, gs_form_auditoria_consultas_pack_protect_string($sBtnValue));
      }
   } // gs_form_auditoria_consultas_pack_ajax_btn_vars

   function gs_form_auditoria_consultas_pack_protect_string($sString)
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
/*             return htmlentities($sString, ENT_COMPAT, $_SESSION['scriptcase']['charset']); */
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
   } // gs_form_auditoria_consultas_pack_protect_string
?>

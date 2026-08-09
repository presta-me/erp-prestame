<?php
//
   if (!session_id())
   {
   include_once('gs_form_concepto_laboral_mob_session.php');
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
       if (!$_SESSION['scriptcase']['display_mobile'])
       {
          include_once('gs_form_concepto_laboral.php');
          exit;
       }
   }

   $_SESSION['scriptcase']['gs_form_concepto_laboral']['error_buffer'] = '';

   $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_cache']  = "";
   $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_doc']        = "";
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
   if(empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_prod']))
   {
           /*check prod*/$_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
   }
   //check img
   if(empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imagens']))
   {
           /*check img*/$_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
   }
   //check tmp
   if(empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imag_temp']))
   {
           /*check tmp*/$_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   //check cache
   if(empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_cache']))
   {
           /*check cache*/$_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
   }
   //check doc
   if(empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_doc']))
   {
           /*check doc*/$_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
   }
   //end check publication with the prod
//
class gs_form_concepto_laboral_mob_ini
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
      $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "gs_form_concepto_laboral"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "alejodelgado"; 
      $this->nm_script_by    = "netmake"; 
      $this->nm_script_type  = "PHP"; 
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20200812"; 
      $this->nm_hr_criacao   = "190424"; 
      $this->nm_autor_alt    = "alejodelgado"; 
      $this->nm_dt_ult_alt   = "20250415"; 
      $this->nm_hr_ult_alt   = "170240"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_prod'];
      $this->path_imagens    = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_imag_temp'];
      $this->path_cache      = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_path_doc'];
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
      $this->str_schema_all  = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8_fondo_modal/sc8_fondo_modal";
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/gs_form_concepto_laboral';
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
      if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['actual_lang']) || $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      global $inicial_gs_form_concepto_laboral_mob;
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
                  if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag) && $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag)
                  {
                      $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['action']  = $nm_apl_dest;
                      $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['target']  = $parms['T'];
                      $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['metodo']  = "post";
                      $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
                      gs_form_concepto_laboral_mob_pack_ajax_response();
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
          unset($_SESSION['scriptcase']['gs_form_concepto_laboral']['glo_nm_conexao']);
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
      if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir'])) {
          $SS_cod_html  = '';
          $SS_cod_html .= "<HTML>\r\n";
          $SS_cod_html .= " <HEAD>\r\n";
          $SS_cod_html .= "  <TITLE></TITLE>\r\n";
          $SS_cod_html .= "   <META http-equiv=\"Content-Type\" content=\"text/html; charset=" . $_SESSION['scriptcase']['charset_html'] . "\"/>\r\n";
          if ($_SESSION['scriptcase']['proc_mobile']) {
              $SS_cod_html .= "   <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0\"/>\r\n";
          }
          $SS_cod_html .= "   <META http-equiv=\"Expires\" content=\"Fri, Jan 01 1900 00:00:00 GMT\"/>\r\n";
          $SS_cod_html .= "    <META http-equiv=\"Pragma\" content=\"no-cache\"/>\r\n";
          if ($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']);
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
          $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['action']  = "gs_form_concepto_laboral_mob.php";
          $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['target']  = "_self";
          $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['metodo']  = "post";
          $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
          gs_form_concepto_laboral_mob_pack_ajax_response();
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'] != 'gs_form_concepto_laboral_mob')) 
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_form_concepto_laboral_mob"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_form_concepto_laboral_mob"] as $sTmpTargetLink => $sTmpTargetWidget)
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
      if(function_exists('set_php_timezone'))  set_php_timezone('gs_form_concepto_laboral_mob'); 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/fix.php", "", "") ; 
      $this->nm_data = new nm_data("es");
      global $inicial_gs_form_concepto_laboral_mob, $NM_run_iframe;
      if ((isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag) && $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag) || (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['embutida_call']) && $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['embutida_call']) || $NM_run_iframe == 1)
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
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcJeZ9XGHAveHuraDMNOVcBUDuX7DoraHQBiZSFaHABYHuJeDEBOHEXeV5FqZuXGHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoX7HQJmZ1F7Z1vmD5rqDEBOHArCDWF/VoBiHQFYH9FGHABYD5BqDMrYDkBOV5X7HIJsDcJUZ1BiD1rwHuBODMvCVkXeH5F/HIJsD9XsZ9JeD1BeD5F7DMvmVcFKDWFYVorqDcNwH9B/HAN7D5XGDEBOZSXeV5XCZuJsDcBwDuFaHAveD5NUHgNKDkBOV5FYHMBiHQFYH9B/HIBeD5JeDMNKZSXeDWXCDoB/D9NwH9X7Z1BYV5raHgvsDkBOV5X7DoJsDcBqH9B/HArYD5BqDEvsHEFiV5FaDoFUD9XsDQJsHArYV5X7HuNODkFCDWJeVoB/D9BsZ1X7Z1BeV5X7DEBOZSXeDWrGVoBiD9NwDQJsHIrKV5JeDMvmVcFKV5BmVoBqD9BsZkFGHAvsZMXGHgBeZSJGDuJeHIXGHQXsZSX7DSzGVWBODMBOVcFKV5FYHIraDcBqZ1FaHAN7V5BODErKVkXeHEXCDoF7HQJKDQJsZ1vCV5FGHuNOV9FeDWXCHIF7HQBqZSBqHANOHQFUDMvCHArsDWr/HMJwHQXGDuFaD1vOVWJeDMrYVcXKHEF/VoBiHQFYZkFGHANOHQBqDMvCHErCHEXCHMJsHQXGDQFUHIrwHuBODMNODkB/H5XCHMF7DcBwH9B/HIrwV5JeDMBYDkBsH5FYHMBqHQJeH9FUDSBYHQJeHgrwVcBUDur/HIJsHQFYZkBiHIBeHQX7HgBeHEJqDuJeHMFaHQXGDuBqDSzGVWJeHgrwVcB/DWB3VEX7HQFYZkFGHArYHuFUHgNOHENiDWF/DoJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBOHQBqZSBqZ1rYHQFaHgNKHEJqDuJeHIBOHQXGDuFaZ1N7HuB/DMNODkBsDWFaHIFUHQFYZ1BOHANOHuB/DMvCHErCH5FYHMJeHQXGDQFUHANOHQFaHgrwVcB/DWB3VoFGDcBwH9B/HIrwV5JeDMBYDkBsH5FYHIF7HQJeH9BiDSrwHuraHgvOVcB/HEF/HIBiHQFYZ1BOHAN7HQNUHgveZSJqHEXCHIraHQXGDQFUDSzGVWJeDMrYDkBsH5FqHMF7HQFYZ1BODSNOHQJsHgNKHErCDWr/HMJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBqHQBqVINUHIBeHuFGDMveDkXKDWB3DoJeHQXGDQFUHANOHQJsDMzGDkBsDur/HINUHQFYZkBiHAvCZMBOHgNKZSJ3H5X/ZuB/HQXGDuFaZ1N7HuBODMvOZSJqH5B3VEraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwV5JeHgvsVcFCH5XCDoX7DcNwH9BqD1NaZMJwHgvCZSJqDWF/DoJeD9XsZSX7HIrwV5BOHgvsVcBOV5X/VoFaHQBsZSB/DSrYV5FGDMzGHEJGH5X/DoB/HQNmH9X7HABYVWJsDMBYVcBODWFaDoFUDcJUZkFUZ1BeZMBqHgBYHAFKV5FaZuBqD9NmZSFGHIrwV5BOHuNODkBOV5X7VENUHQFYH9FaD1rwD5rqDErKVkXeHEFqDoBOD9NmDQJsD1BeV5FUHuzGDkBOH5XKVoraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwD5BOHuNODkFCH5FqVENUDcNwH9FaD1rKV5FaDErKVkXeDWX7DoBOD9NwDQJwD1BeV5BqHgrKVcFCDWJeVErqDcJUZ1FaHAN7HQJwDEBODkFeH5FYVoFGHQJKDQBqHAvmV5JeDMvOZSNiH5XKVorqHQNwZ1BiHAzGZMFaHgBeHEFiV5B3DoF7D9XsDuFaHAveVWJeDMvOVIBsDuX7DoJeD9XGZ1X7HAN7D5BOHgvsHEXeDuFYHMB/HQJKDQJsZ1vCV5FGHuNOV9FeDWXCHMFUD9BsZ1F7HArYV5JwDMBYHEXeV5XCVoFaD9NwH9X7Z1NaV5BiDMNOVcFKDWFYDoJeDcJUH9B/HABYV5B/DEBOZSJ3DWF/VoBiDcJUZSX7Z1BYHuFaDMvsV9FiV5BmVorq";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['Gera_log_access'] = true;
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'] != 'gs_form_concepto_laboral_mob')) 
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
   }
   function prep_conect()
   {
      $con_devel             =  (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao']) && $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil']) && $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao']))
      {
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_perfil'];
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
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['embutida_form'] || !$_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['embutida_proc']) 
      {
          if (!isset($_SESSION['var_consulta'])) 
          {
              $this->nm_falta_var .= "var_consulta; ";
          }
          if (!isset($_SESSION['var_control'])) 
          {
              $this->nm_falta_var .= "var_control; ";
          }
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
          }
          if (!isset($_SESSION['var_paciente'])) 
          {
              $this->nm_falta_var .= "var_paciente; ";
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
         $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral']['SC_sep_date1'];
      }
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = "gs_concepto_laboral"; 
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
          if (!$_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['sc_outra_jan'] != 'gs_form_concepto_laboral_mob')) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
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
          $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['decimal_db'] = "."; 
      } 
  }

  function setConnectionHash() {
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'])) {
      list($connectionDbms, $connectionHost, $connectionUser, $connectionPassword, $connectionDatabase) = db_conect_devel($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8);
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_form_concepto_laboral_mob']['SC_sep_date1'];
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
class gs_form_concepto_laboral_mob_edit
{
    var $contr_gs_form_concepto_laboral_mob;
    function inicializa()
    {
        global $nm_opc_lookup, $nm_opc_php, $script_case_init;
        require_once("gs_form_concepto_laboral_mob_apl.php");
        $this->contr_gs_form_concepto_laboral_mob = new gs_form_concepto_laboral_mob_apl();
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
    $_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['contr_erro'] = 'off';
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
             nm_limpa_str_gs_form_concepto_laboral_mob($nmgp_val);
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
             nm_limpa_str_gs_form_concepto_laboral_mob($nmgp_val);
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
        elseif (is_file($root . $_SESSION['scriptcase']['gs_form_concepto_laboral']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
            $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['gs_form_concepto_laboral']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
        }
        if (isset($apl_def)) {
            if ($apl_def[0] != "gs_form_concepto_laboral") {
                $_SESSION['scriptcase']['sem_session'] = true;
                if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                    $_SESSION['scriptcase']['gs_form_concepto_laboral']['session_timeout']['redir'] = $apl_def[0];
                }
                else {
                    $_SESSION['scriptcase']['gs_form_concepto_laboral']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
                }
                $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
                $_SESSION['scriptcase']['gs_form_concepto_laboral']['session_timeout']['redir_tp'] = $Redir_tp;
            }
            if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
                $_SESSION['scriptcase']['gs_form_concepto_laboral']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['where_filter'] = $SC_where_pdf;
    }

    if (isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']) && !isset($_SESSION['scriptcase']['gs_form_concepto_laboral_mob']['session_timeout']['redir']))
    {
        if ('ajax_gs_form_concepto_laboral_mob_validate_restricciones' == $_POST['rs'])
        {
            $restricciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_plantilla' == $_POST['rs'])
        {
            $plantilla = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones' == $_POST['rs'])
        {
            $obs_restricciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_concepto_medico' == $_POST['rs'])
        {
            $concepto_medico = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_concepto_otro' == $_POST['rs'])
        {
            $concepto_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad' == $_POST['rs'])
        {
            $presunta_enfermedad = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_presunta' == $_POST['rs'])
        {
            $obs_presunta = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente' == $_POST['rs'])
        {
            $secuelas_accidente = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas' == $_POST['rs'])
        {
            $obs_secuelas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada' == $_POST['rs'])
        {
            $enfermedad_calificada = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_calificada' == $_POST['rs'])
        {
            $obs_calificada = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun' == $_POST['rs'])
        {
            $enfermedad_comun = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_comun' == $_POST['rs'])
        {
            $obs_comun = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro' == $_POST['rs'])
        {
            $fecha_retiro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto' == $_POST['rs'])
        {
            $observaciones_concepto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_requ_alturas' == $_POST['rs'])
        {
            $requ_alturas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_alturas' == $_POST['rs'])
        {
            $obs_alturas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_requ_confinados' == $_POST['rs'])
        {
            $requ_confinados = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_confinados' == $_POST['rs'])
        {
            $obs_confinados = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos' == $_POST['rs'])
        {
            $requ_alimentos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos' == $_POST['rs'])
        {
            $obs_alimentos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar' == $_POST['rs'])
        {
            $dejar_fumar = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar' == $_POST['rs'])
        {
            $obs_dejarfumar = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables' == $_POST['rs'])
        {
            $habitos_saludables = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_habitos' == $_POST['rs'])
        {
            $obs_habitos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular' == $_POST['rs'])
        {
            $fortaleci_muscular = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci' == $_POST['rs'])
        {
            $obs_fortaleci = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_control_peso' == $_POST['rs'])
        {
            $control_peso = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso' == $_POST['rs'])
        {
            $obs_controlpeso = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_acti_fisica' == $_POST['rs'])
        {
            $acti_fisica = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_acti' == $_POST['rs'])
        {
            $obs_acti = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte' == $_POST['rs'])
        {
            $hacer_deporte = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_deporte' == $_POST['rs'])
        {
            $obs_deporte = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol' == $_POST['rs'])
        {
            $dejar_alcohol = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol' == $_POST['rs'])
        {
            $obs_alcohol = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_dieta' == $_POST['rs'])
        {
            $dieta = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_dieta' == $_POST['rs'])
        {
            $obs_dieta = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_manejo_medico' == $_POST['rs'])
        {
            $manejo_medico = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_manejo' == $_POST['rs'])
        {
            $obs_manejo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp' == $_POST['rs'])
        {
            $seguimiento_arp = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento' == $_POST['rs'])
        {
            $obs_seguimiento = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_remision_eps' == $_POST['rs'])
        {
            $remision_eps = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_remision' == $_POST['rs'])
        {
            $obs_remision = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices' == $_POST['rs'])
        {
            $medias_antivarices = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_medias' == $_POST['rs'])
        {
            $obs_medias = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas' == $_POST['rs'])
        {
            $gafas_formuladas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_gafas' == $_POST['rs'])
        {
            $obs_gafas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_correccion_visual' == $_POST['rs'])
        {
            $correccion_visual = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_visual' == $_POST['rs'])
        {
            $obs_visual = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_visual_control' == $_POST['rs'])
        {
            $visual_control = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol' == $_POST['rs'])
        {
            $obs_visualcontrol = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_audio_control' == $_POST['rs'])
        {
            $audio_control = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol' == $_POST['rs'])
        {
            $obs_audiocontrol = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_espriometria_control' == $_POST['rs'])
        {
            $espriometria_control = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria' == $_POST['rs'])
        {
            $obs_espirometria = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_especialista' == $_POST['rs'])
        {
            $especialista = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_especialista' == $_POST['rs'])
        {
            $obs_especialista = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_uso_epp' == $_POST['rs'])
        {
            $uso_epp = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_epp' == $_POST['rs'])
        {
            $obs_epp = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_sve_visual' == $_POST['rs'])
        {
            $sve_visual = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual' == $_POST['rs'])
        {
            $obs_svevisual = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo' == $_POST['rs'])
        {
            $sve_auditivo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo' == $_POST['rs'])
        {
            $obs_sveauditivo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_sve_cardio' == $_POST['rs'])
        {
            $sve_cardio = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_cardio' == $_POST['rs'])
        {
            $obs_cardio = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_pausa_activa' == $_POST['rs'])
        {
            $pausa_activa = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_pausa' == $_POST['rs'])
        {
            $obs_pausa = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_sve_osteo' == $_POST['rs'])
        {
            $sve_osteo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo' == $_POST['rs'])
        {
            $obs_sveosteo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva' == $_POST['rs'])
        {
            $doble_auditiva = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva' == $_POST['rs'])
        {
            $obs_dobleauditiva = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_peso_mayor' == $_POST['rs'])
        {
            $peso_mayor = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor' == $_POST['rs'])
        {
            $obs_pesomayor = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_capacitacion' == $_POST['rs'])
        {
            $capacitacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion' == $_POST['rs'])
        {
            $obs_capacitacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_revision_puesto' == $_POST['rs'])
        {
            $revision_puesto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_puesto' == $_POST['rs'])
        {
            $obs_puesto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_reubicacion' == $_POST['rs'])
        {
            $reubicacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion' == $_POST['rs'])
        {
            $obs_reubicacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_otros' == $_POST['rs'])
        {
            $otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_obs_otros' == $_POST['rs'])
        {
            $obs_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec' == $_POST['rs'])
        {
            $plantilla_rec = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_validate_recomendaciones' == $_POST['rs'])
        {
            $recomendaciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick' == $_POST['rs'])
        {
            $plantilla = NM_utf8_urldecode($_POST['rsargs'][0]);
            $obs_restricciones = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick' == $_POST['rs'])
        {
            $plantilla_rec = NM_utf8_urldecode($_POST['rsargs'][0]);
            $recomendaciones = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_submit_form' == $_POST['rs'])
        {
            $restricciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $plantilla = NM_utf8_urldecode($_POST['rsargs'][1]);
            $obs_restricciones = NM_utf8_urldecode($_POST['rsargs'][2]);
            $concepto_medico = NM_utf8_urldecode($_POST['rsargs'][3]);
            $concepto_otro = NM_utf8_urldecode($_POST['rsargs'][4]);
            $presunta_enfermedad = NM_utf8_urldecode($_POST['rsargs'][5]);
            $obs_presunta = NM_utf8_urldecode($_POST['rsargs'][6]);
            $secuelas_accidente = NM_utf8_urldecode($_POST['rsargs'][7]);
            $obs_secuelas = NM_utf8_urldecode($_POST['rsargs'][8]);
            $enfermedad_calificada = NM_utf8_urldecode($_POST['rsargs'][9]);
            $obs_calificada = NM_utf8_urldecode($_POST['rsargs'][10]);
            $enfermedad_comun = NM_utf8_urldecode($_POST['rsargs'][11]);
            $obs_comun = NM_utf8_urldecode($_POST['rsargs'][12]);
            $fecha_retiro = NM_utf8_urldecode($_POST['rsargs'][13]);
            $observaciones_concepto = NM_utf8_urldecode($_POST['rsargs'][14]);
            $requ_alturas = NM_utf8_urldecode($_POST['rsargs'][15]);
            $obs_alturas = NM_utf8_urldecode($_POST['rsargs'][16]);
            $requ_confinados = NM_utf8_urldecode($_POST['rsargs'][17]);
            $obs_confinados = NM_utf8_urldecode($_POST['rsargs'][18]);
            $requ_alimentos = NM_utf8_urldecode($_POST['rsargs'][19]);
            $obs_alimentos = NM_utf8_urldecode($_POST['rsargs'][20]);
            $dejar_fumar = NM_utf8_urldecode($_POST['rsargs'][21]);
            $obs_dejarfumar = NM_utf8_urldecode($_POST['rsargs'][22]);
            $habitos_saludables = NM_utf8_urldecode($_POST['rsargs'][23]);
            $obs_habitos = NM_utf8_urldecode($_POST['rsargs'][24]);
            $fortaleci_muscular = NM_utf8_urldecode($_POST['rsargs'][25]);
            $obs_fortaleci = NM_utf8_urldecode($_POST['rsargs'][26]);
            $control_peso = NM_utf8_urldecode($_POST['rsargs'][27]);
            $obs_controlpeso = NM_utf8_urldecode($_POST['rsargs'][28]);
            $acti_fisica = NM_utf8_urldecode($_POST['rsargs'][29]);
            $obs_acti = NM_utf8_urldecode($_POST['rsargs'][30]);
            $hacer_deporte = NM_utf8_urldecode($_POST['rsargs'][31]);
            $obs_deporte = NM_utf8_urldecode($_POST['rsargs'][32]);
            $dejar_alcohol = NM_utf8_urldecode($_POST['rsargs'][33]);
            $obs_alcohol = NM_utf8_urldecode($_POST['rsargs'][34]);
            $dieta = NM_utf8_urldecode($_POST['rsargs'][35]);
            $obs_dieta = NM_utf8_urldecode($_POST['rsargs'][36]);
            $manejo_medico = NM_utf8_urldecode($_POST['rsargs'][37]);
            $obs_manejo = NM_utf8_urldecode($_POST['rsargs'][38]);
            $seguimiento_arp = NM_utf8_urldecode($_POST['rsargs'][39]);
            $obs_seguimiento = NM_utf8_urldecode($_POST['rsargs'][40]);
            $remision_eps = NM_utf8_urldecode($_POST['rsargs'][41]);
            $obs_remision = NM_utf8_urldecode($_POST['rsargs'][42]);
            $medias_antivarices = NM_utf8_urldecode($_POST['rsargs'][43]);
            $obs_medias = NM_utf8_urldecode($_POST['rsargs'][44]);
            $gafas_formuladas = NM_utf8_urldecode($_POST['rsargs'][45]);
            $obs_gafas = NM_utf8_urldecode($_POST['rsargs'][46]);
            $correccion_visual = NM_utf8_urldecode($_POST['rsargs'][47]);
            $obs_visual = NM_utf8_urldecode($_POST['rsargs'][48]);
            $visual_control = NM_utf8_urldecode($_POST['rsargs'][49]);
            $obs_visualcontrol = NM_utf8_urldecode($_POST['rsargs'][50]);
            $audio_control = NM_utf8_urldecode($_POST['rsargs'][51]);
            $obs_audiocontrol = NM_utf8_urldecode($_POST['rsargs'][52]);
            $espriometria_control = NM_utf8_urldecode($_POST['rsargs'][53]);
            $obs_espirometria = NM_utf8_urldecode($_POST['rsargs'][54]);
            $especialista = NM_utf8_urldecode($_POST['rsargs'][55]);
            $obs_especialista = NM_utf8_urldecode($_POST['rsargs'][56]);
            $uso_epp = NM_utf8_urldecode($_POST['rsargs'][57]);
            $obs_epp = NM_utf8_urldecode($_POST['rsargs'][58]);
            $sve_visual = NM_utf8_urldecode($_POST['rsargs'][59]);
            $obs_svevisual = NM_utf8_urldecode($_POST['rsargs'][60]);
            $sve_auditivo = NM_utf8_urldecode($_POST['rsargs'][61]);
            $obs_sveauditivo = NM_utf8_urldecode($_POST['rsargs'][62]);
            $sve_cardio = NM_utf8_urldecode($_POST['rsargs'][63]);
            $obs_cardio = NM_utf8_urldecode($_POST['rsargs'][64]);
            $pausa_activa = NM_utf8_urldecode($_POST['rsargs'][65]);
            $obs_pausa = NM_utf8_urldecode($_POST['rsargs'][66]);
            $sve_osteo = NM_utf8_urldecode($_POST['rsargs'][67]);
            $obs_sveosteo = NM_utf8_urldecode($_POST['rsargs'][68]);
            $doble_auditiva = NM_utf8_urldecode($_POST['rsargs'][69]);
            $obs_dobleauditiva = NM_utf8_urldecode($_POST['rsargs'][70]);
            $peso_mayor = NM_utf8_urldecode($_POST['rsargs'][71]);
            $obs_pesomayor = NM_utf8_urldecode($_POST['rsargs'][72]);
            $capacitacion = NM_utf8_urldecode($_POST['rsargs'][73]);
            $obs_capacitacion = NM_utf8_urldecode($_POST['rsargs'][74]);
            $revision_puesto = NM_utf8_urldecode($_POST['rsargs'][75]);
            $obs_puesto = NM_utf8_urldecode($_POST['rsargs'][76]);
            $reubicacion = NM_utf8_urldecode($_POST['rsargs'][77]);
            $obs_reubicacion = NM_utf8_urldecode($_POST['rsargs'][78]);
            $otros = NM_utf8_urldecode($_POST['rsargs'][79]);
            $obs_otros = NM_utf8_urldecode($_POST['rsargs'][80]);
            $plantilla_rec = NM_utf8_urldecode($_POST['rsargs'][81]);
            $recomendaciones = NM_utf8_urldecode($_POST['rsargs'][82]);
            $id_concepto = NM_utf8_urldecode($_POST['rsargs'][83]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][84]);
            $nmgp_url_saida = NM_utf8_urldecode($_POST['rsargs'][85]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][86]);
            $nmgp_ancora = NM_utf8_urldecode($_POST['rsargs'][87]);
            $nmgp_num_form = NM_utf8_urldecode($_POST['rsargs'][88]);
            $nmgp_parms = NM_utf8_urldecode($_POST['rsargs'][89]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][90]);
            $csrf_token = NM_utf8_urldecode($_POST['rsargs'][91]);
        }
        if ('ajax_gs_form_concepto_laboral_mob_navigate_form' == $_POST['rs'])
        {
            $id_concepto = NM_utf8_urldecode($_POST['rsargs'][0]);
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
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['lig_edit_lookup']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['lig_edit_lookup']     = false;
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['lig_edit_lookup_cb']  = '';
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['lig_edit_lookup_row'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_call']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_call'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_proc']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_proc'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_insert']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_insert'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_update']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_update'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_delete']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_delete'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_grid_edit']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_grid_edit'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_grid_edit_link']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_grid_edit_link'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_qtd_reg']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_qtd_reg'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_tp_pag']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_liga_tp_pag'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_modal']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_modal'] = isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'];
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_proc'])
    {
        return;
    }
    if (isset($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_parms']))
    { 
        $tmp_nmgp_parms = '';
        if (isset($nmgp_parms) && '' != $nmgp_parms)
        {
            $tmp_nmgp_parms = $nmgp_parms . '?@?';
        }
        $nmgp_parms = $tmp_nmgp_parms . $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_parms'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_parms']);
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
               nm_limpa_str_gs_form_concepto_laboral_mob($cadapar[1]);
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
        if (isset($var_consulta)) 
        {
            $_SESSION['var_consulta'] = $var_consulta;
        }
        if (isset($var_control)) 
        {
            $_SESSION['var_control'] = $var_control;
        }
        if (isset($nombre_pac)) 
        {
            $_SESSION['nombre_pac'] = $nombre_pac;
        }
        if (isset($usr_login)) 
        {
            $_SESSION['usr_login'] = $usr_login;
        }
        if (isset($var_paciente)) 
        {
            $_SESSION['var_paciente'] = $var_paciente;
        }
    } 
    elseif (isset($script_case_init) && !empty($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['parms']))
    {
        if (!isset($nmgp_opcao) || ($nmgp_opcao != "incluir" && $nmgp_opcao != "novo" && $nmgp_opcao != "recarga" && $nmgp_opcao != "muda_form"))
        {
            $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['parms']);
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
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu']))
    {
        $salva_iframe = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu']);
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe']))
    {
        $salva_run = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "gs_form_concepto_laboral_mob";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'gs_form_concepto_laboral_mob' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu']  = true;
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['mostra_cab']   = "S";
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe']   = "N";
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'] = "";
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe']  = $salva_run;
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['iframe_menu'] = $salva_iframe;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['db_changed']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['db_changed'] = false;
    }
    if (isset($_GET['nmgp_outra_jan']) && 'true' == $_GET['nmgp_outra_jan'] && isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'])
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['db_changed'] = false;
    }

    if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'gs_form_concepto_laboral_mob')
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'] = true;
         unset($_SESSION['scriptcase']['sc_outra_jan']);
    }
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        if (isset($nmgp_url_saida) && $nmgp_url_saida == "modal")
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_modal'] = true;
            $nm_url_saida = "gs_form_concepto_laboral_mob_fim.php"; 
        }
        $nm_apl_dependente = 0;
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'] = true;
    }
    if (!isset($nm_apl_dependente)) {
        $nm_apl_dependente = 0;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['initialize']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['initialize'] = true;
    }
    elseif (!isset($_SERVER['HTTP_REFERER']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['initialize'] = false;
    }
    elseif (false === strpos($_SERVER['HTTP_REFERER'], '/gs_form_concepto_laboral/'))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['initialize'] = true;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['initialize'] = false;
    }

    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['first_time']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['first_time'] = false;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['first_time'] = true;
    }

    $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['menu_desenv'] = false;   
    if (!defined("SC_ERROR_HANDLER"))
    {
        define("SC_ERROR_HANDLER", 1);
    }
    include_once(dirname(__FILE__) . "/gs_form_concepto_laboral_mob_erro.php");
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
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['opcao'] = $nmgp_opcao ; 
        }
        if (isset($_POST["var_consulta"])) 
        {
            $_SESSION['var_consulta'] = $_POST["var_consulta"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['var_consulta']);
        }
        if (isset($_GET["var_consulta"])) 
        {
            $_SESSION['var_consulta'] = $_GET["var_consulta"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['var_consulta']);
        }
        if (isset($_POST["var_control"])) 
        {
            $_SESSION['var_control'] = $_POST["var_control"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['var_control']);
        }
        if (isset($_GET["var_control"])) 
        {
            $_SESSION['var_control'] = $_GET["var_control"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['var_control']);
        }
        if (isset($_POST["nombre_pac"])) 
        {
            $_SESSION['nombre_pac'] = $_POST["nombre_pac"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['nombre_pac']);
        }
        if (isset($_GET["nombre_pac"])) 
        {
            $_SESSION['nombre_pac'] = $_GET["nombre_pac"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['nombre_pac']);
        }
        if (isset($_POST["usr_login"])) 
        {
            $_SESSION['usr_login'] = $_POST["usr_login"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['usr_login']);
        }
        if (isset($_GET["usr_login"])) 
        {
            $_SESSION['usr_login'] = $_GET["usr_login"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['usr_login']);
        }
        if (isset($_POST["var_paciente"])) 
        {
            $_SESSION['var_paciente'] = $_POST["var_paciente"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['var_paciente']);
        }
        if (isset($_GET["var_paciente"])) 
        {
            $_SESSION['var_paciente'] = $_GET["var_paciente"];
            nm_limpa_str_gs_form_concepto_laboral_mob($_SESSION['var_paciente']);
        }
        if (!empty($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_redirect_apl']))
        {
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_redirect_apl']; 
            $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_redirect_tp']; 
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_redirect_apl'] = "";
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_redirect_tp'] = "";
            $nm_url_saida = "gs_form_concepto_laboral_mob_fim.php"; 
        }
        elseif (isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'] == 'true')
        {
               $nm_url_saida = "gs_form_concepto_laboral_mob_fim.php"; 
        }
        elseif ($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
        {
           $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
           $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida); 
            $nm_saida_global = $nm_url_saida;
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'] = $nmgp_url_saida ; 
            } 
            if (!empty($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'])) 
            {
                $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'] . "?script_case_init=" . $script_case_init;  
                $nm_apl_dependente = 1 ; 
                $nm_saida_global = $nm_url_saida;
            } 
            if ($nm_apl_dependente != 1) 
            { 
                $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] = "N"; 
            } 
            if ($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_call']) || !$_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['embutida_call']))
            { 
                $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
                $nm_url_saida = "gs_form_concepto_laboral_mob_fim.php"; 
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
        if (empty($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_tp']) && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_php'] = $nm_url_saida;
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_apl'] = $nm_saida_global;
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_ss']  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_dep'] = $nm_apl_dependente;
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_tp']  = (isset($_SESSION['scriptcase']['sc_tp_saida'])) ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
        }
        $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_php'];
        $nm_saida_global = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_php'];
        $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_dep'];
        if ($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && !empty($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_ss'])) 
        { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_ss'];
            $_SESSION['scriptcase']['sc_tp_saida']  = $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['volta_tp'];
        } 
        if ($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] == "R") 
        { 
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['retorno_edit'] = $nmgp_url_saida . "?script_case_init=" . $script_case_init; 
            } 
        } 
        if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['run_iframe'] != "R") 
        { 
            $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['menu_desenv'] = true;   
        } 
    }
    if (isset($nmgp_redir)) 
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['redir'] = $nmgp_redir;   
    } 
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'] = true;
         if ($nmgp_url_saida == "modal")
         {
             $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_modal'] = true;
             $nm_url_saida = "gs_form_concepto_laboral_mob_fim.php"; 
         }
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['gs_form_concepto_laboral_mob']['sc_outra_jan'])
    {
        $nm_apl_dependente = 0;
    }
    $GLOBALS["NM_ERRO_IBASE"] = 0;  
    $inicial_gs_form_concepto_laboral_mob = new gs_form_concepto_laboral_mob_edit();
    $inicial_gs_form_concepto_laboral_mob->inicializa();

    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html'] = array();
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['restricciones'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['plantilla'] = "class=\"sc-js-input scFormObjectOdd css_plantilla_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_plantilla\" name=\"plantilla\" size=\"1\" alt=\"{type: 'select', enterTab: false}\"";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['concepto_medico'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['presunta_enfermedad'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['secuelas_accidente'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['enfermedad_calificada'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['enfermedad_comun'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['requ_alturas'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['requ_confinados'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['requ_alimentos'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['dejar_fumar'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['habitos_saludables'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['fortaleci_muscular'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['control_peso'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['acti_fisica'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['hacer_deporte'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['dejar_alcohol'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['dieta'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['manejo_medico'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['seguimiento_arp'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['remision_eps'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['medias_antivarices'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['gafas_formuladas'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['correccion_visual'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['visual_control'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['audio_control'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['espriometria_control'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['especialista'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['uso_epp'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['sve_visual'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['sve_auditivo'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['sve_cardio'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['pausa_activa'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['sve_osteo'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['doble_auditiva'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['peso_mayor'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['capacitacion'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['revision_puesto'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['reubicacion'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['otros'] = " onClick=\"\" ";
    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['select_html']['plantilla_rec'] = "class=\"sc-js-input scFormObjectOdd css_plantilla_rec_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_plantilla_rec\" name=\"plantilla_rec\" size=\"1\" alt=\"{type: 'select', enterTab: false}\"";

    if (!defined('SC_SAJAX_LOADED'))
    {
        include_once(dirname(__FILE__) . '/gs_form_concepto_laboral_mob_sajax.php');
        define('SC_SAJAX_LOADED', 'YES');
    }
    if (!class_exists('Services_JSON'))
    {
        include_once(dirname(__FILE__) . '/gs_form_concepto_laboral_mob_json.php');
    }
    $sajax_request_type = "POST";
    sajax_init();
    //$sajax_debug_mode = 1;
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_restricciones");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_plantilla");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_concepto_medico");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_concepto_otro");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_presunta");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_calificada");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_comun");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_requ_alturas");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_alturas");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_requ_confinados");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_confinados");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_habitos");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_control_peso");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_acti_fisica");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_acti");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_deporte");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_dieta");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_dieta");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_manejo_medico");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_manejo");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_remision_eps");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_remision");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_medias");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_gafas");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_correccion_visual");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_visual");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_visual_control");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_audio_control");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_espriometria_control");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_especialista");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_especialista");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_uso_epp");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_epp");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_sve_visual");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_sve_cardio");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_cardio");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_pausa_activa");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_pausa");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_sve_osteo");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_peso_mayor");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_capacitacion");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_revision_puesto");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_puesto");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_reubicacion");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_otros");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_obs_otros");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec");
    sajax_export("ajax_gs_form_concepto_laboral_mob_validate_recomendaciones");
    sajax_export("ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick");
    sajax_export("ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick");
    sajax_export("ajax_gs_form_concepto_laboral_mob_submit_form");
    sajax_export("ajax_gs_form_concepto_laboral_mob_navigate_form");
    sajax_handle_client_request();

    $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
//
    function nm_limpa_str_gs_form_concepto_laboral_mob(&$str)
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

    function ajax_gs_form_concepto_laboral_mob_validate_restricciones($restricciones, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_restricciones';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'restricciones' => NM_utf8_urldecode($restricciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_restricciones

    function ajax_gs_form_concepto_laboral_mob_validate_plantilla($plantilla, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_plantilla';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'plantilla' => NM_utf8_urldecode($plantilla),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_plantilla

    function ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones($obs_restricciones, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_restricciones';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_restricciones' => NM_utf8_urldecode($obs_restricciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_restricciones

    function ajax_gs_form_concepto_laboral_mob_validate_concepto_medico($concepto_medico, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_concepto_medico';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'concepto_medico' => NM_utf8_urldecode($concepto_medico),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_concepto_medico

    function ajax_gs_form_concepto_laboral_mob_validate_concepto_otro($concepto_otro, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_concepto_otro';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'concepto_otro' => NM_utf8_urldecode($concepto_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_concepto_otro

    function ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad($presunta_enfermedad, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_presunta_enfermedad';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'presunta_enfermedad' => NM_utf8_urldecode($presunta_enfermedad),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_presunta_enfermedad

    function ajax_gs_form_concepto_laboral_mob_validate_obs_presunta($obs_presunta, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_presunta';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_presunta' => NM_utf8_urldecode($obs_presunta),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_presunta

    function ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente($secuelas_accidente, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_secuelas_accidente';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'secuelas_accidente' => NM_utf8_urldecode($secuelas_accidente),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_secuelas_accidente

    function ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas($obs_secuelas, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_secuelas';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_secuelas' => NM_utf8_urldecode($obs_secuelas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_secuelas

    function ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada($enfermedad_calificada, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_enfermedad_calificada';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'enfermedad_calificada' => NM_utf8_urldecode($enfermedad_calificada),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_enfermedad_calificada

    function ajax_gs_form_concepto_laboral_mob_validate_obs_calificada($obs_calificada, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_calificada';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_calificada' => NM_utf8_urldecode($obs_calificada),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_calificada

    function ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun($enfermedad_comun, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_enfermedad_comun';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'enfermedad_comun' => NM_utf8_urldecode($enfermedad_comun),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_enfermedad_comun

    function ajax_gs_form_concepto_laboral_mob_validate_obs_comun($obs_comun, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_comun';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_comun' => NM_utf8_urldecode($obs_comun),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_comun

    function ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro($fecha_retiro, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_fecha_retiro';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'fecha_retiro' => NM_utf8_urldecode($fecha_retiro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_fecha_retiro

    function ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto($observaciones_concepto, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_observaciones_concepto';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'observaciones_concepto' => NM_utf8_urldecode($observaciones_concepto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_observaciones_concepto

    function ajax_gs_form_concepto_laboral_mob_validate_requ_alturas($requ_alturas, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_requ_alturas';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'requ_alturas' => NM_utf8_urldecode($requ_alturas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_requ_alturas

    function ajax_gs_form_concepto_laboral_mob_validate_obs_alturas($obs_alturas, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_alturas';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_alturas' => NM_utf8_urldecode($obs_alturas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_alturas

    function ajax_gs_form_concepto_laboral_mob_validate_requ_confinados($requ_confinados, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_requ_confinados';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'requ_confinados' => NM_utf8_urldecode($requ_confinados),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_requ_confinados

    function ajax_gs_form_concepto_laboral_mob_validate_obs_confinados($obs_confinados, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_confinados';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_confinados' => NM_utf8_urldecode($obs_confinados),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_confinados

    function ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos($requ_alimentos, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_requ_alimentos';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'requ_alimentos' => NM_utf8_urldecode($requ_alimentos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_requ_alimentos

    function ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos($obs_alimentos, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_alimentos';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_alimentos' => NM_utf8_urldecode($obs_alimentos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_alimentos

    function ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar($dejar_fumar, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_dejar_fumar';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'dejar_fumar' => NM_utf8_urldecode($dejar_fumar),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_dejar_fumar

    function ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar($obs_dejarfumar, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_dejarfumar';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_dejarfumar' => NM_utf8_urldecode($obs_dejarfumar),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_dejarfumar

    function ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables($habitos_saludables, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_habitos_saludables';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'habitos_saludables' => NM_utf8_urldecode($habitos_saludables),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_habitos_saludables

    function ajax_gs_form_concepto_laboral_mob_validate_obs_habitos($obs_habitos, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_habitos';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_habitos' => NM_utf8_urldecode($obs_habitos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_habitos

    function ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular($fortaleci_muscular, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_fortaleci_muscular';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'fortaleci_muscular' => NM_utf8_urldecode($fortaleci_muscular),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_fortaleci_muscular

    function ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci($obs_fortaleci, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_fortaleci';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_fortaleci' => NM_utf8_urldecode($obs_fortaleci),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_fortaleci

    function ajax_gs_form_concepto_laboral_mob_validate_control_peso($control_peso, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_control_peso';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'control_peso' => NM_utf8_urldecode($control_peso),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_control_peso

    function ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso($obs_controlpeso, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_controlpeso';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_controlpeso' => NM_utf8_urldecode($obs_controlpeso),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_controlpeso

    function ajax_gs_form_concepto_laboral_mob_validate_acti_fisica($acti_fisica, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_acti_fisica';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'acti_fisica' => NM_utf8_urldecode($acti_fisica),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_acti_fisica

    function ajax_gs_form_concepto_laboral_mob_validate_obs_acti($obs_acti, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_acti';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_acti' => NM_utf8_urldecode($obs_acti),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_acti

    function ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte($hacer_deporte, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_hacer_deporte';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'hacer_deporte' => NM_utf8_urldecode($hacer_deporte),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_hacer_deporte

    function ajax_gs_form_concepto_laboral_mob_validate_obs_deporte($obs_deporte, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_deporte';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_deporte' => NM_utf8_urldecode($obs_deporte),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_deporte

    function ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol($dejar_alcohol, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_dejar_alcohol';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'dejar_alcohol' => NM_utf8_urldecode($dejar_alcohol),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_dejar_alcohol

    function ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol($obs_alcohol, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_alcohol';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_alcohol' => NM_utf8_urldecode($obs_alcohol),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_alcohol

    function ajax_gs_form_concepto_laboral_mob_validate_dieta($dieta, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_dieta';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'dieta' => NM_utf8_urldecode($dieta),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_dieta

    function ajax_gs_form_concepto_laboral_mob_validate_obs_dieta($obs_dieta, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_dieta';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_dieta' => NM_utf8_urldecode($obs_dieta),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_dieta

    function ajax_gs_form_concepto_laboral_mob_validate_manejo_medico($manejo_medico, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_manejo_medico';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'manejo_medico' => NM_utf8_urldecode($manejo_medico),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_manejo_medico

    function ajax_gs_form_concepto_laboral_mob_validate_obs_manejo($obs_manejo, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_manejo';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_manejo' => NM_utf8_urldecode($obs_manejo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_manejo

    function ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp($seguimiento_arp, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_seguimiento_arp';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'seguimiento_arp' => NM_utf8_urldecode($seguimiento_arp),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_seguimiento_arp

    function ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento($obs_seguimiento, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_seguimiento';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_seguimiento' => NM_utf8_urldecode($obs_seguimiento),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_seguimiento

    function ajax_gs_form_concepto_laboral_mob_validate_remision_eps($remision_eps, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_remision_eps';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'remision_eps' => NM_utf8_urldecode($remision_eps),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_remision_eps

    function ajax_gs_form_concepto_laboral_mob_validate_obs_remision($obs_remision, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_remision';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_remision' => NM_utf8_urldecode($obs_remision),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_remision

    function ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices($medias_antivarices, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_medias_antivarices';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'medias_antivarices' => NM_utf8_urldecode($medias_antivarices),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_medias_antivarices

    function ajax_gs_form_concepto_laboral_mob_validate_obs_medias($obs_medias, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_medias';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_medias' => NM_utf8_urldecode($obs_medias),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_medias

    function ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas($gafas_formuladas, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_gafas_formuladas';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'gafas_formuladas' => NM_utf8_urldecode($gafas_formuladas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_gafas_formuladas

    function ajax_gs_form_concepto_laboral_mob_validate_obs_gafas($obs_gafas, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_gafas';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_gafas' => NM_utf8_urldecode($obs_gafas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_gafas

    function ajax_gs_form_concepto_laboral_mob_validate_correccion_visual($correccion_visual, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_correccion_visual';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'correccion_visual' => NM_utf8_urldecode($correccion_visual),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_correccion_visual

    function ajax_gs_form_concepto_laboral_mob_validate_obs_visual($obs_visual, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_visual';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_visual' => NM_utf8_urldecode($obs_visual),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_visual

    function ajax_gs_form_concepto_laboral_mob_validate_visual_control($visual_control, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_visual_control';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'visual_control' => NM_utf8_urldecode($visual_control),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_visual_control

    function ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol($obs_visualcontrol, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_visualcontrol';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_visualcontrol' => NM_utf8_urldecode($obs_visualcontrol),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_visualcontrol

    function ajax_gs_form_concepto_laboral_mob_validate_audio_control($audio_control, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_audio_control';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'audio_control' => NM_utf8_urldecode($audio_control),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_audio_control

    function ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol($obs_audiocontrol, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_audiocontrol';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_audiocontrol' => NM_utf8_urldecode($obs_audiocontrol),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_audiocontrol

    function ajax_gs_form_concepto_laboral_mob_validate_espriometria_control($espriometria_control, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_espriometria_control';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'espriometria_control' => NM_utf8_urldecode($espriometria_control),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_espriometria_control

    function ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria($obs_espirometria, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_espirometria';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_espirometria' => NM_utf8_urldecode($obs_espirometria),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_espirometria

    function ajax_gs_form_concepto_laboral_mob_validate_especialista($especialista, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_especialista';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'especialista' => NM_utf8_urldecode($especialista),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_especialista

    function ajax_gs_form_concepto_laboral_mob_validate_obs_especialista($obs_especialista, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_especialista';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_especialista' => NM_utf8_urldecode($obs_especialista),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_especialista

    function ajax_gs_form_concepto_laboral_mob_validate_uso_epp($uso_epp, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_uso_epp';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'uso_epp' => NM_utf8_urldecode($uso_epp),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_uso_epp

    function ajax_gs_form_concepto_laboral_mob_validate_obs_epp($obs_epp, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_epp';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_epp' => NM_utf8_urldecode($obs_epp),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_epp

    function ajax_gs_form_concepto_laboral_mob_validate_sve_visual($sve_visual, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_sve_visual';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'sve_visual' => NM_utf8_urldecode($sve_visual),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_sve_visual

    function ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual($obs_svevisual, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_svevisual';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_svevisual' => NM_utf8_urldecode($obs_svevisual),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_svevisual

    function ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo($sve_auditivo, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_sve_auditivo';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'sve_auditivo' => NM_utf8_urldecode($sve_auditivo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_sve_auditivo

    function ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo($obs_sveauditivo, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_sveauditivo';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_sveauditivo' => NM_utf8_urldecode($obs_sveauditivo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_sveauditivo

    function ajax_gs_form_concepto_laboral_mob_validate_sve_cardio($sve_cardio, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_sve_cardio';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'sve_cardio' => NM_utf8_urldecode($sve_cardio),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_sve_cardio

    function ajax_gs_form_concepto_laboral_mob_validate_obs_cardio($obs_cardio, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_cardio';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_cardio' => NM_utf8_urldecode($obs_cardio),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_cardio

    function ajax_gs_form_concepto_laboral_mob_validate_pausa_activa($pausa_activa, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_pausa_activa';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'pausa_activa' => NM_utf8_urldecode($pausa_activa),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_pausa_activa

    function ajax_gs_form_concepto_laboral_mob_validate_obs_pausa($obs_pausa, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_pausa';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_pausa' => NM_utf8_urldecode($obs_pausa),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_pausa

    function ajax_gs_form_concepto_laboral_mob_validate_sve_osteo($sve_osteo, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_sve_osteo';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'sve_osteo' => NM_utf8_urldecode($sve_osteo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_sve_osteo

    function ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo($obs_sveosteo, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_sveosteo';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_sveosteo' => NM_utf8_urldecode($obs_sveosteo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_sveosteo

    function ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva($doble_auditiva, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_doble_auditiva';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'doble_auditiva' => NM_utf8_urldecode($doble_auditiva),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_doble_auditiva

    function ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva($obs_dobleauditiva, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_dobleauditiva';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_dobleauditiva' => NM_utf8_urldecode($obs_dobleauditiva),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_dobleauditiva

    function ajax_gs_form_concepto_laboral_mob_validate_peso_mayor($peso_mayor, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_peso_mayor';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'peso_mayor' => NM_utf8_urldecode($peso_mayor),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_peso_mayor

    function ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor($obs_pesomayor, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_pesomayor';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_pesomayor' => NM_utf8_urldecode($obs_pesomayor),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_pesomayor

    function ajax_gs_form_concepto_laboral_mob_validate_capacitacion($capacitacion, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_capacitacion';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'capacitacion' => NM_utf8_urldecode($capacitacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_capacitacion

    function ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion($obs_capacitacion, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_capacitacion';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_capacitacion' => NM_utf8_urldecode($obs_capacitacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_capacitacion

    function ajax_gs_form_concepto_laboral_mob_validate_revision_puesto($revision_puesto, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_revision_puesto';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'revision_puesto' => NM_utf8_urldecode($revision_puesto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_revision_puesto

    function ajax_gs_form_concepto_laboral_mob_validate_obs_puesto($obs_puesto, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_puesto';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_puesto' => NM_utf8_urldecode($obs_puesto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_puesto

    function ajax_gs_form_concepto_laboral_mob_validate_reubicacion($reubicacion, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_reubicacion';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'reubicacion' => NM_utf8_urldecode($reubicacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_reubicacion

    function ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion($obs_reubicacion, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_reubicacion';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_reubicacion' => NM_utf8_urldecode($obs_reubicacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_reubicacion

    function ajax_gs_form_concepto_laboral_mob_validate_otros($otros, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_otros';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'otros' => NM_utf8_urldecode($otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_otros

    function ajax_gs_form_concepto_laboral_mob_validate_obs_otros($obs_otros, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_obs_otros';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'obs_otros' => NM_utf8_urldecode($obs_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_obs_otros

    function ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec($plantilla_rec, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_plantilla_rec';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'plantilla_rec' => NM_utf8_urldecode($plantilla_rec),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_plantilla_rec

    function ajax_gs_form_concepto_laboral_mob_validate_recomendaciones($recomendaciones, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'validate_recomendaciones';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'recomendaciones' => NM_utf8_urldecode($recomendaciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_validate_recomendaciones

    function ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick($plantilla, $obs_restricciones, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'event_plantilla_onclick';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'plantilla' => NM_utf8_urldecode($plantilla),
                  'obs_restricciones' => NM_utf8_urldecode($obs_restricciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_event_plantilla_onclick

    function ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick($plantilla_rec, $recomendaciones, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'event_plantilla_rec_onclick';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'plantilla_rec' => NM_utf8_urldecode($plantilla_rec),
                  'recomendaciones' => NM_utf8_urldecode($recomendaciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_event_plantilla_rec_onclick

    function ajax_gs_form_concepto_laboral_mob_submit_form($restricciones, $plantilla, $obs_restricciones, $concepto_medico, $concepto_otro, $presunta_enfermedad, $obs_presunta, $secuelas_accidente, $obs_secuelas, $enfermedad_calificada, $obs_calificada, $enfermedad_comun, $obs_comun, $fecha_retiro, $observaciones_concepto, $requ_alturas, $obs_alturas, $requ_confinados, $obs_confinados, $requ_alimentos, $obs_alimentos, $dejar_fumar, $obs_dejarfumar, $habitos_saludables, $obs_habitos, $fortaleci_muscular, $obs_fortaleci, $control_peso, $obs_controlpeso, $acti_fisica, $obs_acti, $hacer_deporte, $obs_deporte, $dejar_alcohol, $obs_alcohol, $dieta, $obs_dieta, $manejo_medico, $obs_manejo, $seguimiento_arp, $obs_seguimiento, $remision_eps, $obs_remision, $medias_antivarices, $obs_medias, $gafas_formuladas, $obs_gafas, $correccion_visual, $obs_visual, $visual_control, $obs_visualcontrol, $audio_control, $obs_audiocontrol, $espriometria_control, $obs_espirometria, $especialista, $obs_especialista, $uso_epp, $obs_epp, $sve_visual, $obs_svevisual, $sve_auditivo, $obs_sveauditivo, $sve_cardio, $obs_cardio, $pausa_activa, $obs_pausa, $sve_osteo, $obs_sveosteo, $doble_auditiva, $obs_dobleauditiva, $peso_mayor, $obs_pesomayor, $capacitacion, $obs_capacitacion, $revision_puesto, $obs_puesto, $reubicacion, $obs_reubicacion, $otros, $obs_otros, $plantilla_rec, $recomendaciones, $id_concepto, $nm_form_submit, $nmgp_url_saida, $nmgp_opcao, $nmgp_ancora, $nmgp_num_form, $nmgp_parms, $script_case_init, $csrf_token)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'submit_form';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'restricciones' => NM_utf8_urldecode($restricciones),
                  'plantilla' => NM_utf8_urldecode($plantilla),
                  'obs_restricciones' => NM_utf8_urldecode($obs_restricciones),
                  'concepto_medico' => NM_utf8_urldecode($concepto_medico),
                  'concepto_otro' => NM_utf8_urldecode($concepto_otro),
                  'presunta_enfermedad' => NM_utf8_urldecode($presunta_enfermedad),
                  'obs_presunta' => NM_utf8_urldecode($obs_presunta),
                  'secuelas_accidente' => NM_utf8_urldecode($secuelas_accidente),
                  'obs_secuelas' => NM_utf8_urldecode($obs_secuelas),
                  'enfermedad_calificada' => NM_utf8_urldecode($enfermedad_calificada),
                  'obs_calificada' => NM_utf8_urldecode($obs_calificada),
                  'enfermedad_comun' => NM_utf8_urldecode($enfermedad_comun),
                  'obs_comun' => NM_utf8_urldecode($obs_comun),
                  'fecha_retiro' => NM_utf8_urldecode($fecha_retiro),
                  'observaciones_concepto' => NM_utf8_urldecode($observaciones_concepto),
                  'requ_alturas' => NM_utf8_urldecode($requ_alturas),
                  'obs_alturas' => NM_utf8_urldecode($obs_alturas),
                  'requ_confinados' => NM_utf8_urldecode($requ_confinados),
                  'obs_confinados' => NM_utf8_urldecode($obs_confinados),
                  'requ_alimentos' => NM_utf8_urldecode($requ_alimentos),
                  'obs_alimentos' => NM_utf8_urldecode($obs_alimentos),
                  'dejar_fumar' => NM_utf8_urldecode($dejar_fumar),
                  'obs_dejarfumar' => NM_utf8_urldecode($obs_dejarfumar),
                  'habitos_saludables' => NM_utf8_urldecode($habitos_saludables),
                  'obs_habitos' => NM_utf8_urldecode($obs_habitos),
                  'fortaleci_muscular' => NM_utf8_urldecode($fortaleci_muscular),
                  'obs_fortaleci' => NM_utf8_urldecode($obs_fortaleci),
                  'control_peso' => NM_utf8_urldecode($control_peso),
                  'obs_controlpeso' => NM_utf8_urldecode($obs_controlpeso),
                  'acti_fisica' => NM_utf8_urldecode($acti_fisica),
                  'obs_acti' => NM_utf8_urldecode($obs_acti),
                  'hacer_deporte' => NM_utf8_urldecode($hacer_deporte),
                  'obs_deporte' => NM_utf8_urldecode($obs_deporte),
                  'dejar_alcohol' => NM_utf8_urldecode($dejar_alcohol),
                  'obs_alcohol' => NM_utf8_urldecode($obs_alcohol),
                  'dieta' => NM_utf8_urldecode($dieta),
                  'obs_dieta' => NM_utf8_urldecode($obs_dieta),
                  'manejo_medico' => NM_utf8_urldecode($manejo_medico),
                  'obs_manejo' => NM_utf8_urldecode($obs_manejo),
                  'seguimiento_arp' => NM_utf8_urldecode($seguimiento_arp),
                  'obs_seguimiento' => NM_utf8_urldecode($obs_seguimiento),
                  'remision_eps' => NM_utf8_urldecode($remision_eps),
                  'obs_remision' => NM_utf8_urldecode($obs_remision),
                  'medias_antivarices' => NM_utf8_urldecode($medias_antivarices),
                  'obs_medias' => NM_utf8_urldecode($obs_medias),
                  'gafas_formuladas' => NM_utf8_urldecode($gafas_formuladas),
                  'obs_gafas' => NM_utf8_urldecode($obs_gafas),
                  'correccion_visual' => NM_utf8_urldecode($correccion_visual),
                  'obs_visual' => NM_utf8_urldecode($obs_visual),
                  'visual_control' => NM_utf8_urldecode($visual_control),
                  'obs_visualcontrol' => NM_utf8_urldecode($obs_visualcontrol),
                  'audio_control' => NM_utf8_urldecode($audio_control),
                  'obs_audiocontrol' => NM_utf8_urldecode($obs_audiocontrol),
                  'espriometria_control' => NM_utf8_urldecode($espriometria_control),
                  'obs_espirometria' => NM_utf8_urldecode($obs_espirometria),
                  'especialista' => NM_utf8_urldecode($especialista),
                  'obs_especialista' => NM_utf8_urldecode($obs_especialista),
                  'uso_epp' => NM_utf8_urldecode($uso_epp),
                  'obs_epp' => NM_utf8_urldecode($obs_epp),
                  'sve_visual' => NM_utf8_urldecode($sve_visual),
                  'obs_svevisual' => NM_utf8_urldecode($obs_svevisual),
                  'sve_auditivo' => NM_utf8_urldecode($sve_auditivo),
                  'obs_sveauditivo' => NM_utf8_urldecode($obs_sveauditivo),
                  'sve_cardio' => NM_utf8_urldecode($sve_cardio),
                  'obs_cardio' => NM_utf8_urldecode($obs_cardio),
                  'pausa_activa' => NM_utf8_urldecode($pausa_activa),
                  'obs_pausa' => NM_utf8_urldecode($obs_pausa),
                  'sve_osteo' => NM_utf8_urldecode($sve_osteo),
                  'obs_sveosteo' => NM_utf8_urldecode($obs_sveosteo),
                  'doble_auditiva' => NM_utf8_urldecode($doble_auditiva),
                  'obs_dobleauditiva' => NM_utf8_urldecode($obs_dobleauditiva),
                  'peso_mayor' => NM_utf8_urldecode($peso_mayor),
                  'obs_pesomayor' => NM_utf8_urldecode($obs_pesomayor),
                  'capacitacion' => NM_utf8_urldecode($capacitacion),
                  'obs_capacitacion' => NM_utf8_urldecode($obs_capacitacion),
                  'revision_puesto' => NM_utf8_urldecode($revision_puesto),
                  'obs_puesto' => NM_utf8_urldecode($obs_puesto),
                  'reubicacion' => NM_utf8_urldecode($reubicacion),
                  'obs_reubicacion' => NM_utf8_urldecode($obs_reubicacion),
                  'otros' => NM_utf8_urldecode($otros),
                  'obs_otros' => NM_utf8_urldecode($obs_otros),
                  'plantilla_rec' => NM_utf8_urldecode($plantilla_rec),
                  'recomendaciones' => NM_utf8_urldecode($recomendaciones),
                  'id_concepto' => NM_utf8_urldecode($id_concepto),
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
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_submit_form

    function ajax_gs_form_concepto_laboral_mob_navigate_form($id_concepto, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_fast_search, $nmgp_cond_fast_search, $nmgp_arg_fast_search, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_gs_form_concepto_laboral_mob;
        //register_shutdown_function("gs_form_concepto_laboral_mob_pack_ajax_response");
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_flag          = true;
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao         = 'navigate_form';
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param'] = array(
                  'id_concepto' => NM_utf8_urldecode($id_concepto),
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
        if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->controle();
        exit;
    } // ajax_navigate_form


   function gs_form_concepto_laboral_mob_pack_ajax_response()
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp = array();

      if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['empty_filter']))
      {
          $aResp['empty_filter'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['empty_filter'];
      }
      if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search']))
      {
          $aResp['dyn_search']['NM_Dynamic_Search'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search'];
      }
      if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str']))
      {
          $aResp['dyn_search']['id_dyn_search_cmd_str'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str'];
      }
      if ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['calendarReload'])
      {
         $aResp['result'] = 'CALENDARRELOAD';
      }
      elseif ('' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['autoComp'])
      {
         $aResp['result'] = 'AUTOCOMP';
      }
//mestre_detalhe
      elseif (!empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['newline']))
      {
         $aResp['result'] = 'NEWLINE';
         ob_end_clean();
      }
      elseif (!empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['tableRefresh']))
      {
         $aResp['result'] = 'TABLEREFRESH';
      }
//-----
      elseif (!empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['errList']))
      {
         $aResp['result'] = 'ERROR';
      }
      elseif (!empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fldList']))
      {
         $aResp['result'] = 'SET';
      }
      else
      {
         $aResp['result'] = 'OK';
      }
      if ('AUTOCOMP' == $aResp['result'])
      {
         $aResp = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['autoComp'];
      }
//mestre_detalhe
      elseif ('NEWLINE' == $aResp['result'])
      {
         $aResp = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['newline'];
      }
      else
//-----
      {
         $aResp['ajaxRequest'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_opcao;
         if ('CALENDARRELOAD' == $aResp['result'])
         {
            gs_form_concepto_laboral_mob_pack_calendar_reload($aResp);
         }
         elseif ('ERROR' == $aResp['result'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_errors($aResp);
         }
         elseif ('SET' == $aResp['result'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_set_fields($aResp);
         }
         elseif ('TABLEREFRESH' == $aResp['result'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_set_fields($aResp);
            $aResp['tableRefresh'] = gs_form_concepto_laboral_mob_pack_protect_string($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['tableRefresh']);
         }
         if ('OK' == $aResp['result'] || 'SET' == $aResp['result'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_ok($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['focus']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['focus'])
         {
            $aResp['setFocus'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['focus'];
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['closeLine']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['closeLine'])
         {
            $aResp['closeLine'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['closeLine'];
         }
         else
         {
            $aResp['closeLine'] = 'N';
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['clearUpload']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['clearUpload'])
         {
            $aResp['clearUpload'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['clearUpload'];
         }
         else
         {
            $aResp['clearUpload'] = 'N';
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['varList']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['varList']))
         {
            gs_form_concepto_laboral_mob_pack_var_list($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['masterValue']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['masterValue'])
         {
            gs_form_concepto_laboral_mob_pack_master_value($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxAlert']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxAlert'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_alert($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_message($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxJavascript']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxJavascript'])
         {
            gs_form_concepto_laboral_mob_pack_ajax_javascript($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_redir($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redirExit']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redirExit']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_redir_exit($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['blockDisplay']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['blockDisplay']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_block_display($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fieldDisplay']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fieldDisplay']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_field_display($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplay']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplay']))
         {
            $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplay'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->nmgp_botoes;
            gs_form_concepto_laboral_mob_pack_ajax_button_display($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplayVert']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplayVert']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_button_display_vert($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fieldLabel']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fieldLabel']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_field_label($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['readOnly']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['readOnly']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_readonly($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_nav_status($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navSummary']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navSummary']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_nav_Summary($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navPage']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_navPage($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['btnVars']) && !empty($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['btnVars']))
         {
            gs_form_concepto_laboral_mob_pack_ajax_btn_vars($aResp);
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['quickSearchRes']) && $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['quickSearchRes'])
         {
            $aResp['quickSearchRes'] = 'Y';
         }
         else
         {
            $aResp['quickSearchRes'] = 'N';
         }
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['event_field']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['event_field'])
         {
            $aResp['eventField'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['event_field'];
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
   } // gs_form_concepto_laboral_mob_pack_ajax_response

   function gs_form_concepto_laboral_mob_pack_calendar_reload(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['calendarReload'] = 'OK';
   } // gs_form_concepto_laboral_mob_pack_calendar_reload

   function gs_form_concepto_laboral_mob_pack_ajax_errors(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['errList'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['errList'] as $sField => $aMsg)
      {
         if ('geral_gs_form_concepto_laboral_mob' == $sField)
         {
             $aMsg = gs_form_concepto_laboral_mob_pack_ajax_remove_erros($aMsg);
         }
         foreach ($aMsg as $sMsg)
         {
            $iNumLinha = (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['nmgp_refresh_row']) && 'geral_gs_form_concepto_laboral_mob' != $sField)
                       ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
            $aResp['errList'][] = array('fldName'  => $sField,
                                        'msgText'  => gs_form_concepto_laboral_mob_pack_protect_string(NM_charset_to_utf8($sMsg)),
                                        'numLinha' => $iNumLinha);
         }
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_errors

   function gs_form_concepto_laboral_mob_pack_ajax_remove_erros($aErrors)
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
   } // gs_form_concepto_laboral_mob_pack_ajax_remove_erros

   function gs_form_concepto_laboral_mob_pack_ajax_ok(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $iNumLinha = (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      $aResp['msgDisplay'] = array('msgText'  => gs_form_concepto_laboral_mob_pack_protect_string($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['msgDisplay']),
                                   'numLinha' => $iNumLinha);
   } // gs_form_concepto_laboral_mob_pack_ajax_ok

   function gs_form_concepto_laboral_mob_pack_ajax_set_fields(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $iNumLinha = (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      if ('' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['rsSize'])
      {
         $aResp['rsSize'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['rsSize'];
      }
      $aResp['fldList'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fldList'] as $sField => $aData)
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
            $aField['imgFile'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['imgFile']);
         }
         if (isset($aData['imgOrig']))
         {
            $aField['imgOrig'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['imgOrig']);
         }
         if (isset($aData['imgLink']))
         {
            $aField['imgLink'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['imgLink']);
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
            $aField['docLink'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['docLink']);
         }
         if (isset($aData['docIcon']))
         {
            $aField['docIcon'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['docIcon']);
         }
         if (isset($aData['docReadonly']))
         {
            $aField['docReadonly'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['docReadonly']);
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
            $aField['imgHtml'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['imgHtml']);
         }
         if (isset($aData['mulHtml']))
         {
            $aField['mulHtml'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['mulHtml']);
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
               $aValue['label'] = gs_form_concepto_laboral_mob_pack_protect_string($aData['labList'][$iIndex]);
            }
            $aValue['value']     = ('_autocomp' != substr($sField, -9)) ? gs_form_concepto_laboral_mob_pack_protect_string($sValue) : $sValue;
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
                     $aField['optList'][] = array('value' => gs_form_concepto_laboral_mob_pack_protect_string($sOpt),
                                                  'label' => gs_form_concepto_laboral_mob_pack_protect_string($sLabel));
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
   } // gs_form_concepto_laboral_mob_pack_ajax_set_fields

   function gs_form_concepto_laboral_mob_pack_ajax_redir(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aInfo              = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session', 'h_modal', 'w_modal');
      $aResp['redirInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir'][$sTag]))
         {
            $aResp['redirInfo'][$sTag] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redir'][$sTag];
         }
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_redir

   function gs_form_concepto_laboral_mob_pack_ajax_redir_exit(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aInfo                  = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session');
      $aResp['redirExitInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redirExit'][$sTag]))
         {
            $aResp['redirExitInfo'][$sTag] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['redirExit'][$sTag];
         }
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_redir_exit

   function gs_form_concepto_laboral_mob_pack_var_list(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['varList'] as $varData)
      {
         $aResp['varList'][] = array('index' => key($varData),
                                      'value' => current($varData));
      }
   } // gs_form_concepto_laboral_mob_pack_var_list

   function gs_form_concepto_laboral_mob_pack_master_value(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['masterValue'] as $sIndex => $sValue)
      {
         $aResp['masterValue'][] = array('index' => $sIndex,
                                         'value' => $sValue);
      }
   } // gs_form_concepto_laboral_mob_pack_master_value

   function gs_form_concepto_laboral_mob_pack_ajax_alert(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['ajaxAlert'] = array('message' => $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxAlert']['message'], 'params' =>  $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxAlert']['params']);
   } // gs_form_concepto_laboral_mob_pack_ajax_alert

   function gs_form_concepto_laboral_mob_pack_ajax_message(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['ajaxMessage'] = array('message'      => gs_form_concepto_laboral_mob_pack_protect_string($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['message']),
                                    'title'        => gs_form_concepto_laboral_mob_pack_protect_string($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['title']),
                                    'modal'        => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['modal'])        ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['modal']        : 'N',
                                    'timeout'      => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['timeout'])      ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['timeout']      : '',
                                    'button'       => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['button'])       ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['button']       : '',
                                    'button_label' => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['button_label']) ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['button_label'] : 'Ok',
                                    'top'          => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['top'])          ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['top']          : '',
                                    'left'         => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['left'])         ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['left']         : '',
                                    'width'        => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['width'])        ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['width']        : '',
                                    'height'       => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['height'])       ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['height']       : '',
                                    'redir'        => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['redir'])        ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['redir']        : '',
                                    'show_close'   => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['show_close'])   ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['show_close']   : 'Y',
                                    'body_icon'    => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['body_icon'])    ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['body_icon']    : 'Y',
                                    'toast'        => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['toast'])        ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['toast']        : 'N',
                                    'toast_pos'    => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['toast_pos'])    ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['toast_pos']    : '',
                                    'type'         => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['type'])         ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['type']         : '',
                                    'redir_target' => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['redir_target']) ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['redir_target'] : '',
                                    'redir_par'    => isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['redir_par'])    ? $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxMessage']['redir_par']    : '');
   } // gs_form_concepto_laboral_mob_pack_ajax_message

   function gs_form_concepto_laboral_mob_pack_ajax_javascript(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['ajaxJavascript'] as $aJsFunc)
      {
         $aResp['ajaxJavascript'][] = $aJsFunc;
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_javascript

   function gs_form_concepto_laboral_mob_pack_ajax_block_display(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['blockDisplay'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['blockDisplay'] as $sBlockName => $sBlockStatus)
      {
        $aResp['blockDisplay'][] = array($sBlockName, $sBlockStatus);
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_block_display

   function gs_form_concepto_laboral_mob_pack_ajax_field_display(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['fieldDisplay'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fieldDisplay'] as $sFieldName => $sFieldStatus)
      {
        $aResp['fieldDisplay'][] = array($sFieldName, $sFieldStatus);
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_field_display

   function gs_form_concepto_laboral_mob_pack_ajax_button_display(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['buttonDisplay'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplay'] as $sButtonName => $sButtonStatus)
      {
        $aResp['buttonDisplay'][] = array($sButtonName, $sButtonStatus);
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_button_display

   function gs_form_concepto_laboral_mob_pack_ajax_button_display_vert(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['buttonDisplayVert'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['buttonDisplayVert'] as $aButtonData)
      {
        $aResp['buttonDisplayVert'][] = $aButtonData;
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_button_display

   function gs_form_concepto_laboral_mob_pack_ajax_field_label(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['fieldLabel'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['fieldLabel'] as $sFieldName => $sFieldLabel)
      {
        $aResp['fieldLabel'][] = array($sFieldName, gs_form_concepto_laboral_mob_pack_protect_string($sFieldLabel));
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_field_label

   function gs_form_concepto_laboral_mob_pack_ajax_readonly(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['readOnly'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['readOnly'] as $sFieldName => $sFieldStatus)
      {
        $aResp['readOnly'][] = array($sFieldName, $sFieldStatus);
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_readonly

   function gs_form_concepto_laboral_mob_pack_ajax_nav_status(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['navStatus'] = array();
      if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']['ret']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']['ret'])
      {
         $aResp['navStatus']['ret'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']['ret'];
      }
      if (isset($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']['ava']) && '' != $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']['ava'])
      {
         $aResp['navStatus']['ava'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navStatus']['ava'];
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_nav_status

   function gs_form_concepto_laboral_mob_pack_ajax_nav_Summary(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['navSummary'] = array();
      $aResp['navSummary']['reg_ini'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navSummary']['reg_ini'];
      $aResp['navSummary']['reg_qtd'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navSummary']['reg_qtd'];
      $aResp['navSummary']['reg_tot'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navSummary']['reg_tot'];
   } // gs_form_concepto_laboral_mob_pack_ajax_nav_Summary

   function gs_form_concepto_laboral_mob_pack_ajax_navPage(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['navPage'] = $inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['navPage'];
   } // gs_form_concepto_laboral_mob_pack_ajax_navPage


   function gs_form_concepto_laboral_mob_pack_ajax_btn_vars(&$aResp)
   {
      global $inicial_gs_form_concepto_laboral_mob;
      $aResp['btnVars'] = array();
      foreach ($inicial_gs_form_concepto_laboral_mob->contr_gs_form_concepto_laboral_mob->NM_ajax_info['btnVars'] as $sBtnName => $sBtnValue)
      {
        $aResp['btnVars'][] = array($sBtnName, gs_form_concepto_laboral_mob_pack_protect_string($sBtnValue));
      }
   } // gs_form_concepto_laboral_mob_pack_ajax_btn_vars

   function gs_form_concepto_laboral_mob_pack_protect_string($sString)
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
   } // gs_form_concepto_laboral_mob_pack_protect_string
?>

<?php
//
   if (!session_id())
   {
   include_once('gs_form_examen_fisico_mob_session.php');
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
          include_once('gs_form_examen_fisico.php');
          exit;
       }
   }

   $_SESSION['scriptcase']['gs_form_examen_fisico']['error_buffer'] = '';

   $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_cache']  = "";
   $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_doc']        = "";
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
   if(empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_prod']))
   {
           /*check prod*/$_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
   }
   //check img
   if(empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imagens']))
   {
           /*check img*/$_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
   }
   //check tmp
   if(empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imag_temp']))
   {
           /*check tmp*/$_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   //check cache
   if(empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_cache']))
   {
           /*check cache*/$_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
   }
   //check doc
   if(empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_doc']))
   {
           /*check doc*/$_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
   }
   //end check publication with the prod
//
class gs_form_examen_fisico_mob_ini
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
      $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "gs_form_examen_fisico"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "alejodelgado"; 
      $this->nm_script_by    = "netmake"; 
      $this->nm_script_type  = "PHP"; 
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20191004"; 
      $this->nm_hr_criacao   = "001230"; 
      $this->nm_autor_alt    = "alejodelgado"; 
      $this->nm_dt_ult_alt   = "20250413"; 
      $this->nm_hr_ult_alt   = "092426"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_prod'];
      $this->path_imagens    = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_imag_temp'];
      $this->path_cache      = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_path_doc'];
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/gs_form_examen_fisico';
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
      if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['actual_lang']) || $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      global $inicial_gs_form_examen_fisico_mob;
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
                  if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag) && $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag)
                  {
                      $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['action']  = $nm_apl_dest;
                      $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['target']  = $parms['T'];
                      $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['metodo']  = "post";
                      $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
                      gs_form_examen_fisico_mob_pack_ajax_response();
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
          unset($_SESSION['scriptcase']['gs_form_examen_fisico']['glo_nm_conexao']);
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
      if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']);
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
          $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['action']  = "gs_form_examen_fisico_mob.php";
          $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['target']  = "_self";
          $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['metodo']  = "post";
          $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
          gs_form_examen_fisico_mob_pack_ajax_response();
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'] != 'gs_form_examen_fisico_mob')) 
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_form_examen_fisico_mob"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["gs_form_examen_fisico_mob"] as $sTmpTargetLink => $sTmpTargetWidget)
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
      if(function_exists('set_php_timezone'))  set_php_timezone('gs_form_examen_fisico_mob'); 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/fix.php", "", "") ; 
      $this->nm_data = new nm_data("es");
      global $inicial_gs_form_examen_fisico_mob, $NM_run_iframe;
      if ((isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag) && $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag) || (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['embutida_call']) && $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['embutida_call']) || $NM_run_iframe == 1)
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
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXsDQFGHAN7HQJeHuvmVcB/HEFYHMBqD9XGZkFGDSBeD5rqDMBYHEXeDuJeVoJwD9FYDQFaD1BeHuFaHuNOZSrCH5FqDoXGHQJmZ1BiHABYHuBOHgBYVkJ3DWXCHIBiDcXGDuBqHANOHQB/DMrwV9FeH5XKVErqHQNwZ1X7DSNOD5JwHgvCHArCDWXCHIBODcXGDQFaDSN7HQFaDMrwVcB/DuX7HMX7HQBsH9BOD1rKHQBODMrYZSXeDuFYVoXGDcJeZ9rqD1BeHQXGDMvsVIB/HEFYHIrqDcFYZ1BiHIveHuFUHgvCHArsDuFaHIFGHQJKDQFUHIrKHQJsDMrwV9BUHEX/VErqDcFYZ1BOHAvsZMXGHgvCHArCDWFqHMBiHQFYDQB/HAveV5FaHgNKDkBODuFqDoFGDcBqVIJwD1rwHQF7HgBYVkJ3V5FqHIB/HQXODQFUHIrKHuJeDMrwV9FeV5F/HMFUHQBsH9BqHABYHuJsHgvCHEJqDWXCHMFaDcXGDQFaD1BeHQBODMrwVcB/DWJeHIBiDcFYZ1BOHAvsD5JeDMrYZSXeDuFYVoXGDcJeZ9rqD1BeHuFGDMvsVIBsHEX7HMJwDcNmZ1BODSNOHuJwHgvCHEJqDWr/HIraHQBiZSFUDSN7HuFUDMrwVcB/HEX/VErqHQNwH9BqD1rwHQBOHgvCHEJqHEXCHIJwHQXODQFaHANOHQFaHgNKDkBODuFqDoFGDcBqVIJwD1rwHQrqHgBYDkXKDuFaHMX7DcBiZ9XGHAvCV5BODMrwVcB/DWJeHINUHQXOH9BqHIveHuB/HgvCHArsDWrGZuBqHQXOZSBiD1BOVWJwDMrwV9FeV5F/HMX7HQNmVIJsD1vsZMFaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7VorqDcBqZ1FaD1rKV5XGDMNKZSJ3H5X/ZuJsHQXGZSFUHAveV5BOHuNODkBODuX7VoX7DcBqZ1B/Z1vOD5raHgBOVkXeHEFqVoX7DcBwDQFGD1BOV5JwDMBYVIBODWFYVENUHQBiZ1B/HABYV5JsDMzGHAFKV5FaZuBOHQJeDuBOZ1rwVWXGHuBYDkFCDuX7VoX7D9BsH9B/Z1BeZMB/HgvCZSJGH5FYDoF7D9NwH9X7DSBYV5JeHuBYVcFKH5FqVoB/D9XOH9B/D1zGD5FaDMrYZSXeDuFYVoXGDcJeZ9rqD1BeV5BqHgvsDkB/V5X7DoX7D9BsH9FaD1rwZMB/DMNKZSJGH5F/VoB/D9NwH9X7HArYV5JeHuzGVcrsH5FqVoFGDcJUZ1FaHAN7ZMBqDMzGHEJGDWr/HIJsD9XsZ9JeD1BeD5F7DMvmVcFeDWFYHMF7HQXGZ1F7DSNOD5FaHgrKZSJ3V5B3DoJeDcXGH9X7Z1BYD5NUDMvmVcFKV5BmVoBqD9BsZkFGHAvsD5FaDMzGZSJGH5FYDoFUDcBwH9X7Z1rwV5BOHuNOVcB/V5X7DoraD9XGZ1F7HABYV5X7DMzGHEXeV5XCDoFUDcBwH9X7DSBYV5BqHuvmVcBOH5FqVoraDcNwH9B/Z1rYD5FaDMBYDkFeV5XCDoBOD9JKDQJwHAveHuFaHuNOZSrCH5FqDoXGHQJmZ1FGHArKV5FUDMrYZSXeV5FqHIJsHQNwDQJwHAN7VWXGDMrYVcBODWrmVoX7D9XGZ1BOHAN7V5FaDEBOHArCHEB7DoXGD9XsDQJsD1BeHQBqHuvmVIBsDWXCDoJsDcBwH9B/Z1rYHQJwDMzGHEJGDWF/DoFUDcJeH9FGHANOV5JwHuNOVIFCHEF/DoraHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoJeHQBiDQBqHAvmVWJwDMvOVcBUH5B3VoF7HQNmH9BqHArKV5FUDMrYZSXeV5FqHIJsHQXODQFGDSN7HQJeHgrKV9FeHEFYDoBiHQNwZ1FGHArYZMFaHgvsHErCDWF/VoBiDcJUZSX7Z1BYHuFaDMvmVcBODuFqDoraD9JmZSB/HABYV5FUDMzGHEBUDWr/DoB/DcJUDQFaD1veD5JwHuNOVcFKDuX7VoB/DcJUZ1F7Z1BeHQJwDEBODkFeH5FYVoFGHQJKDQBqDSzGD5NUDMvOVcXeV5r/VEB/";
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
          if (!$_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'] != 'gs_form_examen_fisico_mob')) 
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
      $con_devel             =  (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao']) && $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil']) && $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao']))
      {
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_perfil'];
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
      if (!$_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['embutida_form'] || !$_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['embutida_proc']) 
      {
          if (!isset($_SESSION['var_consulta'])) 
          {
              $this->nm_falta_var .= "var_consulta; ";
          }
          if (!isset($_SESSION['var_control'])) 
          {
              $this->nm_falta_var .= "var_control; ";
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
         $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
          {
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico']['SC_sep_date1'];
      }
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = "gs_examen_fisico"; 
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
          if (!$_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['sc_outra_jan'] != 'gs_form_examen_fisico_mob')) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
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
          $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['decimal_db'] = "."; 
      } 
  }

  function setConnectionHash() {
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'])) {
      list($connectionDbms, $connectionHost, $connectionUser, $connectionPassword, $connectionDatabase) = db_conect_devel($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8);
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['gs_form_examen_fisico_mob']['SC_sep_date1'];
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
class gs_form_examen_fisico_mob_edit
{
    var $contr_gs_form_examen_fisico_mob;
    function inicializa()
    {
        global $nm_opc_lookup, $nm_opc_php, $script_case_init;
        require_once("gs_form_examen_fisico_mob_apl.php");
        $this->contr_gs_form_examen_fisico_mob = new gs_form_examen_fisico_mob_apl();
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
    $_SESSION['scriptcase']['gs_form_examen_fisico_mob']['contr_erro'] = 'off';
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
             nm_limpa_str_gs_form_examen_fisico_mob($nmgp_val);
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
             nm_limpa_str_gs_form_examen_fisico_mob($nmgp_val);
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
        elseif (is_file($root . $_SESSION['scriptcase']['gs_form_examen_fisico']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
            $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['gs_form_examen_fisico']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
        }
        if (isset($apl_def)) {
            if ($apl_def[0] != "gs_form_examen_fisico") {
                $_SESSION['scriptcase']['sem_session'] = true;
                if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                    $_SESSION['scriptcase']['gs_form_examen_fisico']['session_timeout']['redir'] = $apl_def[0];
                }
                else {
                    $_SESSION['scriptcase']['gs_form_examen_fisico']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
                }
                $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
                $_SESSION['scriptcase']['gs_form_examen_fisico']['session_timeout']['redir_tp'] = $Redir_tp;
            }
            if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
                $_SESSION['scriptcase']['gs_form_examen_fisico']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['where_filter'] = $SC_where_pdf;
    }

    if (isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']) && !isset($_SESSION['scriptcase']['gs_form_examen_fisico_mob']['session_timeout']['redir']))
    {
        if ('ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica' == $_POST['rs'])
        {
            $sv_presion_sistolica = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica' == $_POST['rs'])
        {
            $sv_presion_diastolica = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria' == $_POST['rs'])
        {
            $sv_frec_respiratoria = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca' == $_POST['rs'])
        {
            $sv_frec_cardiaca = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_sv_temperatura' == $_POST['rs'])
        {
            $sv_temperatura = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_id_examenfisico' == $_POST['rs'])
        {
            $id_examenfisico = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_typ_peso' == $_POST['rs'])
        {
            $typ_peso = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_typ_talla' == $_POST['rs'])
        {
            $typ_talla = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_typ_imc' == $_POST['rs'])
        {
            $typ_imc = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal' == $_POST['rs'])
        {
            $typ_perimetro_abdominal = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion' == $_POST['rs'])
        {
            $typ_interpretacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante' == $_POST['rs'])
        {
            $typ_lateralidad_dominante = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo' == $_POST['rs'])
        {
            $cabeza_cuero_cabelludo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cabeza_otro' == $_POST['rs'])
        {
            $cabeza_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_ojos_escleras' == $_POST['rs'])
        {
            $ojos_escleras = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo' == $_POST['rs'])
        {
            $ojos_estrabismo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia' == $_POST['rs'])
        {
            $ojos_hiperemia = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas' == $_POST['rs'])
        {
            $ojos_pupilas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_ojos_otro' == $_POST['rs'])
        {
            $ojos_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo' == $_POST['rs'])
        {
            $oidos_exam_externo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos' == $_POST['rs'])
        {
            $oidos_timpanos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_oidos_otro' == $_POST['rs'])
        {
            $oidos_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_nariz_tabique' == $_POST['rs'])
        {
            $nariz_tabique = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea' == $_POST['rs'])
        {
            $nariz_rinorrea = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado' == $_POST['rs'])
        {
            $nariz_sangrado = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_nariz_otro' == $_POST['rs'])
        {
            $nariz_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral' == $_POST['rs'])
        {
            $boca_mucosa_oral = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_boca_dentadura' == $_POST['rs'])
        {
            $boca_dentadura = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_boca_otro' == $_POST['rs'])
        {
            $boca_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad' == $_POST['rs'])
        {
            $cuello_movilidad = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cuello_masas' == $_POST['rs'])
        {
            $cuello_masas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias' == $_POST['rs'])
        {
            $cuello_adenopatias = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular' == $_POST['rs'])
        {
            $cuello_ing_yugular = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cuello_otro' == $_POST['rs'])
        {
            $cuello_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_torax_expansion' == $_POST['rs'])
        {
            $torax_expansion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_torax_ganglios' == $_POST['rs'])
        {
            $torax_ganglios = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_torax_mamas' == $_POST['rs'])
        {
            $torax_mamas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_torax_otro' == $_POST['rs'])
        {
            $torax_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos' == $_POST['rs'])
        {
            $cardio_ruidos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion' == $_POST['rs'])
        {
            $cardio_auscultacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_cardio_otros' == $_POST['rs'])
        {
            $cardio_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion' == $_POST['rs'])
        {
            $abdomen_inspeccion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion' == $_POST['rs'])
        {
            $abdomen_palpacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion' == $_POST['rs'])
        {
            $abdomen_auscultacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_abdomen_otros' == $_POST['rs'])
        {
            $abdomen_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_genitales_externos' == $_POST['rs'])
        {
            $genitales_externos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_genitales_tacto' == $_POST['rs'])
        {
            $genitales_tacto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_genitales_otro' == $_POST['rs'])
        {
            $genitales_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones' == $_POST['rs'])
        {
            $osteomus_articulaciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_osteomus_otro' == $_POST['rs'])
        {
            $osteomus_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_piel_faneras' == $_POST['rs'])
        {
            $piel_faneras = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_piel_otro' == $_POST['rs'])
        {
            $piel_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza' == $_POST['rs'])
        {
            $neuro_fuerza = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad' == $_POST['rs'])
        {
            $neuro_sensibilidad = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_neuro_otro' == $_POST['rs'])
        {
            $neuro_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion' == $_POST['rs'])
        {
            $extrem_inspeccion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad' == $_POST['rs'])
        {
            $extrem_deformidad = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_extrem_edemas' == $_POST['rs'])
        {
            $extrem_edemas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_extrem_otros' == $_POST['rs'])
        {
            $extrem_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos' == $_POST['rs'])
        {
            $otros_hallazgos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_consulta' == $_POST['rs'])
        {
            $consulta = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_control' == $_POST['rs'])
        {
            $control = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_alturas_romberg' == $_POST['rs'])
        {
            $alturas_romberg = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz' == $_POST['rs'])
        {
            $alturas_dedonariz = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas' == $_POST['rs'])
        {
            $alturas_marchaciegas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_alturas_escalones' == $_POST['rs'])
        {
            $alturas_escalones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones' == $_POST['rs'])
        {
            $alturas_observaciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb' == $_POST['rs'])
        {
            $postura_simetria_homb = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera' == $_POST['rs'])
        {
            $postura_simetria_cadera = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_abdomen' == $_POST['rs'])
        {
            $postura_abdomen = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_cabeza' == $_POST['rs'])
        {
            $postura_cabeza = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_hombros' == $_POST['rs'])
        {
            $postura_hombros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf' == $_POST['rs'])
        {
            $postura_miembrosinf = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup' == $_POST['rs'])
        {
            $postura_miembrossup = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_pelvis' == $_POST['rs'])
        {
            $postura_pelvis = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_tronco' == $_POST['rs'])
        {
            $postura_tronco = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_postura_otros' == $_POST['rs'])
        {
            $postura_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180' == $_POST['rs'])
        {
            $arcos_codo_ext_180 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145' == $_POST['rs'])
        {
            $arcos_codo_flex_145 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90' == $_POST['rs'])
        {
            $arcos_codo_prona_90 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90' == $_POST['rs'])
        {
            $arcos_codo_supina_90 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30' == $_POST['rs'])
        {
            $arcos_cuello_cervical_ext30 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30' == $_POST['rs'])
        {
            $arcos_cuello_cervical_inc30 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30' == $_POST['rs'])
        {
            $arcos_cuello_cervical_rot30 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20' == $_POST['rs'])
        {
            $arcos_dedos_mano_abduc_20 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40' == $_POST['rs'])
        {
            $arcos_dedos_mano_ext40 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90' == $_POST['rs'])
        {
            $arcos_dedos_mano_flex90 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180' == $_POST['rs'])
        {
            $arcos_hombro_abdu_180 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045' == $_POST['rs'])
        {
            $arcos_hombro_abdu_3045 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360' == $_POST['rs'])
        {
            $arcos_hombro_circundiccion360 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30' == $_POST['rs'])
        {
            $arcos_hombro_ext30 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180' == $_POST['rs'])
        {
            $arcos_hombro_flex180 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90' == $_POST['rs'])
        {
            $arcos_hombro_rota_ext90 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90' == $_POST['rs'])
        {
            $arcos_hombro_rota_int90 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45' == $_POST['rs'])
        {
            $arcos_muneca_desv_ext45 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15' == $_POST['rs'])
        {
            $arcos_muneca_desv_int15 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80' == $_POST['rs'])
        {
            $arcos_muneca_flex_dors_80 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85' == $_POST['rs'])
        {
            $arcos_muneca_flex_pal_85 = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d' == $_POST['rs'])
        {
            $miemsup_finkel_d = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i' == $_POST['rs'])
        {
            $miemsup_finkel_i = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d' == $_POST['rs'])
        {
            $miemsup_tinel_d = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i' == $_POST['rs'])
        {
            $miemsup__tinel_i = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d' == $_POST['rs'])
        {
            $miemsup_phalen_d = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i' == $_POST['rs'])
        {
            $miemsup_phalen_i = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der' == $_POST['rs'])
        {
            $miemsup_pinz_der = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq' == $_POST['rs'])
        {
            $miemsup_pinz_izq = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d' == $_POST['rs'])
        {
            $miemsup_epicon_d = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i' == $_POST['rs'])
        {
            $miemsup_epicon_i = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_otro' == $_POST['rs'])
        {
            $miemsup_otro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d' == $_POST['rs'])
        {
            $mieminf_lassegue_d = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i' == $_POST['rs'])
        {
            $miemsup_lassegue_i = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per' == $_POST['rs'])
        {
            $miemsup_pulsos_per = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_miemsup_otros' == $_POST['rs'])
        {
            $miemsup_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal' == $_POST['rs'])
        {
            $columna_cifosis_dorsal = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana' == $_POST['rs'])
        {
            $columna_espalda_plana = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical' == $_POST['rs'])
        {
            $columna_lordosis_cervical = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar' == $_POST['rs'])
        {
            $columna_lordosis_lumbar = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion' == $_POST['rs'])
        {
            $columna_rectificacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis' == $_POST['rs'])
        {
            $columna_rotoescoliosis = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober' == $_POST['rs'])
        {
            $columna_prueba_schrober = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_alineacion' == $_POST['rs'])
        {
            $columna_alineacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_testwells' == $_POST['rs'])
        {
            $columna_testwells = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral' == $_POST['rs'])
        {
            $columna_flex_lateral = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_rotacion' == $_POST['rs'])
        {
            $columna_rotacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_dolor' == $_POST['rs'])
        {
            $columna_dolor = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_masas' == $_POST['rs'])
        {
            $columna_masas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_validate_columna_otros' == $_POST['rs'])
        {
            $columna_otros = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange' == $_POST['rs'])
        {
            $typ_talla = NM_utf8_urldecode($_POST['rsargs'][0]);
            $typ_peso = NM_utf8_urldecode($_POST['rsargs'][1]);
            $typ_imc = NM_utf8_urldecode($_POST['rsargs'][2]);
            $typ_interpretacion = NM_utf8_urldecode($_POST['rsargs'][3]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][4]);
        }
        if ('ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange' == $_POST['rs'])
        {
            $typ_talla = NM_utf8_urldecode($_POST['rsargs'][0]);
            $typ_peso = NM_utf8_urldecode($_POST['rsargs'][1]);
            $typ_imc = NM_utf8_urldecode($_POST['rsargs'][2]);
            $typ_interpretacion = NM_utf8_urldecode($_POST['rsargs'][3]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][4]);
        }
        if ('ajax_gs_form_examen_fisico_mob_submit_form' == $_POST['rs'])
        {
            $sv_presion_sistolica = NM_utf8_urldecode($_POST['rsargs'][0]);
            $sv_presion_diastolica = NM_utf8_urldecode($_POST['rsargs'][1]);
            $sv_frec_respiratoria = NM_utf8_urldecode($_POST['rsargs'][2]);
            $sv_frec_cardiaca = NM_utf8_urldecode($_POST['rsargs'][3]);
            $sv_temperatura = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_examenfisico = NM_utf8_urldecode($_POST['rsargs'][5]);
            $typ_peso = NM_utf8_urldecode($_POST['rsargs'][6]);
            $typ_talla = NM_utf8_urldecode($_POST['rsargs'][7]);
            $typ_imc = NM_utf8_urldecode($_POST['rsargs'][8]);
            $typ_perimetro_abdominal = NM_utf8_urldecode($_POST['rsargs'][9]);
            $typ_interpretacion = NM_utf8_urldecode($_POST['rsargs'][10]);
            $typ_lateralidad_dominante = NM_utf8_urldecode($_POST['rsargs'][11]);
            $cabeza_cuero_cabelludo = NM_utf8_urldecode($_POST['rsargs'][12]);
            $cabeza_otro = NM_utf8_urldecode($_POST['rsargs'][13]);
            $ojos_escleras = NM_utf8_urldecode($_POST['rsargs'][14]);
            $ojos_estrabismo = NM_utf8_urldecode($_POST['rsargs'][15]);
            $ojos_hiperemia = NM_utf8_urldecode($_POST['rsargs'][16]);
            $ojos_pupilas = NM_utf8_urldecode($_POST['rsargs'][17]);
            $ojos_otro = NM_utf8_urldecode($_POST['rsargs'][18]);
            $oidos_exam_externo = NM_utf8_urldecode($_POST['rsargs'][19]);
            $oidos_timpanos = NM_utf8_urldecode($_POST['rsargs'][20]);
            $oidos_otro = NM_utf8_urldecode($_POST['rsargs'][21]);
            $nariz_tabique = NM_utf8_urldecode($_POST['rsargs'][22]);
            $nariz_rinorrea = NM_utf8_urldecode($_POST['rsargs'][23]);
            $nariz_sangrado = NM_utf8_urldecode($_POST['rsargs'][24]);
            $nariz_otro = NM_utf8_urldecode($_POST['rsargs'][25]);
            $boca_mucosa_oral = NM_utf8_urldecode($_POST['rsargs'][26]);
            $boca_dentadura = NM_utf8_urldecode($_POST['rsargs'][27]);
            $boca_otro = NM_utf8_urldecode($_POST['rsargs'][28]);
            $cuello_movilidad = NM_utf8_urldecode($_POST['rsargs'][29]);
            $cuello_masas = NM_utf8_urldecode($_POST['rsargs'][30]);
            $cuello_adenopatias = NM_utf8_urldecode($_POST['rsargs'][31]);
            $cuello_ing_yugular = NM_utf8_urldecode($_POST['rsargs'][32]);
            $cuello_otro = NM_utf8_urldecode($_POST['rsargs'][33]);
            $torax_expansion = NM_utf8_urldecode($_POST['rsargs'][34]);
            $torax_ganglios = NM_utf8_urldecode($_POST['rsargs'][35]);
            $torax_mamas = NM_utf8_urldecode($_POST['rsargs'][36]);
            $torax_otro = NM_utf8_urldecode($_POST['rsargs'][37]);
            $cardio_ruidos = NM_utf8_urldecode($_POST['rsargs'][38]);
            $cardio_auscultacion = NM_utf8_urldecode($_POST['rsargs'][39]);
            $cardio_otros = NM_utf8_urldecode($_POST['rsargs'][40]);
            $abdomen_inspeccion = NM_utf8_urldecode($_POST['rsargs'][41]);
            $abdomen_palpacion = NM_utf8_urldecode($_POST['rsargs'][42]);
            $abdomen_auscultacion = NM_utf8_urldecode($_POST['rsargs'][43]);
            $abdomen_otros = NM_utf8_urldecode($_POST['rsargs'][44]);
            $genitales_externos = NM_utf8_urldecode($_POST['rsargs'][45]);
            $genitales_tacto = NM_utf8_urldecode($_POST['rsargs'][46]);
            $genitales_otro = NM_utf8_urldecode($_POST['rsargs'][47]);
            $osteomus_articulaciones = NM_utf8_urldecode($_POST['rsargs'][48]);
            $osteomus_otro = NM_utf8_urldecode($_POST['rsargs'][49]);
            $piel_faneras = NM_utf8_urldecode($_POST['rsargs'][50]);
            $piel_otro = NM_utf8_urldecode($_POST['rsargs'][51]);
            $neuro_fuerza = NM_utf8_urldecode($_POST['rsargs'][52]);
            $neuro_sensibilidad = NM_utf8_urldecode($_POST['rsargs'][53]);
            $neuro_otro = NM_utf8_urldecode($_POST['rsargs'][54]);
            $extrem_inspeccion = NM_utf8_urldecode($_POST['rsargs'][55]);
            $extrem_deformidad = NM_utf8_urldecode($_POST['rsargs'][56]);
            $extrem_edemas = NM_utf8_urldecode($_POST['rsargs'][57]);
            $extrem_otros = NM_utf8_urldecode($_POST['rsargs'][58]);
            $otros_hallazgos = NM_utf8_urldecode($_POST['rsargs'][59]);
            $consulta = NM_utf8_urldecode($_POST['rsargs'][60]);
            $control = NM_utf8_urldecode($_POST['rsargs'][61]);
            $alturas_romberg = NM_utf8_urldecode($_POST['rsargs'][62]);
            $alturas_dedonariz = NM_utf8_urldecode($_POST['rsargs'][63]);
            $alturas_marchaciegas = NM_utf8_urldecode($_POST['rsargs'][64]);
            $alturas_escalones = NM_utf8_urldecode($_POST['rsargs'][65]);
            $alturas_observaciones = NM_utf8_urldecode($_POST['rsargs'][66]);
            $postura_simetria_homb = NM_utf8_urldecode($_POST['rsargs'][67]);
            $postura_simetria_cadera = NM_utf8_urldecode($_POST['rsargs'][68]);
            $postura_abdomen = NM_utf8_urldecode($_POST['rsargs'][69]);
            $postura_cabeza = NM_utf8_urldecode($_POST['rsargs'][70]);
            $postura_hombros = NM_utf8_urldecode($_POST['rsargs'][71]);
            $postura_miembrosinf = NM_utf8_urldecode($_POST['rsargs'][72]);
            $postura_miembrossup = NM_utf8_urldecode($_POST['rsargs'][73]);
            $postura_pelvis = NM_utf8_urldecode($_POST['rsargs'][74]);
            $postura_tronco = NM_utf8_urldecode($_POST['rsargs'][75]);
            $postura_otros = NM_utf8_urldecode($_POST['rsargs'][76]);
            $arcos_codo_ext_180 = NM_utf8_urldecode($_POST['rsargs'][77]);
            $arcos_codo_flex_145 = NM_utf8_urldecode($_POST['rsargs'][78]);
            $arcos_codo_prona_90 = NM_utf8_urldecode($_POST['rsargs'][79]);
            $arcos_codo_supina_90 = NM_utf8_urldecode($_POST['rsargs'][80]);
            $arcos_cuello_cervical_ext30 = NM_utf8_urldecode($_POST['rsargs'][81]);
            $arcos_cuello_cervical_inc30 = NM_utf8_urldecode($_POST['rsargs'][82]);
            $arcos_cuello_cervical_rot30 = NM_utf8_urldecode($_POST['rsargs'][83]);
            $arcos_dedos_mano_abduc_20 = NM_utf8_urldecode($_POST['rsargs'][84]);
            $arcos_dedos_mano_ext40 = NM_utf8_urldecode($_POST['rsargs'][85]);
            $arcos_dedos_mano_flex90 = NM_utf8_urldecode($_POST['rsargs'][86]);
            $arcos_hombro_abdu_180 = NM_utf8_urldecode($_POST['rsargs'][87]);
            $arcos_hombro_abdu_3045 = NM_utf8_urldecode($_POST['rsargs'][88]);
            $arcos_hombro_circundiccion360 = NM_utf8_urldecode($_POST['rsargs'][89]);
            $arcos_hombro_ext30 = NM_utf8_urldecode($_POST['rsargs'][90]);
            $arcos_hombro_flex180 = NM_utf8_urldecode($_POST['rsargs'][91]);
            $arcos_hombro_rota_ext90 = NM_utf8_urldecode($_POST['rsargs'][92]);
            $arcos_hombro_rota_int90 = NM_utf8_urldecode($_POST['rsargs'][93]);
            $arcos_muneca_desv_ext45 = NM_utf8_urldecode($_POST['rsargs'][94]);
            $arcos_muneca_desv_int15 = NM_utf8_urldecode($_POST['rsargs'][95]);
            $arcos_muneca_flex_dors_80 = NM_utf8_urldecode($_POST['rsargs'][96]);
            $arcos_muneca_flex_pal_85 = NM_utf8_urldecode($_POST['rsargs'][97]);
            $miemsup_finkel_d = NM_utf8_urldecode($_POST['rsargs'][98]);
            $miemsup_finkel_i = NM_utf8_urldecode($_POST['rsargs'][99]);
            $miemsup_tinel_d = NM_utf8_urldecode($_POST['rsargs'][100]);
            $miemsup__tinel_i = NM_utf8_urldecode($_POST['rsargs'][101]);
            $miemsup_phalen_d = NM_utf8_urldecode($_POST['rsargs'][102]);
            $miemsup_phalen_i = NM_utf8_urldecode($_POST['rsargs'][103]);
            $miemsup_pinz_der = NM_utf8_urldecode($_POST['rsargs'][104]);
            $miemsup_pinz_izq = NM_utf8_urldecode($_POST['rsargs'][105]);
            $miemsup_epicon_d = NM_utf8_urldecode($_POST['rsargs'][106]);
            $miemsup_epicon_i = NM_utf8_urldecode($_POST['rsargs'][107]);
            $miemsup_otro = NM_utf8_urldecode($_POST['rsargs'][108]);
            $mieminf_lassegue_d = NM_utf8_urldecode($_POST['rsargs'][109]);
            $miemsup_lassegue_i = NM_utf8_urldecode($_POST['rsargs'][110]);
            $miemsup_pulsos_per = NM_utf8_urldecode($_POST['rsargs'][111]);
            $miemsup_otros = NM_utf8_urldecode($_POST['rsargs'][112]);
            $columna_cifosis_dorsal = NM_utf8_urldecode($_POST['rsargs'][113]);
            $columna_espalda_plana = NM_utf8_urldecode($_POST['rsargs'][114]);
            $columna_lordosis_cervical = NM_utf8_urldecode($_POST['rsargs'][115]);
            $columna_lordosis_lumbar = NM_utf8_urldecode($_POST['rsargs'][116]);
            $columna_rectificacion = NM_utf8_urldecode($_POST['rsargs'][117]);
            $columna_rotoescoliosis = NM_utf8_urldecode($_POST['rsargs'][118]);
            $columna_prueba_schrober = NM_utf8_urldecode($_POST['rsargs'][119]);
            $columna_alineacion = NM_utf8_urldecode($_POST['rsargs'][120]);
            $columna_testwells = NM_utf8_urldecode($_POST['rsargs'][121]);
            $columna_flex_lateral = NM_utf8_urldecode($_POST['rsargs'][122]);
            $columna_rotacion = NM_utf8_urldecode($_POST['rsargs'][123]);
            $columna_dolor = NM_utf8_urldecode($_POST['rsargs'][124]);
            $columna_masas = NM_utf8_urldecode($_POST['rsargs'][125]);
            $columna_otros = NM_utf8_urldecode($_POST['rsargs'][126]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][127]);
            $nmgp_url_saida = NM_utf8_urldecode($_POST['rsargs'][128]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][129]);
            $nmgp_ancora = NM_utf8_urldecode($_POST['rsargs'][130]);
            $nmgp_num_form = NM_utf8_urldecode($_POST['rsargs'][131]);
            $nmgp_parms = NM_utf8_urldecode($_POST['rsargs'][132]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][133]);
            $csrf_token = NM_utf8_urldecode($_POST['rsargs'][134]);
        }
        if ('ajax_gs_form_examen_fisico_mob_navigate_form' == $_POST['rs'])
        {
            $id_examenfisico = NM_utf8_urldecode($_POST['rsargs'][0]);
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
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['lig_edit_lookup']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['lig_edit_lookup']     = false;
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['lig_edit_lookup_cb']  = '';
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['lig_edit_lookup_row'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_call']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_call'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_proc']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_proc'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_insert']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_insert'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_update']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_update'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_delete']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_delete'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_btn_nav']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_form_btn_nav'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_grid_edit']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_grid_edit'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_grid_edit_link']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_grid_edit_link'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_qtd_reg']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_qtd_reg'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_tp_pag']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_liga_tp_pag'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_modal']))
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_modal'] = isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'];
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_proc'])
    {
        return;
    }
    if (isset($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_parms']))
    { 
        $tmp_nmgp_parms = '';
        if (isset($nmgp_parms) && '' != $nmgp_parms)
        {
            $tmp_nmgp_parms = $nmgp_parms . '?@?';
        }
        $nmgp_parms = $tmp_nmgp_parms . $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_parms'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_parms']);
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
               nm_limpa_str_gs_form_examen_fisico_mob($cadapar[1]);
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
        if (isset($nom_paciente)) 
        {
            $_SESSION['nom_paciente'] = $nom_paciente;
        }
        if (isset($var_paciente)) 
        {
            $_SESSION['var_paciente'] = $var_paciente;
        }
    } 
    elseif (isset($script_case_init) && !empty($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['parms']))
    {
        if (!isset($nmgp_opcao) || ($nmgp_opcao != "incluir" && $nmgp_opcao != "novo" && $nmgp_opcao != "recarga" && $nmgp_opcao != "muda_form"))
        {
            $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['parms']);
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
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu']))
    {
        $salva_iframe = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu']);
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe']))
    {
        $salva_run = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'];
        unset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "gs_form_examen_fisico_mob";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'gs_form_examen_fisico_mob' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu']  = true;
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['mostra_cab']   = "S";
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe']   = "N";
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'] = "";
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe']  = $salva_run;
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['iframe_menu'] = $salva_iframe;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['db_changed']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['db_changed'] = false;
    }
    if (isset($_GET['nmgp_outra_jan']) && 'true' == $_GET['nmgp_outra_jan'] && isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'])
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['db_changed'] = false;
    }

    if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'gs_form_examen_fisico_mob')
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'] = true;
         unset($_SESSION['scriptcase']['sc_outra_jan']);
    }
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        if (isset($nmgp_url_saida) && $nmgp_url_saida == "modal")
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_modal'] = true;
            $nm_url_saida = "gs_form_examen_fisico_mob_fim.php"; 
        }
        $nm_apl_dependente = 0;
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'] = true;
    }
    if (!isset($nm_apl_dependente)) {
        $nm_apl_dependente = 0;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['initialize']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['initialize'] = true;
    }
    elseif (!isset($_SERVER['HTTP_REFERER']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['initialize'] = false;
    }
    elseif (false === strpos($_SERVER['HTTP_REFERER'], '/gs_form_examen_fisico/'))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['initialize'] = true;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['initialize'] = false;
    }

    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['first_time']))
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['first_time'] = false;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['first_time'] = true;
    }

    $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['menu_desenv'] = false;   
    if (!defined("SC_ERROR_HANDLER"))
    {
        define("SC_ERROR_HANDLER", 1);
    }
    include_once(dirname(__FILE__) . "/gs_form_examen_fisico_mob_erro.php");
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
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['opcao'] = $nmgp_opcao ; 
        }
        if (isset($_POST["var_consulta"])) 
        {
            $_SESSION['var_consulta'] = $_POST["var_consulta"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['var_consulta']);
        }
        if (isset($_GET["var_consulta"])) 
        {
            $_SESSION['var_consulta'] = $_GET["var_consulta"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['var_consulta']);
        }
        if (isset($_POST["var_control"])) 
        {
            $_SESSION['var_control'] = $_POST["var_control"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['var_control']);
        }
        if (isset($_GET["var_control"])) 
        {
            $_SESSION['var_control'] = $_GET["var_control"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['var_control']);
        }
        if (isset($_POST["nom_paciente"])) 
        {
            $_SESSION['nom_paciente'] = $_POST["nom_paciente"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['nom_paciente']);
        }
        if (isset($_GET["nom_paciente"])) 
        {
            $_SESSION['nom_paciente'] = $_GET["nom_paciente"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['nom_paciente']);
        }
        if (isset($_POST["var_paciente"])) 
        {
            $_SESSION['var_paciente'] = $_POST["var_paciente"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['var_paciente']);
        }
        if (isset($_GET["var_paciente"])) 
        {
            $_SESSION['var_paciente'] = $_GET["var_paciente"];
            nm_limpa_str_gs_form_examen_fisico_mob($_SESSION['var_paciente']);
        }
        if (!empty($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_redirect_apl']))
        {
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_redirect_apl']; 
            $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_redirect_tp']; 
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_redirect_apl'] = "";
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_redirect_tp'] = "";
            $nm_url_saida = "gs_form_examen_fisico_mob_fim.php"; 
        }
        elseif (isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'] == 'true')
        {
               $nm_url_saida = "gs_form_examen_fisico_mob_fim.php"; 
        }
        elseif ($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "R")
        {
           $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
           $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida); 
            $nm_saida_global = $nm_url_saida;
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'] = $nmgp_url_saida ; 
            } 
            if (!empty($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'])) 
            {
                $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'] . "?script_case_init=" . $script_case_init;  
                $nm_apl_dependente = 1 ; 
                $nm_saida_global = $nm_url_saida;
            } 
            if ($nm_apl_dependente != 1) 
            { 
                $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] = "N"; 
            } 
            if ($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "R" && (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_call']) || !$_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['embutida_call']))
            { 
                $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
                $nm_url_saida = "gs_form_examen_fisico_mob_fim.php"; 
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
        if (empty($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_tp']) && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "R")
        {
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_php'] = $nm_url_saida;
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_apl'] = $nm_saida_global;
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_ss']  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_dep'] = $nm_apl_dependente;
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_tp']  = (isset($_SESSION['scriptcase']['sc_tp_saida'])) ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
        }
        $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_php'];
        $nm_saida_global = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_php'];
        $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_dep'];
        if ($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "R" && !empty($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_ss'])) 
        { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_ss'];
            $_SESSION['scriptcase']['sc_tp_saida']  = $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['volta_tp'];
        } 
        if ($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] == "R") 
        { 
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['retorno_edit'] = $nmgp_url_saida . "?script_case_init=" . $script_case_init; 
            } 
        } 
        if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['run_iframe'] != "R") 
        { 
            $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['menu_desenv'] = true;   
        } 
    }
    if (isset($nmgp_redir)) 
    { 
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['redir'] = $nmgp_redir;   
    } 
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'] = true;
         if ($nmgp_url_saida == "modal")
         {
             $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_modal'] = true;
             $nm_url_saida = "gs_form_examen_fisico_mob_fim.php"; 
         }
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['gs_form_examen_fisico_mob']['sc_outra_jan'])
    {
        $nm_apl_dependente = 0;
    }
    $GLOBALS["NM_ERRO_IBASE"] = 0;  
    $inicial_gs_form_examen_fisico_mob = new gs_form_examen_fisico_mob_edit();
    $inicial_gs_form_examen_fisico_mob->inicializa();

    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['select_html'] = array();
    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['select_html']['typ_lateralidad_dominante'] = " onClick=\"\" ";
    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['select_html']['alturas_romberg'] = " onClick=\"\" ";
    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['select_html']['alturas_dedonariz'] = " onClick=\"\" ";
    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['select_html']['alturas_marchaciegas'] = " onClick=\"\" ";
    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['select_html']['alturas_escalones'] = " onClick=\"\" ";

    if (!defined('SC_SAJAX_LOADED'))
    {
        include_once(dirname(__FILE__) . '/gs_form_examen_fisico_mob_sajax.php');
        define('SC_SAJAX_LOADED', 'YES');
    }
    if (!class_exists('Services_JSON'))
    {
        include_once(dirname(__FILE__) . '/gs_form_examen_fisico_mob_json.php');
    }
    $sajax_request_type = "POST";
    sajax_init();
    //$sajax_debug_mode = 1;
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_sv_temperatura");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_id_examenfisico");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_typ_peso");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_typ_talla");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_typ_imc");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cabeza_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_ojos_escleras");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_ojos_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_oidos_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_nariz_tabique");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_nariz_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_boca_dentadura");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_boca_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cuello_masas");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cuello_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_torax_expansion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_torax_ganglios");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_torax_mamas");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_torax_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_cardio_otros");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_abdomen_otros");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_genitales_externos");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_genitales_tacto");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_genitales_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_osteomus_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_piel_faneras");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_piel_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_neuro_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_extrem_edemas");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_extrem_otros");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_consulta");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_control");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_alturas_romberg");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_alturas_escalones");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_abdomen");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_cabeza");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_hombros");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_pelvis");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_tronco");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_postura_otros");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_otro");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_miemsup_otros");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_alineacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_testwells");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_rotacion");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_dolor");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_masas");
    sajax_export("ajax_gs_form_examen_fisico_mob_validate_columna_otros");
    sajax_export("ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange");
    sajax_export("ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange");
    sajax_export("ajax_gs_form_examen_fisico_mob_submit_form");
    sajax_export("ajax_gs_form_examen_fisico_mob_navigate_form");
    sajax_handle_client_request();

    $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
//
    function nm_limpa_str_gs_form_examen_fisico_mob(&$str)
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

    function ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica($sv_presion_sistolica, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_sv_presion_sistolica';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'sv_presion_sistolica' => NM_utf8_urldecode($sv_presion_sistolica),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_sv_presion_sistolica

    function ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica($sv_presion_diastolica, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_sv_presion_diastolica';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'sv_presion_diastolica' => NM_utf8_urldecode($sv_presion_diastolica),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_sv_presion_diastolica

    function ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria($sv_frec_respiratoria, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_sv_frec_respiratoria';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'sv_frec_respiratoria' => NM_utf8_urldecode($sv_frec_respiratoria),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_sv_frec_respiratoria

    function ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca($sv_frec_cardiaca, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_sv_frec_cardiaca';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'sv_frec_cardiaca' => NM_utf8_urldecode($sv_frec_cardiaca),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_sv_frec_cardiaca

    function ajax_gs_form_examen_fisico_mob_validate_sv_temperatura($sv_temperatura, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_sv_temperatura';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'sv_temperatura' => NM_utf8_urldecode($sv_temperatura),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_sv_temperatura

    function ajax_gs_form_examen_fisico_mob_validate_id_examenfisico($id_examenfisico, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_id_examenfisico';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'id_examenfisico' => NM_utf8_urldecode($id_examenfisico),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_id_examenfisico

    function ajax_gs_form_examen_fisico_mob_validate_typ_peso($typ_peso, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_typ_peso';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_peso' => NM_utf8_urldecode($typ_peso),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_typ_peso

    function ajax_gs_form_examen_fisico_mob_validate_typ_talla($typ_talla, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_typ_talla';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_talla' => NM_utf8_urldecode($typ_talla),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_typ_talla

    function ajax_gs_form_examen_fisico_mob_validate_typ_imc($typ_imc, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_typ_imc';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_imc' => NM_utf8_urldecode($typ_imc),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_typ_imc

    function ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal($typ_perimetro_abdominal, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_typ_perimetro_abdominal';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_perimetro_abdominal' => NM_utf8_urldecode($typ_perimetro_abdominal),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_typ_perimetro_abdominal

    function ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion($typ_interpretacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_typ_interpretacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_interpretacion' => NM_utf8_urldecode($typ_interpretacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_typ_interpretacion

    function ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante($typ_lateralidad_dominante, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_typ_lateralidad_dominante';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_lateralidad_dominante' => NM_utf8_urldecode($typ_lateralidad_dominante),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_typ_lateralidad_dominante

    function ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo($cabeza_cuero_cabelludo, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cabeza_cuero_cabelludo';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cabeza_cuero_cabelludo' => NM_utf8_urldecode($cabeza_cuero_cabelludo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cabeza_cuero_cabelludo

    function ajax_gs_form_examen_fisico_mob_validate_cabeza_otro($cabeza_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cabeza_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cabeza_otro' => NM_utf8_urldecode($cabeza_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cabeza_otro

    function ajax_gs_form_examen_fisico_mob_validate_ojos_escleras($ojos_escleras, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_ojos_escleras';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'ojos_escleras' => NM_utf8_urldecode($ojos_escleras),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_ojos_escleras

    function ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo($ojos_estrabismo, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_ojos_estrabismo';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'ojos_estrabismo' => NM_utf8_urldecode($ojos_estrabismo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_ojos_estrabismo

    function ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia($ojos_hiperemia, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_ojos_hiperemia';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'ojos_hiperemia' => NM_utf8_urldecode($ojos_hiperemia),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_ojos_hiperemia

    function ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas($ojos_pupilas, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_ojos_pupilas';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'ojos_pupilas' => NM_utf8_urldecode($ojos_pupilas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_ojos_pupilas

    function ajax_gs_form_examen_fisico_mob_validate_ojos_otro($ojos_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_ojos_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'ojos_otro' => NM_utf8_urldecode($ojos_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_ojos_otro

    function ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo($oidos_exam_externo, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_oidos_exam_externo';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'oidos_exam_externo' => NM_utf8_urldecode($oidos_exam_externo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_oidos_exam_externo

    function ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos($oidos_timpanos, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_oidos_timpanos';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'oidos_timpanos' => NM_utf8_urldecode($oidos_timpanos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_oidos_timpanos

    function ajax_gs_form_examen_fisico_mob_validate_oidos_otro($oidos_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_oidos_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'oidos_otro' => NM_utf8_urldecode($oidos_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_oidos_otro

    function ajax_gs_form_examen_fisico_mob_validate_nariz_tabique($nariz_tabique, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_nariz_tabique';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'nariz_tabique' => NM_utf8_urldecode($nariz_tabique),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_nariz_tabique

    function ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea($nariz_rinorrea, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_nariz_rinorrea';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'nariz_rinorrea' => NM_utf8_urldecode($nariz_rinorrea),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_nariz_rinorrea

    function ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado($nariz_sangrado, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_nariz_sangrado';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'nariz_sangrado' => NM_utf8_urldecode($nariz_sangrado),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_nariz_sangrado

    function ajax_gs_form_examen_fisico_mob_validate_nariz_otro($nariz_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_nariz_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'nariz_otro' => NM_utf8_urldecode($nariz_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_nariz_otro

    function ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral($boca_mucosa_oral, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_boca_mucosa_oral';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'boca_mucosa_oral' => NM_utf8_urldecode($boca_mucosa_oral),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_boca_mucosa_oral

    function ajax_gs_form_examen_fisico_mob_validate_boca_dentadura($boca_dentadura, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_boca_dentadura';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'boca_dentadura' => NM_utf8_urldecode($boca_dentadura),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_boca_dentadura

    function ajax_gs_form_examen_fisico_mob_validate_boca_otro($boca_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_boca_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'boca_otro' => NM_utf8_urldecode($boca_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_boca_otro

    function ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad($cuello_movilidad, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cuello_movilidad';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cuello_movilidad' => NM_utf8_urldecode($cuello_movilidad),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cuello_movilidad

    function ajax_gs_form_examen_fisico_mob_validate_cuello_masas($cuello_masas, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cuello_masas';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cuello_masas' => NM_utf8_urldecode($cuello_masas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cuello_masas

    function ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias($cuello_adenopatias, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cuello_adenopatias';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cuello_adenopatias' => NM_utf8_urldecode($cuello_adenopatias),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cuello_adenopatias

    function ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular($cuello_ing_yugular, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cuello_ing_yugular';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cuello_ing_yugular' => NM_utf8_urldecode($cuello_ing_yugular),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cuello_ing_yugular

    function ajax_gs_form_examen_fisico_mob_validate_cuello_otro($cuello_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cuello_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cuello_otro' => NM_utf8_urldecode($cuello_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cuello_otro

    function ajax_gs_form_examen_fisico_mob_validate_torax_expansion($torax_expansion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_torax_expansion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'torax_expansion' => NM_utf8_urldecode($torax_expansion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_torax_expansion

    function ajax_gs_form_examen_fisico_mob_validate_torax_ganglios($torax_ganglios, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_torax_ganglios';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'torax_ganglios' => NM_utf8_urldecode($torax_ganglios),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_torax_ganglios

    function ajax_gs_form_examen_fisico_mob_validate_torax_mamas($torax_mamas, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_torax_mamas';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'torax_mamas' => NM_utf8_urldecode($torax_mamas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_torax_mamas

    function ajax_gs_form_examen_fisico_mob_validate_torax_otro($torax_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_torax_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'torax_otro' => NM_utf8_urldecode($torax_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_torax_otro

    function ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos($cardio_ruidos, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cardio_ruidos';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cardio_ruidos' => NM_utf8_urldecode($cardio_ruidos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cardio_ruidos

    function ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion($cardio_auscultacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cardio_auscultacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cardio_auscultacion' => NM_utf8_urldecode($cardio_auscultacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cardio_auscultacion

    function ajax_gs_form_examen_fisico_mob_validate_cardio_otros($cardio_otros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_cardio_otros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'cardio_otros' => NM_utf8_urldecode($cardio_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_cardio_otros

    function ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion($abdomen_inspeccion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_abdomen_inspeccion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'abdomen_inspeccion' => NM_utf8_urldecode($abdomen_inspeccion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_abdomen_inspeccion

    function ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion($abdomen_palpacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_abdomen_palpacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'abdomen_palpacion' => NM_utf8_urldecode($abdomen_palpacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_abdomen_palpacion

    function ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion($abdomen_auscultacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_abdomen_auscultacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'abdomen_auscultacion' => NM_utf8_urldecode($abdomen_auscultacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_abdomen_auscultacion

    function ajax_gs_form_examen_fisico_mob_validate_abdomen_otros($abdomen_otros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_abdomen_otros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'abdomen_otros' => NM_utf8_urldecode($abdomen_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_abdomen_otros

    function ajax_gs_form_examen_fisico_mob_validate_genitales_externos($genitales_externos, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_genitales_externos';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'genitales_externos' => NM_utf8_urldecode($genitales_externos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_genitales_externos

    function ajax_gs_form_examen_fisico_mob_validate_genitales_tacto($genitales_tacto, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_genitales_tacto';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'genitales_tacto' => NM_utf8_urldecode($genitales_tacto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_genitales_tacto

    function ajax_gs_form_examen_fisico_mob_validate_genitales_otro($genitales_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_genitales_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'genitales_otro' => NM_utf8_urldecode($genitales_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_genitales_otro

    function ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones($osteomus_articulaciones, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_osteomus_articulaciones';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'osteomus_articulaciones' => NM_utf8_urldecode($osteomus_articulaciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_osteomus_articulaciones

    function ajax_gs_form_examen_fisico_mob_validate_osteomus_otro($osteomus_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_osteomus_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'osteomus_otro' => NM_utf8_urldecode($osteomus_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_osteomus_otro

    function ajax_gs_form_examen_fisico_mob_validate_piel_faneras($piel_faneras, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_piel_faneras';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'piel_faneras' => NM_utf8_urldecode($piel_faneras),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_piel_faneras

    function ajax_gs_form_examen_fisico_mob_validate_piel_otro($piel_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_piel_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'piel_otro' => NM_utf8_urldecode($piel_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_piel_otro

    function ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza($neuro_fuerza, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_neuro_fuerza';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'neuro_fuerza' => NM_utf8_urldecode($neuro_fuerza),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_neuro_fuerza

    function ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad($neuro_sensibilidad, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_neuro_sensibilidad';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'neuro_sensibilidad' => NM_utf8_urldecode($neuro_sensibilidad),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_neuro_sensibilidad

    function ajax_gs_form_examen_fisico_mob_validate_neuro_otro($neuro_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_neuro_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'neuro_otro' => NM_utf8_urldecode($neuro_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_neuro_otro

    function ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion($extrem_inspeccion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_extrem_inspeccion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'extrem_inspeccion' => NM_utf8_urldecode($extrem_inspeccion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_extrem_inspeccion

    function ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad($extrem_deformidad, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_extrem_deformidad';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'extrem_deformidad' => NM_utf8_urldecode($extrem_deformidad),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_extrem_deformidad

    function ajax_gs_form_examen_fisico_mob_validate_extrem_edemas($extrem_edemas, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_extrem_edemas';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'extrem_edemas' => NM_utf8_urldecode($extrem_edemas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_extrem_edemas

    function ajax_gs_form_examen_fisico_mob_validate_extrem_otros($extrem_otros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_extrem_otros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'extrem_otros' => NM_utf8_urldecode($extrem_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_extrem_otros

    function ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos($otros_hallazgos, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_otros_hallazgos';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'otros_hallazgos' => NM_utf8_urldecode($otros_hallazgos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_otros_hallazgos

    function ajax_gs_form_examen_fisico_mob_validate_consulta($consulta, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_consulta';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'consulta' => NM_utf8_urldecode($consulta),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_consulta

    function ajax_gs_form_examen_fisico_mob_validate_control($control, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_control';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'control' => NM_utf8_urldecode($control),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_control

    function ajax_gs_form_examen_fisico_mob_validate_alturas_romberg($alturas_romberg, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_alturas_romberg';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'alturas_romberg' => NM_utf8_urldecode($alturas_romberg),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_alturas_romberg

    function ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz($alturas_dedonariz, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_alturas_dedonariz';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'alturas_dedonariz' => NM_utf8_urldecode($alturas_dedonariz),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_alturas_dedonariz

    function ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas($alturas_marchaciegas, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_alturas_marchaciegas';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'alturas_marchaciegas' => NM_utf8_urldecode($alturas_marchaciegas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_alturas_marchaciegas

    function ajax_gs_form_examen_fisico_mob_validate_alturas_escalones($alturas_escalones, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_alturas_escalones';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'alturas_escalones' => NM_utf8_urldecode($alturas_escalones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_alturas_escalones

    function ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones($alturas_observaciones, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_alturas_observaciones';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'alturas_observaciones' => NM_utf8_urldecode($alturas_observaciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_alturas_observaciones

    function ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb($postura_simetria_homb, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_simetria_homb';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_simetria_homb' => NM_utf8_urldecode($postura_simetria_homb),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_simetria_homb

    function ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera($postura_simetria_cadera, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_simetria_cadera';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_simetria_cadera' => NM_utf8_urldecode($postura_simetria_cadera),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_simetria_cadera

    function ajax_gs_form_examen_fisico_mob_validate_postura_abdomen($postura_abdomen, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_abdomen';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_abdomen' => NM_utf8_urldecode($postura_abdomen),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_abdomen

    function ajax_gs_form_examen_fisico_mob_validate_postura_cabeza($postura_cabeza, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_cabeza';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_cabeza' => NM_utf8_urldecode($postura_cabeza),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_cabeza

    function ajax_gs_form_examen_fisico_mob_validate_postura_hombros($postura_hombros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_hombros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_hombros' => NM_utf8_urldecode($postura_hombros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_hombros

    function ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf($postura_miembrosinf, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_miembrosinf';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_miembrosinf' => NM_utf8_urldecode($postura_miembrosinf),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_miembrosinf

    function ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup($postura_miembrossup, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_miembrossup';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_miembrossup' => NM_utf8_urldecode($postura_miembrossup),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_miembrossup

    function ajax_gs_form_examen_fisico_mob_validate_postura_pelvis($postura_pelvis, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_pelvis';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_pelvis' => NM_utf8_urldecode($postura_pelvis),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_pelvis

    function ajax_gs_form_examen_fisico_mob_validate_postura_tronco($postura_tronco, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_tronco';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_tronco' => NM_utf8_urldecode($postura_tronco),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_tronco

    function ajax_gs_form_examen_fisico_mob_validate_postura_otros($postura_otros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_postura_otros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'postura_otros' => NM_utf8_urldecode($postura_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_postura_otros

    function ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180($arcos_codo_ext_180, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_codo_ext_180';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_codo_ext_180' => NM_utf8_urldecode($arcos_codo_ext_180),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_codo_ext_180

    function ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145($arcos_codo_flex_145, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_codo_flex_145';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_codo_flex_145' => NM_utf8_urldecode($arcos_codo_flex_145),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_codo_flex_145

    function ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90($arcos_codo_prona_90, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_codo_prona_90';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_codo_prona_90' => NM_utf8_urldecode($arcos_codo_prona_90),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_codo_prona_90

    function ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90($arcos_codo_supina_90, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_codo_supina_90';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_codo_supina_90' => NM_utf8_urldecode($arcos_codo_supina_90),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_codo_supina_90

    function ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30($arcos_cuello_cervical_ext30, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_cuello_cervical_ext30';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_cuello_cervical_ext30' => NM_utf8_urldecode($arcos_cuello_cervical_ext30),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_cuello_cervical_ext30

    function ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30($arcos_cuello_cervical_inc30, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_cuello_cervical_inc30';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_cuello_cervical_inc30' => NM_utf8_urldecode($arcos_cuello_cervical_inc30),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_cuello_cervical_inc30

    function ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30($arcos_cuello_cervical_rot30, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_cuello_cervical_rot30';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_cuello_cervical_rot30' => NM_utf8_urldecode($arcos_cuello_cervical_rot30),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_cuello_cervical_rot30

    function ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20($arcos_dedos_mano_abduc_20, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_dedos_mano_abduc_20';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_dedos_mano_abduc_20' => NM_utf8_urldecode($arcos_dedos_mano_abduc_20),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_dedos_mano_abduc_20

    function ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40($arcos_dedos_mano_ext40, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_dedos_mano_ext40';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_dedos_mano_ext40' => NM_utf8_urldecode($arcos_dedos_mano_ext40),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_dedos_mano_ext40

    function ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90($arcos_dedos_mano_flex90, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_dedos_mano_flex90';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_dedos_mano_flex90' => NM_utf8_urldecode($arcos_dedos_mano_flex90),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_dedos_mano_flex90

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180($arcos_hombro_abdu_180, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_abdu_180';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_abdu_180' => NM_utf8_urldecode($arcos_hombro_abdu_180),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_abdu_180

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045($arcos_hombro_abdu_3045, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_abdu_3045';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_abdu_3045' => NM_utf8_urldecode($arcos_hombro_abdu_3045),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_abdu_3045

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360($arcos_hombro_circundiccion360, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_circundiccion360';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_circundiccion360' => NM_utf8_urldecode($arcos_hombro_circundiccion360),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_circundiccion360

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30($arcos_hombro_ext30, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_ext30';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_ext30' => NM_utf8_urldecode($arcos_hombro_ext30),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_ext30

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180($arcos_hombro_flex180, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_flex180';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_flex180' => NM_utf8_urldecode($arcos_hombro_flex180),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_flex180

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90($arcos_hombro_rota_ext90, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_rota_ext90';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_rota_ext90' => NM_utf8_urldecode($arcos_hombro_rota_ext90),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_rota_ext90

    function ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90($arcos_hombro_rota_int90, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_hombro_rota_int90';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_hombro_rota_int90' => NM_utf8_urldecode($arcos_hombro_rota_int90),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_hombro_rota_int90

    function ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45($arcos_muneca_desv_ext45, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_muneca_desv_ext45';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_muneca_desv_ext45' => NM_utf8_urldecode($arcos_muneca_desv_ext45),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_muneca_desv_ext45

    function ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15($arcos_muneca_desv_int15, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_muneca_desv_int15';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_muneca_desv_int15' => NM_utf8_urldecode($arcos_muneca_desv_int15),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_muneca_desv_int15

    function ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80($arcos_muneca_flex_dors_80, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_muneca_flex_dors_80';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_muneca_flex_dors_80' => NM_utf8_urldecode($arcos_muneca_flex_dors_80),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_muneca_flex_dors_80

    function ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85($arcos_muneca_flex_pal_85, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_arcos_muneca_flex_pal_85';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'arcos_muneca_flex_pal_85' => NM_utf8_urldecode($arcos_muneca_flex_pal_85),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_arcos_muneca_flex_pal_85

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d($miemsup_finkel_d, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_finkel_d';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_finkel_d' => NM_utf8_urldecode($miemsup_finkel_d),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_finkel_d

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i($miemsup_finkel_i, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_finkel_i';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_finkel_i' => NM_utf8_urldecode($miemsup_finkel_i),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_finkel_i

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d($miemsup_tinel_d, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_tinel_d';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_tinel_d' => NM_utf8_urldecode($miemsup_tinel_d),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_tinel_d

    function ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i($miemsup__tinel_i, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup__tinel_i';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup__tinel_i' => NM_utf8_urldecode($miemsup__tinel_i),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup__tinel_i

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d($miemsup_phalen_d, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_phalen_d';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_phalen_d' => NM_utf8_urldecode($miemsup_phalen_d),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_phalen_d

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i($miemsup_phalen_i, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_phalen_i';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_phalen_i' => NM_utf8_urldecode($miemsup_phalen_i),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_phalen_i

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der($miemsup_pinz_der, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_pinz_der';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_pinz_der' => NM_utf8_urldecode($miemsup_pinz_der),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_pinz_der

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq($miemsup_pinz_izq, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_pinz_izq';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_pinz_izq' => NM_utf8_urldecode($miemsup_pinz_izq),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_pinz_izq

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d($miemsup_epicon_d, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_epicon_d';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_epicon_d' => NM_utf8_urldecode($miemsup_epicon_d),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_epicon_d

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i($miemsup_epicon_i, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_epicon_i';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_epicon_i' => NM_utf8_urldecode($miemsup_epicon_i),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_epicon_i

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_otro($miemsup_otro, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_otro';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_otro' => NM_utf8_urldecode($miemsup_otro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_otro

    function ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d($mieminf_lassegue_d, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_mieminf_lassegue_d';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'mieminf_lassegue_d' => NM_utf8_urldecode($mieminf_lassegue_d),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_mieminf_lassegue_d

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i($miemsup_lassegue_i, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_lassegue_i';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_lassegue_i' => NM_utf8_urldecode($miemsup_lassegue_i),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_lassegue_i

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per($miemsup_pulsos_per, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_pulsos_per';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_pulsos_per' => NM_utf8_urldecode($miemsup_pulsos_per),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_pulsos_per

    function ajax_gs_form_examen_fisico_mob_validate_miemsup_otros($miemsup_otros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_miemsup_otros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'miemsup_otros' => NM_utf8_urldecode($miemsup_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_miemsup_otros

    function ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal($columna_cifosis_dorsal, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_cifosis_dorsal';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_cifosis_dorsal' => NM_utf8_urldecode($columna_cifosis_dorsal),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_cifosis_dorsal

    function ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana($columna_espalda_plana, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_espalda_plana';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_espalda_plana' => NM_utf8_urldecode($columna_espalda_plana),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_espalda_plana

    function ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical($columna_lordosis_cervical, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_lordosis_cervical';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_lordosis_cervical' => NM_utf8_urldecode($columna_lordosis_cervical),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_lordosis_cervical

    function ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar($columna_lordosis_lumbar, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_lordosis_lumbar';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_lordosis_lumbar' => NM_utf8_urldecode($columna_lordosis_lumbar),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_lordosis_lumbar

    function ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion($columna_rectificacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_rectificacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_rectificacion' => NM_utf8_urldecode($columna_rectificacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_rectificacion

    function ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis($columna_rotoescoliosis, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_rotoescoliosis';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_rotoescoliosis' => NM_utf8_urldecode($columna_rotoescoliosis),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_rotoescoliosis

    function ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober($columna_prueba_schrober, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_prueba_schrober';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_prueba_schrober' => NM_utf8_urldecode($columna_prueba_schrober),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_prueba_schrober

    function ajax_gs_form_examen_fisico_mob_validate_columna_alineacion($columna_alineacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_alineacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_alineacion' => NM_utf8_urldecode($columna_alineacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_alineacion

    function ajax_gs_form_examen_fisico_mob_validate_columna_testwells($columna_testwells, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_testwells';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_testwells' => NM_utf8_urldecode($columna_testwells),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_testwells

    function ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral($columna_flex_lateral, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_flex_lateral';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_flex_lateral' => NM_utf8_urldecode($columna_flex_lateral),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_flex_lateral

    function ajax_gs_form_examen_fisico_mob_validate_columna_rotacion($columna_rotacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_rotacion';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_rotacion' => NM_utf8_urldecode($columna_rotacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_rotacion

    function ajax_gs_form_examen_fisico_mob_validate_columna_dolor($columna_dolor, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_dolor';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_dolor' => NM_utf8_urldecode($columna_dolor),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_dolor

    function ajax_gs_form_examen_fisico_mob_validate_columna_masas($columna_masas, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_masas';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_masas' => NM_utf8_urldecode($columna_masas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_masas

    function ajax_gs_form_examen_fisico_mob_validate_columna_otros($columna_otros, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'validate_columna_otros';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'columna_otros' => NM_utf8_urldecode($columna_otros),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_validate_columna_otros

    function ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange($typ_talla, $typ_peso, $typ_imc, $typ_interpretacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'event_typ_peso_onchange';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_talla' => NM_utf8_urldecode($typ_talla),
                  'typ_peso' => NM_utf8_urldecode($typ_peso),
                  'typ_imc' => NM_utf8_urldecode($typ_imc),
                  'typ_interpretacion' => NM_utf8_urldecode($typ_interpretacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_event_typ_peso_onchange

    function ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange($typ_talla, $typ_peso, $typ_imc, $typ_interpretacion, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'event_typ_talla_onchange';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'typ_talla' => NM_utf8_urldecode($typ_talla),
                  'typ_peso' => NM_utf8_urldecode($typ_peso),
                  'typ_imc' => NM_utf8_urldecode($typ_imc),
                  'typ_interpretacion' => NM_utf8_urldecode($typ_interpretacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_event_typ_talla_onchange

    function ajax_gs_form_examen_fisico_mob_submit_form($sv_presion_sistolica, $sv_presion_diastolica, $sv_frec_respiratoria, $sv_frec_cardiaca, $sv_temperatura, $id_examenfisico, $typ_peso, $typ_talla, $typ_imc, $typ_perimetro_abdominal, $typ_interpretacion, $typ_lateralidad_dominante, $cabeza_cuero_cabelludo, $cabeza_otro, $ojos_escleras, $ojos_estrabismo, $ojos_hiperemia, $ojos_pupilas, $ojos_otro, $oidos_exam_externo, $oidos_timpanos, $oidos_otro, $nariz_tabique, $nariz_rinorrea, $nariz_sangrado, $nariz_otro, $boca_mucosa_oral, $boca_dentadura, $boca_otro, $cuello_movilidad, $cuello_masas, $cuello_adenopatias, $cuello_ing_yugular, $cuello_otro, $torax_expansion, $torax_ganglios, $torax_mamas, $torax_otro, $cardio_ruidos, $cardio_auscultacion, $cardio_otros, $abdomen_inspeccion, $abdomen_palpacion, $abdomen_auscultacion, $abdomen_otros, $genitales_externos, $genitales_tacto, $genitales_otro, $osteomus_articulaciones, $osteomus_otro, $piel_faneras, $piel_otro, $neuro_fuerza, $neuro_sensibilidad, $neuro_otro, $extrem_inspeccion, $extrem_deformidad, $extrem_edemas, $extrem_otros, $otros_hallazgos, $consulta, $control, $alturas_romberg, $alturas_dedonariz, $alturas_marchaciegas, $alturas_escalones, $alturas_observaciones, $postura_simetria_homb, $postura_simetria_cadera, $postura_abdomen, $postura_cabeza, $postura_hombros, $postura_miembrosinf, $postura_miembrossup, $postura_pelvis, $postura_tronco, $postura_otros, $arcos_codo_ext_180, $arcos_codo_flex_145, $arcos_codo_prona_90, $arcos_codo_supina_90, $arcos_cuello_cervical_ext30, $arcos_cuello_cervical_inc30, $arcos_cuello_cervical_rot30, $arcos_dedos_mano_abduc_20, $arcos_dedos_mano_ext40, $arcos_dedos_mano_flex90, $arcos_hombro_abdu_180, $arcos_hombro_abdu_3045, $arcos_hombro_circundiccion360, $arcos_hombro_ext30, $arcos_hombro_flex180, $arcos_hombro_rota_ext90, $arcos_hombro_rota_int90, $arcos_muneca_desv_ext45, $arcos_muneca_desv_int15, $arcos_muneca_flex_dors_80, $arcos_muneca_flex_pal_85, $miemsup_finkel_d, $miemsup_finkel_i, $miemsup_tinel_d, $miemsup__tinel_i, $miemsup_phalen_d, $miemsup_phalen_i, $miemsup_pinz_der, $miemsup_pinz_izq, $miemsup_epicon_d, $miemsup_epicon_i, $miemsup_otro, $mieminf_lassegue_d, $miemsup_lassegue_i, $miemsup_pulsos_per, $miemsup_otros, $columna_cifosis_dorsal, $columna_espalda_plana, $columna_lordosis_cervical, $columna_lordosis_lumbar, $columna_rectificacion, $columna_rotoescoliosis, $columna_prueba_schrober, $columna_alineacion, $columna_testwells, $columna_flex_lateral, $columna_rotacion, $columna_dolor, $columna_masas, $columna_otros, $nm_form_submit, $nmgp_url_saida, $nmgp_opcao, $nmgp_ancora, $nmgp_num_form, $nmgp_parms, $script_case_init, $csrf_token)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'submit_form';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'sv_presion_sistolica' => NM_utf8_urldecode($sv_presion_sistolica),
                  'sv_presion_diastolica' => NM_utf8_urldecode($sv_presion_diastolica),
                  'sv_frec_respiratoria' => NM_utf8_urldecode($sv_frec_respiratoria),
                  'sv_frec_cardiaca' => NM_utf8_urldecode($sv_frec_cardiaca),
                  'sv_temperatura' => NM_utf8_urldecode($sv_temperatura),
                  'id_examenfisico' => NM_utf8_urldecode($id_examenfisico),
                  'typ_peso' => NM_utf8_urldecode($typ_peso),
                  'typ_talla' => NM_utf8_urldecode($typ_talla),
                  'typ_imc' => NM_utf8_urldecode($typ_imc),
                  'typ_perimetro_abdominal' => NM_utf8_urldecode($typ_perimetro_abdominal),
                  'typ_interpretacion' => NM_utf8_urldecode($typ_interpretacion),
                  'typ_lateralidad_dominante' => NM_utf8_urldecode($typ_lateralidad_dominante),
                  'cabeza_cuero_cabelludo' => NM_utf8_urldecode($cabeza_cuero_cabelludo),
                  'cabeza_otro' => NM_utf8_urldecode($cabeza_otro),
                  'ojos_escleras' => NM_utf8_urldecode($ojos_escleras),
                  'ojos_estrabismo' => NM_utf8_urldecode($ojos_estrabismo),
                  'ojos_hiperemia' => NM_utf8_urldecode($ojos_hiperemia),
                  'ojos_pupilas' => NM_utf8_urldecode($ojos_pupilas),
                  'ojos_otro' => NM_utf8_urldecode($ojos_otro),
                  'oidos_exam_externo' => NM_utf8_urldecode($oidos_exam_externo),
                  'oidos_timpanos' => NM_utf8_urldecode($oidos_timpanos),
                  'oidos_otro' => NM_utf8_urldecode($oidos_otro),
                  'nariz_tabique' => NM_utf8_urldecode($nariz_tabique),
                  'nariz_rinorrea' => NM_utf8_urldecode($nariz_rinorrea),
                  'nariz_sangrado' => NM_utf8_urldecode($nariz_sangrado),
                  'nariz_otro' => NM_utf8_urldecode($nariz_otro),
                  'boca_mucosa_oral' => NM_utf8_urldecode($boca_mucosa_oral),
                  'boca_dentadura' => NM_utf8_urldecode($boca_dentadura),
                  'boca_otro' => NM_utf8_urldecode($boca_otro),
                  'cuello_movilidad' => NM_utf8_urldecode($cuello_movilidad),
                  'cuello_masas' => NM_utf8_urldecode($cuello_masas),
                  'cuello_adenopatias' => NM_utf8_urldecode($cuello_adenopatias),
                  'cuello_ing_yugular' => NM_utf8_urldecode($cuello_ing_yugular),
                  'cuello_otro' => NM_utf8_urldecode($cuello_otro),
                  'torax_expansion' => NM_utf8_urldecode($torax_expansion),
                  'torax_ganglios' => NM_utf8_urldecode($torax_ganglios),
                  'torax_mamas' => NM_utf8_urldecode($torax_mamas),
                  'torax_otro' => NM_utf8_urldecode($torax_otro),
                  'cardio_ruidos' => NM_utf8_urldecode($cardio_ruidos),
                  'cardio_auscultacion' => NM_utf8_urldecode($cardio_auscultacion),
                  'cardio_otros' => NM_utf8_urldecode($cardio_otros),
                  'abdomen_inspeccion' => NM_utf8_urldecode($abdomen_inspeccion),
                  'abdomen_palpacion' => NM_utf8_urldecode($abdomen_palpacion),
                  'abdomen_auscultacion' => NM_utf8_urldecode($abdomen_auscultacion),
                  'abdomen_otros' => NM_utf8_urldecode($abdomen_otros),
                  'genitales_externos' => NM_utf8_urldecode($genitales_externos),
                  'genitales_tacto' => NM_utf8_urldecode($genitales_tacto),
                  'genitales_otro' => NM_utf8_urldecode($genitales_otro),
                  'osteomus_articulaciones' => NM_utf8_urldecode($osteomus_articulaciones),
                  'osteomus_otro' => NM_utf8_urldecode($osteomus_otro),
                  'piel_faneras' => NM_utf8_urldecode($piel_faneras),
                  'piel_otro' => NM_utf8_urldecode($piel_otro),
                  'neuro_fuerza' => NM_utf8_urldecode($neuro_fuerza),
                  'neuro_sensibilidad' => NM_utf8_urldecode($neuro_sensibilidad),
                  'neuro_otro' => NM_utf8_urldecode($neuro_otro),
                  'extrem_inspeccion' => NM_utf8_urldecode($extrem_inspeccion),
                  'extrem_deformidad' => NM_utf8_urldecode($extrem_deformidad),
                  'extrem_edemas' => NM_utf8_urldecode($extrem_edemas),
                  'extrem_otros' => NM_utf8_urldecode($extrem_otros),
                  'otros_hallazgos' => NM_utf8_urldecode($otros_hallazgos),
                  'consulta' => NM_utf8_urldecode($consulta),
                  'control' => NM_utf8_urldecode($control),
                  'alturas_romberg' => NM_utf8_urldecode($alturas_romberg),
                  'alturas_dedonariz' => NM_utf8_urldecode($alturas_dedonariz),
                  'alturas_marchaciegas' => NM_utf8_urldecode($alturas_marchaciegas),
                  'alturas_escalones' => NM_utf8_urldecode($alturas_escalones),
                  'alturas_observaciones' => NM_utf8_urldecode($alturas_observaciones),
                  'postura_simetria_homb' => NM_utf8_urldecode($postura_simetria_homb),
                  'postura_simetria_cadera' => NM_utf8_urldecode($postura_simetria_cadera),
                  'postura_abdomen' => NM_utf8_urldecode($postura_abdomen),
                  'postura_cabeza' => NM_utf8_urldecode($postura_cabeza),
                  'postura_hombros' => NM_utf8_urldecode($postura_hombros),
                  'postura_miembrosinf' => NM_utf8_urldecode($postura_miembrosinf),
                  'postura_miembrossup' => NM_utf8_urldecode($postura_miembrossup),
                  'postura_pelvis' => NM_utf8_urldecode($postura_pelvis),
                  'postura_tronco' => NM_utf8_urldecode($postura_tronco),
                  'postura_otros' => NM_utf8_urldecode($postura_otros),
                  'arcos_codo_ext_180' => NM_utf8_urldecode($arcos_codo_ext_180),
                  'arcos_codo_flex_145' => NM_utf8_urldecode($arcos_codo_flex_145),
                  'arcos_codo_prona_90' => NM_utf8_urldecode($arcos_codo_prona_90),
                  'arcos_codo_supina_90' => NM_utf8_urldecode($arcos_codo_supina_90),
                  'arcos_cuello_cervical_ext30' => NM_utf8_urldecode($arcos_cuello_cervical_ext30),
                  'arcos_cuello_cervical_inc30' => NM_utf8_urldecode($arcos_cuello_cervical_inc30),
                  'arcos_cuello_cervical_rot30' => NM_utf8_urldecode($arcos_cuello_cervical_rot30),
                  'arcos_dedos_mano_abduc_20' => NM_utf8_urldecode($arcos_dedos_mano_abduc_20),
                  'arcos_dedos_mano_ext40' => NM_utf8_urldecode($arcos_dedos_mano_ext40),
                  'arcos_dedos_mano_flex90' => NM_utf8_urldecode($arcos_dedos_mano_flex90),
                  'arcos_hombro_abdu_180' => NM_utf8_urldecode($arcos_hombro_abdu_180),
                  'arcos_hombro_abdu_3045' => NM_utf8_urldecode($arcos_hombro_abdu_3045),
                  'arcos_hombro_circundiccion360' => NM_utf8_urldecode($arcos_hombro_circundiccion360),
                  'arcos_hombro_ext30' => NM_utf8_urldecode($arcos_hombro_ext30),
                  'arcos_hombro_flex180' => NM_utf8_urldecode($arcos_hombro_flex180),
                  'arcos_hombro_rota_ext90' => NM_utf8_urldecode($arcos_hombro_rota_ext90),
                  'arcos_hombro_rota_int90' => NM_utf8_urldecode($arcos_hombro_rota_int90),
                  'arcos_muneca_desv_ext45' => NM_utf8_urldecode($arcos_muneca_desv_ext45),
                  'arcos_muneca_desv_int15' => NM_utf8_urldecode($arcos_muneca_desv_int15),
                  'arcos_muneca_flex_dors_80' => NM_utf8_urldecode($arcos_muneca_flex_dors_80),
                  'arcos_muneca_flex_pal_85' => NM_utf8_urldecode($arcos_muneca_flex_pal_85),
                  'miemsup_finkel_d' => NM_utf8_urldecode($miemsup_finkel_d),
                  'miemsup_finkel_i' => NM_utf8_urldecode($miemsup_finkel_i),
                  'miemsup_tinel_d' => NM_utf8_urldecode($miemsup_tinel_d),
                  'miemsup__tinel_i' => NM_utf8_urldecode($miemsup__tinel_i),
                  'miemsup_phalen_d' => NM_utf8_urldecode($miemsup_phalen_d),
                  'miemsup_phalen_i' => NM_utf8_urldecode($miemsup_phalen_i),
                  'miemsup_pinz_der' => NM_utf8_urldecode($miemsup_pinz_der),
                  'miemsup_pinz_izq' => NM_utf8_urldecode($miemsup_pinz_izq),
                  'miemsup_epicon_d' => NM_utf8_urldecode($miemsup_epicon_d),
                  'miemsup_epicon_i' => NM_utf8_urldecode($miemsup_epicon_i),
                  'miemsup_otro' => NM_utf8_urldecode($miemsup_otro),
                  'mieminf_lassegue_d' => NM_utf8_urldecode($mieminf_lassegue_d),
                  'miemsup_lassegue_i' => NM_utf8_urldecode($miemsup_lassegue_i),
                  'miemsup_pulsos_per' => NM_utf8_urldecode($miemsup_pulsos_per),
                  'miemsup_otros' => NM_utf8_urldecode($miemsup_otros),
                  'columna_cifosis_dorsal' => NM_utf8_urldecode($columna_cifosis_dorsal),
                  'columna_espalda_plana' => NM_utf8_urldecode($columna_espalda_plana),
                  'columna_lordosis_cervical' => NM_utf8_urldecode($columna_lordosis_cervical),
                  'columna_lordosis_lumbar' => NM_utf8_urldecode($columna_lordosis_lumbar),
                  'columna_rectificacion' => NM_utf8_urldecode($columna_rectificacion),
                  'columna_rotoescoliosis' => NM_utf8_urldecode($columna_rotoescoliosis),
                  'columna_prueba_schrober' => NM_utf8_urldecode($columna_prueba_schrober),
                  'columna_alineacion' => NM_utf8_urldecode($columna_alineacion),
                  'columna_testwells' => NM_utf8_urldecode($columna_testwells),
                  'columna_flex_lateral' => NM_utf8_urldecode($columna_flex_lateral),
                  'columna_rotacion' => NM_utf8_urldecode($columna_rotacion),
                  'columna_dolor' => NM_utf8_urldecode($columna_dolor),
                  'columna_masas' => NM_utf8_urldecode($columna_masas),
                  'columna_otros' => NM_utf8_urldecode($columna_otros),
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
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_submit_form

    function ajax_gs_form_examen_fisico_mob_navigate_form($id_examenfisico, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_fast_search, $nmgp_cond_fast_search, $nmgp_arg_fast_search, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_gs_form_examen_fisico_mob;
        //register_shutdown_function("gs_form_examen_fisico_mob_pack_ajax_response");
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_flag          = true;
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao         = 'navigate_form';
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param'] = array(
                  'id_examenfisico' => NM_utf8_urldecode($id_examenfisico),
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
        if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->controle();
        exit;
    } // ajax_navigate_form


   function gs_form_examen_fisico_mob_pack_ajax_response()
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp = array();

      if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['empty_filter']))
      {
          $aResp['empty_filter'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['empty_filter'];
      }
      if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search']))
      {
          $aResp['dyn_search']['NM_Dynamic_Search'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search'];
      }
      if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str']))
      {
          $aResp['dyn_search']['id_dyn_search_cmd_str'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str'];
      }
      if ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['calendarReload'])
      {
         $aResp['result'] = 'CALENDARRELOAD';
      }
      elseif ('' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['autoComp'])
      {
         $aResp['result'] = 'AUTOCOMP';
      }
//mestre_detalhe
      elseif (!empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['newline']))
      {
         $aResp['result'] = 'NEWLINE';
         ob_end_clean();
      }
      elseif (!empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['tableRefresh']))
      {
         $aResp['result'] = 'TABLEREFRESH';
      }
//-----
      elseif (!empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['errList']))
      {
         $aResp['result'] = 'ERROR';
      }
      elseif (!empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fldList']))
      {
         $aResp['result'] = 'SET';
      }
      else
      {
         $aResp['result'] = 'OK';
      }
      if ('AUTOCOMP' == $aResp['result'])
      {
         $aResp = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['autoComp'];
      }
//mestre_detalhe
      elseif ('NEWLINE' == $aResp['result'])
      {
         $aResp = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['newline'];
      }
      else
//-----
      {
         $aResp['ajaxRequest'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_opcao;
         if ('CALENDARRELOAD' == $aResp['result'])
         {
            gs_form_examen_fisico_mob_pack_calendar_reload($aResp);
         }
         elseif ('ERROR' == $aResp['result'])
         {
            gs_form_examen_fisico_mob_pack_ajax_errors($aResp);
         }
         elseif ('SET' == $aResp['result'])
         {
            gs_form_examen_fisico_mob_pack_ajax_set_fields($aResp);
         }
         elseif ('TABLEREFRESH' == $aResp['result'])
         {
            gs_form_examen_fisico_mob_pack_ajax_set_fields($aResp);
            $aResp['tableRefresh'] = gs_form_examen_fisico_mob_pack_protect_string($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['tableRefresh']);
         }
         if ('OK' == $aResp['result'] || 'SET' == $aResp['result'])
         {
            gs_form_examen_fisico_mob_pack_ajax_ok($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['focus']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['focus'])
         {
            $aResp['setFocus'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['focus'];
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['closeLine']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['closeLine'])
         {
            $aResp['closeLine'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['closeLine'];
         }
         else
         {
            $aResp['closeLine'] = 'N';
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['clearUpload']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['clearUpload'])
         {
            $aResp['clearUpload'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['clearUpload'];
         }
         else
         {
            $aResp['clearUpload'] = 'N';
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['varList']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['varList']))
         {
            gs_form_examen_fisico_mob_pack_var_list($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['masterValue']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['masterValue'])
         {
            gs_form_examen_fisico_mob_pack_master_value($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxAlert']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxAlert'])
         {
            gs_form_examen_fisico_mob_pack_ajax_alert($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage'])
         {
            gs_form_examen_fisico_mob_pack_ajax_message($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxJavascript']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxJavascript'])
         {
            gs_form_examen_fisico_mob_pack_ajax_javascript($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir']))
         {
            gs_form_examen_fisico_mob_pack_ajax_redir($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redirExit']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redirExit']))
         {
            gs_form_examen_fisico_mob_pack_ajax_redir_exit($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['blockDisplay']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['blockDisplay']))
         {
            gs_form_examen_fisico_mob_pack_ajax_block_display($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fieldDisplay']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fieldDisplay']))
         {
            gs_form_examen_fisico_mob_pack_ajax_field_display($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplay']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplay']))
         {
            $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplay'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->nmgp_botoes;
            gs_form_examen_fisico_mob_pack_ajax_button_display($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplayVert']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplayVert']))
         {
            gs_form_examen_fisico_mob_pack_ajax_button_display_vert($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fieldLabel']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fieldLabel']))
         {
            gs_form_examen_fisico_mob_pack_ajax_field_label($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['readOnly']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['readOnly']))
         {
            gs_form_examen_fisico_mob_pack_ajax_readonly($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']))
         {
            gs_form_examen_fisico_mob_pack_ajax_nav_status($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navSummary']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navSummary']))
         {
            gs_form_examen_fisico_mob_pack_ajax_nav_Summary($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navPage']))
         {
            gs_form_examen_fisico_mob_pack_ajax_navPage($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['btnVars']) && !empty($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['btnVars']))
         {
            gs_form_examen_fisico_mob_pack_ajax_btn_vars($aResp);
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['quickSearchRes']) && $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['quickSearchRes'])
         {
            $aResp['quickSearchRes'] = 'Y';
         }
         else
         {
            $aResp['quickSearchRes'] = 'N';
         }
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['event_field']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['event_field'])
         {
            $aResp['eventField'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['event_field'];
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
   } // gs_form_examen_fisico_mob_pack_ajax_response

   function gs_form_examen_fisico_mob_pack_calendar_reload(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['calendarReload'] = 'OK';
   } // gs_form_examen_fisico_mob_pack_calendar_reload

   function gs_form_examen_fisico_mob_pack_ajax_errors(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['errList'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['errList'] as $sField => $aMsg)
      {
         if ('geral_gs_form_examen_fisico_mob' == $sField)
         {
             $aMsg = gs_form_examen_fisico_mob_pack_ajax_remove_erros($aMsg);
         }
         foreach ($aMsg as $sMsg)
         {
            $iNumLinha = (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['nmgp_refresh_row']) && 'geral_gs_form_examen_fisico_mob' != $sField)
                       ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
            $aResp['errList'][] = array('fldName'  => $sField,
                                        'msgText'  => gs_form_examen_fisico_mob_pack_protect_string(NM_charset_to_utf8($sMsg)),
                                        'numLinha' => $iNumLinha);
         }
      }
   } // gs_form_examen_fisico_mob_pack_ajax_errors

   function gs_form_examen_fisico_mob_pack_ajax_remove_erros($aErrors)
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
   } // gs_form_examen_fisico_mob_pack_ajax_remove_erros

   function gs_form_examen_fisico_mob_pack_ajax_ok(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $iNumLinha = (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      $aResp['msgDisplay'] = array('msgText'  => gs_form_examen_fisico_mob_pack_protect_string($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['msgDisplay']),
                                   'numLinha' => $iNumLinha);
   } // gs_form_examen_fisico_mob_pack_ajax_ok

   function gs_form_examen_fisico_mob_pack_ajax_set_fields(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $iNumLinha = (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      if ('' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['rsSize'])
      {
         $aResp['rsSize'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['rsSize'];
      }
      $aResp['fldList'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fldList'] as $sField => $aData)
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
            $aField['imgFile'] = gs_form_examen_fisico_mob_pack_protect_string($aData['imgFile']);
         }
         if (isset($aData['imgOrig']))
         {
            $aField['imgOrig'] = gs_form_examen_fisico_mob_pack_protect_string($aData['imgOrig']);
         }
         if (isset($aData['imgLink']))
         {
            $aField['imgLink'] = gs_form_examen_fisico_mob_pack_protect_string($aData['imgLink']);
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
            $aField['docLink'] = gs_form_examen_fisico_mob_pack_protect_string($aData['docLink']);
         }
         if (isset($aData['docIcon']))
         {
            $aField['docIcon'] = gs_form_examen_fisico_mob_pack_protect_string($aData['docIcon']);
         }
         if (isset($aData['docReadonly']))
         {
            $aField['docReadonly'] = gs_form_examen_fisico_mob_pack_protect_string($aData['docReadonly']);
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
            $aField['imgHtml'] = gs_form_examen_fisico_mob_pack_protect_string($aData['imgHtml']);
         }
         if (isset($aData['mulHtml']))
         {
            $aField['mulHtml'] = gs_form_examen_fisico_mob_pack_protect_string($aData['mulHtml']);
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
               $aValue['label'] = gs_form_examen_fisico_mob_pack_protect_string($aData['labList'][$iIndex]);
            }
            $aValue['value']     = ('_autocomp' != substr($sField, -9)) ? gs_form_examen_fisico_mob_pack_protect_string($sValue) : $sValue;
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
                     $aField['optList'][] = array('value' => gs_form_examen_fisico_mob_pack_protect_string($sOpt),
                                                  'label' => gs_form_examen_fisico_mob_pack_protect_string($sLabel));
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
   } // gs_form_examen_fisico_mob_pack_ajax_set_fields

   function gs_form_examen_fisico_mob_pack_ajax_redir(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aInfo              = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session', 'h_modal', 'w_modal');
      $aResp['redirInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir'][$sTag]))
         {
            $aResp['redirInfo'][$sTag] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redir'][$sTag];
         }
      }
   } // gs_form_examen_fisico_mob_pack_ajax_redir

   function gs_form_examen_fisico_mob_pack_ajax_redir_exit(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aInfo                  = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session');
      $aResp['redirExitInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redirExit'][$sTag]))
         {
            $aResp['redirExitInfo'][$sTag] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['redirExit'][$sTag];
         }
      }
   } // gs_form_examen_fisico_mob_pack_ajax_redir_exit

   function gs_form_examen_fisico_mob_pack_var_list(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['varList'] as $varData)
      {
         $aResp['varList'][] = array('index' => key($varData),
                                      'value' => current($varData));
      }
   } // gs_form_examen_fisico_mob_pack_var_list

   function gs_form_examen_fisico_mob_pack_master_value(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['masterValue'] as $sIndex => $sValue)
      {
         $aResp['masterValue'][] = array('index' => $sIndex,
                                         'value' => $sValue);
      }
   } // gs_form_examen_fisico_mob_pack_master_value

   function gs_form_examen_fisico_mob_pack_ajax_alert(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['ajaxAlert'] = array('message' => $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxAlert']['message'], 'params' =>  $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxAlert']['params']);
   } // gs_form_examen_fisico_mob_pack_ajax_alert

   function gs_form_examen_fisico_mob_pack_ajax_message(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['ajaxMessage'] = array('message'      => gs_form_examen_fisico_mob_pack_protect_string($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['message']),
                                    'title'        => gs_form_examen_fisico_mob_pack_protect_string($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['title']),
                                    'modal'        => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['modal'])        ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['modal']        : 'N',
                                    'timeout'      => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['timeout'])      ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['timeout']      : '',
                                    'button'       => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['button'])       ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['button']       : '',
                                    'button_label' => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['button_label']) ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['button_label'] : 'Ok',
                                    'top'          => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['top'])          ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['top']          : '',
                                    'left'         => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['left'])         ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['left']         : '',
                                    'width'        => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['width'])        ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['width']        : '',
                                    'height'       => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['height'])       ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['height']       : '',
                                    'redir'        => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['redir'])        ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['redir']        : '',
                                    'show_close'   => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['show_close'])   ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['show_close']   : 'Y',
                                    'body_icon'    => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['body_icon'])    ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['body_icon']    : 'Y',
                                    'toast'        => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['toast'])        ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['toast']        : 'N',
                                    'toast_pos'    => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['toast_pos'])    ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['toast_pos']    : '',
                                    'type'         => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['type'])         ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['type']         : '',
                                    'redir_target' => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['redir_target']) ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['redir_target'] : '',
                                    'redir_par'    => isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['redir_par'])    ? $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxMessage']['redir_par']    : '');
   } // gs_form_examen_fisico_mob_pack_ajax_message

   function gs_form_examen_fisico_mob_pack_ajax_javascript(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['ajaxJavascript'] as $aJsFunc)
      {
         $aResp['ajaxJavascript'][] = $aJsFunc;
      }
   } // gs_form_examen_fisico_mob_pack_ajax_javascript

   function gs_form_examen_fisico_mob_pack_ajax_block_display(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['blockDisplay'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['blockDisplay'] as $sBlockName => $sBlockStatus)
      {
        $aResp['blockDisplay'][] = array($sBlockName, $sBlockStatus);
      }
   } // gs_form_examen_fisico_mob_pack_ajax_block_display

   function gs_form_examen_fisico_mob_pack_ajax_field_display(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['fieldDisplay'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fieldDisplay'] as $sFieldName => $sFieldStatus)
      {
        $aResp['fieldDisplay'][] = array($sFieldName, $sFieldStatus);
      }
   } // gs_form_examen_fisico_mob_pack_ajax_field_display

   function gs_form_examen_fisico_mob_pack_ajax_button_display(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['buttonDisplay'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplay'] as $sButtonName => $sButtonStatus)
      {
        $aResp['buttonDisplay'][] = array($sButtonName, $sButtonStatus);
      }
   } // gs_form_examen_fisico_mob_pack_ajax_button_display

   function gs_form_examen_fisico_mob_pack_ajax_button_display_vert(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['buttonDisplayVert'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['buttonDisplayVert'] as $aButtonData)
      {
        $aResp['buttonDisplayVert'][] = $aButtonData;
      }
   } // gs_form_examen_fisico_mob_pack_ajax_button_display

   function gs_form_examen_fisico_mob_pack_ajax_field_label(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['fieldLabel'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['fieldLabel'] as $sFieldName => $sFieldLabel)
      {
        $aResp['fieldLabel'][] = array($sFieldName, gs_form_examen_fisico_mob_pack_protect_string($sFieldLabel));
      }
   } // gs_form_examen_fisico_mob_pack_ajax_field_label

   function gs_form_examen_fisico_mob_pack_ajax_readonly(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['readOnly'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['readOnly'] as $sFieldName => $sFieldStatus)
      {
        $aResp['readOnly'][] = array($sFieldName, $sFieldStatus);
      }
   } // gs_form_examen_fisico_mob_pack_ajax_readonly

   function gs_form_examen_fisico_mob_pack_ajax_nav_status(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['navStatus'] = array();
      if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']['ret']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']['ret'])
      {
         $aResp['navStatus']['ret'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']['ret'];
      }
      if (isset($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']['ava']) && '' != $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']['ava'])
      {
         $aResp['navStatus']['ava'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navStatus']['ava'];
      }
   } // gs_form_examen_fisico_mob_pack_ajax_nav_status

   function gs_form_examen_fisico_mob_pack_ajax_nav_Summary(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['navSummary'] = array();
      $aResp['navSummary']['reg_ini'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navSummary']['reg_ini'];
      $aResp['navSummary']['reg_qtd'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navSummary']['reg_qtd'];
      $aResp['navSummary']['reg_tot'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navSummary']['reg_tot'];
   } // gs_form_examen_fisico_mob_pack_ajax_nav_Summary

   function gs_form_examen_fisico_mob_pack_ajax_navPage(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['navPage'] = $inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['navPage'];
   } // gs_form_examen_fisico_mob_pack_ajax_navPage


   function gs_form_examen_fisico_mob_pack_ajax_btn_vars(&$aResp)
   {
      global $inicial_gs_form_examen_fisico_mob;
      $aResp['btnVars'] = array();
      foreach ($inicial_gs_form_examen_fisico_mob->contr_gs_form_examen_fisico_mob->NM_ajax_info['btnVars'] as $sBtnName => $sBtnValue)
      {
        $aResp['btnVars'][] = array($sBtnName, gs_form_examen_fisico_mob_pack_protect_string($sBtnValue));
      }
   } // gs_form_examen_fisico_mob_pack_ajax_btn_vars

   function gs_form_examen_fisico_mob_pack_protect_string($sString)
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
   } // gs_form_examen_fisico_mob_pack_protect_string
?>

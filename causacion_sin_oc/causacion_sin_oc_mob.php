<?php
//
   if (!session_id())
   {
   include_once('causacion_sin_oc_mob_session.php');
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
          include_once('causacion_sin_oc.php');
          exit;
       }
   }

   $_SESSION['scriptcase']['causacion_sin_oc']['error_buffer'] = '';

   $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_cache']  = "";
   $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_doc']        = "";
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
   if(empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_prod']))
   {
           /*check prod*/$_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
   }
   //check img
   if(empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imagens']))
   {
           /*check img*/$_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
   }
   //check tmp
   if(empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imag_temp']))
   {
           /*check tmp*/$_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   //check cache
   if(empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_cache']))
   {
           /*check cache*/$_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
   }
   //check doc
   if(empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_doc']))
   {
           /*check doc*/$_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
   }
   //end check publication with the prod
//
class causacion_sin_oc_mob_ini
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
   var $link_form_suppliers_edit;
   var $link_grid_asientos_detalles_formularios_cons;
   var $link_detalle_causacion_sin_oc_rename_mob_edit;
   var $link_form__tmp_detalle_orden_compra_mob_edit;
   var $link_form_cruce_anticipos_prov_mob_edit;
   var $link_form__tmp_prorratear_mob_edit;
   var $link_form_af_causacion_mob_edit;
   var $link_form_asientos_detalle_causacion_mob_edit;
   var $link_causacion_pdf;
   var $link_pruebamod_edit;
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
      $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "causacion_sin_oc"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "admin"; 
      $this->nm_script_by    = "netmake"; 
      $this->nm_script_type  = "PHP"; 
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20150527"; 
      $this->nm_hr_criacao   = "121213"; 
      $this->nm_autor_alt    = "admin"; 
      $this->nm_dt_ult_alt   = "20260429"; 
      $this->nm_hr_ult_alt   = "193604"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_prod'];
      $this->path_imagens    = $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_imag_temp'];
      $this->path_cache      = $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_path_doc'];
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/causacion_sin_oc';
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
      if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['actual_lang']) || $_SESSION['scriptcase']['causacion_sin_oc_mob']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['causacion_sin_oc_mob']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      global $inicial_causacion_sin_oc_mob;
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
                  if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag) && $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag)
                  {
                      $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['action']  = $nm_apl_dest;
                      $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['target']  = $parms['T'];
                      $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['metodo']  = "post";
                      $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
                      causacion_sin_oc_mob_pack_ajax_response();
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
          unset($_SESSION['scriptcase']['causacion_sin_oc']['glo_nm_conexao']);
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
      if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']);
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
          $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['action']  = "causacion_sin_oc_mob.php";
          $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['target']  = "_self";
          $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['metodo']  = "post";
          $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
          causacion_sin_oc_mob_pack_ajax_response();
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir']))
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
      $Tmp_apl_lig = "form_cruce_anticipos_prov_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_cruce_anticipos_prov_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_cruce_anticipos_prov_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_cruce_anticipos_prov_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_cruce_anticipos_prov_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_cruce_anticipos_prov_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "grid_asientos_detalles_formularios";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_asientos_detalles_formularios_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_asientos_detalles_formularios_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_asientos_detalles_formularios_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_asientos_detalles_formularios_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_asientos_detalles_formularios"] = 'S';
          }
      }
      $Tmp_apl_lig = "detalle_causacion_sin_oc_rename_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/detalle_causacion_sin_oc_rename_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/detalle_causacion_sin_oc_rename_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/detalle_causacion_sin_oc_rename_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/detalle_causacion_sin_oc_rename_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["detalle_causacion_sin_oc_rename_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "form__tmp_detalle_orden_compra_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form__tmp_detalle_orden_compra_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form__tmp_detalle_orden_compra_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form__tmp_detalle_orden_compra_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form__tmp_detalle_orden_compra_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form__tmp_detalle_orden_compra_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "causacion_pdf";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/causacion_pdf_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/causacion_pdf_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/causacion_pdf_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/causacion_pdf_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["causacion_pdf"] = 'S';
          }
      }
      $Tmp_apl_lig = "form__tmp_prorratear_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form__tmp_prorratear_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form__tmp_prorratear_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form__tmp_prorratear_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form__tmp_prorratear_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form__tmp_prorratear_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_suppliers";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_suppliers_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_suppliers_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_suppliers_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_suppliers_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_suppliers"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_af_causacion_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_af_causacion_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_af_causacion_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_af_causacion_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_af_causacion_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_af_causacion_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "pruebamod";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/pruebamod_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/pruebamod_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/pruebamod_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/pruebamod_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["pruebamod"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_asientos_detalle_causacion_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_asientos_detalle_causacion_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_asientos_detalle_causacion_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_asientos_detalle_causacion_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_asientos_detalle_causacion_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_asientos_detalle_causacion_mob"] = 'S';
          }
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
      $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'] != 'causacion_sin_oc_mob')) 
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
                  <input type="button" id="sai" onClick="window.location='<?php echo $nm_url_saida ?>'; return false" class="scButton_default" value="<?php echo $this->Nm_lang['lang_btns_exit'] ?>" title="__NM_HINT__ (Alt + Q)" style="<?php echo $sCondStyle; ?>vertical-align: middle;display: ''">

<?php
              } 
          } 
          exit ;
      }

      $this->path_atual  = getcwd();
      $opsys = strtolower(php_uname());

      global $under_dashboard, $dashboard_app, $own_widget, $parent_widget, $compact_mode, $remove_margin, $remove_border;
      if (!isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      $this->link_form_suppliers_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_suppliers') . "/";
      $this->link_grid_asientos_detalles_formularios_cons = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('grid_asientos_detalles_formularios') . "/";
      $this->sc_lig_target["C_@scinf_detalle_contables"] = 'nmsc_iframe_liga_grid_asientos_detalles_formularios';
      $this->sc_lig_iframe["nmsc_iframe_liga_grid_asientos_detalles_formularios"] = 'nmsc_iframe_liga_grid_asientos_detalles_formularios';
      $this->link_detalle_causacion_sin_oc_rename_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('detalle_causacion_sin_oc_rename_mob') . "/";
      $this->sc_lig_target["C_@scinf_detalle_causa"] = 'nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob"] = 'nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob';
      $this->link_form__tmp_detalle_orden_compra_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form__tmp_detalle_orden_compra_mob') . "/";
      $this->sc_lig_target["C_@scinf_det_conorden"] = 'nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob"] = 'nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob';
      $this->link_form_cruce_anticipos_prov_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_cruce_anticipos_prov_mob') . "/";
      $this->sc_lig_target["C_@scinf_cruce_anti_pro"] = 'nmsc_iframe_liga_form_cruce_anticipos_prov_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_cruce_anticipos_prov_mob"] = 'nmsc_iframe_liga_form_cruce_anticipos_prov_mob';
      $this->link_form__tmp_prorratear_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form__tmp_prorratear_mob') . "/";
      $this->sc_lig_target["C_@scinf_prorrat"] = 'nmsc_iframe_liga_form__tmp_prorratear_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form__tmp_prorratear_mob"] = 'nmsc_iframe_liga_form__tmp_prorratear_mob';
      $this->link_form_af_causacion_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_af_causacion_mob') . "/";
      $this->sc_lig_target["C_@scinf_af"] = 'nmsc_iframe_liga_form_af_causacion_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_af_causacion_mob"] = 'nmsc_iframe_liga_form_af_causacion_mob';
      $this->link_form_asientos_detalle_causacion_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_asientos_detalle_causacion_mob') . "/";
      $this->sc_lig_target["C_@scinf_asientos"] = 'nmsc_iframe_liga_form_asientos_detalle_causacion_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_asientos_detalle_causacion_mob"] = 'nmsc_iframe_liga_form_asientos_detalle_causacion_mob';
      $this->link_causacion_pdf = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('causacion_pdf') . "/";
      $this->link_pruebamod_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('pruebamod') . "/";
      if ($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["causacion_sin_oc_mob"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["causacion_sin_oc_mob"] as $sTmpTargetLink => $sTmpTargetWidget)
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
      if(function_exists('set_php_timezone'))  set_php_timezone('causacion_sin_oc_mob'); 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/fix.php", "", "") ; 
      $this->nm_data = new nm_data("es");
      global $inicial_causacion_sin_oc_mob, $NM_run_iframe;
      if ((isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag) && $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag) || (isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['embutida_call']) && $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['embutida_call']) || $NM_run_iframe == 1)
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
      if (!function_exists("SC_Mail_Image"))
      {
          include_once("causacion_sin_oc_mob_sc_mail_image.php");
      }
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
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQNmDQX7HArYHuFGHgrwV9FeDWFYHIBiHQNwZ1rqD1rKHQrqDEvsHEJqHEXCHIF7D9JKDQFGDSzGV5BqDMvmVcFKV5BmVoBqD9BsZkFGHAvsD5BOHgvsHArsHEXCHINUHQXsDQB/D1vOV5BODMBOV9FiV5FYHMJwHQNwVINUD1rKD5JwDMveDkFeV5FqHINUDcXGH9FUD1veHQJsDMBOVcFiV5FYHMF7DcNmZ1FGHIBeHuFUDMvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMBYV9BUHEF/HMFGHQBiZ1X7D1vsZMXGDMvCHEFKV5B7ZuBqHQJKZSBiHArYHuBODMzGZSrCV5X/VEFGHQNwZSBOHArYHuJwHgBYHEFKV5FqHIFUDcXGDQB/HAveHQFaHgvOZSrCH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHErsHEXCHMBqDcXGDuBqHABYHuBOHgrwZSrCV5FYHIX7HQJmZkFGHIBeHQJsHgNOHAFKV5FqHIBOHQNwH9FUD1veHuF7DMBYZSrCV5FYHIJeHQXGZ1X7HArYHuJwHgveDkBsH5FYVoX7D9JKDQX7D1BOV5FGDMzGV9BUHEF/HIraHQBsZ1BODSrYD5JwHgNOHEFKV5FqHMX7HQXsZ9F7D1BeV5FaDMNOZSJ3V5FYHMFGHQNwVINUHIBeHQX7DMvCDkBsV5FqDoJsHQJKDuBqD1veHurqDMBOVcFiH5FqDoJeD9JmZ1B/D1NaD5rqHgrKHArsHEB3ZuBqHQFYH9FUDSvCVWJeDMvOZSrCV5FYHIJeHQXOZSBqDSBeHQF7HgrKDkFeV5B7DoJeHQXOZ9F7HIrwHuF7DMrYV9FiV5FYHIX7DcNmZ1BiD1NaZMB/HgNKHAFKH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9XOZ1F7HABYZMB/DEBeHENiV5FaHIFGHQJeZ9JeZ1rwHQFaHuzGVIBOV5X7DoF7D9XOZSB/HABYV5X7DMrYHErCDWXCVoXGD9XsDQJsHABYV5BqDMrwDkBsV5F/DoraD9BiZ1FGZ1rYD5NUDEBeZSXeH5FGDoB/D9NmZ9XGDSzGV5JwHuBYDkFCDuX7VEF7D9XOZSB/Z1BeD5FaDEvsHEFKV5FaDoXGDcJeZSFGHANOD5BqHuzGVcrsH5XCVoBqDcBqZ1FaD1rwV5FaHgvCDkBsH5FYVoX7D9JKDQX7D1BOV5FGHuzGDkBOH5FqVoJwD9JmZ1F7Z1BeD5JeDEvsHENiV5FaZuFaDcBwDQFGHANOV5FUHuzGVcrsDWXCVoFGD9XOH9B/HArYD5XGDEvsVkXeDWFqDoJeHQJKDQJsZ1vCV5FGHuNOV9FeDWXCVEraDcNmZkBiD1rKV5JeHgvsHEJqDWX7HIJeD9XsZSBiD1veHuFaHuNOZSrCH5FqDoXGHQJmZ1FUZ1BeD5rqDMBYHEJGDWFqDoXGDcJeDQX7D1BeD5BqHuNODkBOV5F/VoJwD9XOH9B/DSrYV5FUDMNKZSXeV5FaDoF7DcXOZSX7Z1BYV5JwHgvsZSrCV5F/VorqD9JmZ1rqHArKHQJwDEBODkFeH5FYVoFGHQJKDQFaHAveD5NUHgNKDkBOV5FYHMBiD9BiH9B/DSrYV5FUDMveHErCDWXCVoB/DcXGH9FUHAvmV5XGHuBOV9BUDWFaDoBiHQBqZkFGHABYZMXGHgBeHEFiV5B3DoF7D9XsDuFaHAveD5JwHuzGVcXKV5X7VoBOD9XOZSB/Z1BeV5FUDENOVkXeDWFqHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWrmVorqHQNmVINUHAvmD5BqHgNKHErsH5X/DoBOHQJKDQJsZ1vCV5FGHuNOV9FeDWXCHIJeHQBsZ1F7HANOHQF7HgBYHErsDuFaZuBOD9NmH9X7HArYD5JeDMvmVcFKV5BmVoBqD9BsZkFGHArKHQJsDEBOHEFiDWFqVoJsDcJeDQX7Z1N7D5JsHuzGVIBOV5FGVoFaHQBsZ1F7HArYV5FGDMzGZSXeDWX7VoFaD9XsZSBiHAveD5NUHgNKDkBOV5FYHMBiHQBqZkFUZ1vmD5Bq";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['Gera_log_access'] = true;
      }
   }

   function init2()
   {
      if (isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['initialize'])  
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['initialize'] = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'] != 'causacion_sin_oc_mob')) 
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
      $con_devel             =  (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao']) && $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil']) && $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao']))
      {
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_perfil'];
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
      if (!$_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['embutida_form'] || !$_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['embutida_proc']) 
      {
          if (!isset($_SESSION['sqlcc'])) 
          {
              $this->nm_falta_var .= "sqlcc; ";
          }
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
          }
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
          }
          if (!isset($_SESSION['nit_emp'])) 
          {
              $this->nm_falta_var .= "nit_emp; ";
          }
          if (!isset($_SESSION['type_conf'])) 
          {
              $this->nm_falta_var .= "type_conf; ";
          }
          if (!isset($_SESSION['variable_rem'])) 
          {
              $this->nm_falta_var .= "variable_rem; ";
          }
          if (!isset($_SESSION['new_mod_emp'])) 
          {
              $this->nm_falta_var .= "new_mod_emp; ";
          }
          if (!isset($_SESSION['pedido_oc'])) 
          {
              $this->nm_falta_var .= "pedido_oc; ";
          }
          if (!isset($_SESSION['sqlpref'])) 
          {
              $this->nm_falta_var .= "sqlpref; ";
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
         $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
          {
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc']['SC_sep_date1'];
      }
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = "_tmp_orden_compra"; 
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
          if (!$_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['sc_outra_jan'] != 'causacion_sin_oc_mob')) 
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
                  <input type="button" id="sai" onClick="window.location='<?php echo $nm_url_saida ?>'; return false" class="scButton_default" value="<?php echo $this->Nm_lang['lang_btns_exit'] ?>" title="__NM_HINT__ (Alt + Q)" style="<?php echo $sCondStyle; ?>vertical-align: middle;display: ''">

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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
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
          $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['decimal_db'] = "."; 
      } 
  }

  function setConnectionHash() {
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'])) {
      list($connectionDbms, $connectionHost, $connectionUser, $connectionPassword, $connectionDatabase) = db_conect_devel($_SESSION['scriptcase']['causacion_sin_oc_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8);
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['causacion_sin_oc_mob']['SC_sep_date1'];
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
class causacion_sin_oc_mob_edit
{
    var $contr_causacion_sin_oc_mob;
    function inicializa()
    {
        global $nm_opc_lookup, $nm_opc_php, $script_case_init;
        require_once("causacion_sin_oc_mob_apl.php");
        $this->contr_causacion_sin_oc_mob = new causacion_sin_oc_mob_apl();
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
    $_SESSION['scriptcase']['causacion_sin_oc_mob']['contr_erro'] = 'off';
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
             nm_limpa_str_causacion_sin_oc_mob($nmgp_val);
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
             nm_limpa_str_causacion_sin_oc_mob($nmgp_val);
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
        elseif (is_file($root . $_SESSION['scriptcase']['causacion_sin_oc']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
            $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['causacion_sin_oc']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
        }
        if (isset($apl_def)) {
            if ($apl_def[0] != "causacion_sin_oc") {
                $_SESSION['scriptcase']['sem_session'] = true;
                if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                    $_SESSION['scriptcase']['causacion_sin_oc']['session_timeout']['redir'] = $apl_def[0];
                }
                else {
                    $_SESSION['scriptcase']['causacion_sin_oc']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
                }
                $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
                $_SESSION['scriptcase']['causacion_sin_oc']['session_timeout']['redir_tp'] = $Redir_tp;
            }
            if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
                $_SESSION['scriptcase']['causacion_sin_oc']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['where_filter'] = $SC_where_pdf;
    }

    if (isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']) && !isset($_SESSION['scriptcase']['causacion_sin_oc_mob']['session_timeout']['redir']))
    {
        if ('ajax_causacion_sin_oc_mob_validate_serial' == $_POST['rs'])
        {
            $serial = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_doc_equivalente' == $_POST['rs'])
        {
            $doc_equivalente = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_fechacausacion' == $_POST['rs'])
        {
            $fechacausacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_fecha_limite' == $_POST['rs'])
        {
            $fecha_limite = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_subcentro' == $_POST['rs'])
        {
            $subcentro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_mov_dinamico' == $_POST['rs'])
        {
            $mov_dinamico = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_compras_multisede' == $_POST['rs'])
        {
            $compras_multisede = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_observacion' == $_POST['rs'])
        {
            $observacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_redondear_total' == $_POST['rs'])
        {
            $redondear_total = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_prefijo_man' == $_POST['rs'])
        {
            $prefijo_man = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_proveedorid' == $_POST['rs'])
        {
            $proveedorid = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_factura_proveedor' == $_POST['rs'])
        {
            $factura_proveedor = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_fecha_facturap' == $_POST['rs'])
        {
            $fecha_facturap = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_cuenta' == $_POST['rs'])
        {
            $cuenta = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_cond_pago' == $_POST['rs'])
        {
            $cond_pago = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_dpp_porcentaje' == $_POST['rs'])
        {
            $dpp_porcentaje = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_por_dsctogeneral' == $_POST['rs'])
        {
            $por_dsctogeneral = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_reteica_new' == $_POST['rs'])
        {
            $reteica_new = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_flat_mandatario' == $_POST['rs'])
        {
            $flat_mandatario = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_prov_mandante' == $_POST['rs'])
        {
            $prov_mandante = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_cta_banc' == $_POST['rs'])
        {
            $cta_banc = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_anticipos_pendientes' == $_POST['rs'])
        {
            $anticipos_pendientes = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_anticipo' == $_POST['rs'])
        {
            $anticipo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_rete_laboral' == $_POST['rs'])
        {
            $rete_laboral = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_iva_costo' == $_POST['rs'])
        {
            $iva_costo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_cant_items' == $_POST['rs'])
        {
            $cant_items = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_retefuente' == $_POST['rs'])
        {
            $retefuente = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_reteiva' == $_POST['rs'])
        {
            $reteiva = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_reteica' == $_POST['rs'])
        {
            $reteica = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_valorbruto' == $_POST['rs'])
        {
            $valorbruto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_descuento' == $_POST['rs'])
        {
            $descuento = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_base_calculo' == $_POST['rs'])
        {
            $base_calculo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_iva' == $_POST['rs'])
        {
            $iva = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_imp_consumo' == $_POST['rs'])
        {
            $imp_consumo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_sobretasa' == $_POST['rs'])
        {
            $sobretasa = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_dscto_condicionado' == $_POST['rs'])
        {
            $dscto_condicionado = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_total' == $_POST['rs'])
        {
            $total = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_letras' == $_POST['rs'])
        {
            $letras = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_total_debito' == $_POST['rs'])
        {
            $total_debito = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_total_credito' == $_POST['rs'])
        {
            $total_credito = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_detalle_contables' == $_POST['rs'])
        {
            $detalle_contables = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ajuste_auto' == $_POST['rs'])
        {
            $ajuste_auto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ajuste_pos' == $_POST['rs'])
        {
            $ajuste_pos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ajuste_neg' == $_POST['rs'])
        {
            $ajuste_neg = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_art' == $_POST['rs'])
        {
            $virtual_art = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_exs' == $_POST['rs'])
        {
            $exs = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_und_virtual' == $_POST['rs'])
        {
            $und_virtual = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_cant' == $_POST['rs'])
        {
            $virtual_cant = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_valor' == $_POST['rs'])
        {
            $virtual_valor = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_dscto' == $_POST['rs'])
        {
            $virtual_dscto = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_vehiculo_placa' == $_POST['rs'])
        {
            $vehiculo_placa = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos' == $_POST['rs'])
        {
            $btn_articulo_atributos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo' == $_POST['rs'])
        {
            $btn_articulo_atributos_vehiculo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_lote' == $_POST['rs'])
        {
            $virtual_lote = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_fechav' == $_POST['rs'])
        {
            $virtual_fechav = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_sub' == $_POST['rs'])
        {
            $virtual_sub = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_boton_insertar' == $_POST['rs'])
        {
            $boton_insertar = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_virtual_color' == $_POST['rs'])
        {
            $virtual_color = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_detalle_causa' == $_POST['rs'])
        {
            $detalle_causa = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_det_conorden' == $_POST['rs'])
        {
            $det_conorden = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_flete' == $_POST['rs'])
        {
            $flete = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ivaflete' == $_POST['rs'])
        {
            $ivaflete = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_rete_flete' == $_POST['rs'])
        {
            $rete_flete = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_flete_contra' == $_POST['rs'])
        {
            $flete_contra = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_identificaoc' == $_POST['rs'])
        {
            $identificaoc = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_seguro' == $_POST['rs'])
        {
            $seguro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ivaseguro' == $_POST['rs'])
        {
            $ivaseguro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_rete_seguro' == $_POST['rs'])
        {
            $rete_seguro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_dpp' == $_POST['rs'])
        {
            $dpp = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_state' == $_POST['rs'])
        {
            $state = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_acarreos' == $_POST['rs'])
        {
            $acarreos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_iva_acarreo' == $_POST['rs'])
        {
            $iva_acarreo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_rete_acarreo' == $_POST['rs'])
        {
            $rete_acarreo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_id' == $_POST['rs'])
        {
            $id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_estado' == $_POST['rs'])
        {
            $estado = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_flete_en_costo' == $_POST['rs'])
        {
            $flete_en_costo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_saldo_credito' == $_POST['rs'])
        {
            $saldo_credito = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_cruce_anti_pro' == $_POST['rs'])
        {
            $cruce_anti_pro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_prorrat' == $_POST['rs'])
        {
            $prorrat = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_doc' == $_POST['rs'])
        {
            $doc = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_usuariocausacion' == $_POST['rs'])
        {
            $usuariocausacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_usuario' == $_POST['rs'])
        {
            $usuario = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ccostos' == $_POST['rs'])
        {
            $ccostos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_ofsolicita' == $_POST['rs'])
        {
            $ofsolicita = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_pedido' == $_POST['rs'])
        {
            $pedido = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_descripcion_mov' == $_POST['rs'])
        {
            $descripcion_mov = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_prefijo' == $_POST['rs'])
        {
            $prefijo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_af' == $_POST['rs'])
        {
            $af = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_validate_asientos' == $_POST['rs'])
        {
            $asientos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_refresh_subcentro' == $_POST['rs'])
        {
            $subcentro = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_causacion_sin_oc_mob_refresh_proveedorid' == $_POST['rs'])
        {
            $proveedorid = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_causacion_sin_oc_mob_refresh_virtual_art' == $_POST['rs'])
        {
            $virtual_art = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid' == $_POST['rs'])
        {
            $proveedorid = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_causacion_sin_oc_mob_event_acuse_rec_onclick' == $_POST['rs'])
        {
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][0]);
        }
        if ('ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick' == $_POST['rs'])
        {
            $flat_mandatario = NM_utf8_urldecode($_POST['rsargs'][0]);
            $prov_mandante = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange' == $_POST['rs'])
        {
            $mov_dinamico = NM_utf8_urldecode($_POST['rsargs'][0]);
            $prefijo = NM_utf8_urldecode($_POST['rsargs'][1]);
            $descripcion_mov = NM_utf8_urldecode($_POST['rsargs'][2]);
            $pedido = NM_utf8_urldecode($_POST['rsargs'][3]);
            $ccostos = NM_utf8_urldecode($_POST['rsargs'][4]);
            $ofsolicita = NM_utf8_urldecode($_POST['rsargs'][5]);
            $usuario = NM_utf8_urldecode($_POST['rsargs'][6]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][7]);
        }
        if ('ajax_causacion_sin_oc_mob_event_proveedorid_onchange' == $_POST['rs'])
        {
            $proveedorid = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cond_pago = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta = NM_utf8_urldecode($_POST['rsargs'][2]);
            $dpp_porcentaje = NM_utf8_urldecode($_POST['rsargs'][3]);
            $anticipos_pendientes = NM_utf8_urldecode($_POST['rsargs'][4]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][5]);
        }
        if ('ajax_causacion_sin_oc_mob_event_virtual_art_onchange' == $_POST['rs'])
        {
            $virtual_art = NM_utf8_urldecode($_POST['rsargs'][0]);
            $und_virtual = NM_utf8_urldecode($_POST['rsargs'][1]);
            $id = NM_utf8_urldecode($_POST['rsargs'][2]);
            $exs = NM_utf8_urldecode($_POST['rsargs'][3]);
            $virtual_valor = NM_utf8_urldecode($_POST['rsargs'][4]);
            $virtual_lote = NM_utf8_urldecode($_POST['rsargs'][5]);
            $virtual_fechav = NM_utf8_urldecode($_POST['rsargs'][6]);
            $btn_articulo_atributos = NM_utf8_urldecode($_POST['rsargs'][7]);
            $btn_articulo_atributos_vehiculo = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
        }
        if ('ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick' == $_POST['rs'])
        {
            $virtual_art = NM_utf8_urldecode($_POST['rsargs'][0]);
            $und_virtual = NM_utf8_urldecode($_POST['rsargs'][1]);
            $virtual_cant = NM_utf8_urldecode($_POST['rsargs'][2]);
            $virtual_valor = NM_utf8_urldecode($_POST['rsargs'][3]);
            $virtual_dscto = NM_utf8_urldecode($_POST['rsargs'][4]);
            $virtual_lote = NM_utf8_urldecode($_POST['rsargs'][5]);
            $virtual_fechav = NM_utf8_urldecode($_POST['rsargs'][6]);
            $vehiculo_placa = NM_utf8_urldecode($_POST['rsargs'][7]);
            $virtual_color = NM_utf8_urldecode($_POST['rsargs'][8]);
            $virtual_sub = NM_utf8_urldecode($_POST['rsargs'][9]);
            $compras_multisede = NM_utf8_urldecode($_POST['rsargs'][10]);
            $state = NM_utf8_urldecode($_POST['rsargs'][11]);
            $id = NM_utf8_urldecode($_POST['rsargs'][12]);
            $pedido = NM_utf8_urldecode($_POST['rsargs'][13]);
            $btn_articulo_atributos = NM_utf8_urldecode($_POST['rsargs'][14]);
            $dpp_porcentaje = NM_utf8_urldecode($_POST['rsargs'][15]);
            $valorbruto = NM_utf8_urldecode($_POST['rsargs'][16]);
            $base_calculo = NM_utf8_urldecode($_POST['rsargs'][17]);
            $total = NM_utf8_urldecode($_POST['rsargs'][18]);
            $descuento = NM_utf8_urldecode($_POST['rsargs'][19]);
            $iva = NM_utf8_urldecode($_POST['rsargs'][20]);
            $letras = NM_utf8_urldecode($_POST['rsargs'][21]);
            $dscto_condicionado = NM_utf8_urldecode($_POST['rsargs'][22]);
            $reteiva = NM_utf8_urldecode($_POST['rsargs'][23]);
            $reteica = NM_utf8_urldecode($_POST['rsargs'][24]);
            $retefuente = NM_utf8_urldecode($_POST['rsargs'][25]);
            $cant_items = NM_utf8_urldecode($_POST['rsargs'][26]);
            $imp_consumo = NM_utf8_urldecode($_POST['rsargs'][27]);
            $sobretasa = NM_utf8_urldecode($_POST['rsargs'][28]);
            $ajuste_pos = NM_utf8_urldecode($_POST['rsargs'][29]);
            $ajuste_neg = NM_utf8_urldecode($_POST['rsargs'][30]);
            $por_dsctogeneral = NM_utf8_urldecode($_POST['rsargs'][31]);
            $ofsolicita = NM_utf8_urldecode($_POST['rsargs'][32]);
            $total_debito = NM_utf8_urldecode($_POST['rsargs'][33]);
            $total_credito = NM_utf8_urldecode($_POST['rsargs'][34]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][35]);
        }
        if ('ajax_causacion_sin_oc_mob_autocomp_proveedorid' == $_POST['rs'])
        {
            $proveedorid = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_autocomp_prefijo' == $_POST['rs'])
        {
            $prefijo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_autocomp_prov_mandante' == $_POST['rs'])
        {
            $prov_mandante = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_autocomp_virtual_art' == $_POST['rs'])
        {
            $virtual_art = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_causacion_sin_oc_mob_submit_form' == $_POST['rs'])
        {
            $serial = NM_utf8_urldecode($_POST['rsargs'][0]);
            $doc_equivalente = NM_utf8_urldecode($_POST['rsargs'][1]);
            $fechacausacion = NM_utf8_urldecode($_POST['rsargs'][2]);
            $fecha_limite = NM_utf8_urldecode($_POST['rsargs'][3]);
            $subcentro = NM_utf8_urldecode($_POST['rsargs'][4]);
            $mov_dinamico = NM_utf8_urldecode($_POST['rsargs'][5]);
            $compras_multisede = NM_utf8_urldecode($_POST['rsargs'][6]);
            $observacion = NM_utf8_urldecode($_POST['rsargs'][7]);
            $redondear_total = NM_utf8_urldecode($_POST['rsargs'][8]);
            $prefijo_man = NM_utf8_urldecode($_POST['rsargs'][9]);
            $proveedorid = NM_utf8_urldecode($_POST['rsargs'][10]);
            $factura_proveedor = NM_utf8_urldecode($_POST['rsargs'][11]);
            $fecha_facturap = NM_utf8_urldecode($_POST['rsargs'][12]);
            $cuenta = NM_utf8_urldecode($_POST['rsargs'][13]);
            $cond_pago = NM_utf8_urldecode($_POST['rsargs'][14]);
            $dpp_porcentaje = NM_utf8_urldecode($_POST['rsargs'][15]);
            $por_dsctogeneral = NM_utf8_urldecode($_POST['rsargs'][16]);
            $reteica_new = NM_utf8_urldecode($_POST['rsargs'][17]);
            $flat_mandatario = NM_utf8_urldecode($_POST['rsargs'][18]);
            $prov_mandante = NM_utf8_urldecode($_POST['rsargs'][19]);
            $cta_banc = NM_utf8_urldecode($_POST['rsargs'][20]);
            $anticipos_pendientes = NM_utf8_urldecode($_POST['rsargs'][21]);
            $anticipo = NM_utf8_urldecode($_POST['rsargs'][22]);
            $rete_laboral = NM_utf8_urldecode($_POST['rsargs'][23]);
            $iva_costo = NM_utf8_urldecode($_POST['rsargs'][24]);
            $cant_items = NM_utf8_urldecode($_POST['rsargs'][25]);
            $retefuente = NM_utf8_urldecode($_POST['rsargs'][26]);
            $reteiva = NM_utf8_urldecode($_POST['rsargs'][27]);
            $reteica = NM_utf8_urldecode($_POST['rsargs'][28]);
            $valorbruto = NM_utf8_urldecode($_POST['rsargs'][29]);
            $descuento = NM_utf8_urldecode($_POST['rsargs'][30]);
            $base_calculo = NM_utf8_urldecode($_POST['rsargs'][31]);
            $iva = NM_utf8_urldecode($_POST['rsargs'][32]);
            $imp_consumo = NM_utf8_urldecode($_POST['rsargs'][33]);
            $sobretasa = NM_utf8_urldecode($_POST['rsargs'][34]);
            $dscto_condicionado = NM_utf8_urldecode($_POST['rsargs'][35]);
            $total = NM_utf8_urldecode($_POST['rsargs'][36]);
            $letras = NM_utf8_urldecode($_POST['rsargs'][37]);
            $total_debito = NM_utf8_urldecode($_POST['rsargs'][38]);
            $total_credito = NM_utf8_urldecode($_POST['rsargs'][39]);
            $detalle_contables = NM_utf8_urldecode($_POST['rsargs'][40]);
            $ajuste_auto = NM_utf8_urldecode($_POST['rsargs'][41]);
            $ajuste_pos = NM_utf8_urldecode($_POST['rsargs'][42]);
            $ajuste_neg = NM_utf8_urldecode($_POST['rsargs'][43]);
            $virtual_art = NM_utf8_urldecode($_POST['rsargs'][44]);
            $exs = NM_utf8_urldecode($_POST['rsargs'][45]);
            $und_virtual = NM_utf8_urldecode($_POST['rsargs'][46]);
            $virtual_cant = NM_utf8_urldecode($_POST['rsargs'][47]);
            $virtual_valor = NM_utf8_urldecode($_POST['rsargs'][48]);
            $virtual_dscto = NM_utf8_urldecode($_POST['rsargs'][49]);
            $vehiculo_placa = NM_utf8_urldecode($_POST['rsargs'][50]);
            $btn_articulo_atributos = NM_utf8_urldecode($_POST['rsargs'][51]);
            $btn_articulo_atributos_vehiculo = NM_utf8_urldecode($_POST['rsargs'][52]);
            $virtual_lote = NM_utf8_urldecode($_POST['rsargs'][53]);
            $virtual_fechav = NM_utf8_urldecode($_POST['rsargs'][54]);
            $virtual_sub = NM_utf8_urldecode($_POST['rsargs'][55]);
            $boton_insertar = NM_utf8_urldecode($_POST['rsargs'][56]);
            $virtual_color = NM_utf8_urldecode($_POST['rsargs'][57]);
            $flete = NM_utf8_urldecode($_POST['rsargs'][58]);
            $ivaflete = NM_utf8_urldecode($_POST['rsargs'][59]);
            $rete_flete = NM_utf8_urldecode($_POST['rsargs'][60]);
            $flete_contra = NM_utf8_urldecode($_POST['rsargs'][61]);
            $identificaoc = NM_utf8_urldecode($_POST['rsargs'][62]);
            $seguro = NM_utf8_urldecode($_POST['rsargs'][63]);
            $ivaseguro = NM_utf8_urldecode($_POST['rsargs'][64]);
            $rete_seguro = NM_utf8_urldecode($_POST['rsargs'][65]);
            $dpp = NM_utf8_urldecode($_POST['rsargs'][66]);
            $state = NM_utf8_urldecode($_POST['rsargs'][67]);
            $acarreos = NM_utf8_urldecode($_POST['rsargs'][68]);
            $iva_acarreo = NM_utf8_urldecode($_POST['rsargs'][69]);
            $rete_acarreo = NM_utf8_urldecode($_POST['rsargs'][70]);
            $id = NM_utf8_urldecode($_POST['rsargs'][71]);
            $estado = NM_utf8_urldecode($_POST['rsargs'][72]);
            $flete_en_costo = NM_utf8_urldecode($_POST['rsargs'][73]);
            $saldo_credito = NM_utf8_urldecode($_POST['rsargs'][74]);
            $doc = NM_utf8_urldecode($_POST['rsargs'][75]);
            $usuariocausacion = NM_utf8_urldecode($_POST['rsargs'][76]);
            $usuario = NM_utf8_urldecode($_POST['rsargs'][77]);
            $ccostos = NM_utf8_urldecode($_POST['rsargs'][78]);
            $ofsolicita = NM_utf8_urldecode($_POST['rsargs'][79]);
            $pedido = NM_utf8_urldecode($_POST['rsargs'][80]);
            $descripcion_mov = NM_utf8_urldecode($_POST['rsargs'][81]);
            $prefijo = NM_utf8_urldecode($_POST['rsargs'][82]);
            $ul_info_doc = NM_utf8_urldecode($_POST['rsargs'][83]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][84]);
            $nmgp_url_saida = NM_utf8_urldecode($_POST['rsargs'][85]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][86]);
            $nmgp_ancora = NM_utf8_urldecode($_POST['rsargs'][87]);
            $nmgp_num_form = NM_utf8_urldecode($_POST['rsargs'][88]);
            $nmgp_parms = NM_utf8_urldecode($_POST['rsargs'][89]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][90]);
            $csrf_token = NM_utf8_urldecode($_POST['rsargs'][91]);
        }
        if ('ajax_causacion_sin_oc_mob_navigate_form' == $_POST['rs'])
        {
            $id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][2]);
            $nmgp_ordem = NM_utf8_urldecode($_POST['rsargs'][3]);
            $nmgp_arg_dyn_search = NM_utf8_urldecode($_POST['rsargs'][4]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][5]);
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
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['lig_edit_lookup']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['lig_edit_lookup']     = false;
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['lig_edit_lookup_cb']  = '';
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['lig_edit_lookup_row'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_call']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_call'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_proc']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_proc'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_insert']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_insert'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_update']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_update'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_delete']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_delete'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_btn_nav']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_form_btn_nav'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_grid_edit']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_grid_edit'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_grid_edit_link']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_grid_edit_link'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_qtd_reg']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_qtd_reg'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_tp_pag']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_liga_tp_pag'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_modal']))
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_modal'] = isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'];
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_proc'])
    {
        return;
    }
    if (isset($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_parms']))
    { 
        $tmp_nmgp_parms = '';
        if (isset($nmgp_parms) && '' != $nmgp_parms)
        {
            $tmp_nmgp_parms = $nmgp_parms . '?@?';
        }
        $nmgp_parms = $tmp_nmgp_parms . $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_parms'];
        unset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_parms']);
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
               nm_limpa_str_causacion_sin_oc_mob($cadapar[1]);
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
        if (isset($encabezado)) 
        {
            $_SESSION['encabezado'] = $encabezado;
        }
        if (isset($sqlcc)) 
        {
            $_SESSION['sqlcc'] = $sqlcc;
        }
        if (isset($usr_login)) 
        {
            $_SESSION['usr_login'] = $usr_login;
        }
        if (isset($usr_empresa)) 
        {
            $_SESSION['usr_empresa'] = $usr_empresa;
        }
        if (isset($nit_emp)) 
        {
            $_SESSION['nit_emp'] = $nit_emp;
        }
        if (isset($type_conf)) 
        {
            $_SESSION['type_conf'] = $type_conf;
        }
        if (isset($variable_rem)) 
        {
            $_SESSION['variable_rem'] = $variable_rem;
        }
        if (isset($new_mod_emp)) 
        {
            $_SESSION['new_mod_emp'] = $new_mod_emp;
        }
        if (isset($id_tmp)) 
        {
            $_SESSION['id_tmp'] = $id_tmp;
        }
        if (isset($fa_compras)) 
        {
            $_SESSION['fa_compras'] = $fa_compras;
        }
        if (isset($busqueda)) 
        {
            $_SESSION['busqueda'] = $busqueda;
        }
        if (isset($pedido_oc)) 
        {
            $_SESSION['pedido_oc'] = $pedido_oc;
        }
        if (isset($sqlpref)) 
        {
            $_SESSION['sqlpref'] = $sqlpref;
        }
    } 
    elseif (isset($script_case_init) && !empty($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['parms']))
    {
        if (!isset($nmgp_opcao) || ($nmgp_opcao != "incluir" && $nmgp_opcao != "novo" && $nmgp_opcao != "recarga" && $nmgp_opcao != "muda_form"))
        {
            $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['parms']);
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
    if (isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu']))
    {
        $salva_iframe = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu'];
        unset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu']);
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe']))
    {
        $salva_run = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'];
        unset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "causacion_sin_oc_mob";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'causacion_sin_oc_mob' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu']  = true;
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['mostra_cab']   = "S";
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe']   = "N";
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'] = "";
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe']  = $salva_run;
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['iframe_menu'] = $salva_iframe;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['db_changed']))
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['db_changed'] = false;
    }
    if (isset($_GET['nmgp_outra_jan']) && 'true' == $_GET['nmgp_outra_jan'] && isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'])
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['db_changed'] = false;
    }

    if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'causacion_sin_oc_mob')
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'] = true;
         unset($_SESSION['scriptcase']['sc_outra_jan']);
    }
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        if (isset($nmgp_url_saida) && $nmgp_url_saida == "modal")
        {
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_modal'] = true;
            $nm_url_saida = "causacion_sin_oc_mob_fim.php"; 
        }
        $nm_apl_dependente = 0;
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'] = true;
    }
    if (!isset($nm_apl_dependente)) {
        $nm_apl_dependente = 0;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['initialize']))
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['initialize'] = true;
    }
    elseif (!isset($_SERVER['HTTP_REFERER']))
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['initialize'] = false;
    }
    elseif (false === strpos($_SERVER['HTTP_REFERER'], '/causacion_sin_oc/'))
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['initialize'] = true;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['initialize'] = false;
    }

    if (isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['first_time']))
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['first_time'] = false;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['first_time'] = true;
    }

    $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['menu_desenv'] = false;   
    if (!defined("SC_ERROR_HANDLER"))
    {
        define("SC_ERROR_HANDLER", 1);
    }
    include_once(dirname(__FILE__) . "/causacion_sin_oc_mob_erro.php");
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
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['opcao'] = $nmgp_opcao ; 
        }
        if (isset($_POST["encabezado"])) 
        {
            $_SESSION['encabezado'] = $_POST["encabezado"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['encabezado']);
        }
        if (isset($_GET["encabezado"])) 
        {
            $_SESSION['encabezado'] = $_GET["encabezado"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['encabezado']);
        }
        if (isset($_POST["sqlcc"])) 
        {
            $_SESSION['sqlcc'] = $_POST["sqlcc"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['sqlcc']);
        }
        if (isset($_GET["sqlcc"])) 
        {
            $_SESSION['sqlcc'] = $_GET["sqlcc"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['sqlcc']);
        }
        if (isset($_POST["usr_login"])) 
        {
            $_SESSION['usr_login'] = $_POST["usr_login"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['usr_login']);
        }
        if (isset($_GET["usr_login"])) 
        {
            $_SESSION['usr_login'] = $_GET["usr_login"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['usr_login']);
        }
        if (isset($_POST["usr_empresa"])) 
        {
            $_SESSION['usr_empresa'] = $_POST["usr_empresa"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['usr_empresa']);
        }
        if (isset($_GET["usr_empresa"])) 
        {
            $_SESSION['usr_empresa'] = $_GET["usr_empresa"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['usr_empresa']);
        }
        if (isset($_POST["nit_emp"])) 
        {
            $_SESSION['nit_emp'] = $_POST["nit_emp"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['nit_emp']);
        }
        if (isset($_GET["nit_emp"])) 
        {
            $_SESSION['nit_emp'] = $_GET["nit_emp"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['nit_emp']);
        }
        if (isset($_POST["type_conf"])) 
        {
            $_SESSION['type_conf'] = $_POST["type_conf"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['type_conf']);
        }
        if (isset($_GET["type_conf"])) 
        {
            $_SESSION['type_conf'] = $_GET["type_conf"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['type_conf']);
        }
        if (isset($_POST["variable_rem"])) 
        {
            $_SESSION['variable_rem'] = $_POST["variable_rem"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['variable_rem']);
        }
        if (isset($_GET["variable_rem"])) 
        {
            $_SESSION['variable_rem'] = $_GET["variable_rem"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['variable_rem']);
        }
        if (isset($_POST["new_mod_emp"])) 
        {
            $_SESSION['new_mod_emp'] = $_POST["new_mod_emp"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['new_mod_emp']);
        }
        if (isset($_GET["new_mod_emp"])) 
        {
            $_SESSION['new_mod_emp'] = $_GET["new_mod_emp"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['new_mod_emp']);
        }
        if (isset($_POST["id_tmp"])) 
        {
            $_SESSION['id_tmp'] = $_POST["id_tmp"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['id_tmp']);
        }
        if (isset($_GET["id_tmp"])) 
        {
            $_SESSION['id_tmp'] = $_GET["id_tmp"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['id_tmp']);
        }
        if (isset($_POST["fa_compras"])) 
        {
            $_SESSION['fa_compras'] = $_POST["fa_compras"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['fa_compras']);
        }
        if (isset($_GET["fa_compras"])) 
        {
            $_SESSION['fa_compras'] = $_GET["fa_compras"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['fa_compras']);
        }
        if (isset($_POST["busqueda"])) 
        {
            $_SESSION['busqueda'] = $_POST["busqueda"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['busqueda']);
        }
        if (isset($_GET["busqueda"])) 
        {
            $_SESSION['busqueda'] = $_GET["busqueda"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['busqueda']);
        }
        if (isset($_POST["pedido_oc"])) 
        {
            $_SESSION['pedido_oc'] = $_POST["pedido_oc"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['pedido_oc']);
        }
        if (isset($_GET["pedido_oc"])) 
        {
            $_SESSION['pedido_oc'] = $_GET["pedido_oc"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['pedido_oc']);
        }
        if (isset($_POST["sqlpref"])) 
        {
            $_SESSION['sqlpref'] = $_POST["sqlpref"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['sqlpref']);
        }
        if (isset($_GET["sqlpref"])) 
        {
            $_SESSION['sqlpref'] = $_GET["sqlpref"];
            nm_limpa_str_causacion_sin_oc_mob($_SESSION['sqlpref']);
        }
        if (!empty($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_redirect_apl']))
        {
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_redirect_apl']; 
            $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_redirect_tp']; 
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_redirect_apl'] = "";
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_redirect_tp'] = "";
            $nm_url_saida = "causacion_sin_oc_mob_fim.php"; 
        }
        elseif (isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'] == 'true')
        {
               $nm_url_saida = "causacion_sin_oc_mob_fim.php"; 
        }
        elseif ($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "R")
        {
           $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
           $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida); 
            $nm_saida_global = $nm_url_saida;
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'] = $nmgp_url_saida ; 
            } 
            if (!empty($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'])) 
            {
                $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'] . "?script_case_init=" . $script_case_init;  
                $nm_apl_dependente = 1 ; 
                $nm_saida_global = $nm_url_saida;
            } 
            if ($nm_apl_dependente != 1) 
            { 
                $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] = "N"; 
            } 
            if ($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "R" && (!isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_call']) || !$_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['embutida_call']))
            { 
                $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
                $nm_url_saida = "causacion_sin_oc_mob_fim.php"; 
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
        if (empty($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_tp']) && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "R")
        {
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_php'] = $nm_url_saida;
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_apl'] = $nm_saida_global;
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_ss']  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_dep'] = $nm_apl_dependente;
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_tp']  = (isset($_SESSION['scriptcase']['sc_tp_saida'])) ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
        }
        $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_php'];
        $nm_saida_global = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_php'];
        $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_dep'];
        if ($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "R" && !empty($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_ss'])) 
        { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_ss'];
            $_SESSION['scriptcase']['sc_tp_saida']  = $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['volta_tp'];
        } 
        if ($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] == "R") 
        { 
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['retorno_edit'] = $nmgp_url_saida . "?script_case_init=" . $script_case_init; 
            } 
        } 
        if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['run_iframe'] != "R") 
        { 
            $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['menu_desenv'] = true;   
        } 
    }
    if (isset($nmgp_redir)) 
    { 
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['redir'] = $nmgp_redir;   
    } 
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'] = true;
         if ($nmgp_url_saida == "modal")
         {
             $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_modal'] = true;
             $nm_url_saida = "causacion_sin_oc_mob_fim.php"; 
         }
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['causacion_sin_oc_mob']['sc_outra_jan'])
    {
        $nm_apl_dependente = 0;
    }
    $GLOBALS["NM_ERRO_IBASE"] = 0;  
    $inicial_causacion_sin_oc_mob = new causacion_sin_oc_mob_edit();
    $inicial_causacion_sin_oc_mob->inicializa();

    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html'] = array();
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['doc_equivalente'] = " onClick=\"\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['subcentro'] = "class=\"sc-js-input scFormObjectOdd css_subcentro_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_subcentro\" name=\"subcentro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['mov_dinamico'] = "class=\"sc-js-input scFormObjectOdd css_mov_dinamico_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_mov_dinamico\" name=\"mov_dinamico\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['compras_multisede'] = " onClick=\"\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['redondear_total'] = " onClick=\"\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['prefijo_man'] = "class=\"sc-js-input scFormObjectOdd css_prefijo_man_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_prefijo_man\" name=\"prefijo_man\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['cuenta'] = "class=\"sc-js-input scFormObjectOdd css_cuenta_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_cuenta\" name=\"cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['reteica_new'] = "class=\"sc-js-input scFormObjectOdd css_reteica_new_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_reteica_new\" name=\"reteica_new\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['flat_mandatario'] = " onClick=\"do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick();\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['cta_banc'] = "class=\"sc-js-input scFormObjectOdd css_cta_banc_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_cta_banc\" name=\"cta_banc\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['iva_costo'] = " onClick=\"\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['ajuste_auto'] = " onClick=\"\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['und_virtual'] = "class=\"sc-js-input scFormObjectOdd css_und_virtual_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_und_virtual\" name=\"und_virtual\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['vehiculo_placa'] = "class=\"sc-js-input scFormObjectOdd css_vehiculo_placa_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_vehiculo_placa\" name=\"vehiculo_placa\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['virtual_sub'] = "class=\"sc-js-input scFormObjectOdd css_virtual_sub_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_virtual_sub\" name=\"virtual_sub\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['ivaflete'] = "class=\"sc-js-input scFormObjectOdd css_ivaflete_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_ivaflete\" name=\"ivaflete\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['rete_flete'] = "class=\"sc-js-input scFormObjectOdd css_rete_flete_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_rete_flete\" name=\"rete_flete\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['ivaseguro'] = "class=\"sc-js-input scFormObjectOdd css_ivaseguro_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_ivaseguro\" name=\"ivaseguro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['rete_seguro'] = "class=\"sc-js-input scFormObjectOdd css_rete_seguro_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_rete_seguro\" name=\"rete_seguro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['iva_acarreo'] = "class=\"sc-js-input scFormObjectOdd css_iva_acarreo_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_iva_acarreo\" name=\"iva_acarreo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['rete_acarreo'] = "class=\"sc-js-input scFormObjectOdd css_rete_acarreo_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_rete_acarreo\" name=\"rete_acarreo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['flete_en_costo'] = " onClick=\"\" ";
    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['select_html']['ofsolicita'] = "class=\"sc-js-input scFormObjectOdd css_ofsolicita_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_ofsolicita\" name=\"ofsolicita\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";

    if (!defined('SC_SAJAX_LOADED'))
    {
        include_once(dirname(__FILE__) . '/causacion_sin_oc_mob_sajax.php');
        define('SC_SAJAX_LOADED', 'YES');
    }
    if (!class_exists('Services_JSON'))
    {
        include_once(dirname(__FILE__) . '/causacion_sin_oc_mob_json.php');
    }
    $sajax_request_type = "POST";
    sajax_init();
    //$sajax_debug_mode = 1;
    sajax_export("ajax_causacion_sin_oc_mob_validate_serial");
    sajax_export("ajax_causacion_sin_oc_mob_validate_doc_equivalente");
    sajax_export("ajax_causacion_sin_oc_mob_validate_fechacausacion");
    sajax_export("ajax_causacion_sin_oc_mob_validate_fecha_limite");
    sajax_export("ajax_causacion_sin_oc_mob_validate_subcentro");
    sajax_export("ajax_causacion_sin_oc_mob_validate_mov_dinamico");
    sajax_export("ajax_causacion_sin_oc_mob_validate_compras_multisede");
    sajax_export("ajax_causacion_sin_oc_mob_validate_observacion");
    sajax_export("ajax_causacion_sin_oc_mob_validate_redondear_total");
    sajax_export("ajax_causacion_sin_oc_mob_validate_prefijo_man");
    sajax_export("ajax_causacion_sin_oc_mob_validate_proveedorid");
    sajax_export("ajax_causacion_sin_oc_mob_validate_factura_proveedor");
    sajax_export("ajax_causacion_sin_oc_mob_validate_fecha_facturap");
    sajax_export("ajax_causacion_sin_oc_mob_validate_cuenta");
    sajax_export("ajax_causacion_sin_oc_mob_validate_cond_pago");
    sajax_export("ajax_causacion_sin_oc_mob_validate_dpp_porcentaje");
    sajax_export("ajax_causacion_sin_oc_mob_validate_por_dsctogeneral");
    sajax_export("ajax_causacion_sin_oc_mob_validate_reteica_new");
    sajax_export("ajax_causacion_sin_oc_mob_validate_flat_mandatario");
    sajax_export("ajax_causacion_sin_oc_mob_validate_prov_mandante");
    sajax_export("ajax_causacion_sin_oc_mob_validate_cta_banc");
    sajax_export("ajax_causacion_sin_oc_mob_validate_anticipos_pendientes");
    sajax_export("ajax_causacion_sin_oc_mob_validate_anticipo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_rete_laboral");
    sajax_export("ajax_causacion_sin_oc_mob_validate_iva_costo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_cant_items");
    sajax_export("ajax_causacion_sin_oc_mob_validate_retefuente");
    sajax_export("ajax_causacion_sin_oc_mob_validate_reteiva");
    sajax_export("ajax_causacion_sin_oc_mob_validate_reteica");
    sajax_export("ajax_causacion_sin_oc_mob_validate_valorbruto");
    sajax_export("ajax_causacion_sin_oc_mob_validate_descuento");
    sajax_export("ajax_causacion_sin_oc_mob_validate_base_calculo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_iva");
    sajax_export("ajax_causacion_sin_oc_mob_validate_imp_consumo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_sobretasa");
    sajax_export("ajax_causacion_sin_oc_mob_validate_dscto_condicionado");
    sajax_export("ajax_causacion_sin_oc_mob_validate_total");
    sajax_export("ajax_causacion_sin_oc_mob_validate_letras");
    sajax_export("ajax_causacion_sin_oc_mob_validate_total_debito");
    sajax_export("ajax_causacion_sin_oc_mob_validate_total_credito");
    sajax_export("ajax_causacion_sin_oc_mob_validate_detalle_contables");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ajuste_auto");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ajuste_pos");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ajuste_neg");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_art");
    sajax_export("ajax_causacion_sin_oc_mob_validate_exs");
    sajax_export("ajax_causacion_sin_oc_mob_validate_und_virtual");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_cant");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_valor");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_dscto");
    sajax_export("ajax_causacion_sin_oc_mob_validate_vehiculo_placa");
    sajax_export("ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos");
    sajax_export("ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_lote");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_fechav");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_sub");
    sajax_export("ajax_causacion_sin_oc_mob_validate_boton_insertar");
    sajax_export("ajax_causacion_sin_oc_mob_validate_virtual_color");
    sajax_export("ajax_causacion_sin_oc_mob_validate_detalle_causa");
    sajax_export("ajax_causacion_sin_oc_mob_validate_det_conorden");
    sajax_export("ajax_causacion_sin_oc_mob_validate_flete");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ivaflete");
    sajax_export("ajax_causacion_sin_oc_mob_validate_rete_flete");
    sajax_export("ajax_causacion_sin_oc_mob_validate_flete_contra");
    sajax_export("ajax_causacion_sin_oc_mob_validate_identificaoc");
    sajax_export("ajax_causacion_sin_oc_mob_validate_seguro");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ivaseguro");
    sajax_export("ajax_causacion_sin_oc_mob_validate_rete_seguro");
    sajax_export("ajax_causacion_sin_oc_mob_validate_dpp");
    sajax_export("ajax_causacion_sin_oc_mob_validate_state");
    sajax_export("ajax_causacion_sin_oc_mob_validate_acarreos");
    sajax_export("ajax_causacion_sin_oc_mob_validate_iva_acarreo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_rete_acarreo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_id");
    sajax_export("ajax_causacion_sin_oc_mob_validate_estado");
    sajax_export("ajax_causacion_sin_oc_mob_validate_flete_en_costo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_saldo_credito");
    sajax_export("ajax_causacion_sin_oc_mob_validate_cruce_anti_pro");
    sajax_export("ajax_causacion_sin_oc_mob_validate_prorrat");
    sajax_export("ajax_causacion_sin_oc_mob_validate_doc");
    sajax_export("ajax_causacion_sin_oc_mob_validate_usuariocausacion");
    sajax_export("ajax_causacion_sin_oc_mob_validate_usuario");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ccostos");
    sajax_export("ajax_causacion_sin_oc_mob_validate_ofsolicita");
    sajax_export("ajax_causacion_sin_oc_mob_validate_pedido");
    sajax_export("ajax_causacion_sin_oc_mob_validate_descripcion_mov");
    sajax_export("ajax_causacion_sin_oc_mob_validate_prefijo");
    sajax_export("ajax_causacion_sin_oc_mob_validate_af");
    sajax_export("ajax_causacion_sin_oc_mob_validate_asientos");
    sajax_export("ajax_causacion_sin_oc_mob_refresh_subcentro");
    sajax_export("ajax_causacion_sin_oc_mob_refresh_proveedorid");
    sajax_export("ajax_causacion_sin_oc_mob_refresh_virtual_art");
    sajax_export("ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid");
    sajax_export("ajax_causacion_sin_oc_mob_event_acuse_rec_onclick");
    sajax_export("ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick");
    sajax_export("ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange");
    sajax_export("ajax_causacion_sin_oc_mob_event_proveedorid_onchange");
    sajax_export("ajax_causacion_sin_oc_mob_event_virtual_art_onchange");
    sajax_export("ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick");
    sajax_export("ajax_causacion_sin_oc_mob_autocomp_proveedorid");
    sajax_export("ajax_causacion_sin_oc_mob_autocomp_prefijo");
    sajax_export("ajax_causacion_sin_oc_mob_autocomp_prov_mandante");
    sajax_export("ajax_causacion_sin_oc_mob_autocomp_virtual_art");
    sajax_export("ajax_causacion_sin_oc_mob_submit_form");
    sajax_export("ajax_causacion_sin_oc_mob_navigate_form");
    sajax_handle_client_request();

    $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
//
    function nm_limpa_str_causacion_sin_oc_mob(&$str)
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

    function ajax_causacion_sin_oc_mob_validate_serial($serial, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_serial';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'serial' => NM_utf8_urldecode($serial),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_serial

    function ajax_causacion_sin_oc_mob_validate_doc_equivalente($doc_equivalente, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_doc_equivalente';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'doc_equivalente' => NM_utf8_urldecode($doc_equivalente),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_doc_equivalente

    function ajax_causacion_sin_oc_mob_validate_fechacausacion($fechacausacion, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_fechacausacion';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'fechacausacion' => NM_utf8_urldecode($fechacausacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_fechacausacion

    function ajax_causacion_sin_oc_mob_validate_fecha_limite($fecha_limite, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_fecha_limite';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'fecha_limite' => NM_utf8_urldecode($fecha_limite),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_fecha_limite

    function ajax_causacion_sin_oc_mob_validate_subcentro($subcentro, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_subcentro';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'subcentro' => NM_utf8_urldecode($subcentro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_subcentro

    function ajax_causacion_sin_oc_mob_validate_mov_dinamico($mov_dinamico, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_mov_dinamico';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'mov_dinamico' => NM_utf8_urldecode($mov_dinamico),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_mov_dinamico

    function ajax_causacion_sin_oc_mob_validate_compras_multisede($compras_multisede, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_compras_multisede';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'compras_multisede' => NM_utf8_urldecode($compras_multisede),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_compras_multisede

    function ajax_causacion_sin_oc_mob_validate_observacion($observacion, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_observacion';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'observacion' => NM_utf8_urldecode($observacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_observacion

    function ajax_causacion_sin_oc_mob_validate_redondear_total($redondear_total, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_redondear_total';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'redondear_total' => NM_utf8_urldecode($redondear_total),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_redondear_total

    function ajax_causacion_sin_oc_mob_validate_prefijo_man($prefijo_man, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_prefijo_man';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'prefijo_man' => NM_utf8_urldecode($prefijo_man),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_prefijo_man

    function ajax_causacion_sin_oc_mob_validate_proveedorid($proveedorid, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_proveedorid';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'proveedorid' => NM_utf8_urldecode($proveedorid),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_proveedorid

    function ajax_causacion_sin_oc_mob_validate_factura_proveedor($factura_proveedor, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_factura_proveedor';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'factura_proveedor' => NM_utf8_urldecode($factura_proveedor),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_factura_proveedor

    function ajax_causacion_sin_oc_mob_validate_fecha_facturap($fecha_facturap, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_fecha_facturap';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'fecha_facturap' => NM_utf8_urldecode($fecha_facturap),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_fecha_facturap

    function ajax_causacion_sin_oc_mob_validate_cuenta($cuenta, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_cuenta';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'cuenta' => NM_utf8_urldecode($cuenta),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_cuenta

    function ajax_causacion_sin_oc_mob_validate_cond_pago($cond_pago, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_cond_pago';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'cond_pago' => NM_utf8_urldecode($cond_pago),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_cond_pago

    function ajax_causacion_sin_oc_mob_validate_dpp_porcentaje($dpp_porcentaje, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_dpp_porcentaje';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'dpp_porcentaje' => NM_utf8_urldecode($dpp_porcentaje),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_dpp_porcentaje

    function ajax_causacion_sin_oc_mob_validate_por_dsctogeneral($por_dsctogeneral, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_por_dsctogeneral';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'por_dsctogeneral' => NM_utf8_urldecode($por_dsctogeneral),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_por_dsctogeneral

    function ajax_causacion_sin_oc_mob_validate_reteica_new($reteica_new, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_reteica_new';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'reteica_new' => NM_utf8_urldecode($reteica_new),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_reteica_new

    function ajax_causacion_sin_oc_mob_validate_flat_mandatario($flat_mandatario, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_flat_mandatario';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'flat_mandatario' => NM_utf8_urldecode($flat_mandatario),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_flat_mandatario

    function ajax_causacion_sin_oc_mob_validate_prov_mandante($prov_mandante, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_prov_mandante';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'prov_mandante' => NM_utf8_urldecode($prov_mandante),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_prov_mandante

    function ajax_causacion_sin_oc_mob_validate_cta_banc($cta_banc, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_cta_banc';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'cta_banc' => NM_utf8_urldecode($cta_banc),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_cta_banc

    function ajax_causacion_sin_oc_mob_validate_anticipos_pendientes($anticipos_pendientes, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_anticipos_pendientes';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'anticipos_pendientes' => NM_utf8_urldecode($anticipos_pendientes),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_anticipos_pendientes

    function ajax_causacion_sin_oc_mob_validate_anticipo($anticipo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_anticipo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'anticipo' => NM_utf8_urldecode($anticipo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_anticipo

    function ajax_causacion_sin_oc_mob_validate_rete_laboral($rete_laboral, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_rete_laboral';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'rete_laboral' => NM_utf8_urldecode($rete_laboral),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_rete_laboral

    function ajax_causacion_sin_oc_mob_validate_iva_costo($iva_costo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_iva_costo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'iva_costo' => NM_utf8_urldecode($iva_costo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_iva_costo

    function ajax_causacion_sin_oc_mob_validate_cant_items($cant_items, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_cant_items';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'cant_items' => NM_utf8_urldecode($cant_items),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_cant_items

    function ajax_causacion_sin_oc_mob_validate_retefuente($retefuente, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_retefuente';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'retefuente' => NM_utf8_urldecode($retefuente),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_retefuente

    function ajax_causacion_sin_oc_mob_validate_reteiva($reteiva, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_reteiva';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'reteiva' => NM_utf8_urldecode($reteiva),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_reteiva

    function ajax_causacion_sin_oc_mob_validate_reteica($reteica, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_reteica';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'reteica' => NM_utf8_urldecode($reteica),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_reteica

    function ajax_causacion_sin_oc_mob_validate_valorbruto($valorbruto, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_valorbruto';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'valorbruto' => NM_utf8_urldecode($valorbruto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_valorbruto

    function ajax_causacion_sin_oc_mob_validate_descuento($descuento, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_descuento';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'descuento' => NM_utf8_urldecode($descuento),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_descuento

    function ajax_causacion_sin_oc_mob_validate_base_calculo($base_calculo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_base_calculo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'base_calculo' => NM_utf8_urldecode($base_calculo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_base_calculo

    function ajax_causacion_sin_oc_mob_validate_iva($iva, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_iva';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'iva' => NM_utf8_urldecode($iva),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_iva

    function ajax_causacion_sin_oc_mob_validate_imp_consumo($imp_consumo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_imp_consumo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'imp_consumo' => NM_utf8_urldecode($imp_consumo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_imp_consumo

    function ajax_causacion_sin_oc_mob_validate_sobretasa($sobretasa, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_sobretasa';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'sobretasa' => NM_utf8_urldecode($sobretasa),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_sobretasa

    function ajax_causacion_sin_oc_mob_validate_dscto_condicionado($dscto_condicionado, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_dscto_condicionado';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'dscto_condicionado' => NM_utf8_urldecode($dscto_condicionado),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_dscto_condicionado

    function ajax_causacion_sin_oc_mob_validate_total($total, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_total';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'total' => NM_utf8_urldecode($total),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_total

    function ajax_causacion_sin_oc_mob_validate_letras($letras, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_letras';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'letras' => NM_utf8_urldecode($letras),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_letras

    function ajax_causacion_sin_oc_mob_validate_total_debito($total_debito, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_total_debito';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'total_debito' => NM_utf8_urldecode($total_debito),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_total_debito

    function ajax_causacion_sin_oc_mob_validate_total_credito($total_credito, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_total_credito';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'total_credito' => NM_utf8_urldecode($total_credito),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_total_credito

    function ajax_causacion_sin_oc_mob_validate_detalle_contables($detalle_contables, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_detalle_contables';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'detalle_contables' => NM_utf8_urldecode($detalle_contables),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_detalle_contables

    function ajax_causacion_sin_oc_mob_validate_ajuste_auto($ajuste_auto, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ajuste_auto';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ajuste_auto' => NM_utf8_urldecode($ajuste_auto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ajuste_auto

    function ajax_causacion_sin_oc_mob_validate_ajuste_pos($ajuste_pos, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ajuste_pos';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ajuste_pos' => NM_utf8_urldecode($ajuste_pos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ajuste_pos

    function ajax_causacion_sin_oc_mob_validate_ajuste_neg($ajuste_neg, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ajuste_neg';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ajuste_neg' => NM_utf8_urldecode($ajuste_neg),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ajuste_neg

    function ajax_causacion_sin_oc_mob_validate_virtual_art($virtual_art, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_art';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_art' => NM_utf8_urldecode($virtual_art),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_art

    function ajax_causacion_sin_oc_mob_validate_exs($exs, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_exs';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'exs' => NM_utf8_urldecode($exs),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_exs

    function ajax_causacion_sin_oc_mob_validate_und_virtual($und_virtual, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_und_virtual';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'und_virtual' => NM_utf8_urldecode($und_virtual),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_und_virtual

    function ajax_causacion_sin_oc_mob_validate_virtual_cant($virtual_cant, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_cant';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_cant' => NM_utf8_urldecode($virtual_cant),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_cant

    function ajax_causacion_sin_oc_mob_validate_virtual_valor($virtual_valor, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_valor';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_valor' => NM_utf8_urldecode($virtual_valor),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_valor

    function ajax_causacion_sin_oc_mob_validate_virtual_dscto($virtual_dscto, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_dscto';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_dscto' => NM_utf8_urldecode($virtual_dscto),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_dscto

    function ajax_causacion_sin_oc_mob_validate_vehiculo_placa($vehiculo_placa, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_vehiculo_placa';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'vehiculo_placa' => NM_utf8_urldecode($vehiculo_placa),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_vehiculo_placa

    function ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos($btn_articulo_atributos, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_btn_articulo_atributos';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'btn_articulo_atributos' => NM_utf8_urldecode($btn_articulo_atributos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_btn_articulo_atributos

    function ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo($btn_articulo_atributos_vehiculo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_btn_articulo_atributos_vehiculo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'btn_articulo_atributos_vehiculo' => NM_utf8_urldecode($btn_articulo_atributos_vehiculo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_btn_articulo_atributos_vehiculo

    function ajax_causacion_sin_oc_mob_validate_virtual_lote($virtual_lote, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_lote';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_lote' => NM_utf8_urldecode($virtual_lote),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_lote

    function ajax_causacion_sin_oc_mob_validate_virtual_fechav($virtual_fechav, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_fechav';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_fechav' => NM_utf8_urldecode($virtual_fechav),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_fechav

    function ajax_causacion_sin_oc_mob_validate_virtual_sub($virtual_sub, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_sub';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_sub' => NM_utf8_urldecode($virtual_sub),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_sub

    function ajax_causacion_sin_oc_mob_validate_boton_insertar($boton_insertar, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_boton_insertar';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'boton_insertar' => NM_utf8_urldecode($boton_insertar),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_boton_insertar

    function ajax_causacion_sin_oc_mob_validate_virtual_color($virtual_color, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_virtual_color';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_color' => NM_utf8_urldecode($virtual_color),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_virtual_color

    function ajax_causacion_sin_oc_mob_validate_detalle_causa($detalle_causa, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_detalle_causa';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'detalle_causa' => NM_utf8_urldecode($detalle_causa),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_detalle_causa

    function ajax_causacion_sin_oc_mob_validate_det_conorden($det_conorden, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_det_conorden';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'det_conorden' => NM_utf8_urldecode($det_conorden),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_det_conorden

    function ajax_causacion_sin_oc_mob_validate_flete($flete, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_flete';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'flete' => NM_utf8_urldecode($flete),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_flete

    function ajax_causacion_sin_oc_mob_validate_ivaflete($ivaflete, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ivaflete';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ivaflete' => NM_utf8_urldecode($ivaflete),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ivaflete

    function ajax_causacion_sin_oc_mob_validate_rete_flete($rete_flete, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_rete_flete';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'rete_flete' => NM_utf8_urldecode($rete_flete),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_rete_flete

    function ajax_causacion_sin_oc_mob_validate_flete_contra($flete_contra, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_flete_contra';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'flete_contra' => NM_utf8_urldecode($flete_contra),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_flete_contra

    function ajax_causacion_sin_oc_mob_validate_identificaoc($identificaoc, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_identificaoc';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'identificaoc' => NM_utf8_urldecode($identificaoc),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_identificaoc

    function ajax_causacion_sin_oc_mob_validate_seguro($seguro, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_seguro';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'seguro' => NM_utf8_urldecode($seguro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_seguro

    function ajax_causacion_sin_oc_mob_validate_ivaseguro($ivaseguro, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ivaseguro';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ivaseguro' => NM_utf8_urldecode($ivaseguro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ivaseguro

    function ajax_causacion_sin_oc_mob_validate_rete_seguro($rete_seguro, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_rete_seguro';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'rete_seguro' => NM_utf8_urldecode($rete_seguro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_rete_seguro

    function ajax_causacion_sin_oc_mob_validate_dpp($dpp, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_dpp';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'dpp' => NM_utf8_urldecode($dpp),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_dpp

    function ajax_causacion_sin_oc_mob_validate_state($state, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_state';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'state' => NM_utf8_urldecode($state),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_state

    function ajax_causacion_sin_oc_mob_validate_acarreos($acarreos, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_acarreos';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'acarreos' => NM_utf8_urldecode($acarreos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_acarreos

    function ajax_causacion_sin_oc_mob_validate_iva_acarreo($iva_acarreo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_iva_acarreo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'iva_acarreo' => NM_utf8_urldecode($iva_acarreo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_iva_acarreo

    function ajax_causacion_sin_oc_mob_validate_rete_acarreo($rete_acarreo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_rete_acarreo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'rete_acarreo' => NM_utf8_urldecode($rete_acarreo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_rete_acarreo

    function ajax_causacion_sin_oc_mob_validate_id($id, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_id';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'id' => NM_utf8_urldecode($id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_id

    function ajax_causacion_sin_oc_mob_validate_estado($estado, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_estado';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'estado' => NM_utf8_urldecode($estado),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_estado

    function ajax_causacion_sin_oc_mob_validate_flete_en_costo($flete_en_costo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_flete_en_costo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'flete_en_costo' => NM_utf8_urldecode($flete_en_costo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_flete_en_costo

    function ajax_causacion_sin_oc_mob_validate_saldo_credito($saldo_credito, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_saldo_credito';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'saldo_credito' => NM_utf8_urldecode($saldo_credito),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_saldo_credito

    function ajax_causacion_sin_oc_mob_validate_cruce_anti_pro($cruce_anti_pro, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_cruce_anti_pro';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'cruce_anti_pro' => NM_utf8_urldecode($cruce_anti_pro),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_cruce_anti_pro

    function ajax_causacion_sin_oc_mob_validate_prorrat($prorrat, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_prorrat';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'prorrat' => NM_utf8_urldecode($prorrat),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_prorrat

    function ajax_causacion_sin_oc_mob_validate_doc($doc, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_doc';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'doc' => NM_utf8_urldecode($doc),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_doc

    function ajax_causacion_sin_oc_mob_validate_usuariocausacion($usuariocausacion, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_usuariocausacion';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'usuariocausacion' => NM_utf8_urldecode($usuariocausacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_usuariocausacion

    function ajax_causacion_sin_oc_mob_validate_usuario($usuario, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_usuario';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'usuario' => NM_utf8_urldecode($usuario),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_usuario

    function ajax_causacion_sin_oc_mob_validate_ccostos($ccostos, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ccostos';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ccostos' => NM_utf8_urldecode($ccostos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ccostos

    function ajax_causacion_sin_oc_mob_validate_ofsolicita($ofsolicita, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_ofsolicita';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'ofsolicita' => NM_utf8_urldecode($ofsolicita),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_ofsolicita

    function ajax_causacion_sin_oc_mob_validate_pedido($pedido, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_pedido';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'pedido' => NM_utf8_urldecode($pedido),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_pedido

    function ajax_causacion_sin_oc_mob_validate_descripcion_mov($descripcion_mov, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_descripcion_mov';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'descripcion_mov' => NM_utf8_urldecode($descripcion_mov),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_descripcion_mov

    function ajax_causacion_sin_oc_mob_validate_prefijo($prefijo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_prefijo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'prefijo' => NM_utf8_urldecode($prefijo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_prefijo

    function ajax_causacion_sin_oc_mob_validate_af($af, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_af';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'af' => NM_utf8_urldecode($af),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_af

    function ajax_causacion_sin_oc_mob_validate_asientos($asientos, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'validate_asientos';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'asientos' => NM_utf8_urldecode($asientos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_validate_asientos

    function ajax_causacion_sin_oc_mob_refresh_subcentro($subcentro, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'refresh_subcentro';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'subcentro' => NM_utf8_urldecode($subcentro),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_refresh_subcentro

    function ajax_causacion_sin_oc_mob_refresh_proveedorid($proveedorid, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'refresh_proveedorid';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'proveedorid' => NM_utf8_urldecode($proveedorid),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_refresh_proveedorid

    function ajax_causacion_sin_oc_mob_refresh_virtual_art($virtual_art, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'refresh_virtual_art';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_art' => NM_utf8_urldecode($virtual_art),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_refresh_virtual_art

    function ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid($proveedorid, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'lkpedt_refresh_proveedorid';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'proveedorid' => NM_utf8_urldecode($proveedorid),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_lkpedt_refresh_proveedorid

    function ajax_causacion_sin_oc_mob_event_acuse_rec_onclick($script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'event_acuse_rec_onclick';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_event_acuse_rec_onclick

    function ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick($flat_mandatario, $prov_mandante, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'event_flat_mandatario_onclick';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'flat_mandatario' => NM_utf8_urldecode($flat_mandatario),
                  'prov_mandante' => NM_utf8_urldecode($prov_mandante),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_event_flat_mandatario_onclick

    function ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange($mov_dinamico, $prefijo, $descripcion_mov, $pedido, $ccostos, $ofsolicita, $usuario, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'event_mov_dinamico_onchange';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'mov_dinamico' => NM_utf8_urldecode($mov_dinamico),
                  'prefijo' => NM_utf8_urldecode($prefijo),
                  'descripcion_mov' => NM_utf8_urldecode($descripcion_mov),
                  'pedido' => NM_utf8_urldecode($pedido),
                  'ccostos' => NM_utf8_urldecode($ccostos),
                  'ofsolicita' => NM_utf8_urldecode($ofsolicita),
                  'usuario' => NM_utf8_urldecode($usuario),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_event_mov_dinamico_onchange

    function ajax_causacion_sin_oc_mob_event_proveedorid_onchange($proveedorid, $cond_pago, $cuenta, $dpp_porcentaje, $anticipos_pendientes, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'event_proveedorid_onchange';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'proveedorid' => NM_utf8_urldecode($proveedorid),
                  'cond_pago' => NM_utf8_urldecode($cond_pago),
                  'cuenta' => NM_utf8_urldecode($cuenta),
                  'dpp_porcentaje' => NM_utf8_urldecode($dpp_porcentaje),
                  'anticipos_pendientes' => NM_utf8_urldecode($anticipos_pendientes),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_event_proveedorid_onchange

    function ajax_causacion_sin_oc_mob_event_virtual_art_onchange($virtual_art, $und_virtual, $id, $exs, $virtual_valor, $virtual_lote, $virtual_fechav, $btn_articulo_atributos, $btn_articulo_atributos_vehiculo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'event_virtual_art_onchange';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_art' => NM_utf8_urldecode($virtual_art),
                  'und_virtual' => NM_utf8_urldecode($und_virtual),
                  'id' => NM_utf8_urldecode($id),
                  'exs' => NM_utf8_urldecode($exs),
                  'virtual_valor' => NM_utf8_urldecode($virtual_valor),
                  'virtual_lote' => NM_utf8_urldecode($virtual_lote),
                  'virtual_fechav' => NM_utf8_urldecode($virtual_fechav),
                  'btn_articulo_atributos' => NM_utf8_urldecode($btn_articulo_atributos),
                  'btn_articulo_atributos_vehiculo' => NM_utf8_urldecode($btn_articulo_atributos_vehiculo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_event_virtual_art_onchange

    function ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick($virtual_art, $und_virtual, $virtual_cant, $virtual_valor, $virtual_dscto, $virtual_lote, $virtual_fechav, $vehiculo_placa, $virtual_color, $virtual_sub, $compras_multisede, $state, $id, $pedido, $btn_articulo_atributos, $dpp_porcentaje, $valorbruto, $base_calculo, $total, $descuento, $iva, $letras, $dscto_condicionado, $reteiva, $reteica, $retefuente, $cant_items, $imp_consumo, $sobretasa, $ajuste_pos, $ajuste_neg, $por_dsctogeneral, $ofsolicita, $total_debito, $total_credito, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'event_scajaxbutton_boton_prod_onclick';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_art' => NM_utf8_urldecode($virtual_art),
                  'und_virtual' => NM_utf8_urldecode($und_virtual),
                  'virtual_cant' => NM_utf8_urldecode($virtual_cant),
                  'virtual_valor' => NM_utf8_urldecode($virtual_valor),
                  'virtual_dscto' => NM_utf8_urldecode($virtual_dscto),
                  'virtual_lote' => NM_utf8_urldecode($virtual_lote),
                  'virtual_fechav' => NM_utf8_urldecode($virtual_fechav),
                  'vehiculo_placa' => NM_utf8_urldecode($vehiculo_placa),
                  'virtual_color' => NM_utf8_urldecode($virtual_color),
                  'virtual_sub' => NM_utf8_urldecode($virtual_sub),
                  'compras_multisede' => NM_utf8_urldecode($compras_multisede),
                  'state' => NM_utf8_urldecode($state),
                  'id' => NM_utf8_urldecode($id),
                  'pedido' => NM_utf8_urldecode($pedido),
                  'btn_articulo_atributos' => NM_utf8_urldecode($btn_articulo_atributos),
                  'dpp_porcentaje' => NM_utf8_urldecode($dpp_porcentaje),
                  'valorbruto' => NM_utf8_urldecode($valorbruto),
                  'base_calculo' => NM_utf8_urldecode($base_calculo),
                  'total' => NM_utf8_urldecode($total),
                  'descuento' => NM_utf8_urldecode($descuento),
                  'iva' => NM_utf8_urldecode($iva),
                  'letras' => NM_utf8_urldecode($letras),
                  'dscto_condicionado' => NM_utf8_urldecode($dscto_condicionado),
                  'reteiva' => NM_utf8_urldecode($reteiva),
                  'reteica' => NM_utf8_urldecode($reteica),
                  'retefuente' => NM_utf8_urldecode($retefuente),
                  'cant_items' => NM_utf8_urldecode($cant_items),
                  'imp_consumo' => NM_utf8_urldecode($imp_consumo),
                  'sobretasa' => NM_utf8_urldecode($sobretasa),
                  'ajuste_pos' => NM_utf8_urldecode($ajuste_pos),
                  'ajuste_neg' => NM_utf8_urldecode($ajuste_neg),
                  'por_dsctogeneral' => NM_utf8_urldecode($por_dsctogeneral),
                  'ofsolicita' => NM_utf8_urldecode($ofsolicita),
                  'total_debito' => NM_utf8_urldecode($total_debito),
                  'total_credito' => NM_utf8_urldecode($total_credito),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_event_scajaxbutton_boton_prod_onclick

    function ajax_causacion_sin_oc_mob_autocomp_proveedorid($proveedorid, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'autocomp_proveedorid';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'proveedorid' => NM_utf8_urldecode($proveedorid),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['proveedorid'] = utf8_decode(urldecode($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['proveedorid']));
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_autocomp_proveedorid

    function ajax_causacion_sin_oc_mob_autocomp_prefijo($prefijo, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'autocomp_prefijo';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'prefijo' => NM_utf8_urldecode($prefijo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['prefijo'] = utf8_decode(urldecode($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['prefijo']));
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_autocomp_prefijo

    function ajax_causacion_sin_oc_mob_autocomp_prov_mandante($prov_mandante, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'autocomp_prov_mandante';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'prov_mandante' => NM_utf8_urldecode($prov_mandante),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['prov_mandante'] = utf8_decode(urldecode($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['prov_mandante']));
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_autocomp_prov_mandante

    function ajax_causacion_sin_oc_mob_autocomp_virtual_art($virtual_art, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'autocomp_virtual_art';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'virtual_art' => NM_utf8_urldecode($virtual_art),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['virtual_art'] = utf8_decode(urldecode($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['virtual_art']));
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_autocomp_virtual_art

    function ajax_causacion_sin_oc_mob_submit_form($serial, $doc_equivalente, $fechacausacion, $fecha_limite, $subcentro, $mov_dinamico, $compras_multisede, $observacion, $redondear_total, $prefijo_man, $proveedorid, $factura_proveedor, $fecha_facturap, $cuenta, $cond_pago, $dpp_porcentaje, $por_dsctogeneral, $reteica_new, $flat_mandatario, $prov_mandante, $cta_banc, $anticipos_pendientes, $anticipo, $rete_laboral, $iva_costo, $cant_items, $retefuente, $reteiva, $reteica, $valorbruto, $descuento, $base_calculo, $iva, $imp_consumo, $sobretasa, $dscto_condicionado, $total, $letras, $total_debito, $total_credito, $detalle_contables, $ajuste_auto, $ajuste_pos, $ajuste_neg, $virtual_art, $exs, $und_virtual, $virtual_cant, $virtual_valor, $virtual_dscto, $vehiculo_placa, $btn_articulo_atributos, $btn_articulo_atributos_vehiculo, $virtual_lote, $virtual_fechav, $virtual_sub, $boton_insertar, $virtual_color, $flete, $ivaflete, $rete_flete, $flete_contra, $identificaoc, $seguro, $ivaseguro, $rete_seguro, $dpp, $state, $acarreos, $iva_acarreo, $rete_acarreo, $id, $estado, $flete_en_costo, $saldo_credito, $doc, $usuariocausacion, $usuario, $ccostos, $ofsolicita, $pedido, $descripcion_mov, $prefijo, $ul_info_doc, $nm_form_submit, $nmgp_url_saida, $nmgp_opcao, $nmgp_ancora, $nmgp_num_form, $nmgp_parms, $script_case_init, $csrf_token)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'submit_form';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'serial' => NM_utf8_urldecode($serial),
                  'doc_equivalente' => NM_utf8_urldecode($doc_equivalente),
                  'fechacausacion' => NM_utf8_urldecode($fechacausacion),
                  'fecha_limite' => NM_utf8_urldecode($fecha_limite),
                  'subcentro' => NM_utf8_urldecode($subcentro),
                  'mov_dinamico' => NM_utf8_urldecode($mov_dinamico),
                  'compras_multisede' => NM_utf8_urldecode($compras_multisede),
                  'observacion' => NM_utf8_urldecode($observacion),
                  'redondear_total' => NM_utf8_urldecode($redondear_total),
                  'prefijo_man' => NM_utf8_urldecode($prefijo_man),
                  'proveedorid' => NM_utf8_urldecode($proveedorid),
                  'factura_proveedor' => NM_utf8_urldecode($factura_proveedor),
                  'fecha_facturap' => NM_utf8_urldecode($fecha_facturap),
                  'cuenta' => NM_utf8_urldecode($cuenta),
                  'cond_pago' => NM_utf8_urldecode($cond_pago),
                  'dpp_porcentaje' => NM_utf8_urldecode($dpp_porcentaje),
                  'por_dsctogeneral' => NM_utf8_urldecode($por_dsctogeneral),
                  'reteica_new' => NM_utf8_urldecode($reteica_new),
                  'flat_mandatario' => NM_utf8_urldecode($flat_mandatario),
                  'prov_mandante' => NM_utf8_urldecode($prov_mandante),
                  'cta_banc' => NM_utf8_urldecode($cta_banc),
                  'anticipos_pendientes' => NM_utf8_urldecode($anticipos_pendientes),
                  'anticipo' => NM_utf8_urldecode($anticipo),
                  'rete_laboral' => NM_utf8_urldecode($rete_laboral),
                  'iva_costo' => NM_utf8_urldecode($iva_costo),
                  'cant_items' => NM_utf8_urldecode($cant_items),
                  'retefuente' => NM_utf8_urldecode($retefuente),
                  'reteiva' => NM_utf8_urldecode($reteiva),
                  'reteica' => NM_utf8_urldecode($reteica),
                  'valorbruto' => NM_utf8_urldecode($valorbruto),
                  'descuento' => NM_utf8_urldecode($descuento),
                  'base_calculo' => NM_utf8_urldecode($base_calculo),
                  'iva' => NM_utf8_urldecode($iva),
                  'imp_consumo' => NM_utf8_urldecode($imp_consumo),
                  'sobretasa' => NM_utf8_urldecode($sobretasa),
                  'dscto_condicionado' => NM_utf8_urldecode($dscto_condicionado),
                  'total' => NM_utf8_urldecode($total),
                  'letras' => NM_utf8_urldecode($letras),
                  'total_debito' => NM_utf8_urldecode($total_debito),
                  'total_credito' => NM_utf8_urldecode($total_credito),
                  'detalle_contables' => NM_utf8_urldecode($detalle_contables),
                  'ajuste_auto' => NM_utf8_urldecode($ajuste_auto),
                  'ajuste_pos' => NM_utf8_urldecode($ajuste_pos),
                  'ajuste_neg' => NM_utf8_urldecode($ajuste_neg),
                  'virtual_art' => NM_utf8_urldecode($virtual_art),
                  'exs' => NM_utf8_urldecode($exs),
                  'und_virtual' => NM_utf8_urldecode($und_virtual),
                  'virtual_cant' => NM_utf8_urldecode($virtual_cant),
                  'virtual_valor' => NM_utf8_urldecode($virtual_valor),
                  'virtual_dscto' => NM_utf8_urldecode($virtual_dscto),
                  'vehiculo_placa' => NM_utf8_urldecode($vehiculo_placa),
                  'btn_articulo_atributos' => NM_utf8_urldecode($btn_articulo_atributos),
                  'btn_articulo_atributos_vehiculo' => NM_utf8_urldecode($btn_articulo_atributos_vehiculo),
                  'virtual_lote' => NM_utf8_urldecode($virtual_lote),
                  'virtual_fechav' => NM_utf8_urldecode($virtual_fechav),
                  'virtual_sub' => NM_utf8_urldecode($virtual_sub),
                  'boton_insertar' => NM_utf8_urldecode($boton_insertar),
                  'virtual_color' => NM_utf8_urldecode($virtual_color),
                  'flete' => NM_utf8_urldecode($flete),
                  'ivaflete' => NM_utf8_urldecode($ivaflete),
                  'rete_flete' => NM_utf8_urldecode($rete_flete),
                  'flete_contra' => NM_utf8_urldecode($flete_contra),
                  'identificaoc' => NM_utf8_urldecode($identificaoc),
                  'seguro' => NM_utf8_urldecode($seguro),
                  'ivaseguro' => NM_utf8_urldecode($ivaseguro),
                  'rete_seguro' => NM_utf8_urldecode($rete_seguro),
                  'dpp' => NM_utf8_urldecode($dpp),
                  'state' => NM_utf8_urldecode($state),
                  'acarreos' => NM_utf8_urldecode($acarreos),
                  'iva_acarreo' => NM_utf8_urldecode($iva_acarreo),
                  'rete_acarreo' => NM_utf8_urldecode($rete_acarreo),
                  'id' => NM_utf8_urldecode($id),
                  'estado' => NM_utf8_urldecode($estado),
                  'flete_en_costo' => NM_utf8_urldecode($flete_en_costo),
                  'saldo_credito' => NM_utf8_urldecode($saldo_credito),
                  'doc' => NM_utf8_urldecode($doc),
                  'usuariocausacion' => NM_utf8_urldecode($usuariocausacion),
                  'usuario' => NM_utf8_urldecode($usuario),
                  'ccostos' => NM_utf8_urldecode($ccostos),
                  'ofsolicita' => NM_utf8_urldecode($ofsolicita),
                  'pedido' => NM_utf8_urldecode($pedido),
                  'descripcion_mov' => NM_utf8_urldecode($descripcion_mov),
                  'prefijo' => NM_utf8_urldecode($prefijo),
                  'ul_info_doc' => NM_utf8_urldecode($ul_info_doc),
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
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_submit_form

    function ajax_causacion_sin_oc_mob_navigate_form($id, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_causacion_sin_oc_mob;
        //register_shutdown_function("causacion_sin_oc_mob_pack_ajax_response");
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_flag          = true;
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao         = 'navigate_form';
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param'] = array(
                  'id' => NM_utf8_urldecode($id),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ordem' => NM_utf8_urldecode($nmgp_ordem),
                  'nmgp_arg_dyn_search' => NM_utf8_urldecode($nmgp_arg_dyn_search),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->controle();
        exit;
    } // ajax_navigate_form


   function causacion_sin_oc_mob_pack_ajax_response()
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp = array();

      if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['empty_filter']))
      {
          $aResp['empty_filter'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['empty_filter'];
      }
      if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search']))
      {
          $aResp['dyn_search']['NM_Dynamic_Search'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search'];
      }
      if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str']))
      {
          $aResp['dyn_search']['id_dyn_search_cmd_str'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str'];
      }
      if ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['calendarReload'])
      {
         $aResp['result'] = 'CALENDARRELOAD';
      }
      elseif ('' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['autoComp'])
      {
         $aResp['result'] = 'AUTOCOMP';
      }
//mestre_detalhe
      elseif (!empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['newline']))
      {
         $aResp['result'] = 'NEWLINE';
         ob_end_clean();
      }
      elseif (!empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['tableRefresh']))
      {
         $aResp['result'] = 'TABLEREFRESH';
      }
//-----
      elseif (!empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['errList']))
      {
         $aResp['result'] = 'ERROR';
      }
      elseif (!empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fldList']))
      {
         $aResp['result'] = 'SET';
      }
      else
      {
         $aResp['result'] = 'OK';
      }
      if ('AUTOCOMP' == $aResp['result'])
      {
         $aResp = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['autoComp'];
      }
//mestre_detalhe
      elseif ('NEWLINE' == $aResp['result'])
      {
         $aResp = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['newline'];
      }
      else
//-----
      {
         $aResp['ajaxRequest'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_opcao;
         if ('CALENDARRELOAD' == $aResp['result'])
         {
            causacion_sin_oc_mob_pack_calendar_reload($aResp);
         }
         elseif ('ERROR' == $aResp['result'])
         {
            causacion_sin_oc_mob_pack_ajax_errors($aResp);
         }
         elseif ('SET' == $aResp['result'])
         {
            causacion_sin_oc_mob_pack_ajax_set_fields($aResp);
         }
         elseif ('TABLEREFRESH' == $aResp['result'])
         {
            causacion_sin_oc_mob_pack_ajax_set_fields($aResp);
            $aResp['tableRefresh'] = causacion_sin_oc_mob_pack_protect_string($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['tableRefresh']);
         }
         if ('OK' == $aResp['result'] || 'SET' == $aResp['result'])
         {
            causacion_sin_oc_mob_pack_ajax_ok($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['focus']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['focus'])
         {
            $aResp['setFocus'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['focus'];
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['closeLine']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['closeLine'])
         {
            $aResp['closeLine'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['closeLine'];
         }
         else
         {
            $aResp['closeLine'] = 'N';
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['clearUpload']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['clearUpload'])
         {
            $aResp['clearUpload'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['clearUpload'];
         }
         else
         {
            $aResp['clearUpload'] = 'N';
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['varList']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['varList']))
         {
            causacion_sin_oc_mob_pack_var_list($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['masterValue']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['masterValue'])
         {
            causacion_sin_oc_mob_pack_master_value($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxAlert']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxAlert'])
         {
            causacion_sin_oc_mob_pack_ajax_alert($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage'])
         {
            causacion_sin_oc_mob_pack_ajax_message($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxJavascript']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxJavascript'])
         {
            causacion_sin_oc_mob_pack_ajax_javascript($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir']))
         {
            causacion_sin_oc_mob_pack_ajax_redir($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redirExit']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redirExit']))
         {
            causacion_sin_oc_mob_pack_ajax_redir_exit($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['blockDisplay']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['blockDisplay']))
         {
            causacion_sin_oc_mob_pack_ajax_block_display($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fieldDisplay']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fieldDisplay']))
         {
            causacion_sin_oc_mob_pack_ajax_field_display($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplay']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplay']))
         {
            $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplay'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->nmgp_botoes;
            causacion_sin_oc_mob_pack_ajax_button_display($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplayVert']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplayVert']))
         {
            causacion_sin_oc_mob_pack_ajax_button_display_vert($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fieldLabel']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fieldLabel']))
         {
            causacion_sin_oc_mob_pack_ajax_field_label($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['readOnly']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['readOnly']))
         {
            causacion_sin_oc_mob_pack_ajax_readonly($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']))
         {
            causacion_sin_oc_mob_pack_ajax_nav_status($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navSummary']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navSummary']))
         {
            causacion_sin_oc_mob_pack_ajax_nav_Summary($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navPage']))
         {
            causacion_sin_oc_mob_pack_ajax_navPage($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['btnVars']) && !empty($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['btnVars']))
         {
            causacion_sin_oc_mob_pack_ajax_btn_vars($aResp);
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['quickSearchRes']) && $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['quickSearchRes'])
         {
            $aResp['quickSearchRes'] = 'Y';
         }
         else
         {
            $aResp['quickSearchRes'] = 'N';
         }
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['event_field']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['event_field'])
         {
            $aResp['eventField'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['event_field'];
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
   } // causacion_sin_oc_mob_pack_ajax_response

   function causacion_sin_oc_mob_pack_calendar_reload(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['calendarReload'] = 'OK';
   } // causacion_sin_oc_mob_pack_calendar_reload

   function causacion_sin_oc_mob_pack_ajax_errors(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['errList'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['errList'] as $sField => $aMsg)
      {
         if ('geral_causacion_sin_oc_mob' == $sField)
         {
             $aMsg = causacion_sin_oc_mob_pack_ajax_remove_erros($aMsg);
         }
         foreach ($aMsg as $sMsg)
         {
            $iNumLinha = (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['nmgp_refresh_row']) && 'geral_causacion_sin_oc_mob' != $sField)
                       ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
            $aResp['errList'][] = array('fldName'  => $sField,
                                        'msgText'  => causacion_sin_oc_mob_pack_protect_string(NM_charset_to_utf8($sMsg)),
                                        'numLinha' => $iNumLinha);
         }
      }
   } // causacion_sin_oc_mob_pack_ajax_errors

   function causacion_sin_oc_mob_pack_ajax_remove_erros($aErrors)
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
   } // causacion_sin_oc_mob_pack_ajax_remove_erros

   function causacion_sin_oc_mob_pack_ajax_ok(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $iNumLinha = (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      $aResp['msgDisplay'] = array('msgText'  => causacion_sin_oc_mob_pack_protect_string($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['msgDisplay']),
                                   'numLinha' => $iNumLinha);
   } // causacion_sin_oc_mob_pack_ajax_ok

   function causacion_sin_oc_mob_pack_ajax_set_fields(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $iNumLinha = (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      if ('' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['rsSize'])
      {
         $aResp['rsSize'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['rsSize'];
      }
      $aResp['fldList'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fldList'] as $sField => $aData)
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
            $aField['imgFile'] = causacion_sin_oc_mob_pack_protect_string($aData['imgFile']);
         }
         if (isset($aData['imgOrig']))
         {
            $aField['imgOrig'] = causacion_sin_oc_mob_pack_protect_string($aData['imgOrig']);
         }
         if (isset($aData['imgLink']))
         {
            $aField['imgLink'] = causacion_sin_oc_mob_pack_protect_string($aData['imgLink']);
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
            $aField['docLink'] = causacion_sin_oc_mob_pack_protect_string($aData['docLink']);
         }
         if (isset($aData['docIcon']))
         {
            $aField['docIcon'] = causacion_sin_oc_mob_pack_protect_string($aData['docIcon']);
         }
         if (isset($aData['docReadonly']))
         {
            $aField['docReadonly'] = causacion_sin_oc_mob_pack_protect_string($aData['docReadonly']);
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
            $aField['imgHtml'] = causacion_sin_oc_mob_pack_protect_string($aData['imgHtml']);
         }
         if (isset($aData['mulHtml']))
         {
            $aField['mulHtml'] = causacion_sin_oc_mob_pack_protect_string($aData['mulHtml']);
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
               $aValue['label'] = causacion_sin_oc_mob_pack_protect_string($aData['labList'][$iIndex]);
            }
            $aValue['value']     = ('_autocomp' != substr($sField, -9)) ? causacion_sin_oc_mob_pack_protect_string($sValue) : $sValue;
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
                     $aField['optList'][] = array('value' => causacion_sin_oc_mob_pack_protect_string($sOpt),
                                                  'label' => causacion_sin_oc_mob_pack_protect_string($sLabel));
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
   } // causacion_sin_oc_mob_pack_ajax_set_fields

   function causacion_sin_oc_mob_pack_ajax_redir(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aInfo              = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session', 'h_modal', 'w_modal');
      $aResp['redirInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir'][$sTag]))
         {
            $aResp['redirInfo'][$sTag] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redir'][$sTag];
         }
      }
   } // causacion_sin_oc_mob_pack_ajax_redir

   function causacion_sin_oc_mob_pack_ajax_redir_exit(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aInfo                  = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session');
      $aResp['redirExitInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redirExit'][$sTag]))
         {
            $aResp['redirExitInfo'][$sTag] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['redirExit'][$sTag];
         }
      }
   } // causacion_sin_oc_mob_pack_ajax_redir_exit

   function causacion_sin_oc_mob_pack_var_list(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['varList'] as $varData)
      {
         $aResp['varList'][] = array('index' => key($varData),
                                      'value' => current($varData));
      }
   } // causacion_sin_oc_mob_pack_var_list

   function causacion_sin_oc_mob_pack_master_value(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['masterValue'] as $sIndex => $sValue)
      {
         $aResp['masterValue'][] = array('index' => $sIndex,
                                         'value' => $sValue);
      }
   } // causacion_sin_oc_mob_pack_master_value

   function causacion_sin_oc_mob_pack_ajax_alert(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['ajaxAlert'] = array('message' => $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxAlert']['message'], 'params' =>  $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxAlert']['params']);
   } // causacion_sin_oc_mob_pack_ajax_alert

   function causacion_sin_oc_mob_pack_ajax_message(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['ajaxMessage'] = array('message'      => causacion_sin_oc_mob_pack_protect_string($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['message']),
                                    'title'        => causacion_sin_oc_mob_pack_protect_string($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['title']),
                                    'modal'        => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['modal'])        ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['modal']        : 'N',
                                    'timeout'      => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['timeout'])      ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['timeout']      : '',
                                    'button'       => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['button'])       ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['button']       : '',
                                    'button_label' => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['button_label']) ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['button_label'] : 'Ok',
                                    'top'          => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['top'])          ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['top']          : '',
                                    'left'         => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['left'])         ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['left']         : '',
                                    'width'        => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['width'])        ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['width']        : '',
                                    'height'       => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['height'])       ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['height']       : '',
                                    'redir'        => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['redir'])        ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['redir']        : '',
                                    'show_close'   => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['show_close'])   ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['show_close']   : 'Y',
                                    'body_icon'    => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['body_icon'])    ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['body_icon']    : 'Y',
                                    'toast'        => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['toast'])        ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['toast']        : 'N',
                                    'toast_pos'    => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['toast_pos'])    ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['toast_pos']    : '',
                                    'type'         => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['type'])         ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['type']         : '',
                                    'redir_target' => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['redir_target']) ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['redir_target'] : '',
                                    'redir_par'    => isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['redir_par'])    ? $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxMessage']['redir_par']    : '');
   } // causacion_sin_oc_mob_pack_ajax_message

   function causacion_sin_oc_mob_pack_ajax_javascript(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['ajaxJavascript'] as $aJsFunc)
      {
         $aResp['ajaxJavascript'][] = $aJsFunc;
      }
   } // causacion_sin_oc_mob_pack_ajax_javascript

   function causacion_sin_oc_mob_pack_ajax_block_display(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['blockDisplay'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['blockDisplay'] as $sBlockName => $sBlockStatus)
      {
        $aResp['blockDisplay'][] = array($sBlockName, $sBlockStatus);
      }
   } // causacion_sin_oc_mob_pack_ajax_block_display

   function causacion_sin_oc_mob_pack_ajax_field_display(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['fieldDisplay'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fieldDisplay'] as $sFieldName => $sFieldStatus)
      {
        $aResp['fieldDisplay'][] = array($sFieldName, $sFieldStatus);
      }
   } // causacion_sin_oc_mob_pack_ajax_field_display

   function causacion_sin_oc_mob_pack_ajax_button_display(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['buttonDisplay'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplay'] as $sButtonName => $sButtonStatus)
      {
        $aResp['buttonDisplay'][] = array($sButtonName, $sButtonStatus);
      }
   } // causacion_sin_oc_mob_pack_ajax_button_display

   function causacion_sin_oc_mob_pack_ajax_button_display_vert(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['buttonDisplayVert'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['buttonDisplayVert'] as $aButtonData)
      {
        $aResp['buttonDisplayVert'][] = $aButtonData;
      }
   } // causacion_sin_oc_mob_pack_ajax_button_display

   function causacion_sin_oc_mob_pack_ajax_field_label(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['fieldLabel'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['fieldLabel'] as $sFieldName => $sFieldLabel)
      {
        $aResp['fieldLabel'][] = array($sFieldName, causacion_sin_oc_mob_pack_protect_string($sFieldLabel));
      }
   } // causacion_sin_oc_mob_pack_ajax_field_label

   function causacion_sin_oc_mob_pack_ajax_readonly(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['readOnly'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['readOnly'] as $sFieldName => $sFieldStatus)
      {
        $aResp['readOnly'][] = array($sFieldName, $sFieldStatus);
      }
   } // causacion_sin_oc_mob_pack_ajax_readonly

   function causacion_sin_oc_mob_pack_ajax_nav_status(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['navStatus'] = array();
      if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']['ret']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']['ret'])
      {
         $aResp['navStatus']['ret'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']['ret'];
      }
      if (isset($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']['ava']) && '' != $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']['ava'])
      {
         $aResp['navStatus']['ava'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navStatus']['ava'];
      }
   } // causacion_sin_oc_mob_pack_ajax_nav_status

   function causacion_sin_oc_mob_pack_ajax_nav_Summary(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['navSummary'] = array();
      $aResp['navSummary']['reg_ini'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navSummary']['reg_ini'];
      $aResp['navSummary']['reg_qtd'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navSummary']['reg_qtd'];
      $aResp['navSummary']['reg_tot'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navSummary']['reg_tot'];
   } // causacion_sin_oc_mob_pack_ajax_nav_Summary

   function causacion_sin_oc_mob_pack_ajax_navPage(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['navPage'] = $inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['navPage'];
   } // causacion_sin_oc_mob_pack_ajax_navPage


   function causacion_sin_oc_mob_pack_ajax_btn_vars(&$aResp)
   {
      global $inicial_causacion_sin_oc_mob;
      $aResp['btnVars'] = array();
      foreach ($inicial_causacion_sin_oc_mob->contr_causacion_sin_oc_mob->NM_ajax_info['btnVars'] as $sBtnName => $sBtnValue)
      {
        $aResp['btnVars'][] = array($sBtnName, causacion_sin_oc_mob_pack_protect_string($sBtnValue));
      }
   } // causacion_sin_oc_mob_pack_ajax_btn_vars

   function causacion_sin_oc_mob_pack_protect_string($sString)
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
   } // causacion_sin_oc_mob_pack_protect_string
?>
